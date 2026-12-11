import { useEffect, useRef } from 'react'
import { useLanguage } from '../../i18n/useLanguage.js'
import { localized } from '../../services/mediaApi.js'

const PdfIssueViewer = ({ issue, onClose }) => {
  const { language, t } = useLanguage()
  const dialogRef = useRef(null)
  const returnFocus = useRef(null)

  useEffect(() => {
    returnFocus.current = document.activeElement
    dialogRef.current?.focus()
    const onKeyDown = (event) => { if (event.key === 'Escape') onClose() }
    document.addEventListener('keydown', onKeyDown)
    return () => {
      document.removeEventListener('keydown', onKeyDown)
      returnFocus.current?.focus?.()
    }
  }, [onClose])

  return (
    <div aria-label={localized(issue.title, language)} aria-modal="true" className="fixed inset-0 z-[1000] flex flex-col bg-[#101713] text-white" ref={dialogRef} role="dialog" tabIndex={-1}>
      <header className="flex min-h-16 items-center justify-between gap-3 border-b border-white/10 px-4 py-3 sm:px-6">
        <div className="min-w-0">
          <h2 className="truncate text-sm font-semibold sm:text-base">{localized(issue.title, language)}</h2>
          <p className="text-xs text-white/60">{t('Magazine issue')}</p>
        </div>
        <div className="flex shrink-0 items-center gap-2">
          <a className="rounded-full bg-white px-4 py-2 text-xs font-semibold text-[#14251a] hover:bg-emerald-50 sm:text-sm" href={issue.download_url} rel="noreferrer" target="_blank">{t('Download PDF')}</a>
          <button aria-label={t('Close viewer')} className="rounded-full bg-white/10 px-3 py-1 text-2xl hover:bg-white/20" onClick={onClose} type="button">×</button>
        </div>
      </header>
      <iframe className="min-h-0 flex-1 bg-[#272d29]" src={issue.preview_url} title={localized(issue.title, language)} />
      <p className="sr-only">{t('PDF preview unavailable')}</p>
    </div>
  )
}

export default PdfIssueViewer
