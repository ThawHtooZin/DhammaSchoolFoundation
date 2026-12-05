import { useState } from 'react'
import { normalizeYouTubeEmbedUrl } from '../utils/publicContentMedia.js'

export function PublicImage({ src, alt, className = '' }) {
  const fallback = '/images/item-placeholder.svg'
  const original = src || fallback
  const [failedSource, setFailedSource] = useState(null)
  const source = failedSource === original ? fallback : original

  return (
    <img
      alt={alt}
      className={className}
      decoding="async"
      loading="lazy"
      onError={() => original !== fallback && setFailedSource(original)}
      src={source}
    />
  )
}

export function YouTubeEmbed({ embedUrl, videoUrl, title = 'Activity video' }) {
  const safeEmbedUrl = normalizeYouTubeEmbedUrl(embedUrl)
  const safeVideoUrl = normalizeYouTubeEmbedUrl(videoUrl)
    ? videoUrl
    : null

  if (!safeEmbedUrl) {
    return (
      <div className="flex aspect-video items-center justify-center rounded-xl border border-green-100 bg-green-50 px-6 text-center">
        <div>
          <p className="font-medium text-green-950">This video cannot be embedded.</p>
          {safeVideoUrl && (
            <a
              className="mt-2 inline-block text-sm font-semibold text-green-800 underline"
              href={safeVideoUrl}
              rel="noopener noreferrer"
              target="_blank"
            >
              Open video on YouTube
            </a>
          )}
        </div>
      </div>
    )
  }

  return (
    <div className="aspect-video overflow-hidden rounded-xl border border-green-100 bg-black">
      <iframe
        allow="accelerometer; encrypted-media; picture-in-picture; fullscreen"
        allowFullScreen
        className="h-full w-full"
        loading="lazy"
        referrerPolicy="strict-origin-when-cross-origin"
        src={safeEmbedUrl}
        title={title}
      />
    </div>
  )
}
