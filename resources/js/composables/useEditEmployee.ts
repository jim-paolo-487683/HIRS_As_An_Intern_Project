import { ref, computed, type Ref } from 'vue';
import { useForm } from 'vee-validate';
import { router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import { employeeTypedSchemaEdit } from '@/types/employeeSchema';
import { employee_update } from '@/routes';
import { Employee, Position, Asset } from '@/types/employeeInterfaces';

interface EditProps {
    positions: Position[];
    assetsByPosition: Record<string, { asset: Asset }[]>;
    [key: string]: any;
}

export function useEditEmployee(employee: Ref<Employee | null>, props: EditProps) {
    const isEditMode = ref(false);
    const spinner = ref(false);

    // --- 1. View Logic ---
    const age = computed(() => {
        if (!employee.value?.date_of_birth) return null;
        const dob = new Date(employee.value.date_of_birth);
        const today = new Date();
        let years = today.getFullYear() - dob.getFullYear();
        const m = today.getMonth() - dob.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) years--;
        return years;
    });

    const getAssignedAssetIds = (positionId: string): string[] => {
        // Guard: ensure assetsByPosition exists before accessing keys
        const assignments = props?.assetsByPosition?.[positionId] || [];
        return assignments.map((a) => a.asset.uuid);
    };

    // --- 2. Data Mapping Helper ---
   // Helper function to get initial form values from employee data
const getInitialFormValues = (employee: Employee) => {
    // Extract position UUIDs from employee.positions
    const positionIds = employee.positions?.map((p) => p.uuid) || [];

    // Transform positions with pivot data into assignments format
    const assignments =
        employee.positions?.map((position) => ({
            position_id: position.uuid,
            salary_grade_id: position.pivot?.salary_grade_id || '', //
            salary: Number(position.pivot?.salary),
            salary_mode: position.pivot?.salary_mode || 'monthly', // Provide default
            hazard_pay: Number(position.pivot?.hazard_pay),
            transpo_allowance: Number(position.pivot?.transpo_allowance),
            employment_status: position.pivot?.employment_status || 'full-time', // Provide def
            is_primary: Boolean(position.pivot?.is_primary),
            start_date: position.pivot?.start_date || '',
            end_date: position.pivot?.end_date || '',
            asset_ids: getAssignedAssetIds(position.uuid), // ADD THIS LINE
        })) || [];

    const values = {
        first_name: employee.first_name ?? '',
        nick_name: employee.nick_name ?? '',
        middle_name: employee.middle_name ?? '',
        last_name: employee.last_name ?? '',
        suffix: employee.suffix ?? '',
        date_of_birth: employee.date_of_birth ?? '',
        address: employee.address ?? '',
        email: employee.email ?? '',
        contact_number: employee.contact_number ?? '',
        civil_status: employee.civil_status ?? '',
        blood_type: employee.blood_type ?? '',
        height: employee.height ? Number(employee.height) : undefined,
        weight: employee.weight ? Number(employee.weight) : undefined,
        gender: employee.gender ?? '',
        religion: employee.religion ?? '',

        // POSITION & ASSIGNMENTS
        positions: positionIds,
        assignments: assignments,

        shift_id: employee.shift?.uuid ?? '',
        hire_date: employee.hire_date ?? '',
        tenure: employee.tenure ?? '',
        status: employee.status as
            | 'active'
            | 'on_leave'
            | 'awol'
            | 'suspended'
            | 'resigned'
            | 'terminated',

        sss_no: employee.statutory_info.sss_no ?? '',
        philhealth_no: employee.statutory_info.philhealth_no ?? '',
        pagibig_no: employee.statutory_info.pagibig_no ?? '',
        tin_no: employee.statutory_info.tin_no ?? '',

        emergency_name: employee.emergency_name ?? '',
        emergency_contact: employee.emergency_contact ?? '',
        emergency_address: employee.emergency_address ?? '',

        father_name: employee.father_name ?? '',
        father_contact: employee.father_contact ?? '',
        father_address: employee.father_address ?? '',
        mother_name: employee.mother_name ?? '',
        mother_contact: employee.mother_contact ?? '',
        mother_address: employee.mother_address ?? '',
        spouse_name: employee.spouse_name ?? '',
        spouse_contact: employee.spouse_contact ?? '',
        spouse_address: employee.spouse_address ?? '',
    };

    return values;
};
    // --- 3. Form Initialization ---
    const form = useForm({
        validationSchema: employeeTypedSchemaEdit,
        // Guard: Check if employee.value exists before mapping
        initialValues: employee.value ? getInitialFormValues(employee.value) : {},
    });

    // --- 4. Actions ---
    const startEdit = () => {
        if (!employee.value) return;
        
        const initialValues = getInitialFormValues(employee.value);
        form.resetForm({ values: initialValues });

        // Force vee-validate to recognize the dynamic arrays
        setTimeout(() => {
            form.setFieldValue('positions', initialValues.positions);
            form.setFieldValue('assignments', initialValues.assignments);
        }, 0);

        isEditMode.value = true;
    };

    const cancelEdit = () => {
        form.resetForm();
        isEditMode.value = false;
    };

    const onSubmit = form.handleSubmit((values) => {
        if (!employee.value) return;

        spinner.value = true;
        const updateUrl = employee_update(employee.value.uuid);
        const toastId = toast.loading('Updating Employee Record...');

        router.post(updateUrl, {
            ...values,
            _method: 'PATCH',
        }, {
            forceFormData: true,
            onSuccess: () => {
                spinner.value = false;
                isEditMode.value = false;

                // Sync UI State
                const mappedPositions = values.positions
                    ?.map((uuid: string) => props.positions.find((p) => p.uuid === uuid))
                    .filter(Boolean) || [];

                employee.value = {
                    ...employee.value,
                    ...values,
                    positions: mappedPositions,
                } as Employee;

                form.resetForm({
                    values: getInitialFormValues(employee.value),
                });
                
                toast.success('Employee updated successfully', { id: toastId });
            },
            onError: (errors) => {
                spinner.value = false;
                toast.error('Failed to update', { 
                    id: toastId,
                    description: Object.values(errors).join(', ') 
                });
            },
        });
    });

    return {
        form,
        isEditMode,
        spinner,
        age,
        startEdit,
        cancelEdit,
        getInitialFormValues,
        onSubmit
    };
}