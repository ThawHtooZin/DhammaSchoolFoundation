import { normalizeYouTubeEmbedUrl } from './publicContentMedia.js'

export function getTotLessonMediaState({ mediaType, videoUrl, youtubeEmbedUrl, videoFailed = false }) {
  if (mediaType === 'youtube') {
    const url = normalizeYouTubeEmbedUrl(youtubeEmbedUrl)
    return url ? { type: 'youtube', url } : { type: 'unavailable' }
  }

  if (mediaType === 'video_upload' && typeof videoUrl === 'string' && videoUrl && !videoFailed) {
    return { type: 'video', url: videoUrl }
  }

  return { type: 'unavailable' }
}
