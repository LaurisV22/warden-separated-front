import { Button } from '@/components/ui/button';
import { Input } from '@/components/Input';
import { ErrorMessage, Field, FieldGroup, Label } from '@/components/Fieldset';
import AuthLayout from '@/Layouts/AuthLayout';
import { Form, Head } from '@inertiajs/react';
import { LoaderCircle } from 'lucide-react';

import { store } from '@/actions/App/Http/Controllers/Auth/ConfirmablePasswordController';

export default function ConfirmPassword() {
    return (
        <AuthLayout
            title="Confirm your password"
            description="This is a secure area of the application. Please confirm your password before continuing."
        >
            <Head title="Confirm password" />

            <Form method="post" action={store.url()} onSubmitComplete={(form) => form.reset('password')}>
                {({ processing, errors }) => (
                    <FieldGroup>
                        <Field>
                            <Label htmlFor="password">Password</Label>
                            <Input
                                id="password"
                                type="password"
                                name="password"
                                placeholder="Password"
                                autoComplete="current-password"
                                autoFocus
                                invalid={!!errors.password}
                            />
                            <ErrorMessage message={errors.password} />
                        </Field>

                        <Button type="submit" className="w-full" disabled={processing}>
                            {processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                            Confirm password
                        </Button>
                    </FieldGroup>
                )}
            </Form>
        </AuthLayout>
    );
}
