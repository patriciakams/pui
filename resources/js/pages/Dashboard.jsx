import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { fetchJson } from '../api/client';
import { getCurrentUser } from '../api/auth';

export default function Dashboard() {
  const user = getCurrentUser();
  const isAdmin = user?.role === 'ADMIN';
  const [stats, setStats] = useState(null);
  const [overview, setOverview] = useState(null);
  const [error, setError] = useState('');

  useEffect(() => {
    if (!isAdmin) {
      return;
    }

    async function load() {
      try {
        setStats(await fetchJson('/api/admin/stats'));
        setOverview(await fetchJson('/api/admin/overview'));
      } catch (err) {
        setError(err.message);
      }
    }

    load();
  }, [isAdmin]);

  if (!isAdmin) {
    return (
      <div className="space-y-6">
        <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
          <h2 className="text-xl font-semibold text-slate-900">Bienvenue, {user?.full_name || 'utilisateur'}</h2>
          <p className="mt-2 text-sm text-slate-500">
            Consultez les publications, gérez vos notifications et mettez à jour votre profil depuis le menu.
          </p>
          <div className="mt-6 flex flex-wrap gap-3">
            <Link
              to="/publications"
              className="rounded-2xl bg-brand px-5 py-3 text-sm font-semibold text-white transition hover:bg-brand-dark"
            >
              Voir les publications
            </Link>
            <Link
              to="/publications/create"
              className="rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
            >
              Créer une publication
            </Link>
          </div>
        </div>
      </div>
    );
  }

  return (
    <div className="space-y-6">
      <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div className="flex items-center justify-between">
          <div>
            <h2 className="text-xl font-semibold text-slate-900">Tableau de bord</h2>
            <p className="mt-1 text-sm text-slate-500">Aperçu des indicateurs de votre portail.</p>
          </div>
        </div>

        {error ? (
          <div className="mt-6 rounded-2xl bg-amber-50 p-4 text-sm text-amber-700">{error}</div>
        ) : stats ? (
          <div className="mt-6 grid gap-4 sm:grid-cols-3">
            {[
              ['Utilisateurs', stats.users_count],
              ['Publications', stats.publications_count],
              ['Commentaires', stats.comments_count],
              ['Confirmées', stats.publications_confirmed],
              ['Rejetées', stats.publications_rejected],
              ['Notifications', stats.notifications_count],
            ].map(([label, value]) => (
              <div key={label} className="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                <div className="text-sm text-slate-500">{label}</div>
                <div className="mt-3 text-3xl font-semibold text-slate-900">{value}</div>
              </div>
            ))}
          </div>
        ) : (
          <div className="mt-6 text-sm text-slate-500">Chargement...</div>
        )}
      </div>

      {overview && (
        <div className="grid gap-4 lg:grid-cols-3">
          <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 className="text-lg font-semibold text-slate-900">Publications par mois</h3>
            <div className="mt-4 space-y-3 text-sm text-slate-700">
              {overview.publications_by_month.map((item) => (
                <div key={item.month} className="flex items-center justify-between border-b border-slate-100 pb-3">
                  <span>{item.month}</span>
                  <span className="font-semibold">{item.total}</span>
                </div>
              ))}
            </div>
          </div>

          <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 className="text-lg font-semibold text-slate-900">Utilisateurs par rôle</h3>
            <div className="mt-4 space-y-3 text-sm text-slate-700">
              {overview.users_by_role.map((item) => (
                <div key={item.role} className="flex items-center justify-between border-b border-slate-100 pb-3">
                  <span>{item.role}</span>
                  <span className="font-semibold">{item.total}</span>
                </div>
              ))}
            </div>
          </div>

          <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h3 className="text-lg font-semibold text-slate-900">Décisions IA</h3>
            <div className="mt-4 space-y-3 text-sm text-slate-700">
              {overview.ai_decisions.map((item) => (
                <div key={item.decision} className="flex items-center justify-between border-b border-slate-100 pb-3">
                  <span>{item.decision}</span>
                  <span className="font-semibold">{item.total}</span>
                </div>
              ))}
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
