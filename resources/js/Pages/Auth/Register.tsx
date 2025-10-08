import { Form, Head } from '@inertiajs/react';
import { LoaderCircle } from 'lucide-react';

import TextLink from '@/components/TextLink';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/Input';
import { ErrorMessage, Field, FieldGroup, Label } from '@/components/Fieldset';
import AuthLayout from '@/Layouts/AuthLayout';

import { create as login } from '@/actions/App/Http/Controllers/Auth/AuthenticatedSessionController';
import { store } from '@/actions/App/Http/Controllers/Auth/RegisteredUserController';

export default function Register() {
    return (
        <AuthLayout title="Create an account" description="Enter your details below to create your account">
            <Head title="Register" />

            <Form
                method="post"
                action={store.url()}
                onSubmitComplete={(form) => form.reset('password', 'password_confirmation')}
                disableWhileProcessing
            >
                {({ processing, errors }) => (
                    <FieldGroup>
                        <Field>
                            <Label htmlFor="name">Name</Label>
                            <Input
                                id="name"
                                type="text"
                                autoFocus
                                tabIndex={1}
                                autoComplete="name"
                                name="name"
                                placeholder="Full name"
                                invalid={!!errors.name}
                            />
                            <ErrorMessage message={errors.name} />
                        </Field>

                        <Field>
                            <Label htmlFor="email">Email address</Label>
                            <Input
                                id="email"
                                type="email"
                                tabIndex={2}
                                autoComplete="email"
                                name="email"
                                placeholder="email@example.com"
                                invalid={!!errors.email}
                            />
                            <ErrorMessage message={errors.email} />
                        </Field>

                        <Field>
                            <Label htmlFor="password">Password</Label>
                            <Input
                                id="password"
                                type="password"
                                tabIndex={3}
                                autoComplete="new-password"
                                name="password"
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
                                tabIndex={4}
                                autoComplete="new-password"
                                name="password_confirmation"
                                placeholder="Confirm password"
                                invalid={!!errors.password_confirmation}
                            />
                            <ErrorMessage message={errors.password_confirmation} />
                        </Field>

                        <Button type="submit" className="w-full" tabIndex={5}>
                            {processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                            Create account
                        </Button>

                        <div className="text-center text-sm text-muted-foreground">
                            <span>Already have an account?</span>
                            <TextLink href={login()} className="justify-self-center" tabIndex={6}>
                                Log in
                            </TextLink>
                        </div>
                    </FieldGroup>
                )}
            </Form>
        </AuthLayout>
    );
}
