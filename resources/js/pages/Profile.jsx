import { getCurrentUser } from '../api/auth';

export default function Profile() {
  const user = getCurrentUser();

  return (
    <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
      <div>
        <h2 className="text-xl font-semibold text-slate-900">Mon profil</h2>
        <p className="mt-1 text-sm text-slate-500">Vos informations personnelles et votre rôle.</p>
      </div>

      <div className="mt-6 grid gap-4 sm:grid-cols-2">
        <div className="rounded-3xl border border-slate-200 bg-slate-50 p-5">
          <h3 className="text-sm font-medium text-slate-500">Nom</h3>
          <p className="mt-2 text-lg font-semibold text-slate-900">{user?.full_name}</p>
        </div>
        <div className="rounded-3xl border border-slate-200 bg-slate-50 p-5">
          <h3 className="text-sm font-medium text-slate-500">Email</h3>
          <p className="mt-2 text-lg font-semibold text-slate-900">{user?.email}</p>
        </div>
        <div className="rounded-3xl border border-slate-200 bg-slate-50 p-5">
          <h3 className="text-sm font-medium text-slate-500">Département</h3>
          <p className="mt-2 text-lg font-semibold text-slate-900">{user?.department || 'Non renseigné'}</p>
        </div>
        <div className="rounded-3xl border border-slate-200 bg-slate-50 p-5">
          <h3 className="text-sm font-medium text-slate-500">Rôle</h3>
          <p className="mt-2 text-lg font-semibold text-slate-900">{user?.role}</p>
        </div>
      </div>
    </div>
  );
}
