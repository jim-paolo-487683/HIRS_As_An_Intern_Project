<script setup lang="ts">
import BaseSearch from '@/components/BaseSearch.vue';
import DotDropDownMenuActions from '@/components/DotDropDownMenuActions.vue';

import BaseTitleBar from '@/components/BaseTitleBar.vue';
import { Button } from '@/components/ui/button';
import {
    Table,
    TableBody,
    TableCaption,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { Tabs, TabsContent } from '@/components/ui/tabs';
import AppLayout from '@/layouts/AppLayout.vue';
import { companies, company_delete } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { BadgePlus, Building, SquareSlash } from 'lucide-vue-next';
import { computed, defineProps, ref } from 'vue';
import { toast } from 'vue-sonner';

import Badge from '@/components/ui/badge/Badge.vue';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Organization', href: companies().url },
];

const getSubTitle = ref('Manage Organization');

interface Company {
    id: number;
    uuid: string;
    company_name: string;
    company_code: string;
    company_status: string;
}

interface PaginationData<T> {
    data: T[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

// Props from Inertia
const props = defineProps<{
    companies: PaginationData<Company>;
}>();

// default comes from backend, NOT fixed value
const activeTab = ref('company');

const handleDeleteCompany = (uuid: string) => {
    router.delete(company_delete({ company: uuid }).url, {
        onSuccess: () =>
            toast('Company Deleted', {
                description: 'Record successfully removed.',
            }),
        onError: () =>
            toast('Delete Failed', { description: 'Something went wrong.' }),
    });
};

const formattedCompanies = computed(() => {
    return (
        props.companies?.data?.map((company) => ({
            id: company.id,
            uuid: company.uuid,
            company_name: company.company_name,
            company_code: company.company_code,
            company_status: company.company_status,
            raw: company,
        })) || []
    );
});

// Search term
const searchQuery = ref('');

const filteredCompanies = computed(() => {
    if (!searchQuery.value) return formattedCompanies.value;
    return formattedCompanies.value.filter((company) =>
        company.company_name
            .toLowerCase()
            .includes(searchQuery.value.toLowerCase()),
    );
});

const showCompanyDialog = ref(false);
const showEditCompanyDialog = ref(false);
const selectedCompany = ref<Company | null>(null);

const handleAddCompany = () => {
    showCompanyDialog.value = true;
};

const handleEditCompany = (company: Company) => {
    selectedCompany.value = company;
    showEditCompanyDialog.value = true;
};
</script>

<template>
    <Head title="company" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="px-12">
            <BaseTitleBar
                :title="breadcrumbs[0].title"
                :subtitle="getSubTitle"
            />
            <div class="flex flex-col gap-6 p-6">
                <!-- Tabs -->
                <Tabs v-model="activeTab" class="w-full">
                    <!-- Search Bar -->

                    <div class="mt-4 flex justify-between">
                        <BaseSearch
                            v-model="searchQuery"
                            placeholder="Search company..."
                        />
                        <Button
                            variant="outline"
                            class="flex items-center gap-2 bg-gradient-to-r from-[#349083] to-[#e3ea4e] text-white"
                            @click="handleAddCompany"
                        >
                            <BadgePlus class="h-4 w-4" />
                            Create Company
                        </Button>
                    </div>

                    <!-- company Table -->
                    <TabsContent value="company" class="mt-4">
                        <Table>
                            <TableCaption>List of Companies</TableCaption>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>Id</TableHead>

                                    <TableHead>
                                        <div class="flex items-center gap-2">
                                            <Building class="h-4 w-4" />
                                            Company
                                        </div>
                                    </TableHead>

                                    <TableHead>
                                        <div class="flex items-center gap-2">
                                            <SquareSlash class="h-4 w-4" />
                                            Code
                                        </div>
                                    </TableHead>
                                    <TableHead>Status</TableHead>
                                    <TableHead>Actions</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow
                                    v-for="company in filteredCompanies"
                                    :key="company.uuid"
                                >
                                    <TableCell>{{ company.id }}</TableCell>
                                    <TableCell>{{
                                        company.company_name
                                    }}</TableCell>
                                    <TableCell>{{
                                        company.company_code
                                    }}</TableCell>
                                    <TableCell>
                                        <Badge
                                            :variant="
                                                company.company_status ===
                                                'Active'
                                                    ? 'active'
                                                    : company.company_status ===
                                                        'Terminated'
                                                      ? 'rejected'
                                                      : company.company_status ===
                                                          'InActive'
                                                        ? 'inactive'
                                                        : 'default'
                                            "
                                            class="flex items-center gap-2"
                                        >
                                            {{ company.company_status }}
                                        </Badge>
                                    </TableCell>

                                    <TableCell>
                                        <DotDropDownMenuActions
                                            :item="company"
                                            :showView="true"
                                            :show-schedule="true"
                                            @edit="handleEditCompany(company)"
                                            @delete="
                                                handleDeleteCompany(
                                                    company.uuid,
                                                )
                                            "
                                        />
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </TabsContent>
                </Tabs>

                <!-- company Create Dialog -->

                <CreateCompanyDialog v-model:open="showCompanyDialog" />

                <EditCompanyDialog
                    v-model:open="showEditCompanyDialog"
                    :company="selectedCompany"
                />
            </div>
        </div>
    </AppLayout>
</template>
