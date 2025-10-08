import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem, QuestionnaireField, IndividualQuestionnaire } from '@/types';
import { Head, usePage } from '@inertiajs/react';
import { Card, CardContent } from '@/components/Card';
import { DescriptionList } from '@/components/DescriptionList';
import { Separator } from '@/components/ui/separator';
import IndividualsLayout from '@/Layouts/Individuals/Layout';
import { renderField } from '@/lib/questionnaire';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Individuals',
        href: '/individuals',
    },
    {
        title: 'Questionnaire',
        href: '',
    },
];

const questionnaireFields: QuestionnaireField<IndividualQuestionnaire>[] = [
    { key: 'gender', label: 'Gender', formatter: (gender) => String(gender).charAt(0).toUpperCase() + String(gender).slice(1) },
    { key: 'date_of_birth', label: 'Date of birth', formatter: (date) => new Date(String(date)).toLocaleDateString() },
    { key: 'marital_status', label: 'Marital status', formatter: (marital_status) => String(marital_status).charAt(0).toUpperCase() + String(marital_status).slice(1) },
    { key: 'nationality', label: 'Nationality' },
    { key: 'country', label: 'Country of residence' },
    { key: 'state', label: 'State' },
    { key: 'city', label: 'Town' },
    { key: 'address_line_1', label: 'Street' },
    { key: 'address_line_2', label: 'Address Line 2' },
    { key: 'postcode', label: 'ZIP code' },
];

export default function Index() {
    const { individual, questionnaire } = usePage<{questionnaire: IndividualQuestionnaire | null}>().props;

    const answersFields: QuestionnaireField<IndividualQuestionnaire>[] = questionnaire?.answers
        ? Object.entries(questionnaire.answers).map(([key, answer]) => ({
            key,
            label: answer.label,
            value: answer.value ?? 'N/A',
        }))
        : [];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Questionnaire" />

            <IndividualsLayout individual={individual}>
                <Card>
                    <CardContent>
                        {questionnaire ? (
                            <DescriptionList>
                                {questionnaireFields.map((field) => renderField({ questionnaire, field }))}

                                {answersFields.length > 0 && (
                                    <>
                                        <Separator className="my-4 sm:col-span-2" />
                                        {answersFields.map((field) => renderField({ questionnaire, field }))}
                                    </>
                                )}
                            </DescriptionList>
                        ) : (
                            <div className="py-8 text-center">
                                No questionnaire information available.
                            </div>
                        )}
                    </CardContent>
                </Card>
            </IndividualsLayout>
        </AppLayout>
    );
}
