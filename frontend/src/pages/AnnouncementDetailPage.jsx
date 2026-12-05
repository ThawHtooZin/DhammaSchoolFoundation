import { useEffect, useState } from 'react'
import { Link, useParams } from 'react-router-dom'
import PageLayout from '../components/PageLayout.jsx'
import { PublicImage } from '../components/PublicContentMedia.jsx'
import { fetchAnnouncement } from '../services/announcementsApi.js'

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
    <PageLayout title="Announcement" breadcrumbItems={['Announcements', 'Detail']}>
      <section className="mx-auto max-w-4xl px-4 py-10 sm:px-6">
        <Link className="inline-flex text-sm font-semibold text-green-800 hover:underline" to="/announcement">
          ← Back to announcements
        </Link>
        {status === 'loading' ? (
          <div role="status" className="mt-6 rounded-2xl border border-green-100 bg-white px-6 py-12 text-center text-gray-600">Loading announcement...</div>
        ) : status === 'not-found' ? (
          <div className="mt-6 rounded-2xl border border-green-100 bg-white px-6 py-12 text-center">
            <h1 className="text-xl font-bold text-green-950">Announcement not found</h1>
            <p className="mt-2 text-gray-600">It may be unpublished or removed.</p>
          </div>
        ) : status === 'error' ? (
          <div className="mt-6 rounded-2xl border border-red-100 bg-white px-6 py-12 text-center">
            <p role="alert" className="text-gray-700">{errorMessage}</p>
          </div>
        ) : (
          <article className="mt-6 overflow-hidden rounded-2xl border border-green-100 bg-white shadow-sm">
            {announcement.image_url ? (
              <PublicImage alt={announcement.title} className="aspect-[16/9] w-full object-cover" src={announcement.image_url} />
            ) : (
              <div className="flex aspect-[16/9] items-center justify-center bg-green-50 text-sm font-medium text-green-800">No image</div>
            )}
            <div className="p-6 sm:p-8">
              <p className="text-sm font-semibold text-green-700">
                {announcement.publish_at || announcement.created_at
                  ? new Date(announcement.publish_at || announcement.created_at).toLocaleDateString()
                  : ''}
              </p>
              <h1 className="mt-2 text-3xl font-bold text-green-950">{announcement.title}</h1>
              {announcement.content && <p className="mt-5 whitespace-pre-line leading-7 text-gray-700">{announcement.content}</p>}
            </div>
          </article>
        )}
      </section>
    </PageLayout>
  )
}
