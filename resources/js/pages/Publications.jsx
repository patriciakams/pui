import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { fetchJson } from '../api/client';
import StatusBadge from '../components/StatusBadge';

export default function Publications() {
  const [publications, setPublications] = useState([]);
  const [meta, setMeta] = useState({});
  const [search, setSearch] = useState('');
  const [loading, setLoading] = useState(false);

  useEffect(() => {
    loadPublications();
  }, []);

  async function loadPublications(query = '') {
    setLoading(true);

    try {
      const payload = await fetchJson(`/api/publications?search=${encodeURIComponent(query)}&per_page=12`);
      setPublications(payload.data ?? []);
      setMeta(payload.meta ?? {});
    } catch {
      setPublications([]);
      setMeta({});
    } finally {
      setLoading(false);
    }
  }

  function handleSearch(event) {
    const value = event.target.value;
    setSearch(value);
    loadPublications(value);
  }

  return (
    <div className="space-y-6">
      <div className="flex flex-col gap-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h2 className="text-xl font-semibold text-slate-900">Publications</h2>
          <p className="text-sm text-slate-500">Recherche, filtre et consultation des publications du portail.</p>
        </div>
        <div className="flex flex-col gap-3 sm:flex-row sm:items-center">
          <input
            type="search"
            value={search}
            onChange={handleSearch}
            placeholder="Rechercher une publication..."
            className="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-brand focus:outline-none"
          />
          <Link to="/publications/create" className="inline-flex items-center justify-center rounded-2xl bg-brand px-4 py-3 text-sm font-semibold text-white transition hover:bg-brand-dark">
            Nouvelle publication
          </Link>
        </div>
      </div>

      <div className="grid gap-4 lg:grid-cols-2">
        {loading ? (
          <div className="rounded-3xl border border-slate-200 bg-slate-50 p-8 text-center text-slate-500">Chargement...</div>
        ) : publications.length === 0 ? (
          <div className="rounded-3xl border border-slate-200 bg-slate-50 p-8 text-center text-slate-500">Aucune publication trouvée.</div>
        ) : (
          publications.map((publication) => (
            <article key={publication.id} className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
              <div className="flex flex-wrap items-center justify-between gap-3">
                <div>
                  <h3 className="text-lg font-semibold text-slate-900">{publication.title}</h3>
                  <div className="mt-2 flex flex-wrap items-center gap-2 text-sm">
                    <span className="text-slate-500">{publication.category}</span>
                    <StatusBadge status={publication.ai_status} />
                  </div>
                </div>
                <span className="rounded-full bg-slate-100 px-3 py-1 text-xs uppercase tracking-wide text-slate-700">{publication.status}</span>
              </div>
              {publication.image && (
                <img
                  src={publication.image}
                  alt=""
                  className="mt-4 h-40 w-full rounded-2xl border border-slate-100 object-cover"
                />
              )}
              <p className="mt-4 text-sm leading-7 text-slate-600">{publication.content.slice(0, 140)}...</p>
              <div className="mt-5 flex items-center justify-between text-sm text-slate-500">
                <span>{publication.author?.full_name || 'Auteur inconnu'}</span>
                <Link to={`/publications/${publication.id}`} className="text-brand">Voir</Link>
              </div>
            </article>
          ))
        )}
      </div>
    </div>
  );
}
