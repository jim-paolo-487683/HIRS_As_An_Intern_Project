<script setup lang="ts">
import { organization_delete } from '@/routes';
import { router } from '@inertiajs/vue3';
import { Handle, Position, type NodeProps } from '@vue-flow/core';
import {
    Building2,
    Component,
    Layers,
    Map as MapIcon,
    Network,
} from 'lucide-vue-next';
import { computed } from 'vue';
import { toast } from 'vue-sonner';
import DotDropDownMenu from './DotDropDownMenu.vue';

const props = defineProps<NodeProps>();

const unitConfig = {
    // Renamed from 'company' to 'organization' to match your traverse logic
    organization: {
        icon: Building2,
        style: 'from-[#1e293b] to-[#0f172a]',
        label: 'Organization',
    },
    department: {
        icon: Network,
        style: 'from-[#349083] to-[#349083]',
        label: 'Department',
    },
    division: {
        icon: Layers,
        style: 'from-[#4f46e5] to-[#3b82f6]',
        label: 'Division',
    },
    area: {
        icon: MapIcon,
        style: 'from-[#8b5cf6] to-[#d946ef]',
        label: 'Area',
    },
    section: {
        icon: Component,
        style: 'from-[#f59e0b] to-[#ef4444]',
        label: 'Section',
    },
};

const config = computed(() => {
    // Ensure lowercase to prevent case-sensitivity mismatches
    const type = props.data.type?.toLowerCase();
    return unitConfig[type as keyof typeof unitConfig] || unitConfig.department;
});

// Sections are terminal units and cannot have children
const canHaveChildren = computed(() => props.data.type !== 'section');

// Inside SpecialNode.vue
const trigger = (action: 'create' | 'edit' | 'view') => {
    props.data.onAction?.(action, props.data);
};
const handleDeleteUnit = (uuid: string) => {
    router.delete(organization_delete({ unit: uuid }).url, {
        onSuccess: () =>
            toast.success('Unit Deleted', {
                description: 'Unit successfully removed.',
            }),
        onError: () =>
            toast.error('Delete Failed', {
                description:
                    'This unit might have children or active dependencies.',
            }),
    });
};
</script>

<template>
    <div
        class="group relative min-w-[260px] rounded-xl p-[1px] transition-all duration-300 hover:scale-105"
        :class="`bg-gradient-to-br ${config.style}`"
    >
        <div
            class="rounded-[11px] bg-white/95 p-4 backdrop-blur-md dark:bg-slate-900/90"
        >
            <Handle
                v-if="!data.isOrganization"
                type="target"
                :position="Position.Top"
                class="!h-2 !w-8 !rounded-full !border-none !bg-slate-300"
            />

            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div
                        :class="`flex h-10 w-10 items-center justify-center rounded-lg bg-gradient-to-br ${config.style} text-white shadow-lg`"
                    >
                        <component
                            :is="config.icon"
                            :size="20"
                            stroke-width="2.5"
                        />
                    </div>

                    <div class="flex flex-col">
                        <span
                            class="mb-1 text-[9px] font-bold tracking-widest text-slate-400 uppercase"
                        >
                            {{ config.label }}
                        </span>
                        <h3
                            class="max-w-[140px] truncate text-sm font-black text-slate-800 dark:text-slate-100"
                        >
                            {{ data.label }}
                        </h3>
                    </div>
                </div>

                <DotDropDownMenu
                    :item="data"
                    :show-create="canHaveChildren"
                    @create="() => trigger('create')"
                    @view="() => trigger('view')"
                    @edit="() => trigger('edit')"
                    @delete="() => handleDeleteUnit(data.uuid)"
                />
            </div>

            <div
                class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 dark:border-slate-800"
            >
                <span
                    class="rounded bg-slate-100 px-2 py-0.5 font-mono text-[10px] font-bold text-slate-500 capitalize"
                >
                    {{ data.code || data.type }}
                </span>
               
            </div>

            <Handle
                v-if="canHaveChildren"
                type="source"
                :position="Position.Bottom"
                class="!h-2 !w-8 !rounded-full !border-none !bg-slate-300"
            />
        </div>
    </div>
</template>
