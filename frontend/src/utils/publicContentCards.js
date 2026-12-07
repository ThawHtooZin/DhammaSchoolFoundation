export function getPublicContentThumbnail(content) {
  if (!content || typeof content !== 'object') return null

  if (typeof content.thumbnail_url === 'string' && content.thumbnail_url.trim()) {
    return content.thumbnail_url
  }

  if (typeof content.image_url === 'string' && content.image_url.trim()) {
    return content.image_url
  }

  return null
}
