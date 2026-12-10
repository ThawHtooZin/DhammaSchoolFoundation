import { useEffect, useState } from 'react'
import AudioTrackPlayer from '../../components/Media/AudioTrackPlayer.jsx'
import MediaMessage from '../../components/Media/MediaMessage.jsx'
import PageLayout from '../../components/PageLayout'
import { useLanguage } from '../../i18n/useLanguage.js'
import { getGradeSongs, getSongClasses, localized } from '../../services/mediaApi.js'

const SongsByGradePage = () => {
  const { language, t } = useLanguage()
  const [classes, setClasses] = useState([])
  const [selectedClass, setSelectedClass] = useState(null)
  const [tracks, setTracks] = useState([])
  const [loadingClasses, setLoadingClasses] = useState(true)
  const [loadingTracks, setLoadingTracks] = useState(false)
  const [error, setError] = useState(false)
  const [reloadKey, setReloadKey] = useState(0)

  useEffect(() => {
    const controller = new AbortController()
    getSongClasses(controller.signal)
      .then((result) => { if (!controller.signal.aborted) { setClasses(result.data); setError(false) } })
      .catch((loadError) => { if (!controller.signal.aborted && loadError?.name !== 'AbortError') setError(true) })
      .finally(() => { if (!controller.signal.aborted) setLoadingClasses(false) })
    return () => controller.abort()
  }, [reloadKey])

  useEffect(() => {
    if (!selectedClass) return undefined
    const controller = new AbortController()
    getGradeSongs(selectedClass.id, controller.signal)
      .then((result) => setTracks(result.data))
      .catch((loadError) => { if (loadError?.name !== 'AbortError') setError(true) })
      .finally(() => { if (!controller.signal.aborted) setLoadingTracks(false) })
    return () => controller.abort()
  }, [selectedClass])

  return (
    <PageLayout title="Songs by Grade" breadcrumbItems={['Media', 'Songs by Grade']}>
      <section className="mx-auto min-h-[32rem] w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div className="mb-8"><p className="text-xs font-semibold uppercase tracking-[0.18em] text-[#748278]">{t('Media')}</p><h2 className="mt-2 text-2xl font-semibold text-[#183b27] sm:text-3xl">{t('Songs by Grade')}</h2></div>
        {loadingClasses ? <MediaMessage>{t('Loading media')}</MediaMessage> : error && classes.length === 0 ? <MediaMessage error onRetry={() => { setLoadingClasses(true); setError(false); setReloadKey((value) => value + 1) }}>{t('Unable to load media')}</MediaMessage> : classes.length === 0 ? <MediaMessage>{t('No classes yet')}</MediaMessage> : (
          <div className="grid gap-8 lg:grid-cols-[17rem_minmax(0,1fr)]">
            <nav aria-label={t('Choose a class')} className="h-fit rounded-2xl border border-[#e1e9e3] bg-[#f7faf7] p-3">
              <p className="px-3 pb-2 pt-1 text-xs font-semibold uppercase tracking-[0.16em] text-[#7a887e]">{t('Choose a class')}</p>
              <div className="flex gap-2 overflow-x-auto lg:flex-col lg:overflow-visible">
                {classes.map((schoolClass) => (
                  <button aria-pressed={selectedClass?.id === schoolClass.id} className={`min-h-11 shrink-0 rounded-xl px-4 text-left text-sm font-semibold transition focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#126b36] ${selectedClass?.id === schoolClass.id ? 'bg-[#126b36] text-white shadow-sm' : 'bg-white text-[#34553e] hover:bg-[#eaf3ec]'}`} key={schoolClass.id} onClick={() => { setLoadingTracks(true); setError(false); setSelectedClass(schoolClass) }} type="button">
                    <span>{localized(schoolClass.name, language)}</span><span className={`ml-2 text-xs ${selectedClass?.id === schoolClass.id ? 'text-white/70' : 'text-[#819087]'}`}>{schoolClass.song_count}</span>
                  </button>
                ))}
              </div>
            </nav>
            <div className="min-w-0">
              {!selectedClass ? <MediaMessage>{t('Select class')}</MediaMessage> : (
                <>
                  <div className="mb-5 flex items-end justify-between gap-3 border-b border-[#e3ebe5] pb-4"><div><p className="text-sm text-[#748278]">{t('Songs by Grade')}</p><h3 className="mt-1 text-xl font-semibold text-[#183b27]">{localized(selectedClass.name, language)}</h3></div><span className="text-sm text-[#748278]">{tracks.length}</span></div>
                  {error ? <MediaMessage error onRetry={() => { setLoadingTracks(true); setError(false); setSelectedClass({ ...selectedClass }) }}>{t('Unable to load media')}</MediaMessage> : loadingTracks ? <MediaMessage>{t('Loading media')}</MediaMessage> : tracks.length === 0 ? <MediaMessage>{t('No songs yet')}</MediaMessage> : <div className="space-y-3">{tracks.map((track, index) => <AudioTrackPlayer index={index} key={track.id} track={track} />)}</div>}
                </>
              )}
            </div>
          </div>
        )}
      </section>
    </PageLayout>
  )
}

export default SongsByGradePage
