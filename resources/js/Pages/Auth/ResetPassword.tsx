import { Form, Head } from '@inertiajs/react';
import { LoaderCircle } from 'lucide-react';

import { Button } from '@/components/ui/button';
import { Input } from '@/components/Input';
import { ErrorMessage, Field, FieldGroup, Label } from '@/components/Fieldset';
import AuthLayout from '@/Layouts/AuthLayout';

import { store } from '@/actions/App/Http/Controllers/Auth/NewPasswordController';

interface ResetPasswordProps {
    token: string;
    email: string;
}

export default function ResetPassword({ token, email }: ResetPasswordProps) {
    return (
        <AuthLayout title="Reset password" description="Please enter your new password below">
            <Head title="Reset password" />

            <Form
                method="post"
                action={store.url()}
                transform={(data) => ({ ...data, token, email })}
                onSubmitComplete={(form) => form.reset('password', 'password_confirmation')}
            >
                {({ processing, errors }) => (
                    <FieldGroup>
                        <Field>
                            <Label htmlFor="email">Email</Label>
                            <Input
                                id="email"
                                type="email"
                                name="email"
                                autoComplete="email"
                                value={email}
                                readOnly
                                invalid={!!errors.email}
                            />
                            <ErrorMessage message={errors.email} />
                        </Field>

                        <Field>
                            <Label htmlFor="password">Password</Label>
                            <Input
                                id="password"
                                type="password"
                                name="password"
                                autoComplete="new-password"
                                autoFocus
                                placeholder="Password"
                                invalid={!!errors.password}
                            />
                            <ErrorMessage message={errors.password} />
                        </Field>

                        <Field>
                            <Label htmlFor="password_confirmation">Confirm password</Label>
                            <Input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                autoComplete="new-password"
                                placeholder="Confirm password"
                                invalid={!!errors.password_confirmation}
                            />
                            <ErrorMessage message={errors.password_confirmation} />
                        </Field>

                        <Button type="submit" className="w-full" disabled={processing}>
                            {processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                            Reset password
                        </Button>
                    </FieldGroup>
                )}
            </Form>
        </AuthLayout>
    );
}
