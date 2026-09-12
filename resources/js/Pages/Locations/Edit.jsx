import { Link, useForm } from '@inertiajs/react';

export default function Edit({ location }) {
    const { data, setData, put, processing, errors } = useForm({
        name: location.name || '', type: location.type || 'landmark',
        historical_context: location.historical_context || '', description: location.description || '',
    });

    const submit = (e) => { e.preventDefault(); put(`/locations/${location.id}`); };

    return (
        <div className="max-w-2xl mx-auto p-6">
            <Link href="/locations" className="text-sm text-slate-500 hover:underline">← Назад до списку</Link>
            <h1 className="mt-2 mb-6 text-3xl font-serif font-bold text-slate-800">Редагувати: {location.name}</h1>

            <form onSubmit={submit} className="space-y-4">
                <div>
                    <label className="block text-sm font-medium text-slate-700">Назва</label>
                    <input type="text" value={data.name} onChange={(e) => setData('name', e.target.value)} required
                           className="mt-1 w-full rounded-lg border border-slate-300 p-2.5" />
                    {errors.name && <p className="mt-1 text-sm text-red-600">{errors.name}</p>}
                </div>
                <div>
                    <label className="block text-sm font-medium text-slate-700">Тип</label>
                    <select value={data.type} onChange={(e) => setData('type', e.target.value)}
                            className="mt-1 w-full rounded-lg border border-slate-300 p-2.5">
                        <option value="city">Місто</option>
                        <option value="building">Будівля</option>
                        <option value="landmark">Пам’ятка</option>
                        <option value="hideout">Сховок</option>
                        <option value="region">Регіон</option>
                    </select>
                </div>
                <div>
                    <label className="block text-sm font-medium text-slate-700">Історичний контекст</label>
                    <textarea value={data.historical_context} onChange={(e) => setData('historical_context', e.target.value)}
                              rows="3" className="mt-1 w-full rounded-lg border border-slate-300 p-2.5" />
                </div>
                <div>
                    <label className="block text-sm font-medium text-slate-700">Опис</label>
                    <textarea value={data.description} onChange={(e) => setData('description', e.target.value)}
                              rows="5" className="mt-1 w-full rounded-lg border border-slate-300 p-2.5" />
                </div>
                <button type="submit" disabled={processing}
                        className="rounded-lg bg-slate-800 px-5 py-2.5 text-white hover:bg-slate-700 disabled:opacity-50">
                    {processing ? 'Оновлення...' : 'Оновити локацію'}
                </button>
            </form>
        </div>
    );
}
