import { Link, router, usePage } from '@inertiajs/react';
import { useState } from 'react';
import SavedCrosshairController from '@/actions/App/Http/Controllers/SavedCrosshairController';
import { Button, Panel } from '@/components/bridge/ui';
import { useTranslations } from '@/hooks/use-translations';
import type { GameId, Values } from '@/lib/crosshair/types';
import { login, register } from '@/routes';
import { index } from '@/routes/crosshairs';
import type { SavedCrosshair } from '@/types/saved';

interface Props {
    /** The crosshair opened from the account, if any. */
    saved?: SavedCrosshair;
    game: GameId;
    settings: Values;
    code: string | null;
}

const linkClass =
    'font-semibold text-cb-accent underline underline-offset-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cb-accent';

/**
 * Saves the crosshair on the page to the account. The server checks the values and the code again.
 * Guests see links to log in or register instead; the tool works for them without saving.
 */
export function SavePanel({ saved, game, settings, code }: Props) {
    const t = useTranslations();
    const { auth } = usePage().props;
    const [name, setName] = useState(saved?.name ?? '');
    const [errors, setErrors] = useState<string[]>([]);
    const [processing, setProcessing] = useState(false);

    if (!auth.user) {
        return (
            <Panel id="save-label" label={t('4 · Save')}>
                <p className="m-0 text-sm text-cb-muted">
                    {t('To save crosshairs to your account,')}{' '}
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

    const data = { name, game, settings, code };
    const options = {
        preserveScroll: true,
        preserveState: true,
        onStart: () => setProcessing(true),
        onFinish: () => setProcessing(false),
        onSuccess: () => setErrors([]),
        onError: (e: Record<string, string>) =>
            setErrors([...new Set(Object.values(e))]),
    };

    return (
        <Panel id="save-label" label={t('4 · Save')}>
            <div className="grid gap-2.5">
                {saved && (
                    <p className="m-0 text-sm text-cb-muted">
                        {t('Opened from your account:')}{' '}
                        <strong className="text-cb-ink">{saved.name}</strong>
                    </p>
                )}
                <label htmlFor="crosshair-name" className="font-semibold">
                    {t('Crosshair name')}
                </label>
                <input
                    id="crosshair-name"
                    value={name}
                    maxLength={60}
                    onChange={(e) => setName(e.target.value)}
                    placeholder={t('e.g. My CS2 crosshair')}
                    className="rounded-lg border border-cb-line bg-cb-sunk px-3 py-2.5 text-sm text-cb-ink focus:outline-2 focus:-outline-offset-1 focus:outline-cb-accent"
                />
                <div className="flex flex-wrap gap-1.5">
                    {saved ? (
                        <>
                            <Button
                                variant="primary"
                                disabled={processing}
                                onClick={() =>
                                    router.patch(
                                        SavedCrosshairController.update.url(
                                            saved.id,
                                        ),
                                        data,
                                        options,
                                    )
                                }
                            >
                                {t('Save changes')}
                            </Button>
                            <Button
                                variant="ghost"
                                disabled={processing}
                                onClick={() =>
                                    router.post(
                                        SavedCrosshairController.store.url(),
                                        data,
                                        options,
                                    )
                                }
                            >
                                {t('Save as new')}
                            </Button>
                        </>
                    ) : (
                        <Button
                            variant="primary"
                            disabled={processing}
                            onClick={() =>
                                router.post(
                                    SavedCrosshairController.store.url(),
                                    data,
                                    options,
                                )
                            }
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
                <Link href={index()} className={`${linkClass} text-sm`}>
                    {t('My crosshairs')}
                </Link>
            </div>
        </Panel>
    );
}
