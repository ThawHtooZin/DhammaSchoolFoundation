import { useEffect, useState } from 'react'
import { Link, useSearchParams } from 'react-router-dom'
import PageLayout from '../../components/PageLayout.jsx'
import TrainingCategoryTabs from '../../components/TrainingCategoryTabs.jsx'
import TrainingContentContainer from '../../components/TrainingContentContainer.jsx'
import { useLanguage } from '../../i18n/useLanguage.js'
import { fetchTotGrades } from '../../services/totApi.js'
import { getTrainingCategory } from '../../data/trainingCategories.js'

export default function TrainingVideoCollectionPage({ collectionId }) {
  const { t } = useLanguage()
  const [searchParams] = useSearchParams()
  const [result, setResult] = useState(null)
  const [retryKey, setRetryKey] = useState(0)
  const category = getTrainingCategory(searchParams)
  const requestKey = `${collectionId}:${category}:${retryKey}`
  const currentResult = result?.key === requestKey ? result : { status: 'loading', courses: [] }
  const { courses, status, errorMessage } = currentResult
  const title = collectionId === 'teacher' ? 'Teacher Training Videos' : 'Student Teaching Videos'

  useEffect(() => {
    const controller = new AbortController()
    const refresh = () => fetchTotGrades({ collection: collectionId, section: category, page: 1, perPage: 50, signal: controller.signal })
      .then(({ grades }) => setResult({ key: requestKey, courses: grades, status: 'ready' }))
      .catch((error) => {
        if (error?.name !== 'AbortError') setResult({ key: requestKey, courses: [], status: 'error', errorMessage: error.message })
      })
    refresh()
    const timer = window.setInterval(refresh, 30000)
    return () => { window.clearInterval(timer); controller.abort() }
  }, [collectionId, category, retryKey, requestKey])

  const basePath = collectionId === 'teacher' ? '/training/teacher-videos' : '/training/student-videos'

  return (
    <PageLayout title={title} breadcrumbItems={['Training', title]}>
      <TrainingContentContainer>
        <header className="max-w-3xl">
          <p className="text-sm font-semibold uppercase tracking-[0.16em] text-green-700">{t('Learning library')}</p>
          <h2 className="mt-2 text-2xl font-bold tracking-tight text-green-950 sm:text-3xl">{t('Choose a school level')}</h2>
          <p className="mt-3 leading-7 text-gray-600">{t('Browse video courses by school level.')}</p>
        </header>
        <div className="mt-8"><TrainingCategoryTabs /></div>
        <section id="video-course-list" role="tabpanel" aria-labelledby={`training-category-${category}`} className="mt-8">
          {status === 'loading' && <p role="status" className="rounded-2xl bg-white p-8 text-center text-gray-600">{t('Loading courses')}</p>}
          {status === 'error' && <div role="alert" className="rounded-2xl border border-red-200 bg-red-50 p-6 text-center text-red-900"><p>{errorMessage || t('Unable to load courses')}</p><button type="button" className="mt-3 font-semibold underline" onClick={() => setRetryKey((key) => key + 1)}>{t('Try again')}</button></div>}
          {status === 'ready' && courses.length === 0 && (
            <div className="rounded-2xl border border-green-100 bg-white px-6 py-14 text-center shadow-sm">
              <span aria-hidden="true" className="mx-auto grid h-14 w-14 place-items-center rounded-full bg-green-50 text-green-800">
                <svg viewBox="0 0 24 24" fill="none" className="h-7 w-7" stroke="currentColor" strokeWidth="1.6" aria-hidden="true"><path d="M3 5.5c3.5-.9 6.5-.4 9 1.5v12c-2.5-1.9-5.5-2.4-9-1.5v-12Zm18 0c-3.5-.9-6.5-.4-9 1.5v12c2.5-1.9 5.5-2.4 9-1.5v-12Z" strokeLinejoin="round" /></svg>
              </span>
              <h3 className="mt-4 text-lg font-bold text-green-950">{t('Courses coming soon')}</h3>
              <p className="mx-auto mt-2 max-w-md text-sm leading-6 text-gray-600">{t('There are no published courses in this category yet.')}</p>
            </div>
          )}
          {status === 'ready' && courses.length > 0 && (
            <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
              {courses.map((course) => (
                <Link key={course.id} to={`${basePath}/${course.id}`} className="group overflow-hidden rounded-2xl border border-green-100 bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:border-green-300 hover:shadow-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-green-800">
                  <img src={course.thumbnail_url || '/images/training-course-placeholder.svg'} alt="" loading="lazy" onError={(event) => { event.currentTarget.src = '/images/training-course-placeholder.svg' }} className="aspect-video w-full bg-green-50 object-cover" />
                  <div className="p-5"><p className="text-xs font-semibold uppercase tracking-wide text-green-700">{t(course.section === 'high' ? 'High School' : course.section === 'middle' ? 'Middle' : 'Primary')}</p><h3 className="mt-2 text-lg font-bold leading-snug text-green-950 group-hover:text-green-800">{course.title}</h3>{course.description && <p className="mt-2 line-clamp-3 text-sm leading-6 text-gray-600">{course.description}</p>}<span className="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-green-800">{t('View course')} <span aria-hidden="true">→</span></span></div>
                </Link>
              ))}
            </div>
          )}
        </section>
      </TrainingContentContainer>
    </PageLayout>
  )
}
