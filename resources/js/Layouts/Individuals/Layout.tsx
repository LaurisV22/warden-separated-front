import Heading from '@/components/Heading';
import { type PropsWithChildren } from 'react';
import { Fragment } from 'react';
import { SubpagesList, SubpagesTrigger } from '@/components/SubpagesList';
import { usePage } from '@inertiajs/react';

export default function IndividualsLayout({ children, individual }: PropsWithChildren) {
    const { url } = usePage();

    return (
        <Fragment>
            <Heading title={individual.name} metadataItems={[individual.username, individual.email, individual.customer_id].filter(Boolean)} />

            <div className="flex h-full flex-1 flex-col gap-4 lg:gap-8">
                <SubpagesList>
                    <SubpagesTrigger href={`/individuals/${individual.id}/customer-status`}>Customer Status</SubpagesTrigger>
                    <SubpagesTrigger href={`/individuals/${individual.id}/questionnaire`}>Questionnaire</SubpagesTrigger>
                    <SubpagesTrigger
                        href={`/individuals/${individual.id}/accounts`}
                        isActive={url.includes('/accounts') || url.includes('/bank-accounts/') || url.includes('/blockchain-wallets/')}
                    >
                        Transactions
                    </SubpagesTrigger>
                    <SubpagesTrigger
                        href={url.includes('/history') ? `/individuals/${individual.id}/history` : `/individuals/${individual.id}/sessions`}
                    >
                        Sessions & History
                    </SubpagesTrigger>
                </SubpagesList>

                {children}
            </div>
        </Fragment>
    );
}
