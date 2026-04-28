<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { ScrollArea } from '@/components/ui/scroll-area';
import { Sheet, SheetContent } from '@/components/ui/sheet';
import { CheckCircle2, Clock, XCircle } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps<{
    open: boolean;
    request: any | null;
}>();

console.log(`Paolo: ${props.request}`);

const emit = defineEmits(['update:open']);

const isOpen = computed({
    get: () => props.open,
    set: (val) => emit('update:open', val),
});

const sortedSteps = computed(() => {
    if (!props.request?.approval_chain?.steps) return [];
    return [...props.request.approval_chain.steps].sort(
        (a, b) => a.level - b.level,
    );
});

const formatDate = (date: string) => {
    if (!date) return '-';
    return new Date(date).toDateString();
};
</script>

<template>
    <Sheet v-model:open="isOpen">
        <SheetContent class="w-full p-0 sm:max-w-lg">
            <div class="border-b p-6">
                <h2 class="text-lg font-bold">My Leave Request</h2>
                <Badge
                    :variant="
                        request?.status_label === 'approved'
                            ? 'approved'
                            : request?.status_label === 'rejected'
                              ? 'rejected'
                              : request?.status_label === 'pending'
                                ? 'pending'
                                : 'pending'
                    "
                    class="flex items-center gap-2"
                >
                    {{
                        request?.status_label.charAt(0).toUpperCase() +
                        request?.status_label.slice(1)
                    }}
                </Badge>
            </div>

            <ScrollArea class="space-y-6 p-6">
                <!-- REQUEST DETAILS -->
                <div class="space-y-3">
                    <h3
                        class="text-sm font-semibold text-muted-foreground uppercase"
                    >
                        Request Details
                    </h3>

                    <div class="rounded-xl border bg-slate-50 p-4">
                        <p>
                            <strong>Leave Type:</strong>
                            {{ request?.type_of_leave?.name }}
                        </p>
                        <p>
                            <strong>From:</strong>
                            {{ formatDate(request?.start_date) }}
                        </p>
                        <p>
                            <strong>To:</strong>
                            {{ formatDate(request?.end_date) }}
                        </p>
                        <p>
                            <strong>Reason:</strong>
                            {{ request?.purpose_of_leave }}
                        </p>
                    </div>
                </div>

                <!-- APPROVAL TIMELINE -->
                <div class="space-y-3">
                    <h3
                        class="text-sm font-semibold text-muted-foreground uppercase"
                    >
                        Approval Progress
                    </h3>

                    <div class="space-y-4">
                        <div
                            v-for="(step, index) in sortedSteps"
                            :key="step.uuid"
                            class="flex items-start gap-4"
                        >
                            <!-- STATUS ICON -->
                            <div class="mt-1">
                                <!-- Approved -->
                                <CheckCircle2
                                    v-if="request?.approvals?.[index]"
                                    class="h-5 w-5 text-emerald-500"
                                />

                                <!-- Rejected -->
                                <XCircle
                                    v-else-if="request?.rejection"
                                    class="h-5 w-5 text-red-500"
                                />

                                <!-- Pending -->
                                <Clock v-else class="h-5 w-5 text-amber-500" />
                            </div>

                            <!-- STEP DETAILS -->
                            <div
                                class="flex-1 rounded-xl border bg-white p-4 shadow-sm"
                            >
                                <div class="flex items-center justify-between">
                                    <p class="font-semibold">
                                        {{ step.role?.name }}
                                    </p>

                                    <Badge variant="outline">
                                        Step {{ step.level }}
                                    </Badge>
                                </div>

                                <!-- APPROVED INFO -->
                                <div
                                    v-if="request?.approvals?.[index]"
                                    class="mt-2 text-sm text-emerald-600"
                                >
                                    Approved by:
                                    {{ request.approvals[index]?.user?.name }}

                                    <br />
                                    On:
                                    {{
                                        formatDate(
                                            request.approvals[index]
                                                ?.approval_date,
                                        )
                                    }}
                                </div>

                                <!-- REJECTED INFO -->
                                <div
                                    v-if="
                                        request?.rejection &&
                                        index === request?.approvals?.length
                                    "
                                    class="mt-2 text-sm text-red-600"
                                >
                                    Rejected by:
                                    {{ request.rejection?.user?.name }}

                                    <br />
                                    On:
                                    {{
                                        formatDate(
                                            request.rejection?.rejection_date,
                                        )
                                    }}

                                    <div
                                        class="mt-2 rounded bg-red-50 p-2 text-slate-700"
                                    >
                                        {{ request.rejection?.reason }}
                                    </div>
                                </div>

                                <!-- PENDING -->
                                <div
                                    v-if="
                                        !request?.approvals?.[index] &&
                                        !request?.rejection
                                    "
                                    class="mt-2 text-sm text-amber-600"
                                >
                                    Waiting for approval...
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </ScrollArea>
        </SheetContent>
    </Sheet>
</template>
