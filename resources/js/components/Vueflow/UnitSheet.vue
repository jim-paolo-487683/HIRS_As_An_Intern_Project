<script setup lang="ts">
import { Button } from '@/components/ui/button';
import {
    Pagination,
    PaginationContent,
    PaginationEllipsis,
    PaginationItem,
    PaginationNext,
    PaginationPrevious,
} from '@/components/ui/pagination';
import { ScrollArea } from '@/components/ui/scroll-area';
import { Separator } from '@/components/ui/separator';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetHeader,
    SheetTitle,
} from '@/components/ui/sheet';
import { Skeleton } from '@/components/ui/skeleton';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import CreateAssetDialog from '@/pages/assets/CreateAssetDialog.vue';
import EditAssetDialog from '@/pages/assets/EditAssetDialog.vue';
import CreatePositionDialog from '@/pages/positions/CreatePositionDialog.vue';
import EditPositionDialog from '@/pages/positions/EditPositionDialog.vue';
import { asset_delete, position_delete } from '@/routes';
import { router } from '@inertiajs/vue3';
import { Briefcase, Layers, PackagePlus, Plus } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import { toast } from 'vue-sonner';
import DotDropDownMenuActions from '../DotDropDownMenuActions.vue';

interface Position {
    uuid: string;
    name: string;
    slots: number;
    raw?: any;
}

interface Asset {
    uuid: string;
    name: string;
    category: string;
    quantity: number;
    raw?: any;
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

interface Unit {
    uuid: string;
    label: string;
    type: string;
    code?: string;
}

const props = withDefaults(
    defineProps<{
        open: boolean;
        unit?: Unit | null;
        positions?: PaginationData<Position>;
        assets?: PaginationData<Asset>;
    }>(),
    {
        unit: null,
        positions: () => ({
            data: [],
            current_page: 1,
            last_page: 1,
            per_page: 5,
            total: 0,
            prev_page_url: null,
            next_page_url: null,
        }),
        assets: () => ({
            data: [],
            current_page: 1,
            last_page: 1,
            per_page: 5,
            total: 0,
            prev_page_url: null,
            next_page_url: null,
        }),
    },
);

const tabs = [
    { value: 'positions', label: 'Positions', icon: Briefcase },
    {
        value: 'assets',
        label: 'Assets',
        icon: PackagePlus,
    },
];
const activeTab = ref('positions');
const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
}>();

const isOpen = computed({
    get: () => props.open,
    set: (value: boolean) => emit('update:open', value),
});

const showCreatePositionDialog = ref(false);
const showCreateAssetDialog = ref(false);

const showEditPositionDialog = ref(false);
const showEditAssetDialog = ref(false);

// Ensure these refs are ready to hold the full object
const selectedPosition = ref<Position | any>(undefined);
const selectedAsset = ref<Asset | any>(undefined);

// Implementation for Position
const handleEditPosition = (data: any) => {
    // If you pass position.raw, 'data' will be the full model
    selectedPosition.value = data;
    showEditPositionDialog.value = true;
};

// Implementation for Asset
const handleEditAsset = (data: any) => {
    // If you pass asset.raw, 'data' will be the full model
    selectedAsset.value = data;
    showEditAssetDialog.value = true;
};

const handleDeletePosition = (uuid: string) => {
    router.delete(position_delete({ position: uuid }).url, {
        onSuccess: () =>
            toast('Position Deleted', {
                description: 'Record successfully removed.',
            }),
        onError: () =>
            toast('Delete Failed', { description: 'Something went wrong.' }),
    });
};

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

// Loading states for pagination
const isLoadingPositions = ref(false);
const isLoadingAssets = ref(false);

// Dynamic Action Button Configuration
const activeAction = computed(() => {
    if (activeTab.value === 'positions') {
        return {
            label: 'Create Position',
            icon: Plus,
            handler: () => (showCreatePositionDialog.value = true),
        };
    }
    return {
        label: 'Create Asset',
        icon: PackagePlus,
        handler: () => (showCreateAssetDialog.value = true),
    };
});

// Handle pagination for positions
const handlePositionsPagination = (url: string) => {
    if (isLoadingPositions.value) return;

    isLoadingPositions.value = true;

    router.get(
        url,
        {},
        {
            preserveState: true,
            preserveScroll: true,
            only: ['positions'], // Only reload positions data
            onFinish: () => {
                isLoadingPositions.value = false;
            },
        },
    );
};

// Handle pagination for assets
const handleAssetsPagination = (url: string) => {
    if (isLoadingAssets.value) return;

    isLoadingAssets.value = true;

    router.get(
        url,
        {},
        {
            preserveState: true,
            preserveScroll: true,
            only: ['assets'], // Only reload assets data
            onFinish: () => {
                isLoadingAssets.value = false;
            },
        },
    );
};
</script>

