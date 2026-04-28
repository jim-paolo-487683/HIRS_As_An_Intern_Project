import { z } from 'zod';
import { toTypedSchema } from '@vee-validate/zod';

// 1. Constants
export const MAX_FILE_SIZE = 5 * 1024 * 1024; // 5MB
export const ACCEPTED_FILE_TYPES = [
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
];

// 2. Reusable Schemas
export const documentFileSchema = z
    .instanceof(File, { message: 'This file is required' })
    .refine((file) => file.size <= MAX_FILE_SIZE, 'File size must be less than 5MB')
    .refine((file) => ACCEPTED_FILE_TYPES.includes(file.type), 'Only PDF, DOC, and DOCX formats are supported');

const contactNumberSchema = z
    .string()
    .default('') 
    .transform((val) => val.replace(/-/g, ''))
    .refine((val) => {
       
        return val.length === 0 || val.length === 11;
    }, { 
        message: 'Must be exactly 11 digits' 
    });


const emptyToUndefined = (v: unknown) =>
  typeof v === 'string' && v.trim() === '' ? undefined : v;

// 3. Main Form Schema
export const employeeFormSchemaCreate = z.object({
    first_name: z.string().min(1, 'First Name is required'),
    nick_name: z.string().optional(),
    middle_name: z.string().optional(),
    last_name: z.string().min(1, 'Last Name is required'),
    suffix: z.string().optional(),
    date_of_birth: z.string().min(1, 'Birthdate is required'),
    address: z.string(),
    civil_status: z.string(),
    blood_type: z.string().optional(),
    height: z.number().optional(),
    weight: z.number().optional(),
    gender: z.enum(['Male', 'Female', 'Other']),
    email: z.string().email('Invalid email address'),
    religion: z.string().optional(),
    contact_number: contactNumberSchema,
    
    // Assignments
    positions: z.array(z.string()).min(1, 'At least one position is required'),
    assignments: z.array(z.object({
        position_id: z.string(),
        salary_grade_id: z.string().min(1, 'Salary grade is required'),
        salary: z.number().min(0),
        salary_mode: z.string().min(1),
        hazard_pay: z.number().optional(),
        transpo_allowance: z.number().optional(),
        employment_status: z.string().min(1),
        start_date: z.string().optional(),
        end_date: z.string().optional(),
        is_primary: z.boolean(),
        asset_ids: z.array(z.string()).optional(),
    })).min(1).refine(
        (asg) => asg.filter(a => a.is_primary).length === 1, 
        { message: 'Exactly one position must be marked as primary' }
    ),

    shift_id: z.string(),
    hire_date: z.string(),
    status: z.enum(['active', 'on_leave', 'awol', 'suspended', 'resigned', 'terminated']),

    // Documents
    bio_data: documentFileSchema,
    birth_certificate: documentFileSchema,
    cedula: documentFileSchema,
    medical_certificate: documentFileSchema,
    nbi_clearance: documentFileSchema,
    police_clearance: documentFileSchema,
    barangay_clearance: documentFileSchema,
    transcript_of_records: documentFileSchema,

    // Government IDs
    sss_no: z.string().length(12, 'SSS must be 12 characters').optional(),
    philhealth_no: z.string().length(14, 'PhilHealth must be 14 characters').optional(),
    pagibig_no: z.string().length(14, 'Pag-Ibig must be 14 characters').optional(),
    tin_no: z.string().min(11).max(15).optional(),

    // Family/Emergency
    emergency_name: z.string().optional(),
    emergency_contact: contactNumberSchema.optional(),
    emergency_address: z.string().optional(),
    father_name: z.string().optional(),
    father_contact: contactNumberSchema.optional(),
    father_address: z.string().optional(),
    mother_name: z.string().optional(),
    mother_contact: contactNumberSchema.optional(),
    mother_address: z.string().optional(),
    spouse_name: z.string().optional(),
    spouse_contact: contactNumberSchema.optional(),
    spouse_address: z.string().optional(),
});


export const employeeFormSchemaEdit = z.object({
    first_name: z.string().min(1, 'First Name is required'),
    nick_name: z.string().optional(),
    middle_name: z.string().optional(),
    last_name: z.string().min(1, 'Last Name is required'),
    suffix: z.string().optional(),
    date_of_birth: z.string().min(1, 'Birthdate is required'),
    address: z.string(),
    civil_status: z.string(),
    blood_type: z.string().optional(),
    height: z.number().optional(),
    weight: z.number().optional(),
    gender: z.enum(['Male', 'Female', 'Other']),
    email: z.string().email('Invalid email address'),
    religion: z.string().optional(),
    contact_number: contactNumberSchema,
    
    // Assignments
    positions: z.array(z.string()).min(1, 'At least one position is required'),
    assignments: z.array(z.object({
        position_id: z.string(),
        salary_grade_id: z.string().min(1, 'Salary grade is required'),
        salary: z.number().min(0),
        salary_mode: z.string().min(1),
        hazard_pay: z.number().optional(),
        transpo_allowance: z.number().optional(),
        employment_status: z.string().min(1),
        start_date: z.string().optional(),
        end_date: z.string().optional(),
        is_primary: z.boolean(),
        asset_ids: z.array(z.string()).optional(),
    })).min(1).refine(
        (asg) => asg.filter(a => a.is_primary).length === 1, 
        { message: 'Exactly one position must be marked as primary' }
    ),

    shift_id: z.string(),
    hire_date: z.string(),
    status: z.enum(['active', 'on_leave', 'awol', 'suspended', 'resigned', 'terminated']),

    // Documents
    bio_data: documentFileSchema.optional(),
    birth_certificate: documentFileSchema.optional(),
    cedula: documentFileSchema.optional(),
    medical_certificate: documentFileSchema.optional(),
    nbi_clearance: documentFileSchema.optional(),
    police_clearance: documentFileSchema.optional(),
    barangay_clearance: documentFileSchema.optional(),
    transcript_of_records: documentFileSchema.optional(),

    // Government IDs
   sss_no: z.preprocess(
  emptyToUndefined,
  z.string().length(12, 'SSS must be 12 characters').optional()
),

philhealth_no: z.preprocess(
  emptyToUndefined,
  z.string().length(14, 'PhilHealth must be 14 characters').optional()
),

pagibig_no: z.preprocess(
  emptyToUndefined,
  z.string().length(14, 'Pag-Ibig must be 14 characters').optional()
),

tin_no: z.preprocess(
  emptyToUndefined,
  z.string().min(11).max(15).optional()
),

    // Family/Emergency
    emergency_name: z.string().optional(),
    emergency_contact: contactNumberSchema.optional(),
    emergency_address: z.string().optional(),
    father_name: z.string().optional(),
    father_contact: contactNumberSchema.optional(),
    father_address: z.string().optional(),
    mother_name: z.string().optional(),
    mother_contact: contactNumberSchema.optional(),
    mother_address: z.string().optional(),
    spouse_name: z.string().optional(),
    spouse_contact: contactNumberSchema.optional(),
    spouse_address: z.string().optional(),
});
export const employeeTypedSchemaCreate = toTypedSchema(employeeFormSchemaCreate);
export const employeeTypedSchemaEdit = toTypedSchema(employeeFormSchemaEdit);