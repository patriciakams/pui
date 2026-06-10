import { useEffect, useState } from 'react';
import { useParams, Link } from 'react-router-dom';
import { fetchJson } from '../api/client';
import StatusBadge from '../components/StatusBadge';

export default function PublicationDetails() {
  const { id } = useParams();
  const [publication, setPublication] = useState(null);
  const [error, setError] = useState('');

  useEffect(() => {
    async function load() {
      try {
        const result = await fetchJson(`/api/publications/${id}`);
        setPublication(result.data ?? result);
      } catch (err) {
        setError(err.message);
      }
    }

    load();
  }, [id]);

  if (error) {
    return <div className="rounded-3xl border border-red-200 bg-red-50 p-6 text-red-700">{error}</div>;
  }

  if (!publication) {
    return <div className="rounded-3xl border border-slate-200 bg-slate-50 p-6 text-slate-500">Chargement de la publication...</div>;
  }

  return (
    <div className="space-y-6">
      <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <h2 className="text-2xl font-semibold text-slate-900">{publication.title}</h2>
            <div className="mt-2 flex flex-wrap items-center gap-3 text-sm text-slate-500">
              <span>{publication.category}</span>
              <StatusBadge status={publication.ai_status} />
            </div>
          </div>
          <Link to={`/publications/${id}/edit`} className="rounded-2xl bg-brand px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-dark">
            Modifier
          </Link>
        </div>

        
        {publication.image && (
          <img
            src={publication.image}
            alt={publication.title}
            className="mt-6 max-h-96 w-full rounded-2xl border border-slate-200 object-cover"
          />
        )}

        <div className="mt-6 space-y-4 text-sm leading-7 text-slate-700">
          <p className="whitespace-pre-wrap">{publication.content}</p>
          {publication.document_pdf && (
            <div className="rounded-2xl bg-slate-50 p-4 text-slate-700">
              Document joint :{' '}
              <a
                href={publication.document_pdf}
                target="_blank"
                rel="noreferrer"
                className="font-medium text-brand underline"
              >
                Télécharger / ouvrir
              </a>
            </div>
          )}
        </div>

        <div className="mt-6 flex flex-wrap gap-3 text-sm text-slate-500">
          <span>Auteur : {publication.author?.full_name}</span>
          <span>Créée le : {new Date(publication.created_at).toLocaleDateString()}</span>
        </div>
      </div>
    </div>
  );
}
