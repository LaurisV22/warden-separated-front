import { Badge } from '@/components/ui/badge';
import { DescriptionDetails, DescriptionList, DescriptionTerm } from '@/components/DescriptionList';
import { Card, CardDescription, CardHeader, CardTitle } from '@/components/Card';
import { Fragment } from 'react';
import type { PersonDetailCardProps, PersonDetailField } from '@/types';

export function PersonDetailCard({ person, fields }: PersonDetailCardProps) {
    const renderField = (field: PersonDetailField) => {
        const value = person[field.key];
        if (value === null || value === undefined) {
            return null;
        }

        const displayValue = field.formatter ? field.formatter(value as string | number | boolean) : String(value);

        return (
            <Fragment key={field.key}>
                <DescriptionTerm>{field.label}</DescriptionTerm>
                <DescriptionDetails>{displayValue}</DescriptionDetails>
            </Fragment>
        );
    };

    return (
        <Card className="flex flex-col justify-between">
            <CardHeader className="gap-4">
                {person.ownership_percentage !== undefined && (
                    <Badge size="lg">
                        {person.ownership_percentage}% ownership
                    </Badge>
                )}
                <CardTitle>{person.name}</CardTitle>
                <CardDescription>
                    <DescriptionList>
                        {fields.map(renderField).filter(Boolean)}
                    </DescriptionList>
                </CardDescription>
            </CardHeader>
        </Card>
    );
}
