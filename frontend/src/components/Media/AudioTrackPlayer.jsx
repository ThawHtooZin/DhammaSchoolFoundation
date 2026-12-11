import { useEffect, useRef, useState } from 'react'
import { useLanguage } from '../../i18n/useLanguage.js'
import { localized } from '../../services/mediaApi.js'

let activeAudioElement = null

const AudioTrackPlayer = ({ track, index = 0, compact = false }) => {
  const { language, t } = useLanguage()
  const audioRef = useRef(null)
  const [unavailable, setUnavailable] = useState(false)
  const title = localized(track.title, language)

  useEffect(() => () => {
    if (audioRef.current && audioRef.current === activeAudioElement) {
      audioRef.current.pause()
      activeAudioElement = null
    }
  }, [])

  function handlePlay(event) {
    const currentAudio = event.currentTarget
    if (activeAudioElement && activeAudioElement !== currentAudio) activeAudioElement.pause()
    activeAudioElement = currentAudio
    setUnavailable(false)
  }

  function handleUnavailable() {
    setUnavailable(true)
    if (audioRef.current === activeAudioElement) activeAudioElement = null
  }

  return (
    <article className={compact ? 'min-w-0 border-b border-gray-100 px-3 py-3 last:border-b-0' : 'media-card min-w-0 p-4 sm:p-5'}>
      <div className={`flex items-start gap-3 ${compact ? 'mb-2' : 'mb-4'}`}>
        <span aria-hidden="true" className={`grid shrink-0 place-items-center overflow-hidden rounded-lg ${compact ? 'size-10 bg-white p-0.5' : 'size-10 bg-[var(--media-soft-green)] text-[var(--media-forest)]'}`}>
          {compact ? (
            <img alt="" className="size-full object-contain" src="/images/dhammaschoollogo.png" />
          ) : String(index + 1).padStart(2, '0')}
        </span>
        <div className="min-w-0 flex-1">
          <h3 className={`${compact ? 'text-base' : 'text-lg sm:text-xl'} break-words font-semibold leading-snug text-[var(--media-primary-text)]`}>{title}</h3>
          {localized(track.description, language) && <p className={`break-words text-[var(--media-muted-text)] ${compact ? 'mt-0.5 text-xs leading-5' : 'mt-1 text-sm leading-6'}`}>{localized(track.description, language)}</p>}
        </div>
      </div>
      <audio
        aria-label={`${t('Listen')}: ${title}`}
        className={`block w-full max-w-full accent-[#1d6647] ${compact ? 'h-9 min-h-9' : 'min-h-10'}`}
        controls
        onCanPlay={() => setUnavailable(false)}
        onError={handleUnavailable}
        onPlay={handlePlay}
        preload={compact ? 'metadata' : 'none'}
        ref={audioRef}
        src={track.audio_url}
      >
        {t('Audio unavailable')}
      </audio>
      {unavailable && <p className="mt-2 text-sm text-amber-800" role="status">{t('Audio unavailable')}</p>}
    </article>
  )
}

export default AudioTrackPlayer
