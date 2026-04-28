<script setup lang="ts">
import BaseSearch from '@/components/BaseSearch.vue';
import BaseTitleBar from '@/components/BaseTitleBar.vue';
import DotDropDownMenuActions from '@/components/DotDropDownMenuActions.vue';
import { Button } from '@/components/ui/button';
import {
    Pagination,
    PaginationContent,
    PaginationEllipsis,
    PaginationItem,
    PaginationNext,
    PaginationPrevious,
} from '@/components/ui/pagination';
import { Skeleton } from '@/components/ui/skeleton';
import {
    Table,
    TableBody,
    TableCaption,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import AppLayout from '@/layouts/AppLayout.vue';
import { asset_delete, assets } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import { BadgePlus, Hash, Layers2, Package, SearchX } from 'lucide-vue-next';
import { motion } from 'motion-v';
import { computed, onUnmounted, ref, watch } from 'vue';
import { toast } from 'vue-sonner';
import CreateAssetDialog from './assets/CreateAssetDialog.vue';
import EditAssetDialog from './assets/EditAssetDialog.vue';

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Assets', href: assets().url }];

const getSubTitle = ref('Manage Assets and Equipments');

interface Asset {
    id: number;
    uuid: string;
    unit_id: string;
    name: string;
    brand: string;
    model_no: string;
    serial_no: string;
    tag: string;
    category: string;
    status: string;
    condition: string;
    quantity: number;
    remarks: string;
    unit: Unit;
}

interface Unit {
    uuid: string;
    name: string;
    type: string;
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
    assets: PaginationData<Asset>;
    units: Unit[];
    filters?: {
        search?: string;
    };
}>();

const handleDeleteAsset = (uuid: string) => {
    router.delete(asset_delete({ asset: uuid }).url, {
        onSuccess: () =>
            toast('Asset Deleted', {
                description: 'Record successfully removed.',
            }),
        onError: () =>
            toast('Delete Failed', { description: 'Something went wrong.' }),
    });
};

const formattedAssets = computed(() => {
    return (
        props.assets?.data?.map((asset) => ({
            id: asset.id,
            uuid: asset.uuid,
            name: asset.name,
            brand: asset.name,
            model_no: asset.name,
            serial_no: asset.name,
            tag: asset.name,
            category: asset.name,
            status: asset.name,
            condition: asset.name,
            quantity: asset.quantity,
            remarks: asset.remarks,
            raw: asset as Asset,
        })) || []
    );
});

// Initialize search from backend filters
const searchQuery = ref(props.filters?.search || '');

// Loading state
const isLoading = ref(false);

// Debounce timer
let searchTimeout: number | null = null;

// Watch for search changes and debounce
watch(searchQuery, (newValue) => {
    // Clear existing timeout
    if (searchTimeout) {
        clearTimeout(searchTimeout);
    }

    // Set loading state immediately for better UX
    isLoading.value = true;

    // Set new timeout
    searchTimeout = setTimeout(() => {
        router.get(
            assets().url,
            { search: newValue },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
                onFinish: () => {
                    isLoading.value = false;
                },
            },
        );
    }, 500); // 500ms debounce
});

// Cleanup on unmount
onUnmounted(() => {
    if (searchTimeout) {
        clearTimeout(searchTimeout);
    }
});

const showCreateAssetDialog = ref(false);
const showEditAssetDialog = ref(false);
const selectedAsset = ref<Asset | undefined>(undefined);

const handleCreateAsset = () => {
    showCreateAssetDialog.value = true;
};

const handleEditAsset = (asset: Asset) => {
    selectedAsset.value = asset;
    showEditAssetDialog.value = true;
};

// Handle pagination navigation
const handlePagination = (url: string) => {
    if (isLoading.value) return;

    isLoading.value = true;

    router.get(
        url,
        {},
        {
            preserveState: true,
            preserveScroll: true,
            onFinish: () => {
                isLoading.value = false;
            },
        },
    );
};
</script>

