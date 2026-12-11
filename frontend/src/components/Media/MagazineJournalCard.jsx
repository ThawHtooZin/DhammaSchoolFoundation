import { useState } from 'react'
import { useLanguage } from '../../i18n/useLanguage.js'
import { localized } from '../../services/mediaApi.js'
import PdfIssueViewer from './PdfIssueViewer.jsx'

const MagazineJournalCard = ({ issue }) => {
  const { language, t } = useLanguage()
  const [isReaderOpen, setIsReaderOpen] = useState(false)
  const title = localized(issue.title, language)
  const publicationLabel = t(issue.is_journal ? 'Journal' : 'Magazine')
  const readLabel = t(issue.is_journal ? 'Read journal' : 'Read magazine')

  return (
    <article className="min-w-0">
      <div className="relative block aspect-[2/3] w-full overflow-hidden rounded-[14px] border-8 border-yellow-500 bg-black text-left">
        {issue.cover_url ? (
          <img alt={`${t(issue.is_journal ? 'Journal cover' : 'Magazine cover')}: ${title}`} className="absolute inset-0 h-full w-full object-cover border" height="640" loading="lazy" src={issue.cover_url} width="480" />
        ) : (
          <div className="absolute inset-0 flex flex-col items-center justify-center gap-4 bg-[#e8efe7] px-5 text-center">
            <svg aria-hidden="true" className="size-10 text-[var(--media-forest)]" fill="none" viewBox="0 0 40 40">
              <path d="M10 5.5h13l8 8V34H10z" stroke="currentColor" strokeLinejoin="round" strokeWidth="1.7" />
              <path d="M23 6v8h8M15 21h11M15 26h11" stroke="currentColor" strokeLinecap="round" strokeWidth="1.7" />
            </svg>
            <p className="break-words text-base font-semibold leading-snug text-black">{title}</p>
          </div>
        )}
      </div>

      <div className="pt-2">
        <p className="text-xs font-semibold uppercase tracking-[0.14em] text-black">{publicationLabel}</p>
        <h3 className="line-clamp-2 min-h-[36px] text-[18px] font-semibold leading-7 text-black">{title}</h3>
        <div className="mt-2 flex items-center justify-between gap-2 text-sm font-medium leading-5">
          <button
            aria-label={`${readLabel}: ${title}`}
            className="media-focus inline-flex min-h-7 items-center gap-1.5 bg-green-700 p-2 text-left text-white hover:bg-green-800"
            onClick={() => setIsReaderOpen(true)}
            type="button"
          >
            <span>{readLabel}</span>
            <svg aria-hidden="true" className="size-3" fill="none" viewBox="0 0 12 12"><path d="m3.5 1.5 4.5 4.5-4.5 4.5" stroke="currentColor" strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.2" /></svg>
          </button>
          <a aria-label={`${t('Download')}: ${title}`} className="media-focus inline-grid size-7 shrink-0 place-items-center text-black hover:text-gray-200" href={issue.download_url} rel="noreferrer" target="_blank">
            <svg aria-hidden="true" className="size-[17px]" fill="none" viewBox="0 0 20 20"><path d="M10 2.5v9m0 0 3.5-3.5M10 11.5 6.5 8M3.5 13.5v3h13v-3" stroke="currentColor" strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.6" /></svg>
          </a>
        </div>
      </div>
      {isReaderOpen && <PdfIssueViewer issue={issue} onClose={() => setIsReaderOpen(false)} />}
    </article>
  )
}

export default MagazineJournalCard
