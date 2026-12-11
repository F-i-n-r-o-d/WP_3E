import { Link, usePage } from '@inertiajs/react';
import { dashboard, home, login, register, sensitivity } from '@/routes';

export type ToolId = 'crosshair' | 'sens';

const TOOLS: {
    id: ToolId;
    href: typeof home;
    name: string;
    sub: string;
    intro: string;
}[] = [
    {
        id: 'crosshair',
        href: home,
        name: 'Crosshair',
        sub: 'PNG pro trenažéry',
        intro: 'Převeď crosshair z CS2, Valorantu nebo Overwatche 2 na průhledné PNG pro aim trenažéry. Vlož kód nebo opiš hodnoty, zkontroluj náhled a stáhni obrázek.',
    },
    {
        id: 'sens',
        href: sensitivity,
        name: 'Citlivost',
        sub: 'převod mezi hrami',
        intro: 'Přenes citlivost myši z jedné hry do ostatních. Zadej citlivost a DPI, aplikace spočítá stejnou vzdálenost na otočku o 360° v každé hře.',
    },
];

const accountLink =
    'rounded-lg border px-3 py-2 text-[13px] leading-none font-semibold no-underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cb-accent';

function AccountLinks() {
    const { auth } = usePage().props;

    if (auth.user) {
        return (
            <Link
                href={dashboard()}
                className={`${accountLink} border-cb-line bg-cb-surface text-cb-ink hover:border-cb-accent`}
            >
                Můj účet
            </Link>
        );
    }

    return (
        <>
            <Link
                href={login()}
                className={`${accountLink} border-transparent text-cb-ink hover:border-cb-line`}
            >
                Přihlásit se
            </Link>
            <Link
                href={register()}
                className={`${accountLink} border-cb-accent bg-cb-accent text-cb-accent-ink hover:brightness-110`}
            >
                Registrace
            </Link>
        </>
    );
}

export function ToolHeader({ tool }: { tool: ToolId }) {
    const current = TOOLS.find((t) => t.id === tool) ?? TOOLS[0];

    return (
        <header className="mb-[22px] grid gap-4">
            <div className="flex flex-wrap items-end justify-between gap-x-6 gap-y-3">
                <div>
                    <h1 className="m-0 font-cb-display text-[clamp(34px,5vw,48px)] leading-[0.95] font-bold tracking-[0.01em] text-balance uppercase">
                        Crosshair <span className="text-cb-accent">Bridge</span>
                    </h1>
                    <p className="mt-1.5 max-w-[60ch] text-cb-muted">
                        {current.intro}
                    </p>
                </div>
                <div className="grid justify-items-end gap-3">
                    <nav
                        aria-label="Účet"
                        className="flex flex-wrap items-center gap-1.5"
                    >
                        <AccountLinks />
                    </nav>
                    {tool === 'crosshair' && (
                        <div className="font-cb-mono text-xs leading-none font-semibold tracking-[0.06em] text-cb-muted uppercase">
                            Výstup: <b className="text-cb-ink">Kovaak's</b> ·{' '}
                            <b className="text-cb-ink">Aim Lab</b>
                        </div>
                    )}
                </div>
            </div>

            <nav
                aria-label="Nástroje"
                className="grid max-w-[460px] grid-cols-2 gap-1 rounded-[9px] border border-cb-line bg-cb-sunk p-1"
            >
                {TOOLS.map((t) => {
                    const active = t.id === tool;

                    return (
                        <Link
                            key={t.id}
                            href={t.href()}
                            aria-current={active ? 'page' : undefined}
                            className={`min-w-0 rounded-md px-3 py-2.5 text-center text-sm leading-tight font-semibold text-cb-ink no-underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-cb-accent ${
                                active
                                    ? 'bg-cb-surface shadow-[0_0_0_1px_var(--cb-line),0_1px_3px_rgb(20_25_40/0.08)]'
                                    : 'hover:text-cb-accent'
                            }`}
                        >
                            {t.name}
                            <small
                                className={`mt-[3px] block font-cb-mono text-[10px] leading-tight font-medium tracking-[0.04em] ${active ? 'text-cb-accent' : 'text-cb-muted'}`}
                            >
                                {t.sub}
                            </small>
                        </Link>
                    );
                })}
            </nav>
        </header>
    );
}
