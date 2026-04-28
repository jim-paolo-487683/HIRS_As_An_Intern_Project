import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { Asset, Position } from '@/types/employeeInterfaces';

export function useEmployeeCreateActions(props: any) {
    
    // 1. Logic requiring Props & Interfaces
    const getAssetsForPosition = (positionId: string): Asset[] => {
        const position = props.positions.find((p: Position) => p.uuid === positionId);
        if (!position) return [];
        return props.assets.filter((asset: Asset) => asset.unit_id === position.unit_id);
    };

    const isFieldStatusPosition = (positionId: string): boolean => {
        const position = props.positions.find((p: Position) => p.uuid === positionId);
        return position?.is_fs || false;
    };

    // 2. Logic requiring Router
    const onCancel = () => {
        router.get('/people/employees');
    };
    const goBack = () => router.get('/people/employees');
    

    // 3. Logic requiring local state (Reactivity)
    const selectedFileNames = ref<Record<string, string>>({});

    function handleFileChange(fieldName: string, event: Event, setValue: Function) {
        const target = event.target as HTMLInputElement;
        const file = target.files?.[0] || null;

        if (file) {
            selectedFileNames.value[fieldName] = file.name;
            setValue(file);
        } else {
            delete selectedFileNames.value[fieldName];
            setValue(null);
        }
    }

    // 4. Pure utility (doesn't actually need to be inside, but kept for organization)
    const getCurrentDate = () => new Date().toISOString().split('T')[0];


const getOptions = (field: any) => {
   
    if (field.optionsKey) {
        return (props as any)[field.optionsKey] || [];
    }
    return field.options || [];
};



    return {
        selectedFileNames,
        getAssetsForPosition,
        isFieldStatusPosition,
        handleFileChange,
        onCancel,
        goBack,
        getCurrentDate,
        getOptions
    };
}





/////////////////////////////////////




// Define a proper interface for the expected props
interface EmployeeActionProps {
    positions: Position[];
    assets: Asset[];
    assetsByPosition: Record<string, any[]>;
    [key: string]: any; 
}

export function useEmployeeEditActions(props: EmployeeActionProps) {
    
    // --- 1. Reactivity ---
    const selectedFileNames = ref<Record<string, string>>({});

    // --- 2. Navigation ---
    const goBack = () => router.get('/people/employees');
    const onCancel = goBack; // Redundant, so just point to goBack

    // --- 3. Asset Logic (Consolidated) ---
    const getAssetsForPosition = (positionId: string): Asset[] => {
        const position = props.positions.find((p) => p.uuid === positionId);
        if (!position) return [];

        // Robust Unit ID lookup (Direct ID or nested object)
        const targetUnitId = position.unit_id || (position as any).unit?.uuid || (position as any).unit?.id;
        if (!targetUnitId) return [];

        // 1. Filter global assets by Unit
        const availableInUnit = props.assets.filter((asset) => {
            const assetUnitId = asset.unit_id || (asset as any).unit?.uuid || (asset as any).unit?.id;
            return String(assetUnitId) === String(targetUnitId);
        });

        // 2. Get currently assigned assets (to ensure they stay in the list even if unit changes)
        const currentAssignments = props.assetsByPosition[positionId] || [];
        const assignedAssets = currentAssignments.map((assignment) => ({
            uuid: assignment.asset.uuid,
            name: assignment.asset.name,
            unit_id: targetUnitId,
        })) as Asset[];

        // 3. Merge and De-duplicate
        const uniqueMap = new Map<string, Asset>();
        [...assignedAssets, ...availableInUnit].forEach(a => {
            if (a.uuid) uniqueMap.set(a.uuid, a);
        });

        return Array.from(uniqueMap.values());
    };

    const getAssignedAssetIds = (positionId: string): string[] => {
        const assignments = props.assetsByPosition[positionId] || [];
        return assignments.map((a) => a.asset.uuid);
    };

    // --- 4. Form Utilities ---
    const isFieldStatusPosition = (positionId: string): boolean => {
        const position = props.positions.find((p: Position) => p.uuid === positionId);
        return position?.is_fs || false;
    };

    function handleFileChange(fieldName: string, event: Event, setValue: Function) {
        const target = event.target as HTMLInputElement;
        const file = target.files?.[0] || null;

        if (file) {
            selectedFileNames.value[fieldName] = file.name;
            setValue(file);
        } else {
            delete selectedFileNames.value[fieldName];
            setValue(null);
        }
    }

    const getOptions = (field: any) => {
        if (field.optionsKey) {
            return (props as any)[field.optionsKey] || [];
        }
        return field.options || [];
    };

    const getCurrentDate = () => new Date().toISOString().split('T')[0];

    // --- 5. Return everything ---
    return {
        selectedFileNames,
        getAssetsForPosition,
        getAssignedAssetIds,
        isFieldStatusPosition,
        handleFileChange,
        onCancel,
        goBack,
        getCurrentDate,
        getOptions
    };
}