import PageLayout from '../components/PageLayout.jsx'
import { useLanguage } from '../i18n/useLanguage.js'

const directionsUrl = 'https://maps.app.goo.gl/xZLu1PWfqHL7Hyzs9'
const mapEmbedUrl = 'https://www.google.com/maps?q=16.7898152%2C96.1456697&z=16&output=embed'

const copy = {
  en: {
    title: 'Contact us',
    intro: 'Get in touch with the Dhamma School Foundation head office for questions about our schools, programs and services.',
    phone: 'Phone', email: 'Email', address: 'Office address',
    addressLines: ['Sassana Marn Aung Monastery', 'Eain Taw Yar Pagoda Compound', 'Myo Ma Kyaung Street, Dagon Township', 'Yangon, Myanmar'],
    map: 'Find our office', directions: 'Get directions', social: 'Follow us',
    socialIntro: 'Find updates from the foundation on our social channels.',
  },
  my: {
    title: 'ဆက်သွယ်ရန်',
    intro: 'ကျောင်းများ၊ သင်တန်းအစီအစဉ်များနှင့် ဝန်ဆောင်မှုများအကြောင်း သိရှိလိုပါက ဓမ္မစကူးလ် ဖောင်ဒေးရှင်း ဗဟိုရုံးသို့ ဆက်သွယ်နိုင်ပါသည်။',
    phone: 'ဖုန်း', email: 'အီးမေးလ်', address: 'ရုံးလိပ်စာ',
    addressLines: ['သာသနာမာရ်အောင်ကျောင်းတိုက်', 'အိမ်တော်ရာဘုရားဝင်း', 'မြို့မကျောင်းလမ်း၊ ဒဂုံမြို့နယ်', 'ရန်ကုန်၊ မြန်မာ'],
    map: 'ရုံးတည်နေရာ', directions: 'လမ်းညွှန်ရယူရန်', social: 'လူမှုကွန်ရက်များ',
    socialIntro: 'ဖောင်ဒေးရှင်း၏ နောက်ဆုံးသတင်းများကို လူမှုကွန်ရက်များတွင် ကြည့်ရှုနိုင်ပါသည်။',
  },
}

function ContactCard({ label, children }) {
  return (
    <section className="rounded-xl border border-gray-200 bg-white p-5 sm:p-6">
      <h2 className="mb-2 text-sm font-semibold text-[#126b36]">{label}</h2>
      <div className="text-base leading-7 text-gray-900">{children}</div>
    </section>
  )
}

export default function ContactPage() {
  const { language } = useLanguage()
  const content = copy[language] || copy.en

  return (
    <PageLayout showBanner={false}>
      <div className="bg-white">
        <div lang={language === 'my' ? 'my' : 'en'} className="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8">
          <header className="mb-9 max-w-2xl">
            <h1 className="text-3xl font-semibold tracking-tight text-[#164d37] sm:text-4xl">{content.title}</h1>
            <p className="mt-3 text-base leading-7 text-gray-700">{content.intro}</p>
          </header>
          <div className="grid items-start gap-6 lg:grid-cols-2 lg:gap-8">
            <div className="grid gap-4">
              <ContactCard label={content.phone}>
                <a className="font-medium text-[#126b36] underline underline-offset-4" href="tel:+959755944247">+95 9 755 944 247</a>
              </ContactCard>
              <ContactCard label={content.email}>
                <a className="break-all font-medium text-[#126b36] underline underline-offset-4" href="mailto:contact@dhammaschoolfoundation.com">contact@dhammaschoolfoundation.com</a>
              </ContactCard>
              <ContactCard label={content.address}>
                <address className="not-italic">{content.addressLines.map((line) => <div key={line}>{line}</div>)}</address>
                <a className="mt-3 inline-block font-medium text-[#126b36] underline underline-offset-4" href={directionsUrl} target="_blank" rel="noreferrer">{content.directions}</a>
              </ContactCard>
              <section className="rounded-xl border border-gray-200 bg-white p-5 sm:p-6">
                <h2 className="text-xl font-semibold text-[#164d37]">{content.social}</h2>
                <p className="mt-2 text-sm leading-6 text-gray-700">{content.socialIntro}</p>
                <div className="mt-4 flex flex-wrap gap-3">
                  <a className="rounded-lg border border-gray-200 px-4 py-2 font-medium text-[#126b36] hover:bg-gray-50" href="https://www.facebook.com/DhammaSchoolFoundation" target="_blank" rel="noreferrer">Facebook</a>
                  <a className="rounded-lg border border-gray-200 px-4 py-2 font-medium text-[#126b36] hover:bg-gray-50" href="https://www.youtube.com/@DhammaSchoolFoundation" target="_blank" rel="noreferrer">YouTube</a>
                </div>
              </section>
            </div>
            <section className="overflow-hidden rounded-xl border border-gray-200 bg-white">
              <iframe className="block h-72 w-full border-0 sm:h-80 lg:h-96" src={mapEmbedUrl} title={content.map} loading="lazy" referrerPolicy="strict-origin-when-cross-origin" allowFullScreen />
            </section>
          </div>
        </div>
      </div>
    </PageLayout>
  )
}
