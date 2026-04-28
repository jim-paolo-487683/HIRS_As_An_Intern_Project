<script setup lang="ts">
import {
    AlertDialog,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
    AlertDialogTrigger,
} from '@/components/ui/alert-dialog';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
    Pagination,
    PaginationContent,
    PaginationEllipsis,
    PaginationItem,
    PaginationNext,
    PaginationPrevious,
} from '@/components/ui/pagination';
import {
    Table,
    TableBody,
    TableCaption,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import AppLayout from '@/layouts/AppLayout.vue';
import {
    compensation,
    compensation_create,
    compensation_delete,
    compensation_edit,
} from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, defineProps } from 'vue';
import { toast } from 'vue-sonner';

// Lucide icons
import { BadgePlus, BarChart3, Gift, Layers, Settings } from 'lucide-vue-next';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Compensation',
        href: compensation().url,
    },
];

// Tabs configuration
const tabs = [
    { value: 'benchmarks', label: 'Benchmarks', icon: BarChart3 },
    { value: 'levelandbands', label: 'Level & Bands', icon: Layers },
    { value: 'planning', label: 'Planning', icon: Settings },
    { value: 'totalrewards', label: 'Total Rewards', icon: Gift },
];

const page = usePage();

const user = computed(() => page.props.auth.user);

//Get props from Inertia
///////////////////////////////////////
interface Compensation {
    id: number;
    name: String;
    price: number;
    description: String;
}

