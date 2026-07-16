import { useEffect, useState } from 'react';
import { fetchJson } from '../api/client';
import axios from 'axios';

export default function Administration() {
  const [overview, setOverview] = useState(null);
  const [error, setError] = useState('');

  useEffect(() => {
    async function load() {
      try {
        const data = await fetchJson('/api/admin/overview');
        setOverview(data);
      } catch (err) {
        setError(err.message);
      }
    }
    load();
  }, []);


  const retrainModel = async () => {

    try {

        const response = await axios.post('/api/admin/retrain-model');

        alert(response.data.message);

    } catch (e) {

        alert("Erreur lors du réentraînement.");

    }

}


  return (

    
    <div className="space-y-6">
      <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 className="text-xl font-semibold text-slate-900">Administration</h2>
        <p className="mt-1 text-sm text-slate-500">Gestion des sources officielles et consultation des rapports IA.</p>
       <div className="mt-4">
        <button
            onClick={retrainModel}
            className="rounded-xl bg-green-600 px-4 py-2 text-white hover:bg-green-700"
        >
            Réentraîner le modèle IA
        </button>
    </div>
      </div>

      {error && <div className="rounded-3xl border border-red-200 bg-red-50 p-6 text-red-700">{error}</div>}

      {overview ? (
        <div className="grid gap-4 lg:grid-cols-3">
          <div className="rounded-3xl border border-slate-200 bg-slate-50 p-6">
            <h3 className="text-sm font-semibold text-slate-900">Publications par mois</h3>
            <div className="mt-4 space-y-3 text-sm text-slate-700">
              {overview.publications_by_month.map((item) => (
                <div key={item.month} className="flex items-center justify-between border-b border-slate-200 pb-3">
                  <span>{item.month}</span>
                  <span>{item.total}</span>
                </div>
              ))}
            </div>
          </div>

          <div className="rounded-3xl border border-slate-200 bg-slate-50 p-6">
            <h3 className="text-sm font-semibold text-slate-900">Utilisateurs par rôle</h3>
            <div className="mt-4 space-y-3 text-sm text-slate-700">
              {overview.users_by_role.map((item) => (
                <div key={item.role} className="flex items-center justify-between border-b border-slate-200 pb-3">
                  <span>{item.role}</span>
                  <span>{item.total}</span>
                </div>
              ))}
            </div>
          </div>

          <div className="rounded-3xl border border-slate-200 bg-slate-50 p-6">
            <h3 className="text-sm font-semibold text-slate-900">Décisions IA</h3>
            <div className="mt-4 space-y-3 text-sm text-slate-700">
              {overview.ai_decisions.map((item) => (
                <div key={item.decision} className="flex items-center justify-between border-b border-slate-200 pb-3">
                  <span>{item.decision}</span>
                  <span>{item.total}</span>
                </div>
                
              ))}
            </div>
          </div>
        </div>
      ) : (
        <div className="rounded-3xl border border-slate-200 bg-slate-50 p-6 text-slate-500">Chargement des données administratives...</div>
      )}
    </div>
  );
}
