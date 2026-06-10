import { useState } from 'react';
import { useNavigate, Link } from 'react-router-dom';
import { fetchJson } from '../api/client';
import { saveAuth } from '../api/auth';

export default function Register() {
  const [form, setForm] = useState({
    first_name: '',
    last_name: '',
    email: '',
    password: '',
    password_confirmation: '',
  });
  const [error, setError] = useState('');
  const navigate = useNavigate();

  async function handleSubmit(event) {
    event.preventDefault();
    setError('');

    try {
      const response = await fetchJson('/api/auth/register', {
        method: 'POST',
        body: JSON.stringify(form),
      });

      saveAuth(response.token, response.user);
      navigate('/');
    } catch (err) {
      setError(err.message);
    }
  }

  function handleChange(event) {
    setForm((prev) => ({ ...prev, [event.target.name]: event.target.value }));
  }

  return (
    <div className="min-h-screen bg-slate-50 flex items-center justify-center px-4 py-12">
      <div className="w-full max-w-md rounded-3xl bg-white p-8 shadow-lg">
        <h1 className="text-2xl font-semibold text-slate-900">Inscription</h1>
        <p className="mt-2 text-sm text-slate-500">Créez votre compte pour accéder au portail.</p>

        <form className="mt-8 space-y-6" onSubmit={handleSubmit}>
          {error && <div className="rounded-2xl bg-red-50 p-3 text-sm text-red-700">{error}</div>}

          <div className="grid gap-4 md:grid-cols-2">
            <label className="block">
              <span className="text-sm font-medium text-slate-700">Prénom</span>
              <input name="first_name" value={form.first_name} onChange={handleChange} required className="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 p-3 text-sm focus:border-brand focus:outline-none" />
            </label>
            <label className="block">
              <span className="text-sm font-medium text-slate-700">Nom</span>
              <input name="last_name" value={form.last_name} onChange={handleChange} required className="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 p-3 text-sm focus:border-brand focus:outline-none" />
            </label>
          </div>

          <label className="block">
            <span className="text-sm font-medium text-slate-700">Email</span>
            <input name="email" type="email" value={form.email} onChange={handleChange} required className="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 p-3 text-sm focus:border-brand focus:outline-none" />
          </label>

          <label className="block">
            <span className="text-sm font-medium text-slate-700">Mot de passe</span>
            <input name="password" type="password" value={form.password} onChange={handleChange} required className="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 p-3 text-sm focus:border-brand focus:outline-none" />
          </label>

          <label className="block">
            <span className="text-sm font-medium text-slate-700">Confirmer le mot de passe</span>
            <input name="password_confirmation" type="password" value={form.password_confirmation} onChange={handleChange} required className="mt-2 w-full rounded-2xl border border-slate-200 bg-slate-50 p-3 text-sm focus:border-brand focus:outline-none" />
          </label>

          <button
            type="submit"
            className="w-full rounded-2xl bg-brand px-4 py-3 text-sm font-semibold text-white transition hover:bg-brand-dark"
          >
            Créer un compte
          </button>
        </form>

        <p className="mt-6 text-center text-sm text-slate-500">
          Vous avez déjà un compte ? <Link to="/login" className="text-brand">Se connecter</Link>
        </p>
      </div>
    </div>
  );
}
