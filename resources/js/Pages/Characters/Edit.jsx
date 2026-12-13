import { Link, useForm } from '@inertiajs/react';

export default function Edit({ character, allLocations, selectedLocations, selectedRoles }) {
    const { data, setData, put, processing } = useForm({
        first_name: character.first_name || '',
        last_name: character.last_name || '',
        alias: character.alias || '',
        status: character.status || 'alive',
        biography: character.biography || '',
        location_ids: selectedLocations || [],
        roles: { ...selectedRoles },
    });

    const submit = (e) => {
        e.preventDefault();
        put(`/characters/${character.id}`); // Відправляємо PUT запит для оновлення
    };

    const toggleLocation = (id) => {
        setData(
            'location_ids',
            data.location_ids.includes(id)
                ? data.location_ids.filter((x) => x !== id)
                : [...data.location_ids, id]
        );
    };

    return (
        <div style={{ maxWidth: '600px', margin: '40px auto', padding: '30px', background: 'white', borderRadius: '12px', fontFamily: 'sans-serif' }}>
            <Link href="/characters" style={{ color: '#2563eb', textDecoration: 'none' }}>← Назад до списку</Link>

            <h2 style={{ marginTop: '20px' }}>Редагувати: {character.first_name} {character.last_name}</h2>

            <form onSubmit={submit} style={{ display: 'flex', flexDirection: 'column', gap: '15px' }}>
                <div>
                    <label style={{ display: 'block', fontWeight: 'bold', marginBottom: '5px' }}>Ім'я</label>
                    <input type="text" value={data.first_name} onChange={e => setData('first_name', e.target.value)} required style={{ width: '100%', padding: '10px', borderRadius: '6px', border: '1px solid #cbd5e1' }} />
                </div>

                <div>
                    <label style={{ display: 'block', fontWeight: 'bold', marginBottom: '5px' }}>Прізвище</label>
                    <input type="text" value={data.last_name} onChange={e => setData('last_name', e.target.value)} style={{ width: '100%', padding: '10px', borderRadius: '6px', border: '1px solid #cbd5e1' }} />
                </div>

                <div>
                    <label style={{ display: 'block', fontWeight: 'bold', marginBottom: '5px' }}>Прізвисько / Титул</label>
                    <input type="text" value={data.alias} onChange={e => setData('alias', e.target.value)} style={{ width: '100%', padding: '10px', borderRadius: '6px', border: '1px solid #cbd5e1' }} />
                </div>

                <div>
                    <label style={{ display: 'block', fontWeight: 'bold', marginBottom: '5px' }}>Статус</label>
                    <select value={data.status} onChange={e => setData('status', e.target.value)} style={{ width: '100%', padding: '10px', borderRadius: '6px', border: '1px solid #cbd5e1' }}>
                        <option value="alive">Живий(а)</option>
                        <option value="deceased">Мертвий(а)</option>
                        <option value="missing">Зниклий(а)</option>
                        <option value="unknown">Невідомо</option>
                    </select>
                </div>

                <div>
                    <label style={{ display: 'block', fontWeight: 'bold', marginBottom: '5px' }}>Біографія</label>
                    <textarea value={data.biography} onChange={e => setData('biography', e.target.value)} rows="5" style={{ width: '100%', padding: '10px', borderRadius: '6px', border: '1px solid #cbd5e1' }}></textarea>
                </div>

                <div>
                    <label className="block text-sm font-medium text-slate-700 mb-2">
                        Пов’язані локації
                    </label>

                    {allLocations.length === 0 ? (
                        <p className="text-sm text-slate-400">
                            Локацій ще немає. Спершу додай їх у розділі «Локації».
                        </p>
                    ) : (
                        <div className="flex flex-col gap-2 rounded-lg border border-slate-200 p-3">
                            {allLocations.map((location) => {
                                const isSelected = data.location_ids.includes(location.id);

                                return (
                                    <div key={location.id} className="flex min-h-9 items-center gap-3">
                                        <label className="flex flex-1 cursor-pointer items-center gap-2 rounded-md px-2 py-1.5 hover:bg-slate-50">
                                            <input
                                                type="checkbox"
                                                checked={isSelected}
                                                onChange={() => toggleLocation(location.id)}
                                                className="h-4 w-4 rounded border-slate-300 text-slate-800 focus:ring-slate-500"
                                            />
                                            <span className="text-sm text-slate-700">{location.name}</span>
                                        </label>

                                        {isSelected && (
                                            <input
                                                type="text"
                                                value={data.roles[location.id] ?? ''}
                                                onChange={(e) => setData('roles', { ...data.roles, [location.id]: e.target.value })}
                                                maxLength={255}
                                                placeholder="Роль (напр. мешканець)"
                                                aria-label={`Роль у локації ${location.name}`}
                                                className="w-1/2 rounded-md border border-slate-300 px-2 py-1.5 text-sm"
                                            />
                                        )}
                                    </div>
                                );
                            })}
                        </div>
                    )}
                </div>

                <button type="submit" disabled={processing} style={{ backgroundColor: '#059669', color: 'white', border: 'none', padding: '10px 20px', borderRadius: '6px', cursor: 'pointer', fontSize: '16px' }}>
                    {processing ? 'Оновлення...' : 'Оновити дані'}
                </button>
            </form>
        </div>
    );
}
