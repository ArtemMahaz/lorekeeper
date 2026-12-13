import { Link } from '@inertiajs/react';
import { STATUS_LABELS, STATUS_STYLES, TYPE_LABELS } from '../../labels';

export default function Show({ location }) {
    return (
        <div className="min-h-screen bg-slate-100">
            <div className="mx-auto max-w-3xl px-6 py-12">
                <div className="mb-8 flex items-center justify-between text-sm">
                    <Link href="/locations" className="text-slate-500 hover:underline">← Усі локації</Link>
                    <Link href={`/locations/${location.id}/edit`} className="text-blue-600 hover:underline">Редагувати</Link>
                </div>

                <article className="rounded-sm border border-slate-200 bg-white p-8 shadow-sm">
                    <h1 className="font-serif text-4xl font-semibold text-slate-900">{location.name}</h1>
                    <span className="mt-3 inline-block rounded-full bg-slate-100 px-3 py-0.5 text-xs text-slate-600">
                        {TYPE_LABELS[location.type] ?? location.type}
                    </span>

                    <p className="mt-6 whitespace-pre-line leading-relaxed text-slate-600">
                        {location.description || 'Опису ще немає.'}
                    </p>

                    {location.historical_context && (
                        <div className="mt-6 border-t border-slate-100 pt-6">
                            <h2 className="mb-2 font-serif text-xl font-semibold text-slate-800">Історичний контекст</h2>
                            <p className="whitespace-pre-line leading-relaxed text-slate-600">{location.historical_context}</p>
                        </div>
                    )}
                </article>

                <section className="mt-10">
                    <h2 className="mb-4 font-serif text-2xl font-semibold text-slate-800">Пов’язані персонажі</h2>

                    {location.characters.length === 0 ? (
                        <p className="text-sm text-slate-500">Жодного персонажа ще не пов’язано.</p>
                    ) : (
                        <ul className="flex flex-col gap-3">
                            {location.characters.map((character) => (
                                <li key={character.id} className="flex items-center justify-between gap-4 rounded-sm border border-slate-200 bg-white px-5 py-4">
                                    <div>
                                        <Link href={`/characters/${character.id}`} className="font-serif text-lg text-slate-900 hover:underline">
                                            {character.first_name} {character.last_name}
                                        </Link>
                                        {character.pivot.role && <p className="text-sm text-slate-600">{character.pivot.role}</p>}
                                    </div>
                                    <span
                                        className={`shrink-0 rounded-full border px-3 py-1 text-[11px] font-semibold uppercase tracking-wider ${
                                            STATUS_STYLES[character.status] ?? STATUS_STYLES.unknown
                                        }`}
                                    >
                                        {STATUS_LABELS[character.status] ?? character.status}
                                    </span>
                                </li>
                            ))}
                        </ul>
                    )}
                </section>
            </div>
        </div>
    );
}
