import type { GameId, Values } from '@/lib/crosshair/types';
import type { SavedSensValues } from '@/lib/sensitivity/state';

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

/** A sensitivity setup saved to the account, as SavedSensitivityController sends it. */
export type SavedSensitivitySetup = SavedSensValues & {
    id: number;
    name: string;
};

/** One row of the "Moje citlivosti" list. */
export type SavedSensitivitySetupItem = SavedSensitivitySetup & {
    updated_at: string;
};
