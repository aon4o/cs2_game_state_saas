<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { echo } from '@laravel/echo-vue';

const props = defineProps<{
    token?: {
        id: number;
        name: string;
        token: string;
        public: boolean;
    }
}>();

const status = ref<'idle' | 'connecting' | 'success' | 'error'>('idle');
const events = ref<string[]>([]);

// holders for cleanup helpers
let cleanupFns: Array<() => void> = [];
let reconnectTimer: ReturnType<typeof setInterval> | null = null;

const clearReconnectTimer = (): void => {
    if (reconnectTimer) {
        clearInterval(reconnectTimer);
        reconnectTimer = null;
    }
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
    const current = props.token;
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

    // Subscribe to the private channel for this token
    const channel = e.private(channelName);

    // Mark as connected once subscribed
    if (typeof (channel as any).subscribed === 'function') {
        (channel as any).subscribed(() => {
            status.value = 'success';
            console.info(`[Echo] Subscribed to ${channelName}`);
        });
    }

    // Listen only for required events and append event name to messages
    channel.listen('.bomb.planted', (_payload: unknown) => {
        events.value.unshift('bomb.planted');
        if (events.value.length > 200) {
            events.value.length = 200;
        }
    });

    channel.listen('round.ended', (_payload: unknown) => {
        events.value.unshift('round.ended');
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

    // Try to connect every 5 seconds if we're not connected
    reconnectTimer = setInterval(() => {
        if (status.value !== 'success') {
            connect();
        }
    }, 5000);
};

onMounted(() => {
    events.value = [];
    connect();
    ensureReconnectLoop();
});

watch(
    () => props.token?.token,
    () => {
        events.value = [];
        connect();
        ensureReconnectLoop();
    }
);

onBeforeUnmount(() => {
    clearReconnectTimer();
    leaveAll();
});
</script>

<template>
    <div>
        <div class="mb-3 flex items-center justify-between">
            <div>
                <div class="text-sm text-muted-foreground">Active Token</div>
                <div class="text-base font-medium">{{ props.token.name ?? 'Unnamed' }}</div>
            </div>
            <div class="text-xs">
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
        </div>

        <div class="rounded-md border p-3 text-sm">
            <div class="mb-2 text-xs text-muted-foreground">Messages</div>
            <div v-if="events.length === 0" class="text-muted-foreground">No messages yet.</div>
            <ul v-else class="max-h-80 overflow-auto space-y-1">
                <li v-for="(e, i) in events" :key="i" class="rounded bg-muted px-2 py-1 font-mono">{{ e }}</li>
            </ul>
        </div>
    </div>
</template>
