import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/Card';
import Heading from '@/components/Heading';
import TextLink from '@/components/TextLink';
import { Badge } from '@/components/ui/badge';
import AppLayout from '@/Layouts/AppLayout';
import { Head } from '@inertiajs/react';

interface Route {
    uri: string;
    name: string;
}

interface Props {
    routes: Route[];
}

export default function Index({ routes }: Props) {
    return (
        <AppLayout>
            <Head title="Figma Pages" />
            <Heading title="Temporary Figma design pages" />

            <div className="flex h-full flex-1 flex-col gap-4 lg:gap-8">
                <Card>
                    <CardHeader>
                        <CardTitle>Available Figma Routes</CardTitle>
                        <CardDescription>List of all available GET routes under the figma prefix</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <ul className="space-y-2">
                            {routes.map((route) => (
                                <li key={route.name} className="flex items-center justify-start gap-4">
                                    <div className="flex items-center gap-2">
                                        <Badge variant="outline">{route.uri}</Badge>
                                        <span className="text-sm text-gray-500">{route.name}</span>
                                    </div>
                                    <TextLink href={`/${route.uri}`} arrow={true}>
                                        View
                                    </TextLink>
                                </li>
                            ))}
                        </ul>
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    );
}
