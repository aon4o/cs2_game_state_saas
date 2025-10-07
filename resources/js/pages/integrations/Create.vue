<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import integrations from '@/routes/integrations';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Checkbox } from '@/components/ui/checkbox';
import { Form, Head, Link } from '@inertiajs/vue3';
import type { BreadcrumbItem } from '@/types';
import InputError from '@/components/InputError.vue';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: dashboard().url },
    { title: 'Integrations', href: integrations.index().url },
    { title: 'Create', href: integrations.create().url }
];
</script>

<template>
    <Head title="New Integration Token" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto w-full max-w-2xl p-4">
            <h1 class="mb-6 text-xl font-semibold">Create Integration Token</h1>

            <Form
                :action="integrations.store.url()"
                method="post"
                class="space-y-6"
                v-slot="{ errors, processing }"
            >
                <div class="grid gap-2">
                    <Label for="name">Name</Label>
                    <Input id="name" name="name" type="text" placeholder="My server" autofocus />
                    <InputError :message="errors.name" />
                </div>

                <div class="flex items-center gap-2">
                    <Checkbox id="public" name="public" />
                    <Label for="public">Public</Label>
                    <InputError :message="errors.public" />
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <Button type="submit">Create</Button>
                    <Link :href="integrations.index()" class="text-sm text-muted-foreground hover:underline">Cancel
                    </Link>
                </div>
            </Form>
        </div>
    </AppLayout>
</template>
