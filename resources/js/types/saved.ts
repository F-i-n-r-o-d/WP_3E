import type { GameId, Values } from '@/lib/crosshair/types';

/** A crosshair saved to the account, as SavedCrosshairController sends it. */
export type SavedCrosshair = {
    id: number;
    name: string;
    game: GameId;
    settings: Values;
    code: string | null;
};

/** One row of the "Moje crosshairy" list. */
export type SavedCrosshairItem = Omit<SavedCrosshair, 'code'> & {
    updated_at: string;
};
