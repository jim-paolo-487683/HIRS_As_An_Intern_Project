// resources/js/constants/tableConfig.ts
import { IdCard, User, Package, Network, Briefcase } from 'lucide-vue-next';
import type { Component } from 'vue';

export interface TableHeader {
    label: string;
    icon?: Component;
    width?: string;
}


export const EMPLOYEE_HEADERS: TableHeader[] = [
    { label: 'Employee Id', icon: IdCard },
    { label: 'Name', icon: User },
    { label: 'Position(s)', icon: Briefcase },
    { label: 'Unit(s)', icon: Network },
    { label: 'Shift' },
    { label: 'Status' },
    { label: 'Actions' },
];

export const OFFBOARDING_HEADERS: TableHeader[] = [
    { label: 'Employee Id', icon: IdCard },
    { label: 'Name', icon: User },
    { label: 'Assigned Asset(s)', icon: Package },
    { label: 'Unit(s)', icon: Network },
    { label: 'Status' },
    { label: 'Actions' },
];