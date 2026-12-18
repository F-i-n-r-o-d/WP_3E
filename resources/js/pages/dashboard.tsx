import { Head, Link, usePage } from '@inertiajs/react';
import { Crosshair, Gauge } from 'lucide-react';
import Heading from '@/components/heading';
import { useTranslations } from '@/hooks/use-translations';
import { dashboard, home, sensitivity } from '@/routes';

const tools = [
    {
        title: 'Crosshair',
        description: 'Convert a crosshair to a PNG for Kovaak’s and Aim Lab.',
        href: home(),
        icon: Crosshair,
    },
    {
        title: 'Sensitivity',
        description: 'Carry your mouse sensitivity over to another game.',
        href: sensitivity(),
        icon: Gauge,
    },
];

export default function Dashboard() {
    const { auth } = usePage().props;
    const t = useTranslations();

    return (
        <>
            <Head title={t('Dashboard')} />
            <div className="flex h-full flex-1 flex-col gap-6 p-4">
                <Heading
                    title={t('Hello, :name', { name: auth.user.name })}
                    description={t(
                        'Crosshairs you save in the crosshair converter are under My crosshairs. Saving sensitivity setups is coming soon.',
                    )}
                />

                <div className="grid gap-4 md:grid-cols-2">
                    {tools.map((tool) => (
                        <Link
                            key={tool.title}
                            href={tool.href}
                            className="flex items-start gap-3 rounded-xl border border-sidebar-border/70 p-4 transition-colors hover:bg-accent dark:border-sidebar-border"
                        >
                            <tool.icon className="mt-0.5 size-5 shrink-0" />
                            <span className="grid gap-1">
                                <span className="font-medium">
                                    {t(tool.title)}
                                </span>
                                <span className="text-sm text-muted-foreground">
                                    {t(tool.description)}
                                </span>
                            </span>
                        </Link>
                    ))}
                </div>
            </div>
        </>
    );
}

Dashboard.layout = {
    breadcrumbs: [
        {
            title: 'Dashboard',
            href: dashboard(),
        },
    ],
};
