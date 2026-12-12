import { useEffect, useState } from 'react'
import MagazineJournalCard from '../../components/Media/MagazineJournalCard.jsx'
import MediaLoadingSkeleton from '../../components/Media/MediaLoadingSkeleton.jsx'
import MediaMessage from '../../components/Media/MediaMessage.jsx'
import MediaPageHeading from '../../components/Media/MediaPageHeading.jsx'
import PageLayout from '../../components/PageLayout'
import { useLanguage } from '../../i18n/useLanguage.js'
import { getMagazineJournals } from '../../services/mediaApi.js'

const MagazinesJournalsPage = () => {
  const { t } = useLanguage()
  const [issues, setIssues] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(false)
  const [reloadKey, setReloadKey] = useState(0)
  const magazines = issues.filter((issue) => !issue.is_journal)
  const journals = issues.filter((issue) => issue.is_journal)

  useEffect(() => {
    const controller = new AbortController()
    getMagazineJournals(controller.signal)
      .then((result) => {
        if (!controller.signal.aborted) {
          setIssues(result.data)
          setError(false)
        }
      })
      .catch((loadError) => {
        if (!controller.signal.aborted && loadError?.name !== 'AbortError') {
          setError(true)
        }
      })
      .finally(() => {
        if (!controller.signal.aborted) {
          setLoading(false)
        }
      })
    return () => controller.abort()
  }, [reloadKey])

  const renderSection = (id, title, items, emptyMessage) => (
    <section className="media-page min-h-[32rem] px-4 py-5 sm:px-6 sm:py-6 lg:px-8" id={id}>
      <div className="mx-auto w-full max-w-7xl rounded-xl bg-gray-200 p-6 sm:p-10">
        <MediaPageHeading title={title} count={items.length} />
        {loading ? (
          <div aria-label={t('Loading media')} role="status">
            <MediaLoadingSkeleton count={5} variant="magazines" />
          </div>
        ) : error ? (
          <MediaMessage error onRetry={() => { setLoading(true); setError(false); setReloadKey((value) => value + 1) }}>
            {t('Unable to load media')}
          </MediaMessage>
        ) : items.length === 0 ? (
          <MediaMessage>{t(emptyMessage)}</MediaMessage>
        ) : (
          <div className="grid grid-cols-1 items-stretch gap-5 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 lg:gap-6">
            {items.map((issue) => <MagazineJournalCard issue={issue} key={issue.id} />)}
          </div>
        )}
      </div>
    </section>
  )

  return (
    <PageLayout title="Magazines & Journals" breadcrumbItems={['Media', 'Magazines & Journals']}>
      {renderSection('magazines', 'Published magazines', magazines, 'No magazines yet')}
      {renderSection('journals', 'Published journals', journals, 'No journals yet')}
    </PageLayout>
  )
}

export default MagazinesJournalsPage
