<script setup lang="ts">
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
import { jobposting_update } from '@/routes';
import { useForm } from '@inertiajs/vue3';
import { toTypedSchema } from '@vee-validate/zod';
import { Check, Circle, Dot } from 'lucide-vue-next';
import { ref, watch } from 'vue';
import { toast } from 'vue-sonner';
import * as z from 'zod';

interface JobPosting {
    id: number;
    uuid: string;
    position_id: number;
    position: {
        id: number;
        role_name: string;
        department: {
            id: number;
            department_name: string;
        };
    };
    description: string;
    employment_type: string;
    experience_required: string;
    salary_range: string;
    status: string;
}

interface Position {
    id: number;
    uuid: string;
    position_name: string;
}

const props = defineProps<{
    open: boolean;
    positionss: Position[];
    positions: JobPosting | null;
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'submitted'): void;
}>();

// FIXED: Use a reactive ref to store form values across all steps
const formValues = ref({
    position_id: props.positions?.position_id,
    description: '',
    employment_type: '',
    experience_required: '',
    salary_range: '',
    status: '',
});

// FIXED: Watch for changes in positions prop and update formValues
watch(
    () => props.positions,
    (newPosition) => {
        if (newPosition) {
            formValues.value = {
                position_id: newPosition.position_id,
                description: newPosition.description,
                employment_type: newPosition.employment_type,
                experience_required: newPosition.experience_required,
                salary_range: newPosition.salary_range,
                status: newPosition.status,
            };
        }
    },
    { immediate: true },
);
console.log(props.positions);

const form = useForm({
    position_id: '',
    description: '',
    employment_type: '',
    experience_required: '',
    salary_range: '',
    status: '',
});

// Form schemas for each step
const formSchema = [
    z.object({
        position_id: z.string(),
        description: z.string().min(1, 'Description is required'),
    }),
    z.object({
        employment_type: z.enum(['Full-Time', 'Part-Time'], {
            required_error: 'Please select employment type',
        }),
        experience_required: z
            .string()
            .min(1, 'Experience required is required'),
        salary_range: z.string().min(1, 'Salary range is required'),
    }),
    z.object({
        status: z.enum(['Open', 'Closed', 'Pending'], {
            required_error: 'Please select a status',
        }),
    }),
];

const stepIndex = ref(1);
const steps = [
    {
        step: 1,
        title: 'Position Details',
        description: 'Select role and provide job description',
    },
    {
        step: 2,
        title: 'Job Requirements',
        description: 'Specify job qualifications and compensation',
    },
    {
        step: 3,
        title: 'Posting Status',
        description: 'Set the current job posting state',
    },
];

const spinner = ref(false);

function onSubmitForm() {
    if (!props.positions) {
        toast.error('No position selected!', {
            description: 'Cannot update.',
        });
        return;
    }

    // Update Inertia form with all collected values
    form.position_id = formValues.value.position_id;
    form.description = formValues.value.description;
    form.employment_type = formValues.value.employment_type;
    form.experience_required = formValues.value.experience_required;
    form.salary_range = formValues.value.salary_range;
    form.status = formValues.value.status;

    spinner.value = true;
    form.patch(jobposting_update({ jobPosting: props.positions.uuid }).url, {
        onSuccess: () => {
            emit('update:open', false);
            emit('submitted');
            console.log(form);
            toast.success('Position Post Updated Successfully!', {
                description: 'Changes have been saved.',
            });
            stepIndex.value = 1;
            spinner.value = false;
        },
        onError: (errors) => {
            spinner.value = false;
            toast.error('Failed to update job posting', {
                description: Object.values(errors).join(', '),
            });
        },
    });
}

const closeDialog = () => {
    emit('update:open', false);
    stepIndex.value = 1;
};
</script>

