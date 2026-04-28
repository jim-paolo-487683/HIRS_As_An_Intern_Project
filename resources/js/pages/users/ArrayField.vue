<script setup lang="ts">
import { toTypedSchema } from '@vee-validate/zod'
import { X } from 'lucide-vue-next'
import { useFieldArray, useForm, Field as VeeField } from 'vee-validate'
import { toast } from 'vue-sonner'
import { z } from 'zod'

import { Button } from '@/components/ui/button'
import {
  Card,
  CardContent,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from '@/components/ui/card'
import {
  Field,
  FieldContent,
  FieldDescription,
  FieldError,
  FieldGroup,
  FieldLegend,
  FieldSet,
} from '@/components/ui/field'
import {
  InputGroup,
  InputGroupAddon,
  InputGroupButton,
  InputGroupInput,
} from '@/components/ui/input-group'

const formSchema = toTypedSchema(
  z.object({
    emails: z
      .array(
        z.object({
          address: z.string().email('Enter a valid email address.'),
        }),
      )
      .min(1, 'Add at least one email address.')
      .max(5, 'You can add up to 5 email addresses.'),
  }),
)

const { handleSubmit, resetForm, errors } = useForm({
  validationSchema: formSchema,
  initialValues: {
    emails: [{ address: '' }, { address: '' }],
  },
})

const { remove, push, fields } = useFieldArray('emails')

function addEmail() {
  push({ address: '' })
}

const onSubmit = handleSubmit((data) => {
  toast('You submitted the following values:', {
    description: h('pre', { class: 'bg-code text-code-foreground mt-2 w-[320px] overflow-x-auto rounded-md p-4' }, h('code', JSON.stringify(data, null, 2))),
    position: 'bottom-right',
    class: 'flex flex-col gap-2',
    style: {
      '--border-radius': 'calc(var(--radius)  + 4px)',
    },
  })
})
</script>

<template>
  <Card class="w-full sm:max-w-md">
    <CardHeader class="border-b">
      <CardTitle>Contact Emails</CardTitle>
      <CardDescription>Manage your contact email addresses.</CardDescription>
    </CardHeader>
    <CardContent>
      <form id="form-vee-array" @submit="onSubmit">
        <FieldSet class="gap-4">
          <FieldLegend variant="label">
            Email Addresses
          </FieldLegend>
          <FieldDescription>
            Add up to 5 email addresses where we can contact you.
          </FieldDescription>
          <FieldGroup class="gap-4">
            <VeeField
              v-for="(field, index) in fields"
              :key="field.key"
              v-slot="{ field: fieldProps, errors: fieldErrors }"
              :name="`emails[${index}].address`"
            >
              <Field
                orientation="horizontal"
                :data-invalid="!!fieldErrors.length"
              >
                <FieldContent>
                  <InputGroup>
                    <InputGroupInput
                      :id="`form-vee-array-email-${index}`"
                      v-bind="fieldProps"
                      :aria-invalid="!!fieldErrors.length"
                      placeholder="name@example.com"
                      type="email"
                      autocomplete="email"
                    />
                    <InputGroupAddon
                      v-if="fields.length > 1"
                      align="inline-end"
                    >
                      <InputGroupButton
                        type="button"
                        variant="ghost"
                        size="icon-xs"
                        :aria-label="`Remove email ${index + 1}`"
                        @click="remove(index)"
                      >
                        <X />
                      </InputGroupButton>
                    </InputGroupAddon>
                  </InputGroup>
                  <FieldError v-if="fieldErrors.length" :errors="fieldErrors" />
                </FieldContent>
              </Field>
            </VeeField>
            <Button
              type="button"
              variant="outline"
              size="sm"
              :disabled="fields.length >= 5"
              @click="addEmail"
            >
              Add Email Address
            </Button>
          </FieldGroup>
          <FieldError v-if="errors.emails" :errors="[errors.emails]" />
        </FieldSet>
      </form>
    </CardContent>
    <CardFooter class="border-t">
      <Field orientation="horizontal">
        <Button type="button" variant="outline" @click="resetForm">
          Reset
        </Button>
        <Button type="submit" form="form-vee-array">
          Save
        </Button>
      </Field>
    </CardFooter>
  </Card>
</template>

<!-- //-----------------------------------------------------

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
import { toTypedSchema } from '@vee-validate/zod';
import { Check, Circle, Dot } from 'lucide-vue-next';
import { useFieldArray, useForm } from 'vee-validate';
import { computed, h, ref, watch } from 'vue';
import { toast } from 'vue-sonner';
import * as z from 'zod';

const props = defineProps<{
  open: boolean;
  employees: any;
  roles: any;
  units: any;
}>();

const emit = defineEmits<{
  (e: 'update:open', value: boolean): void;
  (e: 'submitted'): void;
}>();

// --- SCHEMAS ---
const formSchema = [
  z.object({ employee_id: z.string().min(1, 'Required') }),
  z.object({
    email: z.string().email(),
    password: z.string().min(2),
    confirm_password: z.string(),
  }).refine((data) => data.password === data.confirm_password, {
    message: "Passwords don't match",
    path: ["confirm_password"],
  }),
  z.object({
    roles: z.array(z.string()).min(1, 'Select at least one role'),
    assignments: z.array(
      z.object({
        role_id: z.string(),
        unit_id: z.string().min(1, 'Unit is required'),
      })
    ),
  }),
];

const stepIndex = ref(1);
const steps = [
  { step: 1, title: 'Employee', description: 'Select Employee' },
  { step: 2, title: 'Account', description: 'Configure Access' },
  { step: 3, title: 'Access', description: 'Assign Units' },
];

// --- 1. UNIFIED FORM SETUP ---
// We define the validation schema as a computed property so it updates when stepIndex changes
const currentSchema = computed(() => toTypedSchema(formSchema[stepIndex.value - 1]));

const { values, setFieldValue, resetForm, handleSubmit, validate } = useForm({
  validationSchema: currentSchema,
  keepValues: true, // Critical: keeps data when steps change
  initialValues: {
    roles: [],
    assignments: [],
  },
});

// --- 2. FIELD ARRAY LOGIC ---
// Now this is connected to the SAME form instance as the inputs
const { fields: assignmentFields, replace } = useFieldArray('assignments');

const roleMap = computed(() =>
  Object.fromEntries(props.roles.map((r: any) => [r.uuid, r.name]))
);

// --- 3. THE WATCHER ---
// This will now correctly trigger because the Select in the template writes to 'values.roles'
watch(
  () => values.roles,
  (roles) => {
    const currentRoles = roles || [];
    
    // Create new array based on selection, preserving existing unit selections if they exist
    const newAssignments = currentRoles.map((roleId) => {
      const existing = values.assignments?.find((a: any) => a.role_id === roleId);
      return existing || { role_id: roleId, unit_id: '' };
    });

    replace(newAssignments);
  },
  { deep: true }
);

// --- HANDLERS ---

const handleEmployeeChange = (employeeUuid: string) => {
  const selectedEmployee = props.employees.find((emp: any) => emp.uuid === employeeUuid);
  if (selectedEmployee) {
    setFieldValue('email', selectedEmployee.email || '');
  }
};

const nextStep = async () => {
  // Validate ONLY the current step before moving forward
  const result = await validate();
  if (result.valid) {
    stepIndex.value++;
  }
};

const prevStep = () => {
  if (stepIndex.value > 1) stepIndex.value--;
};

const onSubmit = handleSubmit((values) => {
  console.log('Final Submission:', values);
  toast('Submitted!', { description: JSON.stringify(values, null, 2) });
  emit('submitted');
  emit('update:open', false);
});
</script>

<template>
  <Dialog :open="props.open" @update:open="(val) => emit('update:open', val)">
    <DialogContent class="max-h-[90vh] overflow-y-auto w-full max-w-xl">
      <DialogHeader>
        <DialogTitle>Create User</DialogTitle>
      </DialogHeader>

      <form @submit="onSubmit" class="space-y-6">
        
        <Stepper v-model="stepIndex" class="flex w-full items-start gap-2">
           <StepperItem
              v-for="step in steps"
              :key="step.step"
              :step="step.step"
              class="relative flex w-full flex-col items-center justify-center"
            >
              <StepperSeparator v-if="step.step !== steps.length" class="absolute left-[calc(50%+20px)] right-[calc(-50%+10px)] top-5 block h-0.5 shrink-0 rounded-full bg-muted group-data-[state=completed]:bg-primary" />
              <StepperTrigger as-child>
                <Button 
                  :variant="stepIndex === step.step ? 'default' : 'outline'"
                  size="icon"
                  class="z-10 rounded-full"
                  :disabled="true" 
                >
                  <Check v-if="stepIndex > step.step" class="size-4" />
                  <Circle v-if="stepIndex === step.step" class="size-4" />
                  <Dot v-if="stepIndex < step.step" class="size-4" />
                </Button>
              </StepperTrigger>
              <div class="mt-2 text-center text-xs font-medium">
                {{ step.title }}
              </div>
           </StepperItem>
        </Stepper>

        <div class="mt-6">
          
          <template v-if="stepIndex === 1">
            <FormField v-slot="{ componentField }" name="employee_id">
              <FormItem>
                <FormLabel>Employee</FormLabel>
                <Select 
                  v-bind="componentField" 
                  @update:model-value="(val) => {
                     componentField.onChange(val);
                     handleEmployeeChange(val as string);
                  }"
                >
                  <FormControl>
                    <SelectTrigger>
                      <SelectValue placeholder="Select Employee" />
                    </SelectTrigger>
                  </FormControl>
                  <SelectContent>
                    <SelectItem v-for="emp in employees" :key="emp.uuid" :value="emp.uuid">
                      {{ emp.first_name }} {{ emp.last_name }}
                    </SelectItem>
                  </SelectContent>
                </Select>
                <FormMessage />
              </FormItem>
            </FormField>
          </template>

          <template v-if="stepIndex === 2">
            <FormField v-slot="{ componentField }" name="email">
               <FormItem>
                 <FormLabel>Email</FormLabel>
                 <FormControl><Input v-bind="componentField" readonly /></FormControl>
                 <FormMessage />
               </FormItem>
            </FormField>
            <div class="grid grid-cols-2 gap-4 mt-4">
              <FormField v-slot="{ componentField }" name="password">
                 <FormItem>
                   <FormLabel>Password</FormLabel>
                   <FormControl><Input type="password" v-bind="componentField" /></FormControl>
                   <FormMessage />
                 </FormItem>
              </FormField>
              <FormField v-slot="{ componentField }" name="confirm_password">
                 <FormItem>
                   <FormLabel>Confirm</FormLabel>
                   <FormControl><Input type="password" v-bind="componentField" /></FormControl>
                   <FormMessage />
                 </FormItem>
              </FormField>
            </div>
          </template>

          <template v-if="stepIndex === 3">
            <FormField v-slot="{ componentField }" name="roles">
              <FormItem>
                <FormLabel>Role(s)</FormLabel>
                <Select v-bind="componentField" multiple>
                  <FormControl>
                    <SelectTrigger>
                       <SelectValue placeholder="Select Roles" />
                    </SelectTrigger>
                  </FormControl>
                  <SelectContent>
                    <SelectItem v-for="role in roles" :key="role.uuid" :value="role.uuid">
                      {{ role.name }}
                    </SelectItem>
                  </SelectContent>
                </Select>
                <FormMessage />
              </FormItem>
            </FormField>

            <div class="mt-6 space-y-4 border rounded-md p-4 bg-slate-50">
               <div v-if="assignmentFields.length === 0" class="text-sm text-muted-foreground text-center">
                 Select a role above to assign units.
               </div>

               <div 
                 v-for="(field, index) in assignmentFields" 
                 :key="field.key" 
                 class="flex items-center gap-4"
               >
                  <div class="w-1/3 text-sm font-semibold truncate">
                    {{ roleMap[field.value.role_id] }}
                  </div>

                  <FormField 
                    v-slot="{ componentField }" 
                    :name="`assignments[${index}].unit_id`"
                  >
                    <FormItem class="flex-1">
                      <Select v-bind="componentField">
                        <FormControl>
                          <SelectTrigger>
                            <SelectValue placeholder="Select Unit" />
                          </SelectTrigger>
                        </FormControl>
                        <SelectContent>
                          <SelectItem v-for="unit in units" :key="unit.uuid" :value="unit.uuid">
                            {{ unit.name }}
                          </SelectItem>
                        </SelectContent>
                      </Select>
                      <FormMessage />
                    </FormItem>
                  </FormField>
               </div>
            </div>
          </template>

        </div>

        <DialogFooter class="mt-6">
           <Button type="button" variant="outline" @click="emit('update:open', false)">Cancel</Button>
           <div class="flex gap-2">
             <Button type="button" variant="ghost" @click="prevStep" :disabled="stepIndex === 1">Back</Button>
             
             <Button type="button" v-if="stepIndex < 3" @click="nextStep">Next</Button>
             <Button type="submit" v-else>Create User</Button>
           </div>
        </DialogFooter>

      </form>
    </DialogContent>
  </Dialog>
</template> --> -->