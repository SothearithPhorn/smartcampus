import { createContext, useContext, useEffect, useState } from 'react'
import api from './api'

const AuthContext = createContext(null)

export function AuthProvider({ children }) {
  const [user, setUser] = useState(null)
  const [loading, setLoading] = useState(() => !!sessionStorage.getItem('token'))

  useEffect(() => {
    if (!sessionStorage.getItem('token')) return
    api.get('/me')
      .then((res) => setUser(res.data))
      .catch(() => sessionStorage.removeItem('token'))
      .finally(() => setLoading(false))
  }, [])

  async function login(email, password) {
    const { data } = await api.post('/login', { email, password })
    sessionStorage.setItem('token', data.token)
    setUser(data.user)
  }

  async function logout() {
    try {
      await api.post('/logout')
    } finally {
      sessionStorage.removeItem('token')
      setUser(null)
    }
  }

  return (
    <AuthContext.Provider value={{ user, loading, login, logout }}>
      {children}
    </AuthContext.Provider>
  )
}
// eslint-disable-next-line
export const useAuth = () => useContext(AuthContext)