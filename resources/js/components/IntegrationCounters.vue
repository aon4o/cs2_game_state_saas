<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps<{
    integrations: Array<{
        id: number
        public: boolean
    }>
}>();

const total = computed(() => props.integrations?.length ?? 0);
const publicCount = computed(() => props.integrations?.filter(t => t.public).length ?? 0);
const privateCount = computed(() => props.integrations?.filter(t => !t.public).length ?? 0);
</script>

<template>
    <div class="relative flex h-full w-full flex-col">
        <!-- Top total -->
        <div class="flex-1 p-4">
            <div class="text-sm text-muted-foreground">Integrations</div>
            <div class="mt-1 text-4xl font-semibold">{{ total }}</div>
        </div>

        <!-- Bottom split -->
        <div class="grid grid-cols-2 border-t border-sidebar-border/70 text-sm dark:border-sidebar-border">
            <div class="p-4">
                <div class="text-muted-foreground">Public</div>
                <div class="mt-1 text-2xl font-medium">{{ publicCount }}</div>
            </div>
            <div class="p-4 border-l border-sidebar-border/70 dark:border-sidebar-border">
                <div class="text-muted-foreground">Private</div>
                <div class="mt-1 text-2xl font-medium">{{ privateCount }}</div>
            </div>
        </div>
    </div>
</template>
