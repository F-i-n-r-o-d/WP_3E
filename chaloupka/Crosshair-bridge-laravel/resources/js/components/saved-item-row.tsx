import { Form, Link } from '@inertiajs/react';
import type { InertiaLinkProps } from '@inertiajs/react';
import type { ReactNode } from 'react';
import { useState } from 'react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { useTranslations } from '@/hooks/use-translations';
import type { RouteFormDefinition } from '@/wayfinder';

interface Props {
    name: string;
    /** One line under the name: game, values, date. */
    meta: string;
    /** A picture on the left, for example the crosshair thumbnail. */
    picture?: ReactNode;
    openHref: NonNullable<InertiaLinkProps['href']>;
    renameForm: RouteFormDefinition<'post'>;
    deleteForm: RouteFormDefinition<'post'>;
    /** Accessible label of the name field, already translated. */
    nameLabel: string;
    /** The question before deleting, already translated. */
    deleteQuestion: string;
}

/**
 * One saved item in a "Moje …" list, with Open, Rename (in place) and Delete (asks once more).
 */
export function SavedItemRow({
    name,
    meta,
    picture,
    openHref,
    renameForm,
    deleteForm,
    nameLabel,
    deleteQuestion,
}: Props) {
    const t = useTranslations();
    const [mode, setMode] = useState<'view' | 'rename' | 'delete'>('view');

    return (
        <li className="flex flex-wrap items-center gap-4 rounded-xl border border-sidebar-border/70 p-3 dark:border-sidebar-border">
            {picture}

            {mode === 'rename' ? (
                <Form
                    {...renameForm}
                    options={{ preserveScroll: true }}
                    onSuccess={() => setMode('view')}
                    className="flex min-w-0 flex-1 flex-wrap items-start gap-2"
                >
                    {({ processing, errors }) => (
                        <>
                            <div className="grid min-w-48 flex-1 gap-1">
                                <Input
                                    name="name"
                                    defaultValue={name}
                                    aria-label={nameLabel}
                                    maxLength={60}
                                    required
                                    autoFocus
                                />
                                <InputError message={errors.name} />
                            </div>
                            <Button disabled={processing}>{t('Save')}</Button>
                            <Button
                                type="button"
                                variant="ghost"
                                onClick={() => setMode('view')}
                            >
                                {t('Cancel')}
                            </Button>
                        </>
                    )}
                </Form>
            ) : (
                <div className="grid min-w-0 flex-1 gap-0.5">
                    <span className="truncate font-medium">{name}</span>
                    <span className="text-sm text-muted-foreground">
                        {meta}
                    </span>
                </div>
            )}

            {mode === 'view' && (
                <div className="flex flex-wrap gap-2">
                    <Button asChild>
                        <Link href={openHref}>{t('Open')}</Link>
                    </Button>
                    <Button variant="outline" onClick={() => setMode('rename')}>
                        {t('Rename')}
                    </Button>
                    <Button variant="outline" onClick={() => setMode('delete')}>
                        {t('Delete')}
                    </Button>
                </div>
            )}

            {mode === 'delete' && (
                <Form
                    {...deleteForm}
                    options={{ preserveScroll: true }}
                    className="flex flex-wrap items-center gap-2"
                >
                    {({ processing }) => (
                        <>
                            <span className="text-sm">{deleteQuestion}</span>
                            <Button variant="destructive" disabled={processing}>
                                {t('Delete')}
                            </Button>
                            <Button
                                type="button"
                                variant="ghost"
                                onClick={() => setMode('view')}
                            >
                                {t('Cancel')}
                            </Button>
                        </>
                    )}
                </Form>
            )}
        </li>
    );
}
