<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Spinner } from '@/components/ui/spinner';
import { Switch } from '@/components/ui/switch';
import { useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { toast } from 'vue-sonner';

/* -------------------------------------------------------------------------- */
/* Props / Emits                                                               */
/* -------------------------------------------------------------------------- */

const props = defineProps<{
    open: boolean;
    user: any;
    roles: Array<{
        uuid: string;
        role_name: string;
    }>;
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'updated'): void;
}>();

/* -------------------------------------------------------------------------- */
/* State                                                                       */
/* -------------------------------------------------------------------------- */

const roleState = ref<Record<string, boolean>>({});
const loading = ref(false);

/* -------------------------------------------------------------------------- */
/* Initialize from DB                                                          */
/* -------------------------------------------------------------------------- */

watch(
    () => props.user,
    () => {
        if (!props.user) return;

        roleState.value = {};

        props.roles.forEach((role) => {
            roleState.value[role.uuid] = props.user.roles.some(
                (r: any) => r.uuid === role.uuid,
            );
        });
    },
    { immediate: true },
);

/* -------------------------------------------------------------------------- */
/* Form Submit                                                                 */
/* -------------------------------------------------------------------------- */

const form = useForm({
    roles: [] as string[],
});

const submit = () => {
    loading.value = true;

    form.roles = Object.entries(roleState.value)
        .filter(([_, enabled]) => enabled)
        .map(([roleUuid]) => roleUuid);

    form.put(`/users/${props.user.id}/roles`, {
        preserveScroll: true,
        onSuccess: () => {
            toast.success('User roles updated');
            loading.value = false;
            emit('updated');
            close();
        },
        onError: () => {
            toast.error('Failed to update roles');
            loading.value = false;
        },
    });
};

const close = () => emit('update:open', false);
</script>

<template>
    <Dialog v-model:open="props.open">
        <DialogContent class="max-w-lg p-6">
            <DialogHeader>
                <DialogTitle>Assign Roles</DialogTitle>
            </DialogHeader>

            <!-- USER INFO -->
            <div class="mb-4 rounded border p-3 text-sm">
                <div class="font-medium">{{ user.name }}</div>
                <div class="text-muted-foreground">{{ user.email }}</div>
            </div>

            <!-- ROLE LIST -->
            <div class="space-y-3">
                <div
                    v-for="role in roles"
                    :key="role.uuid"
                    class="flex items-center justify-between rounded border px-4 py-3"
                >
                    <span class="font-medium">
                        {{ role.role_name }}
                    </span>
                    <Switch v-model="roleState[role.uuid]" />
                </div>
            </div>

            <!-- ACTIONS -->
            <div class="mt-6 flex justify-end gap-2">
                <Button variant="secondary" @click="close">
                    Cancel
                </Button>
                <Button
                    variant="bridge_digital"
                    :disabled="loading"
                    @click="submit"
                >
                    <Spinner v-if="loading" />
                    Save Changes
                </Button>
            </div>
        </DialogContent>
    </Dialog>
</template>
