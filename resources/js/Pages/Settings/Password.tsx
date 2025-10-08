import AppLayout from '@/Layouts/AppLayout';
import SettingsLayout from '@/Layouts/Settings/Layout';
import { type BreadcrumbItem } from '@/types';
import { Transition } from '@headlessui/react';
import { Head, useForm } from '@inertiajs/react';
import { FormEventHandler, useRef } from 'react';

import { Button } from '@/components/ui/button';
import { Input } from '@/components/Input';
import { ErrorMessage, Field, FieldGroup, Label } from '@/components/Fieldset';

import { update } from '@/actions/App/Http/Controllers/Settings/PasswordController';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/Card';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Password settings',
        href: '/settings/password',
    },
];

export default function Password() {
    const passwordInput = useRef<HTMLInputElement>(null);
    const currentPasswordInput = useRef<HTMLInputElement>(null);

    const { data, setData, errors, put, reset, processing, recentlySuccessful } = useForm({
        current_password: '',
        password: '',
        password_confirmation: '',
    });

    const updatePassword: FormEventHandler = (e) => {
        e.preventDefault();

        put(update.url(), {
            preserveScroll: true,
            onSuccess: () => reset(),
            onError: (errors) => {
                if (errors.password) {
                    reset('password', 'password_confirmation');
                    passwordInput.current?.focus();
                }

                if (errors.current_password) {
                    reset('current_password');
                    currentPasswordInput.current?.focus();
                }
            },
        });
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Password settings" />

            <SettingsLayout>
                <div className="flex flex-col gap-4 lg:gap-8">
                    <Card>
                        <CardHeader>
                            <CardTitle className="text-xl lg:text-2xl">Update password</CardTitle>
                            <CardDescription>Ensure your account is using a long, random password to stay secure</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <form method="POST" onSubmit={updatePassword}>
                                <FieldGroup>
                                    <Field>
                                        <Label htmlFor="current_password">Current password</Label>
                                        <Input
                                            id="current_password"
                                            ref={currentPasswordInput}
                                            value={data.current_password}
                                            onChange={(e) => setData('current_password', e.target.value)}
                                            type="password"
                                            autoComplete="current-password"
                                            placeholder="Current password"
                                            invalid={!!errors.current_password}
                                        />
                                        <ErrorMessage message={errors.current_password} />
                                    </Field>

                                    <Field>
                                        <Label htmlFor="password">New password</Label>
                                        <Input
                                            id="password"
                                            ref={passwordInput}
                                            value={data.password}
                                            onChange={(e) => setData('password', e.target.value)}
                                            type="password"
                                            autoComplete="new-password"
                                            placeholder="New password"
                                            invalid={!!errors.password}
                                        />
                                        <ErrorMessage message={errors.password} />
                                    </Field>

                                    <Field>
                                        <Label htmlFor="password_confirmation">Confirm password</Label>
                                        <Input
                                            id="password_confirmation"
                                            value={data.password_confirmation}
                                            onChange={(e) => setData('password_confirmation', e.target.value)}
                                            type="password"
                                            autoComplete="new-password"
                                            placeholder="Confirm password"
                                            invalid={!!errors.password_confirmation}
                                        />
                                        <ErrorMessage message={errors.password_confirmation} />
                                    </Field>

                                    <div className="flex items-center justify-end gap-4">
                                        <Button disabled={processing}>Save password</Button>

                                        <Transition
                                            show={recentlySuccessful}
                                            enter="transition ease-in-out"
                                            enterFrom="opacity-0"
                                            leave="transition ease-in-out"
                                            leaveTo="opacity-0"
                                        >
                                            <p className="text-sm text-neutral-600">Saved</p>
                                        </Transition>
                                    </div>
                                </FieldGroup>
                            </form>
                        </CardContent>
                    </Card>
                </div>
            </SettingsLayout>
        </AppLayout>
    );
}