<template>
    <Dialog v-model:open="props.open">
        <DialogContent
            class="max-h-[100vh] w-full max-w-xl overflow-y-auto rounded-lg bg-white p-6 shadow-lg sm:max-w-lg md:max-w-xl lg:max-w-xl"
        >
            <DialogHeader>
                <DialogTitle class="text-xl font-bold"
                    >Edit Position</DialogTitle
                >
            </DialogHeader>

            <!-- FIXED: Removed keep-values, added key to force re-render on step change -->
            <Form
                v-slot="{ meta, validate, setFieldValue }"
                as=""
                :validation-schema="toTypedSchema(formSchema[stepIndex - 1])"
                :key="stepIndex"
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
                            validate().then((result) => {
                                if (
                                    result.valid &&
                                    stepIndex === steps.length
                                ) {
                                    onSubmitForm();
                                }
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
                                        class="text-sm font-semibold transition lg:text-base"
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
                                        {{ step.description }}
                                    </StepperDescription>
                                </div>
                            </StepperItem>
                        </div>

                        <div class="mt-4 flex flex-col gap-4">
                            <!-- STEP 1: Position Details -->
                            <template v-if="stepIndex === 1">
                                <FormField
                                    v-slot="{ componentField }"
                                    name="position_id"
                                    :model-value="formValues.position_id"
                                >
                                    <FormItem>
                                        <FormLabel>Position</FormLabel>
                                        <Select
                                            v-bind="componentField"
                                            :model-value="
                                                formValues.position_id
                                            "
                                            @update:model-value="
                                                (val) => {
                                                    formValues.position_id =
                                                        val;
                                                    componentField[
                                                        'onUpdate:modelValue'
                                                    ](val);
                                                }
                                            "
                                        >
                                            <FormControl>
                                                <SelectTrigger class="w-full">
                                                    <SelectValue
                                                        placeholder="Select a Position"
                                                    />
                                                </SelectTrigger>
                                            </FormControl>
                                            <SelectContent>
                                                <SelectGroup>
                                                    <SelectItem
                                                        v-for="position in positionss"
                                                        :key="position.id"
                                                        :value="
                                                            position.uuid.toString()
                                                        "
                                                    >
                                                        {{
                                                            position.position_name
                                                            
                                                        }}
                                                    </SelectItem>
                                                </SelectGroup>
                                            </SelectContent>
                                        </Select>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                                <FormField
                                    v-slot="{ componentField }"
                                    name="description"
                                    :model-value="formValues.description"
                                >
                                    <FormItem>
                                        <FormLabel>Description</FormLabel>
                                        <FormControl>
                                            <Input
                                                type="text"
                                                v-bind="componentField"
                                                :model-value="
                                                    formValues.description
                                                "
                                                @update:model-value="
                                                    (val) => {
                                                        formValues.description =
                                                            val;
                                                        componentField[
                                                            'onUpdate:modelValue'
                                                        ](val);
                                                    }
                                                "
                                                placeholder="Enter Description"
                                            />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                            </template>

                            <!-- STEP 2: Job Requirements -->
                            <template v-if="stepIndex === 2">
                                <FormField
                                    v-slot="{ componentField }"
                                    name="employment_type"
                                    :model-value="formValues.employment_type"
                                >
                                    <FormItem>
                                        <FormLabel>Employment Type</FormLabel>
                                        <Select
                                            v-bind="componentField"
                                            :model-value="
                                                formValues.employment_type
                                            "
                                            @update:model-value="
                                                (val) => {
                                                    formValues.employment_type =
                                                        val;
                                                    componentField[
                                                        'onUpdate:modelValue'
                                                    ](val);
                                                }
                                            "
                                        >
                                            <FormControl>
                                                <SelectTrigger class="w-full">
                                                    <SelectValue
                                                        placeholder="Select a Employment Type"
                                                    />
                                                </SelectTrigger>
                                            </FormControl>
                                            <SelectContent>
                                                <SelectGroup>
                                                    <SelectItem
                                                        value="Full-Time"
                                                        >Full-Time</SelectItem
                                                    >
                                                    <SelectItem
                                                        value="Part-Time"
                                                        >Part-Time</SelectItem
                                                    >
                                                </SelectGroup>
                                            </SelectContent>
                                        </Select>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                                <FormField
                                    v-slot="{ componentField }"
                                    name="experience_required"
                                    :model-value="
                                        formValues.experience_required
                                    "
                                >
                                    <FormItem>
                                        <FormLabel
                                            >Experience Required</FormLabel
                                        >
                                        <FormControl>
                                            <Input
                                                type="text"
                                                v-bind="componentField"
                                                :model-value="
                                                    formValues.experience_required
                                                "
                                                @update:model-value="
                                                    (val) => {
                                                        formValues.experience_required =
                                                            val;
                                                        componentField[
                                                            'onUpdate:modelValue'
                                                        ](val);
                                                    }
                                                "
                                                placeholder="Experience Required"
                                            />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                                <FormField
                                    v-slot="{ componentField }"
                                    name="salary_range"
                                    :model-value="formValues.salary_range"
                                >
                                    <FormItem>
                                        <FormLabel>Salary Range</FormLabel>
                                        <FormControl>
                                            <Input
                                                type="text"
                                                v-bind="componentField"
                                                :model-value="
                                                    formValues.salary_range
                                                "
                                                @update:model-value="
                                                    (val) => {
                                                        formValues.salary_range =
                                                            val;
                                                        componentField[
                                                            'onUpdate:modelValue'
                                                        ](val);
                                                    }
                                                "
                                                placeholder="Salary Range"
                                            />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                            </template>

                            <!-- STEP 3: Posting Status -->
                            <template v-if="stepIndex === 3">
                                <FormField
                                    v-slot="{ componentField }"
                                    name="status"
                                    :model-value="formValues.status"
                                >
                                    <FormItem>
                                        <FormLabel>Status</FormLabel>
                                        <Select
                                            v-bind="componentField"
                                            :model-value="formValues.status"
                                            @update:model-value="
                                                (val) => {
                                                    formValues.status = val;
                                                    componentField[
                                                        'onUpdate:modelValue'
                                                    ](val);
                                                }
                                            "
                                        >
                                            <FormControl>
                                                <SelectTrigger class="w-full">
                                                    <SelectValue
                                                        placeholder="Select a Status"
                                                    />
                                                </SelectTrigger>
                                            </FormControl>
                                            <SelectContent>
                                                <SelectGroup>
                                                    <SelectItem value="Open"
                                                        >Open</SelectItem
                                                    >
                                                    <SelectItem value="Closed"
                                                        >Closed</SelectItem
                                                    >
                                                    <SelectItem value="Pending"
                                                        >Pending</SelectItem
                                                    >
                                                </SelectGroup>
                                            </SelectContent>
                                        </Select>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                            </template>
                        </div>

                        <div class="flex items-center justify-between pt-6">
                            <Button variant="outline" @click="closeDialog">
                                Close
                            </Button>

                            <DialogFooter class="flex items-center">
                                <div class="flex items-center gap-3">
                                    <Button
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
                                        >
                                            <Spinner v-if="spinner" />
                                            Submit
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
