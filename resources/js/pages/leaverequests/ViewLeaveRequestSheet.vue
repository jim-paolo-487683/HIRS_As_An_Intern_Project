<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { Building2, CheckCircle2, ChevronLeft, XCircle } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import { toast } from 'vue-sonner';

import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { ScrollArea } from '@/components/ui/scroll-area';
import { Sheet, SheetContent } from '@/components/ui/sheet';
import { Textarea } from '@/components/ui/textarea';
import { approve_leave_request, reject_leave_request } from '@/routes';

const props = defineProps<{
    open: boolean;
    request: any | null;
}>();

const emit = defineEmits(['update:open']);

const isOpen = computed({
    get: () => props.open,
    set: (v) => {
        if (!v) resetState();
        emit('update:open', v);
    },
});

const isSubmitting = ref(false);
const isRejecting = ref(false);
const rejectReason = ref('');

const resetState = () => {
    isRejecting.value = false;
    rejectReason.value = '';
    isSubmitting.value = false;
};

// APPROVE LOGIC
const handleApprove = () => {
    isSubmitting.value = true;
    router.post(
        approve_leave_request({ uuid: props.request.uuid }).url,
        {},
        {
            onSuccess: () => {
                isOpen.value = false;
                toast.success('Request approved successfully');
            },
            onFinish: () => (isSubmitting.value = false),
            onError: () => toast.error('Failed to approve request'),
        },
    );
};

// REJECT LOGIC (using your provided workflow)
const handleRejectSubmit = () => {
    if (!rejectReason.value)
        return toast.error('Please provide a reason for rejection');

    isSubmitting.value = true;

    router.post(
        reject_leave_request({ uuid: props.request.uuid }).url,
        { reason: rejectReason.value }, // This is your 'pendingValues'
        {
            onSuccess: () => {
                isOpen.value = false;
                toast('Leave Request Rejected', {
                    description: 'The leave request was rejected successfully.',
                });
                resetState();
            },
            onError: (errors) => {
                console.error(errors);
                isSubmitting.value = false;
                toast.error('Failed to reject the request');
            },
        },
    );
};
</script>

