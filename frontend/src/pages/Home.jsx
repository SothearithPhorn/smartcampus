import { useAuth } from '../AuthContext'

export default function Home() {
  const { user, logout } = useAuth()

  return (
    <div className="p-8">
      <h1 className="text-2xl font-bold">Welcome, {user.name}</h1>
      <p className="my-2">Role: {user.role}</p>
      <button onClick={logout} className="rounded bg-red-600 px-4 py-2 text-white">Logout</button>
    </div>
  )
}