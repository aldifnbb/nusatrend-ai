import { useState, useEffect } from 'react'
import api from '../services/api'

export function useData(url) {
  const [revision, setRevision] = useState(0)
  const [result, setResult] = useState({})
  useEffect(() => {
    if (!url) return
    const controller = new AbortController()
    api
      .get(url, { signal: controller.signal })
      .then((data) => {
        if (!controller.signal.aborted) setResult({ url, revision, data })
      })
      .catch((error) => {
        if (!controller.signal.aborted) setResult({ url, revision, error: error.message })
      })
    return () => controller.abort()
  }, [url, revision])
  const pending = result.url !== url || result.revision !== revision
  return {
    loading: Boolean(url) && pending,
    data: pending ? null : result.data,
    error: pending ? null : result.error,
    reload: () => setRevision((v) => v + 1),
  }
}

export function useAction() {
  const [busy, setBusy] = useState(false)
  const [error, setError] = useState('')
  const run = async (handler) => {
    if (busy) return
    setBusy(true)
    setError('')
    try {
      await handler()
    } catch (e) {
      setError(e.message)
    } finally {
      setBusy(false)
    }
  }
  return { run, error, busy }
}
