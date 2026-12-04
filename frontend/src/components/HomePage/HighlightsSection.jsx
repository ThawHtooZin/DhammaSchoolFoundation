import { useLanguage } from "../../i18n/LanguageContext.jsx";

const highlights = [
  {
    title: 'DSF 14th Anniversary in News - Part 1',
    description: 'ရန်ကုန်တိုင်းဒေသကြီး၊ မရမ်းကုန်းမြို့နယ်ရှိ ဇမ္ဗူသီရိဗိမာန်တော်ကြီးတွင် ကျင်းပပြုလုပ်ခဲ့သည့် ဓမ္မစကူးဖောင်ဒေးရှင်း (ဗဟို) တည်ထောင်ခြင်း ၁၄ နှစ်ပြည့် နှစ်ပတ်လည်အခမ်းအနား သတင်းမှတ်တမ်း (အပိုင်း - ၁) ဖြစ်ပါသည်',
    embedUrl: 'https://www.youtube.com/embed/6MK_y9Xttnc?si=4_Zk4VeEUBsMB_SQ',
  },
  {
    title: 'DSF 14th Anniversary in News - Part 2',
    description: 'ရန်ကုန်တိုင်းဒေသကြီး၊ မရမ်းကုန်းမြို့နယ်ရှိ ဇမ္ဗူသီရိဗိမာန်တော်ကြီးတွင် ကျင်းပပြုလုပ်ခဲ့သည့် ဓမ္မစကူးဖောင်ဒေးရှင်း (ဗဟို) တည်ထောင်ခြင်း ၁၄ နှစ်ပြည့် နှစ်ပတ်လည်အခမ်းအနား သတင်းမှတ်တမ်း (အပိုင်း - ၂) ဖြစ်ပါသည်',
    embedUrl: 'https://www.youtube.com/embed/jxLRkC5MQTU?si=ckLdfHo7oDKYSptY',
  },
  {
    title: 'DSF 14th Anniversary in News - Part 3',
    description: 'ရန်ကုန်တိုင်းဒေသကြီး၊ မရမ်းကုန်းမြို့နယ်ရှိ ဇမ္ဗူသီရိဗိမာန်တော်ကြီးတွင် ကျင်းပပြုလုပ်ခဲ့သည့် ဓမ္မစကူးဖောင်ဒေးရှင်း (ဗဟို) တည်ထောင်ခြင်း ၁၄ နှစ်ပြည့် နှစ်ပတ်လည်အခမ်းအနား သတင်းမှတ်တမ်း (အပိုင်း - ၃) ဖြစ်ပါသည်',
    embedUrl: 'https://www.youtube.com/embed/tFmovodH9Ts?si=Gg_pKvpeoyV6vlGl',
  },
]

function HighlightsSection() {
  const { t } = useLanguage();

  return (
    <section
      aria-labelledby="highlights-heading"
      className="mx-auto px-2 py-15 md:px-25 lg:px-52"
    >
      <div className="mb-8 border-b border-green-900/10 pb-5">
        <h2
          id="highlights-heading"
          className="mt-2 font-serif text-3xl font-bold leading-tight text-green-700 sm:text-4xl"
        >
          {t("Latest Highlights and News")}
        </h2>
      </div>

      <div className="mt-8 grid grid-cols-1 items-stretch gap-5 md:grid-cols-3 md:gap-13">
        {highlights.map((highlight) => (
          <article
            key={highlight.title}
            className="flex h-full min-h-[32rem] flex-col overflow-hidden rounded-2xl bg-white shadow-[0_8px_24px_rgba(15,23,42,0.08)]"
          >
            <div className="aspect-video w-full bg-slate-950">
              <iframe
                className="h-full w-full"
                src={highlight.embedUrl}
                title={highlight.title}
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerPolicy="strict-origin-when-cross-origin"
                allowFullScreen
              />
            </div>
            <div className="flex flex-1 flex-col p-5">
              <h3 className="line-clamp-2 min-h-12 font-serif text-lg font-bold leading-6 text-green-700">
                {highlight.title}
              </h3>
              <p className="mt-2 line-clamp-4 text-sm leading-6 text-slate-600">
                {highlight.description}
              </p>

              <footer className="mt-auto flex items-center justify-between border-t border-slate-200 pt-3">
                <span className="flex items-center gap-2 text-sm text-slate-600">
                  DSF Admin
                </span>
                <a
                  href={highlight.embedUrl.replace('/embed/', '/watch?v=').split('?')[0]}
                  target="_blank"
                  rel="noreferrer"
                  className="font-semibold"
                >
                  {t("Details")} <span aria-hidden="true">→</span>
                </a>
              </footer>
            </div>
          </article>
        ))}
      </div>
    </section>
  )
}

export default HighlightsSection
