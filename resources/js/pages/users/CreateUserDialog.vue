<script setup lang="ts">
import Badge from '@/components/ui/badge/Badge.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import {
    Form,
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
import Spinner from '@/components/ui/spinner/Spinner.vue';
import {
    Stepper,
    StepperDescription,
    StepperItem,
    StepperSeparator,
    StepperTitle,
    StepperTrigger,
} from '@/components/ui/stepper';
import { router } from '@inertiajs/vue3';
import { toTypedSchema } from '@vee-validate/zod';
import { Check, Circle, Dot } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import { toast } from 'vue-sonner';
import * as z from 'zod';

interface Employee {
    id: number;
    uuid: string;
    first_name: string;
    last_name: string;
    email: string;
    positions: Position[];
}

interface Position {
    uuid: string;
    name: string;
    unit_id: string;
    unit: Unit;
}

interface Role {
    id: number;
    uuid: string;
    name: string;
}

// interface Unit {
//     id: number;
//     uuid: string;
//     name: string;
//     type: string;
// }

interface Unit {
    id: number;
    uuid: string;
    name: string;
    type: string;
    organization: {
        uuid: string;
        name: string;
    };
}

const props = defineProps<{
    open: boolean;
    employees: Employee[];
    roles: Role[];
    units: Unit[];
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'submitted'): void;
}>();

// Find employee_self_service role UUID
const employeeSelfServiceRole = computed(() =>
    props.roles.find((r) => r.name.toLowerCase() === 'employee_self_service'),
);

// Track auto-selected unit info
const autoSelectedUnitInfo = ref<{
    unitName: string;
    positionName: string;
    employeeName: string;
} | null>(null);

// Form schemas for each step
const formSchema = [
    z.object({
        employee_id: z.string(),
    }),
    z
        .object({
            email: z.string(),
            password: z
                .string()
                .min(12, 'Password must be at least 12 characters'),
            confirm_password: z.string(),
        })
        .refine(
            (values) => {
                return values.password === values.confirm_password;
            },
            {
                message: 'Passwords must match!',
                path: ['confirm_password'],
            },
        ),
    z.object({
        roles: z.array(z.string()).default([]),
        assignments: z
            .array(
                z.object({
                    role_id: z.string(),
                    unit_ids: z
                        .array(z.string())
                        .min(1, 'Assign a specific unit to this selected role'),
                }),
            )
            .min(1),
    }),
];

const stepIndex = ref(1);
const steps = [
    {
        step: 1,
        title: 'Employee Selection',
        description: 'Search and identify the legal employee record',
    },
    {
        step: 2,
        title: 'Account Configuration',
        description: 'Verify identity and secure account access',
    },
    {
        step: 3,
        title: 'Access & Scope',
        description: 'Assign roles to specific organizational units',
    },
];

const spinner = ref(false);

function onSubmit(values: any) {
    // 1. Filter assignments to only include selected roles
    const cleanedValues = {
        ...values,
        assignments:
            values.assignments?.filter((a: any) =>
                values.roles?.includes(a.role_id),
            ) || [],
    };

    emit('update:open', false);
    emit('submitted');
    stepIndex.value = 1;
    autoSelectedUnitInfo.value = null;
    spinner.value = false;
    // toast('You submitted the following values:', {
    //     description: h(
    //         'pre',
    //         { class: 'mt-2 w-[320px] rounded-md bg-neutral-950 p-4' },
    //         h(
    //             'code',
    //             { class: 'text-white' },
    //             JSON.stringify(cleanedValues, null, 2),
    //         ),
    //     ),
    // });

    console.log('Form submitted!', cleanedValues);

    // 2. Start the Loading Toast immediately
    // We store the ID to update this specific toast later
    const toastId = toast.loading('Creating User...', {
        description: 'Assigning roles and units...',
    });

    spinner.value = true;

    // 3. Send the Request
    router.post('/users/store', cleanedValues, {
        onSuccess: () => {
            spinner.value = false;

            // 4. Update the loading toast to Success
            toast.success('User Created', {
                id: toastId, // This replaces the spinner with a checkmark
                description:
                    'The user account has been successfully registered.',
            });

            // 5. Reset and Close ONLY after success
            emit('update:open', false);
            emit('submitted');

            // Reset local states
            stepIndex.value = 1;
            autoSelectedUnitInfo.value = null;
        },
        onError: (errors) => {
            spinner.value = false;
            console.log(errors);

            // 6. Update the loading toast to Error
            toast.error('Failed to create user', {
                id: toastId, // Replaces spinner with an X
                description: 'Please check the form for validation errors.',
            });

            // Note: We do NOT close the modal here, so the user can fix the errors.
        },
    });
}

