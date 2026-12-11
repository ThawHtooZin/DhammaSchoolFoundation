import { useEffect, useState } from 'react'
import AudioTrackPlayer from '../../components/Media/AudioTrackPlayer.jsx'
import MediaLoadingSkeleton from '../../components/Media/MediaLoadingSkeleton.jsx'
import MediaMessage from '../../components/Media/MediaMessage.jsx'
import PageLayout from '../../components/PageLayout'
import { useLanguage } from '../../i18n/useLanguage.js'
import { getGradeSongs, getGrades, localized } from '../../services/mediaApi.js'

const gradeBandFor = (name) => {
  if (/^kindergarten$/i.test(name) || /^grade\s*[1-5]$/i.test(name)) return 'Primary'
  if (/^grade\s*[6-9]$/i.test(name)) return 'Middle'
  if (/^grade\s*(1[0-2])$/i.test(name)) return 'High'
  return 'Other'
}

const SongsByGradePage = () => {
  const { language, t } = useLanguage()
  const [grades, setGrades] = useState([])
  const [expandedGradeId, setExpandedGradeId] = useState(null)
  const [songsByGrade, setSongsByGrade] = useState({})
  const [loadingGrades, setLoadingGrades] = useState(true)
  const [loadingGradeId, setLoadingGradeId] = useState(null)
  const [gradesError, setGradesError] = useState(false)
  const [errorGradeId, setErrorGradeId] = useState(null)
  const [pageByGrade, setPageByGrade] = useState({})
  const [reloadGradesKey, setReloadGradesKey] = useState(0)
  const [reloadSongsKey, setReloadSongsKey] = useState(0)

  useEffect(() => {
    const controller = new AbortController()
    getGrades(controller.signal)
      .then((result) => {
        if (controller.signal.aborted) return
        setGrades(result.data)
        setGradesError(false)
        const firstGradeId = result.data[0]?.id ?? null
        setExpandedGradeId(firstGradeId)
        setLoadingGradeId(firstGradeId)
      })
      .catch((error) => {
        if (!controller.signal.aborted && error?.name !== 'AbortError') setGradesError(true)
      })
      .finally(() => {
        if (!controller.signal.aborted) setLoadingGrades(false)
      })

    return () => controller.abort()
  }, [reloadGradesKey])

  useEffect(() => {
    if (expandedGradeId === null || songsByGrade[expandedGradeId] !== undefined) return undefined

    const controller = new AbortController()

    getGradeSongs(expandedGradeId, controller.signal)
      .then((result) => {
        if (!controller.signal.aborted) {
          setSongsByGrade((current) => ({ ...current, [expandedGradeId]: result.data }))
        }
      })
      .catch((error) => {
        if (!controller.signal.aborted && error?.name !== 'AbortError') setErrorGradeId(expandedGradeId)
      })
      .finally(() => {
        if (!controller.signal.aborted) setLoadingGradeId(null)
      })

    return () => controller.abort()
  }, [expandedGradeId, reloadSongsKey, songsByGrade])

  const retryGrades = () => {
    setLoadingGrades(true)
    setGradesError(false)
    setReloadGradesKey((key) => key + 1)
  }

  const retrySongs = () => {
    setErrorGradeId(null)
    setLoadingGradeId(expandedGradeId)
    setReloadSongsKey((key) => key + 1)
  }

  const toggleGrade = (gradeId) => {
    const nextGradeId = expandedGradeId === gradeId ? null : gradeId
    setExpandedGradeId(nextGradeId)
    setErrorGradeId(null)
    setLoadingGradeId(nextGradeId !== null && songsByGrade[nextGradeId] === undefined ? nextGradeId : null)
  }

  const setGradePage = (gradeId, page) => {
    setPageByGrade((current) => ({ ...current, [gradeId]: page }))
  }

  const gradeBands = ['Primary', 'Middle', 'High']
    .map((name) => ({
      name,
      grades: grades.filter((grade) => gradeBandFor(localized(grade.name, 'en').trim()) === name),
    }))
  const otherGrades = grades.filter((grade) => gradeBandFor(localized(grade.name, 'en').trim()) === 'Other')

  return (
    <PageLayout title="Songs by Grade" breadcrumbItems={['Media', 'Songs by Grade']}>
      <section className="media-page min-h-[32rem] px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
        <div className="mx-auto w-full max-w-7xl">
          {loadingGrades ? (
            <div aria-label={t('Loading media')} className="media-card p-4" role="status">
              <MediaLoadingSkeleton count={4} variant="tracks" />
            </div>
          ) : gradesError ? (
            <MediaMessage error onRetry={retryGrades}>{t('Unable to load media')}</MediaMessage>
          ) : grades.length === 0 ? (
            <MediaMessage>{t('No grades yet')}</MediaMessage>
          ) : (
            <div className="space-y-6">
              <div className="grid items-start gap-5 md:grid-cols-2 xl:grid-cols-3">
                {gradeBands.map((band) => (
                  <GradeBand
                    band={band}
                    errorGradeId={errorGradeId}
                    expandedGradeId={expandedGradeId}
                    key={band.name}
                    language={language}
                    loadingGradeId={loadingGradeId}
                    onSetGradePage={setGradePage}
                    onRetrySongs={retrySongs}
                    onToggleGrade={toggleGrade}
                    pageByGrade={pageByGrade}
                    songsByGrade={songsByGrade}
                    t={t}
                  />
                ))}
              </div>
              {otherGrades.length > 0 && (
                <GradeBand
                  band={{ name: 'Other', grades: otherGrades }}
                  errorGradeId={errorGradeId}
                  expandedGradeId={expandedGradeId}
                  key="Other"
                  language={language}
                  loadingGradeId={loadingGradeId}
                  onSetGradePage={setGradePage}
                  onRetrySongs={retrySongs}
                  onToggleGrade={toggleGrade}
                  pageByGrade={pageByGrade}
                  songsByGrade={songsByGrade}
                  t={t}
                />
              )}
            </div>
          )}
        </div>
      </section>
    </PageLayout>
  )
}

