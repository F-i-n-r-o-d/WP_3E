import { useMemo } from 'react';
import { GAMES } from '@/lib/crosshair/games';
import { isEmptyModel } from '@/lib/crosshair/models';
import { renderCrosshair } from '@/lib/crosshair/render';
import type { GameId, Values } from '@/lib/crosshair/types';

/**
 * A small picture of a saved crosshair at 1080p, enlarged twice with sharp pixels.
 */
export function CrosshairThumbnail({
    game,
    settings,
}: {
    game: GameId;
    settings: Values;
}) {
    const image = useMemo(() => {
        const def = GAMES[game];

        if (!def) {
            return null;
        }

        const model = def.toModel({ ...def.defaults, ...settings }, 1080);

        if (isEmptyModel(model)) {
            return null;
        }

        const rendered = renderCrosshair(model);

        return { src: rendered.canvas.toDataURL(), size: rendered.size };
    }, [game, settings]);

    return (
        <div
            aria-hidden="true"
            className="grid size-16 shrink-0 place-items-center overflow-hidden rounded-md bg-neutral-700"
        >
            {image && (
                <img
                    src={image.src}
                    alt=""
                    width={image.size * 2}
                    height={image.size * 2}
                    className="max-h-14 max-w-14 object-contain [image-rendering:pixelated]"
                />
            )}
        </div>
    );
}
