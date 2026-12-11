import { useLanguage } from '../../i18n/useLanguage.js'

const MediaMessage = ({ children, error = false, onRetry }) => (
  <div className={`media-card px-6 py-12 text-center ${error ? 'border-red-200 text-red-800' : 'text-[#374151]'}`} role={error ? 'alert' : 'status'}>
    <p>{children}</p>
    {onRetry && (
      <button className="mt-4 rounded-full bg-[#1d6647] px-5 py-2 text-sm font-semibold text-white hover:bg-[#19583e] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1d6647]" onClick={onRetry} type="button">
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
