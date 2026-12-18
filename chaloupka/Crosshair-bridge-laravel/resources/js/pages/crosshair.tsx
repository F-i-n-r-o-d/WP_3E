import { Head } from '@inertiajs/react';
import { useCallback, useMemo, useState } from 'react';
import SavedCrosshairController from '@/actions/App/Http/Controllers/SavedCrosshairController';
import { CodeInput } from '@/components/bridge/code-input';
import { ExportPanel } from '@/components/bridge/export-panel';
import { GamePicker } from '@/components/bridge/game-picker';
import { GameSupport } from '@/components/bridge/game-support';
import { ParamsPanel } from '@/components/bridge/params-panel';
import { Preview } from '@/components/bridge/preview';
import { SavePanel } from '@/components/bridge/save-panel';
import { Panel } from '@/components/bridge/ui';
import { GAMES, RESOLUTIONS } from '@/lib/crosshair/games';
import { usePersistentState } from '@/hooks/use-persistent-state';
import { useTranslations } from '@/hooks/use-translations';
import ToolLayout from '@/layouts/tool-layout';
import { isEmptyModel, modelToCustom } from '@/lib/crosshair/models';
import { renderCrosshair } from '@/lib/crosshair/render';
import type { GameId } from '@/lib/crosshair/types';
import {
    applyCode,
    codeToSave,
    initialState,
    openSaved,
    reviveState,
    STORAGE_KEY,
    type AppState,
} from '@/lib/crosshair/state';
import { index as savedCrosshairs } from '@/routes/crosshairs';
import type { SavedCrosshair } from '@/types/saved';

export default function Crosshair({ saved }: { saved?: SavedCrosshair }) {
    const t = useTranslations();
    const [state, setState] = usePersistentState<AppState>(
        STORAGE_KEY,
        initialState,
        reviveState,
    );

    // Otevřený crosshair z účtu přepíše hodnoty stránky jednou, když přijde
    // (postup z dokumentace Reactu pro úpravu stavu podle nových props).
    const [openedId, setOpenedId] = useState<number | null>(null);

    if (saved && saved.id !== openedId) {
        setOpenedId(saved.id);
        setState((s) => openSaved(s, saved));
    }

    const patch = useCallback(
        (p: Partial<AppState>) => setState((s) => ({ ...s, ...p })),
        [setState],
    );

    const game = GAMES[state.game];
    const values = state.vals[state.game];
    const screen = RESOLUTIONS[state.res] ?? RESOLUTIONS[0];

    const model = useMemo(
        () => game.toModel(values, screen.H),
        [game, values, screen.H],
    );
    const rendered = useMemo(() => renderCrosshair(model), [model]);

    const setValue = (key: string, value: number | string) =>
        setState((s) => ({
            ...s,
            vals: { ...s.vals, [s.game]: { ...s.vals[s.game], [key]: value } },
        }));

    const loadCode = (gameId: GameId, raw: string) =>
        setState((s) => {
            const r = applyCode(gameId, raw);
            return {
                ...s,
                codes: { ...s.codes, [gameId]: raw },
                info: { ...s.info, [gameId]: r.status },
                vals: r.values ? { ...s.vals, [gameId]: r.values } : s.vals,
            };
        });

    const toCustom = () =>
        setState((s) => ({
            ...s,
            game: 'custom',
            vals: { ...s.vals, custom: modelToCustom(model) },
        }));

    const resetCustom = () =>
        setState((s) => ({
            ...s,
            vals: { ...s.vals, custom: { ...GAMES.custom.defaults } },
        }));

    return (
        <ToolLayout tool="crosshair">
            <Head title="Crosshair" />
            <div className="grid items-start gap-x-[22px] gap-y-[18px] [grid-template-areas:'src'_'stage'_'params'] min-[901px]:grid-cols-[minmax(0,1fr)_minmax(0,440px)] min-[901px]:grid-rows-[auto_1fr] min-[901px]:[grid-template-areas:'src_stage'_'params_stage']">
                <Panel
                    id="source-label"
                    label="1 · Zdrojová hra"
                    className="[grid-area:src]"
                >
                    <GamePicker
                        value={state.game}
                        onChange={(g) => patch({ game: g })}
                    />
                    <CodeInput
                        key={state.game}
                        game={game}
                        code={state.codes[state.game] ?? ''}
                        status={state.info[state.game]}
                        onCodeChange={(code) =>
                            setState((s) => ({
                                ...s,
                                codes: { ...s.codes, [s.game]: code },
                            }))
                        }
                        onLoad={() =>
                            loadCode(state.game, state.codes[state.game] ?? '')
                        }
                        onSample={() =>
                            game.code && loadCode(state.game, game.code.sample)
                        }
                    />
                </Panel>

                <div className="grid gap-[18px] [grid-area:stage] min-[901px]:sticky min-[901px]:top-3.5">
                    <Preview
                        model={model}
                        rendered={rendered}
                        screen={screen}
                        bg={state.bg}
                        zoom={state.zoom}
                        onBg={(bg) => patch({ bg })}
                        onZoom={(zoom) => patch({ zoom })}
                    />
                    <ExportPanel
                        gameId={state.game}
                        rendered={rendered}
                        disabled={isEmptyModel(model)}
                        res={state.res}
                        onRes={(res) => patch({ res })}
                        how={state.how}
                        onHow={(how) => patch({ how })}
                    />
                    <SavePanel
                        key={saved?.id ?? 'new'}
                        label={t('4 · Save')}
                        texts={{
                            guest: t('To save crosshairs to your account,'),
                            name: t('Crosshair name'),
                            placeholder: t('e.g. My CS2 crosshair'),
                            list: t('My crosshairs'),
                        }}
                        saved={saved}
                        data={{
                            game: state.game,
                            settings: values,
                            code: codeToSave(state),
                        }}
                        storeUrl={SavedCrosshairController.store.url()}
                        updateUrl={
                            saved &&
                            SavedCrosshairController.update.url(saved.id)
                        }
                        listHref={savedCrosshairs()}
                    />
                </div>

                <ParamsPanel
                    className="[grid-area:params]"
                    game={game}
                    values={values}
                    onChange={setValue}
                    onToCustom={toCustom}
                    onReset={resetCustom}
                />
            </div>

            <GameSupport />
        </ToolLayout>
    );
}
