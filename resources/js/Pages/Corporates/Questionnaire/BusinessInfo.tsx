import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem, QuestionnaireField, CorporateQuestionnaireBusinessInfo } from '@/types';
import { Head, usePage } from '@inertiajs/react';
import { Card, CardContent } from '@/components/Card';
import { DescriptionList } from '@/components/DescriptionList';
import CorporatesLayout from '@/Layouts/Corporates/Layout';
import { QuestionnaireTabNavigation } from './Partials/TabNavigation';
import { renderFieldGroup, formatAsList } from '@/lib/questionnaire';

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

const businessDetailsFields: QuestionnaireField<CorporateQuestionnaireBusinessInfo>[][] = [
    [
        { key: 'reason_for_account_opening', label: 'Reason for account opening' },
        { key: 'detailed_business_description', label: 'Detailed business description' },
        { key: 'business_activities', label: 'Business activities', formatter: formatAsList },
        { key: 'license_for_activity', label: 'License for activity', formatter: (val) => val ? 'Yes' : 'No' },
    ],
    [
        { key: 'main_source_of_funds', label: 'Main source of funds' },
        { key: 'incoming_outgoing_transactions', label: 'Incoming/outgoing transactions' },
        { key: 'payment_types', label: 'Payment types', formatter: formatAsList },
    ],
    [
        { key: 'avg_monthly_incoming_transactions', label: 'Avg. monthly incoming transactions' },
        { key: 'avg_monthly_outgoing_transactions', label: 'Avg. monthly outgoing transactions' },
        { key: 'avg_expected_transaction_value', label: 'Avg. expected transaction value' },
        { key: 'last_year_turnover', label: 'Last year\'s turnover', formatter: (val) => new Intl.NumberFormat('en-US', { style: 'currency', currency: 'EUR' }).format(Number(val)) },
        { key: 'expected_turnover', label: 'Expected current/next year\'s turnover', formatter: (val) => new Intl.NumberFormat('en-US', { style: 'currency', currency: 'EUR' }).format(Number(val)) },
    ],
    [
        { key: 'origin_of_deposited_crypto_assets', label: 'Origin of deposited crypto assets', formatter: formatAsList },
        { key: 'main_reasons_for_crypto_withdrawals', label: 'Main reasons for crypto withdrawals', formatter: formatAsList },
    ],
];

export default function BusinessInfo() {
    const { corporate, questionnaire } = usePage<{corporate: {id: string; name: string}; questionnaire: CorporateQuestionnaireBusinessInfo | null}>().props;

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Questionnaire - Business Info" />

            <CorporatesLayout corporate={corporate}>
                <Card>
                    <QuestionnaireTabNavigation corporateId={corporate.id} currentTab="business-info" />

                    <CardContent>
                        {questionnaire ? (
                            <DescriptionList>
                                {businessDetailsFields.map((group, index) =>
                                    renderFieldGroup({
                                        questionnaire,
                                        group,
                                        showSeparator: index < businessDetailsFields.length - 1,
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
