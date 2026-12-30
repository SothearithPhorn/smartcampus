import { NavLink, Outlet } from 'react-router-dom'
import { useAuth } from '../AuthContext'

const links = [
  { to: '/', label: 'Dashboard', roles: ['admin', 'lecturer', 'student'] },
]

export default function Layout() {
  const { user, logout } = useAuth()

  return (
    <div className="flex min-h-screen bg-gray-100">
      <aside className="w-56 bg-blue-900 p-4 text-white">
        <h2 className="mb-6 text-xl font-bold">SmartCampus</h2>
        <nav className="space-y-1">
          {links.filter((link) => link.roles.includes(user.role)).map((link) => (
            <NavLink key={link.to} to={link.to} end
              className={({ isActive }) => `block rounded p-2 ${isActive ? 'bg-blue-700' : 'hover:bg-blue-800'}`}>
              {link.label}
            </NavLink>
          ))}
        </nav>
      </aside>

      <div className="flex-1">
        <header className="flex items-center justify-between bg-white p-4 shadow">
          <span>{user.name} ({user.role})</span>
          <button onClick={logout} className="rounded bg-red-600 px-4 py-2 text-white">Logout</button>
        </header>
        <main className="p-6">
          <Outlet />
        </main>
      </div>
    </div>
  )
}