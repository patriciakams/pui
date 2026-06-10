import { NavLink, Outlet } from 'react-router-dom';
import { clearAuth, getCurrentUser } from '../api/auth';
import { useNavigate } from 'react-router-dom';

const baseMenu = [
  { label: 'Dashboard', path: '/' },
  { label: 'Publications', path: '/publications' },
  { label: 'Notifications', path: '/notifications' },
  { label: 'Base officielle', path: '/official-database' },
  { label: 'Profil', path: '/profile' },
];

export default function Layout() {
  const navigate = useNavigate();
  const user = getCurrentUser();

  const handleLogout = () => {
    clearAuth();
    navigate('/login');
  };

  const menu = user?.role === 'ADMIN' ? [...baseMenu, { label: 'Administration', path: '/administration' }] : baseMenu;

  return (
    <div className="min-h-screen bg-slate-50 text-slate-900">
      <header className="border-b border-slate-200 bg-white shadow-sm">
        <div className="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6">
          <div>
            <h1 className="text-xl font-semibold text-slate-900">PORTAIL UNIVERSITAIRE INTELLIGENT</h1>
            <p className="text-sm text-slate-500">Tableau de bord et administration centralisée</p>
          </div>
          <div className="flex items-center gap-4">
            <span className="rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700">
              {user?.full_name || 'Utilisateur'}
            </span>
            <button onClick={handleLogout} className="rounded-lg bg-brand px-4 py-2 text-sm text-white transition hover:bg-brand-dark">
              Déconnexion
            </button>
          </div>
        </div>
      </header>

      <main className="mx-auto grid max-w-7xl gap-6 px-4 py-6 sm:px-6 lg:grid-cols-[280px_1fr]">
        <aside className="space-y-3 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
          <div className="text-sm text-slate-500">Navigation</div>
          <nav className="space-y-2">
            {menu.map((item) => (
              <NavLink
                key={item.path}
                to={item.path}
                className={({ isActive }) =>
                  `block rounded-2xl px-4 py-3 text-sm font-medium transition ${isActive ? 'bg-brand text-white' : 'text-slate-700 hover:bg-slate-100'}`
                }
              >
                {item.label}
              </NavLink>
            ))}
          </nav>
        </aside>

        <section className="space-y-6">
          <Outlet />
        </section>
      </main>

      <footer className="border-t border-slate-200 bg-white py-4 text-center text-sm text-slate-500">
        © {new Date().getFullYear()} PUI — Portail Universitaire Intelligent
      </footer>
    </div>
  );
}
