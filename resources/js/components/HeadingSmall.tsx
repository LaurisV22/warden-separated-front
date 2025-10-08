export default function HeadingSmall({ title, description }: { title: string; description?: string }) {
    return (
        <header className="space-y-1">
            <h3 className="text-xl font-bold lg:text-2xl">{title}</h3>
            {description && <p className="text-xs text-muted-foreground lg:text-sm">{description}</p>}
        </header>
    );
}
