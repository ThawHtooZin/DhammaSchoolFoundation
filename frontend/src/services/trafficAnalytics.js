let lastPath = null

export function resetTrafficTracking() {
  lastPath = null
}

export function recordTrafficView(pathname) {
  if (lastPath === pathname) return
  lastPath = pathname

  const base = (import.meta.env?.VITE_API_BASE_URL || '/api').replace(/\/$/, '')
  // No path, account details or browser-supplied IP is sent.
  fetch(`${base}/site-analytics/views`, {
    method: 'POST',
    credentials: 'omit',
    keepalive: true,
  }).catch(() => {
    // Analytics must never interrupt navigation.
  })
}
