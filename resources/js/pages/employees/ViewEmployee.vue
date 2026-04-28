<script setup lang="ts">
import { motion } from 'motion-v';

import BaseTitleBar from '@/components/BaseTitleBar.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    FormControl,
    FormDescription,
    FormField,
    FormItem,
    FormLabel,
    FormMessage,
} from '@/components/ui/form';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import Separator from '@/components/ui/separator/Separator.vue';
import { Spinner } from '@/components/ui/spinner';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { useEditEmployee } from '@/composables/useEditEmployee';
import { useEmployeeEditActions } from '@/composables/useEmployeeActions';
import AppLayout from '@/layouts/AppLayout.vue';
import { employees } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import {
    backgroundFields,
    emergencyFields,
    employmentFields,
    employmentStatus,
    fileRequirements,
    personalFields,
    salaryModes,
    statutoryFields,
} from '@/types/employeeForm';
import {
    Asset,
    AssetsByPosition,
    backgroundDetails,
    Document,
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

import FormSectionHeader from '@/components/FormSectionHeader.vue';
import {
    Briefcase,
    ChevronLeft,
    FileIcon,
    Save,
    SquarePen,
    User,
    X,
} from 'lucide-vue-next';
import { vMaska } from 'maska/vue';
import { ref } from 'vue';



const subtitle = 'Manage and View Employee Information';
const activeTab = ref('employee-info');

const tabs = [
    { value: 'employee-info', label: 'Employee Info' },
 
];

const props = defineProps<{
    employees: Employee;
    positions: Position[];
    units: Unit[];
    assets: Asset[];
    shifts: Shift;
    salarygrades: SalaryGrade[];
    documents: DocumentsByCategory;
    statutory_info: StatutoryInfo;
    assetsByPosition: AssetsByPosition;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Employee', href: employees().url },
    { title: `${props.employees.first_name} ${props.employees.last_name}`, href: '' },

];

const employee = ref({ ...props.employees });

const {
    selectedFileNames,
    handleFileChange,
    isFieldStatusPosition,
    getAssetsForPosition,
    goBack,
    getOptions,
    getCurrentDate,
} = useEmployeeEditActions(props);

const { spinner, isEditMode, age, form, startEdit, cancelEdit, onSubmit } =
    useEditEmployee(employee, props);

</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <motion.div
            :initial="{ opacity: 0, x: -70 }"
            :animate="{ opacity: 1, x: 0 }"
            :transition="{ duration: 0.7, ease: 'easeOut' }"
        >
            <div class="px-12 py-6">
                <!-- Header -->
                <div class="mb-6 flex items-center justify-between">
                    <BaseTitleBar
                        :title="breadcrumbs[1].title"
                        :subtitle="subtitle"
                    />
                    <Button variant="outline" size="sm" @click="goBack">
                        <ChevronLeft class="mr-2 h-4 w-4" />
                        Back
                    </Button>
                </div>

                <!-- Tabs -->
                <Tabs v-model="activeTab" class="w-full">
                    <TabsList class="mb-6">
                        <TabsTrigger
                            v-for="tab in tabs"
                            :key="tab.value"
                            :value="tab.value"
                        >
                            {{ tab.label }}
                        </TabsTrigger>
                    </TabsList>

                    <!-- EMPLOYEE INFO TAB -->
                    <TabsContent value="employee-info">
                        <div
                            class="space-y-6 rounded-2xl border bg-white p-6 shadow-sm"
                        >
                            <!-- Action buttons -->
                            <form class="space-y-6" @submit="onSubmit">
                                <div class="flex items-center justify-between">
                                    <h2
                                        class="text-lg font-semibold text-gray-900"
                                    >
                                        Employee Details
                                    </h2>

                                    <div class="flex gap-2">
                                        <template v-if="!isEditMode">
                                            <Button
                                                variant="bridge_digital"
                                                type="button"
                                                @click="startEdit"
                                            >
                                                <SquarePen
                                                    class="mr-2 h-4 w-4"
                                                />
                                                Edit
                                            </Button>
                                        </template>
                                        <template v-else>
                                            <Button
                                                variant="outline"
                                                type="button"
                                                @click="cancelEdit"
                                                :disabled="spinner"
                                            >
                                                <X class="mr-2 h-4 w-4" />
                                                Cancel
                                            </Button>
                                            <Button
                                                variant="bridge_digital"
                                                type="submit"
                                                :disabled="spinner"
                                            >
                                                <Spinner
                                                    v-if="spinner"
                                                    class="mr-2"
                                                />
                                                <Save
                                                    v-else
                                                    class="mr-2 h-4 w-4"
                                                />
                                                Save
                                            </Button>
                                        </template>
                                    </div>
                                </div>

                                <Separator />

                                <!-- PERSONAL INFORMATION -->
                                <section class="space-y-6">
                                    <FormSectionHeader
                                        title=" Personal Information
"
                                        description="Basic employee personal details"
                                        :icon="User"
                                    />

                                    <!-- READ MODE -->
                                    <template v-if="!isEditMode">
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
                                                                field.label ===
                                                                'Age'
                                                                    ? (age ??
                                                                      'N/A')
                                                                    : props
                                                                          .employees[
                                                                          field.key as keyof Employee
                                                                      ] || 'N/A'
                                                            }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </template>

                                    <!-- EDIT MODE -->
                                    <template v-else>
                                        <div
                                            class="grid grid-cols-1 gap-4 sm:grid-cols-3"
                                        >
                                            <FormField
                                                v-for="field in personalFields"
                                                :key="field.name"
                                                :name="field.name"
                                                v-slot="{ componentField }"
                                                :class="field"
                                            >
                                                <FormItem :class="field">
                                                    <FormLabel>
                                                        {{ field.label }}
                                                        <span
                                                            v-if="field"
                                                            class="text-red-500"
                                                            >*</span
                                                        >
                                                    </FormLabel>

                                                    <FormControl>
                                                        <Select
                                                            v-if="
                                                                field.component ===
                                                                'select'
                                                            "
                                                            v-bind="
                                                                componentField
                                                            "
                                                        >
                                                            <SelectTrigger>
                                                                <SelectValue
                                                                    :placeholder="
                                                                        'Select ' +
                                                                        field.label
                                                                    "
                                                                />
                                                            </SelectTrigger>
                                                            <SelectContent>
                                                                <SelectItem
                                                                    v-for="opt in field.options"
                                                                    :key="opt"
                                                                    :value="opt"
                                                                >
                                                                    {{ opt }}
                                                                </SelectItem>
                                                            </SelectContent>
                                                        </Select>

                                                        <Input
                                                            v-else
                                                            v-bind="
                                                                componentField
                                                            "
                                                            :type="
                                                                field.type ||
                                                                'text'
                                                            "
                                                            :placeholder="
                                                                field.placeholder ||
                                                                field.label
                                                            "
                                                            v-maska="field.mask"
                                                        />
                                                    </FormControl>
                                                    <FormMessage />
                                                </FormItem>
                                            </FormField>
                                        </div>
                                    </template>
                                </section>

                                <Separator />

                                <!-- EMPLOYMENT INFORMATION -->
                                <section class="space-y-6">
                                    <FormSectionHeader
                                        title=" Employment Details
