<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import {
    Drawer,
    DrawerClose,
    DrawerContent,
    DrawerDescription,
    DrawerHeader,
    DrawerTitle,
} from '@/components/ui/drawer';
import { useEditEmployee } from '@/composables/useEditEmployee';
import { salaryModes } from '@/types/employeeForm';
import {
    Asset,
    AssetsByPosition,
    backgroundDetails,
    documentDetails,
    DocumentsByCategory,
    emergencyDetails,
    Employee,
    employeeDetails,
    Position,
    SalaryGrade,
    Shift,
    statutoryDetails,
    StatutoryInfo,
    Unit,
} from '@/types/employeeInterfaces';
import { motion } from 'motion-v';

import FormSectionHeader from '@/components/FormSectionHeader.vue';
import { Briefcase, FileIcon, User } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';

const props = defineProps<{
    open: boolean;
    employee: Employee | null;
    positions: Position[];
    units: Unit[];
    assets: Asset[];
    shifts: Shift;
    salarygrades: SalaryGrade[];
    documents: DocumentsByCategory;
    statutory_info: StatutoryInfo;
    assetsByPosition: AssetsByPosition;
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'submitted'): void;
}>();
const isOpen = computed({
    get: () => props.open,
    set: (value: boolean) => emit('update:open', value),
});

const localEmployee = ref<Employee | null>(null);

watch(
    () => props.employee,
    (newEmployee) => {
        if (newEmployee) {
            localEmployee.value = { ...newEmployee };
            console.log('EMPLOYEE', localEmployee.value);
        }
    },
    { immediate: true },
);

// ... your existing refs and watches

// Helper function to group assets by position UUID
const assetsByPosition = computed(() => {
    const grouped: Record<string, any[]> = {};

    // Check if employee and asset_assignments exist
    if (!localEmployee.value?.asset_assignments) return grouped;

    localEmployee.value?.asset_assignments.forEach((assignment: any) => {
        // We use position.uuid as the key to match your template logic
        const key = assignment.position?.uuid || 'unassigned';

        if (!grouped[key]) {
            grouped[key] = [];
        }
        grouped[key].push(assignment);
    });

    return grouped;
});

// Helper function to find a document by category within an employee's list
const getEmployeeDocument = (employee: Employee, category: string) => {
    if (!employee.documents) return null;
    return employee.documents.find((doc) => doc.category === category);
};

const { age } = useEditEmployee(localEmployee, props);
</script>

