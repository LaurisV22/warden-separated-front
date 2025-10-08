import Heading from '@/components/Heading';
import { type PropsWithChildren } from 'react';
import { Fragment } from 'react';
import { SubpagesList, SubpagesTrigger } from '@/components/SubpagesList';
import { usePage } from '@inertiajs/react';

export default function CorporatesLayout({ children, corporate }: PropsWithChildren) {
    const { url } = usePage();

    return (
        <Fragment>
            <Heading title={corporate.name} metadataItems={[corporate.registration_number, corporate.email, corporate.customer_id].filter(Boolean)} />

            <div className="flex h-full flex-1 flex-col gap-4 lg:gap-8">
                <SubpagesList>
                    <SubpagesTrigger href={`/corporates/${corporate.id}/customer-status`}>Customer Status</SubpagesTrigger>
                    <SubpagesTrigger href={`/corporates/${corporate.id}/questionnaire`}>Questionnaire</SubpagesTrigger>
                    <SubpagesTrigger
                        href={`/corporates/${corporate.id}/accounts`}
                        isActive={url.includes('/accounts') || url.includes('/bank-accounts/') || url.includes('/blockchain-wallets/')}
                    >
                        Transactions
                    </SubpagesTrigger>
                    <SubpagesTrigger
                        href={url.includes('/history') ? `/corporates/${corporate.id}/history` : `/corporates/${corporate.id}/sessions`}
                    >
                        Sessions & History
                    </SubpagesTrigger>
                </SubpagesList>

                {children}
            </div>
        </Fragment>
    );
}
