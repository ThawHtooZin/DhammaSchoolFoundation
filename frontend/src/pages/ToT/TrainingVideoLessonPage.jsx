import { useEffect, useState } from 'react'
import { Link, useNavigate, useParams } from 'react-router-dom'
import Header from '../../components/Header.jsx'
import TotLessonMedia from '../../components/TotLessonMedia.jsx'
import { useLanguage } from '../../i18n/useLanguage.js'
import { fetchTotGrade } from '../../services/totApi.js'

function formatDuration(seconds) {
  if (!Number.isFinite(seconds) || seconds <= 0) return null
  const minutes = Math.floor(seconds / 60)
  const remainingSeconds = seconds % 60
  return `${minutes}:${String(remainingSeconds).padStart(2, '0')}`
}

function PlayIcon({ active = false }) {
  return active ? (
    <svg aria-hidden="true" viewBox="0 0 24 24" className="h-4 w-4 fill-current"><path d="M8 5h3v14H8zM14 5h3v14h-3z" /></svg>
  ) : (
    <svg aria-hidden="true" viewBox="0 0 24 24" className="h-4 w-4 fill-current"><path d="M8 5.5c0-.8.9-1.3 1.6-.9l10 6.4a1.2 1.2 0 0 1 0 2L9.6 19.4c-.7.4-1.6-.1-1.6-.9v-13Z" /></svg>
  )
}

