import { useEffect, useState } from 'react'
import { useLocation } from 'react-router-dom'
import { useLanguage } from '../i18n/useLanguage.js'
import { resetTrafficTracking, recordTrafficView } from '../services/trafficAnalytics.js'
import { analyticsEnabled, consentKey, disableAnalytics, readAnalyticsConsent, saveAnalyticsConsent, trackPageView } from '../services/analytics.js'

export default function AnalyticsConsent() {
  const { pathname } = useLocation()
  const { t } = useLanguage()
  const [consent, setConsent] = useState(readAnalyticsConsent)
  const [settingsOpen, setSettingsOpen] = useState(false)

  useEffect(() => {
    const openSettings = () => setSettingsOpen(true)
    const syncConsent = (event) => {
      if (event.key !== consentKey && event.key !== null) return
      const value = readAnalyticsConsent()
      if (value !== 'granted') {
        disableAnalytics()
        resetTrafficTracking()
      }
      setConsent(value)
    }
    window.addEventListener('dsf:analytics-settings', openSettings)
    window.addEventListener('storage', syncConsent)
    return () => {
      window.removeEventListener('dsf:analytics-settings', openSettings)
      window.removeEventListener('storage', syncConsent)
    }
  }, [])

  useEffect(() => {
    if (consent === 'granted') {
      recordTrafficView(pathname)
      if (analyticsEnabled) trackPageView(pathname)
    } else {
      resetTrafficTracking()
    }
  }, [consent, pathname])

  function choose(value) {
    saveAnalyticsConsent(value)
    setConsent(value)
    setSettingsOpen(false)
  }

  if (consent && !settingsOpen) return null

  return (
    <aside aria-label={t('Website analytics')} className="fixed inset-x-3 bottom-3 z-50 mx-auto max-w-xl rounded-xl border border-green-200 bg-white p-4 text-gray-900 shadow-lg sm:bottom-6">
      <p className="font-semibold">{t('Website analytics')}</p>
      <p className="mt-1 text-sm text-gray-600">{t('Allow website analytics? DSF records your IP address, estimated country and visit time for up to 30 days. Google Analytics may also be used.')}</p>
      <div className="mt-3 flex flex-wrap gap-2">
        <button type="button" onClick={() => choose('granted')} className="rounded-lg bg-green-700 px-4 py-2 text-sm font-semibold text-white hover:bg-green-800">{t('Allow analytics')}</button>
        <button type="button" onClick={() => choose('denied')} className="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold hover:bg-gray-50">{t('Decline')}</button>
      </div>
    </aside>
  )
}
