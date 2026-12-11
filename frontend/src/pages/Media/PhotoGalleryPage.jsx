import { useEffect, useState } from 'react'
import GalleryViewer from '../../components/Media/GalleryViewer.jsx'
import MediaMessage from '../../components/Media/MediaMessage.jsx'
import PageLayout from '../../components/PageLayout'
import { useLanguage } from '../../i18n/useLanguage.js'
import { getGalleryAlbum, getGalleryAlbums, localized } from '../../services/mediaApi.js'

const shell = 'mx-auto w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8'

const PhotoGalleryPage = () => {
  const { language, t } = useLanguage()
  const [albums, setAlbums] = useState([])
  const [selectedAlbum, setSelectedAlbum] = useState(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(false)
  const [reloadKey, setReloadKey] = useState(0)

  useEffect(() => {
    const controller = new AbortController()
    getGalleryAlbums(controller.signal)
      .then((result) => { if (!controller.signal.aborted) { setAlbums(result.data); setError(false) } })
      .catch((loadError) => { if (!controller.signal.aborted && loadError?.name !== 'AbortError') setError(true) })
      .finally(() => { if (!controller.signal.aborted) setLoading(false) })
    return () => controller.abort()
  }, [reloadKey])

  async function openAlbum(album) {
    const controller = new AbortController()
    setLoading(true)
    setError(false)
    try {
      const detail = await getGalleryAlbum(album.id, controller.signal)
      setSelectedAlbum(detail)
    } catch (loadError) {
      if (loadError?.name !== 'AbortError') setError(true)
    } finally {
      setLoading(false)
    }
  }

  return (
    <PageLayout title="Photo Gallery" breadcrumbItems={['Media', 'Photo Gallery']}>
      <section className={`${shell} min-h-[32rem]`}>
        {selectedAlbum ? <GalleryViewer album={selectedAlbum} onBack={() => setSelectedAlbum(null)} /> : (
          <>
            <div className="mb-7 flex flex-wrap items-end justify-between gap-3">
              <div><p className="text-xs font-semibold uppercase tracking-[0.18em] text-[#748278]">{t('Media')}</p><h2 className="mt-2 text-2xl font-semibold text-[#183b27] sm:text-3xl">{t('Photo Gallery')}</h2></div>
              <span className="text-sm text-[#748278]">{albums.length}</span>
            </div>
            {loading ? <MediaMessage>{t('Loading media')}</MediaMessage> : error ? <MediaMessage error onRetry={() => { setLoading(true); setReloadKey((value) => value + 1) }}>{t('Unable to load media')}</MediaMessage> : albums.length === 0 ? <MediaMessage>{t('No albums yet')}</MediaMessage> : (
              <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                {albums.map((album) => (
                  <button className="group overflow-hidden rounded-2xl border border-[#e2eae4] bg-white text-left shadow-[0_4px_18px_rgba(21,53,34,0.05)] transition hover:-translate-y-0.5 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#126b36]" key={album.id} onClick={() => openAlbum(album)} type="button">
                    <div className="aspect-[4/3] overflow-hidden bg-[#edf2ee]">
                      {album.cover_url ? <img alt="" className="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]" loading="lazy" src={album.cover_url} /> : <div aria-hidden="true" className="grid h-full place-items-center text-4xl text-[#9aa99e]">▧</div>}
                    </div>
                    <div className="flex items-center justify-between gap-3 p-4">
                      <div className="min-w-0"><h3 className="truncate font-semibold text-[#183b27]">{localized(album.title, language)}</h3><p className="mt-1 text-sm text-[#718076]">{album.photo_count} {t('photos')}</p></div>
                      <span aria-hidden="true" className="text-xl text-[#48805b]">↗</span>
                    </div>
                  </button>
                ))}
              </div>
            )}
          </>
        )}
      </section>
    </PageLayout>
  )
}

export default PhotoGalleryPage
