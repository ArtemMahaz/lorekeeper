import { Link } from '@inertiajs/react';

const STATUS_STYLES = {
    alive: 'border-emerald-800/30 bg-emerald-50 text-emerald-900',
    deceased: 'border-stone-400/40 bg-stone-100 text-stone-600',
    missing: 'border-amber-800/30 bg-amber-50 text-amber-900',
    unknown: 'border-slate-400/40 bg-slate-100 text-slate-600',
};

const STATUS_LABELS = {
    alive: 'Живий(а)',
    deceased: 'Мертвий(а)',
    missing: 'Зниклий(а)',
    unknown: 'Невідомо',
};

export default function Index({ characters }) {
    return (
        <div className="min-h-screen bg-slate-100">
            <div className="mx-auto max-w-5xl px-6 py-16 sm:px-10">
                <header className="mb-14 border-b border-slate-300 pb-8">
                    <p className="mb-3 text-xs font-medium uppercase tracking-[0.25em] text-slate-500">
                        Архів Lorekeeper
                    </p>
                    <div className="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                        <h1 className="font-serif text-4xl font-semibold tracking-tight text-slate-900 sm:text-5xl">
                            Архів Персонажів
                        </h1>
                        <Link
                            href="/characters/create"
                            className="inline-flex items-center justify-center whitespace-nowrap rounded-sm border border-slate-900 bg-slate-900 px-6 py-3 text-sm font-medium tracking-wide text-slate-50 shadow-sm transition-colors hover:bg-slate-800"
                        >
                            + Додати персонажа
                        </Link>
                    </div>
                </header>

                {characters.length === 0 ? (
                    <div className="rounded-sm border border-dashed border-slate-300 bg-white/60 px-8 py-20 text-center">
                        <p className="font-serif text-xl text-slate-500">Архів порожній</p>
                        <p className="mt-2 text-sm text-slate-400">Додайте першого персонажа, щоб розпочати хроніку.</p>
                    </div>
                ) : (
                    <div className="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        {characters.map(character => (
                            <article
                                key={character.id}
                                className="group relative flex flex-col rounded-sm border border-slate-200 bg-white p-7 shadow-[0_1px_2px_rgba(15,23,42,0.06),0_8px_24px_-12px_rgba(15,23,42,0.15)] transition-shadow duration-300 hover:shadow-[0_1px_2px_rgba(15,23,42,0.08),0_16px_36px_-14px_rgba(15,23,42,0.25)]"
                            >
                                <div className="absolute inset-x-7 top-0 h-px bg-gradient-to-r from-transparent via-amber-800/20 to-transparent" />

                                <div className="mb-4 flex items-start justify-between gap-4">
                                    <h2 className="font-serif text-2xl font-semibold leading-snug text-slate-900">
                                        {character.first_name} {character.last_name}
                                    </h2>
                                    <span
                                        className={`shrink-0 rounded-full border px-3 py-1 text-[11px] font-semibold uppercase tracking-wider ${
                                            STATUS_STYLES[character.status] ?? STATUS_STYLES.unknown
                                        }`}
                                    >
                                        {STATUS_LABELS[character.status] ?? character.status}
                                    </span>
                                </div>

                                <p className="line-clamp-4 flex-1 text-[15px] leading-relaxed text-slate-600">
                                    {character.biography}
                                </p>

                                {character.locations?.length > 0 && (
                                    <div className="mt-3 flex flex-wrap gap-1.5">
                                        {character.locations.map((loc) => (
                                            <span
                                                key={loc.id}
                                                className="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs text-slate-600"
                                            >
                                                📍 {loc.name}
                                            </span>
                                        ))}
                                    </div>
                                )}

                                <div className="mt-6 flex items-center gap-5 border-t border-slate-100 pt-5 text-sm">
                                    <Link
                                        href={`/characters/${character.id}/edit`}
                                        className="font-medium text-slate-700 underline decoration-slate-300 decoration-1 underline-offset-4 transition-colors hover:text-slate-950 hover:decoration-slate-600"
                                    >
                                        Редагувати
                                    </Link>

                                    <Link
                                        href={`/characters/${character.id}`}
                                        method="delete"
                                        as="button"
                                        className="font-medium text-red-800/80 underline decoration-red-800/30 decoration-1 underline-offset-4 transition-colors hover:text-red-900 hover:decoration-red-900/60"
                                        onBefore={() => confirm('Точно видалити цього персонажа?')}
                                    >
                                        Видалити
                                    </Link>
                                </div>
                            </article>
                        ))}
                    </div>
                )}
            </div>
        </div>
    );
}
