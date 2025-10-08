import type { BankAccount } from '@/types';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/Card';
import { DescriptionDetails, DescriptionList, DescriptionTerm } from '@/components/DescriptionList';

interface BankAccountDetailsProps {
    account: BankAccount;
}

export function BankAccountDetails({ account }: BankAccountDetailsProps) {
    return (
        <Card>
            <CardHeader>
                <CardTitle>Account Details</CardTitle>
            </CardHeader>
            <CardContent>
                <DescriptionList>
                    <DescriptionTerm>Bank Name</DescriptionTerm>
                    <DescriptionDetails>{account.bank_name}</DescriptionDetails>

                    <DescriptionTerm>Account Number</DescriptionTerm>
                    <DescriptionDetails>{account.account_number}</DescriptionDetails>

                    {account.iban && (
                        <>
                            <DescriptionTerm>IBAN</DescriptionTerm>
                            <DescriptionDetails>{account.iban}</DescriptionDetails>
                        </>
                    )}

                    <DescriptionTerm>Account Type</DescriptionTerm>
                    <DescriptionDetails>{account.account_type}</DescriptionDetails>

                    <DescriptionTerm>Currency</DescriptionTerm>
                    <DescriptionDetails>{account.currency}</DescriptionDetails>
                </DescriptionList>
            </CardContent>
        </Card>
    );
}
