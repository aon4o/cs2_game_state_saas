<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { echo } from '@laravel/echo-vue';
import ScrollArea from '@/components/ui/ScrollArea.vue';

const props = defineProps<{
    integration?: {
        id: number;
        name: string;
        token: string;
        public: boolean;
    }
}>();

const status = ref<'idle' | 'connecting' | 'success' | 'error'>('idle');
const events = ref<string[]>([]);
// fatal auth error (e.g., 403 on subscription) disables reconnect until token changes
const fatalAuthError = ref<boolean>(false);
// Debug drawer visibility
const showDebug = ref<boolean>(false);

// Timer state
const defaultSeconds = 40;
const remainingSeconds = ref<number>(defaultSeconds);
const timerActive = ref<boolean>(false);
let countdownTimer: ReturnType<typeof setInterval> | null = null;

// holders for cleanup helpers
let cleanupFns: Array<() => void> = [];
let reconnectTimer: ReturnType<typeof setInterval> | null = null;

const clearReconnectTimer = (): void => {
    if (reconnectTimer) {
        clearInterval(reconnectTimer);
        reconnectTimer = null;
    }
};

const stopCountdown = (): void => {
    if (countdownTimer) {
        clearInterval(countdownTimer);
        countdownTimer = null;
    }
    timerActive.value = false;
};

const resetTimer = (): void => {
    stopCountdown();
    remainingSeconds.value = defaultSeconds;
};

const startCountdown = (initialRemainingSeconds?: number): void => {
    // Reset existing timer first
    stopCountdown();

    // Determine how many seconds to count down from
    const startFrom = typeof initialRemainingSeconds === 'number'
        ? Math.max(0, Math.min(defaultSeconds, Math.floor(initialRemainingSeconds)))
        : defaultSeconds;

    remainingSeconds.value = startFrom;
    timerActive.value = true;

    const endAt = Date.now() + startFrom * 1000;

    countdownTimer = setInterval(() => {
        const diff = Math.ceil((endAt - Date.now()) / 1000);
        remainingSeconds.value = Math.max(0, diff);

        if (diff <= 0) {
            stopCountdown();
        }
    }, 200);
};

/**
 * If backend provided bomb_planted_at on subscription, start timer from remaining.
 */
const startFromTimestampIfAny = (timestamp?: string | null): void => {
    console.log('1', timestamp);
    if (!timestamp) {
        return;
    }
    console.log('2', timestamp);
    const plantedAt = Date.parse(timestamp);
    if (Number.isNaN(plantedAt)) {
        console.log('NaN', timestamp);
        return;
    }
    const elapsed = (Date.now() - plantedAt) / 1000;
    const remaining = Math.ceil(defaultSeconds - elapsed);
    if (remaining > 0) {
        startCountdown(remaining);
    }
    console.log('done', timestamp);
};

const leaveAll = (): void => {
    try {
        cleanupFns.forEach((fn) => fn());
    } catch (_) {
        // noop
    } finally {
        cleanupFns = [];
    }
};

const connect = (): void => {
    const current = props.integration;
    if (!current) {
        return;
    }

    const channelName = `integrations.${current.token}`;

    // Clean previous subscriptions
    leaveAll();

    status.value = 'connecting';

    const e = echo();

    // Map lower-level connection state to our status
    const connection = (e.connector as any)?.pusher?.connection ?? (e.connector as any)?._connection;
    if (connection) {
        const onStateChange = (states: { previous: string; current: string }) => {
            if (states.current === 'connected') {
                status.value = 'success';
            } else if (states.current === 'connecting') {
                status.value = 'connecting';
            } else if (states.current === 'disconnected' || states.current === 'failed' || states.current === 'unavailable') {
                status.value = 'error';
            }
        };

        connection.bind?.('state_change', onStateChange);
        cleanupFns.push(() => connection.unbind?.('state_change', onStateChange));
    }

    // Subscribe to the presence channel for this token to receive join payload
    const channel = (e as any).join(channelName);

    // Handle subscription/auth errors (e.g., 403 when token is not owned by the user)
    const handleSubError = (error: any) => {
        const code = (error && (error.status ?? error.httpStatus ?? error.code)) ?? (typeof error === 'number' ? error : null);
        if (code === 403) {
            fatalAuthError.value = true;
            status.value = 'error';
            events.value.unshift('auth.forbidden');
            clearReconnectTimer();
            try {
                e.leave(channelName);
            } catch (_) { /* noop */
            }
        }
    };

    if (typeof (channel as any).error === 'function') {
        (channel as any).error(handleSubError);
    }

    // Mark as connected once subscribed
    if (typeof (channel as any).subscribed === 'function') {
        (channel as any).subscribed(() => {
            status.value = 'success';
            console.info(`[Echo] Subscribed to ${channelName}`);
        });
    }

    // Read initial payload from presence members list (sent by backend IntegrationChannel::join)
    let processedHere = false;
    if (typeof (channel as any).here === 'function') {
        (channel as any).here((members: Array<any>) => {
            if (processedHere) {
                return;
            }
            processedHere = true;
            try {
                const initial = members && members.length ? members[0] : null;
                startFromTimestampIfAny(initial?.bomb_planted_at ?? null);
            } catch (_) {
                // noop
            }
        });
    }

    // Listen only for required events and append event name to messages
    channel.listen('.bomb.planted', (_payload: unknown) => {
        events.value.unshift('bomb.planted');
        startCountdown();
        if (events.value.length > 200) {
            events.value.length = 200;
        }
    });

    channel.listen('.round.ended', (_payload: unknown) => {
        events.value.unshift('round.ended');
        resetTimer();
        if (events.value.length > 200) {
            events.value.length = 200;
        }
    });

    // Cleanup: stop listening and leave channel
    cleanupFns.push(() => {
        try {
            (channel as any).stopListening?.('.bomb.planted');
            (channel as any).stopListening?.('round.ended');
        } catch (_) {
            // noop
        }
        e.leave(channelName);
    });
};

