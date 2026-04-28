<script setup lang="ts">
import type { LucideIcon } from 'lucide-vue-next';
import { ChevronRight } from 'lucide-vue-next';

import {
    Collapsible,
    CollapsibleContent,
    CollapsibleTrigger,
} from '@/components/ui/collapsible';

import {
    SidebarGroup,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarMenuSub,
    SidebarMenuSubButton,
    SidebarMenuSubItem,
} from '@/components/ui/sidebar';

import { urlIsActive } from '@/lib/utils';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();

defineProps<{
    items: {
        title: string;
        icon?: LucideIcon;
        items?: {
            title: string;
            href: string;
        }[];
    }[];
}>();
</script>

<template>
    <SidebarGroup>
        <SidebarGroupLabel class="text-xs tracking-wide uppercase">
            Platform
        </SidebarGroupLabel>

        <SidebarMenu>
            <Collapsible
                v-for="item in items"
                :key="item.title"
                as-child
                :default-open="
                    item.items?.some((sub) => urlIsActive(sub.href, page.url))
                "
                class="group/collapsible"
            >
                <SidebarMenuItem>
                    <!-- Parent -->
                    <CollapsibleTrigger as-child>
                        <SidebarMenuButton :tooltip="item.title">
                            <component
                                :is="item.icon"
                                v-if="item.icon"
                                class="h-5 w-5 shrink-0 "
                            />
                            <span class="truncate font-medium">
                                {{ item.title }}
                            </span>

                            <ChevronRight
                                v-if="item.items?.length"
                                class="ml-aut transition-transform duration-200 group-data-[state=open]/collapsible:rotate-90"
                            />
                        </SidebarMenuButton>
                    </CollapsibleTrigger>

                    <!-- Children -->
                    <CollapsibleContent v-if="item.items?.length">
                        <SidebarMenuSub>
                            <SidebarMenuSubItem
                                v-for="subItem in item.items"
                                :key="subItem.title"
                            >
                                <SidebarMenuSubButton
                                    as-child
                                    :is-active="
                                        urlIsActive(subItem.href, page.url)
                                    "
                                    :tooltip="subItem.title"
                                    class="hover:text-foreground data-[active=true]:text-primary font-medium"
                                >
                                    <Link :href="subItem.href">
                                        <span class="truncate">
                                            {{ subItem.title }}
                                        </span>
                                    </Link>
                                </SidebarMenuSubButton>
                            </SidebarMenuSubItem>
                        </SidebarMenuSub>
                    </CollapsibleContent>
                </SidebarMenuItem>
            </Collapsible>
        </SidebarMenu>
    </SidebarGroup>
</template>
