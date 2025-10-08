import { cn } from '@/lib/utils';
import { cva, type VariantProps } from 'class-variance-authority';
import { XIcon } from 'lucide-react';
import * as React from 'react';

const alertVariants = cva(
    'relative w-full rounded-xl border p-4 text-sm grid has-[>svg]:grid-cols-[24px_1fr] grid-cols-[0_1fr] has-[>svg]:gap-x-4 gap-y-1 items-start [&>svg]:size-6 [&>svg]:translate-y-0.5 [&>svg]:text-current',
    {
        variants: {
            variant: {
                default: 'bg-gray-200 border-border [&>svg]:text-gray-500',
                destructive: 'bg-error-50 border-error-300 [&>svg]:text-error-500',
                success: 'bg-success-50 border-success-400 [&>svg]:text-success-600',
                warning: 'bg-warning-50 border-warning-200 [&>svg]:text-warning-500',
            },
        },
        defaultVariants: {
            variant: 'default',
        },
    },
);

interface AlertProps extends React.ComponentProps<'div'>, VariantProps<typeof alertVariants> {
    onClose?: () => void | Promise<void>;
}

function Alert({ className, variant, children, onClose, ...props }: AlertProps) {
    const [isVisible, setIsVisible] = React.useState(true);

    const handleClose = React.useCallback(() => {
        setIsVisible(false);

        if (onClose) {
            onClose();
        }
    }, [onClose]);

    if (!isVisible) {
        return null;
    }

    return (
        <div data-slot="alert" data-has-close-button={!!onClose} role="alert" className={cn(alertVariants({ variant }), className)} {...props}>
            {children}
            {onClose && (
                <button
                    type="button"
                    className="focus:ring-ring absolute top-4 right-4 cursor-pointer rounded-xs text-gray-400 transition-colors hover:text-gray-500 focus:ring-2 focus:outline-hidden disabled:pointer-events-none"
                    onClick={handleClose}
                >
                    <XIcon className="size-6" />
                    <span className="sr-only">Close</span>
                </button>
            )}
        </div>
    );
}

function AlertContent({ className, ...props }: React.ComponentProps<'div'>) {
    return <div data-slot="alert-content" className={cn('col-start-2 space-y-1', className)} {...props} />;
}

function AlertTitle({ className, ...props }: React.ComponentProps<'div'>) {
    return <div data-slot="alert-title" className={cn('col-start-2 text-sm font-bold', className)} {...props} />;
}

function AlertDescription({ className, ...props }: React.ComponentProps<'div'>) {
    return <div data-slot="alert-description" className={cn('col-start-2 text-sm', className)} {...props} />;
}

function AlertActions({ className, ...props }: React.ComponentProps<'div'>) {
    return (
        <div
            data-slot="alert-actions"
            className={cn('col-start-3 flex shrink-0 items-center gap-3', '[div[data-has-close-button=true]_&]:pr-10', className)}
            {...props}
        />
    );
}

export { Alert, AlertActions, AlertContent, AlertDescription, AlertTitle };
