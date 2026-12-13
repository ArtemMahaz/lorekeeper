import { Link, router } from '@inertiajs/react';
import { TYPE_LABELS } from '../../labels';

export default function Index({ locations }) {
    const destroy = (id) => {
        if (confirm('Точно видалити цю локацію?')) router.delete(`/locations/${id}`);
    };

    return (
        <div className="max-w-4xl mx-auto p-6">
            <div className="flex items-center justify-between mb-6">
                <h1 className="text-3xl font-serif font-bold text-slate-800">Локації 🗺️</h1>
                <Link href="/locations/create"
                      className="rounded-lg bg-slate-800 px-4 py-2 text-sm text-white hover:bg-slate-700">
                    + Додати локацію
                </Link>
            </div>

            <div className="grid gap-4">
                {locations.map((location) => (
                    <div key={location.id} className="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div className="flex items-start justify-between">
                            <div>
                                <h2 className="text-xl font-serif font-semibold text-slate-800">
                                    <Link href={`/locations/${location.id}`} className="hover:underline">{location.name}</Link>
                                </h2>
                                <span className="mt-1 inline-block rounded-full bg-slate-100 px-3 py-0.5 text-xs text-slate-600">
                                    {TYPE_LABELS[location.type] ?? location.type}
                                </span>
                            </div>
                            <div className="flex gap-3 text-sm">
                                <Link href={`/locations/${location.id}/edit`} className="text-blue-600 hover:underline">Редагувати</Link>
                                <button onClick={() => destroy(location.id)} className="text-red-600 hover:underline">Видалити</button>
                            </div>
                        </div>
                        {location.description && <p className="mt-3 text-slate-600">{location.description}</p>}
                    </div>
                ))}
            </div>
        </div>
    );
}
