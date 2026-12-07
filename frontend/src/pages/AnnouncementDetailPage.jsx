import { useEffect, useState } from 'react'
import { Link, useParams } from 'react-router-dom'
import PageLayout from '../components/PageLayout.jsx'
import { ContentMediaGallery } from '../components/ContentMediaGallery.jsx'
import { fetchAnnouncement } from '../services/announcementsApi.js'
import { getPublicContentThumbnail } from '../utils/publicContentCards.js'

function announcementMedia(announcement) {
  if (Array.isArray(announcement.media) && announcement.media.length > 0) {
    return announcement.media
  }

  const thumbnail = getPublicContentThumbnail(announcement)
  return thumbnail ? [{ kind: 'image', url: thumbnail, sort_order: 0 }] : []
}

export default function AnnouncementDetailPage() {
  const { id } = useParams()
  const [announcement, setAnnouncement] = useState(null)
  const [status, setStatus] = useState('loading')
  const [errorMessage, setErrorMessage] = useState('')

  useEffect(() => {
    const controller = new AbortController()
    fetchAnnouncement(id, controller.signal)
      .then((result) => {
        if (!controller.signal.aborted) {
          setAnnouncement(result)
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
    <PageLayout title="Announcement" breadcrumbItems={['Announcements', 'Detail']} showBanner={false}>
      <section className="min-h-[70vh] bg-[#f4f7f5] py-6 sm:py-8">
        <div className="mx-auto w-[calc(100%-24px)] max-w-[780px] sm:w-[calc(100%-32px)]">
          <Link className="mb-4 inline-flex text-sm font-semibold text-[#087443] hover:underline" to="/announcement">
            ← Back to announcements
          </Link>
        {status === 'loading' ? (
          <div role="status" className="rounded-[20px] border border-[#e3ebe5] bg-white px-6 py-12 text-center text-[#6c7b72] shadow-sm">Loading announcement...</div>
        ) : status === 'not-found' ? (
          <div className="rounded-[20px] border border-[#e3ebe5] bg-white px-6 py-12 text-center shadow-sm">
            <h1 className="text-xl font-bold text-[#16231c]">Announcement not found</h1>
            <p className="mt-2 text-[#6c7b72]">It may be unpublished or removed.</p>
          </div>
        ) : status === 'error' ? (
          <div className="rounded-[20px] border border-red-100 bg-white px-6 py-12 text-center shadow-sm">
            <p role="alert" className="text-[#435148]">{errorMessage}</p>
          </div>
        ) : (
          <article className="rounded-[20px] border border-[#e3ebe5] bg-white p-4 shadow-[0_3px_14px_rgba(22,35,28,0.06)] sm:p-6">
            <header className="flex flex-wrap items-center justify-between gap-3">
              <span className="rounded-full bg-[#f2f8f4] px-3 py-1 text-xs font-semibold text-[#075a36]">Announcement</span>
              <p className="shrink-0 whitespace-nowrap text-[0.82rem] text-[#6c7b72]">
                {announcement.publish_at || announcement.created_at
                  ? new Date(announcement.publish_at || announcement.created_at).toLocaleDateString()
                  : ''}
              </p>
            </header>
            <h1 className="mt-3 text-[clamp(1.35rem,2.5vw,2rem)] font-[750] leading-[1.35] text-[#16231c]">{announcement.title}</h1>
            {announcement.content && (
              <p className="mt-3 whitespace-pre-line text-base leading-[1.8] text-[#435148]">{announcement.content}</p>
            )}
            <div className="mt-5">
              <ContentMediaGallery media={announcementMedia(announcement)} title={announcement.title} />
            </div>
          </article>
        )}
        </div>
      </section>
    </PageLayout>
  )
}
