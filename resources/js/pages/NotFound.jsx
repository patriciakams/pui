import { Link } from 'react-router-dom';

export default function NotFound() {
  return (
    <div className="flex min-h-[70vh] items-center justify-center px-4 py-12">
      <div className="rounded-3xl border border-slate-200 bg-white p-12 text-center shadow-sm">
        <h1 className="text-4xl font-bold text-slate-900">404</h1>
        <p className="mt-4 text-lg text-slate-600">Page introuvable</p>
        <Link to="/" className="mt-6 inline-flex rounded-2xl bg-brand px-5 py-3 text-sm font-semibold text-white hover:bg-brand-dark">
          Retour au tableau de bord
        </Link>
      </div>
    </div>
  );
}
