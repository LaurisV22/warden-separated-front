import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem, BankAccount, BankTransaction } from '@/types';
import { Head, usePage } from '@inertiajs/react';
import { Card, CardContent } from '@/components/Card';
import { DescriptionDetails, DescriptionList, DescriptionTerm } from '@/components/DescriptionList';
import { Separator } from '@/components/ui/separator';
import React, { Fragment } from 'react';
import IndividualsLayout from '@/Layouts/Individuals/Layout';
import { format } from 'date-fns';
import TextLink from '@/components/TextLink';
import { ArrowLeftIcon } from 'lucide-react';

export default function Transaction() {
    const { individual, account, transaction } = usePage<{
        account: BankAccount;
        transaction: BankTransaction;
    }>().props;

    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'Individuals',
            href: '/individuals',
        },
        {
            title: 'Accounts',
            href: `/individuals/${individual.id}/accounts`,
        },
        {
            title: account.bank_name,
            href: `/individuals/${individual.id}/bank-accounts/${account.id}`,
        },
        {
            title: `Transaction ${transaction.transaction_id}`,
            href: '',
        },
    ];

    const transactionFields = [
        { key: 'transaction_id', label: 'Transaction ID' },
        { key: 'status', label: 'Status', formatter: (status: string) => status.charAt(0).toUpperCase() + status.slice(1) },
        { key: 'type', label: 'Type', formatter: (type: string) => type.charAt(0).toUpperCase() + type.slice(1) },
        { key: 'amount', label: 'Amount', formatter: (amount: string) => `${parseFloat(amount).toLocaleString()} ${transaction.currency}` },
        { key: 'fee', label: 'Fee', formatter: (fee: string) => fee ? `${parseFloat(fee).toLocaleString()} ${transaction.currency}` : 'N/A' },
        { key: 'balance_after', label: 'Balance After', formatter: (balance: string) => `${parseFloat(balance).toLocaleString()} ${transaction.currency}` },
        { key: 'transaction_date', label: 'Transaction Date', formatter: (date: string) => format(new Date(date), 'dd.MM.yyyy, HH:mm:ss') },
        { key: 'reference_number', label: 'Reference Number' },
        { key: 'description', label: 'Description' },
    ];

    const senderFields = [
        { key: 'sender_name', label: 'Sender Name' },
        { key: 'sender_account', label: 'Sender Account' },
        { key: 'sender_bank', label: 'Sender Bank' },
    ];

    const recipientFields = [
        { key: 'recipient_name', label: 'Recipient Name' },
        { key: 'recipient_account', label: 'Recipient Account' },
        { key: 'recipient_bank', label: 'Recipient Bank' },
    ];

    const renderField = (field: { key: keyof BankTransaction; label: string; formatter?: (value: string) => string }) => {
        const value = transaction[field.key] as string;
        if (!value) return null;

        const displayValue = field.formatter ? field.formatter(value) : value;

        return (
            <Fragment key={field.key}>
                <DescriptionTerm>{field.label}</DescriptionTerm>
                <DescriptionDetails className={field.key === 'transaction_id' || field.key.includes('account') ? 'break-all' : ''}>
                    {displayValue}
                </DescriptionDetails>
            </Fragment>
        );
    };

    const hasSenderInfo = transaction.sender_name || transaction.sender_account || transaction.sender_bank;
    const hasRecipientInfo = transaction.recipient_name || transaction.recipient_account || transaction.recipient_bank;
    const hasMetadata = transaction.metadata && Object.keys(transaction.metadata).length > 0;

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Transaction ${transaction.transaction_id}`} />

            <IndividualsLayout individual={individual}>
                <div className="flex">
                    <TextLink href={`/individuals/${individual.id}/bank-accounts/${account.id}`} className="inline-flex">
                        <ArrowLeftIcon className="size-5" />
                        Back
                    </TextLink>
                </div>

                <Card>
                    <CardContent>
                        <DescriptionList>
                            {transactionFields.map(renderField)}

                            {hasSenderInfo && (
                                <>
                                    <Separator className="my-4 sm:col-span-2" />
                                    <DescriptionTerm className="sm:col-span-2 text-base font-semibold text-foreground">Sender Information</DescriptionTerm>
                                    {senderFields.map(renderField)}
                                </>
                            )}

                            {hasRecipientInfo && (
                                <>
                                    <Separator className="my-4 sm:col-span-2" />
                                    <DescriptionTerm className="sm:col-span-2 text-base font-semibold text-foreground">Recipient Information</DescriptionTerm>
                                    {recipientFields.map(renderField)}
                                </>
                            )}

                            {hasMetadata && (
                                <>
                                    <Separator className="my-4 sm:col-span-2" />
                                    <DescriptionTerm className="sm:col-span-2 text-base font-semibold text-foreground">Additional Information</DescriptionTerm>
                                    {Object.entries(transaction.metadata).map(([key, value]) => (
                                        <Fragment key={key}>
                                            <DescriptionTerm>{key.charAt(0).toUpperCase() + key.slice(1).replace(/_/g, ' ')}</DescriptionTerm>
                                            <DescriptionDetails>{String(value ?? 'N/A')}</DescriptionDetails>
                                        </Fragment>
                                    ))}
                                </>
                            )}
                        </DescriptionList>
                    </CardContent>
                </Card>
            </IndividualsLayout>
        </AppLayout>
    );
}
