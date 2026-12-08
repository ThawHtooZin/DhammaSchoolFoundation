import { useEffect, useState } from 'react'
import { Link, useParams } from 'react-router-dom'
import PageLayout from '../../components/PageLayout.jsx'
import TrainingContentContainer from '../../components/TrainingContentContainer.jsx'
import { useLanguage } from '../../i18n/useLanguage.js'
import { fetchTotGrade } from '../../services/totApi.js'

export default function TrainingVideoCoursePage({ collectionId }) {
  const { courseId } = useParams()
  const { t } = useLanguage()
  const [result, setResult] = useState(null)
  const [retryKey, setRetryKey] = useState(0)
  const requestKey = `${collectionId}:${courseId}:${retryKey}`
  const currentResult = result?.key === requestKey ? result : { status: 'loading', course: null }
  const { course, status, errorMessage } = currentResult
  const collectionTitle = collectionId === 'teacher' ? 'Teacher Training Videos' : 'Student Teaching Videos'
  const collectionPath = collectionId === 'teacher' ? '/training/teacher-videos' : '/training/student-videos'

  useEffect(() => {
    const controller = new AbortController()
    const loadCourse = () => fetchTotGrade(courseId, { collection: collectionId, signal: controller.signal })
      .then((courseData) => setResult({ key: requestKey, course: courseData, status: 'ready' }))
      .catch((error) => {
        if (error?.name !== 'AbortError') setResult({ key: requestKey, course: null, status: error.status === 404 ? 'missing' : 'error', errorMessage: error.message })
      })
    loadCourse()
    const timer = window.setInterval(loadCourse, 30000)
    return () => { window.clearInterval(timer); controller.abort() }
  }, [collectionId, courseId, retryKey, requestKey])

  if (status === 'loading') {
    return <PageLayout title={collectionTitle} breadcrumbItems={['Training', collectionTitle]}><TrainingContentContainer><p role="status" className="rounded-2xl bg-white p-8 text-center text-gray-600">{t('Loading course')}</p></TrainingContentContainer></PageLayout>
  }

  if (status !== 'ready' || !course) {
    return <PageLayout title="Course not found" breadcrumbItems={['Training', collectionTitle]}><TrainingContentContainer><div role={status === 'error' ? 'alert' : undefined} className="rounded-2xl border border-green-100 bg-white p-10 text-center shadow-sm"><h2 className="text-2xl font-bold text-green-950">{t(status === 'error' ? 'Unable to load course' : 'Course not found')}</h2><p className="mt-2 text-gray-600">{errorMessage || t('This course is not available.')}</p>{status === 'error' && <button type="button" onClick={() => setRetryKey((key) => key + 1)} className="mt-4 font-semibold text-green-800 underline">{t('Try again')}</button>}<div><Link className="mt-5 inline-flex rounded-lg bg-green-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-900" to={collectionPath}>{t('Back to courses')}</Link></div></div></TrainingContentContainer></PageLayout>
  }

  const lessons = course.lessons || []
  const categoryLabel = course.section === 'high' ? 'High School' : course.section === 'middle' ? 'Middle' : 'Primary'

  return (
    <PageLayout title={course.title} breadcrumbItems={['Training', collectionTitle, course.title]}>
      <TrainingContentContainer>
        <Link className="inline-flex items-center gap-2 text-sm font-semibold text-green-800 hover:text-green-950" to={`${collectionPath}?category=${course.section}`}><span aria-hidden="true">←</span> {t('Back to courses')}</Link>

        <article className="mt-5 overflow-hidden rounded-3xl border border-green-100 bg-white shadow-sm">
          <img src={course.thumbnail_url || '/images/training-course-placeholder.svg'} alt="" onError={(event) => { event.currentTarget.src = '/images/training-course-placeholder.svg' }} className="aspect-[16/7] w-full bg-green-50 object-cover" />
          <div className="p-6 sm:p-8"><p className="text-sm font-semibold uppercase tracking-wide text-green-700">{t(categoryLabel)}</p><h2 className="mt-2 text-3xl font-bold tracking-tight text-green-950">{course.title}</h2>{course.description && <p className="mt-4 max-w-3xl leading-7 text-gray-600">{course.description}</p>}</div>
        </article>

        <section className="mt-9" aria-labelledby="course-lessons-heading">
          <div className="flex flex-wrap items-end justify-between gap-3"><div><p className="text-sm font-semibold uppercase tracking-[0.14em] text-green-700">{t('Course content')}</p><h3 id="course-lessons-heading" className="mt-1 text-2xl font-bold text-green-950">{t('Lessons')}</h3></div><p className="text-sm text-gray-500">{lessons.length} {t(lessons.length === 1 ? 'lesson' : 'lessons')}</p></div>

          {lessons.length === 0 ? (
            <div className="mt-5 rounded-2xl border border-green-100 bg-white p-8 text-center text-gray-600">{t('Lessons coming soon')}</div>
          ) : (
            <ol className="mt-5 grid gap-3">
              {lessons.map((lesson, index) => (
                <li key={lesson.id}>
                  <Link to={`${collectionPath}/${courseId}/lessons/${lesson.id}`} className="group flex min-h-20 items-center gap-4 rounded-2xl border border-green-100 bg-white p-4 shadow-sm transition hover:border-green-300 hover:shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-800 sm:p-5">
                    <span className="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-green-50 text-green-800 transition group-hover:bg-green-800 group-hover:text-white"><svg aria-hidden="true" viewBox="0 0 24 24" className="h-4 w-4 fill-current"><path d="M8 5.5c0-.8.9-1.3 1.6-.9l10 6.4a1.2 1.2 0 0 1 0 2L9.6 19.4c-.7.4-1.6-.1-1.6-.9v-13Z" /></svg></span>
                    <span className="min-w-0 flex-1"><span className="block font-bold text-green-950">{index + 1}. {lesson.title}</span>{lesson.description && <span className="mt-1 block text-sm leading-6 text-gray-600">{lesson.description}</span>}</span>
                    <span className="shrink-0 text-sm font-semibold text-green-800">{t('Watch lesson')} <span aria-hidden="true">→</span></span>
                  </Link>
                </li>
              ))}
            </ol>
          )}
        </section>
      </TrainingContentContainer>
    </PageLayout>
  )
}
