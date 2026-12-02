import { Navigate, useLocation } from 'react-router-dom'
import { useAuth } from './useAuth.js'

export default function RequireAuth({ children }) {
  const { status, error, refreshUser } = useAuth()
  const location = useLocation()

  if (status === 'loading') {
    return (
      <main className="grid min-h-screen place-items-center bg-[#f5f8f4] text-green-900">
        <p role="status">Checking your account...</p>
      </main>
    )
  }

  if (status === 'error') {
    return (
      <main className="grid min-h-screen place-items-center bg-[#f5f8f4] px-4">
        <div className="max-w-md rounded-2xl bg-white p-8 text-center shadow">
          <h1 className="text-xl font-bold text-green-950">Account unavailable</h1>
          <p className="mt-2 text-sm text-gray-600">{error}</p>
          <button
            type="button"
            onClick={refreshUser}
            className="mt-5 rounded-lg bg-green-800 px-5 py-2.5 font-semibold text-white hover:bg-green-900"
          >
            Try again
          </button>
        </div>
      </main>
    )
  }

  if (status !== 'authenticated') {
    return <Navigate to="/login" replace state={{ from: location }} />
  }

  return children
}
