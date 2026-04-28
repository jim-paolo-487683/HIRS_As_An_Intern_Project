<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import type { Edge, Node } from '@vue-flow/core';
import { VueFlow, useVueFlow } from '@vue-flow/core';
import { Maximize, Moon, Sun } from 'lucide-vue-next';
import { computed, markRaw, nextTick, ref, watch } from 'vue';
import { toast } from 'vue-sonner';

// Layouts & Routes
import AppLayout from '@/layouts/AppLayout.vue';
import { organization_units } from '@/routes';
import type { BreadcrumbItem } from '@/types';

// Components
import SpecialEdge from '@/components/Vueflow/SpecialEdge.vue';
import SpecialNode from '@/components/Vueflow/SpecialNode.vue';
import UnitDialog from '@/components/Vueflow/UnitDialog.vue';
import UnitSheet from '@/components/Vueflow/UnitSheet.vue';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Organization Chart', href: organization_units().url },
];

// Types
interface OrganizationalUnit {
    uuid: string;
    parent_id?: string | null;
    name: string;
    type: string;
    code?: string;
}

interface Organization {
    uuid: string;
    name: string;
    code: string;
}

interface Position {
    uuid: string;
    name: string;
    slots: number;
}

interface Asset {
    uuid: string;
    name: string;
    category: string;
    quantity: number;
}

interface Pagination<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

interface SelectedUnit {
    uuid: string;
    label: string;
    type: string;
    code?: string;
}

const props = defineProps<{
    organization: Organization;
    organizationalUnits: OrganizationalUnit[];
    selectedUnit?: SelectedUnit | null;
    positions?: Pagination<Position>;
    assets?: Pagination<Asset>;
}>();

console.log('Props:', {
    selectedUnit: props.selectedUnit,
    positions: props.positions,
    assets: props.assets,
});

const { fitView, onPaneReady } = useVueFlow();

// --- Configuration ---
const NODE_WIDTH = 280;
const GAP_X = 60; // Slightly reduced for tighter horizontal layout
const GAP_Y = 200; // Slightly reduced for better vertical flow

const typeColors: Record<string, string> = {
    organization:
        'border-slate-800 bg-slate-800 text-white dark:border-slate-200 dark:bg-slate-200 dark:text-slate-900',
    division:
        'border-blue-500 bg-blue-50 text-blue-700 dark:bg-blue-950/30 dark:text-blue-400',
    department:
        'border-emerald-500 bg-emerald-50 text-emerald-700 dark:bg-emerald-950/30 dark:text-emerald-400',
    area: 'border-violet-500 bg-violet-50 text-violet-700 dark:bg-violet-950/30 dark:text-violet-400',
    section:
        'border-amber-500 bg-amber-50 text-amber-700 dark:bg-amber-950/30 dark:text-amber-400',
};

// --- State ---
const isDarkMode = ref(false);
const isDialogOpen = ref(false);
// --- Additional State ---
const isSheetOpen = ref(false); // Controls the Unit Drawer
const dialogMode = ref<'create' | 'edit'>('create');
const selectedUnit = ref<any>(null);
const parentUnitForCreation = ref<any>(null);
const unitHasChildren = ref(false);

const nodeTypes = { special: markRaw(SpecialNode) };
const edgeTypes = { special: markRaw(SpecialEdge) };

watch(isSheetOpen, (newValue) => {
    // Only trigger when the sheet is closing
    if (!newValue) {
        router.visit('/organizational-chart', {
            method: 'get',
            replace: true,
            preserveState: true,
            preserveScroll: true,
            only: [], // Don't re-fetch chart data
            onStart: () => {
                // Optional: show a message that we are returning
                toast.info('Unloading unit data...', {
                    duration: 1000, // Very short, just a "pulse"
                });
            },
            onSuccess: () => {
                // Clear any leftover data if necessary
                console.log('URL synced back to chart');
            },
        });
    }
});
// --- Logic ---
const handleNodeAction = (
    action: 'create' | 'edit' | 'delete' | 'view', // Added 'view'
    nodeData: any,
) => {
    if (action === 'delete') return;

    if (action === 'view') {
        // 1. Set basic info immediately for UI responsiveness
        selectedUnit.value = nodeData;
        let toastId: any = null;

        // 2. Fetch the specific data for this unit
        router.get(
            `/organizational-units/${nodeData.uuid}`,
            {},
            {
                preserveState: true,
                preserveScroll: true,
                only: ['selectedUnit', 'positions', 'assets'],
                onBefore: () => {
                    // Show a loading toast and store the ID to dismiss it later
                    toastId = toast.loading(
                        `Loading details for ${nodeData.name}...`,
                    );
                },
                onSuccess: () => {
                    isSheetOpen.value = true;
                    toast.dismiss(toastId);
                },
                onError: () => {
                    toast.error('Failed to load unit details.', {
                        id: toastId,
                    });
                },
                onFinish: () => {
                    // Fallback to ensure toast is gone
                    if (toastId) toast.dismiss(toastId);
                },
            },
        );
        return;
    }

    // Logic for Create/Edit Dialogs
    dialogMode.value = action as 'create' | 'edit';
    if (action === 'create') {
        selectedUnit.value = null;
        parentUnitForCreation.value = nodeData;
        unitHasChildren.value = false;
        isDialogOpen.value = true;
    } else {
        selectedUnit.value = nodeData;
        parentUnitForCreation.value = null;
        const children = hierarchy.value.get(nodeData.uuid) || [];
        unitHasChildren.value = children.length > 0;
        isDialogOpen.value = true;
    }
};

