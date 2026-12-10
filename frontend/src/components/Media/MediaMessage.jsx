import { useLanguage } from '../../i18n/useLanguage.js'

const MediaMessage = ({ children, error = false, onRetry }) => (
  <div className={`rounded-2xl border px-6 py-12 text-center ${error ? 'border-red-200 bg-white text-red-800' : 'border-[#e2eae4] bg-white text-[#56645a]'}`} role={error ? 'alert' : 'status'}>
    <p>{children}</p>
    {onRetry && (
      <button className="mt-4 rounded-full bg-[#126b36] px-5 py-2 text-sm font-semibold text-white hover:bg-[#0d542a] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#126b36]" onClick={onRetry} type="button">
        <RetryLabel />
      </button>
    )}
  </div>
)

function RetryLabel() {
  const { t } = useLanguage()
  return t('Try again')
}

export default MediaMessage
