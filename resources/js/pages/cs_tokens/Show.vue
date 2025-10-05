<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import cs_tokens from '@/routes/cs_tokens';
import { Button } from '@/components/ui/button';
import { Form, Head, Link } from '@inertiajs/vue3';
import type { BreadcrumbItem } from '@/types';
import { ref } from 'vue';
import CsTokenConfigInstructions from '@/components/CsTokenConfigInstructions.vue';
import { Eye, EyeOff } from 'lucide-vue-next';

const props = defineProps<{
    cs_token: {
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
    { title: 'Integrations', href: cs_tokens.index().url },
    { title: props.cs_token.name, href: cs_tokens.show(props.cs_token.id).url }
];

const copied = ref(false);
const copyToken = async () => {
    try {
        await navigator.clipboard.writeText(props.cs_token.token);
        copied.value = true;
        setTimeout(() => (copied.value = false), 1500);
    } catch (_) {
        // noop
    }
};
</script>

<template>
    <Head :title="`Token: ${props.cs_token.name}`" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto w-full max-w-3xl p-4">
            <div class="mb-6 flex items-center justify-between">
                <h1 class="text-xl font-semibold">{{ props.cs_token.name }}</h1>
                <div class="flex items-center gap-2">
                    <Link :href="cs_tokens.edit(props.cs_token.id)">
                        <Button size="sm">Edit</Button>
                    </Link>
                    <Form :action="cs_tokens.destroy.url(props.cs_token.id)" method="delete">
                        <Button variant="destructive" size="sm">Delete</Button>
                    </Form>
                </div>
            </div>

            <div class="overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                <div class="grid gap-0 divide-y">
                    <div class="flex items-center justify-between px-4 py-3">
                        <div class="text-sm text-muted-foreground">Token</div>
                        <div class="flex items-center gap-2">
                            <code class="font-mono text-sm">{{ props.cs_token.token }}</code>
                            <Button size="sm" variant="outline" @click="copyToken">
                                {{ copied ? 'Copied' : 'Copy' }}
                            </Button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between px-4 py-3">
                        <div class="text-sm text-muted-foreground">Visibility</div>
                        <div class="flex items-center gap-2 text-sm">
                            <Eye v-if="props.cs_token.public" class="h-4 w-4 text-green-600" aria-label="Public" />
                            <EyeOff v-else class="h-4 w-4 text-red-600" aria-label="Private" />
                            <span>{{ props.cs_token.public ? 'Public' : 'Private' }}</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between px-4 py-3">
                        <div class="text-sm text-muted-foreground">Created</div>
                        <div class="text-sm">{{ new Date(props.cs_token.created_at).toLocaleString() }}</div>
                    </div>
                    <div class="flex items-center justify-between px-4 py-3">
                        <div class="text-sm text-muted-foreground">Updated</div>
                        <div class="text-sm">{{ new Date(props.cs_token.updated_at).toLocaleString() }}</div>
                    </div>
                </div>
            </div>

            <CsTokenConfigInstructions :csToken="props.cs_token" />

            <div class="mt-6">
                <Link :href="cs_tokens.index()" class="text-sm text-muted-foreground hover:underline">Back to list
                </Link>
            </div>
        </div>
    </AppLayout>
</template>
