<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Label } from '@/components/ui/label';
import { computed, reactive, ref } from 'vue';
import { CheckCircle } from 'lucide-vue-next';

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

// Available data keys with explanations
const options = [
    { key: 'map_round_wins', label: 'Map round wins', help: 'History of round wins.' },
    { key: 'map', label: 'Map', help: 'Mode, map, phase, team scores.' },
    { key: 'player_id', label: 'Player ID', help: 'Steam ID of the player.' },
    { key: 'player_match_stats', label: 'Player match stats', help: 'Scoreboard info.' },
    { key: 'player_state', label: 'Player state', help: 'Armor, flashed, equip value, health, etc.' },
    { key: 'player_weapons', label: 'Player weapons', help: 'List of player weapons and their state.' },
    { key: 'provider', label: 'Provider', help: 'Info about the game providing data.' },
    { key: 'round', label: 'Round', help: 'Round phase and the winning team.' }
] as const;

type OptionKey = typeof options[number]['key'];

const selected = reactive<Record<OptionKey, boolean>>({
    map_round_wins: true,
    map: true,
    player_id: true,
    player_match_stats: true,
    player_state: true,
    player_weapons: true,
    provider: true,
    round: true
});

const origin = typeof window !== 'undefined' ? window.location.origin : '';

const cfgFileName = computed(() => {
    const slug = props.integration.name
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '_')
        .replace(/^_+|_+$/g, '');
    return `gamestate_integration_${slug}.cfg`;
});

const configText = computed(() => {
    const dataLines = options
        .map(o => `        "${o.key}" "${selected[o.key] ? '1' : '0'}"`)
        .join('\n');

    return `
"${props.integration.name}"
{
    "uri" "${origin}/events"
    "timeout" "5.0"
    "buffer"  "0.1"
    "throttle" "0.1"
    "heartbeat" "30.0"
    "auth"
    {
        "token" "${props.integration.token}"
    }
    "data"
    {
${dataLines}
    }
}`;
});

const copied = ref(false);
const copyConfig = async () => {
    try {
        await navigator.clipboard.writeText(configText.value);
        copied.value = true;
        setTimeout(() => (copied.value = false), 1500);
    } catch (_) {
        // noop
    }
};

// Copy filename state & handler
const copiedName = ref(false);
const copyFileName = async () => {
    try {
        await navigator.clipboard.writeText(cfgFileName.value);
        copiedName.value = true;
        setTimeout(() => (copiedName.value = false), 1500);
    } catch (_) {
        // noop
    }
};

// Wizard state
const started = ref(false);
const step = ref(1);
const totalSteps = 4;
const isFirst = computed(() => step.value === 1);
const isLast = computed(() => step.value === totalSteps);

const start = () => {
    started.value = true;
    step.value = 1;
};

const next = () => {
    if (step.value < totalSteps) {
        step.value++;
    }
};

const prev = () => {
    if (step.value > 1) {
        step.value--;
    }
};
</script>

<template>
    <div class="mt-8 space-y-4">
        <h2 class="text-lg font-semibold">Integration instructions</h2>

        <!-- Start Screen -->
        <div v-if="!started"
             class="rounded-xl border border-sidebar-border/70 p-6 text-center dark:border-sidebar-border">
            <p class="mb-4 text-sm text-muted-foreground">Follow a short, guided tutorial to set up your game
                integration.</p>
            <Button @click="start">Start</Button>
        </div>

        <!-- Wizard Steps -->
        <div v-else class="space-y-4">
            <ol class="space-y-4">
                <!-- Step 1 -->
                <li v-if="step === 1" class="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
                    <div class="flex items-start gap-3">
                        <div
                            class="flex h-6 w-6 items-center justify-center rounded-full bg-muted text-sm font-semibold">
                            1
                        </div>
                        <div class="w-full">
                            <div class="font-medium">Create a config file</div>
                            <div class="mt-2 rounded-md border bg-muted/50 p-3">
                                <div class="flex items-center justify-between gap-3">
                                    <code class="font-mono text-base sm:text-lg">{{ cfgFileName }}</code>
                                    <Button size="sm" variant="outline" @click="copyFileName">
                                        {{ copiedName ? 'Copied' : 'Copy' }}
                                    </Button>
                                </div>
                                <div class="mt-1 text-xs text-muted-foreground">Place this file in your game's cfg
                                    folder.
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- Step 2 -->
                <li v-if="step === 2" class="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
                    <div class="flex items-start gap-3">
                        <div
                            class="flex h-6 w-6 items-center justify-center rounded-full bg-muted text-sm font-semibold">
                            2
                        </div>
                        <div class="w-full">
                            <div class="mb-3 font-medium">Choose what data to send and paste this into the file</div>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <div v-for="opt in options" :key="opt.key" class="flex items-start gap-3">
                                    <Checkbox :id="opt.key" v-model="selected[opt.key]" />
                                    <div>
                                        <Label :for="opt.key" class="cursor-pointer">{{ opt.label }}</Label>
                                        <div class="text-xs text-muted-foreground">{{ opt.help }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6">
                                <div class="mb-2 flex items-center justify-between">
                                    <div class="text-sm text-muted-foreground">Game State Integration config</div>
                                    <Button size="sm" variant="outline" @click="copyConfig">
                                        {{ copied ? 'Copied' : 'Copy' }}
                                    </Button>
                                </div>
                                <pre class="max-h-[420px] overflow-auto rounded-md bg-muted p-3 text-sm">
                                    <code>{{ configText }}</code>
                                </pre>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- Step 3 -->
                <li v-if="step === 3" class="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
                    <div class="flex items-start gap-3">
                        <div
                            class="flex h-6 w-6 items-center justify-center rounded-full bg-muted text-sm font-semibold">
                            3
                        </div>
                        <div>
                            <div class="font-medium">Restart your game</div>
                            <div class="text-sm text-muted-foreground">Launch or restart Counter-Strike to load the new
                                integration.
                            </div>
                        </div>
                    </div>
                </li>

                <!-- Step 4 -->
                <li v-if="step === 4" class="rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
                    <div class="flex items-start gap-3">
                        <div
                            class="flex h-6 w-6 items-center justify-center rounded-full bg-muted text-sm font-semibold">
                            4
                        </div>
                        <div class="w-full text-center">
                            <div class="font-medium">Done</div>
                            <div class="my-4 flex items-center justify-center">
                                <CheckCircle class="h-16 w-16 text-green-600" aria-label="Completed" />
                            </div>
                            <div class="text-sm text-muted-foreground">You should start seeing events when you join a
                                match.
                            </div>
                        </div>
                    </div>
                </li>
            </ol>

            <!-- Controls -->
            <div class="flex items-center justify-between pt-2">
                <Button variant="outline" @click="prev" :disabled="isFirst">Previous</Button>
                <Button @click="next" :disabled="isLast">{{ isLast ? 'Done' : 'Next' }}</Button>
            </div>
        </div>
    </div>
</template>
