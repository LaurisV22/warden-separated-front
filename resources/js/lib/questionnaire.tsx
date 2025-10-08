import { Fragment } from 'react';
import { DescriptionDetails, DescriptionTerm } from '@/components/DescriptionList';
import { Separator } from '@/components/ui/separator';
import type { QuestionnaireField } from '@/types';

export function formatAsList(items: string | number | boolean | string[]): React.JSX.Element {
    return (
        <ul className="list-inside list-disc">
            {(items as string[]).map((item, index) => (
                <li key={index}>{item}</li>
            ))}
        </ul>
    );
}

type RenderFieldOptions<T> = {
    questionnaire: T | null;
    field: QuestionnaireField<T>;
};

export function renderField<T>({ questionnaire, field }: RenderFieldOptions<T>): React.JSX.Element | null {
    let displayValue: string | React.JSX.Element | undefined;

    if (field.value) {
        displayValue = field.value;
    } else if (questionnaire) {
        const value = questionnaire[field.key as keyof T];

        if (value === null || value === undefined) {
            return null;
        }

        displayValue = field.formatter
            ? field.formatter(value as string | number | boolean | string[])
            : String(value);
    }

    if (!displayValue) {
        return null;
    }

    return (
        <Fragment key={String(field.key)}>
            <DescriptionTerm>{field.label}</DescriptionTerm>
            <DescriptionDetails>{displayValue}</DescriptionDetails>
        </Fragment>
    );
}

type RenderFieldGroupOptions<T> = {
    questionnaire: T | null;
    group: QuestionnaireField<T>[];
    showSeparator?: boolean;
};

export function renderFieldGroup<T>({
    questionnaire,
    group,
    showSeparator = false,
}: RenderFieldGroupOptions<T>): React.JSX.Element | null {
    const fields = group
        .map((field) => renderField({ questionnaire, field }))
        .filter(Boolean);

    if (fields.length === 0) {
        return null;
    }

    return (
        <>
            {fields}
            {showSeparator && <Separator className="my-4 sm:col-span-2" />}
        </>
    );
}
