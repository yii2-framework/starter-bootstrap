import { Head, useForm } from "@inertiajs/react";
import { ShieldCheck } from "lucide-react";

import AuthShell from "@/Components/AuthShell";

export default function VerifyEmail({ token }) {
    const form = useForm({ token });

    const handleSubmit = (event) => {
        event.preventDefault();
        form.post(`/user/confirm-email?token=${encodeURIComponent(token)}`, {
            preserveScroll: true,
        });
    };

    return (
        <>
            <Head title="Confirm your email" />

            <AuthShell
                eyebrow="Verification"
                title="Confirm your email."
                subtitle="Click the button below to verify your email address and activate your account."
                brandTitle={"Almost\nthere."}
                brandSubtitle="One click to confirm your email address and gain full access to your account."
            >
                <form onSubmit={handleSubmit} className="flex flex-col gap-5">
                    <div className="flex items-start gap-3 rounded-lg border border-border bg-muted/40 px-4 py-3 text-sm text-muted-foreground">
                        <ShieldCheck className="mt-0.5 size-4 shrink-0 text-primary" />
                        <span>
                            Your verification token has been validated. Press
                            the button to complete the process.
                        </span>
                    </div>

                    <input type="hidden" name="token" value={token} />

                    <button
                        type="submit"
                        disabled={form.processing}
                        className="btn-brand mt-2 inline-flex h-12 w-full items-center justify-center rounded-lg text-[0.95rem]"
                    >
                        Confirm email address
                    </button>
                </form>
            </AuthShell>
        </>
    );
}
