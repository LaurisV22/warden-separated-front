import AppLayout from '@/Layouts/AppLayout';
import type { BreadcrumbItem, BlockchainWallet, BlockchainTransaction } from '@/types';
import { Head, usePage } from '@inertiajs/react';
import { Card, CardContent } from '@/components/Card';
import { DescriptionDetails, DescriptionList, DescriptionTerm } from '@/components/DescriptionList';
import { Separator } from '@/components/ui/separator';
import { Fragment } from 'react';
import IndividualsLayout from '@/Layouts/Individuals/Layout';
import { format } from 'date-fns';
import { ArrowLeftIcon } from 'lucide-react';
import TextLink from '@/components/TextLink';

export default function Transaction() {
    const { individual, wallet, transaction } = usePage<{
        wallet: BlockchainWallet;
        transaction: BlockchainTransaction;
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
            title: `${wallet.network} Wallet`,
            href: `/individuals/${individual.id}/blockchain-wallets/${wallet.id}`,
        },
        {
            title: `Transaction ${transaction.tx_hash.slice(0, 10)}...`,
            href: '',
        },
    ];

    const transactionFields = [
        { key: 'tx_hash', label: 'Transaction Hash' },
        { key: 'block_number', label: 'Block Number' },
        { key: 'status', label: 'Status', formatter: (status: string) => status.charAt(0).toUpperCase() + status.slice(1) },
        { key: 'type', label: 'Type', formatter: (type: string) => type.charAt(0).toUpperCase() + type.slice(1) },
        { key: 'amount', label: 'Amount', formatter: (amount: string) => `${parseFloat(amount)} ${transaction.currency}` },
        { key: 'gas_fee', label: 'Gas Fee', formatter: (fee: string) => fee && parseFloat(fee) > 0 ? `${parseFloat(fee)} ${transaction.currency}` : 'N/A' },
        { key: 'balance_after', label: 'Balance After', formatter: (balance: string) => `${parseFloat(balance)} ${transaction.currency}` },
        { key: 'confirmations', label: 'Confirmations' },
        { key: 'transaction_date', label: 'Transaction Date', formatter: (date: string) => format(new Date(date), 'dd.MM.yyyy, HH:mm:ss') },
    ];

    const addressFields = [
        { key: 'from_address', label: 'From Address' },
        { key: 'to_address', label: 'To Address' },
        { key: 'network', label: 'Network' },
    ];

    const renderField = (field: { key: keyof BlockchainTransaction; label: string; formatter?: (value: string | number) => string }) => {
        const value = transaction[field.key];
        if (value === null || value === undefined || value === '') return null;

        const displayValue = field.formatter ? field.formatter(value as string | number) : String(value);

        return (
            <Fragment key={field.key}>
                <DescriptionTerm>{field.label}</DescriptionTerm>
                <DescriptionDetails className={field.key.includes('hash') || field.key.includes('address') ? 'break-all' : ''}>
                    {displayValue}
                </DescriptionDetails>
            </Fragment>
        );
    };

    const hasMetadata = transaction.metadata && Object.keys(transaction.metadata).length > 0;

    const getConfirmationStatus = (confirmations: number) => {
        if (confirmations >= 6) return 'text-success-600';
        if (confirmations >= 1) return 'text-warning-600';

        return 'text-error-600';
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Transaction ${transaction.tx_hash.slice(0, 10)}...`} />

            <IndividualsLayout individual={individual}>
                <div className="flex">
                    <TextLink href={`/individuals/${individual.id}/blockchain-wallets/${wallet.id}`} className="inline-flex">
                        <ArrowLeftIcon className="size-5" />
                        Back
                    </TextLink>
                </div>

                <Card>
                    <CardContent>
                        <DescriptionList>
                            {transactionFields.map(field => {
                                if (field.key === 'confirmations') {
                                    return (
                                        <Fragment key={field.key}>
                                            <DescriptionTerm>{field.label}</DescriptionTerm>
                                            <DescriptionDetails className={getConfirmationStatus(transaction.confirmations)}>
                                                {transaction.confirmations}
                                            </DescriptionDetails>
                                        </Fragment>
                                    );
                                }

                                return renderField(field);
                            })}

                            <Separator className="my-4 sm:col-span-2" />
                            {addressFields.map(renderField)}

                            {hasMetadata && (
                                <>
                                    <Separator className="my-4 sm:col-span-2" />
                                    <DescriptionTerm className="sm:col-span-2 text-base font-semibold text-foreground">Additional Information</DescriptionTerm>
                                    {Object.entries(transaction.metadata).map(([key, value]) => (
                                        <Fragment key={key}>
                                            <DescriptionTerm>{key.charAt(0).toUpperCase() + key.slice(1).replace(/_/g, ' ')}</DescriptionTerm>
                                            <DescriptionDetails>{value ?? 'N/A'}</DescriptionDetails>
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