<template>
    <Drawer v-model:open="isOpen">
        <DrawerContent class="h-[96vh] max-h-[96vh]">
            <DrawerHeader class="sticky top-0 z-10 border-b bg-white">
                <div class="flex items-center justify-between">
                    <div>
                        <DrawerTitle class="text-2xl"
                            >Employee File</DrawerTitle
                        >
                        <DrawerDescription v-if="localEmployee">
                            {{ localEmployee.first_name }}
                            {{ localEmployee.last_name }} -
                            {{ localEmployee.employee_id }}
                        </DrawerDescription>
                    </div>
                    <DrawerClose as-child>
                        <button
                            class="rounded-full p-2 transition-colors hover:bg-gray-100"
                        >
                            <X class="h-5 w-5" />
                        </button>
                    </DrawerClose>
                </div>
            </DrawerHeader>

            <div class="h-[calc(96vh-80px)] overflow-y-auto">
                <div class="px-6 py-4" v-if="localEmployee">
                    <motion.div
                        :initial="{ opacity: 0, y: 20 }"
                        :animate="{ opacity: 1, y: 0 }"
                        :transition="{ duration: 0.4, ease: 'easeOut' }"
                    >
                        <div class="space-y-6">
                            <!-- PERSONAL INFORMATION -->
                            <section class="space-y-6">
                                <FormSectionHeader
                                    title="Personal Information"
                                    description="Basic employee personal details"
                                    :icon="User"
                                />

                                <div class="space-y-6">
                                    <div
                                        v-for="section in employeeDetails"
                                        :key="section.groupTitle"
                                    >
                                        <p
                                            class="mb-3 text-xs font-semibold tracking-wider text-gray-600 uppercase"
                                        >
                                            {{ section.groupTitle }}
                                        </p>

                                        <div
                                            class="grid grid-cols-1 gap-4 rounded-lg bg-gray-50/50 p-3 sm:grid-cols-3"
                                        >
                                            <div
                                                v-for="field in section.fields"
                                                :key="field.key"
                                            >
                                                <p
                                                    class="mb-1 text-xs text-gray-500"
                                                >
                                                    {{ field.label }}
                                                </p>
                                                <p
                                                    class="font-medium text-gray-900"
                                                >
                                                    {{
                                                        field.label === 'Age'
                                                            ? (age ?? 'N/A')
                                                            : localEmployee[
                                                                  field.key as keyof Employee
                                                              ] || 'N/A'
                                                    }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <Separator />

                            <!-- EMPLOYMENT INFORMATION -->
                            <section class="space-y-6">
                                <FormSectionHeader
                                    title="Employment Details"
                                    description="Position, assignment, and work classification"
                                    :icon="Briefcase"
                                />

                                <div
                                    class="grid grid-cols-1 gap-4 sm:grid-cols-3"
                                >
                                    <!-- ADD ASSIGNMENT DETAILS DISPLAY IN READ MODE -->
                                    <div
                                        v-if="localEmployee.positions?.length"
                                        class="col-span-full mt-6"
                                    >
                                        <p
                                            class="mb-3 text-sm font-semibold text-gray-700"
                                        >
                                            Position Assignment Details
                                        </p>

                                        <div
                                            v-for="(
                                                position, index
                                            ) in localEmployee.positions"
                                            :key="index"
                                            class="mb-4 space-y-3 rounded-lg border border-gray-200 bg-gray-50/50 p-4"
                                        >
                                            <div
                                                class="flex items-center justify-between border-b pb-2"
                                            >
                                                <h4
                                                    class="text-base font-semibold"
                                                >
                                                    {{ position.name }}
                                                </h4>
                                                <div class="flex gap-2">
                                                    <Badge
                                                        v-if="position.is_fs"
                                                        variant="default"
                                                        class="bg-blue-100 text-blue-700"
                                                    >
                                                        Full-time Substitution
                                                    </Badge>
                                                    <Badge
                                                        :variant="
                                                            position.pivot
                                                                ?.is_primary
                                                                ? 'default'
                                                                : 'outline'
                                                        "
                                                        class="text-xs"
                                                    >
                                                        {{
                                                            position.pivot
                                                                ?.is_primary
                                                                ? 'Primary'
                                                                : 'Secondary'
                                                        }}
                                                    </Badge>
                                                </div>
                                            </div>

                                            <div
                                                class="grid grid-cols-3 gap-3 text-sm"
                                            >
                                                <div>
                                                    <p
                                                        class="mb-1.5 text-xs text-gray-500"
                                                    >
                                                        Salary Grade
                                                    </p>
                                                    <p class="font-medium">
                                                        {{
                                                            salarygrades.find(
                                                                (g) =>
                                                                    g.uuid ===
                                                                    position
                                                                        .pivot
                                                                        ?.salary_grade_id,
                                                            )?.name || 'N/A'
                                                        }}
                                                    </p>
                                                </div>
                                                <div>
                                                    <p
                                                        class="mb-1.5 text-xs text-gray-500"
                                                    >
                                                        Salary
                                                    </p>
                                                    <p class="font-medium">
                                                        ₱{{
                                                            Number(
                                                                position.pivot
                                                                    ?.salary ||
                                                                    0,
                                                            ).toLocaleString()
                                                        }}
                                                    </p>
                                                </div>
                                                <div>
                                                    <p
                                                        class="mb-1.5 text-xs text-gray-500"
                                                    >
                                                        Salary Mode
                                                    </p>
                                                    <p class="font-medium">
                                                        {{
                                                            salaryModes.find(
                                                                (m) =>
                                                                    m.value ===
                                                                    position
                                                                        .pivot
                                                                        ?.salary_mode,
                                                            )?.label || 'N/A'
                                                        }}
                                                    </p>
                                                </div>
                                                <div>
                                                    <p class="text-gray-500">
                                                        Employment Status
                                                    </p>
                                                    <p class="font-medium">
                                                        {{
                                                            position.pivot
                                                                ?.employment_status ||
                                                            'N/A'
                                                        }}
                                                    </p>
                                                </div>

                                                <div>
                                                    <p class="text-gray-500">
                                                        Hazard Pay
                                                    </p>
                                                    <p class="font-medium">
                                                        ₱{{
                                                            Number(
                                                                position.pivot
                                                                    ?.hazard_pay,
                                                            ).toLocaleString()
                                                        }}
                                                    </p>
                                                </div>
                                                <div>
                                                    <p class="text-gray-500">
                                                        Transpo Allowance
                                                    </p>
                                                    <p class="font-medium">
                                                        ₱{{
                                                            Number(
                                                                position.pivot
                                                                    ?.transpo_allowance,
                                                            ).toLocaleString()
                                                        }}
                                                    </p>
                                                </div>
                                                <div>
                                                    <p class="text-gray-500">
                                                        Start Date
                                                    </p>
                                                    <p class="font-medium">
                                                        {{
                                                            position.pivot
                                                                ?.start_date ||
                                                            'N/A'
                                                        }}
                                                    </p>
                                                </div>
                                                <div>
                                                    <p class="text-gray-500">
                                                        End Date
                                                    </p>
                                                    <p class="font-medium">
                                                        {{
                                                            position.pivot
                                                                ?.end_date ||
                                                            'N/A'
                                                        }}
                                                    </p>
                                                </div>
                                                <div
                                                    v-if="
                                                        assetsByPosition[
                                                            position.uuid
                                                        ] &&
                                                        assetsByPosition[
                                                            position.uuid
                                                        ].length > 0
                                                    "
                                                    class="mt-2"
                                                >
                                                    <p
                                                        class="text-sm font-medium text-gray-700"
                                                    >
                                                        Assigned Assets:
                                                    </p>
                                                    <div
                                                        class="mt-1 flex flex-wrap gap-2"
                                                    >
                                                        <Badge
                                                            v-for="assignment in assetsByPosition[
                                                                position.uuid
                                                            ]"
                                                            :key="
                                                                assignment.uuid
                                                            "
                                                            variant="secondary"
                                                            class="text-xs"
                                                        >
                                                            {{
                                                                assignment.asset
                                                                    .name
                                                            }}
                                                            <span
                                                                v-if="
                                                                    assignment
                                                                        .asset
                                                                        .serial_no
                                                                "
                                                                class="ml-1 text-gray-400 opacity-75"
                                                            >
                                                                ({{
                                                                    assignment
                                                                        .asset
                                                                        .serial_no
                                                                }})
                                                            </span>
                                                        </Badge>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <p class="mb-1.5 text-xs text-gray-500">
                                            Shift
                                        </p>
                                        <p class="font-medium">
                                            {{
                                                localEmployee.shift?.name ||
                                                'N/A'
                                            }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="mb-1.5 text-xs text-gray-500">
                                            Date of Hired
                                        </p>
                                        <p class="font-medium">
                                            {{
                                                localEmployee.hire_date || 'N/A'
                                            }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="mb-1.5 text-xs text-gray-500">
                                            Tenure
                                        </p>
                                        <p class="font-medium">
                                            {{ localEmployee.tenure || 'N/A' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="mb-1.5 text-xs text-gray-500">
                                            Status
                                        </p>
                                        <Badge
                                            :variant="
                                                localEmployee.status ===
                                                'active'
                                                    ? 'active'
                                                    : localEmployee.status ===
                                                        'on_leave'
                                                      ? 'on_leave'
                                                      : localEmployee.status ===
                                                          'awol'
                                                        ? 'awol'
                                                        : localEmployee.status ===
                                                            'suspended'
                                                          ? 'suspended'
                                                          : localEmployee.status ===
                                                              'resigned'
                                                            ? 'resigned'
                                                            : localEmployee.status ===
                                                                'terminated'
                                                              ? 'terminated'
                                                              : 'default'
                                            "
                                            class="flex items-center gap-2"
                                        >
                                            {{
                                                localEmployee.status
                                                    .charAt(0)
                                                    .toUpperCase() +
                                                localEmployee.status.slice(1)
                                            }}
                                        </Badge>
                                    </div>
                                </div>
                            </section>
                            <Separator />

                            <section class="space-y-6">
                                <FormSectionHeader
                                    title="Onboarding Requirements"
                                    description="Attach verified medical and legal documents"
                                    :icon="FileIcon"
                                />

                                <div
                                    class="grid grid-cols-1 gap-4 sm:grid-cols-3"
                                >
                                    <div
                                        v-for="field in documentDetails"
                                        :key="field.key"
                                    >
                                        <p class="mb-1.5 text-xs text-gray-500">
                                            {{ field.label }}
                                        </p>

                                        <template
                                            v-if="
                                                getEmployeeDocument(
                                                    localEmployee,
                                                    field.key,
                                                )
                                            "
                                        >
                                            <span
                                                class="flex items-center gap-1.5 rounded-md bg-green-50 px-3 py-1.5 text-sm text-green-700"
                                            >
                                                <FileCheck2
                                                    class="h-4 w-4 flex-shrink-0"
                                                />
                                                <a
                                                    :href="
                                                        getEmployeeDocument(
                                                            localEmployee,
                                                            field.key,
                                                        )?.public_url
                                                    "
                                                    target="_blank"
                                                    class="truncate font-medium hover:underline"
                                                >
                                                    {{
                                                        getEmployeeDocument(
                                                            localEmployee,
                                                            field.key,
                                                        )?.name
                                                    }}
                                                </a>
                                            </span>
                                        </template>

                                        <span
                                            v-else
                                            class="flex items-center gap-1.5 rounded-md bg-gray-100 px-3 py-1.5 text-sm text-gray-500"
                                        >
                                            N/A
                                        </span>
                                    </div>
                                    <div
                                        v-for="field in statutoryDetails"
                                        :key="field.key"
                                    >
                                        <p class="mb-1.5 text-xs text-gray-500">
                                            {{ field.label }}
                                        </p>
                                        <p class="font-medium">
                                            {{
                                                localEmployee?.statutory_info?.[
                                                    field.key
                                                ] || 'N/A'
                                            }}
                                        </p>
                                    </div>
                                </div>
                            </section>
                            <Separator />

                            <!-- IN CASE OF EMERGENCY -->
                            <section class="space-y-6">
                                <FormSectionHeader
                                    title="In Case of Emergency"
                                    description="Emergency contact person and details"
                                    :icon="User"
                                />

                                <div class="space-y-6">
                                    <div
                                        v-for="section in emergencyDetails"
                                        :key="section.groupTitle"
                                    >
                                        <p
                                            class="mb-3 text-xs font-semibold tracking-wider text-gray-600 uppercase"
                                        >
                                            {{ section.groupTitle }}
                                        </p>

                                        <div
                                            class="grid grid-cols-1 gap-4 rounded-lg bg-gray-50/50 p-3 sm:grid-cols-3"
                                        >
                                            <div
                                                v-for="field in section.fields"
                                                :key="field.key"
                                            >
                                                <p
                                                    class="mb-1 text-xs text-gray-500"
                                                >
                                                    {{ field.label }}
                                                </p>
                                                <p
                                                    class="font-medium text-gray-900"
                                                >
                                                    {{
                                                        localEmployee[
                                                            field.key
                                                        ] || 'N/A'
                                                    }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <Separator />

                            <!-- BACKGROUND INFORMATION -->
                            <section class="space-y-6">
                                <FormSectionHeader
                                    title="Background Details"
                                    description="Family and personal background details"
                                    :icon="User"
                                />

                                <div class="space-y-6">
                                    <div
                                        v-for="section in backgroundDetails"
                                        :key="section.groupTitle"
                                    >
                                        <p
                                            class="mb-3 text-xs font-semibold tracking-wider text-gray-600 uppercase"
                                        >
                                            {{ section.groupTitle }}
                                        </p>

                                        <div
                                            class="grid grid-cols-1 gap-4 rounded-lg bg-gray-50/50 p-3 sm:grid-cols-3"
                                        >
                                            <div
                                                v-for="field in section.fields"
                                                :key="field.key"
                                            >
                                                <p
                                                    class="mb-1 text-xs text-gray-500"
                                                >
                                                    {{ field.label }}
                                                </p>
                                                <p
                                                    class="font-medium text-gray-900"
                                                >
                                                    {{
                                                        localEmployee[
                                                            field.key
                                                        ] || 'N/A'
                                                    }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </motion.div>
                </div>
            </div>
        </DrawerContent>
    </Drawer>
</template>
