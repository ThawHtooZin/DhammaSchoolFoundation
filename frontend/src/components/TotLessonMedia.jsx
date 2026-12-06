import { useState } from 'react'
import { getTotLessonMediaState } from '../utils/totLessonMedia.js'

export default function TotLessonMedia({ mediaType, videoUrl, youtubeEmbedUrl, title }) {
  const [videoFailed, setVideoFailed] = useState(false)
  const media = getTotLessonMediaState({ mediaType, videoUrl, youtubeEmbedUrl, videoFailed })

  if (media.type === 'youtube') {
    return (
      <div className="aspect-video overflow-hidden rounded-xl border border-green-100 bg-black">
        <iframe allow="accelerometer; encrypted-media; picture-in-picture; fullscreen" allowFullScreen className="h-full w-full" loading="lazy" referrerPolicy="strict-origin-when-cross-origin" src={media.url} title={`${title} YouTube lesson`} />
      </div>
    )
  }

  if (media.type === 'video') {
    return <video className="aspect-video w-full rounded-xl bg-black" controls preload="metadata" src={media.url} onError={() => setVideoFailed(true)}>Your browser does not support HTML5 video.</video>
  }

  if (mediaType === 'youtube') {
    return <div className="flex aspect-video items-center justify-center rounded-xl border border-green-100 bg-green-50 text-green-950">This YouTube lesson is unavailable.</div>
  }

  return <div className="flex aspect-video items-center justify-center rounded-xl border border-green-100 bg-green-50 text-center text-green-950">The uploaded video is unavailable.</div>
}
