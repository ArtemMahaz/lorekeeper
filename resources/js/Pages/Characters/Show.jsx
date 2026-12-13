import { Link } from '@inertiajs/react';
import { STATUS_LABELS, STATUS_STYLES, TYPE_LABELS } from '../../labels';

export default function Show({ character }) {
    return (
        <div className="min-h-screen bg-slate-100">
            <div className="mx-auto max-w-3xl px-6 py-12">
                <div className="mb-8 flex items-center justify-between text-sm">
                    <Link href="/characters" className="text-slate-500 hover:underline">← Усі персонажі</Link>
                    <Link href={`/characters/${character.id}/edit`} className="text-blue-600 hover:underline">Редагувати</Link>
                </div>

                <article className="rounded-sm border border-slate-200 bg-white p-8 shadow-sm">
                    <div className="flex items-start justify-between gap-4">
                        <div>
                            <h1 className="font-serif text-4xl font-semibold text-slate-900">
                                {character.first_name} {character.last_name}
                            </h1>
                            {character.alias && <p className="mt-2 font-serif text-lg italic text-slate-500">«{character.alias}»</p>}
                        </div>
                        <span
                            className={`shrink-0 rounded-full border px-3 py-1 text-[11px] font-semibold uppercase tracking-wider ${
                                STATUS_STYLES[character.status] ?? STATUS_STYLES.unknown
                            }`}
                        >
                            {STATUS_LABELS[character.status] ?? character.status}
                        </span>
                    </div>

                    <p className="mt-6 whitespace-pre-line leading-relaxed text-slate-600">
                        {character.biography || 'Біографію ще не записано.'}
                    </p>
                </article>

                <section className="mt-10">
                    <h2 className="mb-4 font-serif text-2xl font-semibold text-slate-800">Пов’язані локації</h2>

                    {character.locations.length === 0 ? (
                        <p className="text-sm text-slate-500">Жодної локації ще не пов’язано.</p>
                    ) : (
                        <ul className="flex flex-col gap-3">
                            {character.locations.map((location) => (
                                <li key={location.id} className="flex items-center justify-between gap-4 rounded-sm border border-slate-200 bg-white px-5 py-4">
                                    <div>
                                        <Link href={`/locations/${location.id}`} className="font-serif text-lg text-slate-900 hover:underline">
                                            {location.name}
                                        </Link>
                                        <p className="text-xs text-slate-500">{TYPE_LABELS[location.type] ?? location.type}</p>
                                    </div>
                                    {location.pivot.role && <span className="text-sm text-slate-600">{location.pivot.role}</span>}
                                </li>
                            ))}
                        </ul>
                    )}
                </section>
            </div>
        </div>
    );
}