"
                                        description="position, assignment, and work
                                        classification"
                                        :icon="Briefcase"
                                    />

                                    <!-- READ MODE -->
                                    <template v-if="!isEditMode">
                                        <div
                                            class="grid grid-cols-1 gap-4 sm:grid-cols-3"
                                        >
                                            <!-- ADD ASSIGNMENT DETAILS DISPLAY IN READ MODE -->
                                            <div
                                                v-if="
                                                    employee.positions?.length
                                                "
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
                                                    ) in employee.positions"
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
                                                                v-if="
                                                                    position.is_fs
                                                                "
                                                                variant="secondary"
                                                                class="text-xs"
                                                            >
                                                                Field Status
                                                            </Badge>
                                                            <Badge
                                                                :variant="
                                                                    position
                                                                        .pivot
                                                                        ?.is_primary
                                                                        ? 'default'
                                                                        : 'outline'
                                                                "
                                                                class="text-xs"
                                                            >
                                                                {{
                                                                    position
                                                                        .pivot
                                                                        ?.is_primary
                                                                        ? 'Primary'
                                                                        : 'Secondary'
                                                                }}
                                                            </Badge>
                                                        </div>
                                                    </div>

                                                    <div
                                                        class="grid grid-cols-1 gap-3 sm:grid-cols-3"
                                                    >
                                                        <div>
                                                            <p
                                                                class="mb-1.5 text-xs text-gray-500"
                                                            >
                                                                Salary Grade
                                                            </p>
                                                            <p
                                                                class="font-medium"
                                                            >
                                                                {{
                                                                    salarygrades.find(
                                                                        (g) =>
                                                                            g.uuid ===
                                                                            position
                                                                                .pivot
                                                                                ?.salary_grade_id,
                                                                    )?.name ||
                                                                    'N/A'
                                                                }}
                                                            </p>
                                                        </div>

                                                        <div>
                                                            <p
                                                                class="mb-1.5 text-xs text-gray-500"
                                                            >
                                                                Salary
                                                            </p>
                                                            <p
                                                                class="font-medium"
                                                            >
                                                                ₱{{
                                                                    Number(
                                                                        position
                                                                            .pivot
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
                                                            <p
                                                                class="font-medium"
                                                            >
                                                                {{
                                                                    salaryModes.find(
                                                                        (m) =>
                                                                            m.value ===
                                                                            position
                                                                                .pivot
                                                                                ?.salary_mode,
                                                                    )?.label ||
                                                                    'N/A'
                                                                }}
                                                            </p>
                                                        </div>

                                                        <div>
                                                            <p
                                                                class="mb-1.5 text-xs text-gray-500"
                                                            >
                                                                Employment
                                                                Status
                                                            </p>
                                                            <p
                                                                class="font-medium"
                                                            >
                                                                {{
                                                                    employmentStatus.find(
                                                                        (s) =>
                                                                            s.value ===
                                                                            position
                                                                                .pivot
                                                                                ?.employment_status,
                                                                    )?.label ||
                                                                    'N/A'
                                                                }}
                                                            </p>
                                                        </div>

                                                        <div>
                                                            <p
                                                                class="mb-1.5 text-xs text-gray-500"
                                                            >
                                                                Hazard Pay
                                                            </p>
                                                            <p
                                                                class="font-medium"
                                                            >
                                                                ₱{{
                                                                    Number(
                                                                        position
                                                                            .pivot
                                                                            ?.hazard_pay,
                                                                    ).toLocaleString()
                                                                }}
                                                            </p>
                                                        </div>

                                                        <div>
                                                            <p
                                                                class="mb-1.5 text-xs text-gray-500"
                                                            >
                                                                Transportation
                                                                Allowance
                                                            </p>
                                                            <p
                                                                class="font-medium"
                                                            >
                                                                ₱{{
                                                                    Number(
                                                                        position
                                                                            .pivot
                                                                            ?.transpo_allowance,
                                                                    ).toLocaleString()
                                                                }}
                                                            </p>
                                                        </div>

                                                        <div>
                                                            <p
                                                                class="mb-1.5 text-xs text-gray-500"
                                                            >
                                                                Start Date
                                                            </p>
                                                            <p
                                                                class="font-medium"
                                                            >
                                                                {{
                                                                    position
                                                                        .pivot
                                                                        ?.start_date ||
                                                                    'N/A'
                                                                }}
                                                            </p>
                                                        </div>

                                                        <div>
                                                            <p
                                                                class="mb-1.5 text-xs text-gray-500"
                                                            >
                                                                End Date
                                                            </p>
                                                            <p
                                                                class="font-medium"
                                                            >
                                                                {{
                                                                    position
                                                                        .pivot
                                                                        ?.end_date ||
                                                                    'N/A'
                                                                }}
                                                            </p>
                                                        </div>
                                                        <div
                                                            v-if="
                                                                assetsByPosition[
                                                                    position
                                                                        .uuid
                                                                ] &&
                                                                assetsByPosition[
                                                                    position
                                                                        .uuid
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
                                                                        position
                                                                            .uuid
                                                                    ]"
                                                                    :key="
                                                                        assignment.uuid
                                                                    "
                                                                    variant="secondary"
                                                                    class="text-xs"
                                                                >
                                                                    {{
                                                                        assignment
                                                                            .asset
                                                                            .name
                                                                    }}
                                                                    <span
                                                                        class="ml-1 text-gray-400 opacity-75"
                                                                        v-if="
                                                                            assignment
                                                                                .asset
                                                                                .serial_no
                                                                        "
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
                                                <p
                                                    class="mb-1.5 text-xs text-gray-500"
                                                >
                                                    Shift
                                                </p>
                                                <p class="font-medium">
                                                    {{
                                                        employee.shift?.name ||
                                                        'N/A'
                                                    }}
                                                </p>
                                            </div>

                                            <div>
                                                <p
                                                    class="mb-1.5 text-xs text-gray-500"
                                                >
                                                    Hire Date
                                                </p>
                                                <p class="font-medium">
                                                    {{ employee.hire_date }}
                                                </p>
                                            </div>

                                            <div>
                                                <p
                                                    class="mb-1.5 text-xs text-gray-500"
                                                >
                                                    Tenure
                                                </p>
                                                <p class="font-medium">
                                                    {{ employee.tenure }}
                                                </p>
                                            </div>

                                            <div>
                                                <p
                                                    class="mb-1.5 text-xs text-gray-500"
                                                >
                                                    Status
                                                </p>
                                                <Badge
                                                    :variant="
                                                        employee.status ===
                                                        'active'
                                                            ? 'active'
                                                            : employee.status ===
                                                                'on_leave'
                                                              ? 'on_leave'
                                                              : employee.status ===
                                                                  'awol'
                                                                ? 'awol'
                                                                : employee.status ===
                                                                    'suspended'
                                                                  ? 'suspended'
                                                                  : employee.status ===
                                                                      'resigned'
                                                                    ? 'resigned'
                                                                    : employee.status ===
                                                                        'terminated'
                                                                      ? 'terminated'
                                                                      : 'default'
                                                    "
                                                    class="flex items-center gap-2"
                                                >
                                                    {{
                                                        employee.status
                                                            .charAt(0)
                                                            .toUpperCase() +
                                                        employee.status.slice(1)
                                                    }}
                                                </Badge>
                                            </div>
                                        </div>
                                    </template>

                                    <!-- EDIT MODE -->
                                    <template v-else>
                                        <!-- Position Multi-Select -->
                                        <FormField
                                            v-slot="{ field, value }"
                                            name="positions"
                                        >
                                            <FormItem>
                                                <FormLabel>
                                                    Position(s)
                                                    <span class="text-red-500"
                                                        >*</span
                                                    >
                                                </FormLabel>
                                                <Select
                                                    :modelValue="field.value"
                                                    @update:modelValue="
                                                        (
                                                            selectedPositions: any,
                                                        ) => {
                                                            if (
                                                                !selectedPositions ||
                                                                !Array.isArray(
                                                                    selectedPositions,
                                                                )
                                                            )
                                                                return;

                                                            field[
                                                                'onUpdate:modelValue'
                                                            ]?.(
                                                                selectedPositions,
                                                            );

                                                            const current =
                                                                form.values
                                                                    .assignments ||
                                                                [];
                                                            const currentDate =
                                                                getCurrentDate();

                                                            const next =
                                                                selectedPositions.map(
                                                                    (
                                                                        positionId: string,
                                                                        index: number,
                                                                    ) => {
                                                                        const existing =
                                                                            current.find(
                                                                                (
                                                                                    a: any,
                                                                                ) =>
                                                                                    a.position_id ===
                                                                                    positionId,
                                                                            );
                                                                        return (
                                                                            existing || {
                                                                                position_id:
                                                                                    positionId,
                                                                                salary_grade_id:
                                                                                    '',
                                                                                salary: 0,
                                                                                salary_mode:
                                                                                    'monthly',
                                                                                hazard_pay: 0,
                                                                                transpo_allowance: 0,
                                                                                employment_status:
                                                                                    'regular',
                                                                                is_primary:
                                                                                    index ===
                                                                                    0,
                                                                                start_date:
                                                                                    currentDate,
                                                                                end_date:
                                                                                    undefined,
                                                                            }
                                                                        );
                                                                    },
                                                                );

                                                            form.setFieldValue(
                                                                'assignments',
                                                                next,
                                                            );
                                                        }
                                                    "
                                                    multiple
                                                >
                                                    <FormControl>
                                                        <SelectTrigger
                                                            class="h-auto min-h-10 w-full"
                                                        >
                                                            <div
                                                                class="flex flex-wrap gap-1 py-1"
                                                            >
                                                                <template
                                                                    v-if="
                                                                        field.value &&
                                                                        field
                                                                            .value
                                                                            .length >
                                                                            0
                                                                    "
                                                                >
                                                                    <span
                                                                        v-for="positionId in field.value.slice(
                                                                            0,
                                                                            3,
                                                                        )"
                                                                        :key="
                                                                            positionId
                                                                        "
                                                                        class="inline-flex items-center rounded-md bg-primary/10 px-2 py-0.5 text-xs"
                                                                    >
                                                                        {{
                                                                            positions.find(
                                                                                (
                                                                                    p,
                                                                                ) =>
                                                                                    p.uuid ===
                                                                                    positionId,
                                                                            )
                                                                                ?.name
                                                                        }}
                                                                    </span>
                                                                    <span
                                                                        v-if="
                                                                            field
                                                                                .value
                                                                                .length >
                                                                            3
                                                                        "
                                                                        class="inline-flex items-center px-2 py-0.5 text-xs text-muted-foreground"
                                                                    >
                                                                        +{{
                                                                            field
                                                                                .value
                                                                                .length -
                                                                            3
                                                                        }}
                                                                        more
                                                                    </span>
                                                                </template>
                                                                <span
                                                                    v-else
                                                                    class="text-muted-foreground"
                                                                >
                                                                    Select
                                                                    Position(s)
                                                                </span>
                                                            </div>
                                                        </SelectTrigger>
                                                    </FormControl>
                                                    <SelectContent>
                                                        <SelectGroup>
                                                            <SelectItem
                                                                v-for="position in positions"
                                                                :key="
                                                                    position.uuid
                                                                "
                                                                :value="
                                                                    position.uuid
                                                                "
                                                            >
                                                                {{
                                                                    position.name
                                                                }}
                                                            </SelectItem>
                                                        </SelectGroup>
                                                    </SelectContent>
                                                </Select>
                                                <FormMessage />
                                            </FormItem>
                                        </FormField>

                                        <!-- Assignment Cards -->
                                        <div
                                            v-if="
                                                form.values.positions &&
                                                form.values.positions.length >
                                                    0 &&
                                                form.values.assignments
                                            "
                                            class="space-y-4"
                                        >
                                            <h4
                                                class="text-sm font-semibold text-gray-700"
                                            >
                                                Position Assignments
                                            </h4>

                                            <div
                                                v-for="(
                                                    assignment, index
                                                ) in form.values.assignments"
                                                :key="assignment.position_id"
                                                v-show="
                                                    form.values.positions.includes(
                                                        assignment.position_id,
                                                    )
                                                "
                                                class="space-y-4 rounded-lg border border-gray-200 bg-gray-50/50 p-4"
                                            >
                                                <div
                                                    class="flex items-center justify-between border-b pb-2"
                                                >
                                                    <div
                                                        class="flex items-center gap-2"
                                                    >
                                                        <h4
                                                            class="text-base font-semibold"
                                                        >
                                                            {{
                                                                positions.find(
                                                                    (p) =>
                                                                        p.uuid ===
                                                                        assignment.position_id,
                                                                )?.name
                                                            }}
                                                        </h4>
                                                        <Badge
                                                            v-if="
                                                                isFieldStatusPosition(
                                                                    assignment.position_id,
                                                                )
                                                            "
                                                            variant="secondary"
                                                            class="text-xs"
                                                        >
                                                            Field Status
                                                        </Badge>
                                                    </div>
                                                    <Badge
                                                        :variant="
                                                            assignment.is_primary
                                                                ? 'default'
                                                                : 'outline'
                                                        "
                                                        class="text-xs"
                                                    >
                                                        {{
                                                            assignment.is_primary
                                                                ? 'Primary'
                                                                : 'Secondary'
                                                        }}
                                                    </Badge>
                                                </div>

                                                <div
                                                    class="grid grid-cols-1 gap-4 sm:grid-cols-2"
                                                >
                                                    <!-- Salary Grade -->
                                                    <FormField
                                                        :name="`assignments.${index}.salary_grade_id`"
                                                        v-slot="{
                                                            componentField,
                                                        }"
                                                    >
                                                        <FormItem>
                                                            <FormLabel>
                                                                Salary Grade
                                                                <span
                                                                    class="text-red-500"
                                                                    >*</span
                                                                >
                                                            </FormLabel>
                                                            <Select
                                                                v-bind="
                                                                    componentField
                                                                "
                                                                @update:model-value="
                                                                    (
                                                                        gradeId:
                                                                            | string
                                                                            | number
                                                                            | bigint
                                                                            | null
                                                                            | Record<
                                                                                  string,
                                                                                  any
                                                                              >,
                                                                    ) => {
                                                                        componentField[
                                                                            'onUpdate:modelValue'
                                                                        ]?.(
                                                                            gradeId,
                                                                        );
                                                                        const selectedGrade =
                                                                            gradeId &&
                                                                            (typeof gradeId ===
                                                                                'string' ||
                                                                                typeof gradeId ===
                                                                                    'number')
                                                                                ? salarygrades.find(
                                                                                      (
                                                                                          g,
                                                                                      ) =>
                                                                                          g.uuid ===
                                                                                          gradeId,
                                                                                  )
                                                                                : null;
                                                                        if (
                                                                            selectedGrade
                                                                        ) {
                                                                            const minSalary =
                                                                                parseFloat(
                                                                                    selectedGrade.min_salary.toString(),
                                                                                ) ||
                                                                                0;
                                                                            form.setFieldValue(
                                                                                `assignments.${index}.salary` as any,
                                                                                minSalary,
                                                                            );
                                                                        }
                                                                    }
                                                                "
                                                            >
                                                                <FormControl>
                                                                    <SelectTrigger>
                                                                        <SelectValue
                                                                            placeholder="Select salary grade"
                                                                        />
                                                                    </SelectTrigger>
                                                                </FormControl>
                                                                <SelectContent>
                                                                    <SelectGroup>
                                                                        <SelectItem
                                                                            v-for="grade in salarygrades"
                                                                            :key="
                                                                                grade.uuid
                                                                            "
                                                                            :value="
                                                                                grade.uuid
                                                                            "
                                                                        >
                                                                            {{
                                                                                grade.name
                                                                            }}
                                                                        </SelectItem>
                                                                    </SelectGroup>
                                                                </SelectContent>
                                                            </Select>
                                                            <FormMessage />
                                                        </FormItem>
                                                    </FormField>

                                                    <!-- Salary -->
                                                    <FormField
                                                        :name="`assignments.${index}.salary`"
                                                        v-slot="{
                                                            componentField,
                                                        }"
                                                    >
                                                        <FormItem>
                                                            <FormLabel>
                                                                Salary
                                                                <span
                                                                    class="text-red-500"
                                                                    >*</span
                                                                >
                                                            </FormLabel>
                                                            <FormControl>
                                                                <Input
                                                                    type="number"
                                                                    v-bind="
                                                                        componentField
                                                                    "
                                                                    placeholder="0.00"
                                                                    step="0.01"
                                                                    :min="
                                                                        (() => {
                                                                            const gradeId =
                                                                                form
                                                                                    .values
                                                                                    .assignments[
                                                                                    index
                                                                                ]
                                                                                    ?.salary_grade_id;
                                                                            const grade =
                                                                                salarygrades.find(
                                                                                    (
                                                                                        g,
                                                                                    ) =>
                                                                                        g.uuid ===
                                                                                        gradeId,
                                                                                );
                                                                            return grade
                                                                                ? parseFloat(
                                                                                      grade.min_salary.toString(),
                                                                                  )
                                                                                : 0;
                                                                        })()
                                                                    "
                                                                    :max="
                                                                        (() => {
                                                                            const gradeId =
                                                                                form
                                                                                    .values
                                                                                    .assignments[
                                                                                    index
                                                                                ]
                                                                                    ?.salary_grade_id;
                                                                            const grade =
                                                                                salarygrades.find(
                                                                                    (
                                                                                        g,
                                                                                    ) =>
                                                                                        g.uuid ===
                                                                                        gradeId,
                                                                                );
                                                                            return grade
                                                                                ? parseFloat(
                                                                                      grade.max_salary.toString(),
                                                                                  )
                                                                                : undefined;
                                                                        })()
                                                                    "
                                                                    @blur="
                                                                        (
                                                                            e: any,
                                                                        ) => {
                                                                            const gradeId =
                                                                                form
                                                                                    .values
                                                                                    .assignments?.[
                                                                                    index
                                                                                ]
                                                                                    ?.salary_grade_id;
                                                                            const grade =
                                                                                salarygrades.find(
                                                                                    (
                                                                                        g,
                                                                                    ) =>
                                                                                        g.uuid ===
                                                                                        gradeId,
                                                                                );
                                                                            let value =
                                                                                parseFloat(
                                                                                    e
                                                                                        .target
                                                                                        .value,
                                                                                ) ||
                                                                                0;
                                                                            if (
                                                                                grade
                                                                            ) {
                                                                                const minSalary =
                                                                                    parseFloat(
                                                                                        grade.min_salary.toString(),
                                                                                    ) ||
                                                                                    0;
                                                                                const maxSalary =
                                                                                    parseFloat(
                                                                                        grade.max_salary.toString(),
                                                                                    ) ||
                                                                                    Infinity;
                                                                                if (
                                                                                    value <
                                                                                        minSalary ||
                                                                                    value >
                                                                                        maxSalary
                                                                                ) {
                                                                                    value =
                                                                                        Math.max(
                                                                                            minSalary,
                                                                                            Math.min(
                                                                                                value,
                                                                                                maxSalary,
                                                                                            ),
                                                                                        );
                                                                                    form.setFieldValue(
                                                                                        `assignments.${index}.salary` as any,
                                                                                        minSalary,
                                                                                    );
                                                                                }
                                                                            }
                                                                        }
                                                                    "
                                                                />
                                                            </FormControl>
                                                            <FormDescription
                                                                v-if="
                                                                    form.values
                                                                        .assignments[
                                                                        index
                                                                    ]
                                                                        ?.salary_grade_id
                                                                "
                                                                class="text-xs"
                                                            >
                                                                Range: ₱{{
                                                                    (() => {
                                                                        const gradeId =
                                                                            form
                                                                                .values
                                                                                .assignments[
                                                                                index
                                                                            ]
                                                                                ?.salary_grade_id;
                                                                        const grade =
                                                                            salarygrades.find(
                                                                                (
                                                                                    g,
                                                                                ) =>
                                                                                    g.uuid ===
                                                                                    gradeId,
                                                                            );
                                                                        return grade
                                                                            ? parseFloat(
                                                                                  grade.min_salary.toString(),
                                                                              ).toLocaleString()
                                                                            : '0';
                                                                    })()
                                                                }}
                                                                - ₱{{
                                                                    (() => {
                                                                        const gradeId =
                                                                            form
                                                                                .values
                                                                                .assignments[
                                                                                index
                                                                            ]
                                                                                ?.salary_grade_id;
                                                                        const grade =
                                                                            salarygrades.find(
                                                                                (
                                                                                    g,
                                                                                ) =>
                                                                                    g.uuid ===
                                                                                    gradeId,
                                                                            );
                                                                        return grade
                                                                            ? parseFloat(
                                                                                  grade.max_salary.toString(),
                                                                              ).toLocaleString()
                                                                            : '0';
                                                                    })()
                                                                }}
                                                            </FormDescription>
                                                            <FormMessage />
                                                        </FormItem>
                                                    </FormField>

                                                    <!-- Salary Mode -->
                                                    <FormField
                                                        :name="`assignments.${index}.salary_mode`"
                                                        v-slot="{
                                                            componentField,
                                                        }"
                                                    >
                                                        <FormItem>
                                                            <FormLabel>
                                                                Salary Mode
                                                                <span
                                                                    class="text-red-500"
                                                                    >*</span
                                                                >
                                                            </FormLabel>
                                                            <Select
                                                                v-bind="
                                                                    componentField
                                                                "
                                                            >
                                                                <FormControl>
                                                                    <SelectTrigger>
                                                                        <SelectValue
                                                                            placeholder="Select salary mode"
                                                                        />
                                                                    </SelectTrigger>
                                                                </FormControl>
                                                                <SelectContent>
                                                                    <SelectGroup>
                                                                        <SelectItem
                                                                            v-for="mode in salaryModes"
                                                                            :key="
                                                                                mode.value
                                                                            "
                                                                            :value="
                                                                                mode.value
                                                                            "
                                                                        >
                                                                            {{
                                                                                mode.label
                                                                            }}
                                                                        </SelectItem>
                                                                    </SelectGroup>
                                                                </SelectContent>
                                                            </Select>
                                                            <FormMessage />
                                                        </FormItem>
                                                    </FormField>

                                                    <!-- Employment Status -->
                                                    <FormField
                                                        :name="`assignments.${index}.employment_status`"
                                                        v-slot="{
                                                            componentField,
                                                        }"
                                                    >
                                                        <FormItem>
                                                            <FormLabel>
                                                                Employment
                                                                Status
                                                                <span
                                                                    class="text-red-500"
                                                                    >*</span
                                                                >
                                                            </FormLabel>
                                                            <Select
                                                                v-bind="
                                                                    componentField
                                                                "
                                                            >
                                                                <FormControl>
                                                                    <SelectTrigger>
                                                                        <SelectValue
                                                                            placeholder="Select employment status"
                                                                        />
                                                                    </SelectTrigger>
                                                                </FormControl>
                                                                <SelectContent>
                                                                    <SelectGroup>
                                                                        <SelectItem
                                                                            v-for="status in employmentStatus"
                                                                            :key="
                                                                                status.value
                                                                            "
                                                                            :value="
                                                                                status.value
                                                                            "
                                                                        >
                                                                            {{
                                                                                status.label
                                                                            }}
                                                                        </SelectItem>
                                                                    </SelectGroup>
                                                                </SelectContent>
                                                            </Select>
                                                            <FormMessage />
                                                        </FormItem>
                                                    </FormField>

                                                    <!-- Hazard Pay - Only for Field Status -->
                                                    <FormField
                                                        v-if="
                                                            isFieldStatusPosition(
                                                                assignment.position_id,
                                                            )
                                                        "
                                                        :name="`assignments.${index}.hazard_pay`"
                                                        v-slot="{
                                                            componentField,
                                                        }"
                                                    >
                                                        <FormItem>
                                                            <FormLabel
                                                                >Hazard
                                                                Pay</FormLabel
                                                            >
                                                            <FormControl>
                                                                <Input
                                                                    type="number"
                                                                    v-bind="
                                                                        componentField
                                                                    "
                                                                    placeholder="0.00"
                                                                    step="0.01"
                                                                    min="0"
                                                                />
                                                            </FormControl>
                                                            <FormMessage />
                                                        </FormItem>
                                                    </FormField>

                                                    <!-- Transportation Allowance - Only for Field Status -->
                                                    <FormField
                                                        v-if="
                                                            isFieldStatusPosition(
                                                                assignment.position_id,
                                                            )
                                                        "
                                                        :name="`assignments.${index}.transpo_allowance`"
                                                        v-slot="{
                                                            componentField,
                                                        }"
                                                    >
                                                        <FormItem>
                                                            <FormLabel
                                                                >Transportation
                                                                Allowance</FormLabel
                                                            >
                                                            <FormControl>
                                                                <Input
                                                                    type="number"
                                                                    v-bind="
                                                                        componentField
                                                                    "
                                                                    placeholder="0.00"
                                                                    step="0.01"
                                                                    min="0"
                                                                />
                                                            </FormControl>
                                                            <FormMessage />
                                                        </FormItem>
                                                    </FormField>

                                                    <!-- Start Date -->
                                                    <FormField
                                                        :name="`assignments.${index}.start_date`"
                                                        v-slot="{
                                                            componentField,
                                                        }"
                                                    >
                                                        <FormItem>
                                                            <FormLabel
                                                                >Start
                                                                Date</FormLabel
                                                            >
                                                            <FormControl>
                                                                <Input
                                                                    type="date"
                                                                    v-bind="
                                                                        componentField
                                                                    "
                                                                />
                                                            </FormControl>
                                                            <FormMessage />
                                                        </FormItem>
                                                    </FormField>

                                                    <!-- End Date -->
                                                    <FormField
                                                        :name="`assignments.${index}.end_date`"
                                                        v-slot="{
                                                            componentField,
                                                        }"
                                                    >
                                                        <FormItem>
                                                            <FormLabel
                                                                >End
                                                                Date</FormLabel
                                                            >
                                                            <FormControl>
                                                                <Input
                                                                    type="date"
                                                                    v-bind="
                                                                        componentField
                                                                    "
                                                                />
                                                            </FormControl>
                                                            <FormMessage />
                                                        </FormItem>
                                                    </FormField>
                                                    <!-- ASSET FIELD -->
                                                    <!-- ASSET FIELD -->
                                                    <FormField
                                                        :name="`assignments.${index}.asset_ids`"
                                                        v-slot="{
                                                            componentField,
                                                            value,
                                                        }"
                                                    >
                                                        <FormItem>
                                                            <FormLabel
                                                                >Assigned
                                                                Asset(s)</FormLabel
                                                            >
                                                            <Select
                                                                v-bind="
                                                                    componentField
                                                                "
                                                                multiple
                                                                @update:model-value="
                                                                    (
                                                                        selectedAssets:
                                                                            | string
                                                                            | number
                                                                            | bigint
                                                                            | null
                                                                            | Record<
                                                                                  string,
                                                                                  any
                                                                              >
                                                                            | string[],
                                                                    ) => {
                                                                        componentField[
                                                                            'onUpdate:modelValue'
                                                                        ]?.(
                                                                            selectedAssets,
                                                                        );
                                                                    }
                                                                "
                                                            >
                                                                <FormControl>
                                                                    <SelectTrigger
                                                                        class="h-auto min-h-10 w-full"
                                                                    >
                                                                        <div
                                                                            class="flex flex-wrap gap-1 py-1"
                                                                        >
                                                                            <template
                                                                                v-if="
                                                                                    value &&
                                                                                    value.length >
                                                                                        0
                                                                                "
                                                                            >
                                                                                <span
                                                                                    v-for="assetId in value.slice(
                                                                                        0,
                                                                                        3,
                                                                                    )"
                                                                                    :key="
                                                                                        assetId
                                                                                    "
                                                                                    class="inline-flex items-center rounded-md bg-primary/10 px-2 py-0.5 text-xs"
                                                                                >
                                                                                    {{
                                                                                        getAssetsForPosition(
                                                                                            assignment.position_id,
                                                                                        ).find(
                                                                                            (
                                                                                                a,
                                                                                            ) =>
                                                                                                a.uuid ===
                                                                                                assetId,
                                                                                        )
                                                                                            ?.name
                                                                                    }}
                                                                                </span>
                                                                                <span
                                                                                    v-if="
                                                                                        value.length >
                                                                                        3
                                                                                    "
                                                                                    class="inline-flex items-center px-2 py-0.5 text-xs text-muted-foreground"
                                                                                >
                                                                                    +{{
                                                                                        value.length -
                                                                                        3
                                                                                    }}
                                                                                    more
                                                                                </span>
                                                                            </template>
                                                                            <span
                                                                                v-else
                                                                                class="text-sm text-muted-foreground"
                                                                            >
                                                                                Select
                                                                                assets
                                                                                (optional)
                                                                            </span>
                                                                        </div>
                                                                    </SelectTrigger>
                                                                </FormControl>
                                                                <SelectContent>
                                                                    <SelectGroup>
                                                                        <SelectItem
                                                                            v-for="asset in getAssetsForPosition(
                                                                                assignment.position_id,
                                                                            )"
                                                                            :key="
                                                                                asset.uuid
                                                                            "
                                                                            :value="
                                                                                asset.uuid
                                                                            "
                                                                        >
                                                                            {{
                                                                                asset.name
                                                                            }}
                                                                        </SelectItem>
                                                                    </SelectGroup>
                                                                    <template
                                                                        v-if="
                                                                            getAssetsForPosition(
                                                                                assignment.position_id,
                                                                            )
                                                                                .length ===
                                                                            0
                                                                        "
                                                                    >
                                                                        <div
                                                                            class="py-6 text-center text-sm text-muted-foreground"
                                                                        >
                                                                            No
                                                                            assets
                                                                            available
                                                                            for
                                                                            this
                                                                            position's
                                                                            unit
                                                                        </div>
                                                                    </template>
                                                                </SelectContent>
                                                            </Select>
                                                            <FormMessage />
                                                        </FormItem>
                                                    </FormField>
                                                    <!-- Is Primary Radio -->
                                                    <FormField
                                                        :name="`assignments.${index}.is_primary`"
                                                        v-slot="{
                                                            componentField,
                                                        }"
                                                    >
                                                        <FormItem
                                                            class="space-y-3"
                                                        >
                                                            <div
                                                                class="flex items-center space-x-2"
                                                            >
                                                                <FormControl>
                                                                    <input
                                                                        type="radio"
                                                                        :checked="
                                                                            componentField.modelValue
                                                                        "
                                                                        @change="
                                                                            () => {
                                                                                form.values.assignments?.forEach(
                                                                                    (
                                                                                        _: any,
                                                                                        i: number,
                                                                                    ) => {
                                                                                        form.setFieldValue(
                                                                                            `assignments.${i}.is_primary` as any,
                                                                                            false,
                                                                                        );
                                                                                    },
                                                                                );
                                                                                form.setFieldValue(
                                                                                    `assignments.${index}.is_primary` as any,
                                                                                    true,
                                                                                );
                                                                            }
                                                                        "
                                                                        class="h-4 w-4 rounded-full border-gray-300 text-primary focus:ring-2 focus:ring-primary"
                                                                    />
                                                                </FormControl>
                                                                <FormLabel
                                                                    class="cursor-pointer text-sm font-normal"
                                                                >
                                                                    Set as
                                                                    Primary
                                                                    Position
                                                                </FormLabel>
                                                            </div>
                                                            <FormMessage />
                                                        </FormItem>
                                                    </FormField>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Other Employment Fields (Shift, Status, Hire Date) -->
                                        <div
                                            class="grid grid-cols-1 gap-6 sm:grid-cols-3"
                                        >
                                            <FormField
                                                v-for="field in employmentFields"
                                                :key="field.name"
                                                :name="field.name"
                                                v-slot="{ componentField }"
                                            >
                                                <FormItem>
                                                    <FormLabel>
                                                        {{ field.label }}
                                                        <span
                                                            v-if="
                                                                field.required
                                                            "
                                                            class="text-red-500"
                                                            >*</span
                                                        >
                                                    </FormLabel>

                                                    <FormControl>
                                                        <Select
                                                            v-if="
                                                                field.type ===
                                                                'select'
                                                            "
                                                            v-bind="
                                                                componentField
                                                            "
                                                        >
                                                            <SelectTrigger>
                                                                <SelectValue
                                                                    :placeholder="
                                                                        field.placeholder
                                                                    "
                                                                />
                                                            </SelectTrigger>
                                                            <SelectContent>
                                                                <SelectItem
                                                                    v-for="opt in getOptions(
                                                                        field,
                                                                    )"
                                                                    :key="
                                                                        opt.uuid ||
                                                                        opt.value
                                                                    "
                                                                    :value="
                                                                        opt.uuid ||
                                                                        opt.value
                                                                    "
                                                                >
                                                                    {{
                                                                        opt.name ||
                                                                        opt.label
                                                                    }}
                                                                </SelectItem>
                                                            </SelectContent>
                                                        </Select>

                                                        <Input
                                                            v-else
                                                            v-bind="
                                                                componentField
                                                            "
                                                            :type="field.type"
                                                        />
                                                    </FormControl>

                                                    <FormMessage />
                                                </FormItem>
                                            </FormField>
                                        </div>
                                    </template>
                                </section>
                                <Separator />

                                <section class="space-y-6">
                                    <FormSectionHeader
                                        title="  Onboarding Requirements"
                                        description="  Attach verified medical and legal
                                        documents"
                                        :icon="FileIcon"
                                    />

                                    <div
                                        class="grid grid-cols-1 gap-4 sm:grid-cols-3"
                                    >
                                        <!-- READ MODE -->
                                        <template v-if="!isEditMode">
                                            <div
                                                v-for="field in documentDetails"
                                                :key="field.key"
                                            >
                                                <p
                                                    class="mb-1.5 text-xs text-gray-500"
                                                >
                                                    {{ field.label }}
                                                </p>

                                                <span
                                                    v-if="documents[field.key]"
                                                    class="flex items-center gap-1.5 rounded-md bg-green-50 px-3 py-1.5 text-sm text-green-700"
                                                >
                                                    <FileCheck2
                                                        class="h-4 w-4 flex-shrink-0"
                                                    />
                                                    <a
                                                        :href="
                                                            documents[
                                                                field.key
                                                            ]!.public_url
                                                        "
                                                        target="_blank"
                                                        class="truncate font-medium hover:underline"
                                                    >
                                                        {{
                                                            documents[
                                                                field.key
                                                            ]!.name
                                                        }}
                                                    </a>
                                                </span>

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
                                                <p
                                                    class="mb-1.5 text-xs text-gray-500"
                                                >
                                                    {{ field.label }}
                                                </p>
                                                <p class="font-medium">
                                                    {{
                                                        employee.statutory_info[
                                                            field.key
                                                        ] || 'N/A'
                                                    }}
                                                </p>
                                            </div>
                                        </template>

                                        <!-- EDIT MODE -->
                                        <template v-else>
                                            <FormField
                                                v-for="file in fileRequirements"
                                                :key="file.name"
                                                :name="file.name"
                                                v-slot="{ handleChange, value }"
                                            >
                                                <FormItem>
                                                    <FormLabel>
                                                        {{ file.label }}
                                                        <span
                                                            v-if="file.required"
                                                            class="text-red-500"
                                                            >*</span
                                                        >
                                                    </FormLabel>

                                                    <FormControl>
                                                        <div class="space-y-2">
                                                            <div>
                                                                <Input
                                                                    type="file"
                                                                    accept=".pdf,.jpg,.jpeg,.png"
                                                                    class="cursor-pointer"
                                                                    @change="
                                                                        handleFileChange(
                                                                            file.name,
                                                                            $event,
                                                                            handleChange,
                                                                        )
                                                                    "
                                                                />
                                                                <p
                                                                    class="mt-1 text-xs text-muted-foreground"
                                                                >
                                                                    Max size:
                                                                    5MB •
                                                                    Formats:
                                                                    PDF, JPG,
                                                                    PNG
                                                                </p>
                                                            </div>

                                                            <span
                                                                v-if="
                                                                    selectedFileNames[
                                                                        file
                                                                            .name
                                                                    ]
                                                                "
                                                                class="flex items-center gap-1.5 rounded-md bg-green-50 px-3 py-1.5 text-sm text-green-700"
                                                            >
                                                                <FileCheck2
                                                                    class="h-4 w-4 flex-shrink-0"
                                                                />
                                                                <span
                                                                    class="truncate font-medium"
                                                                >
                                                                    {{
                                                                        selectedFileNames[
                                                                            file
                                                                                .name
                                                                        ]
                                                                    }}
                                                                </span>
                                                            </span>
                                                        </div>
                                                    </FormControl>
                                                    <FormMessage />
                                                </FormItem>
                                            </FormField>
                                            <FormField
                                                v-for="field in statutoryFields"
                                                :key="field.name"
                                                :name="field.name"
                                                v-slot="{ componentField }"
                                            >
                                                <FormItem>
                                                    <FormLabel>{{
                                                        field.label
                                                    }}</FormLabel>
                                                    <FormControl>
                                                        <Input
                                                            v-bind="
                                                                componentField
                                                            "
                                                            v-maska
                                                            :data-maska="
                                                                field.mask
                                                            "
                                                            :placeholder="
                                                                field.placeholder
                                                            "
                                                        />
                                                    </FormControl>
                                                    <FormMessage />
                                                </FormItem>
                                            </FormField>
                                        </template>
                                    </div>
                                </section>
                                <Separator />

                                <!-- IN CASE OF EMERGENCY -->
                                <section class="space-y-6">
                                    <FormSectionHeader
                                        title=" In Case of Emergency"
                                        description="Emergency contact person and details"
                                        :icon="User"
                                    />

                                    <!-- READ MODE -->
                                    <template v-if="!isEditMode">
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
                                                                employee[
                                                                    field.key
                                                                ] || 'N/A'
                                                            }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </template>

                                    <!-- EDIT MODE -->
                                    <template v-else>
                                        <div
                                            class="grid grid-cols-1 gap-4 sm:grid-cols-3"
                                        >
                                            <FormField
                                                v-for="field in emergencyFields"
                                                :key="field.name"
                                                :name="field.name"
                                                v-slot="{ componentField }"
                                            >
                                                <FormItem>
                                                    <FormLabel>{{
                                                        field.label
                                                    }}</FormLabel>
                                                    <FormControl>
                                                        <Input
                                                            v-bind="
                                                                componentField
                                                            "
                                                            v-maska="field.mask"
                                                            :placeholder="
                                                                field.placeholder ||
                                                                field.label
                                                            "
                                                        />
                                                    </FormControl>
                                                    <FormMessage />
                                                </FormItem>
                                            </FormField>
                                        </div>
                                    </template>
                                </section>

                                <Separator />

                                <!-- BACKGROUND INFORMATION -->
                                <section class="space-y-6">
                                    <FormSectionHeader
                                        title="Background Details"
                                        description="Family and personal background details"
                                        :icon="User"
                                    />

                                    <template v-if="!isEditMode">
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
                                                                employee[
                                                                    field.key
                                                                ] || 'N/A'
                                                            }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </template>

                                    <!-- EDIT MODE -->
                                    <template v-else>
                                        <div
                                            class="grid grid-cols-1 gap-4 sm:grid-cols-3"
                                        >
                                            <FormField
                                                v-for="field in backgroundFields"
                                                :key="field.name"
                                                :name="field.name"
                                                v-slot="{ componentField }"
                                            >
                                                <FormItem>
                                                    <FormLabel>{{
                                                        field.label
                                                    }}</FormLabel>
                                                    <FormControl>
                                                        <Input
                                                            v-bind="
                                                                componentField
                                                            "
                                                            v-maska="field.mask"
                                                            :placeholder="
                                                                field.placeholder ||
                                                                field.label
                                                            "
                                                        />
                                                    </FormControl>
                                                    <FormMessage />
                                                </FormItem>
                                            </FormField>
                                        </div>
                                    </template>
                                </section>
                            </form>
                        </div>
                    </TabsContent>

                 


                  
                </Tabs>
            </div>
        </motion.div>
    </AppLayout>
</template>
