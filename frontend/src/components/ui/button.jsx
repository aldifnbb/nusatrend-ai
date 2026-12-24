import { Slot } from '@radix-ui/react-slot'
import { cva } from 'class-variance-authority'
import { cn } from '../../lib/utils'
import { LoaderCircle } from 'lucide-react'

const styles = cva(
  'btn inline-flex items-center justify-center gap-2.5 rounded-xl font-semibold transition duration-200 disabled:pointer-events-none disabled:opacity-60',
  {
    variants: {
      variant: { primary: 'primary', outline: 'outline-btn', ghost: 'ghost', soft: 'soft' },
      size: {
        default: 'min-h-12 px-5',
        large: 'min-h-14 px-6',
        icon: 'size-11',
        compact: 'min-h-11 px-4',
      },
    },
    defaultVariants: { variant: 'primary', size: 'default' },
  },
)

export function Button({
  asChild = false,
  variant,
  size,
  className,
  busy,
  disabled,
  children,
  ...props
}) {
  const Comp = asChild ? Slot : 'button'
  return (
    <Comp className={cn(styles({ variant, size }), className)} disabled={disabled || busy} {...props}>
      {busy ? (
        <>
          <LoaderCircle className="animate-spin" />
          Memproses…
        </>
      ) : (
        children
      )}
    </Comp>
  )
}
