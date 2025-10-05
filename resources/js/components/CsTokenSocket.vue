<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';

const props = defineProps<{
    token?: {
        id: number;
        name: string;
        token: string;
        public: boolean;
    }
}>();

const status = ref<'idle' | 'connecting' | 'open' | 'closed' | 'error'>('idle');
const lastMessage = ref<string>('');
let ws: WebSocket | null = null;

const connect = () => {
    const token = props.token;
    if (!token) {
        return;
    }

    if (ws) {
        ws.close();
        ws = null;
    }

    status.value = 'connecting';

    const scheme = (import.meta.env.VITE_WS_SCHEME as string) || (window.location.protocol === 'https:' ? 'wss' : 'ws');
    const host = (import.meta.env.VITE_WS_HOST as string) || window.location.host;
    const path = (import.meta.env.VITE_WS_PATH as string) || '/ws/cs_tokens';
    const url = `${scheme}://${host}${path}/${token.token}`;

    try {
        ws = new WebSocket(url);
        ws.onopen = () => {
            status.value = 'open';
        };
        ws.onmessage = (ev: MessageEvent) => {
            try {
                lastMessage.value = typeof ev.data === 'string' ? ev.data : JSON.stringify(ev.data);
            } catch (_) {
                lastMessage.value = String(ev.data);
            }
        };
        ws.onclose = () => {
            status.value = 'closed';
        };
        ws.onerror = () => {
            status.value = 'error';
        };
    } catch (_) {
        status.value = 'error';
    }
};

onMounted(connect);

watch(() => props.token.token, () => {
    connect();
});

onBeforeUnmount(() => {
    if (ws) {
        ws.close();
        ws = null;
    }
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
            'text-green-600': status === 'open',
            'text-red-600': status === 'error',
            'text-muted-foreground': status === 'closed' || status === 'idle',
          }"
                >{{ status }}</span>
            </div>
        </div>

        <div class="rounded-md border p-3 text-sm">
            <div class="mb-2 text-xs text-muted-foreground">Last message</div>
            <pre class="max-h-80 overflow-auto whitespace-pre-wrap break-all"><code>{{ lastMessage || 'No messages yet.'
                }}</code></pre>
        </div>
    </div>
</template>
