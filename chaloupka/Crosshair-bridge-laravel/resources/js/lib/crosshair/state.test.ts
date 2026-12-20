import { describe, expect, it } from 'vitest';
import { CS2_SAMPLE_CODE, VAL_SAMPLE_CODE } from './defaults';
import { codeToSave, initialState, openSaved } from './state';

describe('Uložené crosshairy', () => {
    it('otevře uložený crosshair v jeho hře s jeho hodnotami a kódem', () => {
        const state = openSaved(initialState(), {
            name: 'Tečka',
            game: 'val',
            settings: { c: 7, '0l': 9 },
            code: VAL_SAMPLE_CODE,
        });
        expect(state.game).toBe('val');
        expect(state.vals.val).toMatchObject({ c: 7, '0l': 9, '1o': 10 });
        expect(state.codes.val).toBe(VAL_SAMPLE_CODE);
        expect(state.info.val?.ok).toBe(true);
    });

    it('crosshair bez kódu vymaže kód hry', () => {
        const state = openSaved(initialState(), {
            name: 'Ručně',
            game: 'cs2',
            settings: {},
            code: null,
        });
        expect(state.codes.cs2).toBe('');
        expect(state.info.cs2).toBeUndefined();
    });

    it('ukládá jen kód, který jde přečíst, a jen u her s kódem', () => {
        const state = initialState();
        expect(codeToSave(state)).toBe(CS2_SAMPLE_CODE);
        expect(codeToSave({ ...state, codes: { cs2: 'nesmysl' } })).toBeNull();
        expect(codeToSave({ ...state, game: 'ow' })).toBeNull();
    });
});
