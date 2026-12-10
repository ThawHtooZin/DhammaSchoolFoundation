import { useState } from 'react'
import { useLanguage } from '../../i18n/useLanguage.js'
import { localized } from '../../services/mediaApi.js'

const AudioTrackPlayer = ({ track, index = 0, dark = false }) => {
  const { language, t } = useLanguage()
  const [unavailable, setUnavailable] = useState(false)
  const palette = dark ? 'border-white/10 bg-white/[0.06] text-white' : 'border-[#e3ebe5] bg-white text-[#183b27]'
  return (
    <article className={`rounded-2xl border p-4 sm:p-5 ${palette}`}>
      <div className="mb-3 flex items-start gap-3">
        <span aria-hidden="true" className={`grid size-10 shrink-0 place-items-center rounded-full text-sm font-bold ${dark ? 'bg-[#d7b66a] text-[#193324]' : 'bg-[#edf5ef] text-[#126b36]'}`}>{String(index + 1).padStart(2, '0')}</span>
        <div className="min-w-0 flex-1">
          <h3 className="font-semibold leading-snug">{localized(track.title, language)}</h3>
          {localized(track.description, language) && <p className={`mt-1 text-sm ${dark ? 'text-white/60' : 'text-[#708075]'}`}>{localized(track.description, language)}</p>}
        </div>
      </div>
      <audio aria-label={`${t('Listen')}: ${localized(track.title, language)}`} className="w-full accent-[#126b36]" controls preload="none" src={track.audio_url} onError={() => setUnavailable(true)} onCanPlay={() => setUnavailable(false)}>
        {t('Audio unavailable')}
      </audio>
      {unavailable && <p className={`mt-2 text-sm ${dark ? 'text-amber-200' : 'text-amber-800'}`} role="status">{t('Audio unavailable')}</p>}
    </article>
  )
}

export default AudioTrackPlayer
