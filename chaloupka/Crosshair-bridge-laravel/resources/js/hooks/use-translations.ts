import { usePage } from '@inertiajs/react';
import { useCallback } from 'react';

export type Replacements = Record<string, string | number>;

export type TranslateFn = (key: string, replace?: Replacements) => string;

/**
 * Returns `t()`, the React side of Laravel's `__()`. The key is the English
 * text; `t()` looks it up in lang/{locale}.json (shared by
 * HandleInertiaRequests) and falls back to the key itself, so a missing
 * translation shows English instead of breaking the page. Placeholders use
 * Laravel's `:name` syntax.
 */
export function useTranslations(): TranslateFn {
    const { translations } = usePage().props;

    return useCallback(
        (key: string, replace: Replacements = {}): string => {
            let text = translations[key] ?? key;

            for (const [name, value] of Object.entries(replace)) {
                text = text.replaceAll(`:${name}`, String(value));
            }

            return text;
        },
        [translations],
    );
}
