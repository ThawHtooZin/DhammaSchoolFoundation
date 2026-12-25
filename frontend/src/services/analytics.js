const measurementId = import.meta.env.VITE_GA_MEASUREMENT_ID?.trim()
export const consentKey = 'dsf.analytics-consent-v2'
let lastLocation = null
let initialized = false

export const analyticsEnabled = /^G-[A-Z0-9]+$/.test(measurementId || '')

export function readAnalyticsConsent() {
  try {
    return localStorage.getItem(consentKey)
  } catch {
    return null
  }
}

export function saveAnalyticsConsent(value) {
  try {
    localStorage.setItem(consentKey, value)
  } catch {
    // The choice remains active for this page session.
  }
  if (value !== 'granted') disableAnalytics()
}

export function disableAnalytics() {
  if (analyticsEnabled) {
    window[`ga-disable-${measurementId}`] = true
    lastLocation = null
  }
}

export function trackPageView(pathname) {
  if (!analyticsEnabled) return

  window[`ga-disable-${measurementId}`] = false
  const location = window.location.origin + pathname
  if (!initialized) {
    initialized = true
    window.dataLayer = window.dataLayer || []
    window.gtag = function () { window.dataLayer.push(arguments) }
    window.gtag('js', new Date())
    window.gtag('config', measurementId, {
      send_page_view: false,
      allow_google_signals: false,
      allow_ad_personalization_signals: false,
      page_location: location,
      page_title: 'Dhamma School Foundation',
    })
    const script = document.createElement('script')
    script.async = true
    script.src = `https://www.googletagmanager.com/gtag/js?id=${measurementId}`
    document.head.appendChild(script)
  }

  if (location === lastLocation) return

  let referrer = lastLocation
  if (!referrer && document.referrer) {
    try {
      const url = new URL(document.referrer)
      referrer = url.origin
    } catch {
      referrer = ''
    }
  }
  window.gtag('set', { page_location: location, page_referrer: referrer || '' })
  window.gtag('event', 'page_view', {
    page_location: location,
    page_referrer: referrer || '',
    page_title: 'Dhamma School Foundation',
  })
  lastLocation = location
}
