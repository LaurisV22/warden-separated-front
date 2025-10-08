import { Form, Head } from '@inertiajs/react';
import { LoaderCircle } from 'lucide-react';

import TextLink from '@/components/TextLink';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/Input';
import { ErrorMessage, Field, FieldGroup, Label } from '@/components/Fieldset';
import AuthLayout from '@/Layouts/AuthLayout';

import { create as login } from '@/actions/App/Http/Controllers/Auth/AuthenticatedSessionController';
import { store } from '@/actions/App/Http/Controllers/Auth/PasswordResetLinkController';

export default function ForgotPassword({ status }: { status?: string }) {
    return (
        <AuthLayout title="Forgot password" description="Enter your email to receive a password reset link">
            <Head title="Forgot password" />

            {status && <div className="mb-6 text-center text-sm font-semibold text-success-600">{status}</div>}

            <Form method="post" action={store.url()}>
                {({ processing, errors }) => (
                    <FieldGroup>
                        <Field>
                            <Label htmlFor="email">Email address</Label>
                            <Input
                                id="email"
                                type="email"
                                name="email"
                                autoComplete="off"
                                autoFocus
                                placeholder="email@example.com"
                                invalid={!!errors.email}
                            />
                            <ErrorMessage message={errors.email} />
                        </Field>

                        <Button type="submit" className="w-full" disabled={processing}>
                            {processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                            Email password reset link
                        </Button>

                        <div className="space-x-1 text-center text-sm text-muted-foreground">
                            <span>Or, return to</span>
                            <TextLink href={login()} className="justify-self-center">
                                Log in
                            </TextLink>
                        </div>
                    </FieldGroup>
                )}
            </Form>
        </AuthLayout>
    );
}
