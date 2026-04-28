export interface Employee {
    id: number;
    uuid: string;
    employee_id: string;
    first_name: string;
    nick_name?: string;
    middle_name?: string;
    last_name: string;
    suffix?: string;
    date_of_birth: string;
    age?: number;
    gender: 'Male' | 'Female' | 'Other';
    civil_status: string;
    religion?: string;
    blood_type?: string;
    height?: number;
    weight?: number;
    address: string;
    email: string;
    contact_number: string;

    positions: Position[];
    assignments: Assignment[];
    statutory_info: StatutoryInfo;
    shift: Shift;
    asset_assignments: AssetAssignment[];
    documents: Document[];
    salary: number;
    status: string;
    hire_date: string;
    tenure: string;

    emergency_name?: string;
    emergency_contact?: string;
    emergency_address?: string;
    father_name?: string;
    father_contact?: string;
    father_address?: string;
    mother_name?: string;
    mother_contact?: string;
    mother_address?: string;
    spouse_name?: string;
    spouse_contact?: string;
    spouse_address?: string;

    
}
export interface Assignment {
    id?: number;
    position_id: string;
    salary_grade_id: string;
    salary: number;
    salary_mode: string;
    employment_status: string;
    hazard_pay?: number;
    transpo_allowance?: number;
    is_primary: boolean;
    start_date: string;
    end_date?: string;
    asset_ids?: string[];
}

export interface Position {
    id: number;
    uuid: string;
    name: string;
    slots: number;
    is_fs: boolean;
    unit_id: string;
    unit: Unit;
    pivot?: {
        uuid: string;
        employee_id: string;
        position_id: string;
        salary_grade_id: string;
        salary: number;
        salary_mode?: string;
        employment_status: string;
        hazard_pay?: number;
        transpo_allowance?: number;
        is_primary: boolean;
        start_date?: string;
        end_date?: string;
    };
}

export interface Unit {
    id: number;
    uuid: string;
    name: string;
    type: string;
}

export interface Shift {
    id: number;
    uuid: string;
    name: string;
}

export interface SalaryGrade {
    id: number;
    uuid: string;
    name: string;
    min_salary: string | number;
    mid_salary?: string | number;
    max_salary: string | number;
}

export interface StatutoryInfo {
    id: number;
    uuid: string;
    sss_no: string;
    philhealth_no: string;
    pagibig_no: string;
    tin_no: string;
}
export interface Document {
    id: number;
    uuid: string;
    category: string;
    name: string;
    path: string; 
    public_url?: string;
}
export interface Asset {
    id: number;
    uuid: string;
    unit_id: string;
    name: string;
    serial_no: string;
    category: string;

    unit: Unit;
}
export interface AssetAssignment {
    id: number;
    uuid: string;
    asset_id: string;
    employee_id: string;
    position_id: string;
    assigned_at: string;
condition_out: string;
    asset: Asset; // This is the eager-loaded asset relation
}

// The key is the Position UUID
export interface AssetsByPosition {
    [key: string]: AssetAssignment[];
}

export type DocumentsByCategory = Record<
    | 'bio_data'
    | 'birth_certificate'
    | 'cedula'
    | 'medical_certificate'
    | 'nbi_clearance'
    | 'police_clearance'
    | 'barangay_clearance'
    | 'transcript_of_records',
    Document | null
>;

interface EmployeeField {
    label: string;
    key?: keyof Employee;
    isCustom?: boolean;   // To flag fields like Age
}

 interface EmployeeSection {
    groupTitle: string;
    fields: EmployeeField[];
}

 export const employeeDetails: EmployeeSection[] = [
    {
        groupTitle: "Employee's Information",
        fields: [
            { label: 'First Name', key: 'first_name' },
            { label: 'Nick Name', key: 'nick_name' },
            { label: 'Middle Name', key: 'middle_name' },
            { label: 'Last Name', key: 'last_name' },
            { label: 'Suffix', key: 'suffix' },
            { label: 'Birthdate', key: 'date_of_birth' },
            { label: 'Age', isCustom: true },
            { label: 'Address', key: 'address' },
            { label: 'Civil Status', key: 'civil_status' },
            { label: 'Blood Type', key: 'blood_type' },
            { label: 'Height (cm)', key: 'height' },
            { label: 'Weight (kg)', key: 'weight' },
            { label: 'Gender', key: 'gender' },
            { label: 'Email', key: 'email' },
            { label: 'Religion', key: 'religion' },
            { label: 'Contact Number', key: 'contact_number' },
        ],
    },
];


