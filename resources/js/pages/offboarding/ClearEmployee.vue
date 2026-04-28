<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetHeader,
    SheetTitle,
} from '@/components/ui/sheet';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Separator } from '@/components/ui/separator';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { ScrollArea } from '@/components/ui/scroll-area';
import { Laptop, PackageCheck, Calendar, Hash, AlertCircle } from 'lucide-vue-next';
// import { Employee } from '@/types/employeeInterfaces';
interface Employee {
    id: number;
    uuid: string;
    employee_id: string;
    first_name: string;
    middle_name?: string | null;
    last_name: string;
    email: string;
    civil_status: string;
    asset_assignments: AssetAssignment[];
    status: string;
}


interface AssetAssignment {
    id: number;
    uuid: string;
    asset_id: string;
    employee_id: string;
    position_id: string;
    issuer_id: string;
    assigned_at: string;
    returned_at: string;
    condition_out: string;
    condition_in: string;
    remarks: string;
    asset: Asset;
}

interface Asset {
    id: number;
    uuid: string;
    name: string;
    category: string;
    serial_no: string;
    unit: Unit;
}

interface Unit {
    id: number;
    uuid: string;
    name: string;
    type: string;
}

const props = defineProps<{
    open: boolean;
    employee: Employee | undefined;
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'clear', assignmentId: number): void;
}>();

const isOpen = computed({
    get: () => props.open,
    set: (value: boolean) => emit('update:open', value),
});

// Store form data for each assignment independently
// Structure: { [assignmentId]: { condition_in: 'good', remarks: '' } }
const formData = ref<Record<number, { condition_in: string; remarks: string }>>({});

// Store loading state for each assignment independently
// Structure: { [assignmentId]: true/false }
const processingState = ref<Record<number, boolean>>({});

// Initialize form data when employee changes
watch(() => props.employee, (newEmp) => {
    if (newEmp?.asset_assignments) {
        const initialData: Record<number, { condition_in: string; remarks: string }> = {};
        newEmp.asset_assignments.forEach((assignment) => {
            // Only initialize if not already present (preserves user input if prop refreshes)
            if (!formData.value[assignment.id]) {
                initialData[assignment.id] = { 
                    condition_in: 'good', 
                    remarks: '' 
                };
            }
        });
        formData.value = { ...formData.value, ...initialData };
    }
}, { immediate: true });

const conditions = [
    { value: 'new', label: ' New' },
    { value: 'good', label: 'Good / Working' },
    { value: 'fair', label: 'Fair / Worn' },
    { value: 'damaged', label: 'Damaged' },
    { value: 'missing', label: 'Missing / Lost' },
];

const handleClearance = (assignmentId: number) => {
    const data = formData.value[assignmentId];

    // 1. Simple Validation
    if (!data || !data.condition_in) {
        toast.error('Please select a condition');
        return;
    }

    // 2. Set processing state for THIS specific item
    processingState.value[assignmentId] = true;

    // 3. Submit
    router.put(`/asset-assignments/${assignmentId}/return`, data, {
        preserveScroll: true,
        onSuccess: () => {
            processingState.value[assignmentId] = false;
            toast.success('Asset returned successfully');
      
        },
        onError: () => {
            processingState.value[assignmentId] = false;
            toast.error('Failed to process return');
        }
    });
};
</script>

