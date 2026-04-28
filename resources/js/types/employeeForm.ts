// 1. Dropdown Options
export const employmentStatus = [
    { value: 'regular', label: 'Regular' },
    { value: 'probationary', label: 'Probationary' },
    { value: 'contractual', label: 'Contractual' },
];

export const salaryModes = [
    { value: 'monthly', label: 'Monthly' },
    { value: 'quincena', label: 'Quincena' },
    { value: 'daily', label: 'Daily' },
    { value: 'hourly', label: 'Hourly' },
];

export const employeeStatus = [
    { value: 'active', label: 'Active' },
    { value: 'on_leave', label: 'On Leave' },
    { value: 'awol', label: 'Awol' },
    { value: 'suspended', label: 'Suspended' },
    { value: 'resigned', label: 'Resign' },
    { value: 'terminated', label: 'Terminate' },
    { value: 'archive', label: 'Archive' },
];

// 2. Field Group Definitions
export const personalFields = [
    { name: 'first_name', label: 'First Name', placeholder: 'Ex: John' },
    { name: 'nick_name', label: 'Nickname', placeholder: 'Optional' },
    { name: 'middle_name', label: 'Middle Name', placeholder: 'Ex: Quincey' },
    { name: 'last_name', label: 'Last Name', placeholder: 'Ex: Doe' },
    { name: 'suffix', label: 'Suffix', placeholder: 'Jr, Sr, III' },
    { name: 'date_of_birth', label: 'Date of Birth', type: 'date' },
    { name: 'email', label: 'Email Address', type: 'email' },
    { name: 'contact_number', label: 'Contact Number', mask: '####-###-####', placeholder: '0000-000-0000' },
    {
        name: 'gender',
        label: 'Gender',
        component: 'select',
        options: ['Male', 'Female'],
    },
    {
        name: 'civil_status',
        label: 'Civil Status',
        component: 'select',
        options: ['Single', 'Married', 'Widow', 'Separated'],
    },
    {
        name: 'blood_type',
        label: 'Blood Type',
        component: 'select',
        options: ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],
    },
    { name: 'religion', label: 'Religion' },
    { name: 'height', label: 'Height (cm)', type: 'number' },
    { name: 'weight', label: 'Weight (kg)', type: 'number' },
    { name: 'address', label: 'Home Address' },
];

export const employmentFields = [
    { 
        name: 'shift_id', 
        label: 'Shift', 
        required: true, 
        type: 'select', 
        optionsKey: 'shifts',
        placeholder: 'Select a Shift' 
    },
    { 
        name: 'status', 
        label: 'Status', 
        required: true, 
        type: 'select', 
        // Directly initialized array
        options: [
           { value: 'active', label: 'Active' },
           { value: 'on_leave', label: 'On Leave' },
           { value: 'awol', label: 'Awol' },
           { value: 'suspended', label: 'Suspended' },
           { value: 'resigned', label: 'Resign' },
           { value: 'terminated', label: 'Terminate' },
           { value: 'archive', label: 'Archive' },
        ], 
        placeholder: 'Select a Status' 
    },
    { 
        name: 'hire_date', 
        label: 'Hire Date', 
        required: true, 
        type: 'date' 
    },
];

export const fileRequirements = [
    { name: 'bio_data', label: 'Bio Data', required: true },
    { name: 'transcript_of_records', label: 'Transcript of Records (TOR)', required: false },
    { name: 'birth_certificate', label: 'Birth Certificate', required: true },
    { name: 'cedula', label: 'Community Tax Certificate (CTC)', required: false },
    { name: 'medical_certificate', label: 'Medical Certificate', required: true },
    { name: 'nbi_clearance', label: 'NBI Clearance', required: true },
    { name: 'police_clearance', label: 'Police Clearance', required: false },
    { name: 'barangay_clearance', label: 'Barangay Clearance', required: false },
];

export const statutoryFields = [
    { name: 'sss_no', label: 'SSS No.', mask: '##-#######-#', placeholder: '00-0000000-0' },
    { name: 'philhealth_no', label: 'PhilHealth No.', mask: '##-#########-#', placeholder: '00-000000000-0' },
    { name: 'pagibig_no', label: 'Pag-IBIG No.', mask: '####-####-####', placeholder: '0000-0000-0000' },
    { name: 'tin_no', label: 'TIN No.', mask: '###-###-###-###', placeholder: '000-000-000-000' },
];

export const emergencyFields = [
    { name: 'emergency_name', label: 'Emergency Contact Person' },
    { name: 'emergency_contact', label: 'Contact Number', mask: '####-###-####', placeholder: '0000-000-0000' },
    { name: 'emergency_address', label: 'Address', class: 'md:col-span-2' },
];

export const backgroundFields = [
    { name: 'father_name', label: "Father's Name" },
    { name: 'father_contact', label: 'Contact Number', mask: '####-###-####', placeholder: '0000-000-0000'},
    { name: 'father_address', label: 'Address', class: 'md:col-span-2' },
    { name: 'mother_name', label: "Mother's Name" },
    { name: 'mother_contact', label: 'Contact Number', mask: '####-###-####', placeholder: '0000-000-0000' },
    { name: 'mother_address', label: 'Address', class: 'md:col-span-2' },
    { name: 'spouse_name', label: "Spouse's Name" },
    { name: 'spouse_contact', label: 'Contact Number', mask: '####-###-####', placeholder: '0000-000-0000' },
    { name: 'spouse_address', label: 'Address', class: 'md:col-span-2' },
];