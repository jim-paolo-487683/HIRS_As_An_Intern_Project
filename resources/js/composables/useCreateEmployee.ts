import { ref } from 'vue';
import { useForm } from 'vee-validate';
import { router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner'; // or your preferred toast library
import { employeeTypedSchemaCreate } from '@/types/employeeSchema';

export function useCreateEmployee() {
    

    const spinner = ref(false);

    const form = useForm({
        validationSchema: employeeTypedSchemaCreate
    });

    const onSubmit = form.handleSubmit((values) => {
        // Data cleaning logic
        const cleanedValues = {
            ...values,
            assignments: values.assignments?.filter((a: any) =>
                values.positions?.includes(a.position_id)
            ) || [],
        };

        const toastId = toast.loading('Creating Employee...', {
            description: 'Please wait while the system validates the data.',
        });

        spinner.value = true;

        router.post('/people/employees/store', cleanedValues, {
            onSuccess: () => {
                spinner.value = false;
                toast.success(`${values.first_name} ${values.last_name} Created`, {
                    id: toastId, 
                    description: 'The employee record was added successfully.',
                });
                form.resetForm();
            },
            onError: (errors) => {
                spinner.value = false;
                console.error(errors);
                toast.error('Submission Failed', {
                    id: toastId, 
                    description: 'Please check the form for validation errors.',
                });
            },
        });
    });

    return {
        form,
        spinner,
        onSubmit
    };
}