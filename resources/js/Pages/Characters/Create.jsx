import { Link, useForm } from '@inertiajs/react';

export default function Create() {
    const { data, setData, post, processing } = useForm({
        first_name: '',
        last_name: '',
        alias: '',
        status: 'alive',
        biography: '',
    });

    const submit = (e) => {
        e.preventDefault(); // Зупиняємо стандартне відправлення форми
        post('/characters'); // Відправляємо POST-запит на Laravel
    };

    return (
        <div style={{ maxWidth: '600px', margin: '40px auto', padding: '30px', background: 'white', borderRadius: '12px', fontFamily: 'sans-serif' }}>
            <Link href="/characters" style={{ color: '#2563eb', textDecoration: 'none' }}>← Назад до списку</Link>

            <h2 style={{ marginTop: '20px' }}>Додати нового персонажа</h2>

            <form onSubmit={submit} style={{ display: 'flex', flexDirection: 'column', gap: '15px' }}>
                <div>
                    <label style={{ display: 'block', fontWeight: 'bold', marginBottom: '5px' }}>Ім'я (обов'язково)</label>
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

                <button type="submit" disabled={processing} style={{ backgroundColor: '#2563eb', color: 'white', border: 'none', padding: '10px 20px', borderRadius: '6px', cursor: 'pointer', fontSize: '16px', opacity: processing ? 0.7 : 1 }}>
                    {processing ? 'Збереження...' : 'Зберегти персонажа'}
                </button>
            </form>
        </div>
    );
}
