import { Head, useForm } from '@inertiajs/react';
import { LoaderCircle } from 'lucide-react';
import { FormEventHandler, useState } from 'react';

import InputError from '@/components/input-error';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import AuthLayout from '@/layouts/auth-layout';

export default function TwoFactorChallenge() {
    const [activeTab, setActiveTab] = useState('code');

    const { data, setData, post, processing, errors } = useForm({
        code: '',
    });

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post(route('two-factor.verify'));
    };

    return (
        <AuthLayout title="Two-Factor Authentication" description="Confirm your identity with a code from your authenticator app">
            <Head title="Two-Factor Authentication" />

            <Tabs defaultValue="code" className="w-full" onValueChange={setActiveTab}>
                <TabsList className="grid w-full grid-cols-2">
                    <TabsTrigger value="code">Authentication Code</TabsTrigger>
                    <TabsTrigger value="recovery">Recovery Code</TabsTrigger>
                </TabsList>

                <form className="mt-6 flex flex-col gap-6" onSubmit={submit}>
                    <TabsContent value="code">
                        <div className="grid gap-2">
                            <Label htmlFor="code">Authentication code</Label>
                            <Input
                                id="code"
                                type="text"
                                required={activeTab === 'code'}
                                autoFocus
                                tabIndex={1}
                                inputMode="numeric"
                                pattern="[0-9]*"
                                maxLength={6}
                                value={data.code}
                                onChange={(e) => setData('code', e.target.value)}
                                placeholder="123456"
                            />
                            <p className="text-muted-foreground text-sm">Please enter the code from your authenticator app.</p>
                            <InputError message={errors.code} />
                        </div>
                    </TabsContent>

                    <TabsContent value="recovery">
                        <div className="grid gap-2">
                            <Label htmlFor="recovery-code">Recovery code</Label>
                            <Input
                                id="recovery-code"
                                type="text"
                                required={activeTab === 'recovery'}
                                tabIndex={1}
                                value={data.code}
                                onChange={(e) => setData('code', e.target.value)}
                                placeholder="Enter your recovery code"
                            />
                            <p className="text-muted-foreground text-sm">Please enter one of your recovery codes.</p>
                            <InputError message={errors.code} />
                        </div>
                    </TabsContent>

                    <Button type="submit" className="mt-4 w-full" tabIndex={2} disabled={processing}>
                        {processing && <LoaderCircle className="mr-2 h-4 w-4 animate-spin" />}
                        Verify
                    </Button>
                </form>
            </Tabs>

            <div className="text-muted-foreground mt-4 text-center text-sm">
                <TextLink href={route('logout')} method="post" as="button" tabIndex={3}>
                    Sign out
                </TextLink>
            </div>
        </AuthLayout>
    );
}
