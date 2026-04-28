<script setup lang="ts">
import BaseTitleBar from '@/components/BaseTitleBar.vue';
import Badge from '@/components/ui/badge/Badge.vue';
import { Button } from '@/components/ui/button';
import {
    FormControl,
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
import Spinner from '@/components/ui/spinner/Spinner.vue';
import { useCreateEmployee } from '@/composables/useCreateEmployee';
import { useEmployeeCreateActions } from '@/composables/useEmployeeActions';
import AppLayout from '@/layouts/AppLayout.vue';
import { employee_create, employees } from '@/routes';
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
    Position,
    SalaryGrade,
    Shift,
} from '@/types/employeeInterfaces';

import FormSectionHeader from '@/components/FormSectionHeader.vue';
import {
    BadgePlus,
    Briefcase,
    FileCheck2,
    File as FileIcon,
    User,
} from 'lucide-vue-next';
import { vMaska } from 'maska/vue';
import { motion } from 'motion-v';

const props = defineProps<{
    positions: Position[];
    shifts: Shift[];
    salarygrades: SalaryGrade[];
    assets: Asset[];
}>();

const breadcrumbs = [
    { title: 'Employee', href: employees().url },
    { title: 'Create Employee', href: employee_create().url },
];
const subtitle = 'create a new employee to the system';

const {
    selectedFileNames,
    getAssetsForPosition,
    handleFileChange,
    isFieldStatusPosition,
    onCancel,
    getOptions,
    getCurrentDate,
} = useEmployeeCreateActions(props);

const { form, spinner, onSubmit } = useCreateEmployee();
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <motion.div
            :initial="{ opacity: 0, x: -70 }"
            :animate="{ opacity: 1, x: 0 }"
            :transition="{ duration: 0.7, ease: 'easeOut' }"
        >
            <div class="px-12 py-6">
                <div class="mb-6 flex items-center justify-between gap-4">
                    <div class="flex flex-col justify-center">
                        <BaseTitleBar
                            :title="breadcrumbs[breadcrumbs.length - 1].title"
                            :subtitle="subtitle"
                        />
                    </div>
                </div>

                <div
                    class="space-y-6 rounded-2xl border bg-white p-6 shadow-sm"
                >
                    <form
                        class="mx-auto w-full max-w-5xl space-y-6"
                        @submit="onSubmit"
                    >
                        <div class="flex items-center justify-between">
                            <p class="text-lg font-semibold text-gray-700">
                                Employee Details
                            </p>
                            <div class="flex gap-2">
                                <Button
                                    type="button"
                                    variant="outline"
                                    @click="onCancel"
                                    >Cancel</Button
                                >
                                <Button
                                    variant="bridge_digital"
                                    type="submit"
                                    :disabled="spinner"
                                >
                                    <BadgePlus
                                        v-if="!spinner"
                                        class="h-4 w-4"
                                    />
                                    <Spinner v-else />
                                    Create
                                </Button>
                            </div>
                        </div>

                        <Separator />

                        <!-- Personal Information Section (keeping existing) -->
                        <section class="space-y-6">
                            <FormSectionHeader
                                title=" Personal Information
"
                                description="Basic employee personal details"
                                :icon="User"
                            />

                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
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
                                                    field.component === 'select'
                                                "
                                                v-bind="componentField"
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
                                                v-bind="componentField"
                                                :type="field.type || 'text'"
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
                        </section>

                        <Separator />

                        <!-- Employment Details Section with Position Assignment -->
                        <section class="space-y-6">
                            <FormSectionHeader
                                title=" Employment Details