export default function TrainingVideoLessonPage({ collectionId }) {
  const { courseId, lessonId } = useParams()
  const { t } = useLanguage()
  const navigate = useNavigate()
  const [result, setResult] = useState(null)
  const [retryKey, setRetryKey] = useState(0)
  const requestKey = `${collectionId}:${courseId}:${retryKey}`
  const currentResult = result?.key === requestKey ? result : { status: 'loading', course: null }
  const { course, status, errorMessage } = currentResult
  const lessons = course?.lessons || []
<<<<<<< HEAD
  const lesson = lessons.find((item) => String(item.id) === lessonId) || null
  const lessonIndex = lesson ? lessons.findIndex((item) => item.id === lesson.id) : -1
  const collectionPath = collectionId === 'teacher' ? '/training/teacher-videos' : '/training/student-videos'
  const returnPath = `${collectionPath}/${courseId}`
=======
  const lesson = lessons.find((item) => String(item.id) === lessonId) || (!lessonId ? lessons[0] : null)
  const lessonIndex = lesson ? lessons.findIndex((item) => item.id === lesson.id) : -1
  const collectionPath = collectionId === 'teacher' ? '/training/teacher-videos' : '/training/student-videos'
  const returnPath = collectionPath
>>>>>>> dc6be67 (Change: changes in courses)

  useEffect(() => {
    const controller = new AbortController()
    const refresh = () => fetchTotGrade(courseId, { collection: collectionId, signal: controller.signal })
      .then((courseData) => setResult({ key: requestKey, course: courseData, status: 'ready' }))
      .catch((error) => {
        if (error?.name !== 'AbortError') setResult({ key: requestKey, course: null, status: error.status === 404 ? 'missing' : 'error', errorMessage: error.message })
      })
    refresh()
    const timer = window.setInterval(refresh, 30000)
    return () => { window.clearInterval(timer); controller.abort() }
  }, [collectionId, courseId, retryKey, requestKey])

  function selectLesson(lessonId) {
    navigate(`${collectionPath}/${courseId}/lessons/${lessonId}`)
  }

  const previousLesson = lessonIndex > 0 ? lessons[lessonIndex - 1] : null
  const nextLesson = lessonIndex >= 0 && lessonIndex < lessons.length - 1 ? lessons[lessonIndex + 1] : null

  if (status === 'loading') {
    return <><Header /><main className="grid min-h-[calc(100dvh-12rem)] place-items-center bg-slate-50 px-5"><p role="status" className="text-sm font-medium text-gray-600">{t('Loading course')}</p></main></>
  }

  if (status !== 'ready' || !course) {
    return (
      <><Header /><main className="grid min-h-[60vh] place-items-center bg-slate-50 px-5"><div role={status === 'error' ? 'alert' : undefined} className="max-w-lg rounded-2xl border border-green-100 bg-white p-10 text-center shadow-sm"><h1 className="text-2xl font-bold text-green-950">{t(status === 'error' ? 'Unable to load course' : 'Course not found')}</h1><p className="mt-2 text-gray-600">{errorMessage || t('This course is not available.')}</p>{status === 'error' && <button type="button" onClick={() => setRetryKey((key) => key + 1)} className="mt-4 font-semibold text-green-800 underline">{t('Try again')}</button>}<div><Link className="mt-5 inline-flex rounded-lg bg-green-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-900" to={collectionPath}>{t('Back to courses')}</Link></div></div></main></>
    )
  }

  return (
    <>
      <Header />
      <main className="min-h-[calc(100dvh-12rem)] bg-slate-50 lg:h-[calc(100dvh-12rem)] lg:min-h-[480px]">
        <div className="grid min-h-[calc(100dvh-12rem)] grid-cols-1 lg:h-full lg:min-h-0 lg:grid-cols-[23rem_minmax(0,1fr)]">
          <aside aria-label={t('Course lessons')} className="order-2 flex min-h-0 flex-col border-r border-gray-200 bg-white lg:order-1">
            <div className="border-b border-gray-200 px-5 py-5">
              <Link to={returnPath} className="inline-flex items-center gap-2 text-sm font-semibold text-green-800 hover:text-green-950"><span aria-hidden="true">←</span>{t('Back to courses')}</Link>
              <p className="mt-5 text-xs font-bold uppercase tracking-[0.14em] text-green-700">{t(course.section === 'high' ? 'High School' : course.section === 'middle' ? 'Middle' : 'Primary')}</p>
              <h1 className="mt-1 line-clamp-2 text-lg font-bold leading-snug text-gray-900">{course.title}</h1>
              <p className="mt-2 text-sm text-gray-500">{lessons.length} {t(lessons.length === 1 ? 'lesson' : 'lessons')}</p>
            </div>

            <div className="min-h-0 flex-1 overflow-y-auto p-3 lg:max-h-full">
              <h2 className="px-2 pb-2 pt-1 text-xs font-bold uppercase tracking-[0.12em] text-gray-500">{t('Course lessons')}</h2>
              {lessons.length === 0 ? (
                <p className="rounded-xl bg-gray-50 px-4 py-6 text-sm leading-6 text-gray-600">{t('Lessons coming soon')}</p>
              ) : (
                <ol className="grid gap-1">
                  {lessons.map((item, index) => {
                    const active = item.id === lesson?.id
                    const duration = formatDuration(item.duration_seconds)
                    return (
                      <li key={item.id}>
                        <button type="button" aria-current={active ? 'true' : undefined} onClick={() => selectLesson(item.id)} className={`flex min-h-14 w-full items-center gap-3 rounded-xl border px-3 py-2.5 text-left transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-green-700 ${active ? 'border-green-300 bg-green-50 text-green-950' : 'border-transparent text-gray-800 hover:border-gray-200 hover:bg-gray-50'}`}>
                          <span className={`grid h-8 w-8 shrink-0 place-items-center rounded-lg ${active ? 'bg-green-700 text-white' : 'bg-gray-100 text-gray-500'}`}><PlayIcon active={active} /></span>
                          <span className="min-w-0 flex-1"><span className="block truncate text-sm font-semibold">{index + 1}. {item.title}</span>{item.description && <span className="mt-0.5 block truncate text-xs text-gray-500">{item.description}</span>}</span>
                          {duration && <span className="shrink-0 text-xs tabular-nums text-gray-500">{duration}</span>}
                        </button>
                      </li>
                    )
                  })}
                </ol>
              )}
            </div>
          </aside>

          <section aria-label={t('Video player')} className="order-1 flex min-w-0 flex-col bg-slate-50 p-3 sm:p-5 lg:order-2 lg:overflow-y-auto lg:p-6 xl:p-8">
            <div className="mx-auto flex w-full max-w-[1120px] flex-1 flex-col justify-center">
              {lesson ? (
                <>
                  <div className="mb-3 flex min-w-0 items-end justify-between gap-4">
                    <div className="min-w-0"><p className="truncate text-xs font-semibold uppercase tracking-[0.12em] text-green-700">{course.title}</p><h2 className="mt-1 truncate text-lg font-bold text-gray-900 sm:text-xl">{lesson.title}</h2></div>
                    <span className="shrink-0 text-sm tabular-nums text-gray-500">{lessonIndex + 1} / {lessons.length}</span>
                  </div>
                  <div className="overflow-hidden rounded-xl bg-black shadow-lg ring-1 ring-black/10">
                    <TotLessonMedia key={lesson.id} mediaType={lesson.media_type} videoUrl={lesson.video_url} youtubeEmbedUrl={lesson.youtube_embed_url} title={lesson.title} />
                  </div>
                  <div className="mt-4 flex items-start justify-between gap-4">
                    <p className="max-w-3xl text-sm leading-6 text-gray-600">{lesson.description || course.description || ''}</p>
                    <div className="flex shrink-0 items-center gap-2">
                      <button type="button" disabled={!previousLesson} onClick={() => previousLesson && selectLesson(previousLesson.id)} aria-label={t('Previous lesson')} className="grid h-10 w-10 place-items-center rounded-full border border-gray-300 bg-white text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-40">‹</button>
                      <button type="button" disabled={!nextLesson} onClick={() => nextLesson && selectLesson(nextLesson.id)} aria-label={t('Next lesson')} className="grid h-10 w-10 place-items-center rounded-full bg-green-800 text-white hover:bg-green-900 disabled:cursor-not-allowed disabled:opacity-40">›</button>
                    </div>
                  </div>
                </>
              ) : (
<<<<<<< HEAD
                <div className="grid aspect-video w-full place-items-center rounded-xl bg-gray-950 px-6 text-center text-white shadow-lg"><div><span className="mx-auto grid h-14 w-14 place-items-center rounded-full border border-white/30 text-2xl text-white/80"><PlayIcon /></span><p className="mt-4 text-lg font-semibold">{lessons.length ? t('Lesson not found') : t('Lessons coming soon')}</p><Link to={returnPath} className="mt-3 inline-flex text-sm font-semibold text-green-200 underline">{t('Back to course details')}</Link></div></div>
=======
                <div className="grid aspect-video w-full place-items-center rounded-xl bg-gray-950 px-6 text-center text-white shadow-lg"><div><span className="mx-auto grid h-14 w-14 place-items-center rounded-full border border-white/30 text-2xl text-white/80"><PlayIcon /></span><p className="mt-4 text-lg font-semibold">{lessons.length ? t('Lesson not found') : t('Lessons coming soon')}</p><Link to={returnPath} className="mt-3 inline-flex text-sm font-semibold text-green-200 underline">{t('Back to courses')}</Link></div></div>
>>>>>>> dc6be67 (Change: changes in courses)
              )}
            </div>
          </section>
        </div>
      </main>
    </>
  )
}
