import { useEffect, useState } from 'react'
import PageLayout from '../components/PageLayout.jsx'
import { useLanguage } from '../i18n/useLanguage.js'

const phoneNumber = '+95 9 755 944 247'
const emailName = 'contact'
const emailDomain = 'dhammaschoolfoundation.org'
const emailAddress = `${emailName}@${emailDomain}`
const directionsUrl = 'https://maps.app.goo.gl/xZLu1PWfqHL7Hyzs9'
const mapEmbedUrl = 'https://www.google.com/maps?q=16.7898152%2C96.1456697&z=16&output=embed'

const copy = {
  en: {
    title: 'Contact us',
    phone: 'Call us', email: 'Email us', address: 'Visit our head office',
    addressLines: ['Sassana Marn Aung Monastery', 'Eain Taw Yar Pagoda Compound', 'Myo Ma Kyaung Street, Dagon Township', 'Yangon, Myanmar'],
    map: 'Find our office', directions: 'Get directions', social: 'Follow us',
    socialIntro: 'Find updates from the foundation on our social channels.',
    copyPhone: 'Copy phone number', copyEmail: 'Copy email address', copyAddress: 'Copy address',
    copied: 'Copied to clipboard', copyFailed: 'Could not copy to clipboard',
  },
  my: {
    title: 'ဆက်သွယ်ရန်',
    phone: 'ဖုန်းခေါ်ရန်', email: 'အီးမေးလ်ပို့ရန်', address: 'ဗဟိုရုံးသို့ လာရောက်ရန်',
    addressLines: ['သာသနာမာရ်အောင်ကျောင်းတိုက်', 'အိမ်တော်ရာဘုရားဝင်း', 'မြို့မကျောင်းလမ်း၊ ဒဂုံမြို့နယ်', 'ရန်ကုန်၊ မြန်မာ'],
    map: 'ရုံးတည်နေရာ', directions: 'လမ်းညွှန်ရယူရန်', social: 'လူမှုကွန်ရက်များ',
    socialIntro: 'ဖောင်ဒေးရှင်း၏ နောက်ဆုံးသတင်းများကို လူမှုကွန်ရက်များတွင် ကြည့်ရှုနိုင်ပါသည်။',
    copyPhone: 'ဖုန်းနံပါတ် ကူးယူရန်', copyEmail: 'အီးမေးလ်လိပ်စာ ကူးယူရန်', copyAddress: 'လိပ်စာ ကူးယူရန်',
    copied: 'ကူးယူပြီးပါပြီ', copyFailed: 'ကူးယူ၍ မရပါ။',
  },
}

const iconPaths = {
  phone: 'M4 4h4l2 5-2.5 1.5a13 13 0 0 0 6 6L15 14l5 2v4h-2C10.3 20 4 13.7 4 6V4Z',
  email: 'M3 6h18v12H3z M3 7l9 6 9-6',
  copy: 'M8 8h12v12H8z M16 4H4v12',
  directions: 'M12 2 22 12 12 22 2 12 12 2Z M8 15v-4h8m-3-3 3 3-3 3',
  external: 'M13 4h7v7m0-7-9 9 M10 5H5v14h14v-5',
}

const focusStyle = 'focus-visible:outline-2 focus-visible:outline-offset-3 focus-visible:outline-green-700'
const cardStyle = 'rounded-2xl border border-gray-200 bg-white shadow-sm shadow-green-950/8'
const copyButtonStyle = `inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-lg border border-gray-200 bg-white text-sm font-semibold text-green-900 hover:border-green-700 hover:bg-green-50 ${focusStyle}`

function ContactIcon({ name, className = 'size-5' }) {
  return (
    <svg aria-hidden="true" className={`shrink-0 ${className}`} viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round">
      <path d={iconPaths[name]} />
    </svg>
  )
}

