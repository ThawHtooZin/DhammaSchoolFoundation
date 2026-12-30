import { useEffect, useState } from "react"
import { Link } from "react-router-dom"
import { useLanguage } from "../../i18n/useLanguage.js"
import { fetchAnnouncements } from "../../services/announcementsApi.js"
import { PublicImage } from "../PublicContentMedia.jsx"
import { getPublicContentThumbnail } from "../../utils/publicContentCards.js"

function AnnouncementSection() {
  const { t } = useLanguage()
  const [announcements, setAnnouncements] = useState([])
  const [status, setStatus] = useState("loading")
  const [errorMessage, setErrorMessage] = useState("")
  const [retryCount, setRetryCount] = useState(0)

  useEffect(() => {
    const controller = new AbortController()
    fetchAnnouncements({ page: 1, signal: controller.signal })
      .then(({ announcements: latestAnnouncements }) => {
        if (!controller.signal.aborted) {
          setAnnouncements(latestAnnouncements.slice(0, 3))
          setStatus("success")
        }
      })
      .catch((error) => {
        if (controller.signal.aborted || error.name === "AbortError") return
        setAnnouncements([])
        setErrorMessage(error.message)
        setStatus("error")
      })
    return () => controller.abort()
  }, [retryCount])

  return (
    <section
      aria-labelledby="announcements-heading"
      className="site-content-width py-10 sm:py-12 lg:py-15"
    >
      <div className="mb-8 flex flex-wrap items-end justify-between gap-x-4 gap-y-2 border-b border-green-900/10 pb-5">
        <h2
          id="announcements-heading"
          className="mt-2 font-serif text-3xl font-bold leading-tight text-green-700 sm:text-4xl"
        >
          {t("Latest Announcements")}
        </h2>
        <Link className="font-semibold text-green-800 hover:underline" to="/announcement">
          {t("View all")}
        </Link>
      </div>

      {status === "loading" ? (
        <div role="status" className="rounded-2xl border border-green-100 bg-white px-6 py-12 text-center text-gray-600">
          Loading announcements...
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
      ) : announcements.length === 0 ? (
        <div className="rounded-2xl border border-green-100 bg-white px-6 py-12 text-center text-gray-600">
          No announcements are available right now.
        </div>
      ) : (
        <div className="home-preview-cards mt-8">
          {announcements.map((announcement) => {
            const thumbnail = getPublicContentThumbnail(announcement)

            return (
            <article
              key={announcement.id}
              className="flex flex-col overflow-hidden rounded-2xl bg-white shadow-[0_8px_24px_rgba(15,23,42,0.08)]"
            >
              {thumbnail ? (
                <PublicImage
                  alt={announcement.title}
                  className="aspect-video w-full bg-white object-contain"
                  src={thumbnail}
                />
              ) : (
                <div className="flex aspect-video items-center justify-center bg-green-50 text-sm font-medium text-green-800">
                  No image
                </div>
              )}
              <div className="flex flex-1 flex-col p-5">
                <h3 className="line-clamp-2 min-h-14 font-serif text-lg font-bold leading-7 text-green-700">
                  {announcement.title}
                </h3>
                {announcement.content && (
                  <p className="mt-2 line-clamp-4 text-sm leading-7 text-slate-600">
                    {announcement.content}
                  </p>
                )}
                <footer className="mt-auto flex flex-wrap items-center justify-between gap-x-3 gap-y-1 border-t border-slate-200 pt-3">
                  <span className="text-sm text-slate-600">
                    {announcement.publish_at || announcement.created_at
                      ? new Date(announcement.publish_at || announcement.created_at).toLocaleDateString()
                      : ""}
                  </span>
                  <Link to={`/announcement/${announcement.id}`} className="font-semibold">
                    {t("Read announcement")} <span aria-hidden="true">→</span>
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

export default AnnouncementSection
