import { Form, Head } from '@inertiajs/react';
import { LoaderCircle } from 'lucide-react';

import TextLink from '@/components/TextLink';
import { Button } from '@/components/ui/button';
import { FieldGroup } from '@/components/Fieldset';
import AuthLayout from '@/Layouts/AuthLayout';

import { destroy as logout } from '@/actions/App/Http/Controllers/Auth/AuthenticatedSessionController';
import { store } from '@/actions/App/Http/Controllers/Auth/EmailVerificationNotificationController';

export default function VerifyEmail({ status }: { status?: string }) {
    return (
        <AuthLayout title="Verify email" description="Please verify your email address by clicking on the link we just emailed to you.">
            <Head title="Email verification" />

            {status === 'verification-link-sent' && (
                <div className="mb-6 text-center text-sm font-semibold text-success-600">
                    A new verification link has been sent to the email address you provided during registration.
                </div>
            )}

            <Form method="post" action={store.url()}>
                {({ processing }) => (
                    <FieldGroup>
                        <Button type="submit" variant="secondary" className="w-full" disabled={processing}>
                            {processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                            Resend verification email
                        </Button>

                        <TextLink href={logout()} className="justify-self-center" method="post">
                            Log out
                        </TextLink>
                    </FieldGroup>
                )}
            </Form>
        </AuthLayout>
    );
}
