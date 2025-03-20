import { Head } from '@inertiajs/react';
import { Printer } from 'lucide-react';
import { useRef } from 'react';

import { Button } from '@/components/ui/button';
import AuthLayout from '@/layouts/auth-layout';

interface TwoFactorRecoveryCodesProps {
    codes: Array<{
        code: string;
        used_at?: string | null;
    }>;
}

export default function TwoFactorRecoveryCodes({ codes }: TwoFactorRecoveryCodesProps) {
    const codesRef = useRef<HTMLDivElement>(null);

    const printCodes = () => {
        const printWindow = window.open('', '', 'width=600,height=600');
        if (printWindow) {
            printWindow.document.write(`
        <html>
          <head><title>Two-Factor Recovery Codes</title></head>
          <body>
            <h1>Two-Factor Recovery Codes</h1>
            <p>Keep these recovery codes safe. Each code can only be used once.</p>
            <pre>${codes.join('\n')}</pre>
            <pre>${codes.map((code) => code.code).join('\n')}</pre>
        </html>
      `);
            printWindow.document.close();
            printWindow.print();
        }
    };

    const copyCodes = async () => {
        try {
            await navigator.clipboard.writeText(codes.join('\n'));
            await navigator.clipboard.writeText(codes.map((code) => code.code).join('\n'));
        } catch (error) {
            console.error('Failed to copy text: ', error);
        }
    };

    return (
        <AuthLayout title="Recovery Codes" description="Store these recovery codes in a secure place">
            <Head title="Recovery Codes" />

            <div className="flex flex-col gap-6">
                <div className="rounded-md bg-yellow-50 p-4">
                    <div className="mb-3 flex">
                        <div className="flex-shrink-0">
                            <svg className="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                <path
                                    fillRule="evenodd"
                                    d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                    clipRule="evenodd"
                                />
                            </svg>
                        </div>
                        <div className="">
                            <h3 className="ml-3 text-sm font-medium text-yellow-800">Important</h3>
                            <div className="mt-2 text-sm text-yellow-700">
                                <p>
                                    Store these recovery codes in a secure password manager. They can be used to recover access to your account if you
                                    lose your two-factor authentication device.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div ref={codesRef} className="bg-muted rounded-md p-4">
                        <div className="grid grid-cols-2 gap-2">
                            {codes.map((code, index) => (
                                <div key={index} className="p-1 font-mono text-sm">
                                    {code.code}
                                    {code.used_at && <span className="text-muted-foreground ml-2 text-xs">(Used)</span>}
                                </div>
                            ))}
                        </div>
                    </div>
                </div>

                <div className="flex flex-col gap-2 sm:flex-row">
                    <Button onClick={printCodes} variant="outline" className="flex-1">
                        <Printer className="mr-2 h-4 w-4" />
                        Print
                    </Button>
                    <Button onClick={copyCodes} variant="outline" className="flex-1">
                        Copy to clipboard
                    </Button>
                </div>

                <Button asChild className="mt-4 w-full">
                    <a href={route('dashboard')}>Continue to Dashboard</a>
                </Button>
            </div>
        </AuthLayout>
    );
}
