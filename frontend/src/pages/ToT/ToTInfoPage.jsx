
import { useState } from 'react'
import PageLayout from '../../components/PageLayout.jsx'
import TrainingContentContainer from '../../components/TrainingContentContainer.jsx'
import { totProfiles } from '../../data/totProfiles.js'
import { useLanguage } from '../../i18n/useLanguage.js'

function ProfileCard({ person }) {
  const { language, t } = useLanguage()
  const [imageFailed, setImageFailed] = useState(false)

  const initials = person.name
    .split(/\s+/)
    .map((part) => part[0])
    .join('')
    .slice(0, 2)

  return (
    <article className="flex h-full min-w-0 flex-col overflow-hidden rounded-2xl border border-green-100 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
      <div className="relative aspect-[4/3] overflow-hidden bg-gradient-to-br from-green-50 via-emerald-50 to-[#f5edda]">
        {person.image && !imageFailed ? (
          <img
            src={person.image}
            alt={person.name}
            loading="lazy"
            onError={() => setImageFailed(true)}
            className="h-full w-full object-cover"
          />
        ) : (
          <div aria-hidden="true" className="grid h-full place-items-center">
            <span className="grid size-16 place-items-center rounded-full border border-white bg-white/80 text-xl font-bold text-green-800 shadow-sm">
              {initials}
            </span>
          </div>
        )}
      </div>

      <div className="flex flex-1 flex-col p-5 sm:p-6">
        <dl className="space-y-5">
          <div>
            <dt className={`text-sm font-bold text-green-950 ${language === 'my' ? 'font-myanmar' : ''}`}>
              {t('Name')}
            </dt>
            <dd className={`mt-1 text-base leading-7 text-slate-700 sm:text-lg ${language === 'my' ? 'font-myanmar' : ''}`}>
              {person.name || '—'}
            </dd>
          </div>

          <div>
            <dt className={`text-sm font-bold text-green-950 ${language === 'my' ? 'font-myanmar' : ''}`}>
              {t('Position')}
            </dt>
            <dd className="mt-1 text-sm leading-6 text-slate-700 sm:text-base">
              {person.roleTitle || '—'}
            </dd>
          </div>

          <div>
            {/* <dt className={`text-sm font-bold text-green-950 ${language === 'my' ? 'font-myanmar' : ''}`}>
              {t('Description')}
            </dt>
            <dd className="mt-1 text-sm leading-6 text-slate-600 sm:text-base">
              {person.description || '—'}
            </dd> */}
          </div>
        </dl>
      </div>
    </article>
  )
}

const normalizeTrackPosition = (index, profileCount) =>
  ((index % profileCount) + profileCount) % profileCount + profileCount

