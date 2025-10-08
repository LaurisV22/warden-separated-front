import TextLink from '@/components/TextLink';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/Input';
import { ErrorMessage, Field, FieldGroup, Label } from '@/components/Fieldset';
import AuthLayout from '@/Layouts/AuthLayout';
import { Form, Head } from '@inertiajs/react';
import { LoaderCircle } from 'lucide-react';

import { store } from '@/actions/App/Http/Controllers/Auth/AuthenticatedSessionController';
import { create as passwordReset } from '@/actions/App/Http/Controllers/Auth/PasswordResetLinkController';
import { create as register } from '@/actions/App/Http/Controllers/Auth/RegisteredUserController';

interface LoginProps {
    status?: string;
    canResetPassword: boolean;
}

export default function Login({ status, canResetPassword }: LoginProps) {
    return (
        <AuthLayout title="Log in to your account" description="Enter your email and password below to log in">
            <Head title="Log in" />

            {status && <div className="mb-6 text-center text-sm font-semibold text-success-600">{status}</div>}

            <Form method="post" action={store.url()} onSubmitComplete={(form) => form.reset('password')}>
                {({ processing, errors }) => (
                    <FieldGroup>
                        <Field>
                            <Label htmlFor="email">Email address</Label>
                            <Input
                                id="email"
                                type="email"
                                name="email"
                                autoFocus
                                tabIndex={1}
                                autoComplete="email"
                                placeholder="email@example.com"
                                invalid={!!errors.email}
                            />
                            <ErrorMessage message={errors.email} />
                        </Field>

                        <Field>
                            <div className="flex items-center">
                                <Label htmlFor="password">Password</Label>
                                {canResetPassword && (
                                    <TextLink href={passwordReset()} className="ml-auto" tabIndex={5}>
                                        Forgot password?
                                    </TextLink>
                                )}
                            </div>
                            <Input
                                id="password"
                                type="password"
                                name="password"
                                tabIndex={2}
                                autoComplete="current-password"
                                placeholder="Password"
                                invalid={!!errors.password}
                            />
                            <ErrorMessage message={errors.password} />
                        </Field>

                        <div className="flex items-center space-x-3">
                            <Checkbox id="remember" name="remember" tabIndex={3} />
                            <Label htmlFor="remember">Remember me</Label>
                        </div>

                        <Button type="submit" className="w-full" tabIndex={4} disabled={processing}>
                            {processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                            Log in
                        </Button>

                        <div className="text-center text-sm text-muted-foreground">
                            <span>Don't have an account?</span>
                            <TextLink href={register()} className="justify-self-center" tabIndex={5}>
                                Sign up
                            </TextLink>
                        </div>
                    </FieldGroup>
                )}
            </Form>
        </AuthLayout>
    );
}
