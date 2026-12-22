import { useEffect, useState } from 'react'
import { publicContentRequest } from '../services/publicContentApi.js'

export function usePublicDirectory(path) {
  const [state, setState] = useState({ data: [], loading: true, error: false })
  const [attempt, setAttempt] = useState(0)

  useEffect(() => {
    const controller = new AbortController()
    publicContentRequest(path, controller.signal)
      .then((payload) => {
        if (!Array.isArray(payload?.data)) throw new Error('Invalid directory response.')
        if (!controller.signal.aborted) setState({ data: payload.data, loading: false, error: false })
      })
      .catch(() => {
        if (!controller.signal.aborted) setState({ data: [], loading: false, error: true })
      })
    return () => controller.abort()
  }, [path, attempt])

  function retry() {
    setState((current) => ({ ...current, loading: true, error: false }))
    setAttempt((current) => current + 1)
  }

  return { ...state, retry }
}
