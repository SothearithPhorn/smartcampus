import { useEffect, useState } from 'react'
import api from '../api'

export default function Dashboard() {
  const [stats, setStats] = useState(null)
  const [error, setError] = useState('')

  useEffect(() => {
    api.get('/dashboard')
      .then((res) => setStats(res.data.stats))
      .catch(() => setError('Could not load the dashboard.'))
  }, [])

  if (error) return <p className="text-red-700">{error}</p>
  if (!stats) return <p>Loading...</p>

  return (
    <div>
      <h1 className="mb-4 text-2xl font-bold">Dashboard</h1>
      <div className="grid gap-4 sm:grid-cols-3">
        {Object.entries(stats).map(([label, value]) => (
          <div key={label} className="rounded-lg bg-white p-6 shadow">
            <p className="text-gray-500">{label}</p>
            <p className="text-3xl font-bold text-blue-600">{value}</p>
          </div>
        ))}
      </div>
    </div>
  )
}