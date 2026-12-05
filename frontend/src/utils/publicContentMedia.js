export function normalizeYouTubeEmbedUrl(url) {
  if (typeof url !== 'string' || !url.trim()) return null

  let parsed
  try {
    parsed = new URL(url.trim())
  } catch {
    return null
  }

  if (!['http:', 'https:'].includes(parsed.protocol)) return null

  const allowedHosts = new Set(['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be'])
  if (!allowedHosts.has(parsed.hostname.toLowerCase())) return null

  let id
  if (parsed.hostname.toLowerCase() === 'youtu.be') {
    id = parsed.pathname.split('/').filter(Boolean)[0] || ''
  } else {
    id = parsed.searchParams.get('v') || ''
    if (!id) {
      const parts = parsed.pathname.split('/').filter(Boolean)
      if (['embed', 'shorts', 'live'].includes(parts[0])) id = parts[1] || ''
    }
  }

  return /^[A-Za-z0-9_-]{6,20}$/.test(id)
    ? `https://www.youtube.com/embed/${id}`
    : null
}