// 1. Map the hierarchy using a Map for O(n) performance
const hierarchy = computed(() => {
    const map = new Map<string, OrganizationalUnit[]>();
    const rootUuid = props.organization?.uuid;

    if (!rootUuid) return map;

    // Bucket units by their parent_id
    props.organizationalUnits.forEach((unit) => {
        // If no parent_id, they belong to the Organization Root
        const key = unit.parent_id || rootUuid;
        const list = map.get(key) || [];
        list.push(unit);
        map.set(key, list);
    });
    return map;
});

const getSubtreeWidth = (nodeId: string): number => {
    const children = hierarchy.value.get(nodeId) || [];
    if (!children.length) return NODE_WIDTH;
    const width =
        children.reduce((sum, child) => sum + getSubtreeWidth(child.uuid), 0) +
        (children.length - 1) * GAP_X;
    return Math.max(NODE_WIDTH, width);
};
// 2. Generate Nodes using the Root Node as the starting point
const nodes = computed<Node[]>(() => {
    const result: Node[] = [];
    if (!props.organization?.uuid) return result;

    const traverse = (
        unit: any,
        type: string,
        centerX: number,
        y: number,
        isOrg = false,
    ) => {
        const lowerType = type.toLowerCase();

        result.push({
            id: unit.uuid,
            type: 'special',
            position: { x: centerX - NODE_WIDTH / 2, y },
            data: {
                ...unit,
                label: unit.name,
                type: lowerType,
                isOrganization: isOrg,
                onAction: handleNodeAction,
            },
        });

        const children = hierarchy.value.get(unit.uuid) || [];
        if (!children.length) return;

        const totalWidth = getSubtreeWidth(unit.uuid);
        let cursorX = centerX - totalWidth / 2;

        children.forEach((child) => {
            const childWidth = getSubtreeWidth(child.uuid);
            traverse(child, child.type, cursorX + childWidth / 2, y + GAP_Y);
            cursorX += childWidth + GAP_X;
        });
    };

    // Start with the Organization passed from the Controller
    traverse(props.organization, 'organization', 0, 50, true);
    return result;
});

const edges = computed<Edge[]>(() => {
    const rootUuid = props.organization?.uuid;
    if (!rootUuid) return [];

    return props.organizationalUnits.map((unit) => ({
        id: `e-${unit.parent_id || rootUuid}-${unit.uuid}`,
        source: unit.parent_id || rootUuid,
        target: unit.uuid,
        type: 'special',
        animated: true,
    }));
});

onPaneReady(() => fitView({ padding: 0.2, duration: 800 }));
watch(nodes, async () => {
    await nextTick();
    fitView({ padding: 0.2, duration: 800 });
});
</script>
<template>
    <Head title="Organization Chart" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            :class="[
                'relative h-[80vh] overflow-hidden rounded-xl border transition-all duration-500',
                isDarkMode
                    ? 'dark border-slate-800 bg-slate-950'
                    : 'border-slate-200 bg-slate-50',
            ]"
        >
            <div class="absolute top-6 right-6 z-10 flex gap-2">
                <button
                    @click="isDarkMode = !isDarkMode"
                    class="flex h-10 w-10 items-center justify-center rounded-lg border bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800"
                >
                    <component
                        :is="isDarkMode ? Sun : Moon"
                        :size="18"
                        :class="
                            isDarkMode ? 'text-amber-400' : 'text-slate-600'
                        "
                    />
                </button>
                <button
                    @click="() => fitView({ duration: 600 })"
                    class="flex h-10 w-10 items-center justify-center rounded-lg border bg-white shadow-sm dark:border-slate-700 dark:bg-slate-800"
                >
                    <Maximize
                        :size="18"
                        class="text-slate-600 dark:text-slate-400"
                    />
                </button>
            </div>

            <VueFlow
                :nodes="nodes"
                :edges="edges"
                :node-types="nodeTypes"
                :edge-types="edgeTypes"
                :nodes-draggable="false"
                :nodes-connectable="false"
            />

            <div
                class="absolute right-6 bottom-6 z-10 flex flex-col gap-2 rounded-lg border bg-white/90 p-3 shadow-sm backdrop-blur dark:border-slate-700 dark:bg-slate-900/90"
            >
                <p
                    class="text-[10px] font-bold tracking-wider text-slate-500 uppercase dark:text-slate-400"
                >
                    Unit Colors
                </p>
                <div
                    v-for="(color, type) in typeColors"
                    :key="type"
                    class="flex items-center gap-2"
                >
                    <div
                        :class="[
                            'h-3 w-3 rounded-full border',
                            color.split(' ')[0],
                            color.split(' ')[1],
                        ]"
                    />
                    <span
                        class="text-xs text-slate-700 capitalize dark:text-slate-300"
                        >{{ type }}</span
                    >
                </div>
            </div>
        </div>

        <UnitDialog
            v-model:open="isDialogOpen"
            :mode="dialogMode"
            :unit="selectedUnit"
            :parentUnit="parentUnitForCreation"
            :has-children="unitHasChildren"
        />
        <UnitSheet
            v-if="selectedUnit"
            v-model:open="isSheetOpen"
            :unit="selectedUnit"
            :positions="positions"
            :assets="assets"
        />
    </AppLayout>
</template>

<style>
@import '@vue-flow/core/dist/style.css';
@import '@vue-flow/core/dist/theme-default.css';

.vue-flow__node-special {
    background: transparent !important;
    border: none !important;
    padding: 0 !important;
}

.vue-flow__edge-path {
    stroke: #cbd5e1;
    stroke-width: 2.5;
}

.dark .vue-flow__edge-path {
    stroke: #334155;
}
</style>
