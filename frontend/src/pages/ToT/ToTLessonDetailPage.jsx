import { useEffect, useState } from 'react'
import { Link, useParams } from 'react-router-dom'
import PageLayout from '../../components/PageLayout.jsx'
import TotLessonMedia from '../../components/TotLessonMedia.jsx'
import { fetchTotLesson } from '../../services/totApi.js'
import { resolveTotLessonGradeId, totGradeRoute, totLessonRoute } from '../../utils/totLessonNavigation.js'

export default function ToTLessonDetailPage() {
  const { gradeId, lessonId } = useParams()
  const [result, setResult] = useState(null)
  const requestKey = `${gradeId}:${lessonId}`
  const currentResult = result?.requestKey === requestKey ? result : null
  const lesson = currentResult?.lesson ?? null
  const parentGradeId = currentResult?.parentGradeId ?? null
  const status = currentResult?.status ?? 'loading'
  const errorMessage = currentResult?.errorMessage ?? ''

  useEffect(() => {
    const controller = new AbortController()
    fetchTotLesson(lessonId, controller.signal)
      .then((data) => {
        if (!controller.signal.aborted) {
          const actualGradeId = resolveTotLessonGradeId(gradeId, data)
          if (!actualGradeId) {
            setResult({
              requestKey,
              status: 'not-found',
              parentGradeId: data.grade?.id == null ? null : String(data.grade.id),
            })
            return
          }
          setResult({ requestKey, status: 'success', parentGradeId: actualGradeId, lesson: data })
        }
      })
      .catch((error) => {
        if (controller.signal.aborted) return
        setResult({
          requestKey,
          status: error.status === 404 ? 'not-found' : 'error',
          errorMessage: error.message,
        })
      })
    return () => controller.abort()
  }, [gradeId, lessonId, requestKey])

  return (
    <PageLayout title={lesson?.title || 'Lesson'} breadcrumbItems={['ToT', lesson?.grade?.title || 'Lesson', lesson?.title || 'Lesson']}>
      <section className="mx-auto max-w-5xl px-4 py-10 sm:px-6">
        <Link className="text-sm font-semibold text-green-800" to={totGradeRoute(parentGradeId ?? gradeId)}>← Back to grade</Link>
        {status === 'loading' && <div role="status" className="mt-6 rounded-2xl border border-green-100 bg-white p-10 text-center">Loading lesson...</div>}
        {status === 'not-found' && <div className="mt-6 rounded-2xl border border-green-100 bg-white p-10 text-center">This lesson could not be found.</div>}
        {status === 'error' && <div role="alert" className="mt-6 rounded-2xl border border-red-100 bg-white p-10 text-center">{errorMessage}</div>}
        {status === 'success' && lesson && (
          <>
            <header className="mt-6">
              <p className="text-xs font-semibold uppercase tracking-wide text-green-700">{lesson.grade.section_label} · {lesson.grade.title} · Lesson {lesson.lesson_number}</p>
              <h1 className="mt-2 text-3xl font-bold text-green-950">{lesson.title}</h1>
            </header>
            <div className="mt-6"><TotLessonMedia mediaType={lesson.media_type} videoUrl={lesson.video_url} youtubeEmbedUrl={lesson.youtube_embed_url} title={lesson.title} /></div>
            {lesson.description && <div className="mt-6 rounded-2xl border border-green-100 bg-white p-6"><h2 className="font-bold text-green-950">Lesson description</h2><p className="mt-2 leading-7 text-gray-600">{lesson.description}</p></div>}
            <nav aria-label="Lesson navigation" className="mt-6 flex justify-between gap-3">
              {lesson.previous_lesson ? <Link className="rounded-lg border border-green-100 bg-white px-4 py-3 text-sm font-semibold text-green-900" to={totLessonRoute(lesson.grade.id, lesson.previous_lesson.id)}>← {lesson.previous_lesson.title}</Link> : <span />}
              {lesson.next_lesson ? <Link className="rounded-lg bg-green-800 px-4 py-3 text-sm font-semibold text-white" to={totLessonRoute(lesson.grade.id, lesson.next_lesson.id)}>{lesson.next_lesson.title} →</Link> : <span />}
            </nav>
          </>
        )}
      </section>
    </PageLayout>
  )
}