function ProfileCarousel({ title, people }) {
  const { t } = useLanguage()
  const profilesPerPage = 8
  const pageCount = Math.ceil(people.length / profilesPerPage)
  const [currentPage, setCurrentPage] = useState(0)
  const [trackIndex, setTrackIndex] = useState(pageCount > 1 ? pageCount : 0)
  const [isTransitionEnabled, setIsTransitionEnabled] = useState(true)

  if (people.length === 0) return null

  const pages = Array.from(
    { length: pageCount },
    (_, pageIndex) =>
      people.slice(
        pageIndex * profilesPerPage,
        (pageIndex + 1) * profilesPerPage
      )
  )
  const carouselPages = pageCount > 1 ? [...pages, ...pages, ...pages] : pages

  const move = (direction) => {
    setCurrentPage((page) => (page + direction + pageCount) % pageCount)
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches
    setTrackIndex((index) => {
      const nextIndex = index + direction
      return reduceMotion
        ? normalizeTrackPosition(nextIndex, pageCount)
        : nextIndex
    })
  }

  const handleTrackTransitionEnd = (event) => {
    if (event.target !== event.currentTarget) return

    if (trackIndex < pageCount || trackIndex >= pageCount * 2) {
      setIsTransitionEnabled(false)
      setTrackIndex(normalizeTrackPosition(trackIndex, pageCount))
      window.requestAnimationFrame(() => setIsTransitionEnabled(true))
    }
  }

  return (
    <section className="mt-12 first:mt-0">
      {/* Section Heading */}
      <div className="mb-6 flex items-end gap-4">
        <div>
          <p className="text-xs font-semibold uppercase tracking-[0.16em] text-green-700">
            {t('Our people')}
          </p>

          <h2 className="mt-1 text-2xl font-bold text-green-950 sm:text-3xl">
            {title}
          </h2>
        </div>

        <span
          aria-hidden="true"
          className="mb-2 h-px flex-1 bg-green-100"
        />
      </div>

      {/* Carousel */}
      <div className="relative px-12 sm:px-14">
        <div className="overflow-hidden">
          <div
            className="tot-profile-track"
            onTransitionEnd={handleTrackTransitionEnd}
            style={{
              '--tot-profile-track-width': `${carouselPages.length * 100}%`,
              '--tot-profile-page-width': `${100 / carouselPages.length}%`,
              transform: `translateX(-${trackIndex * (100 / carouselPages.length)}%)`,
              transition: isTransitionEnabled ? undefined : 'none',
            }}
          >
            {carouselPages.map((page, slideIndex) => {
              return (
                <div
                  key={`page-${slideIndex}`}
                  className="tot-profile-page"
                  aria-hidden={slideIndex !== trackIndex}
                >
                  <div className="grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-5">
                    {page.map((person) => (
                      <ProfileCard key={person.id} person={person} />
                    ))}
                  </div>
                </div>
              )
            })}
          </div>
        </div>

        <button
          type="button"
          onClick={() => move(-1)}
          disabled={pageCount <= 1}
          aria-label={t('Previous profiles')}
          className="absolute left-0 top-1/2 z-10 grid size-11 -translate-y-1/2 place-items-center rounded-full border border-green-200 bg-white text-green-800 shadow-md transition hover:border-green-700 hover:bg-green-800 hover:text-white disabled:cursor-not-allowed disabled:opacity-30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-800"
        >
          <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" className="size-5">
            <path
              d="m15 18-6-6 6-6"
              stroke="currentColor"
              strokeWidth="1.8"
              strokeLinecap="round"
              strokeLinejoin="round"
            />
          </svg>
        </button>
        <button
          type="button"
          onClick={() => move(1)}
          disabled={pageCount <= 1}
          aria-label={t('Next profiles')}
          className="absolute right-0 top-1/2 z-10 grid size-11 -translate-y-1/2 place-items-center rounded-full border border-green-200 bg-white text-green-800 shadow-md transition hover:border-green-700 hover:bg-green-800 hover:text-white disabled:cursor-not-allowed disabled:opacity-30 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-800"
        >
          <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" className="size-5">
            <path
              d="m9 18 6-6-6-6"
              stroke="currentColor"
              strokeWidth="1.8"
              strokeLinecap="round"
              strokeLinejoin="round"
            />
          </svg>
        </button>
      </div>

      <p aria-live="polite" className="mt-5 text-center text-sm tabular-nums text-slate-500">
        {String(currentPage + 1).padStart(2, '0')} / {String(pageCount).padStart(2, '0')}
      </p>
    </section>
  )
}

export default function ToTInfoPage() {
  const { t } = useLanguage()

  const hasProfiles =
    totProfiles.technicalTeachers.length > 0 ||
    totProfiles.totInstructors.length > 0

  return (
    <PageLayout
      title="ToT Information"
      breadcrumbItems={['Training', 'ToT']}
    >
      <TrainingContentContainer
        paddingClassName="px-4 md:px-10 lg:px-20 xl:px-14"
        maxWidthClassName="max-w-screen-2xl"
      >

        {/* Profile Sections */}
        {hasProfiles ? (
          <div className="mt-10">

            <ProfileCarousel
              title="နည်းပညာဆရာ/ဆရာမများ"
              people={totProfiles.technicalTeachers}
            />

            <ProfileCarousel
              title="ဆရာဖြစ်သင်တန်းနည်းပြ ဆရာ/ဆရာမများ"
              people={totProfiles.totInstructors}
            />

          </div>
        ) : (
          <div className="mt-8 rounded-2xl border border-dashed border-green-200 bg-green-50/60 px-6 py-10 text-center">
            <p className="font-semibold text-green-950">
              {t('Profile information will be added soon.')}
            </p>
          </div>
        )}

      </TrainingContentContainer>
    </PageLayout>
  )
}
