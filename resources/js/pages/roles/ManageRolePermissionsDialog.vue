<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import { Dialog, DialogContent, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Accordion, AccordionItem, AccordionTrigger, AccordionContent } from '@/components/ui/accordion';
import { Spinner } from '@/components/ui/spinner';
import { Switch } from '@/components/ui/switch';
import { useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { toast } from 'vue-sonner';

const props = defineProps<{
    open: boolean;
    role: any;
    modules: Array<{ uuid: string; module_code: string; module_name: string }>;
    permissions: Array<{ uuid: string; permission_code: string; permission_name: string }>;
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'updated'): void;
}>();

const loading = ref(false);
const accessState = ref<Record<string, Record<string, boolean>>>({}); // module_uuid -> CRUD

const CRUD = ['create', 'view', 'update', 'delete'] as const;

watch(
    () => props.role,
    () => {
        if (!props.role) return;

        accessState.value = {};

        // Initialize all modules + CRUD
        props.modules.forEach((module) => {
            accessState.value[module.uuid] = {
                create: false,
                view: false,
                update: false,
                delete: false,
            };
        });

        // Mark existing permissions
        props.role.permissions.forEach((p: any) => {
            const moduleUuid = p.pivot.module_uuid;
            const permCode = p.permission_code;
            if (accessState.value[moduleUuid]) {
                accessState.value[moduleUuid][permCode] = true;
            }
        });
    },
    { immediate: true }
);

const form = useForm({
    modules: {} as Record<string, Record<string, boolean>>,
});

const submit = () => {
    loading.value = true;

    form.modules = accessState.value;

    form.put(`/setup/roles/${props.role.uuid}/permissions`, {
        preserveScroll: true,
        onSuccess: () => {
            toast.success('Role permissions updated');
            loading.value = false;
            emit('updated');
            close();
        },
        onError: () => {
            toast.error('Failed to update role permissions');
            loading.value = false;
        },
    });
};

const close = () => emit('update:open', false);
</script>

<template>
    <Dialog v-model:open="props.open">
      <DialogContent class="max-w-2xl max-h-[80vh] overflow-y-auto p-6">
            <DialogHeader>
                <DialogTitle>Role Permissions</DialogTitle>
            </DialogHeader>

            <div class="mb-4 rounded border p-3 text-sm">
                <div class="font-medium text-lg">{{ role.role_name }}</div>
                <div class="text-muted-foreground">{{ role.role_code }}</div>
            </div>

            <Accordion type="multiple" class="space-y-2">
                <AccordionItem v-for="module in modules" :key="module.uuid" :value="module.uuid">
                    <AccordionTrigger>
                        <div class="font-medium">{{ module.module_name }}</div>
                    </AccordionTrigger>

                    <AccordionContent>
                        <div class="grid grid-cols-4 gap-4 p-2">
                            <div v-for="c in CRUD" :key="c" class="flex items-center gap-2">
                                <Switch v-model="accessState[module.uuid][c]" />
                                <span class="capitalize">{{ c }}</span>
                            </div>
                        </div>
                    </AccordionContent>
                </AccordionItem>
            </Accordion>

            <div class="mt-6 flex justify-end gap-2">
                <Button variant="secondary" @click="close">Cancel</Button>
                <Button variant="bridge_digital" :disabled="loading" @click="submit">
                    <Spinner v-if="loading" />
                    Save Changes
                </Button>
            </div>
        </DialogContent>
    </Dialog>
</template>