interface PositionDisplayField {
  label: string;
  value: (position: Position) => string | number;
  format?: (value: any) => string;
}



// export const positionDisplayFields: PositionDisplayField[] = [
//   {
//     label: 'Salary Grade',
//     value: (p) =>
//       salarygrades.find(
//         (g) => g.uuid === p.pivot?.salary_grade_id
//       )?.name ?? 'N/A',
//   },
//   {
//     label: 'Salary',
//     value: (p) => p.pivot?.salary ?? 0,
//     format: (v) => `₱${Number(v).toLocaleString()}`,
//   },
//   {
//     label: 'Salary Mode',
//     value: (p) =>
//       salary_mode.find(
//         (m) => m.value === p.pivot?.salary_mode
//       )?.label ?? 'N/A',
//   },
//   {
//     label: 'Employment Status',
//     value: (p) =>
//       employmentStatus.find(
//         (s) => s.value === p.pivot?.employment_status
//       )?.label ?? 'N/A',
//   },
//   {
//     label: 'Hazard Pay',
//     value: (p) => p.pivot?.hazard_pay ?? 0,
//     format: (v) => `₱${Number(v).toLocaleString()}`,
//   },
//   {
//     label: 'Transportation Allowance',
//     value: (p) => p.pivot?.transpo_allowance ?? 0,
//     format: (v) => `₱${Number(v).toLocaleString()}`,
//   },
//   {
//     label: 'Start Date',
//     value: (p) => p.pivot?.start_date ?? 'N/A',
//   },
//   {
//     label: 'End Date',
//     value: (p) => p.pivot?.end_date ?? 'N/A',
//   },
// ];























interface EmergencyField {
    label: string;
    key: keyof Employee;
}

interface EmergencySection {
    groupTitle: string;
    fields: EmergencyField[];
}

export const emergencyDetails: EmergencySection[] = [
    {
        groupTitle: "In Case of Emergency's Information",
        fields: [
            { label: 'Name', key: 'emergency_name' },
            { label: 'Contact Number', key: 'emergency_contact' },
            { label: 'Address', key: 'emergency_address' },
        ],
    },
];
interface BackgroundField {
    label: string;
    key: keyof Employee;
}

interface BackgroundSection {
    groupTitle: string;
    fields: BackgroundField[];
}

export const backgroundDetails: BackgroundSection[] = [
    {
        groupTitle: "Father's Information",
        fields: [
            { label: 'Name', key: 'father_name' },
            { label: 'Contact Number', key: 'father_contact' },
            { label: 'Address', key: 'father_address' },
        ],
    },
    {
        groupTitle: "Mother's Information",
        fields: [
            { label: 'Name', key: 'mother_name' },
            { label: 'Contact Number', key: 'mother_contact' },
            { label: 'Address', key: 'mother_address' },
        ],
    },
    {
        groupTitle: "Spouse's Information",
        fields: [
            { label: 'Name', key: 'spouse_name' },
            { label: 'Contact Number', key: 'spouse_contact' },
            { label: 'Address', key: 'spouse_address' },
        ],
    },
];   


interface DocumentField {
  label: string;
  key: keyof DocumentsByCategory;
}

export const documentDetails: DocumentField[] = [
  { label: 'Bio Data', key: 'bio_data' },
  { label: 'Birth Certificate', key: 'birth_certificate' },
  { label: 'Cedula', key: 'cedula' },
  { label: 'Medical Certificate', key: 'medical_certificate' },
  { label: 'NBI Clearance', key: 'nbi_clearance' },
  { label: 'Police Clearance', key: 'police_clearance' },
  { label: 'Barangay Clearance', key: 'barangay_clearance' },
  { label: 'Transcript of Records', key: 'transcript_of_records' },
];



interface StatutoryField {
  label: string;
  key: keyof StatutoryInfo;
}

export const statutoryDetails: StatutoryField[] = [
  { label: 'SSS No', key: 'sss_no' },
  { label: 'PhilHealth No', key: 'philhealth_no' },
  { label: 'Pag-Ibig No', key: 'pagibig_no' },
  { label: 'TIN No', key: 'tin_no' },
];
