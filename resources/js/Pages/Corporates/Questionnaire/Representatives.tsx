import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem, CorporateQuestionnaireRepresentatives } from '@/types';
import { Head, usePage } from '@inertiajs/react';
import { Card, CardContent } from '@/components/Card';
import CorporatesLayout from '@/Layouts/Corporates/Layout';
import { QuestionnaireTabNavigation } from './Partials/TabNavigation';
import { PersonDetailCard } from './Partials/PersonDetailCard';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Corporates',
        href: '/corporates',
    },
    {
        title: 'Questionnaire',
        href: '',
    },
];

const representativeFields = [
    { key: 'acting_as', label: 'Representative is acting as' },
    { key: 'nationality', label: 'Citizenship/nationality' },
    { key: 'date_of_birth', label: 'Date of birth', formatter: (date: string | number | boolean) => new Date(date as string).toLocaleDateString() },
    { key: 'address', label: 'Representative address' },
    { key: 'phone', label: 'Main contact phone number' },
    { key: 'email', label: 'Main contact email address' },
];

export default function Representatives() {
    const { corporate, questionnaire } = usePage<{corporate: {id: string; name: string}; questionnaire: CorporateQuestionnaireRepresentatives | null}>().props;

    const representatives = questionnaire?.representatives || [];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Representatives" />

            <CorporatesLayout corporate={corporate}>
                <Card>
                    <QuestionnaireTabNavigation corporateId={corporate.id} currentTab="representatives" />

                    <CardContent>
                        {representatives.length > 0 ? (
                            <div className="space-y-8">
                                {representatives.map((representative, index) => (
                                    <div key={index} className="relative">
                                        {representatives.length > 0 && (
                                            <div className="absolute right-6 top-6 text-3xl font-bold text-muted-foreground">
                                                #{index + 1}
                                            </div>
                                        )}
                                        <PersonDetailCard
                                            person={representative}
                                            fields={representativeFields}
                                        />
                                    </div>
                                ))}
                            </div>
                        ) : (
                            <div className="py-8 text-center">
                                No representatives information available.
                            </div>
                        )}
                    </CardContent>
                </Card>
            </CorporatesLayout>
        </AppLayout>
    );
}