<template>
    <Sheet v-model:open="isOpen">
        <SheetContent class="flex h-full w-full flex-col border-l p-0 shadow-2xl sm:max-w-md">
            
            <div class="px-6 py-4 border-b bg-slate-50/50">
                <SheetHeader class="space-y-1">
                    <div class="flex items-center justify-between">
                         <Badge 
                            :variant="request?.status === 'pending' ? 'outline' : 'secondary'"
                            class="capitalize"
                            :class="{
                                'text-amber-600 border-amber-200 bg-amber-50': request?.status === 'pending',
                                'text-emerald-600 border-emerald-200 bg-emerald-50': request?.status === 'approved',
                                'text-red-600 border-red-200 bg-red-50': request?.status === 'rejected',
                            }"
                        >
                            {{ request?.status }}
                        </Badge>
                    </div>
                    <SheetTitle>Leave Request Details</SheetTitle>
                </SheetHeader>
            </div>

            <ScrollArea class="flex-1 px-6">
                <div v-if="!isRejecting" class="animate-in space-y-6 py-6 duration-300 fade-in slide-in-from-right-4">
                    
                    <div class="space-y-2">
                        <Label class="text-xs uppercase tracking-wider text-muted-foreground">Employee</Label>
                        <div class="rounded-xl border bg-white p-4 shadow-sm">
                            <p class="leading-tight font-bold text-slate-900">
                                {{ request?.first_name }} {{ request?.last_name }}
                            </p>
                            <p class="mt-1 text-sm text-slate-500">
                                {{ request?.position_name }}
                            </p>
                            <div class="mt-3 flex items-center gap-1.5 text-[11px] font-medium text-slate-400">
                                <Building2 class="h-3 w-3" />
                                {{ request?.unit_name }}
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <Label class="text-xs uppercase tracking-wider text-muted-foreground">Schedule</Label>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-xl border bg-slate-50/50 p-3">
                                <span class="block text-[10px] font-bold text-slate-400 uppercase">Start</span>
                                <span class="text-sm font-bold text-slate-900">{{ request?.from_date }}</span>
                            </div>
                            <div class="rounded-xl border bg-slate-50/50 p-3">
                                <span class="block text-[10px] font-bold text-slate-400 uppercase">End</span>
                                <span class="text-sm font-bold text-slate-900">{{ request?.to_date }}</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between rounded-xl border border-emerald-100 bg-emerald-50/30 p-3">
                            <span class="text-xs font-medium text-emerald-800">Leave Type</span>
                            <Badge variant="outline" class="border-emerald-200 bg-white text-emerald-700">
                                {{ request?.leave_type }}
                            </Badge>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <Label class="text-xs uppercase tracking-wider text-muted-foreground">Purpose</Label>
                        <div class="rounded-xl border border-dashed bg-slate-50 p-4 text-sm leading-relaxed text-slate-600 italic">
                            "{{ request?.purpose || 'No reason provided.' }}"
                        </div>
                    </div>

                    <div v-if="request?.status !== 'pending'" class="rounded-xl border bg-slate-50 p-4">
                        <div class="gap-2 mb-2">
                            <Info class="h-4 w-4 text-slate-400" />
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Decision Log</h3>
                        </div>
                        
                        <div v-if="request?.status === 'approved'" class="text-sm text-slate-600">
                            <p>Approved On:</p>
                            <p class="text-xs text-slate-400 mt-1">
                                {{ request?.raw?.approvals?.[0]?.created_at ? new Date(request.raw.approvals[0].created_at).toDateString() : 'Date N/A' }}
                            </p>
                        </div>

                        <div v-if="request?.status === 'rejected'" class="text-sm text-slate-600">
                            <p>Rejected On:</p>
                            <p class="text-xs text-slate-400 mt-1">
                                {{ request?.raw?.rejection?.created_at ? new Date(request.raw.rejection.created_at).toDateString() : 'Date N/A' }}
                            </p>
                            <!-- <p class="text-sm font-medium text-red-600 mt-1 ">Rejection Reason:</p> -->
                            <p class="mt-1">Rejected Reason:</p>
                            <p class="text-sm text-slate-700 bg-white p-2 rounded border border-red-100">
                                {{ request?.raw?.rejection?.reason || 'No specific reason given.' }}
                            </p>
                        </div>
                    </div>

                </div>

                <div v-else class="animate-in space-y-6 py-6 duration-300 fade-in slide-in-from-left-4">
                    <button @click="isRejecting = false" class="flex items-center gap-1 text-xs font-medium text-slate-500 transition-colors hover:text-slate-900">
                        <ChevronLeft class="h-4 w-4" /> Back to details
                    </button>
                    <div class="space-y-4">
                        <div class="flex gap-3 rounded-xl border border-red-100 bg-red-50 p-4">
                            <XCircle class="h-5 w-5 shrink-0 text-red-500" />
                            <p class="text-xs leading-normal font-medium text-red-700">
                                Please provide a reason for rejection. This will be sent to the employee.
                            </p>
                        </div>
                        <div class="space-y-2">
                            <Label>Reason</Label>
                            <Textarea v-model="rejectReason" placeholder="e.g., Insufficient leave credits..." class="min-h-[120px]" />
                        </div>
                    </div>
                </div>
            </ScrollArea>

            <div class="border-t bg-white p-6">
                
                <div v-if="request?.status === 'pending' && !isRejecting" class="flex flex-col gap-2">
                    <Button variant="bridge_digital" class="h-11 shadow-md shadow-emerald-600/10" @click="handleApprove" :disabled="isSubmitting">
                        <CheckCircle2 class="mr-2 h-4 w-4" v-if="!isSubmitting" />
                        <span v-else class="mr-2 h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" />
                        {{ isSubmitting ? 'Approving...' : 'Approve Application' }}
                    </Button>
                    <Button variant="ghost" class="h-11 font-bold text-red-600 hover:bg-red-50" @click="isRejecting = true">
                        Reject Request
                    </Button>
                </div>

                <div v-else-if="request?.status === 'pending' && isRejecting" class="flex flex-col gap-2">
                    <Button variant="destructive" class="h-11 shadow-lg shadow-red-600/20" @click="handleRejectSubmit" :disabled="isSubmitting">
                        <span v-if="isSubmitting" class="mr-2 h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white" />
                        {{ isSubmitting ? 'Rejecting...' : 'Confirm Rejection' }}
                    </Button>
                    <Button variant="ghost" @click="isRejecting = false">Cancel</Button>
                </div>

                <div v-else class="flex flex-col gap-2">
                    <Button variant="outline" class="h-11 w-full" @click="isOpen = false">
                        Close
                    </Button>
                </div>

            </div>
        </SheetContent>
    </Sheet>
</template>