function ContactCard({ icon, label, href, value, copyLabel, onCopy, children }) {
  return (
    <section className={`${cardStyle} flex min-w-0 items-center gap-3 p-3.5 sm:gap-4 sm:p-4`}>
      <span className="grid size-11 shrink-0 place-items-center rounded-xl bg-green-700 text-white sm:size-12">
        <ContactIcon name={icon} />
      </span>
      <div className="min-w-0 grow">
        <h2 className="text-sm font-medium text-gray-600">{label}</h2>
        <a href={href} className={`rounded-sm text-sm font-semibold text-green-900 [overflow-wrap:anywhere] hover:underline sm:text-lg ${focusStyle}`}>
          {children ?? value}
        </a>
      </div>
      <button type="button" onClick={() => onCopy(value)} aria-label={copyLabel} title={copyLabel} className={`${copyButtonStyle} w-11 shrink-0`}>
        <ContactIcon name="copy" className="size-4" />
      </button>
    </section>
  )
}

const socialLinks = [
  {
    name: 'Facebook',
    url: 'https://www.facebook.com/DhammaSchoolFoundation',
    icon: (
      <svg aria-hidden="true" className="size-6 shrink-0" viewBox="-337 273 123.5 256" fill="currentColor">
        <path d="M-260.9,327.8c0-10.3,9.2-14,19.5-14c10.3,0,21.3,3.2,21.3,3.2l6.6-39.2c0,0-14-4.8-47.4-4.8c-20.5,0-32.4,7.8-41.1,19.3 c-8.2,10.9-8.5,28.4-8.5,39.7v25.7H-337V396h26.5v133h49.6V396h39.3l2.9-38.3h-42.2V327.8z" />
      </svg>
    ),
  },
  {
    name: 'YouTube',
    url: 'https://www.youtube.com/@DhammaSchoolFoundation',
    icon: (
      <svg aria-hidden="true" className="size-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round">
        <path d="M20.5245 6.00694C20.3025 5.81544 20.0333 5.70603 19.836 5.63863C19.6156 5.56337 19.3637 5.50148 19.0989 5.44892C18.5677 5.34348 17.9037 5.26005 17.1675 5.19491C15.6904 5.06419 13.8392 5 12 5C10.1608 5 8.30956 5.06419 6.83246 5.1949C6.09632 5.26005 5.43231 5.34348 4.9011 5.44891C4.63628 5.50147 4.38443 5.56337 4.16403 5.63863C3.96667 5.70603 3.69746 5.81544 3.47552 6.00694C3.26514 6.18846 3.14612 6.41237 3.07941 6.55976C3.00507 6.724 2.94831 6.90201 2.90314 7.07448C2.81255 7.42043 2.74448 7.83867 2.69272 8.28448C2.58852 9.18195 2.53846 10.299 2.53846 11.409C2.53846 12.5198 2.58859 13.6529 2.69218 14.5835C2.74378 15.047 2.81086 15.4809 2.89786 15.8453C2.97306 16.1603 3.09841 16.5895 3.35221 16.9023C3.58757 17.1925 3.92217 17.324 4.08755 17.3836C4.30223 17.461 4.55045 17.5218 4.80667 17.572C5.32337 17.6733 5.98609 17.7527 6.72664 17.8146C8.2145 17.9389 10.1134 18 12 18C13.8865 18 15.7855 17.9389 17.2733 17.8146C18.0139 17.7527 18.6766 17.6733 19.1933 17.572C19.4495 17.5218 19.6978 17.461 19.9124 17.3836C20.0778 17.324 20.4124 17.1925 20.6478 16.9023C20.9016 16.5895 21.0269 16.1603 21.1021 15.8453C21.1891 15.4809 21.2562 15.047 21.3078 14.5835C21.4114 13.6529 21.4615 12.5198 21.4615 11.409C21.4615 10.299 21.4115 9.18195 21.3073 8.28448C21.2555 7.83868 21.1874 7.42043 21.0969 7.07448C21.0517 6.90201 20.9949 6.72401 20.9206 6.55976C20.8539 6.41236 20.7349 6.18846 20.5245 6.00694Z" />
        <path d="M14.5385 11.5L10.0962 14.3578L10.0962 8.64207L14.5385 11.5Z" />
      </svg>
    ),
  },
]

