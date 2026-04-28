<script setup lang="ts">
import BaseSearch from '@/components/BaseSearch.vue'
import BaseTitleBar from '@/components/BaseTitleBar.vue'
import DotDropDownMenuActions from '@/components/DotDropDownMenuActions.vue'
import { Button } from '@/components/ui/button'
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table'
import { Head, router } from '@inertiajs/vue3'
import { computed, ref } from 'vue'

import AppLayout from '@/layouts/AppLayout.vue'
import { approval_chains, approval_chain_destroy } from '@/routes'
import type { BreadcrumbItem } from '@/types'
import { BadgePlus, Building, Link } from 'lucide-vue-next'

/* ----------------------------- Types ---------------------------------- */
interface Unit {
    name: string
    type: string
}

interface ApprovalChain {
    uuid: string
    feature: string
    description: string
    unit: Unit
}

interface ApprovalPaginationData {
    data: ApprovalChain[]
    current_page: number
    last_page: number
    per_page: number
    total: number
    prev_page_url: string | null
    next_page_url: string | null
}

/* ----------------------------- Props ---------------------------------- */
/* ----------------------------- Props ---------------------------------- */
const props = defineProps<{
    approval_chains: ApprovalPaginationData
}>()

/* ----------------------- Breadcrumbs & Page Info ------------------------ */
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Approval Chains', href: approval_chains().url },
]

const subtitle = 'Define system approval chain and configure steps'

/* ----------------------------- Search ---------------------------------- */
const searchQuery = ref('')

const filteredApprovals = computed(() => {
    // Guard
    if (!searchQuery.value) {
        return props.approval_chains.data
    }
    
    return props.approval_chains.data.filter((approval) =>
        approval.feature
            .toLowerCase()
            .includes(searchQuery.value.toLowerCase()),
    )
})

/* ----------------------------- Actions --------------------------------- */
const showWorkflowStepDialog = ref(false)
const selectedApproval = ref<ApprovalChain | null>(null)

const handleCreateApproval = () => {
    router.visit('/approvalchains/create')
}

const handleDeleteApproval = (uuid: string) => {
    router.delete(approval_chain_destroy({approvalChain: uuid}).url)
}

const handleConfigureStep = (approval: ApprovalChain) => {
    selectedApproval.value = approval
    showWorkflowStepDialog.value = true
}
</script>

<template>
    <Head title="Approval Chains" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="px-12">
            <BaseTitleBar title="Approval Chains" :subtitle="subtitle" />

            <!-- Search & Create -->
            <div class="mt-4 flex items-center justify-between px-6">
                <BaseSearch
                    v-model="searchQuery"
                    placeholder="Search approvals..."
                    class="flex-1"
                />
                <Button variant="bridge_digital" @click="handleCreateApproval">
                    <BadgePlus class="mr-2 h-4 w-4" />
                    Create Approval Chain
                </Button>
            </div>

            <!-- Table -->
            <div class="mt-6 px-6">
            <!-- Table -->
            <div class="mt-6 px-6">
                <Table class="rounded-lg border">
                    <TableHeader>
                        <TableRow>
                            <TableHead>
                                <div class="flex items-center gap-2">
                                    <Link class="h-4 w-4" />
                                    Feature
                                    Feature
                                </div>
                            </TableHead>


                            <TableHead>
                                <div class="flex items-center gap-2">
                                    <Building class="h-4 w-4" />
                                    Unit
                                </div>
                            </TableHead>

                            <TableHead>Actions</TableHead>
                        </TableRow>
                    </TableHeader>

                    <TableBody>
                        <TableRow
                            v-for="chain in filteredApprovals"
                            :key="chain.uuid"                         
                        >
                            <!-- Feature -->
                            <TableCell class="font-medium">
                                {{ chain.feature }}
                            </TableCell>

                            <!-- Unit -->
                            <TableCell class="font-medium">
                                {{ chain.unit.name }}
                                <span class="text-xs text-gray-500">
                                    ({{ chain.unit.type }})
                                </span>
                            </TableCell>

                            <!-- Actions -->
                            <TableCell>
                                <DotDropDownMenuActions
                                    :item="chain"
                                    :showDeleteApprovalChain="true"
                                    viewLabel="Steps"
                                    @delete_approval_chain="
                                        handleDeleteApproval(chain.uuid)
                                    "
                                />
                            </TableCell>
                        </TableRow>

                        <TableRow v-if="filteredApprovals.length === 0">
                            <TableCell
                                colspan="3"
                                class="py-6 text-center text-gray-500"
                            >
                                No approval chains found.
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>
        </div>
        </div>
    </AppLayout>

    <!-- Workflow Step Dialog -->
    <ManageApprovalWorkflowStepDialog
        v-if="selectedApproval"
        v-model:open="showWorkflowStepDialog"
        :approval="selectedApproval"
    />

    <!-- Workflow Step Dialog -->
    <ManageApprovalWorkflowStepDialog
        v-if="selectedApproval"
        v-model:open="showWorkflowStepDialog"
        :approval="selectedApproval"
    />
</template>

