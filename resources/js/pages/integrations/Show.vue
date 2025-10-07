<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import integrations from '@/routes/integrations';
import { Button } from '@/components/ui/button';
import { Form, Head, Link } from '@inertiajs/vue3';
import type { BreadcrumbItem } from '@/types';
import { ref } from 'vue';
import IntegrationConfigInstructions from '@/components/IntegrationConfigInstructions.vue';
import { Eye, EyeOff } from 'lucide-vue-next';

const props = defineProps<{
    integration: {
        id: number;
        name: string;
        token: string;
        public: boolean;
        created_at: string;
        updated_at: string;
    };
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: dashboard().url },
    { title: 'Integrations', href: integrations.index().url },
    { title: props.integration.name, href: integrations.show(props.integration.id).url }
];

const copied = ref(false);
const copyToken = async () => {
    try {
        await navigator.clipboard.writeText(props.integration.token);
        copied.value = true;
        setTimeout(() => (copied.value = false), 1500);
    } catch (_) {
        // noop
    }
};
</script>

<template>
    <Head :title="`Token: ${props.integration.name}`" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto w-full max-w-3xl p-4">
            <div class="mb-6 flex items-center justify-between">
                <h1 class="text-xl font-semibold">{{ props.integration.name }}</h1>
                <div class="flex items-center gap-2">
                    <Link :href="integrations.edit(props.integration.id)">
                        <Button size="sm">Edit</Button>
                    </Link>
                    <Form :action="integrations.destroy.url(props.integration.id)" method="delete">
                        <Button variant="destructive" size="sm">Delete</Button>
                    </Form>
                </div>
            </div>

            <div class="overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                <div class="grid gap-0 divide-y">
                    <div class="flex items-center justify-between px-4 py-3">
                        <div class="text-sm text-muted-foreground">Token</div>
                        <div class="flex items-center gap-2">
                            <code class="font-mono text-sm">{{ props.integration.token }}</code>
                            <Button size="sm" variant="outline" @click="copyToken">
                                {{ copied ? 'Copied' : 'Copy' }}
                            </Button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between px-4 py-3">
                        <div class="text-sm text-muted-foreground">Visibility</div>
                        <div class="flex items-center gap-2 text-sm">
                            <Eye v-if="props.integration.public" class="h-4 w-4 text-green-600" aria-label="Public" />
                            <EyeOff v-else class="h-4 w-4 text-red-600" aria-label="Private" />
                            <span>{{ props.integration.public ? 'Public' : 'Private' }}</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between px-4 py-3">
                        <div class="text-sm text-muted-foreground">Created</div>
                        <div class="text-sm">{{ new Date(props.integration.created_at).toLocaleString() }}</div>
                    </div>
                    <div class="flex items-center justify-between px-4 py-3">
                        <div class="text-sm text-muted-foreground">Updated</div>
                        <div class="text-sm">{{ new Date(props.integration.updated_at).toLocaleString() }}</div>
                    </div>
                </div>
            </div>

            <IntegrationConfigInstructions :integration="props.integration" />

            <div class="mt-6">
                <Link :href="integrations.index()" class="text-sm text-muted-foreground hover:underline">Back to list
                </Link>
            </div>
        </div>
    </AppLayout>
</template>
