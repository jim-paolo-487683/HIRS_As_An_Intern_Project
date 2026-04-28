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
import { jobposting_store } from '@/routes';
import { useForm } from '@inertiajs/vue3';
import { toTypedSchema } from '@vee-validate/zod';
import { Check, Circle, Dot } from 'lucide-vue-next';
import { h, ref } from 'vue';
import { toast } from 'vue-sonner';
import * as z from 'zod';

interface Position {
    id: number;
    uuid: string;
    position_name: string;
}

const props = defineProps<{
    open: boolean;
    positions: Position[];
}>();

const form = useForm({
    position_id: '',
    description: '',
    employment_type: '',
    experience_required: '',
    salary_range: '',
    status: '',
});

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'submitted'): void;
}>();

// Form schemas for each step
const formSchema = [
    z.object({
        position_id: z.string(),
        description: z.string(),
    }),
    z.object({
        employment_type: z.union([
            z.literal('Full-Time'),
            z.literal('Part-Time'),
        ]),
        experience_required: z.string(),
        salary_range: z.string(),
    }),

    z.object({
        status: z.union([
            z.literal('Open'),
            z.literal('Closed'),
            z.literal('Pending'),
        ]),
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
function onSubmitForm(values: any) {
    form.position_id = values.position_id;
    form.description = values.description;
    form.employment_type = values.employment_type;
    form.experience_required = values.experience_required;
    form.salary_range = values.salary_range;
    form.status = values.status;
    console.log(form);

    spinner.value = true;
    form.post(jobposting_store().url, {
        onSuccess: () => {
            //form.reset(); // reset the form fields
            emit('update:open', false); // close the dialog
            emit('submitted'); // notify parent
            toast('Position Posted Successfully!', {
                description: 'The position has been added to the public page.',
            });
            stepIndex.value = 1;
            spinner.value = false;
            

           
        },
    });
}

const closeDialog = () => {
    emit('update:open', false);
    stepIndex.value = 1;
};
</script>
<!-- @update:open="emit('update:open', $event) -->
<template>
    <Dialog v-model:open="props.open">
        <DialogContent
            class="max-h-[100vh] w-full max-w-xl overflow-y-auto rounded-lg bg-white p-6 shadow-lg sm:max-w-lg md:max-w-xl lg:max-w-xl"
        >
            <DialogHeader>
                <DialogTitle class="text-xl font-bold"
                    >Add Position</DialogTitle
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
                            <template v-if="stepIndex === 1">
                                <FormField
                                    v-slot="{ componentField }"
                                    name="position_id"
                                >
                                    <FormItem>
                                        <FormLabel>Position</FormLabel>
                                        <Select v-bind="componentField">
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
                                                        v-for="position in positions"
                                                        :key="position.uuid"
                                                        :value="position.uuid"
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
                                >
                                    <FormItem>
                                        <FormLabel>Description</FormLabel>
                                        <FormControl>
                                            <Input
                                                type="text"
                                                v-bind="componentField"
                                                placeholder="Enter Description"
                                            />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                            </template>

                            <template v-if="stepIndex === 2">
                                <FormField
                                    v-slot="{ componentField }"
                                    name="employment_type"
                                >
                                    <FormItem>
                                        <FormLabel>Employment Type</FormLabel>
                                        <Select v-bind="componentField">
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
                                >
                                    <FormItem>
                                        <FormLabel
                                            >Experience Required</FormLabel
                                        >
                                        <FormControl>
                                            <Input
                                                type="text"
                                                v-bind="componentField"
                                                placeholder="Experience Required"
                                            />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                                <FormField
                                    v-slot="{ componentField }"
                                    name="salary_range"
                                >
                                    <FormItem>
                                        <FormLabel>Salary Range</FormLabel>
                                        <FormControl>
                                            <Input
                                                type="text"
                                                v-bind="componentField"
                                                placeholder="Salary Range"
                                            />
                                        </FormControl>
                                        <FormMessage />
                                    </FormItem>
                                </FormField>
                            </template>

                            <template v-if="stepIndex === 3">
                                <FormField
                                    v-slot="{ componentField }"
                                    name="status"
                                >
                                    <FormItem>
                                        <FormLabel>Status</FormLabel>
                                        <Select v-bind="componentField">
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
                                <!-- LEFT: Close Button -->

                                <!-- RIGHT: Step Navigation -->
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
                                            Post Position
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
