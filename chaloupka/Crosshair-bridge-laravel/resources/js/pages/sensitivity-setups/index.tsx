import { Head, Link, usePage } from '@inertiajs/react';
import SavedSensitivityController from '@/actions/App/Http/Controllers/SavedSensitivityController';
import Heading from '@/components/heading';
import { SavedItemRow } from '@/components/saved-item-row';
import { useTranslations } from '@/hooks/use-translations';
import { cmPer360, SENS_GAMES } from '@/lib/sensitivity/sens';
import { sensitivity } from '@/routes';
import { index } from '@/routes/sensitivity-setups';
import type { SavedSensitivitySetupItem } from '@/types/saved';

export default function SavedSensitivitySetups({
    setups,
}: {
    setups: SavedSensitivitySetupItem[];
}) {
    const t = useTranslations();
    const { locale } = usePage().props;

    const describe = (setup: SavedSensitivitySetupItem): string => {
        const game = SENS_GAMES[setup.source_game];
        const cm = cmPer360(game, setup.sens, setup.dpi);
        const parts = [
            game.name,
            t(':sens at :dpi DPI', {
                sens: setup.sens.toLocaleString(locale),
                dpi: setup.dpi,
            }),
            t(':cm cm per 360°', {
                cm: cm.toLocaleString(locale, { maximumFractionDigits: 1 }),
            }),
        ];

        if (setup.target_dpi !== null) {
            parts.push(t('for :dpi DPI', { dpi: setup.target_dpi }));
        }

        parts.push(
            t('changed :date', {
                date: new Date(setup.updated_at).toLocaleDateString(locale),
            }),
        );

        return parts.join(' · ');
    };

    return (
        <>
            <Head title={t('My sensitivities')} />
            <div className="flex h-full flex-1 flex-col gap-6 p-4">
                <Heading
                    title={t('My sensitivities')}
                    description={t(
                        'Open a setup to see it converted to every game.',
                    )}
                />

                {setups.length === 0 ? (
                    <p className="text-sm text-muted-foreground">
                        {t('You have no saved sensitivities yet.')}{' '}
                        <Link
                            href={sensitivity()}
                            className="font-medium text-foreground underline underline-offset-4"
                        >
                            {t('Open the sensitivity converter')}
                        </Link>
                    </p>
                ) : (
                    <ul className="grid gap-3">
                        {setups.map((setup) => (
                            <SavedItemRow
                                key={setup.id}
                                name={setup.name}
                                meta={describe(setup)}
                                openHref={SavedSensitivityController.show(
                                    setup.id,
                                )}
                                renameForm={SavedSensitivityController.update.form(
                                    setup.id,
                                )}
                                deleteForm={SavedSensitivityController.destroy.form(
                                    setup.id,
                                )}
                                nameLabel={t('Setup name')}
                                deleteQuestion={t('Delete this sensitivity?')}
                            />
                        ))}
                    </ul>
                )}
            </div>
        </>
    );
}

SavedSensitivitySetups.layout = {
    breadcrumbs: [
        {
            title: 'My sensitivities',
            href: index(),
        },
    ],
};
