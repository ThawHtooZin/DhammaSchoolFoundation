import { useEffect, useState } from 'react'
import { ContentMediaGallery } from '../../components/ContentMediaGallery.jsx'
import MediaLoadingSkeleton from '../../components/Media/MediaLoadingSkeleton.jsx'
import MediaMessage from '../../components/Media/MediaMessage.jsx'
import PageLayout from '../../components/PageLayout'
import { useLanguage } from '../../i18n/useLanguage.js'
import { getDhammaSongs } from '../../services/mediaApi.js'
import { normalizeYouTubeEmbedUrl } from '../../utils/publicContentMedia.js'

const DhammaSchoolSongsPage = () => {
  const { t } = useLanguage()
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

  const videoTracks = tracks.filter((track) => normalizeYouTubeEmbedUrl(track.youtube_url))

  return (
    <PageLayout showBanner={false} title="Dhamma School Songs" breadcrumbItems={['Media', 'Dhamma School Songs']}>
      <section className="media-page min-h-[32rem] px-1 py-2 sm:px-2 sm:py-3">
        <div className="mx-auto w-full max-w-7xl">
          {loading ? (
            <div aria-label={t('Loading media')} role="status"><MediaLoadingSkeleton count={6} /></div>
          ) : error ? (
            <MediaMessage error onRetry={() => { setLoading(true); setError(false); setReloadKey((value) => value + 1) }}>{t('Unable to load media')}</MediaMessage>
          ) : videoTracks.length === 0 ? (
            <MediaMessage>{t('No Dhamma School songs yet')}</MediaMessage>
          ) : (
            <ContentMediaGallery
              media={videoTracks.map((track) => ({ id: track.id, kind: 'video', title: track.title, url: track.youtube_url }))}
              presentation="cards"
              title="Dhamma School Songs"
            />
          )}
        </div>
      </section>
    </PageLayout>
  )
}

export default DhammaSchoolSongsPage