<template>
    <Sheet v-model:open="isOpen">
        <SheetContent
            side="right"
            class="flex h-screen flex-col p-0 sm:max-w-md"
        >
            <SheetHeader class="p-6 pb-4 bg-muted/5">
                <div class="space-y-1">
                    <SheetTitle class="text-xl font-bold tracking-tight">
                        Asset Clearance
                    </SheetTitle>
                    <SheetDescription class="flex items-center gap-2 font-medium text-primary">
                        {{ employee?.first_name }} {{ employee?.last_name }}
                        <span class="text-muted-foreground">•</span>
                        <span class="font-mono text-xs">{{ employee?.employee_id }}</span>
                    </SheetDescription>
                </div>
            </SheetHeader>

            <Separator />

            <ScrollArea class="flex-1 px-6">
                <div class="py-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-semibold uppercase tracking-wider text-muted-foreground">
                            Assigned Assets
                        </h3>
                        <Badge variant="secondary" class="font-mono text-xs">
                            {{ employee?.asset_assignments?.length || 0 }} Items
                        </Badge>
                    </div>

                    <div v-if="employee?.asset_assignments?.length" class="space-y-6">
                        <div 
                            v-for="assignment in employee.asset_assignments" 
                            :key="assignment.id"
                            class="group relative overflow-hidden rounded-xl border bg-card p-4 transition-all hover:border-primary/50 hover:shadow-md"
                        >
                            <div class="flex flex-col gap-3">
                                <div class="flex items-start justify-between">
                                    <div class="space-y-1">
                                        <h4 class="font-bold leading-none text-foreground flex items-center gap-2">
                                            <Laptop class="h-4 w-4 text-primary" />
                                            {{ assignment.asset?.name || 'Unknown Asset' }}
                                        </h4>
                                        <p class="text-xs text-muted-foreground pl-6">
                                            {{ assignment.asset?.category || 'Hardware' }}
                                        </p>
                                    </div>
                                    <Badge variant="outline" class="bg-blue-50 text-blue-700 border-blue-200">
                                        {{ assignment.condition_out.toLocaleUpperCase()}}
                                    </Badge>
                                </div>

                                <div class="grid grid-cols-2 gap-2 py-2 pl-6">
                                    <div class="flex items-center gap-1.5 text-xs text-muted-foreground bg-muted/30 p-1 rounded">
                                        <Hash class="h-3.5 w-3.5 opacity-70" />
                                        <span class="font-mono">{{ assignment.asset?.serial_no || 'No S/N' }}</span>
                                    </div>
                                    <div class="flex items-center gap-1.5 text-xs text-muted-foreground bg-muted/30 p-1 rounded">
                                        <Calendar class="h-3.5 w-3.5 opacity-70" />
                                        <span>Issued: {{ assignment.assigned_at || 'N/A' }}</span>
                                    </div>
                                </div>

                                <Separator class="opacity-50 my-1" />

                                <div class="space-y-4 pt-2">
                                    <div class="space-y-1.5">
                                        <Label>Condition on Return</Label>
                                        <Select 
                                            v-if="formData[assignment.id]" 
                                            v-model="formData[assignment.id].condition_in"
                                        >
                                            <SelectTrigger>
                                                <SelectValue placeholder="Select condition" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectItem 
                                                    v-for="cond in conditions" 
                                                    :key="cond.value" 
                                                    :value="cond.value"
                                                >
                                                    {{ cond.label }}
                                                </SelectItem>
                                            </SelectContent>
                                        </Select>
                                    </div>

                                    <div class="space-y-1.5">
                                        <Label>Remarks / Issues</Label>
                                        <Textarea
                                            v-if="formData[assignment.id]"
                                            v-model="formData[assignment.id].remarks"
                                            placeholder="Note any damage, missing parts, or comments..."
                                          
                                        />
                                    </div>

                                    <Button 
                                        size="sm" 
                                        class="w-full gap-2 transition-all"
                                        :class="processingState[assignment.id] ? 'opacity-80' : 'hover:bg-green-600'"
                                        variant="bridge_digital"
                                        :disabled="processingState[assignment.id]"
                                        @click="handleClearance(assignment.id)"
                                    >
                                        <PackageCheck class="h-4 w-4" v-if="!processingState[assignment.id]" />
                                        <div v-else class="h-4 w-4 animate-spin rounded-full border-2 border-current border-t-transparent" />
                                        
                                        {{ processingState[assignment.id] ? 'Processing Return...' : 'Confirm Return' }}
                                    </Button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-else class="flex flex-col items-center justify-center py-12 text-center animate-in fade-in zoom-in duration-300">
                        <div class="rounded-full bg-green-50 p-6 mb-4">
                            <PackageCheck class="h-10 w-10 text-green-600" />
                        </div>
                        <h3 class="text-lg font-medium text-foreground">All Clear!</h3>
                        <p class="mt-2 text-sm text-muted-foreground max-w-[200px]">
                            This employee has no pending assets to return.
                        </p>
                    </div>
                </div>
            </ScrollArea>
        </SheetContent>
    </Sheet>
</template>