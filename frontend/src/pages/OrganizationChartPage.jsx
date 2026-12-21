
import { useId } from 'react'
import PageLayout from '../components/PageLayout.jsx'
import { useLanguage } from '../i18n/useLanguage.js'

const title = 'Organization Chart'

const roleGroups = [
  {
    id: 'venerable-advisors',
    role: 'Venerable Advisors',
    members: [
      { name: 'ဒေါက်တာ ဘဒ္ဒန္တ ဉာဏိဿရ သီတဂူဆရာတော်ကြီး', image: '/images/organization/venerable-advisors/thi_tagu.jpg' },
      { name: 'ဒေါက်တာ ဘဒ္ဒန္တနန္ဒမာလာဘိဝံသ ပါမောက္ခချုပ်ဆရာတော်', image: '/images/organization/venerable-advisors/parchoke3.jpg' },
      { name: 'ဘဒ္ဒန္တ သီရိန္ဒာဘိဝံသ တိပိဋက ယောဆရာတော်', image: '/images/organization/venerable-advisors/yaw.jpg' },
      { name: 'ဘဒ္ဒန္တ တိလောကာဘိဝံသ ရွာမဆရာတော်', image: '/images/organization/venerable-advisors/yuarma.jpg' },
      { name: 'ဘဒ္ဒန္တ စန္ဒိမာဘိဝံသ နိုင်ငံတော် သံဃမဟာနာယကအဖွဲ့ ဥက္ကဋ္ဌဆရာတော်', image: '/images/organization/venerable-advisors/5.jpg' },
      { name: 'ဘဒ္ဒန္တဝါသေဋ္ဌာဘိဝံသ၊ နိုင်ငံတော်သံဃမဟာနာယကအဖွဲ့ အကျိုးတော်ဆောင်', image: '/images/organization/venerable-advisors/6.jpg' },
      { name: 'ဒေါက်တာ ဘဒ္ဒန္တကုမာရ၊ ပါမောက္ခချုပ်ဆရာတော် (န.ပ.သ ရန်ကုန်)', image: '/images/organization/venerable-advisors/7.jpg' },
      { name: 'ဒေါက်တာဘဒ္ဒန္တ ကေသရ၊ ပါမောက္ခချုပ် ဆရာတော် (န.ပ.သ မန္တလေး)', image: '/images/organization/venerable-advisors/8.jpg' },
    ],
  },
  {
    id: 'patron',
    role: 'Patron / Advisor',
    members: [
      { name: 'ဒေါက်တာ ဘဒ္ဒန္တစန္ဒာဝရာဘိဝံသ၊ ကျိုက္ကလော့ဆရာတော်', image: '' },
      { name: 'ဘဒ္ဒန္တဝိစိတ္တသာရ၊ လေးအိမ်စုဆရာတော်', image: '' },
      { name: 'ဘဒ္ဒန္တနာရဒါဘိဝံသ လှရတနာဆရာတော်', image: '' },
      { name: 'ဒေါက်တာ ဘဒ္ဒန္တဆေကိန္ဒ၊ ဓမ္မဒူတဇေတဝန်တောရ', image: '' },
      { name: 'ဒေါက်တာ ဘဒ္ဒန္တပညိဿရာဘိဝံသ၊ ဓမ္မဒူတတောရ', image: '' },
      { name: 'ဒေါက်တာ ဘဒ္ဒန္တဓမ္မသာမိ (အောက်စဖို့ဒ်ဆရာတော်)', image: '' },
      { name: 'ဘဒ္ဒန္တ ဂန္ဓမာလာလင်္ကာရ (ရွှေစင်တိပိဋကဆရာတော်)', image: '' },
      { name: 'ဘဒ္ဒန္တ ဇာဂရာဘိဝံသ၊ မဟာစည်နာယကဆရာတော်', image: '' },
      { name: 'ဒေါက်တာဘဒ္ဒန္တကေတု (နပသ-ရန်ကုန်)', image: '' },
      { name: 'ဒေါက်တာ ဘဒ္ဒန္တထေရာသဘ (န.ပ.သ၊ ရန်ကုန်)', image: '' },
      { name: 'ဒေါက်တာ ဘဒ္ဒန္တဝဏ္ဏသိရီ (လင်္ကာ)၊ ဘီးလင်းကျောင်း', image: '' },
      { name: 'ဘဒ္ဒန္တဝိစိတ္တ၊ မနာပဒါယီဆရာတော်', image: '' },
      { name: 'ဒေါက်တာ ဘဒ္ဒန္တနန္ဒက', image: '' },
      { name: 'ဘဒ္ဒန္တသုမင်္ဂလ (ဝေါ)', image: '' },
      { name: 'ဒေါက်တာဘဒ္ဒန္တဣန္ဒာလင်္ကာရ', image: '' },
      { name: 'ဘဒ္ဒန္တဝဇိရာပါဏီဘိဝံသ', image: '' },
    ],
  },
  {
    id: 'chairman',
    role: 'Chairman / President',
    members: [
      { name: 'ဘဒ္ဒန္တသိရီကဉ္ဇနာဘိဝံသ (ဥကဋ္ဌဆရာတော်)', image: '/images/organization/chairman/ဘဒ္ဒန္တသိရီကဉ္ဇနာဘိဝံသ (ဉက္ကဋ္ဌဆရာတော်).png' },
    ],
  },
  {
    id: 'vice-chairman',
    role: 'Vice Chairman',
    members: [
      { name: 'ဘဒ္ဒန္တဒေါက်တာဉာဏိန္ဒ (ဒု-ဥက္ကဋ္ဌဆရာတော်)', image: '/images/organization/vice-chairman/ဘဒ္ဒန္တဒေါက်တာဉာဏိန္ဒ (ဒု-ဥက္ကဋ္ဌဆရာတော်).png' },
    ],
  },
  {
    id: 'secretary',
    role: 'Secretary',
    members: [
      { name: 'ဘဒ္ဒန္တဒေါက်တာကိတ္တိသာရ (အတွင်းရေးမှုး-၁ ဆရာ_တော်)', image: '/images/organization/secretary/ဘဒ္ဒန္တဒေါက်တာကိတ္တိသာရ (အတွင်းရေးမှုး-၁ ဆရာ_တော်).png' },
      { name: 'ဘဒ္ဒန္တကောဝိဒ (အတွင်းရေးမှုး-၂ ဆရာ_တော်)', image: '/images/organization/secretary/ဘဒ္ဒန္တကောဝိဒ (အတွင်းရေးမှူး-၂ ဆရာတော်).png' },
    ],
  },
  {
    id: 'information-officer',
    role: 'Information Officer',
    members: [
      { name: 'ဘဒ္ဒန္တဒေါက်တာဓမ္မိက (ပြန်ကြားရေးတာဝန်ခံ ဆရာတော်)', image: '/images/organization/joint-secretary/ဘဒ္ဒန္တဒေါက်တာဓမ္မိက (ပြန်ကြားရေးတာဝန်ခံ ဆရာတော်).png' },
    ],
  },
  {
    id: 'treasurer',
    role: 'Treasurer',
    members: [
      { name: 'ဒေါ်ပဋိဘာနဉာဏီ (ဘဏ္ဍာရေးမှူး)', image: '/images/organization/treasurer/ဒေါ်ပဋိဘာနဉာဏီ (ဘဏ္ဍာရေးမှူး).png' },
    ],
  },
  {
    id: 'joint-treasurer',
    role: 'Joint Treasurer',
    members: [
      { name: 'ဒေါ်ကဉ္စနဉာဏီ (တွဲဘက်ဘဏ္ဍာရေးမှူး)', image: '' },
    ],
  },
  {
    id: 'auditor',
    role: 'Auditor',
    members: [
      { name: 'ဒေါ်တင်ဇာလင်းထက် (စာရင်းစစ် ၁)', image: '' },
      { name: 'ဒေါ်ကြည်ကြည်အေး (စာရင်းစစ် ၂)', image: '' },
    ],
  },
  {
    id: 'committee-member',
    role: 'Committee Member',
    members: [
      { name: 'ဘဒ္ဒန္တနာယက၊ သာသနာ့မာရ်အောင်ကျောင်း', image: '' },
      { name: 'ဘဒ္ဒန္တဉာဏိန္ဒ၊ ရွှေသိမ်ဦးကျောင်း', image: '' },
      { name: 'ဘဒ္ဒန္တဥတ္တမသာရ၊ ဖောင်တော်ဦးပရဟိတ၊ မန္တလေး', image: '' },
      { name: 'ဘဒ္ဒန္တရေဝတ၊ (သာသနာ့ပျိုးခင်း) နပသ၊ ရန်ကုန်', image: '' },
      { name: 'ဒေါက်တာ ဘဒ္ဒန္တ စန္ဒောဘာသ၊ ဓမ္မဧရာဝတီကျောင်း၊ ထန်းတပင်၊ ရန်ကုန်', image: '' },
      { name: 'ဒေါက်တာဘဒ္ဒန္တကောဝိဒ၊ (ပုလော)', image: '' },
      { name: 'ဦးစန္ဒာဝရ၊ ကေတုမတီပရိယတ္တိစာသင်တိုက်၊ မရမ်းကုန်း၊ ရန်ကုန်', image: '' },
      { name: 'ဦးဝေဠုရိယ၊ (ဓမ္မရိပ်ငြိမ်)', image: '' },
      { name: 'ဦးစန္ဒာသိရီ', image: '' },
      { name: 'ဦးနန္ဒက၊ မင်းကျောင်း', image: '' },
      { name: 'ဦးပုညာစာရ၊ န.ပ.သ၊ ရန်ကုန်', image: '' },
      { name: 'ဦးဥတ္တရမာလာ၊ န.ပ.သ၊ ရန်ကုန်', image: '' },
      { name: 'ဦးဓမ္မာစာရ', image: '' },
      { name: 'ဒေါက်တာ ရေဝတ၊ ကျောင်းကုန်း', image: '' },
      { name: 'ဒေါက်တာ ပါမောက္ခ၊ နောင်ချို', image: '' },
      { name: 'ဒေါက်တာဒေါ်ပညေသီ၊ အောင်ဇဗ္ဗူသီလရှင်စာသင်တိုက်၊ လှည်းကူး', image: '' },
      { name: 'ဒေါ်ပညာဝတီ၊ စတုဘုမ္မိက သမိဒ္ဓေါဒယ စာသင်တိုက်၊ ဒါးပိန်မြို့', image: '' },
      { name: 'ဒေါက်တာဆေကဝတီ၊ သန်လျင်', image: '' },
      { name: 'ဒေါက်တာ ထွန်းထွန်းဦး၊ သာသနာ့နုဂ္ဂဟအသင်း၊ ရန်ကုန်', image: '' },
      { name: 'ဦးဇော်စိုးလွင်၊ မြန်မာမီဒီယာစတားပုံနှိပ်တိုက်၊ ရန်ကုန်', image: '' },
      { name: 'ဦးအောင်မျိုးဦး၊ နေပြည်တော်', image: '' },
      { name: 'ဦးစိန်မော်', image: '' },
      { name: 'ဦးအောင်ခိုင်သိန်း', image: '' },
      { name: 'ဒေါက်တာ ဒေါ်ခင်ခင်ရီ၊ ရှိင်းဟုပ်', image: '' },
      { name: 'ဒေါ်ဝင်းကလျာဆွေ၊ နှစ်သစ်ဦးပုံနှိပ်တိုက်', image: '' },
      { name: 'ဒေါ်ခင်အေးမော်၊ ဂုဏ်သိရီပုံနှိပ်တိုက်', image: '' },
      { name: 'ဒေါ်ယဉ်ယဉ်မော်၊ ရန်ကုန်', image: '' },
    ],
  },
]

