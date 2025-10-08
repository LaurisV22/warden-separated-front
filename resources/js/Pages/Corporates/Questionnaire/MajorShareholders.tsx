import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem, OwnershipEntity, PersonDetail, CorporateQuestionnaireMajorShareholders } from '@/types';
import { Head, usePage } from '@inertiajs/react';
import { Card, CardContent } from '@/components/Card';
import CorporatesLayout from '@/Layouts/Corporates/Layout';
import { QuestionnaireTabNavigation } from './Partials/TabNavigation';
import { OwnershipTreeNode } from './Partials/OwnershipTreeNode';
import { PersonDetailCard } from './Partials/PersonDetailCard';
import { formatAsList } from '@/lib/questionnaire';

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

const shareholderFields = (shareholderType: 'individual' | 'company') => {
    if (shareholderType === 'individual') {
        return [
            { key: 'date_of_birth', label: 'Date of birth', formatter: (date: string | number | boolean) => new Date(date as string).toLocaleDateString() },
            { key: 'nationality', label: 'Citizenship/nationality' },
            { key: 'address', label: 'Residence address' },
            { key: 'pep_status', label: 'PEP status', formatter: (value: string | number | boolean) => (value ? 'Yes' : 'No') },
        ];
    }

    return [
        { key: 'company_code', label: 'Company code' },
        { key: 'country_of_incorporation', label: 'Country of incorporation' },
        { key: 'country_of_business_operations', label: 'Country of business operations' },
        {
            key: 'business_activities',
            label: 'Business activities',
            formatter: (value: string | number | boolean) => {
                if (Array.isArray(value)) {
                    return formatAsList(value);
                }
                return String(value);
            }
        },
        { key: 'pep_status', label: 'PEP status', formatter: (value: string | number | boolean) => (value ? 'Yes' : 'No') },
    ];
};

export default function MajorShareholders() {
    const { corporate, questionnaire } = usePage<{corporate: {id: string; name: string}; questionnaire: CorporateQuestionnaireMajorShareholders | null}>().props;

    const hasShareholdersTree = questionnaire?.major_shareholders_tree;
    const shareholdersDetails = questionnaire?.major_shareholders_details || [];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Major Shareholders" />

            <CorporatesLayout corporate={corporate}>
                <Card>
                    <QuestionnaireTabNavigation corporateId={corporate.id} currentTab="major-shareholders" />

                    <CardContent>
                        {hasShareholdersTree ? (
                            <div className="space-y-8">
                                <div>
                                    <div className="overflow-x-auto rounded-lg border bg-gray-50 p-8 mt-6">
                                        <OwnershipTreeNode entity={questionnaire.major_shareholders_tree!} isRoot rootName={corporate.name} />
                                    </div>
                                </div>

                                {shareholdersDetails.length > 0 && (
                                    <div className="grid grid-cols-1 gap-8 xl:grid-cols-2">
                                        {shareholdersDetails.map((shareholder, index) => {
                                            const shareholderType = shareholder.company_code ? 'company' : 'individual';
                                            return (
                                                <PersonDetailCard
                                                    key={index}
                                                    person={shareholder}
                                                    fields={shareholderFields(shareholderType)}
                                                />
                                            );
                                        })}
                                    </div>
                                )}
                            </div>
                        ) : (
                            <div className="py-8 text-center">
                                No major shareholders information available.
                            </div>
                        )}
                    </CardContent>
                </Card>
            </CorporatesLayout>
        </AppLayout>
    );
}