export default function ContactPage() {
  const { language } = useLanguage()
  const content = copy[language] || copy.en
  const [copyFeedback, setCopyFeedback] = useState(null)

  useEffect(() => {
    if (!copyFeedback) return
    const timeout = window.setTimeout(() => setCopyFeedback(null), 2500)
    return () => window.clearTimeout(timeout)
  }, [copyFeedback])

  async function copyValue(value) {
    try {
      await navigator.clipboard.writeText(value)
      setCopyFeedback({ copied: true })
    } catch {
      setCopyFeedback({ copied: false })
    }
  }

  return (
    <PageLayout showBanner={false}>
      <div className="bg-white">
        <div lang={language === 'my' ? 'my' : 'en'} className={`mx-auto max-w-6xl px-4 py-9 sm:px-6 sm:py-12 lg:px-8 ${language === 'my' ? 'font-testimonial-myanmar' : ''}`}>
          <header className="mb-7">
            <h1 className="text-4xl font-bold text-green-900 sm:text-5xl">{content.title}</h1>
          </header>

          <div className="grid gap-4">
            <div className="grid gap-4 sm:grid-cols-2">
              <ContactCard icon="phone" label={content.phone} href="tel:+959755944247" value={phoneNumber} copyLabel={content.copyPhone} onCopy={copyValue} />
              <ContactCard icon="email" label={content.email} href={`mailto:${emailAddress}`} value={emailAddress} copyLabel={content.copyEmail} onCopy={copyValue}>
                {emailName}@<wbr />{emailDomain}
              </ContactCard>
            </div>

            <section aria-labelledby="contact-office-heading" className={`${cardStyle} grid overflow-hidden md:grid-cols-[2fr_3fr]`}>
              <div className="p-5 sm:p-7">
                <h2 id="contact-office-heading" className="text-2xl font-bold text-green-900">{content.address}</h2>
                <address className="mt-4 space-y-1 text-sm leading-6 text-gray-700 not-italic">
                  <div className="font-semibold text-gray-900">{content.addressLines[0]}</div>
                  {content.addressLines.slice(1).map((line) => <div key={line}>{line}</div>)}
                </address>
                <div className="mt-5 flex flex-wrap gap-2.5">
                  <a href={directionsUrl} target="_blank" rel="noreferrer" className={`inline-flex min-h-11 items-center gap-2 rounded-lg bg-green-700 px-3.5 text-sm font-semibold text-white hover:bg-green-800 ${focusStyle}`}>
                    <ContactIcon name="directions" className="size-4" />
                    {content.directions}
                  </a>
                  <button type="button" onClick={() => copyValue(content.addressLines.join('\n'))} className={`${copyButtonStyle} px-3.5`}>
                    <ContactIcon name="copy" className="size-4" />
                    {content.copyAddress}
                  </button>
                </div>
              </div>
              <div className="min-h-64 border-t border-gray-200 bg-green-50 md:border-t-0 md:border-l">
                <iframe className="block h-full min-h-64 w-full border-0 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-green-700 md:min-h-80" src={mapEmbedUrl} title={content.map} loading="lazy" referrerPolicy="strict-origin-when-cross-origin" allowFullScreen />
              </div>
            </section>

            <section aria-labelledby="contact-social-heading" className="flex flex-col gap-5 rounded-2xl bg-green-900 p-5 text-white sm:p-7 md:flex-row md:items-center md:justify-between">
              <div>
                <h2 id="contact-social-heading" className="text-2xl font-bold">{content.social}</h2>
                <p className="mt-1.5 text-sm leading-6 text-green-100">{content.socialIntro}</p>
              </div>
              <div className="flex flex-wrap gap-2.5 md:shrink-0">
                {socialLinks.map(({ name, icon, url }) => (
                  <a key={name} href={url} target="_blank" rel="noreferrer" className="inline-flex min-h-11 items-center gap-2.5 rounded-lg bg-white/12 px-3.5 text-sm font-semibold hover:bg-white/20 focus-visible:outline-2 focus-visible:outline-offset-3 focus-visible:outline-white">
                    {icon}
                    {name}
                    <ContactIcon name="external" className="ml-1 size-3.5" />
                  </a>
                ))}
              </div>
            </section>
          </div>
          <div role="status" className="pointer-events-none fixed inset-x-4 bottom-4 z-40 flex justify-center">
            {copyFeedback && (
              <span className="rounded-lg bg-green-900 px-4 py-2.5 text-sm font-semibold text-white shadow-lg">
                {copyFeedback.copied ? content.copied : content.copyFailed}
              </span>
            )}
          </div>
        </div>
      </div>
    </PageLayout>
  )
}