"
                                description="position, assignment, and work
                                        classification"
                                :icon="Briefcase"
                            />

                            <!-- Position Multi-Select -->
                            <FormField
                                v-slot="{ field, value }"
                                name="positions"
                            >
                                <FormItem>
                                    <FormLabel
                                        >Position(s)
                                        <span class="text-red-500"
                                            >*</span
                                        ></FormLabel
                                    >
                                    <Select
                                        v-bind="field"
                                        multiple
                                        @update:model-value="
                                            (selectedPositions: any) => {
                                                if (
                                                    !selectedPositions ||
                                                    !Array.isArray(
                                                        selectedPositions,
                                                    )
                                                )
                                                    return;

                                                field.value = selectedPositions;
                                                const current =
                                                    form.values.assignments ||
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
                                                                    (a: any) =>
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
                                                                    employment_status:
                                                                        'full-time',
                                                                    is_primary:
                                                                        index ===
                                                                        0,
                                                                    hire_date:
                                                                        currentDate,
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
                                                            value.length > 0
                                                        "
                                                    >
                                                        <span
                                                            v-for="positionId in value.slice(
                                                                0,
                                                                3,
                                                            )"
                                                            :key="positionId"
                                                            class="inline-flex items-center rounded-md bg-primary/10 px-2 py-0.5 text-xs"
                                                        >
                                                            {{
                                                                positions.find(
                                                                    (p) =>
                                                                        p.uuid ===
                                                                        positionId,
                                                                )?.name
                                                            }}
                                                        </span>
                                                        <span
                                                            v-if="
                                                                value.length > 3
                                                            "
                                                            class="inline-flex items-center px-2 py-0.5 text-xs text-muted-foreground"
                                                        >
                                                            +{{
                                                                value.length - 3
                                                            }}
                                                            more
                                                        </span>
                                                    </template>
                                                    <span
                                                        v-else
                                                        class="text-muted-foreground"
                                                        >Select
                                                        Position(s)</span
                                                    >
                                                </div>
                                            </SelectTrigger>
                                        </FormControl>
                                        <SelectContent>
                                            <SelectGroup>
                                                <SelectItem
                                                    v-for="position in positions"
                                                    :key="position.uuid"
                                                    :value="position.uuid"
                                                >
                                                    {{ position.name }}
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
                                    form.values.positions.length > 0 &&
                                    form.values.assignments
                                "
                                class="flex flex-col-reverse gap-4"
                            >
                                <h4 class="text-sm font-semibold text-gray-700">
                                    Position Assignments
                                </h4>

                                <motion.div
                                    v-for="(assignment, index) in form.values
                                        .assignments"
                                    :key="assignment.position_id"
                                    v-show="
                                        form.values.positions.includes(
                                            assignment.position_id,
                                        )
                                    "
                                    class="space-y-4 rounded-lg border border-gray-200 bg-gray-50/50 p-4"
                                    :initial="{ opacity: 0, x: -70 }"
                                    :animate="{ opacity: 1, x: 0 }"
                                    :transition="{
                                        duration: 0.7,
                                        ease: 'easeOut',
                                    }"
                                >
                                    <div
                                        class="flex items-center justify-between border-b pb-2"
                                    >
                                        <h4 class="text-base font-semibold">
                                            {{
                                                positions.find(
                                                    (p) =>
                                                        p.uuid ===
                                                        assignment.position_id,
                                                )?.name
                                            }}
                                        </h4>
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
                                            v-slot="{ componentField }"
                                        >
                                            <FormItem>
                                                <FormLabel
                                                    >Salary Grade
                                                    <span class="text-red-500"
                                                        >*</span
                                                    ></FormLabel
                                                >
                                                <Select
                                                    v-bind="componentField"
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
                                                            ]?.(gradeId);

                                                            // Find the selected salary grade
                                                            const selectedGrade =
                                                                gradeId &&
                                                                (typeof gradeId ===
                                                                    'string' ||
                                                                    typeof gradeId ===
                                                                        'number')
                                                                    ? salarygrades.find(
                                                                          (g) =>
                                                                              g.uuid ===
                                                                              gradeId,
                                                                      )
                                                                    : null;

                                                            if (selectedGrade) {
                                                                // Set default salary to min_salary
                                                                const minSalary =
                                                                    parseFloat(
                                                                        selectedGrade.min_salary.toString(),
                                                                    ) || 0;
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
                                                                {{ grade.name }}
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
                                            v-slot="{ componentField }"
                                        >
                                            <FormItem>
                                                <FormLabel
                                                    >Salary
                                                    <span class="text-red-500"
                                                        >*</span
                                                    ></FormLabel
                                                >
                                                <FormControl>
                                                    <Input
                                                        type="number"
                                                        v-bind="componentField"
                                                        placeholder="0.00"
                                                        step="0.01"
                                                        :min="
                                                            (() => {
                                                                const gradeId =
                                                                    form.values
                                                                        .assignments?.[
                                                                        index
                                                                    ]
                                                                        ?.salary_grade_id;
                                                                const grade =
                                                                    salarygrades.find(
                                                                        (g) =>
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
                                                                    form.values
                                                                        .assignments?.[
                                                                        index
                                                                    ]
                                                                        ?.salary_grade_id;
                                                                const grade =
                                                                    salarygrades.find(
                                                                        (g) =>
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
                                                            (e: any) => {
                                                                const gradeId =
                                                                    form.values
                                                                        .assignments?.[
                                                                        index
                                                                    ]
                                                                        ?.salary_grade_id;
                                                                const grade =
                                                                    salarygrades.find(
                                                                        (g) =>
                                                                            g.uuid ===
                                                                            gradeId,
                                                                    );

                                                                let value =
                                                                    parseFloat(
                                                                        e.target
                                                                            .value,
                                                                    ) || 0;

                                                                if (grade) {
                                                                    const minSalary =
                                                                        parseFloat(
                                                                            grade.min_salary.toString(),
                                                                        ) || 0;
                                                                    const maxSalary =
                                                                        parseFloat(
                                                                            grade.max_salary.toString(),
                                                                        ) ||
                                                                        Infinity;

                                                                    // Clamp value between min and max only when user leaves the field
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
                                                                            value,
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
                                                            .assignments?.[
                                                            index
                                                        ]?.salary_grade_id
                                                    "
                                                    class="text-xs"
                                                >
                                                    Range: ₱{{
                                                        (() => {
                                                            const gradeId =
                                                                form.values
                                                                    .assignments?.[
                                                                    index
                                                                ]
                                                                    ?.salary_grade_id;
                                                            const grade =
                                                                salarygrades.find(
                                                                    (g) =>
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
                                                                form.values
                                                                    .assignments?.[
                                                                    index
                                                                ]
                                                                    ?.salary_grade_id;
                                                            const grade =
                                                                salarygrades.find(
                                                                    (g) =>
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
                                            v-slot="{ componentField }"
                                        >
                                            <FormItem>
                                                <FormLabel
                                                    >Salary Mode
                                                    <span class="text-red-500"
                                                        >*</span
                                                    ></FormLabel
                                                >
                                                <Select v-bind="componentField">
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
                                                                v-for="type in salaryModes"
                                                                :key="
                                                                    type.value
                                                                "
                                                                :value="
                                                                    type.value
                                                                "
                                                            >
                                                                {{ type.label }}
                                                            </SelectItem>
                                                        </SelectGroup>
                                                    </SelectContent>
                                                </Select>
                                                <FormMessage />
                                            </FormItem>
                                        </FormField>

                                        <!-- Employment Type -->
                                        <FormField
                                            :name="`assignments.${index}.employment_status`"
                                            v-slot="{ componentField }"
                                        >
                                            <FormItem>
                                                <FormLabel
                                                    >Employment Status
                                                    <span class="text-red-500"
                                                        >*</span
                                                    ></FormLabel
                                                >
                                                <Select v-bind="componentField">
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

                                        <FormField
                                            v-if="
                                                isFieldStatusPosition(
                                                    assignment.position_id,
                                                )
                                            "
                                            :name="`assignments.${index}.hazard_pay`"
                                            v-slot="{ componentField }"
                                        >
                                            <FormItem>
                                                <FormLabel
                                                    >Hazard Pay</FormLabel
                                                >
                                                <FormControl>
                                                    <Input
                                                        type="number"
                                                        v-bind="componentField"
                                                        placeholder="0.00"
                                                        step="0.01"
                                                        min="0"
                                                    />
                                                </FormControl>
                                                <FormMessage />
                                            </FormItem>
                                        </FormField>

                                        <FormField
                                            v-if="
                                                isFieldStatusPosition(
                                                    assignment.position_id,
                                                )
                                            "
                                            :name="`assignments.${index}.transpo_allowance`"
                                            v-slot="{ componentField }"
                                        >
                                            <FormItem>
                                                <FormLabel
                                                    >Transportation
                                                    Allowance</FormLabel
                                                >
                                                <FormControl>
                                                    <Input
                                                        type="number"
                                                        v-bind="componentField"
                                                        placeholder="0.00"
                                                        step="0.01"
                                                        min="0"
                                                    />
                                                </FormControl>
                                                <FormMessage />
                                            </FormItem>
                                        </FormField>

                                        <FormField
                                            :name="`assignments.${index}.start_date`"
                                            v-slot="{ componentField }"
                                        >
                                            <FormItem>
                                                <FormLabel
                                                    >Start Date</FormLabel
                                                >
                                                <FormControl>
                                                    <Input
                                                        type="date"
                                                        v-bind="componentField"
                                                    />
                                                </FormControl>
                                                <FormMessage />
                                            </FormItem>
                                        </FormField>
                                        <FormField
                                            :name="`assignments.${index}.end_date`"
                                            v-slot="{ componentField }"
                                        >
                                            <FormItem>
                                                <FormLabel>End Date </FormLabel>
                                                <FormControl>
                                                    <Input
                                                        type="date"
                                                        v-bind="componentField"
                                                    />
                                                </FormControl>
                                                <FormMessage />
                                            </FormItem>
                                        </FormField>
                                        <!-- Add this field inside the assignment card grid, after end_date field -->

                                        <!-- ASSET FIELD -->
                                        <FormField
                                            :name="`assignments.${index}.asset_ids`"
                                            v-slot="{ componentField }"
                                        >
                                            <FormItem>
                                                <FormLabel
                                                    >Assign Asset(s)</FormLabel
                                                >
                                                <Select
                                                    v-bind="componentField"
                                                    multiple
                                                >
                                                    <FormControl>
                                                        <SelectTrigger>
                                                            <SelectValue
                                                                placeholder="Select an asset (optional)"
                                                            />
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
                                                                {{ asset.name }}
                                                            </SelectItem>
                                                        </SelectGroup>
                                                        <template
                                                            v-if="
                                                                getAssetsForPosition(
                                                                    assignment.position_id,
                                                                ).length === 0
                                                            "
                                                        >
                                                            <div
                                                                class="py-6 text-center text-sm text-muted-foreground"
                                                            >
                                                                No assets
                                                                available for
                                                                this position's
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
                                            v-slot="{ componentField }"
                                        >
                                            <FormItem class="space-y-3">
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
                                                        Set as Primary Position
                                                    </FormLabel>
                                                </div>
                                                <FormMessage />
                                            </FormItem>
                                        </FormField>
                                    </div>
                                </motion.div>
                            </div>

                            <!-- Other Employment Fields -->
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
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
                                                v-if="field.required"
                                                class="text-red-500"
                                                >*</span
                                            >
                                        </FormLabel>

                                        <FormControl>
                                            <Select
                                                v-if="field.type === 'select'"
                                                v-bind="componentField"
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
                                                v-bind="componentField"
                                                :type="field.type"
                                            />
                                        </FormControl>

                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                            </div>
                        </section>

                        <Separator />
                        <section class="space-y-6">
                            <FormSectionHeader
                                title="  Onboarding Requirements"
                                description="  Attach verified medical and legal
                                        documents"
                                :icon="FileIcon"
                            />

                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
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
                                                        Max size: 5MB • Formats:
                                                        PDF, JPG, PNG
                                                    </p>
                                                </div>

                                                <span
                                                    v-if="
                                                        selectedFileNames[
                                                            file.name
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
                                                                file.name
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
                                        <FormLabel>{{ field.label }}</FormLabel>
                                        <FormControl>
                                            <Input
                                                v-bind="componentField"
                                                v-maska
                                                :data-maska="field.mask"
                                                :placeholder="field.placeholder"
                                            />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                            </div>
                        </section>

                        <Separator />
                        <section class="space-y-6">
                            <FormSectionHeader
                                title=" In Case of Emergency"
                                description="Emergency contact person and details"
                                :icon="User"
                            />

                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                                <FormField
                                    v-for="field in emergencyFields"
                                    :key="field.name"
                                    :name="field.name"
                                    v-slot="{ componentField }"
                                >
                                    <FormItem>
                                        <FormLabel>{{ field.label }}</FormLabel>
                                        <FormControl>
                                            <Input
                                                v-bind="componentField"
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
                        </section>
                        <Separator />

                        <section class="space-y-6">
                            <FormSectionHeader
                                title="Background"
                                description="Family and personal background details"
                                :icon="User"
                            />
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                                <FormField
                                    v-for="field in backgroundFields"
                                    :key="field.name"
                                    :name="field.name"
                                    v-slot="{ componentField }"
                                >
                                    <FormItem>
                                        <FormLabel>{{ field.label }}</FormLabel>
                                        <FormControl>
                                            <Input
                                                v-bind="componentField"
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
                        </section>
                    </form>
                </div>
            </div>
        </motion.div>
    </AppLayout>
</template>