function LotusDivider() {
  const petalId = useId()

  return (
    <div
      aria-hidden="true"
      className="mt-2 flex items-center justify-center gap-3 text-yellow-500"
    >
      <span className="h-px w-12 bg-current" />

      <svg viewBox="0 0 120 90" className="h-9 w-12">
        <defs>
          <path
            id={petalId}
            d="M60 8 C71 26 73 47 60 68 C47 47 49 26 60 8Z"
          />
        </defs>

        <g fill="currentColor" stroke="white" strokeWidth="2">
          <use href={`#${petalId}`} transform="rotate(-62 60 68)" />
          <use href={`#${petalId}`} transform="rotate(62 60 68)" />
          <use href={`#${petalId}`} transform="rotate(-32 60 68)" />
          <use href={`#${petalId}`} transform="rotate(32 60 68)" />
          <use href={`#${petalId}`} />
        </g>

        <path
          d="M22 72 Q60 86 98 72"
          fill="none"
          stroke="currentColor"
          strokeWidth="2.5"
          strokeLinecap="round"
        />
      </svg>

      <span className="h-px w-12 bg-current" />
    </div>
  )
}

export default function OrganizationChartPage() {
  const { language, t } = useLanguage()

  return (
    <PageLayout
      title={title}
      breadcrumbItems={[title]}
      bannerTone="solid"
    >
      <div
        className={`space-y-14 bg-white px-2 py-10 text-center text-green-700 md:px-10 lg:px-42 xl:px-52 ${language === 'my' ? 'font-myanmar' : ''
          }`}
      >
        {roleGroups.map(({ id, role, members }) => {
          const position = t(role)

          if (members.length === 0) return null

          return (
            <section key={id} aria-labelledby={id}>
              <h2
                id={id}
                className="text-2xl font-semibold sm:text-3xl"
              >
                {position}
              </h2>

              <LotusDivider />

              <ul
                role="list"
                className="mt-5 flex flex-wrap justify-center gap-[var(--photo-gap)] [--photo-gap:1rem] [--photo-columns:2] sm:[--photo-columns:3] md:[--photo-columns:4] xl:[--photo-columns:7]"
              >
                {members.map((member, index) => (
                  <li
                    key={`${id}-${index}`}
                    className="min-w-0 basis-[calc((100%_+_var(--photo-gap))/var(--photo-columns)_-_var(--photo-gap))]"
                  >
                    <img
                      src={member.image || undefined}
                      alt={member.name}
                      loading="lazy"
                      className="aspect-[2/3] w-full rounded-[14px] border-8 border-yellow-500 object-cover shadow-md shadow-green-700/20"
                    />

                    <p className="mt-2 text-sm font-semibold leading-relaxed">
                      {member.name}
                    </p>
                  </li>
                ))}
              </ul>
            </section>
          )
        })}
      </div>
    </PageLayout>
  )
}
