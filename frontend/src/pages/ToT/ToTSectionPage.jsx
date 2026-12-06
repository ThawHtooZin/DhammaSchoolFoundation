import { useEffect, useState } from 'react'
import { Link } from 'react-router-dom'
import PageLayout from '../../components/PageLayout.jsx'
import { fetchTotGrades } from '../../services/totApi.js'

export default function ToTSectionPage({ section, title }) {
  const [grades, setGrades] = useState([])
  const [status, setStatus] = useState('loading')
  const [errorMessage, setErrorMessage] = useState('')
  const [retryCount, setRetryCount] = useState(0)

  useEffect(() => {
    const controller = new AbortController()
    fetchTotGrades({ section, signal: controller.signal })
      .then(({ grades }) => {
        if (!controller.signal.aborted) {
          setGrades(grades)
          setStatus('success')
        }
      })
      .catch((error) => {
        if (controller.signal.aborted) return
        setErrorMessage(error.message)
        setStatus('error')
      })
    return () => controller.abort()
  }, [section, retryCount])

  return (
    <PageLayout title={title} breadcrumbItems={['ToT', title]}>
      <section className="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <h1 className="text-2xl font-bold text-green-950">{title} Video Lessons</h1>
        {status === 'loading' && <div role="status" className="mt-6 rounded-2xl border border-green-100 bg-white p-10 text-center">Loading grades...</div>}
        {status === 'error' && <div role="alert" className="mt-6 rounded-2xl border border-red-100 bg-white p-10 text-center"><p>{errorMessage}</p><button type="button" onClick={() => { setStatus('loading'); setRetryCount((count) => count + 1) }} className="mt-4 rounded-lg bg-green-800 px-4 py-2 text-white">Try again</button></div>}
        {status === 'success' && grades.length === 0 && <div className="mt-6 rounded-2xl border border-green-100 bg-white p-10 text-center text-gray-600">No published grades are available yet.</div>}
        {status === 'success' && grades.length > 0 && (
          <div className="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            {grades.map((grade) => (
              <article key={grade.id} className="rounded-2xl border border-green-100 bg-white p-5 shadow-sm">
                <p className="text-xs font-semibold uppercase tracking-wide text-green-700">{grade.section_label}</p>
                <h2 className="mt-2 text-lg font-bold text-green-950">{grade.title}</h2>
                {grade.description && <p className="mt-2 line-clamp-3 text-sm text-gray-600">{grade.description}</p>}
                <p className="mt-3 text-sm text-gray-500">{grade.lesson_count} {grade.lesson_count === 1 ? 'lesson' : 'lessons'}</p>
                <Link className="mt-4 inline-flex rounded-lg bg-green-800 px-4 py-2 text-sm font-semibold text-white hover:bg-green-900" to={`/tot/grade/${grade.id}`}>
                  View lessons
                </Link>
              </article>
            ))}
          </div>
        )}
      </section>
    </PageLayout>
  )
}
