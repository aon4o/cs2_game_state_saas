<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import PlaceholderPattern from '../components/PlaceholderPattern.vue';
import IntegrationCounters from '@/components/IntegrationCounters.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import ScrollArea from '@/components/ui/ScrollArea.vue';
import { ref } from 'vue';
import IntegrationSocket from '@/components/IntegrationSocket.vue';

const props = defineProps<{
    integrations: Array<{
        id: number;
        name: string;
        token: string;
        public: boolean;
    }>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url
    }
];

const activeTokenId = ref<number | null>(props.integrations?.[0]?.id ?? null);
const manualToken = ref<string>('');
const manualActiveToken = ref<null | { id: number; name: string; token: string; public: boolean }>(null);

// Track which token was just copied to show feedback on the button
const copiedTokenId = ref<number | null>(null);

const setActive = (id: number) => {
    manualActiveToken.value = null; // switching to a saved token clears manual selection
    activeTokenId.value = id;
};

const copyToken = async (t: { id: number; token: string }): Promise<void> => {
    try {
        await navigator.clipboard.writeText(t.token);
        copiedTokenId.value = t.id;
        setTimeout(() => {
            if (copiedTokenId.value === t.id) {
                copiedTokenId.value = null;
            }
        }, 1500);
    } catch (_) {
        // noop
    }
};

const useManualToken = (): void => {
    const token = manualToken.value.trim();
    if (!token) {
        return;
    }
    manualActiveToken.value = {
        id: -1,
        name: 'Manual token',
        token,
        public: false
    };
    activeTokenId.value = null; // ensure manual takes precedence
};

const activeIntegration = () => manualActiveToken.value || props.integrations.find(t => t.id === activeTokenId.value) || null;
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                <div
                    class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
                >
                    <PlaceholderPattern />
                </div>
                <div
                    class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border p-4 flex h-full min-h-0 flex-col"
                >
                    <h3 class="mb-2 text-sm font-medium">Your Integrations</h3>
                    <div v-if="!props.integrations || props.integrations.length === 0"
                         class="text-sm text-muted-foreground">
                        No tokens yet.
                    </div>
                    <ScrollArea v-else class="flex-1 min-h-0 pr-1">
                        <ul class="flex flex-col gap-2">
                            <li v-for="t in props.integrations" :key="t.id"
                                class="flex items-center justify-between gap-2">
                                <div class="truncate text-sm">{{ t.name }}</div>
                                <div class="flex items-center gap-2">
                                    <Button size="sm" variant="outline" @click="copyToken(t)">
                                        {{ copiedTokenId === t.id ? 'Copied' : 'Copy' }}
                                    </Button>
                                    <Button size="sm" variant="outline" @click="setActive(t.id)">Show</Button>
                                </div>
                            </li>
                        </ul>
                    </ScrollArea>

                    <div class="mt-4 border-t border-sidebar-border/70 pt-4 dark:border-sidebar-border">
                        <div class="mb-2 text-xs font-medium text-muted-foreground">Use a token manually</div>
                        <div class="flex items-center gap-2">
                            <Input
                                v-model="manualToken"
                                type="text"
                                placeholder="Enter token..."
                                class="flex-1"
                            />
                            <Button size="sm" @click="useManualToken" :disabled="!manualToken.trim()">
                                Use token
                            </Button>
                        </div>
                    </div>
                </div>
                <div
                    class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
                >
                    <IntegrationCounters :integrations="props.integrations" />
                </div>
            </div>
            <div
                class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 md:min-h-min dark:border-sidebar-border p-4"
            >
                <template v-if="activeIntegration()">
                    <IntegrationSocket
                        v-if="activeIntegration()"
                        :key="activeIntegration()?.id"
                        :integration="activeIntegration()"
                    />
                </template>
                <template v-else>
                    <PlaceholderPattern />
                </template>
            </div>
        </div>
    </AppLayout>
</template>
