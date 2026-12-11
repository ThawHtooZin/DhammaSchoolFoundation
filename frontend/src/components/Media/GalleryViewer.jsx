import { useEffect, useRef, useState } from 'react'
import { useLanguage } from '../../i18n/useLanguage.js'
import { localized } from '../../services/mediaApi.js'

const GalleryViewer = ({ album, onBack }) => {
  const { language, t } = useLanguage()
  const overlayRef = useRef(null)
  const previousFocus = useRef(null)
  const [active, setActive] = useState(-1)
  const [activeUnavailable, setActiveUnavailable] = useState(false)
  const photos = Array.isArray(album?.photos) ? album.photos : []

  useEffect(() => {
    if (active < 0) return undefined
    previousFocus.current = document.activeElement
    const previousOverflow = document.body.style.overflow
    document.body.style.overflow = 'hidden'
    overlayRef.current?.focus()

    const onKeyDown = (event) => {
      if (event.key === 'Escape') setActive(-1)
      if (event.key === 'ArrowLeft') { setActiveUnavailable(false); setActive((index) => (index - 1 + photos.length) % photos.length) }
      if (event.key === 'ArrowRight') { setActiveUnavailable(false); setActive((index) => (index + 1) % photos.length) }
    }
    document.addEventListener('keydown', onKeyDown)
    return () => {
      document.body.style.overflow = previousOverflow
      document.removeEventListener('keydown', onKeyDown)
      previousFocus.current?.focus?.()
    }
  }, [active, photos.length])

  return (
    <section>
      <button className="mb-5 inline-flex items-center gap-2 rounded-full border border-[#dce6de] bg-white px-4 py-2 text-sm font-semibold text-[#245839] hover:bg-[#f2f7f3]" onClick={onBack} type="button">← {t('Back to albums')}</button>
      <div className="mb-5">
        <h2 className="text-2xl font-semibold text-[#183b27]">{localized(album.title, language)}</h2>
        {localized(album.description, language) && <p className="mt-2 max-w-2xl text-sm leading-6 text-[#66756a]">{localized(album.description, language)}</p>}
      </div>
      <div className="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
        {photos.map((photo, index) => (
          <button aria-label={`${t('Open photo')} ${index + 1}`} className="group aspect-square overflow-hidden rounded-xl bg-[#eaf0eb] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#126b36]" key={photo.id} onClick={() => { setActiveUnavailable(false); setActive(index) }} type="button">
            <img alt={localized(photo.caption, language) || ''} className="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]" loading="lazy" onError={(event) => { event.currentTarget.style.visibility = 'hidden' }} src={photo.url} />
          </button>
        ))}
      </div>
      {active >= 0 && photos[active] && (
        <div aria-label={localized(album.title, language)} aria-modal="true" className="fixed inset-0 z-[1000] grid h-dvh w-full place-items-center bg-[#07130c]/95 p-3 text-white sm:p-6" onClick={(event) => { if (event.target === event.currentTarget) setActive(-1) }} ref={overlayRef} role="dialog" tabIndex={-1}>
          <div className="relative flex h-full max-h-[900px] w-full max-w-6xl items-center justify-center">
            <div className="absolute inset-x-0 top-0 z-10 flex items-center justify-between gap-4 p-2 sm:p-4">
              <span aria-live="polite" className="rounded-full bg-black/40 px-3 py-1 text-sm">{active + 1} / {photos.length}</span>
              <button aria-label={t('Close viewer')} className="rounded-full bg-white/15 px-3 py-1 text-2xl hover:bg-white/25" onClick={() => setActive(-1)} type="button">×</button>
            </div>
            {activeUnavailable ? <p className="rounded-xl bg-black/50 px-5 py-4 text-center">{t('Media unavailable')}</p> : <img alt={localized(photos[active].caption, language) || localized(album.title, language)} className="max-h-[calc(100dvh-5rem)] max-w-full rounded-lg object-contain" onError={() => setActiveUnavailable(true)} src={photos[active].url} />}
            {photos.length > 1 && <>
              <button aria-label={t('Previous photo')} className="absolute left-0 rounded-full bg-black/55 px-4 py-2 text-2xl hover:bg-black/80" onClick={() => { setActiveUnavailable(false); setActive((index) => (index - 1 + photos.length) % photos.length) }} type="button">‹</button>
              <button aria-label={t('Next photo')} className="absolute right-0 rounded-full bg-black/55 px-4 py-2 text-2xl hover:bg-black/80" onClick={() => { setActiveUnavailable(false); setActive((index) => (index + 1) % photos.length) }} type="button">›</button>
            </>}
            {localized(photos[active].caption, language) && <p className="absolute bottom-1 max-w-xl rounded-full bg-black/50 px-4 py-2 text-center text-sm">{localized(photos[active].caption, language)}</p>}
          </div>
        </div>
      )}
    </section>
  )
}

export default GalleryViewer
