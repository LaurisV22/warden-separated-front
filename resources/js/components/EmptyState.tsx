import { EmptyStateIllustration } from '@/components/DataTable/EmptyStateIllustration';

interface EmptyStateProps {
    title?: string;
    description?: string;
}

export function EmptyState({ title = 'No data to display', description = "Data will appear here once it's available." }: EmptyStateProps) {
    return (
        <div className="text-center">
            <EmptyStateIllustration className="mx-auto" />
            <div className="text-foreground text-base font-bold">{title}</div>
            <div className="text-muted-foreground mt-2">{description}</div>
        </div>
    );
}
