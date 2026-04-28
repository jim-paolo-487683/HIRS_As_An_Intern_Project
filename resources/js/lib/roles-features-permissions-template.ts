export type PermissionType =
  | "view"
  | "create"
  | "read"
  | "update"
  | "delete"
  | "approve"
  | "print"
  | "check"

export interface FeaturePermissions {
  [feature: string]: PermissionType[]
}

export interface RoleTemplate {
  role: string
  permissions: FeaturePermissions
}

// export const ROLES_FEATURES_PERMISSIONS = {
//   ADMINISTRATOR: {
//     role: "Administrator",
//     permissions: {
//       company_switcher: ['read'],
//       set_up: ['read'],
//       positions: ['create', 'read', 'update', 'delete'],
//       shifts: ['create', 'read', 'update', 'delete'],
//       approval_chain: ['create', 'read', 'update', 'delete'],
//       salary_grades: ['create', 'read', 'update', 'delete'],
//       organizational_chart: ['create', 'read', 'update', 'delete'],
//       admin: ['read'],
//       roles: ['create', 'read', 'update', 'delete'],
//       users: ['create', 'read', 'update', 'delete'],
//     },
//   },
//   EMPLOYEE_SELF_SERVICE: {
//     role: "Employee Self Service",
//     permissions: {
//       employee_self_service_feature: ['read'],
//       my_info: ['create', 'read', 'update', 'delete'],
//       my_request: ['create', 'read', 'update', 'delete'],
//     },
//   },
//   SUPER_ADMINISTRATOR: {
//     role: "Super Administrator",
//     permissions: {
//       my_info: ['create', 'read', 'update', 'delete'],
//       my_request: ['create', 'read', 'update', 'delete'],
//       attendance: ['create', 'read', 'update', 'delete'],
//       accountability: ['create', 'read', 'update', 'delete'],
//       hiring_positions:['create', 'read', 'update', 'delete'],
//       applicants: ['create', 'read', 'update', 'delete'],
//       assets: ['create', 'read', 'update', 'delete'],
//       health_records: ['create', 'read', 'update', 'delete'],
//       incidents: ['create', 'read', 'update', 'delete'],
//       leave_requests: ['create', 'read', 'update', 'delete'],
//       over_time_requests: ['create', 'read', 'update', 'delete'],
//       cash_advance_requests: ['create', 'read', 'update', 'delete'],
//       departments: ['create', 'read', 'update', 'delete'],
//       positions: ['create', 'read', 'update', 'delete'],
//       shifts: ['create', 'read', 'update', 'delete'],
//       company_switcher: ['create', 'read', 'update', 'delete'],
//       approval_chain: ['create', 'read', 'update', 'delete'],
//       salary_grades: ['create', 'read', 'update', 'delete'],
//       organizational_chart: ['create', 'read', 'update', 'delete'],
//       roles: ['create', 'read', 'update', 'delete'],
//       users: ['create', 'read', 'update', 'delete'],
//     },
//   },
// } as const

// export type RoleKey = keyof typeof ROLES_FEATURES_PERMISSIONS