import type { VariantProps } from "class-variance-authority"
import { cva } from "class-variance-authority"

export { default as Badge } from "./Badge.vue"

export const badgeVariants = cva(
  "inline-flex items-center justify-center rounded-md border px-2 py-0.5 text-xs font-medium w-fit whitespace-nowrap shrink-0 [&>svg]:size-3 gap-1 [&>svg]:pointer-events-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive transition-[color,box-shadow] overflow-hidden",
  {
    variants: {
      variant: {
        default:
          "border-transparent bg-primary text-primary-foreground [a&]:hover:bg-primary/90",
        secondary:
          "border-transparent bg-secondary text-secondary-foreground [a&]:hover:bg-secondary/90",
        destructive:
         "border-transparent bg-destructive text-white [a&]:hover:bg-destructive/90 focus-visible:ring-destructive/20 dark:focus-visible:ring-destructive/40 dark:bg-destructive/60",
        outline:
          "text-foreground [a&]:hover:bg-accent [a&]:hover:text-accent-foreground",

// Matched to Chart: Organization
        organization: "border-slate-800 bg-slate-800 text-white dark:border-slate-200 dark:bg-slate-200 dark:text-slate-900 shadow-none",
        
        // Matched to Chart: Division (Blue)
        division: "border-blue-500 bg-blue-50 text-blue-700 dark:bg-blue-950/30 dark:text-blue-400 shadow-none",
        
        // Matched to Chart: Department (Emerald)
        department: "border-emerald-500 bg-emerald-50 text-emerald-700 dark:bg-emerald-950/30 dark:text-emerald-400 shadow-none",
        
        // Matched to Chart: Area (Violet)
        area: "border-violet-500 bg-violet-50 text-violet-700 dark:bg-violet-950/30 dark:text-violet-400 shadow-none",
        
        // Matched to Chart: Section (Amber)
        section: "border-amber-500 bg-amber-50 text-amber-700 dark:bg-amber-950/30 dark:text-amber-400 shadow-none",
        //  infotech: "bg-purple-100 text-purple-800",


        day:"rounded-md border text-primary bg-transparent [a&]:hover:bg-primary/10",
        night:"rounded-md border text-primary bg-transparent [a&]:hover:bg-primary/10",
      
       


        pending:"bg-yellow-100 text-yellow-800",
        approved:"bg-green-100 text-green-800",
        // active:"bg-green-100 text-green-800",
        open:"bg-green-100 text-green-800",
        accepted:"bg-green-100 text-green-800",

        rejected:"bg-red-100 text-red-800",
        closed:"bg-red-100 text-red-800",
        inactive:"bg-red-100 text-red-800",


        //Employee Status
        active:"bg-green-100 text-green-800",
        on_leave:"bg-yellow-100 text-yellow-800",
        awol:"bg-yellow-100 text-yellow-800",
        suspended:"bg-green-100 text-green-800",
        resigned:"bg-yellow-100 text-yellow-800",
        terminated:"bg-red-100 text-red-800",
      



      },
    },
    defaultVariants: {
      variant: "default",
    },
  },
)
export type BadgeVariants = VariantProps<typeof badgeVariants>
