import { useEffect, useState } from 'react'
import AudioTrackPlayer from '../../components/Media/AudioTrackPlayer.jsx'
import MediaMessage from '../../components/Media/MediaMessage.jsx'
import PageLayout from '../../components/PageLayout'
import { useLanguage } from '../../i18n/useLanguage.js'
import { getDhammaSongs, localized } from '../../services/mediaApi.js'

const DhammaSchoolSongsPage = () => {
  const { language, t } = useLanguage()
  const [tracks, setTracks] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(false)
  const [reloadKey, setReloadKey] = useState(0)

  useEffect(() => {
    const controller = new AbortController()
    getDhammaSongs(controller.signal)
      .then((result) => { if (!controller.signal.aborted) { setTracks(result.data); setError(false) } })
      .catch((loadError) => { if (!controller.signal.aborted && loadError?.name !== 'AbortError') setError(true) })
      .finally(() => { if (!controller.signal.aborted) setLoading(false) })
    return () => controller.abort()
  }, [reloadKey])

  return (
    <PageLayout title="Dhamma School Songs" breadcrumbItems={['Media', 'Dhamma School Songs']}>
      <section className="min-h-[38rem] bg-[#102d20] text-white">
        <div className="mx-auto grid w-full max-w-7xl gap-8 px-4 py-10 sm:px-6 sm:py-14 lg:grid-cols-[0.8fr_1.2fr] lg:gap-14 lg:px-8">
          <div className="flex flex-col justify-center">
            <span aria-hidden="true" className="mb-7 grid size-16 place-items-center rounded-2xl border border-[#d6b66e]/30 bg-white/[0.05] text-3xl text-[#e1c878]">♫</span>
            <p className="text-xs font-semibold uppercase tracking-[0.2em] text-[#e1c878]">{t('Media')}</p>
            <h2 className="mt-3 text-3xl font-semibold leading-tight sm:text-4xl">{t('Dhamma School Songs')}</h2>
            <p className="mt-4 max-w-md text-sm leading-7 text-white/65">{t('A quiet place for songs shared by our Dhamma School community.')}</p>
            <div className="mt-8 flex items-center gap-3 text-sm text-white/70"><span className="grid size-9 place-items-center rounded-full bg-[#d6b66e] font-bold text-[#173421]">{tracks.length}</span>{t('songs')}</div>
          </div>
          <div className="rounded-[1.75rem] border border-white/10 bg-[#173a29] p-4 shadow-[0_18px_60px_rgba(0,0,0,0.22)] sm:p-6">
            <div className="mb-5 flex items-center justify-between border-b border-white/10 pb-4"><div><p className="text-xs font-semibold uppercase tracking-[0.16em] text-[#dfc16e]">{t('Listen')}</p><h3 className="mt-1 text-lg font-semibold">{t('Dhamma School Songs')}</h3></div><span aria-hidden="true" className="text-2xl text-[#dfc16e]">◖♪</span></div>
            {loading ? <MediaMessage>{t('Loading media')}</MediaMessage> : error ? <MediaMessage error onRetry={() => { setLoading(true); setReloadKey((value) => value + 1) }}>{t('Unable to load media')}</MediaMessage> : tracks.length === 0 ? <MediaMessage>{t('No Dhamma School songs yet')}</MediaMessage> : <div className="space-y-3">{tracks.map((track, index) => <AudioTrackPlayer dark index={index} key={track.id} track={track} />)}</div>}
            {!loading && !error && tracks.length > 0 && <p className="mt-5 text-xs text-white/45">{localized({ en: `${tracks.length} songs`, my: `${tracks.length} ပုဒ်` }, language)}</p>}
          </div>
        </div>
      </section>
    </PageLayout>
  )
}

export default DhammaSchoolSongsPage
