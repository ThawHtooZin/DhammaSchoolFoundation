import { useLanguage } from '../i18n/useLanguage.js'

export default function DirectoryStatus({ loading, retry }) {
  const { t } = useLanguage()

  return (
    <div className="mx-auto my-8 max-w-lg rounded-xl border border-green-100 bg-green-50/60 p-6 text-center" role={loading ? 'status' : 'alert'}>
      {loading ? (
        <p className="text-green-950">{t('Loading content…')}</p>
      ) : (
        <>
          <p className="font-semibold text-green-950">{t('Unable to load content.')}</p>
          <button type="button" onClick={retry} className="mt-3 rounded-lg bg-green-800 px-4 py-2 font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-800">
            {t('Try again')}
          </button>
        </>
      )}
    </div>
  )
}