interface PaginationData {
    data: Compensation[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

const props = defineProps<{
    compensation: PaginationData;
}>();
////////////////////////////////////////

const handleDelete = (id: number) => {
    router.delete(compensation_delete({ compensation: id }).url, {
        onSuccess: () => {
            toast('Compensation Deleted', {
                description: 'The record was successfully removed.',
            });
        },
        onError: () => {
            toast('Delete Failed', {
                description: 'Something went wrong. Please try again.',
                action: {
                    label: 'Retry',
                    onClick: () => handleDelete(id),
                },
            });
        },
    });
};
</script>

<template>
    <Head title="Compensation" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-6">
            <!-- Tabs for List / Directory / Org Chart -->

            <div v-if="$page.props.flash?.message" class="alert">
                {{ $page.props.flash.message }}
            </div>

            <Tabs default-value="benchmarks" class="w-full">
                <!-- Tabs Header with Button on Left and Tabs on Right -->

                <div class="mb-4 flex items-center justify-between">
                    <!-- Left Button -->
                    <Link :href="compensation_create()">
                        <Button
                            variant="outline"
                            class="flex items-center gap-2 bg-gradient-to-r from-[#349083] to-[#e3ea4e] text-white"
                        >
                            <BadgePlus class="h-4 w-4" />
                            Add Compensation
                        </Button>
                    </Link>
                    <!-- Right Tabs -->
                    <TabsList class="flex space-x-2 overflow-x-auto">
                        <TabsTrigger
                            v-for="tab in tabs"
                            :key="tab.value"
                            :value="tab.value"
                            class="px-3 py-2 whitespace-nowrap"
                        >
                            <div class="flex items-center gap-2">
                                <component :is="tab.icon" class="h-4 w-4" />
                                <span>{{ tab.label }}</span>
                            </div>
                        </TabsTrigger>
                    </TabsList>
                </div>

                <!-- BENCHMARKS TAB -->
                <TabsContent value="benchmarks" class="mt-4 space-y-4">
                    <!-- Dropdowns -->
                    <div class="flex items-center justify-between">
                        <!-- Left Dropdown -->
                        <div class="flex items-center gap-2">
                            <!-- Dropdown -->
                            <DropdownMenu>
                                <DropdownMenuTrigger asChild>
                                    <Button
                                        variant="outline"
                                        size="sm"
                                        class="flex items-center gap-2"
                                    >
                                        All Employees
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-4 w-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M19 9l-7 7-7-7"
                                            />
                                        </svg>
                                    </Button>
                                </DropdownMenuTrigger>

                                <DropdownMenuContent>
                                    <DropdownMenuItem
                                        >All Employees</DropdownMenuItem
                                    >
                                    <DropdownMenuItem
                                        >Contractors</DropdownMenuItem
                                    >
                                    <DropdownMenuItem
                                        >Hourly Employees</DropdownMenuItem
                                    >
                                    <DropdownMenuItem
                                        >Managers</DropdownMenuItem
                                    >
                                </DropdownMenuContent>
                            </DropdownMenu>

                            <!-- Icon -->
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 text-muted-foreground"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M12 12a4 4 0 100-8 4 4 0 000 8zM17 8a4 4 0 100-8 4 4 0 000 8z"
                                />
                            </svg>

                            <!-- Number -->
                            <span
                                class="text-sm font-medium text-muted-foreground"
                                >42</span
                            >
                        </div>

                        <div class="flex items-center gap-2">
                            <span
                                class="text-sm font-medium text-muted-foreground"
                                >Showing</span
                            >

                            <DropdownMenu>
                                <DropdownMenuTrigger asChild>
                                    <Button
                                        variant="outline"
                                        size="sm"
                                        class="flex items-center gap-2"
                                    >
                                        All
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-4 w-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M19 9l-7 7-7-7"
                                            />
                                        </svg>
                                    </Button>
                                </DropdownMenuTrigger>

                                <DropdownMenuContent>
                                    <DropdownMenuItem>
                                        In Active
                                    </DropdownMenuItem>
                                    <DropdownMenuItem>
                                        Active
                                    </DropdownMenuItem>
                                    <DropdownMenuItem> All </DropdownMenuItem>
                                </DropdownMenuContent>
                            </DropdownMenu>
                        </div>
                    </div>

                    <Table>
                        <TableCaption
                            >A list of your recent invoices.</TableCaption
                        >
                        <TableHeader>
                            <TableRow>
                                <TableHead class="w-[100px]"> ID </TableHead>
                                <TableHead class="w-[100px]"> Name </TableHead>
                                <TableHead>Price</TableHead>
                                <TableHead>Description</TableHead>
                                <TableHead class="text-center">
                                    Action
                                </TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow
                                v-for="compensation in props.compensation.data"
                                :key="compensation.id"
                            >
                                <TableCell class="font-medium">{{
                                    compensation.id
                                }}</TableCell>

                                <TableCell>{{ compensation.name }}</TableCell>
                                <TableCell>{{ compensation.price }}</TableCell>
                                <TableCell
                                    >{{ compensation.description }}
                                </TableCell>
                                <TableCell class="space-x-2 text-center">
                                    <Link
                                        :href="
                                            compensation_edit({
                                                compensation: compensation.id,
                                            })
                                        "
                                    >
                                        <Button class="bg-slate-500">
                                            Edit
                                        </Button>
                                    </Link>

                                    <AlertDialog>
                                        <AlertDialogTrigger as-child>
                                            <Button class="bg-red-500">
                                                Delete
                                            </Button>
                                        </AlertDialogTrigger>
                                        <AlertDialogContent>
                                            <AlertDialogHeader>
                                                <AlertDialogTitle
                                                    >Are you absolutely
                                                    sure?</AlertDialogTitle
                                                >
                                                <AlertDialogDescription>
                                                    This action cannot be
                                                    undone. This will
                                                    permanently delete the data
                                                    from our servers.
                                                </AlertDialogDescription>
                                            </AlertDialogHeader>
                                            <AlertDialogFooter>
                                                <AlertDialogCancel
                                                    >Cancel</AlertDialogCancel
                                                >
                                                <Button
                                                    @click="
                                                        handleDelete(
                                                            compensation.id,
                                                        )
                                                    "
                                                    class="bg-red-500"
                                                    >Delete</Button
                                                >
                                            </AlertDialogFooter>
                                        </AlertDialogContent>
                                    </AlertDialog>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                    <div class="mt-6 flex justify-center">
                        <Pagination
                            v-slot="{ page }"
                            :items-per-page="props.compensation.per_page"
                            :total="props.compensation.total"
                            :default-page="props.compensation.current_page"
                        >
                            <PaginationContent v-slot="{ items }">
                                <!-- Previous -->
                                <PaginationPrevious
                                    :disabled="
                                        props.compensation.current_page === 1
                                    "
                                    @click="
                                        router.get(
                                            props.compensation.prev_page_url,
                                        )
                                    "
                                />

                                <!-- Page Numbers -->
                                <template
                                    v-for="item in items"
                                    :key="item.value"
                                >
                                    <PaginationItem
                                        v-if="item.type === 'page'"
                                        :value="item.value"
                                        :is-active="
                                            item.value ===
                                            props.compensation.current_page
                                        "
                                        @click="
                                            router.get(`?page=${item.value}`)
                                        "
                                    >
                                        {{ item.value }}
                                    </PaginationItem>
                                </template>

                                <!-- Ellipsis -->
                                <PaginationEllipsis />

                                <!-- Next -->
                                <PaginationNext
                                    :disabled="
                                        props.compensation.current_page ===
                                        props.compensation.last_page
                                    "
                                    @click="
                                        router.get(
                                            props.compensation.next_page_url,
                                        )
                                    "
                                />
                            </PaginationContent>
                        </Pagination>
                    </div>
                </TabsContent>

                <!-- LEVEL&BANDS TAB -->
                <TabsContent value="levelandbands" class="mt-4 space-y-4">
                    <!-- Dropdowns -->
                    <div class="flex items-center justify-between">
                        <!-- Left Dropdown -->
                        <div class="flex items-center gap-2">
                            <!-- Dropdown -->
                            <DropdownMenu>
                                <DropdownMenuTrigger asChild>
                                    <Button
                                        variant="outline"
                                        size="sm"
                                        class="flex items-center gap-2"
                                    >
                                        All Employees
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-4 w-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M19 9l-7 7-7-7"
                                            />
                                        </svg>
                                    </Button>
                                </DropdownMenuTrigger>

                                <DropdownMenuContent>
                                    <DropdownMenuItem
                                        >All Employees</DropdownMenuItem
                                    >
                                    <DropdownMenuItem
                                        >Contractors</DropdownMenuItem
                                    >
                                    <DropdownMenuItem
                                        >Hourly Employees</DropdownMenuItem
                                    >
                                    <DropdownMenuItem
                                        >Managers</DropdownMenuItem
                                    >
                                </DropdownMenuContent>
                            </DropdownMenu>

                            <!-- Icon -->
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-4 w-4 text-muted-foreground"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M12 12a4 4 0 100-8 4 4 0 000 8zM17 8a4 4 0 100-8 4 4 0 000 8z"
                                />
                            </svg>

                            <!-- Number -->
                            <span
                                class="text-sm font-medium text-muted-foreground"
                                >42</span
                            >
                        </div>

                        <div class="flex items-center gap-2">
                            <span
                                class="text-sm font-medium text-muted-foreground"
                                >Showing</span
                            >

                            <DropdownMenu>
                                <DropdownMenuTrigger asChild>
                                    <Button
                                        variant="outline"
                                        size="sm"
                                        class="flex items-center gap-2"
                                    >
                                        All
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            class="h-4 w-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M19 9l-7 7-7-7"
                                            />
                                        </svg>
                                    </Button>
                                </DropdownMenuTrigger>

                                <DropdownMenuContent>
                                    <DropdownMenuItem>
                                        In Active
                                    </DropdownMenuItem>
                                    <DropdownMenuItem>
                                        Active
                                    </DropdownMenuItem>
                                    <DropdownMenuItem> All </DropdownMenuItem>
                                </DropdownMenuContent>
                            </DropdownMenu>
                        </div>
                    </div>
                </TabsContent>
            </Tabs>
        </div>
    </AppLayout>
</template>
