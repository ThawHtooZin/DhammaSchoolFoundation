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
    <article className="flex h-full flex-col overflow-hidden rounded-2xl border border-green-100 bg-white shadow-sm">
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
            <span className="grid h-20 w-20 place-items-center rounded-full border border-white bg-white/80 text-2xl font-bold text-green-800 shadow-sm">{initials}</span>
          </div>
        )}
      </div>
      <div className="flex flex-1 flex-col p-5">
        <p className="text-xs font-semibold uppercase tracking-[0.14em] text-green-700">{person.roleTitle || person.role}</p>
        <h3 className="mt-2 text-xl font-bold text-green-950">{person.name}</h3>
        {person.description && <p className="mt-3 leading-6 text-gray-600">{person.description}</p>}
      </div>
    </article>
  )
}

function ProfileGroup({ title, people }) {
  const { t } = useLanguage()
  if (people.length === 0) return null

  return (
    <section className="mt-12 first:mt-0">
      <div className="mb-5 flex items-end gap-4">
        <div>
          <p className="text-xs font-semibold uppercase tracking-[0.16em] text-green-700">{t('Our people')}</p>
          <h2 className="mt-1 text-2xl font-bold text-green-950 sm:text-3xl">{t(title)}</h2>
        </div>
        <span aria-hidden="true" className="mb-2 h-px flex-1 bg-green-100" />
      </div>
      <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        {people.map((person) => <ProfileCard key={person.id} person={person} />)}
      </div>
    </section>
  )
}

export default function ToTInfoPage() {
  const { t } = useLanguage()
  const instructors = totProfiles.filter(({ role }) => role === 'instructor')
  const technicians = totProfiles.filter(({ role }) => role === 'technician')

  return (
    <PageLayout title="ToT Information" breadcrumbItems={['Training', 'ToT']}>
      <TrainingContentContainer>
        <header className="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#0b3f2a] via-[#145b3b] to-[#1d7049] px-6 py-8 text-white shadow-sm sm:px-9 sm:py-10">
          <div aria-hidden="true" className="absolute -right-10 -top-16 h-56 w-56 rounded-full border-[28px] border-white/5 sm:-right-2 sm:h-72 sm:w-72" />
          <div className="relative max-w-2xl">
            <p className="text-sm font-semibold uppercase tracking-[0.16em] text-emerald-100">{t('Training of Teachers')}</p>
            <h2 className="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">{t('Our people')}</h2>
            <p className="mt-4 max-w-xl leading-7 text-green-50">{t('Meet the instructors and people who support the program.')}</p>
          </div>
        </header>

        {totProfiles.length === 0 ? (
          <div className="mt-8 rounded-2xl border border-dashed border-green-200 bg-green-50/60 px-6 py-10 text-center">
            <p className="font-semibold text-green-950">{t('Profile information will be added soon.')}</p>
          </div>
        ) : (
          <div className="mt-10">
            <ProfileGroup title="Instructors" people={instructors} />
            <ProfileGroup title="Technical Team" people={technicians} />
          </div>
        )}
      </TrainingContentContainer>
    </PageLayout>
  )
}
