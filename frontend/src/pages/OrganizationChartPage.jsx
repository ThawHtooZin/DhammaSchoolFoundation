import { useId } from 'react'
import PageLayout from '../components/PageLayout.jsx'
import { useLanguage } from '../i18n/useLanguage.js'

const title = 'Organization Chart'

const roleGroups = [
  { id: 'patron', role: 'Patron / Advisor', photos: Array(10).fill('') },
  { id: 'chairman', role: 'Chairman / President', photos: [''] },
  { id: 'vice-chairman', role: 'Vice Chairman', photos: Array(2).fill('') },
  { id: 'secretary', role: 'Secretary', photos: Array(3).fill('') },
  { id: 'joint-secretary', role: 'Joint Secretary', photos: Array(5).fill('') },
  { id: 'treasurer', role: 'Treasurer', photos: [''] },
  { id: 'auditor', role: 'Auditor', photos: [''] },
  { id: 'committee-member', role: 'Committee Member', photos: Array(25).fill('') },
]

function LotusDivider() {
  const petalId = useId()

  return (
    <div aria-hidden="true" className="mt-2 flex items-center justify-center gap-3 text-yellow-500">
      <span className="h-px w-12 bg-current" />
      <svg viewBox="0 0 120 90" className="h-9 w-12">
        <defs>
          <path id={petalId} d="M60 8 C71 26 73 47 60 68 C47 47 49 26 60 8Z" />
        </defs>
        <g fill="currentColor" stroke="white" strokeWidth="2">
          <use href={`#${petalId}`} transform="rotate(-62 60 68)" />
          <use href={`#${petalId}`} transform="rotate(62 60 68)" />
          <use href={`#${petalId}`} transform="rotate(-32 60 68)" />
          <use href={`#${petalId}`} transform="rotate(32 60 68)" />
          <use href={`#${petalId}`} />
        </g>
        <path d="M22 72 Q60 86 98 72" fill="none" stroke="currentColor" strokeWidth="2.5" strokeLinecap="round" />
      </svg>
      <span className="h-px w-12 bg-current" />
    </div>
  )
}

export default function OrganizationChartPage() {
  const { language, t } = useLanguage()

  return (
    <PageLayout title={title} breadcrumbItems={[title]} bannerTone="solid">
      <div className={`space-y-14 bg-white px-2 py-10 text-center text-green-700 md:px-10 lg:px-42 xl:px-52 ${language === 'my' ? 'font-myanmar' : ''}`}>
        {roleGroups.map(({ id, role, photos }) => {
          const position = t(role)

          return (
            <section key={id} aria-labelledby={id}>
              <h2 id={id} className="text-2xl font-semibold sm:text-3xl">{position}</h2>
              <LotusDivider />
              <ul role="list" className="mt-5 flex flex-wrap justify-center gap-[var(--photo-gap)] [--photo-gap:1rem] [--photo-columns:2] sm:[--photo-columns:3] md:[--photo-columns:4] xl:[--photo-columns:7]">
                {photos.map((src, index) => (
                  <li key={index} className="min-w-0 basis-[calc((100%_+_var(--photo-gap))/var(--photo-columns)_-_var(--photo-gap))]">
                    <img
                      src={src || undefined}
                      alt=""
                      loading="lazy"
                      className="aspect-[2/3] w-full rounded-[14px] border-8 border-yellow-500 object-cover shadow-md shadow-green-700/20"
                    />
                    <p className="mt-2 text-sm font-normal leading-relaxed">{position}</p>
                  </li>
                ))}
              </ul>
            </section>
          )
        })}
      </div>
    </PageLayout>
  )
}