<template>
    <Sheet v-model:open="isOpen">
        <SheetContent
            side="right"
            class="flex h-screen flex-col p-0 sm:max-w-md"
        >
            <SheetHeader class="mt-8 p-6 pb-4">
                <div class="flex items-start justify-between">
                    <div>
                        <SheetTitle
                            class="text-lg font-semibold tracking-tight"
                        >
                            {{ unit?.label || 'Unit Details' }}
                        </SheetTitle>
                        <SheetDescription
                            class="text-xs tracking-wider uppercase"
                        >
                            {{ unit?.type || '' }}
                            <span v-if="unit?.code" class="mx-1">•</span>
                            {{ unit?.code || '' }}
                        </SheetDescription>
                    </div>

                    <Button
                        variant="bridge_digital"
                        size="sm"
                        @click="activeAction.handler"
                    >
                        <component
                            :is="activeAction.icon"
                            class="mr-2 h-4 w-4"
                        />
                        {{ activeAction.label }}
                    </Button>
                </div>
            </SheetHeader>

            <Separator />

            <div class="flex-1 overflow-hidden">
                <Tabs
                    v-model="activeTab"
                    class="flex h-full flex-col"
                    default-value="positions"
                >
                    <div class="px-6 pt-4">
                        <TabsList class="flex w-full space-x-2">
                            <TabsTrigger
                                v-for="tab in tabs"
                                :key="tab.value"
                                :value="tab.value"
                                class="flex-1"
                            >
                                <div
                                    class="flex items-center justify-center gap-2"
                                >
                                    <component :is="tab.icon" class="h-4 w-4" />
                                    <span>{{ tab.label }}</span>
                                </div>
                            </TabsTrigger>
                        </TabsList>
                    </div>

                    <!-- Positions Tab -->
                    <TabsContent
                        value="positions"
                        class="mt-0 flex flex-1 flex-col overflow-hidden px-6 py-4"
                    >
                        <ScrollArea class="-mr-6 flex-1 pr-6">
                            <!-- Loading State -->

                            <div
                                v-if="isLoadingPositions"
                                class="divide-y border-t border-b"
                            >
                                <div
                                    v-for="i in 5"
                                    :key="i"
                                    class="flex items-center justify-between px-1 py-3"
                                >
                                    <div class="flex-1 space-y-2">
                                        <Skeleton class="h-4 w-[200px]" />
                                        <Skeleton class="h-3 w-[100px]" />
                                    </div>
                                    <Skeleton class="h-8 w-8 rounded-full" />
                                </div>
                            </div>

                            <!-- Positions List -->
                            <div
                                v-else-if="positions?.data?.length"
                                class="divide-y border-t border-b"
                            >
                                <div
                                    v-for="position in positions.data"
                                    :key="position.uuid"
                                    class="group flex items-center justify-between px-1 py-3 transition-colors hover:bg-slate-50/50"
                                >
                                    <div>
                                        <p
                                            class="text-sm font-medium text-slate-900"
                                        >
                                            {{ position.name }}
                                        </p>
                                        <p
                                            class="text-[11px] text-muted-foreground"
                                        >
                                            {{ position.slots }} slots available
                                        </p>
                                    </div>
                                    <DotDropDownMenuActions
                                        :item="position"
                                        :showEdit="true"
                                        :show-delete="true"
                                        @edit="
                                            handleEditPosition(
                                                position.raw || position,
                                            )
                                        "
                                        @delete="
                                            handleDeletePosition(position.uuid)
                                        "
                                    />
                                </div>
                            </div>

                            <!-- Empty State -->
                            <div
                                v-else
                                class="rounded-md border border-dashed py-12 text-center"
                            >
                                <Briefcase
                                    class="mx-auto mb-2 h-8 w-8 text-muted-foreground/50"
                                />
                                <p class="text-sm text-muted-foreground">
                                    No positions defined
                                </p>
                            </div>
                        </ScrollArea>

                        <!-- Positions Pagination -->
                        <Pagination
                            v-if="positions?.last_page > 1"
                            v-slot="{ page }"
                            :items-per-page="positions.per_page"
                            :total="positions.total"
                            :default-page="positions.current_page"
                            class="mt-4"
                        >
                            <PaginationContent v-slot="{ items }">
                                <PaginationPrevious
                                    :disabled="
                                        positions.current_page === 1 ||
                                        isLoadingPositions
                                    "
                                    @click="
                                        positions.prev_page_url &&
                                        !isLoadingPositions &&
                                        handlePositionsPagination(
                                            positions.prev_page_url,
                                        )
                                    "
                                />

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
                                            positions.current_page
                                        "
                                        @click="
                                            !isLoadingPositions &&
                                            handlePositionsPagination(
                                                `?positions=${item.value}`,
                                            )
                                        "
                                    >
                                        {{ item.value }}
                                    </PaginationItem>
                                    <PaginationEllipsis v-else />
                                </template>

                                <PaginationNext
                                    :disabled="
                                        positions.current_page ===
                                            positions.last_page ||
                                        isLoadingPositions
                                    "
                                    @click="
                                        positions.next_page_url &&
                                        !isLoadingPositions &&
                                        handlePositionsPagination(
                                            positions.next_page_url,
                                        )
                                    "
                                />
                            </PaginationContent>
                        </Pagination>
                    </TabsContent>

                    <!-- Assets Tab -->
                    <TabsContent
                        value="assets"
                        class="mt-0 flex flex-1 flex-col overflow-hidden px-6 py-4"
                    >
                        <ScrollArea class="-mr-6 flex-1 pr-6">
                            <div class="flex-1 overflow-y-auto">
                                <!-- Loading State -->
                                <div
                                    v-if="isLoadingAssets"
                                    class="divide-y border-t border-b"
                                >
                                    <div
                                        v-for="i in 5"
                                        :key="i"
                                        class="flex items-center justify-between px-1 py-3"
                                    >
                                        <div class="flex-1 space-y-2">
                                            <Skeleton class="h-4 w-[200px]" />
                                            <Skeleton class="h-3 w-[100px]" />
                                        </div>
                                        <Skeleton
                                            class="h-8 w-8 rounded-full"
                                        />
                                    </div>
                                </div>

                                <!-- Assets List -->
                                <div
                                    v-else-if="assets?.data?.length"
                                    class="divide-y border-t border-b"
                                >
                                    <div
                                        v-for="asset in assets.data"
                                        :key="asset.uuid"
                                        class="group flex items-center justify-between px-1 py-3 transition-colors hover:bg-slate-50/50"
                                    >
                                        <div>
                                            <p
                                                class="text-sm font-medium text-slate-900"
                                            >
                                                {{ asset.name }}
                                            </p>
                                            <p
                                                class="text-[11px] text-muted-foreground"
                                            >
                                                {{ asset.category }} • Qty:
                                                {{ asset.quantity }}
                                            </p>
                                        </div>
                                        <DotDropDownMenuActions
                                            :item="asset"
                                            :show-edit="true"
                                            :show-delete="true"
                                            @edit="
                                                handleEditAsset(
                                                    asset.raw || asset,
                                                )
                                            "
                                            @delete="
                                                handleDeleteAsset(asset.uuid)
                                            "
                                        />
                                    </div>
                                </div>

                                <!-- Empty State -->
                                <div
                                    v-else
                                    class="rounded-md border border-dashed py-12 text-center"
                                >
                                    <Layers
                                        class="mx-auto mb-2 h-8 w-8 text-muted-foreground/50"
                                    />
                                    <p class="text-sm text-muted-foreground">
                                        No assets assigned to this unit
                                    </p>
                                </div>
                            </div>
                        </ScrollArea>

                        <!-- Assets Pagination -->
                        <Pagination
                            v-if="assets?.last_page > 1"
                            v-slot="{ page }"
                            :items-per-page="assets.per_page"
                            :total="assets.total"
                            :default-page="assets.current_page"
                            class="mt-4"
                        >
                            <PaginationContent v-slot="{ items }">
                                <PaginationPrevious
                                    :disabled="
                                        assets.current_page === 1 ||
                                        isLoadingAssets
                                    "
                                    @click="
                                        assets.prev_page_url &&
                                        !isLoadingAssets &&
                                        handleAssetsPagination(
                                            assets.prev_page_url,
                                        )
                                    "
                                />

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
                                            item.value === assets.current_page
                                        "
                                        @click="
                                            !isLoadingAssets &&
                                            handleAssetsPagination(
                                                `?assets=${item.value}`,
                                            )
                                        "
                                    >
                                        {{ item.value }}
                                    </PaginationItem>
                                    <PaginationEllipsis v-else />
                                </template>

                                <PaginationNext
                                    :disabled="
                                        assets.current_page ===
                                            assets.last_page || isLoadingAssets
                                    "
                                    @click="
                                        assets.next_page_url &&
                                        !isLoadingAssets &&
                                        handleAssetsPagination(
                                            assets.next_page_url,
                                        )
                                    "
                                />
                            </PaginationContent>
                        </Pagination>
                    </TabsContent>
                </Tabs>
            </div>
        </SheetContent>
    </Sheet>

    <CreatePositionDialog
        v-model:open="showCreatePositionDialog"
        :unit="unit"
    />
    <EditPositionDialog
        v-model:open="showEditPositionDialog"
        :unit="unit"
        :position="selectedPosition"
    />
    <CreateAssetDialog v-model:open="showCreateAssetDialog" :unit="unit" />
    <EditAssetDialog
        v-model:open="showEditAssetDialog"
        :unit="unit"
        :asset="selectedAsset"
    />
</template>
