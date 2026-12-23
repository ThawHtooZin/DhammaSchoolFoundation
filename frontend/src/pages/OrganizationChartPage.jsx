
import { useId } from 'react'
import PageLayout from '../components/PageLayout.jsx'
import { useLanguage } from '../i18n/useLanguage.js'
import DirectoryStatus from '../components/DirectoryStatus.jsx'
import { usePublicDirectory } from '../hooks/usePublicDirectory.js'

const title = 'Organization Chart'
const photoFrame = 'block h-[310px] w-[210px] rounded-[14px] border-[5px] border-yellow-500 shadow-md shadow-green-700/20'

function LotusDivider() {
  const petalId = useId()

  return (
    <div
      aria-hidden="true"
      className="mt-2 flex items-center justify-center gap-3 text-yellow-500"
    >
      <span className="h-px w-12 bg-current" />

      <svg viewBox="0 0 120 90" className="h-9 w-12">
        <defs>
          <path
            id={petalId}
            d="M60 8 C71 26 73 47 60 68 C47 47 49 26 60 8Z"
          />
        </defs>

        <g fill="currentColor" stroke="white" strokeWidth="2">
          <use href={`#${petalId}`} transform="rotate(-62 60 68)" />
          <use href={`#${petalId}`} transform="rotate(62 60 68)" />
          <use href={`#${petalId}`} transform="rotate(-32 60 68)" />
          <use href={`#${petalId}`} transform="rotate(32 60 68)" />
          <use href={`#${petalId}`} />
        </g>

        <path
          d="M22 72 Q60 86 98 72"
          fill="none"
          stroke="currentColor"
          strokeWidth="2.5"
          strokeLinecap="round"
        />
      </svg>

      <span className="h-px w-12 bg-current" />
    </div>
  )
}

export default function OrganizationChartPage() {
  const { language, t } = useLanguage()
  const { data: groups, loading, error, retry } = usePublicDirectory('/organization-chart')

  return (
    <PageLayout
      title={title}
      breadcrumbItems={[title]}
      bannerTone="solid"
    >
      <div
        className={`space-y-14 bg-white px-2 py-10 text-center text-green-700 sm:px-4 lg:px-6 ${language === 'my' ? 'font-myanmar' : ''
          }`}
      >
        {loading || error ? <DirectoryStatus loading={loading} retry={retry} /> : null}
        {!loading && !error && groups.length === 0 ? (
          <p className="text-green-950">{t('Organization chart information will be added soon.')}</p>
        ) : null}
        {!loading && !error && groups.map(({ id, name, members }) => {
          const position = t(name)

          if (members.length === 0) return null

          return (
            <section key={id} aria-labelledby={'organization-group-' + id}>
              <h2
                id={'organization-group-' + id}
                className="text-2xl font-semibold sm:text-3xl"
              >
                {position}
              </h2>

              <LotusDivider />

              <ul
                role="list"
                className="mt-5 flex flex-wrap justify-center gap-3"
              >
                {members.map((member) => (
                  <li
                    key={member.id}
                    className="w-[210px] shrink-0"
                  >
                    {member.photo_url ? (
                      <img
                        src={member.photo_url}
                        alt={member.name}
                        loading="lazy"
                        className={`${photoFrame} object-cover`}
                      />
                    ) : (
                      <div aria-hidden="true" className={`${photoFrame} !grid place-items-center bg-green-50 text-2xl font-bold text-green-800`}>
                        {member.name.slice(0, 1)}
                      </div>
                    )}

                    <p className="mt-2 text-sm font-semibold leading-relaxed">
                      {member.name}
                    </p>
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
