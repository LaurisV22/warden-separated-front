import * as React from "react"
import { Slot } from "@radix-ui/react-slot"
import { cva, type VariantProps } from "class-variance-authority"

import { cn } from "@/lib/utils"

const badgeVariants = cva(
  "inline-flex items-center justify-center rounded-md border w-fit whitespace-nowrap shrink-0 [&>svg]:pointer-events-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive transition-[color,box-shadow] overflow-hidden",
  {
    variants: {
      variant: {
        default:
          "border-transparent bg-brand-50 text-brand-700 [a&]:hover:bg-brand-50/90",
        secondary:
          "border-transparent bg-gray-100 text-gray-600 [a&]:hover:bg-gray-100/90",
        destructive:
          "border-transparent bg-error-50 text-error-700 [a&]:hover:bg-destructive/90 focus-visible:ring-destructive/20 dark:focus-visible:ring-destructive/40 dark:bg-destructive/60",
        warning:
          "border-transparent bg-warning-100 text-warning-600 [a&]:hover:bg-warning-100/90",
        success:
          "border-transparent bg-success-50 text-success-700 [a&]:hover:bg-success-50/90",
        "default-inverted":
          "border-transparent bg-brand-500 text-white [a&]:hover:bg-brand-500/90",
        "secondary-inverted":
          "border-transparent bg-gray-400 text-white [a&]:hover:bg-gray-400/90",
        "destructive-inverted":
          "border-transparent bg-error-400 text-white [a&]:hover:bg-destructive/90 focus-visible:ring-destructive/20 dark:focus-visible:ring-destructive/40 dark:bg-destructive/60",
        "warning-inverted":
          "border-transparent bg-warning-300 text-white [a&]:hover:bg-warning-300/90",
        "success-inverted":
          "border-transparent bg-success-500 text-white [a&]:hover:bg-success-500/90",
        outline:
          "text-foreground [a&]:hover:bg-accent [a&]:hover:text-accent-foreground",
      },
      size: {
        default: "px-2 py-0.5 text-xs font-semibold [&>svg]:size-3 gap-0.5",
        lg: "px-2.5 py-0.5 text-sm font-medium [&>svg]:size-4 gap-1",
    },
    },
    defaultVariants: {
      variant: "default",
      size: "default",
    },
  }
)

function Badge({
  className,
  variant,
  size,
  asChild = false,
  ...props
}: React.ComponentProps<"span"> &
  VariantProps<typeof badgeVariants> & { asChild?: boolean }) {
  const Comp = asChild ? Slot : "span"

  return (
    <Comp
      data-slot="badge"
      className={cn(badgeVariants({ variant, size }), className)}
      {...props}
    />
  )
}

export { Badge, badgeVariants }
