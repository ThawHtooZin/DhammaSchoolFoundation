import { useEffect, useState } from 'react'
import { Link, useParams } from 'react-router-dom'
import PageLayout from '../../components/PageLayout.jsx'
import { fetchTotGrade } from '../../services/totApi.js'

export default function ToTGradeDetailPage() {
  const { gradeId } = useParams()
  const [grade, setGrade] = useState(null)
  const [status, setStatus] = useState('loading')
  const [errorMessage, setErrorMessage] = useState('')

  useEffect(() => {
    const controller = new AbortController()
    fetchTotGrade(gradeId, controller.signal)
      .then((data) => {
        if (!controller.signal.aborted) {
          setGrade(data)
          setStatus('success')
        }
      })
      .catch((error) => {
        if (controller.signal.aborted) return
        setErrorMessage(error.message)
        setStatus(error.status === 404 ? 'not-found' : 'error')
      })
    return () => controller.abort()
  }, [gradeId])

  return (
    <PageLayout title={grade?.title || 'Grade'} breadcrumbItems={['ToT', grade?.title || 'Grade']}>
      <section className="mx-auto max-w-5xl px-4 py-10 sm:px-6">
        <Link className="text-sm font-semibold text-green-800" to={grade ? `/tot/tot${grade.section}` : '/tot/totprimary'}>← Back to ToT</Link>
        {status === 'loading' && <div role="status" className="mt-6 rounded-2xl border border-green-100 bg-white p-10 text-center">Loading grade...</div>}
        {status === 'not-found' && <div className="mt-6 rounded-2xl border border-green-100 bg-white p-10 text-center">This grade could not be found.</div>}
        {status === 'error' && <div role="alert" className="mt-6 rounded-2xl border border-red-100 bg-white p-10 text-center">{errorMessage}</div>}
        {status === 'success' && grade && (
          <>
            <header className="mt-6">
              <p className="text-xs font-semibold uppercase tracking-wide text-green-700">{grade.section_label}</p>
              <h1 className="mt-2 text-3xl font-bold text-green-950">{grade.title}</h1>
              {grade.description && <p className="mt-3 max-w-3xl text-gray-600">{grade.description}</p>}
              <p className="mt-3 text-sm text-gray-500">{grade.lesson_count} {grade.lesson_count === 1 ? 'lesson' : 'lessons'}</p>
            </header>
            {grade.lessons.length === 0 ? (
              <div className="mt-8 rounded-2xl border border-green-100 bg-white p-10 text-center text-gray-600">No published lessons are available for this grade.</div>
            ) : (
              <div className="mt-8 space-y-3">
                {grade.lessons.map((lesson) => (
                  <Link key={lesson.id} to={`/tot/grade/${grade.id}/lesson/${lesson.id}`} className="flex items-center justify-between rounded-xl border border-green-100 bg-white p-5 shadow-sm hover:border-green-300">
                    <div><p className="text-xs font-semibold text-green-700">Lesson {lesson.lesson_number}</p><h2 className="mt-1 font-bold text-green-950">{lesson.title}</h2></div>
                    <span className="text-sm font-semibold text-green-800">Watch →</span>
                  </Link>
                ))}
              </div>
            )}
          </>
        )}
      </section>
    </PageLayout>
  )
}
