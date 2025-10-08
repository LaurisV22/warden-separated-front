import { Card, CardDescription, CardHeader, CardTitle } from '@/components/Card';
import { ArrowDownIcon, ArrowDownUpIcon, ArrowUpIcon, DollarSignIcon } from 'lucide-react';
import { formatCurrency } from '@/lib/formatters';

interface AccountData {
    turnover: string;
    incoming_total: string;
    outgoing_total: string;
    balance: string;
    currency: string;
}

interface AccountStatisticsCardsProps {
    account: AccountData;
}

export function AccountStatisticsCards({ account }: AccountStatisticsCardsProps) {
    return (
        <div className="grid auto-rows-min gap-2 md:grid-cols-2 lg:grid-cols-4 lg:gap-4">
            <Card className="flex flex-col justify-between py-4">
                <ArrowDownUpIcon className="text-primary mx-4" />
                <CardHeader className="px-4">
                    <CardDescription>Turnover</CardDescription>
                    <CardTitle>{formatCurrency(account.turnover, account.currency)}</CardTitle>
                </CardHeader>
            </Card>

            <Card className="flex flex-col justify-between py-4">
                <ArrowDownIcon className="text-primary mx-4" />
                <CardHeader className="px-4">
                    <CardDescription>Incoming</CardDescription>
                    <CardTitle className="text-success-600">
                        +{formatCurrency(account.incoming_total, account.currency)}
                    </CardTitle>
                </CardHeader>
            </Card>

            <Card className="flex flex-col justify-between py-4">
                <ArrowUpIcon className="text-primary mx-4" />
                <CardHeader className="px-4">
                    <CardDescription>Outgoing</CardDescription>
                    <CardTitle className="text-error-600">
                        -{formatCurrency(account.outgoing_total, account.currency)}
                    </CardTitle>
                </CardHeader>
            </Card>

            <Card className="flex flex-col justify-between py-4">
                <DollarSignIcon className="text-primary mx-4" />
                <CardHeader className="px-4">
                    <CardDescription>Balance</CardDescription>
                    <CardTitle>{formatCurrency(account.balance, account.currency)}</CardTitle>
                </CardHeader>
            </Card>
        </div>
    );
}
