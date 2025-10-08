import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem, CorporateQuestionnaireUBO } from '@/types';
import { Head, usePage } from '@inertiajs/react';
import { Card, CardContent } from '@/components/Card';
import CorporatesLayout from '@/Layouts/Corporates/Layout';
import { QuestionnaireTabNavigation } from './Partials/TabNavigation';
import { OwnershipTreeNode } from './Partials/OwnershipTreeNode';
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

export default function UBO() {
    const { corporate, questionnaire } = usePage<{corporate: {id: string; name: string}; questionnaire: CorporateQuestionnaireUBO | null}>().props;

    const hasUBOTree = questionnaire?.ubo_tree;
    const uboDetails = questionnaire?.ubo_details || [];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Ultimate Beneficial Owners (UBO)" />

            <CorporatesLayout corporate={corporate}>
                <Card>
                    <QuestionnaireTabNavigation corporateId={corporate.id} currentTab="ubo" />

                    <CardContent>
                        {hasUBOTree ? (
                            <div className="space-y-8">
                                <div>
                                    <div className="overflow-x-auto rounded-lg border bg-gray-50 p-8 mt-6">
                                        <OwnershipTreeNode entity={questionnaire.ubo_tree!} isRoot rootName={corporate.name} />
                                    </div>
                                </div>

                                {uboDetails.length > 0 && (
                                    <div className="grid grid-cols-1 gap-8 xl:grid-cols-2">
                                        {uboDetails.map((owner, index) => (
                                            <PersonDetailCard
                                                key={index}
                                                person={owner}
                                                fields={[
                                                    { key: 'date_of_birth', label: 'Date of birth', formatter: (date) => new Date(date as string).toLocaleDateString() },
                                                    { key: 'nationality', label: 'Citizenship/nationality' },
                                                    { key: 'address', label: 'Residence address' },
                                                    { key: 'pep_status', label: 'PEP status', formatter: (value) => (value ? 'Yes' : 'No') },
                                                ]}
                                            />
                                        ))}
                                    </div>
                                )}
                            </div>
                        ) : (
                            <div className="py-8 text-center">
                                No UBO information available.
                            </div>
                        )}
                    </CardContent>
                </Card>
            </CorporatesLayout>
        </AppLayout>
    );
}
