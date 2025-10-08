import Heading from '@/components/Heading';
import { type PropsWithChildren } from 'react';
import { SubpagesList, SubpagesTrigger } from '@/components/SubpagesList';

export default function SettingsLayout({ children }: PropsWithChildren) {
    // When server-side rendering, we only render the layout on the client...
    if (typeof window === 'undefined') {
        return null;
    }

    return (
        <>
            <Heading title="Settings" description="Manage your profile and account settings" />

            <div className="flex h-full flex-1 flex-col gap-4 lg:gap-8">
                <SubpagesList>
                    <SubpagesTrigger href="/settings/profile">Profile</SubpagesTrigger>
                    <SubpagesTrigger href="/settings/password">Password</SubpagesTrigger>
                </SubpagesList>

                {children}
            </div>
        </>
    );
}
