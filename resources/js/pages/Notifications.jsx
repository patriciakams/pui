import { useEffect, useState } from 'react';
import { fetchJson } from '../api/client';

export default function Notifications() {
  const [notifications, setNotifications] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    async function load() {
      const payload = await fetchJson('/api/notifications');
      setNotifications(payload.data);
      setLoading(false);
    }

    load();
  }, []);

  return (
    <div className="space-y-6">
      <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 className="text-xl font-semibold text-slate-900">Notifications</h2>
        <p className="mt-1 text-sm text-slate-500">Vos alertes internes et décisions IA.</p>
      </div>

      <div className="grid gap-4">
        {loading ? (
          <div className="rounded-3xl border border-slate-200 bg-slate-50 p-8 text-center text-slate-500">Chargement...</div>
        ) : notifications.length === 0 ? (
          <div className="rounded-3xl border border-slate-200 bg-slate-50 p-8 text-center text-slate-500">Aucune notification.</div>
        ) : (
          notifications.map((notification) => (
            <article key={notification.id} className={`rounded-3xl border p-5 shadow-sm ${notification.is_read ? 'border-slate-200 bg-white' : 'border-brand bg-brand/5'}`}>
              <div className="flex items-center justify-between gap-3">
                <span className="text-sm font-semibold text-slate-900">{notification.type}</span>
                <span className="text-xs uppercase tracking-wide text-slate-500">{notification.created_at}</span>
              </div>
              <p className="mt-3 text-sm text-slate-700">{notification.message}</p>
            </article>
          ))
        )}
      </div>
    </div>
  );
}
