import { Form, Head, Link, usePage } from '@inertiajs/react';
import { useState } from 'react';
import SavedCrosshairController from '@/actions/App/Http/Controllers/SavedCrosshairController';
import { CrosshairThumbnail } from '@/components/bridge/crosshair-thumbnail';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { useTranslations } from '@/hooks/use-translations';
import { GAMES } from '@/lib/crosshair/games';
import { home } from '@/routes';
import { index } from '@/routes/crosshairs';
import type { SavedCrosshairItem } from '@/types/saved';

export default function SavedCrosshairs({
    crosshairs,
}: {
    crosshairs: SavedCrosshairItem[];
}) {
    const t = useTranslations();

    return (
        <>
            <Head title={t('My crosshairs')} />
            <div className="flex h-full flex-1 flex-col gap-6 p-4">
                <Heading
                    title={t('My crosshairs')}
                    description={t(
                        'Open a crosshair to edit it or download its PNG again.',
                    )}
                />

                {crosshairs.length === 0 ? (
                    <p className="text-sm text-muted-foreground">
                        {t('You have no saved crosshairs yet.')}{' '}
                        <Link
                            href={home()}
                            className="font-medium text-foreground underline underline-offset-4"
                        >
                            {t('Open the crosshair converter')}
                        </Link>
                    </p>
                ) : (
                    <ul className="grid gap-3">
                        {crosshairs.map((crosshair) => (
                            <SavedCrosshairRow
                                key={crosshair.id}
                                crosshair={crosshair}
                            />
                        ))}
                    </ul>
                )}
            </div>
        </>
    );
}

function SavedCrosshairRow({ crosshair }: { crosshair: SavedCrosshairItem }) {
    const t = useTranslations();
    const { locale } = usePage().props;
    const [mode, setMode] = useState<'view' | 'rename' | 'delete'>('view');
    const updated = new Date(crosshair.updated_at).toLocaleDateString(locale);

    return (
        <li className="flex flex-wrap items-center gap-4 rounded-xl border border-sidebar-border/70 p-3 dark:border-sidebar-border">
            <CrosshairThumbnail
                game={crosshair.game}
                settings={crosshair.settings}
            />

            {mode === 'rename' ? (
                <Form
                    {...SavedCrosshairController.update.form(crosshair.id)}
                    options={{ preserveScroll: true }}
                    onSuccess={() => setMode('view')}
                    className="flex min-w-0 flex-1 flex-wrap items-start gap-2"
                >
                    {({ processing, errors }) => (
                        <>
                            <div className="grid min-w-48 flex-1 gap-1">
                                <Input
                                    name="name"
                                    defaultValue={crosshair.name}
                                    aria-label={t('Crosshair name')}
                                    maxLength={60}
                                    required
                                    autoFocus
                                />
                                <InputError message={errors.name} />
                            </div>
                            <Button disabled={processing}>{t('Save')}</Button>
                            <Button
                                type="button"
                                variant="ghost"
                                onClick={() => setMode('view')}
                            >
                                {t('Cancel')}
                            </Button>
                        </>
                    )}
                </Form>
            ) : (
                <div className="grid min-w-0 flex-1 gap-0.5">
                    <span className="truncate font-medium">
                        {crosshair.name}
                    </span>
                    <span className="text-sm text-muted-foreground">
                        {GAMES[crosshair.game]?.name ?? crosshair.game} ·{' '}
                        {t('changed :date', { date: updated })}
                    </span>
                </div>
            )}

            {mode === 'view' && (
                <div className="flex flex-wrap gap-2">
                    <Button asChild>
                        <Link
                            href={SavedCrosshairController.show(crosshair.id)}
                        >
                            {t('Open')}
                        </Link>
                    </Button>
                    <Button variant="outline" onClick={() => setMode('rename')}>
                        {t('Rename')}
                    </Button>
                    <Button variant="outline" onClick={() => setMode('delete')}>
                        {t('Delete')}
                    </Button>
                </div>
            )}

            {mode === 'delete' && (
                <Form
                    {...SavedCrosshairController.destroy.form(crosshair.id)}
                    options={{ preserveScroll: true }}
                    className="flex flex-wrap items-center gap-2"
                >
                    {({ processing }) => (
                        <>
                            <span className="text-sm">
                                {t('Delete this crosshair?')}
                            </span>
                            <Button variant="destructive" disabled={processing}>
                                {t('Delete')}
                            </Button>
                            <Button
                                type="button"
                                variant="ghost"
                                onClick={() => setMode('view')}
                            >
                                {t('Cancel')}
                            </Button>
                        </>
                    )}
                </Form>
            )}
        </li>
    );
}

SavedCrosshairs.layout = {
    breadcrumbs: [
        {
            title: 'My crosshairs',
            href: index(),
        },
    ],
};
