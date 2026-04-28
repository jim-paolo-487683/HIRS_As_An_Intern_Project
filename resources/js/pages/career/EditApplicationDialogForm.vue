<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { toTypedSchema } from '@vee-validate/zod';
import { h, ref } from 'vue';
import { toast } from 'vue-sonner';
import * as z from 'zod';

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
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import Spinner from '@/components/ui/spinner/Spinner.vue';
import { applicant_update } from '@/routes';

const props = defineProps<{
    open: boolean;
    applicantId: string;
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'submitted'): void;
}>();

// Form schema
const formSchema = z.object({
    status: z.enum(['Pending', 'Accepted', 'Rejected']),
});

const form = useForm({
    status: '',
});

const spinner = ref(false);

function onSubmit(values: { status: string }) {
    form.status = values.status;
    spinner.value = true;

    form.put(applicant_update({ applicant: props.applicantId }).url, {
        onSuccess: () => {
            spinner.value = false;
            emit('update:open', false);
            emit('submitted');

            toast('Application Status Updated!', {
                description: h(
                    'pre',
                    { class: 'mt-2 w-[320px] rounded-md bg-neutral-950 p-4' },
                    h(
                        'code',
                        { class: 'text-white' },
                        JSON.stringify(values, null, 2),
                    ),
                ),
            });
        },
        onError: () => {
            spinner.value = false;
        },
    });
}

const closeDialog = () => {
    emit('update:open', false);
};
</script>

<template>
    <Dialog v-model:open="props.open">
        <DialogContent
            class="w-full max-w-md rounded-lg bg-white p-6 shadow-lg"
        >
            <DialogHeader>
                <DialogTitle>Edit Applicant Status</DialogTitle>
            </DialogHeader>

            <Form
                as=""
                keep-values
                :validation-schema="toTypedSchema(formSchema)"
                v-slot="{ meta, values, validate }"
            >
                <form
                    @submit.prevent="
                        validate().then(() => meta.valid && onSubmit(values))
                    "
                    class="space-y-6"
                >
                    <FormField name="status" v-slot="{ componentField }">
                        <FormItem>
                            <FormLabel>Status</FormLabel>
                            <FormControl>
                                <Select v-bind="componentField">
                                    <SelectTrigger class="w-full">
                                        <SelectValue
                                            placeholder="Select a Status"
                                        />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectGroup>
                                            <SelectItem value="Pending"
                                                >Pending</SelectItem
                                            >

                                            <SelectItem value="Accepted"
                                                >Accepted</SelectItem
                                            >
                                            <SelectItem value="Rejected"
                                                >Rejected</SelectItem
                                            >
                                        </SelectGroup>
                                    </SelectContent>
                                </Select>
                            </FormControl>
                            <FormMessage />
                        </FormItem>
                    </FormField>

                    <DialogFooter class="flex justify-between">
                        <Button variant="outline" @click="closeDialog"
                            >Close</Button
                        >
                        <Button type="submit" size="sm">
                            <Spinner v-if="spinner" />
                            Submit
                        </Button>
                    </DialogFooter>
                </form>
            </Form>
        </DialogContent>
    </Dialog>
</template>
