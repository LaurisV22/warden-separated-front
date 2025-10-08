import { Card, CardContent } from '@/components/Card';
import { ChartAreaInteractive } from '@/components/ChartAreaInteractive';
import { DashboardTable } from '@/components/Features/Dashboard/DashboardTable';
import Heading from '@/components/Heading';
import { Button } from '@/components/ui/button';
import { PlaceholderPattern } from '@/components/ui/placeholder-pattern';
import AppLayout from '@/Layouts/AppLayout';
import { Head, Link } from '@inertiajs/react';
import { ExternalLinkIcon } from 'lucide-react';

export default function Dashboard() {
    return (
        <AppLayout>
            <Head title="Dashboard" />
            <Heading title="Temporary dashboard" />

            <div className="flex h-full flex-1 flex-col gap-4 lg:gap-8 overflow-x-auto">
                <ChartAreaInteractive />

                <Card>
                    <CardContent className="px-0">
                        <DashboardTable />
                    </CardContent>
                </Card>

                <Card>
                    <CardContent className="flex flex-col gap-4">
                        {(() => {
                            const buttonSizes = ['sm', undefined, undefined, 'lg', 'icon-sm', 'icon', 'icon-lg'] as const;
                            const buttonConfigs = buttonSizes.map((size, index) => ({
                                size: size,
                                hasText: index < 4,
                                hasIcon: index === 2 || index > 3,
                                showTextWithIcon: index === 2,
                            }));

                            const renderButtonGroup = (variant?: string) => (
                                <div className="flex gap-4">
                                    {buttonConfigs.map((config, index) => (
                                        <Button key={index} variant={variant as any} size={config.size as any} asChild>
                                            <Link href="#">
                                                {config.hasText && 'View documents'}
                                                {config.hasIcon && <ExternalLinkIcon />}
                                            </Link>
                                        </Button>
                                    ))}
                                </div>
                            );

                            const variants = [undefined, 'destructive', 'secondary', 'secondary-destructive', 'tertiary', 'tertiary-destructive'];
                            return variants.map((variant, index) => <div key={index}>{renderButtonGroup(variant)}</div>);
                        })()}
                    </CardContent>
                </Card>

                <div className="grid auto-rows-min gap-4 md:grid-cols-3 lg:gap-8">
                    <div className="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                        <PlaceholderPattern className="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" />
                    </div>
                    <div className="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                        <PlaceholderPattern className="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" />
                    </div>
                    <div className="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                        <PlaceholderPattern className="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" />
                    </div>
                </div>
                <div className="relative min-h-[100vh] flex-1 overflow-hidden rounded-xl border border-sidebar-border/70 md:min-h-min dark:border-sidebar-border">
                    <PlaceholderPattern className="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20" />
                </div>
            </div>
        </AppLayout>
    );
}
