<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';
import { toast } from 'vue-sonner';

import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import Spinner from '@/components/ui/spinner/Spinner.vue';
import { organization_store, organization_update } from '@/routes';

const props = defineProps<{
    open: boolean;
    mode: 'create' | 'edit'; // Removed 'view'
    unit?: any;
    parentUnit?: any;
    hasChildren: boolean; // Add this prop
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
}>();

const form = useForm({
    type: '',
    name: '',
    code: '',
    level: 1,
    parent_id: null as string | null,
});

const isOpen = computed({
    get: () => props.open,
    set: (v: boolean) => emit('update:open', v),
});

const dialogTitle = computed(() =>
    props.mode === 'edit' ? 'Edit Unit' : 'Create Unit',
);

const allowedTypes = computed(() => {
    if (!props.parentUnit) return ['Department', 'Division', 'Area', 'Section'];

    const parentType = props.parentUnit?.type?.toLowerCase();
    const map: Record<string, string[]> = {
        organization: ['Area', 'Division', 'Department'],

        // Divisions can contain other divisions or departments
        division: ['Division', 'Department', 'Area', 'Section'],

        // Departments can contain sub-departments or sections
        department: ['Department', 'Area', 'Section'],

        // Areas are flexible: can be regions or specific zones
        area: ['Division', 'Department', 'Section'],

        // Still the terminal node
        section: [],
    };

    return map[parentType] || ['Department'];
});

const resetForm = () => {
    form.clearErrors();

    if (props.mode === 'create') {
        form.reset();
        form.type = allowedTypes.value[0] || '';

        const isParentCompany =
            props.parentUnit?.type?.toLowerCase() === 'organization' ||
            props.parentUnit?.level === 0;

        form.parent_id = isParentCompany
            ? null
            : props.parentUnit?.uuid || null;
        form.level = isParentCompany ? 1 : props.parentUnit?.level + 1 || 1;
    } else {
        // Edit Mode
        form.type = props.unit?.type || '';
        form.name = props.unit?.label || props.unit?.name || '';
        form.code = props.unit?.code || '';
        form.parent_id = props.unit?.parent_id || null;
    }
};

watch(
    () => props.open,
    (newVal) => newVal && resetForm(),
);
watch(() => props.unit, resetForm);

const handleSubmit = () => {
    const options = {
        onSuccess: () => {
            toast.success(
                `Unit successfully ${props.mode === 'edit' ? 'updated' : 'added'}`,
            );
            isOpen.value = false;
            form.reset();
        },
        onError: () => toast.error(`Failed to ${props.mode} unit`),
    };

    if (props.mode === 'create') {
        form.post(organization_store().url, options);
    } else {
        form.put(organization_update({ unit: props.unit.uuid }).url, options);
    }
};
</script>

<template>
    <Dialog v-model:open="isOpen">
        <DialogContent class="max-w-xl">
            <DialogHeader>
                <DialogTitle>{{ dialogTitle }}</DialogTitle>
                <p
                    v-if="parentUnit && mode === 'create'"
                    class="text-sm text-slate-500"
                >
                    Adding under: <strong>{{ parentUnit.label }}</strong>
                </p>
            </DialogHeader>

            <form class="mt-4 space-y-5" @submit.prevent="handleSubmit">
                <div class="space-y-2">
                    <Label>Unit Type</Label>
                    <Select
                        v-model="form.type"
                        :disabled="allowedTypes.length === 0"
                    >
                        <SelectTrigger>
                            <SelectValue placeholder="Select type" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="type in allowedTypes"
                                :key="type"
                                :value="type"
                            >
                                <span class="capitalize">{{ type }}</span>
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>

                <div class="space-y-2">
                    <Label>Name <span class="text-red-500">*</span></Label>
                    <Input
                        v-model="form.name"
                        placeholder="e.g. Human Resources"
                    />
                    <p v-if="form.errors.name" class="text-xs text-red-500">
                        {{ form.errors.name }}
                    </p>
                </div>

                <div class="space-y-2">
                    <Label>Code<span class="text-red-500">*</span></Label>
                    <Input v-model="form.code" placeholder="HR-01" />
                    <p v-if="form.errors.code" class="text-xs text-red-500">
                        {{ form.errors.code }}
                    </p>
                </div>

                <DialogFooter>
                    <DialogClose as-child>
                        <Button variant="outline">Cancel</Button>
                    </DialogClose>

                    <Button
                        type="submit"
                        :disabled="!form.name || form.processing"
                        variant="bridge_digital"
                    >
                        <Spinner v-if="form.processing" class="mr-2" />
                        {{ mode === 'edit' ? 'Save Changes' : 'Create Unit' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
