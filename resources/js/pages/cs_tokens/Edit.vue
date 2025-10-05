<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import cs_tokens from '@/routes/cs_tokens';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Checkbox } from '@/components/ui/checkbox';
import { Form, Head, Link } from '@inertiajs/vue3';
import type { BreadcrumbItem } from '@/types';
import InputError from '@/components/InputError.vue';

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
    { title: 'Edit', href: cs_tokens.edit(props.cs_token.id).url }
];
</script>

<template>
    <Head title="Edit Integration Token" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto w-full max-w-2xl p-4">
            <h1 class="mb-6 text-xl font-semibold">Edit Integration Token</h1>

            <Form
                :action="cs_tokens.update.url(props.cs_token.id)"
                method="put"
                class="space-y-6"
                v-slot="{ errors, processing }"
            >
                <div class="grid gap-2">
                    <Label for="name">Name</Label>
                    <Input id="name" name="name" type="text" :value="props.cs_token.name" />
                    <InputError :message="errors.name" />
                </div>

                <div class="flex items-center gap-2">
                    <Checkbox id="public" name="public" :checked="props.cs_token.public" />
                    <Label for="public">Public</Label>
                    <InputError :message="errors.public" />
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <Button type="submit">Save</Button>
                    <Link :href="cs_tokens.index()" class="text-sm text-muted-foreground hover:underline">Cancel</Link>
                </div>
            </Form>
        </div>
    </AppLayout>
</template>
