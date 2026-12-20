import { Head, Link, usePage } from '@inertiajs/react';
import SavedCrosshairController from '@/actions/App/Http/Controllers/SavedCrosshairController';
import { CrosshairThumbnail } from '@/components/bridge/crosshair-thumbnail';
import Heading from '@/components/heading';
import { SavedItemRow } from '@/components/saved-item-row';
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
    const { locale } = usePage().props;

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
                            <SavedItemRow
                                key={crosshair.id}
                                name={crosshair.name}
                                meta={`${GAMES[crosshair.game]?.name ?? crosshair.game} · ${t(
                                    'changed :date',
                                    {
                                        date: new Date(
                                            crosshair.updated_at,
                                        ).toLocaleDateString(locale),
                                    },
                                )}`}
                                picture={
                                    <CrosshairThumbnail
                                        game={crosshair.game}
                                        settings={crosshair.settings}
                                    />
                                }
                                openHref={SavedCrosshairController.show(
                                    crosshair.id,
                                )}
                                renameForm={SavedCrosshairController.update.form(
                                    crosshair.id,
                                )}
                                deleteForm={SavedCrosshairController.destroy.form(
                                    crosshair.id,
                                )}
                                nameLabel={t('Crosshair name')}
                                deleteQuestion={t('Delete this crosshair?')}
                            />
                        ))}
                    </ul>
                )}
            </div>
        </>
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
