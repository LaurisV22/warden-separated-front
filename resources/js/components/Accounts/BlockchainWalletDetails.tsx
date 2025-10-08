import type { BlockchainWallet } from '@/types';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/Card';
import { DescriptionDetails, DescriptionList, DescriptionTerm } from '@/components/DescriptionList';

interface BlockchainWalletDetailsProps {
    wallet: BlockchainWallet;
}

export function BlockchainWalletDetails({ wallet }: BlockchainWalletDetailsProps) {
    return (
        <Card>
            <CardHeader>
                <CardTitle>Wallet Details</CardTitle>
            </CardHeader>
            <CardContent>
                <DescriptionList>
                    <DescriptionTerm>Network</DescriptionTerm>
                    <DescriptionDetails>{wallet.network}</DescriptionDetails>

                    <DescriptionTerm>Wallet Address</DescriptionTerm>
                    <DescriptionDetails className="break-all">{wallet.wallet_address}</DescriptionDetails>

                    {wallet.currency && (
                        <>
                            <DescriptionTerm>Currency</DescriptionTerm>
                            <DescriptionDetails>{wallet.currency}</DescriptionDetails>
                        </>
                    )}
                </DescriptionList>
            </CardContent>
        </Card>
    );
}
