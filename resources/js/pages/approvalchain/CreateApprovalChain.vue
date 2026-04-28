<script setup lang="ts">
import BaseTitleBar from '@/components/BaseTitleBar.vue';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import {
    FormControl,
    FormField,
    FormItem,
    FormLabel,
} from '@/components/ui/form';
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import AppLayout from '@/layouts/AppLayout.vue';
import { approval_chains, approvalchain_create, approvalchain_store } from '@/routes';
import type { BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { BadgePlusIcon, LucideTrash2 } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import { toast } from 'vue-sonner';
import { router } from '@inertiajs/vue3';
import { ZodNullable } from 'zod';

interface Role {
    id: number;
    uuid: string;
    name: string;
    code: number;
    tag: string
}

interface Unit {
    id: number;
    uuid: string;
    code?: string;
    name: string;
}

interface Feature {
    uuid: string;
    name: string;
}

interface ApprovalLevel {
    id: number; // unique for frontend
    role: string | null;
}

const props = defineProps<{
    roles: Role[];
    units: Unit[];
    features: Feature[];
}>();

console.log('users', props.roles);
// console.log('units', props.units);

/* ----------------------- Breadcrumbs & Page Info ------------------------ */
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Approval Chains', href: approval_chains().url },
    { title: 'Create Approval Chain', href: approvalchain_create().url },
];
const subtitle = 'Define system approval chain and configure steps';

/* ----------------------------- Form State -------------------------------- */
const feature = ref<string | null>(null);
const unit = ref<string | null>(null);
const approvalLevels = ref<ApprovalLevel[]>([]);

/* ------------------------- Computed Properties --------------------------- */
const canAddLevel = computed(() => {
    return Boolean(feature.value && unit.value);
});

/* --------------------------- Methods ------------------------------------ */
function handleAddLevel() {
    if (!canAddLevel.value) {
        toast.warning('Please select Transaction and Unit first.');
        return;
    }

    approvalLevels.value.push({
        id: Date.now(),
        role: null,
    });

    toast.success('Approval level added');
}

function handleSave() {
    if (!feature.value || !unit.value) {
        toast.warning('Please select Transaction and Unit first.');
        return;
    }

    if (approvalLevels.value.length === 0) {
        toast.warning('Please add at least 1 approval level.');
        return;
    }

    // Validate each level
    for (const level of approvalLevels.value) {
        if (!level.role) {
            toast.warning(
                'Each approval level must have a role and required approval count.',
            );
            return;
        }
    }

    // Placeholder for API submission
    toast.success('Approval Chain saved successfully (placeholder)');
    router.post(approvalchain_store(), {
        feature_uuid: feature.value,
        unit_uuid: unit.value,
        steps: approvalLevels.value.map((level, index) => ({
            role_uuid: level.role,
            level: index + 1
        }))
    })
    console.log({
        transaction: feature.value,
        unit: unit.value,
        steps: approvalLevels.value.map((level, index) => ({
            role: level.role,
            level: index + 1
        }))
    });
}
</script>

