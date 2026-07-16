import { useEffect, useState } from 'react';
import { fetchJson } from '../api/client';

export default function OfficialDatabase() {
  const [items, setItems] = useState([]);
  const [loading, setLoading] = useState(true);
  const [query, setQuery] = useState('');
const [title, setTitle] = useState('');
const [content, setContent] = useState('');
const [source, setSource] = useState('');
const [validationDate, setValidationDate] = useState('');



  useEffect(() => {
    async function load() {
      const payload = await fetchJson(`/api/official-information?search=${encodeURIComponent(query)}&per_page=12`);
      setItems(payload.data);
      setLoading(false);
    }

    load();
  }, [query]);
  async function addInformation() {

    try {

        await fetchJson('/api/official-information', {

            method: 'POST',

            body: JSON.stringify({

                title,
                content,
                source,
                validation_date: validationDate

            })

        });

        alert("Information ajoutée avec succès.");

        setTitle('');
        setContent('');
        setSource('');
        setValidationDate('');

        const payload = await fetchJson(`/api/official-information?search=${encodeURIComponent(query)}&per_page=12`);
        setItems(payload.data);

    } catch (e) {

        alert(e.message);

    }

}

  
  return (
    <div className="space-y-6">
      <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <h2 className="text-xl font-semibold text-slate-900">Base de données officielle</h2>
            <p className="mt-1 text-sm text-slate-500">Consultez les informations validées par les administrateurs.</p>
          </div>
          <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">

<h2 className="text-xl font-semibold">
Ajouter une information officielle
</h2>

<div className="space-y-4 mt-5">

<input
className="w-full border rounded p-3"
placeholder="Titre"
value={title}
onChange={(e)=>setTitle(e.target.value)}
/>

<textarea
className="w-full border rounded p-3"
placeholder="Contenu"
value={content}
onChange={(e)=>setContent(e.target.value)}
/>

<input
className="w-full border rounded p-3"
placeholder="Source"
value={source}
onChange={(e)=>setSource(e.target.value)}
/>

<input
type="date"
className="w-full border rounded p-3"
value={validationDate}
onChange={(e)=>setValidationDate(e.target.value)}
/>

<button
onClick={addInformation}
className="bg-blue-600 text-white px-5 py-3 rounded"
>

Ajouter

</button>

</div>

</div>

          <input
            type="search"
            value={query}
            onChange={(e) => setQuery(e.target.value)}
            placeholder="Rechercher une source officielle..."
            className="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-brand focus:outline-none"
          />
        </div>
      </div>

      {loading ? (
        <div className="rounded-3xl border border-slate-200 bg-slate-50 p-8 text-center text-slate-500">Chargement...</div>
      ) : items.length === 0 ? (
        <div className="rounded-3xl border border-slate-200 bg-slate-50 p-8 text-center text-slate-500">Aucune information officielle trouvée.</div>
      ) : (
        <div className="grid gap-4 lg:grid-cols-2">
          {items.map((item) => (
            <article key={item.id} className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
              <h3 className="text-lg font-semibold text-slate-900">{item.title}</h3>
              <p className="mt-3 text-sm text-slate-600">{item.content.slice(0, 160)}...</p>
              <div className="mt-4 flex items-center justify-between text-sm text-slate-500">
                <span>Source: {item.source}</span>
                <span>{item.validation_date ? new Date(item.validation_date).toLocaleDateString() : 'Non validé'}</span>
              </div>
            </article>
          ))}
        </div>
      )}
    </div>
  );
}
