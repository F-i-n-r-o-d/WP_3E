import type { ButtonHTMLAttributes, ReactNode } from 'react';

const focusRing =
    'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cb-accent';

export function Panel({
    id,
    label,
    className = '',
    children,
}: {
    id: string;
    label: string;
    className?: string;
    children: ReactNode;
}) {
    return (
        <section
            aria-labelledby={id}
            className={`min-w-0 rounded-[10px] border border-cb-line bg-cb-surface p-[18px] ${className}`}
        >
            <p
                id={id}
                className="mb-2.5 font-cb-mono text-[11px] leading-none font-semibold tracking-[0.12em] text-cb-muted uppercase"
            >
                {label}
            </p>
            {children}
        </section>
    );
}

type ButtonVariant = 'primary' | 'default' | 'ghost';

export function Button({
    variant = 'default',
    className = '',
    ...rest
}: ButtonHTMLAttributes<HTMLButtonElement> & { variant?: ButtonVariant }) {
    const look = {
        primary:
            'border-cb-accent bg-cb-accent text-cb-accent-ink hover:brightness-110',
        default:
            'border-cb-line bg-cb-surface text-cb-ink hover:border-cb-accent',
        ghost: 'border-cb-line bg-transparent text-cb-ink hover:border-cb-accent',
    }[variant];
    return (
        <button
            type="button"
            className={`cursor-pointer rounded-lg border px-3.5 py-[11px] text-sm leading-none font-semibold whitespace-nowrap disabled:cursor-not-allowed disabled:opacity-50 ${look} ${focusRing} ${className}`}
            {...rest}
        />
    );
}

export function Chip({
    pressed,
    ...rest
}: ButtonHTMLAttributes<HTMLButtonElement> & { pressed: boolean }) {
    return (
        <button
            type="button"
            aria-pressed={pressed}
            className={`cursor-pointer rounded-full border px-2.5 py-[7px] text-xs leading-none font-medium ${focusRing} ${
                pressed
                    ? 'border-cb-accent bg-cb-accent-soft text-cb-accent'
                    : 'border-cb-line bg-cb-surface text-cb-muted hover:text-cb-ink'
            }`}
            {...rest}
        />
    );
}

export function Mono({ children }: { children: ReactNode }) {
    return (
        <span className="inline-block max-w-full rounded border border-cb-line bg-cb-sunk px-[5px] py-px font-cb-mono text-[12.5px] leading-snug [overflow-wrap:anywhere]">
            {children}
        </span>
    );
}
