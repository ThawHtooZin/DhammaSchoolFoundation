import { useEffect, useState } from 'react'
import { Link } from 'react-router-dom'
import PageLayout from '../components/PageLayout.jsx'
import { PublicImage, YouTubeEmbed } from '../components/PublicContentMedia.jsx'
import { fetchActivities } from '../services/activitiesApi.js'

export default function ActivitiesPage() {
  const [activities, setActivities] = useState([])
  const [status, setStatus] = useState('loading')
  const [errorMessage, setErrorMessage] = useState('')
  const [search, setSearch] = useState('')
  const [page, setPage] = useState(1)
  const [meta, setMeta] = useState(null)
  const [retryCount, setRetryCount] = useState(0)

  useEffect(() => {
    const controller = new AbortController()
    fetchActivities({ page, search, signal: controller.signal })
      .then((result) => {
        if (!controller.signal.aborted) {
          setActivities(result.activities)
          setMeta(result.meta)
          setStatus('success')
        }
      })
      .catch((error) => {
        if (controller.signal.aborted || error.name === 'AbortError') return
        setActivities([])
        setErrorMessage(error.message)
        setStatus('error')
      })
    return () => controller.abort()
  }, [page, retryCount, search])

  return (
    <PageLayout title="Activities" breadcrumbItems={['Activities']}>
      <section className="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <div className="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
          <div>
            <h1 className="text-2xl font-bold text-green-950">Activities</h1>
            <p className="mt-1 text-sm text-gray-500">Community activities and events.</p>
          </div>
          <label className="w-full sm:max-w-xs">
            <span className="sr-only">Search activities</span>
            <input
              className="w-full rounded-xl border border-green-100 bg-white px-4 py-3 text-sm shadow-sm outline-none focus:border-green-700 focus:ring-2 focus:ring-green-700/20"
              onChange={(event) => {
                setPage(1)
                setSearch(event.target.value)
                setStatus('loading')
              }}
              placeholder="Search activities..."
              type="search"
              value={search}
            />
          </label>
        </div>

        {status === 'loading' ? (
          <div role="status" className="rounded-2xl border border-green-100 bg-white px-6 py-12 text-center text-gray-600">Loading activities...</div>
        ) : status === 'error' ? (
          <div className="rounded-2xl border border-red-100 bg-white px-6 py-12 text-center">
            <p role="alert" className="text-gray-700">{errorMessage}</p>
            <button type="button" onClick={() => {
              setStatus('loading')
              setRetryCount((count) => count + 1)
            }} className="mt-5 rounded-lg bg-green-800 px-5 py-2.5 font-semibold text-white hover:bg-green-900">
              Try again
            </button>
          </div>
        ) : activities.length === 0 ? (
          <div className="rounded-2xl border border-green-100 bg-white px-6 py-12 text-center text-gray-600">No activities are available right now.</div>
        ) : (
          <>
            <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
              {activities.map((activity) => (
                <article key={activity.id} className="overflow-hidden rounded-2xl border border-green-100 bg-white shadow-sm">
                  {activity.media_type === 'image' ? (
                    activity.image_url ? (
                      <PublicImage alt={activity.title} className="aspect-[16/9] w-full object-cover" src={activity.image_url} />
                    ) : (
                      <div className="flex aspect-[16/9] items-center justify-center bg-green-50 text-sm font-medium text-green-800">
                        No image
                      </div>
                    )
                  ) : activity.media_type === 'video' ? (
                    <YouTubeEmbed
                      embedUrl={activity.youtube_embed_url}
                      videoUrl={activity.video_url}
                      title={`${activity.title} video`}
                    />
                  ) : (
                    <div className="flex aspect-[16/9] items-center justify-center bg-green-50 text-sm font-medium text-green-800">
                      No media
                    </div>
                  )}
                  <div className="p-5">
                    <p className="text-xs font-semibold uppercase tracking-wide text-green-700">
                      {activity.created_at ? new Date(activity.created_at).toLocaleDateString() : ''}
                    </p>
                    <h2 className="mt-2 text-lg font-bold text-green-950">{activity.title}</h2>
                    {activity.description && <p className="mt-2 line-clamp-3 text-sm leading-6 text-gray-600">{activity.description}</p>}
                    <Link className="mt-4 inline-flex rounded-lg bg-green-800 px-4 py-2 text-sm font-semibold text-white hover:bg-green-900" to={`/activities/${activity.id}`}>
                      View activity
                    </Link>
                  </div>
                </article>
              ))}
            </div>
            {meta?.last_page > 1 && (
              <nav aria-label="Activity pagination" className="mt-8 flex items-center justify-center gap-3">
                <button type="button" disabled={page <= 1} onClick={() => setPage((current) => Math.max(1, current - 1))} className="rounded-lg border border-green-100 bg-white px-4 py-2 text-sm font-semibold text-green-900 disabled:opacity-40">Previous</button>
                <span className="text-sm text-gray-600">Page {meta.current_page} of {meta.last_page}</span>
                <button type="button" disabled={page >= meta.last_page} onClick={() => setPage((current) => current + 1)} className="rounded-lg border border-green-100 bg-white px-4 py-2 text-sm font-semibold text-green-900 disabled:opacity-40">Next</button>
              </nav>
            )}
          </>
        )}
      </section>
    </PageLayout>
  )
}