<template>
    <Head title="Assets" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <motion.div
            :initial="{ opacity: 0, x: -70 }"
            :animate="{ opacity: 4, x: 0 }"
            :transition="{ duration: 0.7, ease: 'easeOut' }"
        >
            <div class="px-12">
                <BaseTitleBar
                    :title="breadcrumbs[0].title"
                    :subtitle="getSubTitle"
                />
                <div class="flex flex-col gap-6 p-6">
                    <!-- Search and Create Button -->
                    <div class="mt-4 flex justify-between">
                        <BaseSearch
                            v-model="searchQuery"
                            placeholder="Search assets..."
                            :disabled="isLoading"
                        />
                        <Button
                            variant="bridge_digital"
                            @click="handleCreateAsset"
                        >
                            <BadgePlus class="h-4 w-4" />
                            Create Asset
                        </Button>
                    </div>

                    <!-- Empty State -->
                    <div
                        v-if="!isLoading && formattedAssets.length === 0"
                        class="flex flex-col items-center justify-center rounded-lg border border-dashed p-12 text-center"
                    >
                        <SearchX class="mb-4 h-12 w-12 text-muted-foreground" />
                        <h3 class="mb-2 text-lg font-semibold">
                            No assets found
                        </h3>
                        <p class="mb-4 text-sm text-muted-foreground">
                            {{
                                searchQuery
                                    ? `No results for "${searchQuery}". Try a different search term.`
                                    : 'Get started by creating your first asset.'
                            }}
                        </p>
                        <Button
                            v-if="!searchQuery"
                            variant="bridge_digital"
                            @click="handleCreateAsset"
                        >
                            <BadgePlus class="mr-2 h-4 w-4" />
                            Create Asset
                        </Button>
                    </div>

                    <!-- Table -->
                    <div v-if="formattedAssets.length > 0">
                        <Table>
                            <TableCaption>
                                Showing
                                <span class="font-medium text-black">
                                    {{ props.assets.data.length }}
                                </span>
                                of
                                <span class="font-medium text-black">
                                    {{ props.assets.total }}
                                </span>
                                assets
                            </TableCaption>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>
                                        <div class="flex items-center gap-2">
                                            <Package class="h-4 w-4" />
                                            Asset
                                        </div>
                                    </TableHead>
                                    <TableHead>
                                        <div class="flex items-center gap-2">
                                            <Layers2 class="h-4 w-4" />
                                            Category
                                        </div>
                                    </TableHead>
                                    <TableHead>
                                        <div class="flex items-center gap-2">
                                            <Hash class="h-4 w-4" />
                                            Quantity
                                        </div>
                                    </TableHead>
                                    <TableHead>Actions</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <template v-if="isLoading">
                                    <!-- Loading skeletons -->
                                    <TableRow v-for="i in 5" :key="i">
                                        <TableCell>
                                            <Skeleton class="h-4 w-[200px]" />
                                        </TableCell>
                                        <TableCell>
                                            <Skeleton class="h-4 w-[150px]" />
                                        </TableCell>
                                        <TableCell>
                                            <Skeleton class="h-4 w-[50px]" />
                                        </TableCell>
                                        <TableCell>
                                            <Skeleton
                                                class="h-8 w-8 rounded-full"
                                            />
                                        </TableCell>
                                    </TableRow>
                                </template>
                                <template v-else>
                                    <TableRow
                                        v-for="asset in formattedAssets"
                                        :key="asset.uuid"
                                    >
                                        <TableCell class="font-medium">
                                            {{ asset.name }}
                                        </TableCell>
                                        <TableCell class="font-medium">
                                            {{ asset.category }}
                                        </TableCell>
                                        <TableCell class="font-medium">
                                            {{ asset.quantity }}
                                        </TableCell>
                                        <TableCell>
                                            <DotDropDownMenuActions
                                                :item="asset"
                                                :show-edit="true"
                                                :show-delete="true"
                                                @edit="
                                                    handleEditAsset(asset.raw)
                                                "
                                                @delete="
                                                    handleDeleteAsset(
                                                        asset.uuid,
                                                    )
                                                "
                                            />
                                        </TableCell>
                                    </TableRow>
                                </template>
                            </TableBody>
                        </Table>

                        <!-- Pagination -->
                        <Pagination
                            v-if="props.assets.last_page > 1"
                            v-slot="{ page }"
                            :items-per-page="props.assets.per_page"
                            :total="props.assets.total"
                            :default-page="props.assets.current_page"
                            class="mt-4"
                        >
                            <PaginationContent v-slot="{ items }">
                                <!-- Previous -->
                                <PaginationPrevious
                                    :disabled="
                                        props.assets.current_page === 1 ||
                                        isLoading
                                    "
                                    @click="
                                        props.assets.prev_page_url &&
                                        !isLoading &&
                                        handlePagination(
                                            props.assets.prev_page_url,
                                        )
                                    "
                                />

                                <!-- Page Numbers -->
                                <template
                                    v-for="item in items"
                                    :key="
                                        item.type === 'page'
                                            ? item.value
                                            : 'ellipsis'
                                    "
                                >
                                    <PaginationItem
                                        v-if="item.type === 'page'"
                                        :value="item.value"
                                        :is-active="
                                            item.value ===
                                            props.assets.current_page
                                        "
                                        @click="
                                            !isLoading &&
                                            handlePagination(
                                                `?page=${item.value}${searchQuery ? `&search=${searchQuery}` : ''}`,
                                            )
                                        "
                                    >
                                        {{ item.value }}
                                    </PaginationItem>
                                    <PaginationEllipsis v-else />
                                </template>

                                <!-- Next -->
                                <PaginationNext
                                    :disabled="
                                        props.assets.current_page ===
                                            props.assets.last_page || isLoading
                                    "
                                    @click="
                                        props.assets.next_page_url &&
                                        !isLoading &&
                                        handlePagination(
                                            props.assets.next_page_url,
                                        )
                                    "
                                />
                            </PaginationContent>
                        </Pagination>
                    </div>
                    <CreateAssetDialog
                        v-model:open="showCreateAssetDialog"
                        :units="units"
                    />
                    <EditAssetDialog
                        v-model:open="showEditAssetDialog"
                        :asset="selectedAsset"
                        v-if="selectedAsset"
                        :units="units"
                    />
                </div>
            </div>
        </motion.div>
    </AppLayout>
</template>
