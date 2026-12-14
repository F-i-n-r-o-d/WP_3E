import { useEffect, useRef, useState } from 'react';
import type { Dispatch, SetStateAction } from 'react';

/**
 * Stav uložený v localStorage. `revive` dostane cokoli, co je uložené
 * (i starou nebo poškozenou verzi), a vrátí platný stav.
 */
export function usePersistentState<T>(
    key: string,
    init: () => T,
    revive: (stored: unknown) => T,
): [T, Dispatch<SetStateAction<T>>] {
    const [state, setState] = useState<T>(() => {
        try {
            const raw = localStorage.getItem(key);

            if (raw) {
                return revive(JSON.parse(raw));
            }
        } catch {
            // Úložiště není dostupné nebo je poškozené – začneme znovu.
        }

        return init();
    });

    const latest = useRef(state);

    // Ukládá s krátkým zpožděním (posuvníky mění stav mnohokrát za sekundu)
    // a hned při zavření stránky nebo přechodu na druhý nástroj.
    useEffect(() => {
        latest.current = state;
        const timer = window.setTimeout(() => save(key, latest.current), 250);

        return () => window.clearTimeout(timer);
    }, [key, state]);

    useEffect(() => {
        const saveNow = () => save(key, latest.current);
        window.addEventListener('pagehide', saveNow);

        return () => {
            window.removeEventListener('pagehide', saveNow);
            saveNow();
        };
    }, [key]);

    return [state, setState];
}

function save(key: string, value: unknown): void {
    try {
        localStorage.setItem(key, JSON.stringify(value));
    } catch {
        // Soukromé okno apod. – aplikace funguje i bez ukládání.
    }
}
