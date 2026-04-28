<script setup lang="ts">
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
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

import Input from '@/components/ui/input/Input.vue';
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
import { application_submit } from '@/routes';
import { useForm } from '@inertiajs/vue3';
import { toTypedSchema } from '@vee-validate/zod';
import { Check, Circle, Dot, FileCheck } from 'lucide-vue-next';
import { ref } from 'vue';
import { toast } from 'vue-sonner';
import * as z from 'zod';

const props = defineProps<{
    open: boolean;
    positionId: string;
}>();

const form = useForm({
    position_posted_id: '',
    first_name: '',
    middle_name: '',
    last_name: '',
    date_of_birth: '',
    gender: '',
    address: '',
    email: '',
    contact_number: '',
    resume_path: null as File | null,
    cover_letter_path: null as File | null,
});

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'submitted'): void;
}>();

// File validation helpers
const MAX_FILE_SIZE = 5 * 1024 * 1024; // 5MB
const ACCEPTED_FILE_TYPES = [
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
];

const fileValidation = z
    .instanceof(File)
    .refine(
        (file) => file.size <= MAX_FILE_SIZE,
        'File size must be less than 5MB',
    )
    .refine(
        (file) => ACCEPTED_FILE_TYPES.includes(file.type),
        'Only PDF, DOC, and DOCX formats are supported',
    );

// Form schemas for each step
const formSchema = [
    z.object({
        first_name: z.string().min(1, 'First name is required'),
        middle_name: z.string().optional(),
        last_name: z.string().min(1, 'Last name is required'),
        date_of_birth: z.string().optional(),
        gender: z.union([
            z.literal('Male'),
            z.literal('Female'),
            z.literal('Other'),
        ]),
        address: z.string().optional(),
    }),
    z.object({
        email: z.string().email(),
        contact_number: z
            .string()
            .length(11, 'Contact number must be exactly 11 digits')
            .regex(/^\d+$/, 'Contact number must contain only digits'),
    }),
    z.object({
        resume_path: fileValidation,
        cover_letter_path: fileValidation,
    }),
];

const stepIndex = ref(1);
const steps = [
    {
        step: 1,
        title: 'Personal Details',
        description: 'Provide your personal information',
    },
    {
        step: 2,
        title: 'Contact Information',
        description: 'Provide your email and phone number',
    },
    {
        step: 3,
        title: 'Documents',
        description: 'Upload resume and cover letter',
    },
];

// Track selected files for display
const selectedFileNames = ref<Record<string, string>>({});

const spinner = ref(false);

function handleFileChange(fieldName: string, event: Event, setValue: Function) {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0] || null;

    if (file) {
        selectedFileNames.value[fieldName] = file.name;
        setValue(file);
    } else {
        delete selectedFileNames.value[fieldName];
        setValue(null);
    }
}

function resetForm() {
    stepIndex.value = 1;
    selectedFileNames.value = {};
    form.reset();
}

function onSubmitForm(values: any) {
    form.position_posted_id = props.positionId;
    form.first_name = values.first_name;
    form.middle_name = values.middle_name;
    form.last_name = values.last_name;
    form.date_of_birth = values.date_of_birth;
    form.gender = values.gender;
    form.address = values.address;
    form.email = values.email;
    form.contact_number = values.contact_number;
    form.resume_path = values.resume_path;
    form.cover_letter_path = values.cover_letter_path;
    console.log(form);
    spinner.value = true;
    form.post(application_submit().url, {
        onSuccess: () => {
            emit('update:open', false);
            emit('submitted');
            toast.success('Application Submitted Successfully!', {
                description: 'Your application has been received.',
            });
            resetForm();
            spinner.value = false;
        },
        onError: (errors) => {
            spinner.value = false;
            toast.error('Failed to submit application. Please try again.');
            console.error('Submission errors:', errors);
        },
    });
}

const closeDialog = () => {
    emit('update:open', false);
    resetForm();
};
</script>

