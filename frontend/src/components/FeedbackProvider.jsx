import { useCallback, useEffect, useState } from 'react'
import { useLanguage } from '../i18n/useLanguage.js'
import { FeedbackContext } from './useFeedback.js'

export default function FeedbackProvider({ children }) {
  const { t } = useLanguage()
  const [feedback, setFeedback] = useState(null)
  const showFeedback = useCallback((message, detail) => {
    setFeedback(message ? { message, detail } : null)
  }, [])

  useEffect(() => {
    if (!feedback) return
    const timer = window.setTimeout(() => setFeedback(null), 6500)
    return () => window.clearTimeout(timer)
  }, [feedback])

  return (
    <FeedbackContext.Provider value={showFeedback}>
      {children}
      <div className="pointer-events-none fixed inset-x-4 bottom-4 z-[140] flex justify-end">
        <div className={feedback ? 'pointer-events-auto flex max-w-md items-center gap-3 rounded-xl border border-green-800 bg-green-900 py-1 pl-4 pr-1 text-sm font-semibold text-white shadow-lg' : undefined}>
          <div role="status" aria-atomic="true">
            {feedback && (
              <p>{feedback.detail && <><span>{feedback.detail}</span>{' · '}</>}{t(feedback.message)}</p>
            )}
          </div>
          {feedback && (
            <button
              aria-label={t('Close message')}
              className="grid size-11 shrink-0 cursor-pointer place-items-center rounded-lg text-xl hover:bg-white/15 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-white"
              onClick={() => setFeedback(null)}
              type="button"
            >
              <span aria-hidden="true">×</span>
            </button>
          )}
        </div>
      </div>
    </FeedbackContext.Provider>
  )
}
