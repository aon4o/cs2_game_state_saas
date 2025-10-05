<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps<{
  maxHeight?: string | number;
}>();

const styleObj = computed(() => {
  if (!props.maxHeight) {
    return undefined;
  }
  const value = typeof props.maxHeight === 'number' ? `${props.maxHeight}px` : String(props.maxHeight);
  return { maxHeight: value } as Record<string, string> | undefined;
});
</script>

<template>
  <!--
    Reusable scroll container that applies our themed scrollbar styles.
    - Inherit classes from parent via root element.
    - Ensures vertical scrolling, proper flex behavior, and themed scrollbar.
  -->
  <div
    class="min-h-0 overflow-y-auto themed-scrollbar"
    :style="styleObj"
  >
    <slot />
  </div>
</template>