const closeDialog = () => {
    emit('update:open', false);
    stepIndex.value = 1;
    autoSelectedUnitInfo.value = null;
};

const handleEmployeeChange = (
    employeeUuid: any,
    setFieldValue: any,
    setValues: any,
    values: any,
) => {
    if (!employeeUuid || typeof employeeUuid !== 'string') return;

    const selectedEmployee = props.employees.find(
        (emp: any) => emp.uuid === employeeUuid,
    );

    if (selectedEmployee) {
        setFieldValue('email', selectedEmployee.email || '');

        // 🔍 LOG POSITIONS + UNITS
        console.group('Selected Employee Context');
        console.log(
            'Employee:',
            `${selectedEmployee.first_name} ${selectedEmployee.last_name}`,
        );

        selectedEmployee.positions.forEach((position) => {
            console.log('Position:', position.name);
            console.log('Unit:', position.unit.name);
            console.log('Unit UUID:', position.unit.uuid);
            console.log('---');
        });

        console.groupEnd();

        // Auto-select employee_self_service role and unit when employee is selected
        if (employeeSelfServiceRole.value && stepIndex.value === 1) {
            const defaultRoleId = employeeSelfServiceRole.value.uuid;

            // Get the first position's unit (you can modify this logic if needed)
            const primaryPosition = selectedEmployee.positions[0];
            const autoSelectedUnitId = primaryPosition?.unit?.uuid || '';

            // Store auto-selection info for display
            if (primaryPosition) {
                autoSelectedUnitInfo.value = {
                    unitName: primaryPosition.unit.name,
                    positionName: primaryPosition.name,
                    employeeName: `${selectedEmployee.first_name} ${selectedEmployee.last_name}`,
                };
            }

            // Set roles and assignments when moving to step 3
            setTimeout(() => {
                setFieldValue('roles', [defaultRoleId]);
                setFieldValue('assignments', [
                    {
                        role_id: defaultRoleId,
                        unit_id: autoSelectedUnitId,
                    },
                ]);
            }, 0);
        }
    }
};

const groupedUnits = computed(() => {
    return props.units.reduce((acc: Record<string, Unit[]>, unit) => {
        const orgName = unit.organization.name;
        acc[orgName] ||= [];
        acc[orgName].push(unit);
        return acc;
    }, {});
});
</script>

