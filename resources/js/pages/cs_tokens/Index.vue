<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import cs_tokens from '@/routes/cs_tokens';
import { Button } from '@/components/ui/button';
import { type BreadcrumbItem } from '@/types';
import { Form, Head, Link } from '@inertiajs/vue3';
import { Eye, EyeOff } from 'lucide-vue-next';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url
    },
    {
        title: 'Integrations',
        href: cs_tokens.index().url
    }
];

const props = defineProps<{
    cs_tokens: Array<{
        id: number;
        name: string;
        token: string;
        public: boolean;
        created_at: string;
        updated_at: string;
    }>;
}>();
</script>

<template>
    <Head title="Integrations" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div class="flex items-center justify-between">
                <h1 class="text-lg font-semibold">Integrations</h1>
                <Link :href="cs_tokens.create()">
                    <Button size="sm">New Token</Button>
                </Link>
            </div>

            <div class="overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                <table class="w-full text-left text-sm">
                    <thead class="bg-muted/50">
                        <tr>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Token</th>
                            <th class="px-4 py-3">Public</th>
                            <th class="px-4 py-3">Created</th>
                            <th class="px-4 py-3">Updated</th>
                            <th class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="t in props.cs_tokens" :key="t.id" class="border-t">
                            <td class="px-4 py-3"><Link :href="cs_tokens.show(t.id)">{{ t.name }}</Link></td>
                            <td class="px-4 py-3 font-mono">{{ t.token.slice(0, 6) }}••••{{ t.token.slice(-4) }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center">
                                    <Eye v-if="t.public" class="h-4 w-4 text-green-600" aria-label="Public" />
                                    <EyeOff v-else class="h-4 w-4 text-red-600" aria-label="Private" />
                                </span>
                            </td>
                            <td class="px-4 py-3">{{ new Date(t.created_at).toLocaleString() }}</td>
                            <td class="px-4 py-3">{{ new Date(t.updated_at).toLocaleString() }}</td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <Link :href="cs_tokens.edit(t.id)">Edit</Link>
                                    <Form :action="cs_tokens.destroy.url(t.id)" method="delete">
                                        <Button variant="destructive" size="sm">Delete</Button>
                                    </Form>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!props.cs_tokens || props.cs_tokens.length === 0">
                            <td colspan="6" class="px-4 py-6 text-center text-muted-foreground">No integrations yet.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>
