import { Head, useForm } from '@inertiajs/react';
import { LoaderCircle } from 'lucide-react';
import { FormEventHandler } from 'react';

import InputError from '@/components/input-error';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthLayout from '@/layouts/auth-layout';

interface TwoFactorSetupProps {
    qrCode: string;
    uri: string;
    string: string;
}

export default function TwoFactorSetup({ qrCode, uri, string }: TwoFactorSetupProps) {
    const { data, setData, post, processing, errors } = useForm({
        code: '',
    });

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post(route('two-factor.confirm'));
    };

    return (
        <AuthLayout
            title="Two-Factor Authentication Setup"
            description="Scan the QR code with your authenticator app and enter the verification code"
        >
            <Head title="Two-Factor Setup" />

            <form className="flex flex-col gap-6" onSubmit={submit}>
                <div className="grid gap-6">
                    <div className="flex flex-col items-center gap-4">
                        <p className="text-muted-foreground text-center text-sm">
                            Scan the QR code below with your authenticator app (like Google Authenticator or Authy)
                        </p>

                        <div className="mb-2 rounded-lg bg-white p-4" dangerouslySetInnerHTML={{ __html: qrCode }} />

                        <div className="text-muted-foreground text-center text-sm">
                            If you can't scan the QR code, use this code instead:
                            <div className="bg-muted mt-1 rounded p-2 font-mono text-xs break-all">{string}</div>
                        </div>
                    </div>

                    <div className="grid gap-2">
                        <Label htmlFor="code">Verification code</Label>
                        <Input
                            id="code"
                            type="text"
                            required
                            autoFocus
                            tabIndex={1}
                            inputMode="numeric"
                            pattern="[0-9]*"
                            maxLength={6}
                            value={data.code}
                            onChange={(e) => setData('code', e.target.value)}
                            placeholder="123456"
                        />
                        <InputError message={errors.code} />
                    </div>

                    <Button type="submit" className="mt-4 w-full" tabIndex={2} disabled={processing}>
                        {processing && <LoaderCircle className="mr-2 h-4 w-4 animate-spin" />}
                        Verify and Enable
                    </Button>
                </div>
            </form>

            <div className="text-muted-foreground mt-4 text-center text-sm">
                <TextLink href={route('logout')} method="post" as="button" tabIndex={3}>
                    Sign out
                </TextLink>
            </div>
        </AuthLayout>
    );
}
