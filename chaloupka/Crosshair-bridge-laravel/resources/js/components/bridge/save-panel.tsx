import type { FormDataConvertible } from '@inertiajs/core';
import { Link, router, usePage } from '@inertiajs/react';
import type { InertiaLinkProps } from '@inertiajs/react';
import { useState } from 'react';
import { Button, Panel } from '@/components/bridge/ui';
import { useTranslations } from '@/hooks/use-translations';
import { login, register } from '@/routes';

interface Props {
    /** Panel heading, for example "4 · Uložit". */
    label: string;
    /** Texts that differ between the tools, already translated. */
    texts: { guest: string; name: string; placeholder: string; list: string };
    /** The item opened from the account, if any. */
    saved?: { id: number; name: string };
    /** What the page saves, without the name. */
    data: Record<string, FormDataConvertible>;
    /** Where a new item is saved (POST). */
    storeUrl: string;
    /** Where changes to the opened item are saved (PATCH). */
    updateUrl?: string;
    /** The list of saved items in the account. */
    listHref: NonNullable<InertiaLinkProps['href']>;
}

const linkClass =
    'font-semibold text-cb-accent underline underline-offset-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cb-accent';

/**
 * Saves what is on a tool page to the account; the server checks it again.
 * Guests see links to log in or register instead, and the tool works for them without saving.
 */
export function SavePanel({
    label,
    texts,
    saved,
    data,
    storeUrl,
    updateUrl,
    listHref,
}: Props) {
    const t = useTranslations();
    const { auth } = usePage().props;
    const [name, setName] = useState(saved?.name ?? '');
    const [errors, setErrors] = useState<string[]>([]);
    const [processing, setProcessing] = useState(false);

    if (!auth.user) {
        return (
            <Panel id="save-label" label={label}>
                <p className="m-0 text-sm text-cb-muted">
                    {texts.guest}{' '}
                    <Link href={login()} className={linkClass}>
                        {t('sign in')}
                    </Link>{' '}
                    {t('or')}{' '}
                    <Link href={register()} className={linkClass}>
                        {t('create an account')}
                    </Link>
                    .
                </p>
            </Panel>
        );
    }

    const payload = { ...data, name };
    const options = {
        preserveScroll: true,
        preserveState: true,
        onStart: () => setProcessing(true),
        onFinish: () => setProcessing(false),
        onSuccess: () => setErrors([]),
        onError: (e: Record<string, string>) =>
            setErrors([...new Set(Object.values(e))]),
    };
    const saveNew = () => router.post(storeUrl, payload, options);

    return (
        <Panel id="save-label" label={label}>
            <div className="grid gap-2.5">
                {saved && (
                    <p className="m-0 text-sm text-cb-muted">
                        {t('Opened from your account:')}{' '}
                        <strong className="text-cb-ink">{saved.name}</strong>
                    </p>
                )}
                <label htmlFor="saved-name" className="font-semibold">
                    {texts.name}
                </label>
                <input
                    id="saved-name"
                    value={name}
                    maxLength={60}
                    onChange={(e) => setName(e.target.value)}
                    placeholder={texts.placeholder}
                    className="rounded-lg border border-cb-line bg-cb-sunk px-3 py-2.5 text-sm text-cb-ink focus:outline-2 focus:-outline-offset-1 focus:outline-cb-accent"
                />
                <div className="flex flex-wrap gap-1.5">
                    {saved && updateUrl ? (
                        <>
                            <Button
                                variant="primary"
                                disabled={processing}
                                onClick={() =>
                                    router.patch(updateUrl, payload, options)
                                }
                            >
                                {t('Save changes')}
                            </Button>
                            <Button
                                variant="ghost"
                                disabled={processing}
                                onClick={saveNew}
                            >
                                {t('Save as new')}
                            </Button>
                        </>
                    ) : (
                        <Button
                            variant="primary"
                            disabled={processing}
                            onClick={saveNew}
                        >
                            {t('Save to account')}
                        </Button>
                    )}
                </div>
                {errors.length > 0 && (
                    <ul
                        role="alert"
                        className="m-0 grid list-none gap-1 p-0 text-[13px] font-medium text-cb-bad"
                    >
                        {errors.map((error) => (
                            <li key={error}>{error}</li>
                        ))}
                    </ul>
                )}
                <Link href={listHref} className={`${linkClass} text-sm`}>
                    {texts.list}
                </Link>
            </div>
        </Panel>
    );
}