const GradeBand = ({ band, errorGradeId, expandedGradeId, language, loadingGradeId, onRetrySongs, onSetGradePage, onToggleGrade, pageByGrade, songsByGrade, t }) => (
  <section className="min-w-0">
    <h2 className="mb-3 text-center text-base font-semibold text-[var(--media-primary-text)] sm:text-lg">
      <span className="inline-flex flex-col items-center gap-1.5">
        {t(band.name)}
        <span aria-hidden="true" className="h-0.5 w-8 rounded-full bg-[#1d6647]/40" />
      </span>
    </h2>
    <div className="overflow-hidden rounded-lg border border-[var(--media-border)] bg-white">
      {band.grades.length === 0 ? (
        <p className="px-4 py-5 text-sm text-[#68776e]">{t('No grades in this level yet')}</p>
      ) : band.grades.map((grade) => {
        const isExpanded = expandedGradeId === grade.id
        const songs = songsByGrade[grade.id] || []
        const pageCount = Math.max(1, Math.ceil(songs.length / 4))
        const currentPage = Math.min(pageByGrade[grade.id] || 1, pageCount)
        const visibleSongs = songs.slice((currentPage - 1) * 4, currentPage * 4)
        const panelId = `grade-songs-${grade.id}`
        const songCount = Number(grade.song_count) || 0

        return (
          <section className="border-b border-[var(--media-border)] last:border-b-0" key={grade.id}>
            <h3>
              <button
                aria-controls={panelId}
                aria-expanded={isExpanded}
                className={`media-focus flex min-h-12 w-full items-center justify-between gap-3 px-3 py-3 text-left text-sm font-medium transition-colors sm:px-4 ${isExpanded ? 'bg-[#1d6647] text-white' : 'bg-white text-[#1d6647] hover:bg-[#f4f7f4]'}`}
                onClick={() => onToggleGrade(grade.id)}
                type="button"
              >
                <span className="min-w-0 flex-1 break-words">{localized(grade.name, language)}</span>
                <span className="flex shrink-0 items-center gap-2.5">
                  <span className={isExpanded ? 'text-white/90' : 'text-[#68776e]'}>
                    {songCount} {t(songCount === 1 ? 'song' : 'songs')}
                  </span>
                  <svg aria-hidden="true" className={`size-4 transition-transform duration-300 ${isExpanded ? 'rotate-180' : ''}`} fill="none" viewBox="0 0 20 20">
                    <path d="m5 7.5 5 5 5-5" stroke="currentColor" strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.6" />
                  </svg>
                </span>
              </button>
            </h3>

            <div aria-hidden={!isExpanded} aria-busy={loadingGradeId === grade.id} className={`grade-songs-panel ${isExpanded ? 'grade-songs-panel-open' : ''}`} id={panelId} inert={!isExpanded}>
              <div className="grade-songs-panel-inner bg-white">
                {errorGradeId === grade.id ? (
                  <div className="p-4">
                    <MediaMessage error onRetry={onRetrySongs}>{t('Unable to load media')}</MediaMessage>
                  </div>
                ) : loadingGradeId === grade.id ? (
                  <div aria-label={t('Loading media')} className="p-4" role="status">
                    <MediaLoadingSkeleton count={1} variant="tracks" />
                  </div>
                ) : songs.length === 0 ? (
                  <p className="px-4 py-6 text-sm text-[#68776e]">{t('No songs yet')}</p>
                ) : (
                  <div>
                    {visibleSongs.map((track, index) => (
                      <AudioTrackPlayer compact index={index} key={track.id} track={track} />
                    ))}
                    {pageCount > 1 && (
                      <nav aria-label={`${localized(grade.name, language)} song pages`} className="flex items-center justify-center gap-2 border-t border-[var(--media-border)] px-3 py-2">
                        <button
                          aria-label={t('Previous page')}
                          className="media-focus grid size-8 place-items-center rounded-md text-[#1d6647] transition-colors hover:bg-[#edf3ee] disabled:cursor-not-allowed disabled:opacity-40"
                          disabled={currentPage === 1}
                          onClick={() => onSetGradePage(grade.id, currentPage - 1)}
                          type="button"
                        >
                          <svg aria-hidden="true" className="size-4" fill="none" viewBox="0 0 20 20"><path d="m12.5 4.5-5 5 5 5" stroke="currentColor" strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.7" /></svg>
                        </button>
                        <span aria-live="polite" className="min-w-12 text-center text-xs font-medium tabular-nums text-[#52645a]">{currentPage} / {pageCount}</span>
                        <button
                          aria-label={t('Next page')}
                          className="media-focus grid size-8 place-items-center rounded-md text-[#1d6647] transition-colors hover:bg-[#edf3ee] disabled:cursor-not-allowed disabled:opacity-40"
                          disabled={currentPage === pageCount}
                          onClick={() => onSetGradePage(grade.id, currentPage + 1)}
                          type="button"
                        >
                          <svg aria-hidden="true" className="size-4" fill="none" viewBox="0 0 20 20"><path d="m7.5 4.5 5 5-5 5" stroke="currentColor" strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.7" /></svg>
                        </button>
                      </nav>
                    )}
                  </div>
                )}
              </div>
            </div>
          </section>
        )
      })}
    </div>
  </section>
)

export default SongsByGradePage