<template>
    <Dialog v-model:open="props.open">
        <DialogContent
            class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-lg bg-white p-6 shadow-lg"
        >
            <DialogHeader>
                <DialogTitle class="text-xl font-bold"
                    >Apply Position</DialogTitle
                >
            </DialogHeader>
            <Form
                v-slot="{ meta, values, validate }"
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
                                    onSubmitForm(values);
                            })
                        "
                        class="space-y-6"
                    >
                        <div class="flex w-full gap-8">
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

                        <div class="mt-6 space-y-4">
                            <template v-if="stepIndex === 1">
                                <FormField
                                    v-slot="{ componentField }"
                                    name="first_name"
                                >
                                    <FormItem>
                                        <FormLabel>First Name</FormLabel>
                                        <FormControl>
                                            <Input
                                                type="text"
                                                v-bind="componentField"
                                                placeholder="Enter First Name"
                                            />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                                <FormField
                                    v-slot="{ componentField }"
                                    name="middle_name"
                                >
                                    <FormItem>
                                        <FormLabel>Middle Name</FormLabel>
                                        <FormControl>
                                            <Input
                                                type="text"
                                                v-bind="componentField"
                                                placeholder="Enter Middle Name"
                                            />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                                <FormField
                                    v-slot="{ componentField }"
                                    name="last_name"
                                >
                                    <FormItem>
                                        <FormLabel>Last Name</FormLabel>
                                        <FormControl>
                                            <Input
                                                type="text"
                                                v-bind="componentField"
                                                placeholder="Enter Last Name"
                                            />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                                <FormField
                                    v-slot="{ componentField }"
                                    name="date_of_birth"
                                >
                                    <FormItem>
                                        <FormLabel>Birthdate</FormLabel>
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
                                    name="gender"
                                    v-slot="{ componentField }"
                                >
                                    <FormItem>
                                        <FormLabel>Gender</FormLabel>
                                        <FormControl>
                                            <Select v-bind="componentField">
                                                <SelectTrigger class="w-full">
                                                    <SelectValue
                                                        placeholder="Select a Gender"
                                                    />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    <SelectGroup>
                                                        <SelectItem value="Male"
                                                            >Male</SelectItem
                                                        >
                                                        <SelectItem
                                                            value="Female"
                                                            >Female</SelectItem
                                                        >
                                                        <SelectItem
                                                            value="Other"
                                                            >Other</SelectItem
                                                        >
                                                    </SelectGroup>
                                                </SelectContent>
                                            </Select>
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>

                                <FormField
                                    v-slot="{ componentField }"
                                    name="address"
                                >
                                    <FormItem>
                                        <FormLabel>Address</FormLabel>
                                        <FormControl>
                                            <Input
                                                type="text"
                                                v-bind="componentField"
                                                placeholder="Enter Address"
                                            />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                            </template>

                            <template v-if="stepIndex === 2">
                                <FormField
                                    v-slot="{ componentField }"
                                    name="email"
                                >
                                    <FormItem>
                                        <FormLabel>Email</FormLabel>
                                        <FormControl>
                                            <Input
                                                type="text"
                                                v-bind="componentField"
                                                placeholder="Enter Email"
                                            />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                                <FormField
                                    v-slot="{ componentField }"
                                    name="contact_number"
                                >
                                    <FormItem>
                                        <FormLabel>Contact Number</FormLabel>
                                        <FormControl>
                                            <Input
                                                type="text"
                                                v-bind="componentField"
                                                placeholder="Enter Contact Number"
                                            />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                            </template>

                            <template v-if="stepIndex === 3">
                                <FormField
                                    name="resume_path"
                                    v-slot="{
                                        value,
                                        handleChange,
                                        errorMessage,
                                    }"
                                >
                                    <FormItem>
                                        <FormLabel>Resume</FormLabel>
                                        <FormControl>
                                            <div class="space-y-2">
                                                <div>
                                                    <Input
                                                        type="file"
                                                        accept=".pdf,.doc,.docx"
                                                        @change="
                                                            handleFileChange(
                                                                'resume_path',
                                                                $event,
                                                                handleChange,
                                                            )
                                                        "
                                                    />
                                                    <p
                                                        class="mt-1 text-xs text-muted-foreground"
                                                    >
                                                        Max size: 5MB • Formats:
                                                        PDF, DOC, DOCX
                                                    </p>
                                                </div>
                                                <span
                                                    v-if="
                                                        selectedFileNames[
                                                            'resume_path'
                                                        ]
                                                    "
                                                    class="flex items-center gap-1.5 rounded-md bg-green-50 px-3 py-1.5 text-sm text-green-700"
                                                >
                                                    <FileCheck
                                                        class="h-4 w-4 flex-shrink-0"
                                                    />
                                                    <span
                                                        class="truncate font-medium"
                                                    >
                                                        {{
                                                            selectedFileNames[
                                                                'resume_path'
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
                                    name="cover_letter_path"
                                    v-slot="{
                                        value,
                                        handleChange,
                                        errorMessage,
                                    }"
                                >
                                    <FormItem>
                                        <FormLabel>Cover Letter</FormLabel>
                                        <FormControl>
                                            <div class="space-y-2">
                                                <div>
                                                    <Input
                                                        type="file"
                                                        accept=".pdf,.doc,.docx"
                                                        @change="
                                                            handleFileChange(
                                                                'cover_letter_path',
                                                                $event,
                                                                handleChange,
                                                            )
                                                        "
                                                    />
                                                    <p
                                                        class="mt-1 text-xs text-muted-foreground"
                                                    >
                                                        Max size: 5MB • Formats:
                                                        PDF, DOC, DOCX
                                                    </p>
                                                </div>
                                                <span
                                                    v-if="
                                                        selectedFileNames[
                                                            'cover_letter_path'
                                                        ]
                                                    "
                                                    class="flex items-center gap-1.5 rounded-md bg-green-50 px-3 py-1.5 text-sm text-green-700"
                                                >
                                                    <FileCheck
                                                        class="h-4 w-4 flex-shrink-0"
                                                    />
                                                    <span
                                                        class="truncate font-medium"
                                                    >
                                                        {{
                                                            selectedFileNames[
                                                                'cover_letter_path'
                                                            ]
                                                        }}
                                                    </span>
                                                </span>
                                            </div>
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                            </template>
                        </div>

                        <div
                            class="flex items-center justify-between border-t pt-6"
                        >
                            <Button
                                variant="outline"
                                type="button"
                                @click="closeDialog"
                            >
                                Cancel
                            </Button>

                            <div class="flex items-center gap-3">
                                <Button
                                    v-if="stepIndex > 1"
                                    :disabled="isPrevDisabled"
                                    variant="outline"
                                    size="sm"
                                    type="button"
                                    @click="prevStep()"
                                >
                                    Back
                                </Button>

                                <Button
                                    v-if="stepIndex < steps.length"
                                    :disabled="!meta.valid"
                                    size="sm"
                                    type="button"
                                    @click="nextStep()"
                                >
                                    Next
                                </Button>

                                <Button
                                    v-if="stepIndex === steps.length"
                                    size="sm"
                                    variant="bridge_digital"
                                    type="submit"
                                    :disabled="spinner"
                                >
                                    <Spinner v-if="spinner" class="mr-2" />
                                    Submit
                                </Button>
                            </div>
                        </div>
                    </form>
                </Stepper>
            </Form>
        </DialogContent>
    </Dialog>
</template>
