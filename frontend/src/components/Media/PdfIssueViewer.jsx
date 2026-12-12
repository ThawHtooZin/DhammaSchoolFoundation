import { useEffect, useRef, useState } from 'react'
import { useLanguage } from '../../i18n/useLanguage.js'
import { localized } from '../../services/mediaApi.js'

const PdfIssueViewer = ({ issue, onClose }) => {
  const { language, t } = useLanguage()
  const dialogRef = useRef(null)
  const closeRef = useRef(null)
  const returnFocus = useRef(null)
  const onCloseRef = useRef(onClose)
  const [previewLoading, setPreviewLoading] = useState(true)
  const [previewError, setPreviewError] = useState(false)
  const readLabel = t(issue.is_journal ? 'Read journal' : 'Read magazine')

  useEffect(() => { onCloseRef.current = onClose }, [onClose])

  useEffect(() => {
    returnFocus.current = document.activeElement
    const previousOverflow = document.body.style.overflow
    document.body.style.overflow = 'hidden'
    closeRef.current?.focus()

    const onKeyDown = (event) => {
      if (event.key === 'Escape') {
        event.preventDefault()
        onCloseRef.current()
      }
      if (event.key !== 'Tab') return
      const focusable = dialogRef.current?.querySelectorAll('a[href], button:not(:disabled), iframe, [tabindex]:not([tabindex="-1"])')
      if (!focusable?.length) return
      const first = focusable[0]
      const last = focusable[focusable.length - 1]
      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault()
        last.focus()
      } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault()
        first.focus()
      }
    }

    document.addEventListener('keydown', onKeyDown)
    return () => {
      document.body.style.overflow = previousOverflow
      document.removeEventListener('keydown', onKeyDown)
      returnFocus.current?.focus?.()
    }
  }, [])

  return (
    <div aria-describedby="pdf-preview-status" aria-label={localized(issue.title, language)} aria-modal="true" className="media-viewer fixed inset-0 z-[1000] flex h-dvh flex-col bg-[#101d17] text-white" ref={dialogRef} role="dialog" tabIndex={-1}>
      <header className="flex min-h-[4.5rem] items-center justify-between gap-3 border-b border-white/15 px-4 py-3 sm:px-6">
        <div className="min-w-0">
          <h2 className="break-words text-sm font-semibold leading-snug sm:text-base">{localized(issue.title, language)}</h2>
          <p className="mt-1 text-xs text-white/65">{t(issue.is_journal ? 'Journal' : 'Magazine')}</p>
        </div>
        <div className="flex shrink-0 items-center gap-2">
          <a className="media-focus inline-flex min-h-10 items-center gap-2 rounded-lg bg-white px-3 py-2 text-xs font-semibold text-[#103d2b] hover:bg-[#e8efe7] sm:px-4 sm:text-sm" href={issue.download_url} rel="noreferrer" target="_blank">
            <span aria-hidden="true">↓</span>{t('Download PDF')}
          </a>
          <button aria-label={t('Close viewer')} className="media-focus grid size-10 shrink-0 place-items-center rounded-full bg-white/10 text-2xl hover:bg-white/20" onClick={() => onCloseRef.current()} ref={closeRef} type="button">×</button>
        </div>
      </header>
      <div className="relative flex min-h-0 flex-1 items-center justify-center p-2 sm:p-4">
        {previewLoading && !previewError && <p className="absolute z-10 rounded-lg bg-[#101d17]/85 px-4 py-3 text-sm text-white/80" role="status">{t('Loading PDF')}</p>}
        <iframe
          className="h-full min-h-0 w-full bg-[#252b27]"
          loading="eager"
          onError={() => { setPreviewLoading(false); setPreviewError(true) }}
          onLoad={() => setPreviewLoading(false)}
          src={issue.preview_url}
          title={`${readLabel}: ${localized(issue.title, language)}`}
        />
      </div>
      <p className="px-4 pb-2 text-center text-xs text-white/65" id="pdf-preview-status" role={previewError ? 'status' : undefined}>
        {previewError ? t('PDF preview unavailable') : t('PDF preview fallback')}
      </p>
    </div>
  )
}

export default PdfIssueViewer
