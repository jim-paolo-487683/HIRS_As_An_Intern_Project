<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
} from '@/components/ui/dialog';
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
import Switch from '@/components/ui/switch/Switch.vue';
import { useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { toast } from 'vue-sonner';

interface ApprovalStepForm {
  uuid?: string;
  step_order: number;
  is_parallel: boolean;
  required_approvals?: number;
  approver_role_uuid?: string; // sequential
  approver_role_uuids?: string[]; // parallel
}

const props = defineProps<{
  open: boolean;
  approval: any; // ApprovalWorkflow
  approverRoles: Array<{ uuid: string; role_name: string }>;
}>();

const emit = defineEmits<{
  (e: 'update:open', value: boolean): void;
  (e: 'updated'): void;
}>();

const spinner = ref(false);
const steps = ref<ApprovalStepForm[]>([]);

// preload steps from approval workflow
watch(
  () => props.approval,
  () => {
    if (!props.approval) return;
    steps.value = props.approval.steps.map((s: any) => ({
      uuid: s.uuid,
      step_order: s.step_order,
      is_parallel: s.is_parallel,
      required_approvals: s.required_approvals,
      approver_role_uuid: s.is_parallel ? undefined : s.role?.uuid,
      approver_role_uuids: s.is_parallel
        ? s.parallel_roles?.map((r: any) => r.uuid)
        : undefined,
    }));
  },
  { immediate: true }
);

const form = useForm({ steps: steps.value });

// --- Watch parallel approvers and auto-adjust required approvals ---
watch(
  steps,
  (newSteps) => {
    newSteps.forEach((step) => {
      if (step.is_parallel && step.approver_role_uuids) {
        // Max required approvals cannot exceed number of selected approvers
        if (!step.required_approvals || step.required_approvals > step.approver_role_uuids.length) {
          step.required_approvals = step.approver_role_uuids.length;
        }
      }
    });
  },
  { deep: true }
);

// --- Actions ---
const addStep = () => {
  steps.value.push({
    step_order: steps.value.length + 1,
    is_parallel: false,
    approver_role_uuid: undefined,
    approver_role_uuids: [],
    required_approvals: 1,
  });
};

const removeStep = (index: number) => {
  steps.value.splice(index, 1);
};

const close = () => emit('update:open', false);

const submit = () => {
  // --- Validation ---
  for (const step of steps.value) {
    if (step.is_parallel) {
      if (!step.approver_role_uuids || step.approver_role_uuids.length < 2) {
        return toast.error('Parallel steps must have at least 2 approvers.');
      }
      if (step.required_approvals! > step.approver_role_uuids.length) {
        return toast.error('Required approvals cannot exceed number of selected approvers.');
      }
    } else if (!step.approver_role_uuid) {
      return toast.error('Sequential steps require one approver.');
    }
  }

  // --- Submit ---
  spinner.value = true;
  form.steps = steps.value;
  form.put(`/setup/approval-workflows/${props.approval.uuid}/steps`, {
    preserveScroll: true,
    onSuccess: () => {
      toast.success('Approval steps updated');
      spinner.value = false;
      emit('updated');
      close();
    },
    onError: () => {
      toast.error('Failed to update approval steps');
      spinner.value = false;
    },
  });
};
</script>

<template>
  <Dialog v-model:open="props.open">
    <DialogContent class="max-h-[80vh] max-w-3xl overflow-y-auto p-6">
      <DialogHeader>
        <DialogTitle>Manage Approval Steps</DialogTitle>
      </DialogHeader>

      <div v-for="(step, index) in steps" :key="index" class="mb-4 rounded border p-3">
        <div class="mb-2 flex items-center justify-between">
          <span class="font-medium">Step {{ step.step_order }}</span>
          <Button variant="secondary" size="sm" @click="removeStep(index)">Remove</Button>
        </div>

        <!-- Parallel Switch -->
        <div class="mb-2 flex items-center gap-2">
          <Switch v-model="step.is_parallel" />
          <span class="text-sm font-medium">Parallel</span>
        </div>

        <!-- Required Approvals -->
        <div v-if="step.is_parallel" class="mb-2">
          <Input
            type="number"
            min="1"
            :max="step.approver_role_uuids?.length || 1"
            v-model.number="step.required_approvals"
            placeholder="Required approvals"
            class="w-full rounded border px-2 py-1"
          />
          <p class="text-xs text-muted-foreground">
            Number of approvals required for this step (max: {{ step.approver_role_uuids?.length || 1 }})
          </p>
        </div>

        <!-- Approver Selection -->
        <div>
          <!-- Sequential -->
          <Select
            v-if="!step.is_parallel"
            v-model="step.approver_role_uuid"
            class="w-full rounded border px-2 py-1"
          >
            <SelectTrigger class="w-full">
              <SelectValue placeholder="Select Approver" />
            </SelectTrigger>
            <SelectContent>
              <SelectGroup>
                <SelectItem
                  v-for="role in props.approverRoles"
                  :key="role.uuid"
                  :value="role.uuid"
                >
                  {{ role.role_name }}
                </SelectItem>
              </SelectGroup>
            </SelectContent>
          </Select>

          <!-- Parallel -->
          <Select
            v-else
            v-model="step.approver_role_uuids"
            multiple
            class="w-full rounded border px-2 py-1"
          >
            <SelectTrigger class="w-full">
              <SelectValue placeholder="Select Approvers" />
            </SelectTrigger>
            <SelectContent>
              <SelectGroup>
                <SelectItem
                  v-for="role in props.approverRoles"
                  :key="role.uuid"
                  :value="role.uuid"
                >
                  {{ role.role_name }}
                </SelectItem>
              </SelectGroup>
            </SelectContent>
          </Select>
        </div>
      </div>

      <div class="mb-4 flex gap-2">
        <Button variant="secondary" @click="addStep">Add Step</Button>
      </div>

      <div class="flex justify-end gap-2">
        <Button variant="secondary" @click="close">Cancel</Button>
        <Button variant="bridge_digital" :disabled="spinner" @click="submit">
          
          <Spinner v-if="spinner"/>
          Save Changes
        </Button>
      </div>
    </DialogContent>
  </Dialog>
</template>
