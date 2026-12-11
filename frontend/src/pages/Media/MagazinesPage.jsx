import { useEffect, useState } from 'react'
import MediaMessage from '../../components/Media/MediaMessage.jsx'
import PageLayout from '../../components/PageLayout'
import PdfIssueViewer from '../../components/Media/PdfIssueViewer.jsx'
import { useLanguage } from '../../i18n/useLanguage.js'
import { getMagazineIssues, localized } from '../../services/mediaApi.js'

const MagazinesPage = () => {
  const { language, t } = useLanguage()
  const [issues, setIssues] = useState([])
  const [selectedIssue, setSelectedIssue] = useState(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState(false)
  const [reloadKey, setReloadKey] = useState(0)

  useEffect(() => {
    const controller = new AbortController()
    getMagazineIssues(controller.signal)
      .then((result) => { if (!controller.signal.aborted) { setIssues(result.data); setError(false) } })
      .catch((loadError) => { if (!controller.signal.aborted && loadError?.name !== 'AbortError') setError(true) })
      .finally(() => { if (!controller.signal.aborted) setLoading(false) })
    return () => controller.abort()
  }, [reloadKey])

  return (
    <PageLayout title="Magazines" breadcrumbItems={['Media', 'Magazines']}>
      <section className="mx-auto min-h-[32rem] w-full max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div className="mb-7 flex flex-wrap items-end justify-between gap-3">
          <div><p className="text-xs font-semibold uppercase tracking-[0.18em] text-[#748278]">{t('Media')}</p><h2 className="mt-2 text-2xl font-semibold text-[#183b27] sm:text-3xl">{t('Magazines')}</h2></div>
          <span className="text-sm text-[#748278]">{issues.length}</span>
        </div>
        {loading ? <MediaMessage>{t('Loading media')}</MediaMessage> : error ? <MediaMessage error onRetry={() => { setLoading(true); setReloadKey((value) => value + 1) }}>{t('Unable to load media')}</MediaMessage> : issues.length === 0 ? <MediaMessage>{t('No magazines yet')}</MediaMessage> : (
          <div className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            {issues.map((issue) => (
              <article className="overflow-hidden rounded-2xl border border-[#e2eae4] bg-white shadow-[0_4px_18px_rgba(21,53,34,0.05)]" key={issue.id}>
                <div className="aspect-[4/3] overflow-hidden bg-[#edf2ee]">
                  {issue.cover_url ? <img alt="" className="h-full w-full object-cover" loading="lazy" src={issue.cover_url} /> : <div aria-hidden="true" className="grid h-full place-items-center bg-gradient-to-br from-[#edf4ef] to-[#d9e6dc] text-5xl text-[#6e9278]">▤</div>}
                </div>
                <div className="p-5">
                  <p className="text-xs font-semibold uppercase tracking-wider text-[#708075]">{new Date(issue.publication_date).toLocaleDateString(language === 'my' ? 'my-MM' : 'en-US', { year: 'numeric', month: 'long' })}</p>
                  <h3 className="mt-2 line-clamp-2 text-lg font-semibold text-[#183b27]">{localized(issue.title, language)}</h3>
                  {localized(issue.summary, language) && <p className="mt-2 line-clamp-2 text-sm leading-6 text-[#6b796f]">{localized(issue.summary, language)}</p>}
                  <div className="mt-5 flex gap-2">
                    <button className="min-h-10 flex-1 rounded-full bg-[#126b36] px-4 py-2 text-sm font-semibold text-white hover:bg-[#0d542a] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#126b36]" onClick={() => setSelectedIssue(issue)} type="button">{t('Read magazine')}</button>
                    <a aria-label={`${t('Download PDF')}: ${localized(issue.title, language)}`} className="grid size-10 shrink-0 place-items-center rounded-full border border-[#d7e3da] text-lg text-[#245839] hover:bg-[#f2f7f3]" href={issue.download_url} rel="noreferrer" target="_blank">↓</a>
                  </div>
                </div>
              </article>
            ))}
          </div>
        )}
      </section>
      {selectedIssue && <PdfIssueViewer issue={selectedIssue} onClose={() => setSelectedIssue(null)} />}
    </PageLayout>
  )
}

export default MagazinesPage
