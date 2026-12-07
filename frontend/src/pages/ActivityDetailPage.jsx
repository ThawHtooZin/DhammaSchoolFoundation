import { useEffect, useState } from 'react'
import { Link, useParams } from 'react-router-dom'
import PageLayout from '../components/PageLayout.jsx'
import { ContentMediaGallery } from '../components/ContentMediaGallery.jsx'
import { fetchActivity } from '../services/activitiesApi.js'
import { getPublicContentThumbnail } from '../utils/publicContentCards.js'

function activityMedia(activity) {
  if (Array.isArray(activity.media) && activity.media.length > 0) {
    return activity.media
  }

  const thumbnail = getPublicContentThumbnail(activity)
  if (thumbnail) return [{ kind: 'image', url: thumbnail, sort_order: 0 }]

  const videoUrl = activity.video_url || activity.youtube_embed_url
  return videoUrl ? [{ kind: 'video', url: videoUrl, sort_order: 0 }] : []
}

export default function ActivityDetailPage() {
  const { id } = useParams()
  const [activity, setActivity] = useState(null)
  const [status, setStatus] = useState('loading')
  const [errorMessage, setErrorMessage] = useState('')

  useEffect(() => {
    const controller = new AbortController()
    fetchActivity(id, controller.signal)
      .then((result) => {
        if (!controller.signal.aborted) {
          setActivity(result)
          setStatus('success')
        }
      })
      .catch((error) => {
        if (controller.signal.aborted || error.name === 'AbortError') return
        setErrorMessage(error.message)
        setStatus(error.status === 404 ? 'not-found' : 'error')
      })
    return () => controller.abort()
  }, [id])

  return (
    <PageLayout title="Activity" breadcrumbItems={['Activities', 'Detail']} showBanner={false}>
      <section className="min-h-[70vh] bg-[#f4f7f5] py-6 sm:py-8">
        <div className="mx-auto w-[calc(100%-24px)] max-w-[780px] sm:w-[calc(100%-32px)]">
          <Link className="mb-4 inline-flex text-sm font-semibold text-[#087443] hover:underline" to="/activities">
            ← Back to activities
          </Link>
        {status === 'loading' ? (
          <div role="status" className="rounded-[20px] border border-[#e3ebe5] bg-white px-6 py-12 text-center text-[#6c7b72] shadow-sm">Loading activity...</div>
        ) : status === 'not-found' ? (
          <div className="rounded-[20px] border border-[#e3ebe5] bg-white px-6 py-12 text-center shadow-sm">
            <h1 className="text-xl font-bold text-[#16231c]">Activity not found</h1>
            <p className="mt-2 text-[#6c7b72]">It may be inactive or removed.</p>
          </div>
        ) : status === 'error' ? (
          <div className="rounded-[20px] border border-red-100 bg-white px-6 py-12 text-center shadow-sm">
            <p role="alert" className="text-[#435148]">{errorMessage}</p>
          </div>
        ) : (
          <article className="rounded-[20px] border border-[#e3ebe5] bg-white p-4 shadow-[0_3px_14px_rgba(22,35,28,0.06)] sm:p-6">
            <header className="flex flex-wrap items-center justify-between gap-3">
              <span className="rounded-full bg-[#f2f8f4] px-3 py-1 text-xs font-semibold text-[#075a36]">Activity</span>
              <p className="shrink-0 whitespace-nowrap text-[0.82rem] text-[#6c7b72]">
                {activity.created_at ? new Date(activity.created_at).toLocaleDateString() : ''}
              </p>
            </header>
            <h1 className="mt-3 text-[clamp(1.35rem,2.5vw,2rem)] font-[750] leading-[1.35] text-[#16231c]">{activity.title}</h1>
            {activity.description && (
              <p className="mt-3 whitespace-pre-line text-base leading-[1.8] text-[#435148]">{activity.description}</p>
            )}
            <div className="mt-5">
              <ContentMediaGallery media={activityMedia(activity)} title={activity.title} />
            </div>
          </article>
        )}
        </div>
      </section>
    </PageLayout>
  )
}