const ensureReconnectLoop = (): void => {
    clearReconnectTimer();

    // Try to connect every 5 seconds if we're not connected and we don't have a fatal auth error
    reconnectTimer = setInterval(() => {
        if (status.value !== 'success' && !fatalAuthError.value) {
            connect();
        }
    }, 5000);
};

// Timer derived state
const timerColor = computed<string>(() => {
    if (!timerActive.value) {
        return '#ffffff';
    }
    const ratio = Math.max(0, Math.min(1, remainingSeconds.value / defaultSeconds));
    const hue = 120 * ratio; // 120 (green) -> 0 (red)
    return `hsl(${hue}, 100%, 50%)`;
});

const displaySeconds = computed<string>(() => String(remainingSeconds.value).padStart(2, '0'));

onMounted(() => {
    fatalAuthError.value = false;
    events.value = [];
    resetTimer();
    connect();
    ensureReconnectLoop();
});

watch(
    () => props.integration?.token,
    () => {
        events.value = [];
        resetTimer();
        connect();
        ensureReconnectLoop();
    }
);

onBeforeUnmount(() => {
    clearReconnectTimer();
    stopCountdown();
    leaveAll();
});
</script>

<template>
    <div class="relative h-full">
        <div class="mb-3 flex items-center justify-between">
            <div>
                <div class="text-sm text-muted-foreground">Active Token</div>
                <div class="text-base font-medium">{{ props.integration.name ?? 'Unnamed' }}</div>
            </div>
            <div>
                <button
                    type="button"
                    class="text-xs rounded border px-2 py-1 hover:bg-muted"
                    @click="showDebug = !showDebug"
                >
                    {{ showDebug ? 'Hide debug' : 'Debug' }}
                </button>
            </div>
        </div>

        <!-- Status over the timer -->
        <div class="mb-2 flex items-center justify-center text-xs">
            <span class="mr-1 text-muted-foreground">Status:</span>
            <span
                :class="{
                    'text-amber-600': status === 'connecting',
                    'text-green-600': status === 'success',
                    'text-red-600': status === 'error',
                    'text-muted-foreground': status === 'idle',
                }"
            >{{ status }}</span>
        </div>

        <!-- Big centered timer -->
        <div class="flex items-center justify-center py-8">
            <span
                class="font-mono text-7xl md:text-8xl font-bold select-none"
                :style="{ color: timerColor }"
            >
                {{ displaySeconds }}
            </span>
        </div>

        <!-- Right debug drawer with messages -->
        <div
            class="pointer-events-none absolute inset-y-0 right-0 flex justify-end"
            :class="showDebug ? 'w-72' : 'w-0'"
            aria-hidden="true"
        >
            <aside
                class="pointer-events-auto h-full overflow-hidden border-l bg-background transition-transform duration-200 flex flex-col"
                :class="showDebug ? 'translate-x-0 w-72' : 'translate-x-full w-0'"
            >
                <div class="flex items-center justify-between border-b px-3 py-2">
                    <div class="text-xs font-medium">Debug messages</div>
                    <button
                        type="button"
                        class="text-xs rounded border px-2 py-1 hover:bg-muted"
                        @click="showDebug = false"
                    >Close
                    </button>
                </div>
                <ScrollArea class="p-3 text-sm flex-1">
                    <div class="mb-2 text-xs text-muted-foreground">Messages</div>
                    <div v-if="events.length === 0" class="text-muted-foreground">No messages yet.</div>
                    <ul v-else class="space-y-1 pr-2">
                        <li v-for="(e, i) in events" :key="i" class="rounded bg-muted px-2 py-1 font-mono">{{ e }}</li>
                    </ul>
                </ScrollArea>
            </aside>
        </div>
    </div>
</template>
