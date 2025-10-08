import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem, QuestionnaireField, CorporateQuestionnaireGeneralInfo } from '@/types';
import { Head, usePage } from '@inertiajs/react';
import { Card, CardContent } from '@/components/Card';
import { DescriptionList } from '@/components/DescriptionList';
import CorporatesLayout from '@/Layouts/Corporates/Layout';
import { QuestionnaireTabNavigation } from './Partials/TabNavigation';
import { renderFieldGroup } from '@/lib/questionnaire';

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

const getQuestionnaireFields = (corporateName: string): QuestionnaireField<CorporateQuestionnaireGeneralInfo>[][] => [
    [
        { key: 'legal_entity_code', label: 'Legal entity code' },
        { key: 'company_name', label: 'Company name', value: corporateName },
        { key: 'brand_name', label: 'Brand name (if differs)' },
        { key: 'legal_form', label: 'Legal form' },
        { key: 'date_of_incorporation', label: 'Date of incorporation', formatter: (date) => new Date(date as string).toLocaleDateString() },
        { key: 'vat_code', label: 'VAT code' },
        { key: 'number_of_employees', label: 'Number of employees' },
    ],
    [
        { key: 'legal_address', label: 'Legal address' },
        { key: 'factual_business_address', label: 'Factual business address' },
        { key: 'website', label: 'Website' },
        { key: 'main_contact_phone', label: 'Main contact phone number' },
        { key: 'main_contact_email', label: 'Main contact email address' },
    ],
];

export default function Index() {
    const { corporate, questionnaire } = usePage<{corporate: {id: string; name: string}; questionnaire: CorporateQuestionnaireGeneralInfo | null}>().props;

    const questionnaireFields = getQuestionnaireFields(corporate.name);

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Questionnaire" />

            <CorporatesLayout corporate={corporate}>
                <Card>
                    <QuestionnaireTabNavigation corporateId={corporate.id} currentTab="general-info" />

                    <CardContent>
                        {questionnaire ? (
                            <DescriptionList>
                                {questionnaireFields.map((group, index) =>
                                    renderFieldGroup({
                                        questionnaire,
                                        group,
                                        showSeparator: index < questionnaireFields.length - 1,
                                    })
                                )}
                            </DescriptionList>
                        ) : (
                            <div className="py-8 text-center">
                                No questionnaire information available.
                            </div>
                        )}
                    </CardContent>
                </Card>
            </CorporatesLayout>
        </AppLayout>
    );
}