<template>
    <Dialog v-model:open="props.open">
        <DialogContent
            class="max-h-[100vh] w-full max-w-xl overflow-y-auto rounded-lg bg-white p-6 shadow-lg sm:max-w-lg md:max-w-xl lg:max-w-xl"
        >
            <DialogHeader>
                <DialogTitle class="text-xl font-bold">Create User</DialogTitle>
            </DialogHeader>
            <Form
                v-slot="{ meta, values, validate, setFieldValue, setValues }"
                as=""
                keep-values
                :validation-schema="toTypedSchema(formSchema[stepIndex - 1])"
            >
                <Stepper
                    v-slot="{
                        isNextDisabled,
                        isPrevDisabled,
                        nextStep,
                        prevStep,
                        modelValue,
                    }"
                    v-model="stepIndex"
                >
                    <form
                        @submit.prevent="
                            validate().then(() => {
                                if (stepIndex === steps.length && meta.valid)
                                    onSubmit(values);
                            })
                        "
                        class="space-y-6"
                    >
                        <div class="flex-start flex w-full gap-8">
                            <StepperItem
                                v-for="(step, index) in steps"
                                :key="step.step"
                                v-slot="{ state }"
                                class="relative flex w-full flex-col items-center justify-center"
                                :step="step.step"
                            >
                                <StepperSeparator
                                    v-if="
                                        step.step !==
                                        steps[steps.length - 1].step
                                    "
                                    class="absolute top-5 right-[calc(-50%+10px)] left-[calc(50%+20px)] block h-0.5 shrink-0 rounded-full bg-muted group-data-[state=completed]:bg-primary"
                                />
                                <StepperTrigger as-child>
                                    <Button
                                        :variant="
                                            state === 'completed' ||
                                            state === 'active'
                                                ? 'default'
                                                : 'outline'
                                        "
                                        size="icon"
                                        class="z-10 shrink-0 rounded-full"
                                        :class="
                                            state === 'active'
                                                ? 'ring-2 ring-ring ring-offset-2 ring-offset-background'
                                                : ''
                                        "
                                        :disabled="
                                            state !== 'completed' &&
                                            index >= (modelValue || 0) &&
                                            !meta.valid
                                        "
                                    >
                                        <Check
                                            v-if="state === 'completed'"
                                            class="size-5"
                                        />
                                        <Circle v-if="state === 'active'" />
                                        <Dot v-if="state === 'inactive'" />
                                    </Button>
                                </StepperTrigger>
                                <div
                                    class="mt-5 flex flex-col items-center text-center"
                                >
                                    <StepperTitle
                                        :class="
                                            state === 'active'
                                                ? 'text-primary'
                                                : ''
                                        "
                                        class="text-xs font-semibold transition lg:text-base"
                                    >
                                        {{ step.title }}
                                    </StepperTitle>
                                    <StepperDescription
                                        :class="
                                            state === 'active'
                                                ? 'text-primary'
                                                : ''
                                        "
                                        class="sr-only text-xs text-muted-foreground transition md:not-sr-only lg:text-sm"
                                    >
                                        <!-- {{ step.description }} -->
                                    </StepperDescription>
                                </div>
                            </StepperItem>
                        </div>

                        <div class="mt-4 flex flex-col gap-4">
                            <template v-if="stepIndex === 1">
                                <div>
                                    <p class="text-sm text-gray-500">
                                        Search and identify the legal employee
                                        record
                                    </p>
                                </div>
                                <FormField
                                    v-slot="{ componentField }"
                                    name="employee_id"
                                >
                                    <FormItem>
                                        <FormLabel>Employee</FormLabel>
                                        <Select
                                            v-bind="componentField"
                                            @update:model-value="
                                                (val) =>
                                                    handleEmployeeChange(
                                                        val,
                                                        setFieldValue,
                                                        setValues,
                                                        values,
                                                    )
                                            "
                                        >
                                            <FormControl>
                                                <SelectTrigger class="w-full">
                                                    <SelectValue
                                                        placeholder="Select a Employee"
                                                    />
                                                </SelectTrigger>
                                            </FormControl>
                                            <SelectContent>
                                                <SelectGroup>
                                                    <SelectItem
                                                        v-for="employee in employees"
                                                        :key="employee.uuid"
                                                        :value="employee.uuid"
                                                    >
                                                        {{
                                                            employee.first_name +
                                                            '  ' +
                                                            employee.last_name
                                                        }}
                                                    </SelectItem>
                                                </SelectGroup>
                                            </SelectContent>
                                        </Select>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                            </template>

                            <template v-if="stepIndex === 2">
                                <div>
                                    <p class="text-sm text-gray-500">
                                        'Verify identity and secure account
                                        access',
                                    </p>
                                </div>
                                <FormField
                                    v-slot="{ componentField }"
                                    name="email"
                                >
                                    <FormItem>
                                        <FormLabel>Email</FormLabel>
                                        <FormControl>
                                            <Input
                                                type="email"
                                                v-bind="componentField"
                                                placeholder="Enter Email"
                                                readonly
                                            />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                                <FormField
                                    v-slot="{ componentField }"
                                    name="password"
                                >
                                    <FormItem>
                                        <FormLabel>Password</FormLabel>
                                        <FormControl>
                                            <Input
                                                type="password"
                                                v-bind="componentField"
                                                placeholder="Set a Password"
                                            />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                                <FormField
                                    v-slot="{ componentField }"
                                    name="confirm_password"
                                >
                                    <FormItem>
                                        <FormLabel>Confirm Password</FormLabel>
                                        <FormControl>
                                            <Input
                                                type="password"
                                                v-bind="componentField"
                                                placeholder="Confirm Password"
                                            />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                            </template>

                            <template v-if="stepIndex === 3">
                                <div>
                                    <p class="text-sm text-gray-500">
                                        Assign roles to specific organizational
                                        units
                                    </p>
                                </div>
                                <FormField v-slot="{ field }" name="roles">
                                    <FormItem>
                                        <FormLabel>Role(s)</FormLabel>
                                        <Select
                                            v-bind="field"
                                            multiple
                                            @update:model-value="
                                                (selectedRoles: any) => {
                                                    if (
                                                        !selectedRoles ||
                                                        !Array.isArray(
                                                            selectedRoles,
                                                        )
                                                    )
                                                        return;

                                                    field.value = selectedRoles;

                                                    const current =
                                                        values.assignments ||
                                                        [];

                                                    // Build new assignments based on selected roles
                                                    const next = (
                                                        selectedRoles as string[]
                                                    ).map((roleId: string) => {
                                                        const existing =
                                                            current.find(
                                                                (a: any) =>
                                                                    a.role_id ===
                                                                    roleId,
                                                            );
                                                        return (
                                                            existing || {
                                                                role_id: roleId,
                                                                unit_ids: [],
                                                            }
                                                        );
                                                    });

                                                    setFieldValue(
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
                                                                field.value &&
                                                                field.value
                                                                    .length > 0
                                                            "
                                                        >
                                                            <span
                                                                v-for="roleId in field.value.slice(
                                                                    0,
                                                                    3,
                                                                )"
                                                                :key="roleId"
                                                                class="inline-flex items-center rounded-md bg-primary/10 px-2 py-0.5 text-xs"
                                                            >
                                                                {{
                                                                    roles.find(
                                                                        (r) =>
                                                                            r.uuid ===
                                                                            roleId,
                                                                    )?.name
                                                                }}
                                                            </span>
                                                            <span
                                                                v-if="
                                                                    field.value
                                                                        .length >
                                                                    3
                                                                "
                                                                class="inline-flex items-center px-2 py-0.5 text-xs text-muted-foreground"
                                                            >
                                                                +{{
                                                                    field.value
                                                                        .length -
                                                                    3
                                                                }}
                                                                more
                                                            </span>
                                                        </template>
                                                        <span
                                                            v-else
                                                            class="text-muted-foreground"
                                                            >Select Roles</span
                                                        >
                                                    </div>
                                                </SelectTrigger>
                                            </FormControl>
                                            <SelectContent>
                                                <SelectGroup>
                                                    <SelectItem
                                                        v-for="role in roles"
                                                        :key="role.uuid"
                                                        :value="role.uuid"
                                                    >
                                                        {{ role.name }}
                                                    </SelectItem>
                                                </SelectGroup>
                                            </SelectContent>
                                        </Select>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>

                                <div
                                    v-if="
                                        values.roles &&
                                        values.roles.length > 0 &&
                                        values.assignments &&
                                        values.assignments.length > 0
                                    "
                                    class="space-y-4"
                                >
                                    <FormField
                                        v-for="(
                                            assignment, index
                                        ) in values.assignments"
                                        :key="assignment.role_id"
                                        v-slot="{ field }"
                                        :name="`assignments.${index}.unit_ids`"
                                    >
                                        <FormItem
                                            v-if="
                                                values.roles.includes(
                                                    assignment.role_id,
                                                )
                                            "
                                        >
                                            <FormLabel>
                                                {{
                                                    roles.find(
                                                        (r) =>
                                                            r.uuid ===
                                                            assignment.role_id,
                                                    )?.name
                                                }}
                                            </FormLabel>

                                            <Select
                                                v-bind="field"
                                                multiple
                                                @update:model-value="
                                                    (selectedUnits: any) => {
                                                        if (
                                                            !selectedUnits ||
                                                            !Array.isArray(
                                                                selectedUnits,
                                                            )
                                                        )
                                                            return;
                                                        field.value =
                                                            selectedUnits;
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
                                                            <!-- Selected Chips -->
                                                            <template
                                                                v-if="
                                                                    field.value &&
                                                                    field.value
                                                                        .length >
                                                                        0
                                                                "
                                                            >
                                                                <span
                                                                    v-for="unitId in field.value.slice(
                                                                        0,
                                                                        3,
                                                                    )"
                                                                    :key="
                                                                        unitId
                                                                    "
                                                                    class="inline-flex items-center rounded-md bg-primary/10 px-2 py-0.5 text-xs"
                                                                >
                                                                    {{
                                                                        units.find(
                                                                            (
                                                                                u,
                                                                            ) =>
                                                                                u.uuid ===
                                                                                unitId,
                                                                        )?.name
                                                                    }}
                                                                </span>

                                                                <!-- Overflow -->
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
                                                                Select Unit(s)
                                                            </span>
                                                        </div>
                                                    </SelectTrigger>
                                                </FormControl>

                                                <SelectContent>
                                                    <template
                                                        v-for="(
                                                            units, orgName
                                                        ) in groupedUnits"
                                                        :key="orgName"
                                                    >
                                                        <SelectGroup>
                                                            <div
                                                                class="px-2 py-1 text-xs font-semibold text-muted-foreground"
                                                            >
                                                                {{ orgName }}
                                                                <Badge
                                                                    variant="secondary"
                                                                    class="ml-2"
                                                                >
                                                                    Company
                                                                </Badge>
                                                            </div>

                                                            <SelectItem
                                                                v-for="unit in units"
                                                                :key="unit.uuid"
                                                                :value="
                                                                    unit.uuid
                                                                "
                                                            >
                                                                {{ unit.name }}
                                                                <Badge
                                                                    variant="secondary"
                                                                    class="ml-2"
                                                                >
                                                                    {{
                                                                        unit.type
                                                                    }}
                                                                </Badge>
                                                            </SelectItem>
                                                        </SelectGroup>
                                                    </template>
                                                </SelectContent>
                                            </Select>

                                            <!-- Auto-selection info -->
                                            <p
                                                v-if="
                                                    autoSelectedUnitInfo &&
                                                    assignment.role_id ===
                                                        employeeSelfServiceRole?.uuid &&
                                                    field.value?.length
                                                "
                                                class="mt-1.5 text-xs text-muted-foreground"
                                            >
                                                (Auto-selected based on
                                                {{
                                                    autoSelectedUnitInfo.employeeName
                                                }}'s position as
                                                {{
                                                    autoSelectedUnitInfo.positionName
                                                }})
                                            </p>

                                            <FormMessage />
                                        </FormItem>
                                    </FormField>
                                </div>
                            </template>
                        </div>

                        <div class="flex items-center justify-between pt-6">
                            <Button variant="outline" @click="closeDialog">
                                Close
                            </Button>

                            <DialogFooter class="flex items-center">
                                <div class="flex items-center gap-3">
                                    <Button
                                        v-if="stepIndex !== 1"
                                        :disabled="isPrevDisabled"
                                        variant="outline"
                                        size="sm"
                                        @click="prevStep()"
                                    >
                                        Back
                                    </Button>

                                    <div class="flex items-center gap-3">
                                        <Button
                                            v-if="stepIndex !== 3"
                                            :type="
                                                meta.valid ? 'button' : 'submit'
                                            "
                                            :disabled="isNextDisabled"
                                            size="sm"
                                            @click="meta.valid && nextStep()"
                                        >
                                            Next
                                        </Button>

                                        <Button
                                            v-if="stepIndex === 3"
                                            size="sm"
                                            type="submit"
                                            variant="bridge_digital"
                                        >
                                            <Spinner v-if="spinner" />
                                            Create
                                        </Button>
                                    </div>
                                </div>
                            </DialogFooter>
                        </div>
                    </form>
                </Stepper>
            </Form>
        </DialogContent>
    </Dialog>
</template>