<template>
    <Head title="Approval Chains" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="px-12">
            <!-- Page Title -->
            <BaseTitleBar title="Approval Chains" :subtitle="subtitle" />

            <!-- Main Content -->
            <div
                class="mt-6 flex flex-col gap-6 px-6 xl:flex-row xl:items-start"
            >
                <!-- LEFT CARD -->
                <Card class="w-full xl:max-w-sm xl:shrink-0">
                    <CardHeader>
                        <CardTitle>Approval Chain Details</CardTitle>
                    </CardHeader>

                    <CardContent>
                        <form>
                            <div class="grid w-full items-center gap-4">
                                <!-- Transaction -->
                                <FormField name="transaction">
                                    <FormItem>
                                        <FormLabel>
                                            Transaction<span
                                                class="text-red-500"
                                                >*</span
                                            >
                                        </FormLabel>
                                        <Select v-model="feature">
                                            <FormControl>
                                                <SelectTrigger class="w-full">
                                                    <SelectValue
                                                        placeholder="Select a Transaction"
                                                    />
                                                </SelectTrigger>
                                            </FormControl>
                                            <SelectContent>
                                                <SelectGroup>
                                                    <SelectItem
                                                        v-for="feature in features"
                                                        :key="feature.uuid"
                                                        :value="feature.uuid"
                                                    >
                                                        {{ feature.name }}
                                                    </SelectItem>
                                                </SelectGroup>
                                            </SelectContent>
                                        </Select>
                                    </FormItem>
                                </FormField>

                                <!-- Unit -->
                                <FormField name="unit">
                                    <FormItem>
                                        <FormLabel>
                                            Unit<span class="text-red-500"
                                                >*</span
                                            >
                                        </FormLabel>
                                        <Select v-model="unit">
                                            <FormControl>
                                                <SelectTrigger class="w-full">
                                                    <SelectValue
                                                        placeholder="Select a Unit"
                                                    />
                                                </SelectTrigger>
                                            </FormControl>
                                            <SelectContent>
                                                <SelectGroup>
                                                    <SelectItem
                                                        v-for="unitItem in units"
                                                        :key="unitItem.id"
                                                        :value="unitItem.uuid"
                                                    >
                                                        {{ unitItem.name }}
                                                    </SelectItem>
                                                </SelectGroup>
                                            </SelectContent>
                                        </Select>
                                    </FormItem>
                                </FormField>
                            </div>
                        </form>
                    </CardContent>

                    <CardFooter class="flex gap-2">
                        <Button class="flex-1" variant="secondary"
                            >Cancel</Button
                        >
                        <Button
                            class="flex-1"
                            variant="bridge_digital"
                            @click="handleSave"
                        >
                            Save
                        </Button>
                    </CardFooter>
                </Card>

                <!-- RIGHT CARD -->
                <Card class="w-full xl:flex-1">
                    <CardHeader
                        class="flex flex-row items-center justify-between"
                    >
                        <CardTitle>Approver Roles</CardTitle>

                        <Button
                            size="sm"
                            variant="bridge_digital"
                            @click="handleAddLevel"
                        >
                            <BadgePlusIcon />
                            Add Approval Role
                        </Button>
                    </CardHeader>

                    <CardContent>
                        <!-- Empty state -->
                        <div
                            v-if="approvalLevels.length === 0"
                            class="flex h-40 items-center justify-center text-sm text-muted-foreground"
                        >
                            Select Transaction and Unit to start building
                            approval chain
                        </div>

                        <!-- Dynamic approval levels -->
                        <div v-else class="space-y-4">
                            <div
                                v-for="(level, index) in approvalLevels"
                                :key="level.id"
                                class="flex flex-col gap-4 rounded-md border border-dashed p-4"
                            >
                                <!-- Header -->
                                <div class="flex items-center justify-between">
                                    <span class="font-medium"
                                        >Level {{ index + 1 }}</span
                                    >
                                    <Button
                                        size="sm"
                                        variant="destructive"
                                        @click="approvalLevels.splice(index, 1)"
                                    >
                                        <LucideTrash2 />
                                    </Button>
                                </div>

                                <!-- Role + Required Approvals -->
                                <div
                                    class="grid grid-cols-1 gap-4 md:grid-cols-2"
                                >
                                    <!-- Role -->
                                    <FormField
                                        :name="'role-' + level.id"
                                        class="flex-1"
                                    >
                                        <FormItem>
                                            <FormLabel>
                                                Role
                                                <span class="text-red-500"
                                                    >*</span
                                                >
                                            </FormLabel>
                                            <Select v-model="level.role">
                                                <FormControl>
                                                    <SelectTrigger
                                                        class="w-full"
                                                    >
                                                        <SelectValue
                                                            placeholder="Select Role"
                                                        />
                                                    </SelectTrigger>
                                                </FormControl>
                                                <SelectContent>
                                                    <SelectGroup>
                                                        <SelectItem
                                                            v-for="role in roles"
                                                            :key="role.id"
                                                            :value="role.uuid"
                                                        >
                                                            {{ role.name }}
                                                        </SelectItem>
                                                    </SelectGroup>
                                                </SelectContent>
                                            </Select>
                                        </FormItem>
                                    </FormField>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
