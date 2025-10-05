<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import PlaceholderPattern from '../components/PlaceholderPattern.vue';
import IntegrationCounters from '@/components/IntegrationCounters.vue';
import { Button } from '@/components/ui/button';
import { ref } from 'vue';
import CsTokenSocket from '@/components/CsTokenSocket.vue';

const props = defineProps<{
    cs_tokens: Array<{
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

const activeTokenId = ref<number | null>(props.cs_tokens?.[0]?.id ?? null);
const setActive = (id: number) => (activeTokenId.value = id);
const activeToken = () => props.cs_tokens.find(t => t.id === activeTokenId.value) || null;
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
                    class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border p-4"
                >
                    <h3 class="mb-2 text-sm font-medium">Your Integrations</h3>
                    <div v-if="!props.cs_tokens || props.cs_tokens.length === 0" class="text-sm text-muted-foreground">
                        No tokens yet.
                    </div>
                    <ul v-else class="flex flex-col gap-2">
                        <li v-for="t in props.cs_tokens" :key="t.id" class="flex items-center justify-between gap-2">
                            <div class="truncate text-sm">{{ t.name }}</div>
                            <Button size="sm" variant="outline" @click="setActive(t.id)">Show</Button>
                        </li>
                    </ul>
                </div>
                <div
                    class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
                >
                    <IntegrationCounters :cs-tokens="props.cs_tokens" />
                </div>
            </div>
            <div
                class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 md:min-h-min dark:border-sidebar-border p-4"
            >
                <template v-if="activeToken()">
                    <CsTokenSocket
                        v-if="activeToken()"
                        :key="activeToken()?.id"
                        :token="activeToken()"
                    />
                </template>
                <template v-else>
                    <PlaceholderPattern />
                </template>
            </div>
        </div>
    </AppLayout>
</template>
