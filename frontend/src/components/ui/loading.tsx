import { cn } from "../../lib/utils"

interface LoadingProps {
  className?: string
  size?: "sm" | "md" | "lg"
}

function Loading({ className, size = "md" }: LoadingProps) {
  const sizeClass = size === "sm" ? "h-4 w-4" : size === "lg" ? "h-8 w-8" : "h-6 w-6"
  return (
    <div className={cn("flex items-center justify-center", className)}>
      <div
        className={cn(
          "animate-spin rounded-full border-2 border-muted-foreground/25 border-t-marron-500",
          sizeClass
        )}
      />
    </div>
  )
}

export { Loading }
