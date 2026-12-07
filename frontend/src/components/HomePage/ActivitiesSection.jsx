import { useEffect, useState } from "react"
import { Link } from "react-router-dom"
import { useLanguage } from "../../i18n/useLanguage.js"
import { fetchLatestActivities } from "../../services/activitiesApi.js"
import { PublicImage, YouTubeEmbed } from "../PublicContentMedia.jsx"
import { getPublicContentThumbnail } from "../../utils/publicContentCards.js"

function ActivitiesSection() {
  const { t } = useLanguage()
  const [activities, setActivities] = useState([])
  const [status, setStatus] = useState("loading")
  const [errorMessage, setErrorMessage] = useState("")
  const [retryCount, setRetryCount] = useState(0)

  useEffect(() => {
    const controller = new AbortController()
    fetchLatestActivities({ signal: controller.signal })
      .then((latestActivities) => {
        if (!controller.signal.aborted) {
          setActivities(latestActivities.slice(0, 3))
          setStatus("success")
        }
      })
      .catch((error) => {
        if (controller.signal.aborted || error.name === "AbortError") return
        setActivities([])
        setErrorMessage(error.message)
        setStatus("error")
      })
    return () => controller.abort()
  }, [retryCount])

  return (
    <section
      aria-labelledby="activities-heading"
      className="mx-auto px-2 py-15 md:px-25 lg:px-52"
    >
      <div className="mb-8 border-b border-green-900/10 pb-5">
        <h2
          id="activities-heading"
          className="mt-2 font-serif text-3xl font-bold leading-tight text-green-700 sm:text-4xl"
        >
          {t("Latest Activities")}
        </h2>
      </div>

      {status === "loading" ? (
        <div role="status" className="rounded-2xl border border-green-100 bg-white px-6 py-12 text-center text-gray-600">
          Loading activities...
        </div>
      ) : status === "error" ? (
        <div className="rounded-2xl border border-red-100 bg-white px-6 py-12 text-center">
          <p role="alert" className="text-gray-700">{errorMessage}</p>
          <button
            type="button"
            onClick={() => {
              setStatus("loading")
              setRetryCount((count) => count + 1)
            }}
            className="mt-5 rounded-lg bg-green-800 px-5 py-2.5 font-semibold text-white hover:bg-green-900"
          >
            Try again
          </button>
        </div>
      ) : activities.length === 0 ? (
        <div className="rounded-2xl border border-green-100 bg-white px-6 py-12 text-center text-gray-600">
          No activities are available right now.
        </div>
      ) : (
        <div
          className={
            activities.length === 3
              ? "mt-8 grid grid-cols-1 items-stretch gap-5 md:grid-cols-3 md:gap-13"
              : "mt-8 flex flex-wrap items-stretch justify-center gap-5 md:gap-13"
          }
        >
          {activities.map((activity) => {
            const thumbnail = getPublicContentThumbnail(activity)

            return (
            <article
              key={activity.id}
              className={`flex h-full w-full flex-col overflow-hidden rounded-2xl bg-white shadow-[0_8px_24px_rgba(15,23,42,0.08)] ${
                activities.length < 3 ? "md:w-[calc((100%-6.5rem)/3)]" : ""
              }`}
            >
              {thumbnail ? (
                <PublicImage alt={activity.title} className="aspect-video w-full bg-white object-contain" src={thumbnail} />
              ) : activity.youtube_embed_url ? (
                <YouTubeEmbed embedUrl={activity.youtube_embed_url} videoUrl={activity.video_url} title={`${activity.title} video`} />
              ) : (
                <div className="flex aspect-video items-center justify-center bg-green-50 text-sm font-medium text-green-800">
                  No media preview
                </div>
              )}
              <div className="flex flex-1 flex-col p-5">
                <h3 className="line-clamp-2 min-h-14 font-serif text-lg font-bold leading-7 text-green-700">
                  {activity.title}
                </h3>
                {activity.description && (
                  <p className="mt-2 line-clamp-4 text-sm leading-7 text-slate-600">
                    {activity.description}
                  </p>
                )}
                <footer className="mt-auto flex items-center justify-between border-t border-slate-200 pt-3">
                  <span className="text-sm text-slate-600">
                    {activity.created_at ? new Date(activity.created_at).toLocaleDateString() : ""}
                  </span>
                  <Link to={`/activities/${activity.id}`} className="font-semibold">
                    {t("Details")} <span aria-hidden="true">→</span>
                  </Link>
                </footer>
              </div>
            </article>
            )
          })}
        </div>
      )}
    </section>
  )
}

export default ActivitiesSection
