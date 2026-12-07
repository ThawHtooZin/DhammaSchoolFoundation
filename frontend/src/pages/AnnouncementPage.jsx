import { useEffect, useState } from 'react'
import { Link } from 'react-router-dom'
import PageLayout from '../components/PageLayout.jsx'
import { PublicImage } from '../components/PublicContentMedia.jsx'
import { fetchAnnouncements } from '../services/announcementsApi.js'
import { getPublicContentThumbnail } from '../utils/publicContentCards.js'

function formatDate(value) {
  if (!value) return ''
  const date = new Date(value)
  return Number.isNaN(date.getTime()) ? '' : date.toLocaleDateString()
}

export default function AnnouncementPage() {
  const [announcements, setAnnouncements] = useState([])
  const [status, setStatus] = useState('loading')
  const [errorMessage, setErrorMessage] = useState('')
  const [search, setSearch] = useState('')
  const [page, setPage] = useState(1)
  const [meta, setMeta] = useState(null)
  const [retryCount, setRetryCount] = useState(0)

  useEffect(() => {
    const controller = new AbortController()

    fetchAnnouncements({ page, search, signal: controller.signal })
      .then((result) => {
        if (controller.signal.aborted) return
        setAnnouncements(result.announcements)
        setMeta(result.meta)
        setStatus('success')
      })
      .catch((error) => {
        if (controller.signal.aborted || error.name === 'AbortError') return
        setAnnouncements([])
        setErrorMessage(error.message)
        setStatus('error')
      })

    return () => controller.abort()
  }, [page, retryCount, search])

  return (
    <PageLayout title="Announcements" breadcrumbItems={['Announcements']}>
      <section className="px-2 py-10 md:px-10 lg:px-42 xl:px-52">
        <div className="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
          <div>
            <h1 className="text-2xl font-bold text-green-950">Announcements</h1>
            <p className="mt-1 text-sm text-gray-500">News and updates from Dhamma School Foundation.</p>
          </div>
          <label className="w-full sm:max-w-xs">
            <span className="sr-only">Search announcements</span>
            <input
              className="w-full rounded-xl border border-green-100 bg-white px-4 py-3 text-sm shadow-sm outline-none focus:border-green-700 focus:ring-2 focus:ring-green-700/20"
              onChange={(event) => {
                setPage(1)
                setSearch(event.target.value)
                setStatus('loading')
              }}
              placeholder="Search announcements..."
              type="search"
              value={search}
            />
          </label>
        </div>

        {status === 'loading' ? (
          <div role="status" className="rounded-2xl border border-green-100 bg-white px-6 py-12 text-center text-gray-600">
            Loading announcements...
          </div>
        ) : status === 'error' ? (
          <div className="rounded-2xl border border-red-100 bg-white px-6 py-12 text-center">
            <p role="alert" className="text-gray-700">{errorMessage}</p>
            <button
              type="button"
              onClick={() => {
                setStatus('loading')
                setRetryCount((count) => count + 1)
              }}
              className="mt-5 rounded-lg bg-green-800 px-5 py-2.5 font-semibold text-white hover:bg-green-900"
            >
              Try again
            </button>
          </div>
        ) : announcements.length === 0 ? (
          <div className="rounded-2xl border border-green-100 bg-white px-6 py-12 text-center text-gray-600">
            No announcements are available right now.
          </div>
        ) : (
          <>
            <div className="grid gap-5 md:grid-cols-3">
              {announcements.map((announcement) => {
                const thumbnail = getPublicContentThumbnail(announcement)

                return (
                <article key={announcement.id} className="overflow-hidden rounded-2xl border border-green-100 bg-white shadow-sm">
                  {thumbnail ? (
                    <PublicImage
                      alt={announcement.title}
                      className="aspect-[16/9] w-full bg-white object-contain"
                      src={thumbnail}
                    />
                  ) : (
                    <div className="flex aspect-[16/9] items-center justify-center bg-green-50 text-sm font-medium text-green-800">
                      No image
                    </div>
                  )}
                  <div className="p-5">
                    <p className="text-xs font-semibold uppercase tracking-wide text-green-700">
                      {formatDate(announcement.publish_at || announcement.created_at)}
                    </p>
                    <h2 className="mt-2 text-lg font-bold leading-7 text-green-950">{announcement.title}</h2>
                    {announcement.content && (
                      <p className="mt-2 line-clamp-3 text-sm leading-7 text-gray-600">{announcement.content}</p>
                    )}
                    <Link
                      className="mt-4 inline-flex rounded-lg bg-green-800 px-4 py-2 text-sm font-semibold text-white hover:bg-green-900"
                      to={`/announcement/${announcement.id}`}
                    >
                      Read announcement
                    </Link>
                  </div>
                </article>
                )
              })}
            </div>
            {meta?.last_page > 1 && (
              <nav aria-label="Announcement pagination" className="mt-8 flex items-center justify-center gap-3">
                <button type="button" disabled={page <= 1} onClick={() => setPage((current) => Math.max(1, current - 1))} className="rounded-lg border border-green-100 bg-white px-4 py-2 text-sm font-semibold text-green-900 disabled:opacity-40">
                  Previous
                </button>
                <span className="text-sm text-gray-600">Page {meta.current_page} of {meta.last_page}</span>
                <button type="button" disabled={page >= meta.last_page} onClick={() => setPage((current) => current + 1)} className="rounded-lg border border-green-100 bg-white px-4 py-2 text-sm font-semibold text-green-900 disabled:opacity-40">
                  Next
                </button>
              </nav>
            )}
          </>
        )}
      </section>
    </PageLayout>
  )
}
