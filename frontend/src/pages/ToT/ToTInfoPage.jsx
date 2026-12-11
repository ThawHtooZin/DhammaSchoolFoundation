
import { useState } from 'react'
import PageLayout from '../../components/PageLayout.jsx'
import TrainingContentContainer from '../../components/TrainingContentContainer.jsx'
import { totProfiles } from '../../data/totProfiles.js'
import { useLanguage } from '../../i18n/useLanguage.js'

function ProfileCard({ person }) {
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

      <div className="flex flex-1 flex-col p-3 sm:p-4">
        <p className="text-[10px] font-semibold uppercase tracking-wider text-green-700 sm:text-xs">
          {person.roleTitle}
        </p>

        <h3 className="mt-2 text-sm font-bold leading-6 text-green-950 sm:text-base">
          {person.name}
        </h3>

        {person.description && (
          <p className="mt-2 text-xs leading-5 text-gray-600 sm:text-sm sm:leading-6">
            {person.description}
          </p>
        )}
      </div>
    </article>
  )
}

function ProfileCarousel({ title, people }) {
  const { t } = useLanguage()
  const [currentPage, setCurrentPage] = useState(0)

  if (people.length === 0) return null

  const visibleProfiles = 8
  const totalPages = Math.ceil(people.length / visibleProfiles)

  const nextPage = () => {
    setCurrentPage((page) => (page + 1) % totalPages)
  }

  const previousPage = () => {
    setCurrentPage((page) => (page - 1 + totalPages) % totalPages)
  }

  const displayedPeople = people.slice(
    currentPage * visibleProfiles,
    currentPage * visibleProfiles + visibleProfiles
  )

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
      <div className="relative flex items-center gap-2 sm:gap-4">

        {/* Previous Button */}
        <button
          type="button"
          onClick={previousPage}
          disabled={totalPages <= 1}
          aria-label="Previous profiles"
          className="z-10 flex size-9 shrink-0 items-center justify-center rounded-full border border-green-200 bg-white text-green-800 shadow-sm transition-all hover:border-green-700 hover:bg-green-800 hover:text-white disabled:cursor-not-allowed disabled:opacity-30 sm:size-11"
        >
          <svg
            aria-hidden="true"
            viewBox="0 0 24 24"
            fill="none"
            className="size-5 sm:size-6"
          >
            <path
              d="m15 18-6-6 6-6"
              stroke="currentColor"
              strokeWidth="2"
              strokeLinecap="round"
              strokeLinejoin="round"
            />
          </svg>
        </button>

        {/* Profile Grid */}
        <div className="min-w-0 flex-1 overflow-hidden">
          <div
            key={currentPage}
            className="grid grid-cols-2 gap-3 animate-profile-slide sm:grid-cols-4 sm:gap-5"
          >
            {displayedPeople.map((person) => (
              <ProfileCard key={person.id} person={person} />
            ))}
          </div>
        </div>

        {/* Next Button */}
        <button
          type="button"
          onClick={nextPage}
          disabled={totalPages <= 1}
          aria-label="Next profiles"
          className="z-10 flex size-9 shrink-0 items-center justify-center rounded-full border border-green-200 bg-white text-green-800 shadow-sm transition-all hover:border-green-700 hover:bg-green-800 hover:text-white disabled:cursor-not-allowed disabled:opacity-30 sm:size-11"
        >
          <svg
            aria-hidden="true"
            viewBox="0 0 24 24"
            fill="none"
            className="size-5 sm:size-6"
          >
            <path
              d="m9 18 6-6-6-6"
              stroke="currentColor"
              strokeWidth="2"
              strokeLinecap="round"
              strokeLinejoin="round"
            />
          </svg>
        </button>

      </div>

      {/* Pagination Indicators */}
      {totalPages > 1 && (
        <div className="mt-6 flex justify-center gap-2">
          {Array.from({ length: totalPages }, (_, index) => (
            <button
              key={index}
              type="button"
              onClick={() => setCurrentPage(index)}
              aria-label={`Go to profile page ${index + 1}`}
              aria-current={currentPage === index ? 'page' : undefined}
              className={`h-2 rounded-full transition-all duration-300 ${
                currentPage === index
                  ? 'w-7 bg-green-800'
                  : 'w-2 bg-green-200 hover:bg-green-400'
              }`}
            />
          ))}
        </div>
      )}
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
      <TrainingContentContainer>

        {/* Page Header */}
        <header className="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0b3f2a] via-[#145b3b] to-[#1d7049] px-6 py-8 text-white shadow-sm sm:px-9 sm:py-10">
          <div
            aria-hidden="true"
            className="absolute -right-10 -top-16 h-56 w-56 rounded-full border-[28px] border-white/5 sm:-right-2 sm:h-72 sm:w-72"
          />

          <div className="relative max-w-2xl">
            <p className="text-sm font-semibold uppercase tracking-[0.16em] text-emerald-100">
              {t('Training of Teachers')}
            </p>

            <h2 className="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">
              {t('Our people')}
            </h2>

            <p className="mt-4 max-w-xl leading-7 text-green-50">
              {t('Meet the instructors and people who support the program.')}
            </p>
          </div>
        </header>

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
