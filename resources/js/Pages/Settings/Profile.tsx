import { type BreadcrumbItem, type SharedData } from '@/types';
import { Transition } from '@headlessui/react';
import { Form, Head, Link, usePage } from '@inertiajs/react';

import { Button } from '@/components/ui/button';
import { Input } from '@/components/Input';
import { ErrorMessage, Field, FieldGroup, Label } from '@/components/Fieldset';
import AppLayout from '@/Layouts/AppLayout';
import SettingsLayout from '@/Layouts/Settings/Layout';

import { store as sendVerification } from '@/actions/App/Http/Controllers/Auth/EmailVerificationNotificationController';
import { update } from '@/actions/App/Http/Controllers/Settings/ProfileController';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/Card';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Profile settings',
        href: '/settings/profile',
    },
];

export default function Profile({ mustVerifyEmail, status }: { mustVerifyEmail: boolean; status?: string }) {
    const { auth } = usePage<SharedData>().props;

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Profile settings" />

            <SettingsLayout>
                <div className="flex flex-col gap-4 lg:gap-8">
                    <Card>
                        <CardHeader>
                            <CardTitle className="text-xl lg:text-2xl">Profile information</CardTitle>
                            <CardDescription>Update your name and email address</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <Form
                                method="patch"
                                action={update.url()}
                                options={{
                                    preserveScroll: true,
                                }}
                            >
                                {({ processing, recentlySuccessful, errors }) => (
                                    <FieldGroup>
                                        <Field>
                                            <Label htmlFor="name">Name</Label>
                                            <Input
                                                id="name"
                                                defaultValue={auth.user.name}
                                                name="name"
                                                autoComplete="name"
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
                                                defaultValue={auth.user.email}
                                                name="email"
                                                autoComplete="username"
                                                placeholder="Email address"
                                                invalid={!!errors.email}
                                            />
                                            <ErrorMessage message={errors.email} />
                                        </Field>

                                        {mustVerifyEmail && auth.user.email_verified_at === null && (
                                            <div>
                                                <p className="-mt-4 text-sm text-muted-foreground">
                                                    Your email address is unverified.{' '}
                                                    <Link
                                                        href={sendVerification()}
                                                        method="post"
                                                        as="button"
                                                        className="text-foreground underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500"
                                                    >
                                                        Click here to resend the verification email.
                                                    </Link>
                                                </p>

                                                {status === 'verification-link-sent' && (
                                                    <div className="mt-2 text-sm font-semibold text-success-600">
                                                        A new verification link has been sent to your email address.
                                                    </div>
                                                )}
                                            </div>
                                        )}

                                        <div className="flex items-center justify-end gap-4">
                                            <Button disabled={processing}>Save</Button>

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
                                )}
                            </Form>
                        </CardContent>
                    </Card>

                    {/*<DeleteUser />*/}
                </div>
            </SettingsLayout>
        </AppLayout>
    );
}
