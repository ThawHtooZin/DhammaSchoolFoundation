import { useCallback, useEffect, useMemo, useRef, useState } from 'react'
import { getCurrentUser, logoutUser } from '../services/authApi.js'
import { AuthContext } from './authContext.js'

export function AuthProvider({ children }) {
  const [user, setUser] = useState(null)
  const [status, setStatus] = useState('loading')
  const [error, setError] = useState('')
  const requestId = useRef(0)

  const refreshUser = useCallback(async () => {
    const currentRequestId = ++requestId.current
    setStatus('loading')
    setError('')

    try {
      const response = await getCurrentUser()
      if (currentRequestId !== requestId.current) return null
      setUser(response.user)
      setStatus('authenticated')
      return response.user
    } catch (requestError) {
      if (currentRequestId !== requestId.current) return null
      setUser(null)

      if (requestError.status === 401) {
        setStatus('guest')
        return null
      }

      setStatus('error')
      setError(requestError.message)
      return null
    }
  }, [])

  useEffect(() => {
    const currentRequestId = ++requestId.current
    let active = true

    getCurrentUser()
      .then((response) => {
        if (!active || currentRequestId !== requestId.current) return
        setUser(response.user)
        setStatus('authenticated')
      })
      .catch((requestError) => {
        if (!active || currentRequestId !== requestId.current) return
        setUser(null)

        if (requestError.status === 401) {
          setStatus('guest')
          return
        }

        setStatus('error')
        setError(requestError.message)
      })

    return () => {
      active = false
    }
  }, [])

  const setAuthenticatedUser = useCallback((authenticatedUser) => {
    requestId.current += 1
    setUser(authenticatedUser)
    setStatus('authenticated')
    setError('')
  }, [])

  const logout = useCallback(async () => {
    await logoutUser()
    requestId.current += 1
    setUser(null)
    setStatus('guest')
    setError('')
  }, [])

  const value = useMemo(
    () => ({ user, status, error, refreshUser, setAuthenticatedUser, logout }),
    [user, status, error, refreshUser, setAuthenticatedUser, logout],
  )

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>
}
