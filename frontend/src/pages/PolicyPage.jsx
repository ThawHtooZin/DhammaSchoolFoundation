import PageLayout from '../components/PageLayout.jsx'
import { useLanguage } from '../i18n/useLanguage.js'
import { Link } from 'react-router-dom'

const contactEmail = 'contact@dhammaschoolfoundation.org'

const policy = {
  en: {
    title: 'Privacy Policy',
    updated: 'Last updated 22 December 2026',
    introduction: 'Dhamma School Foundation operates the Dhamma School Foundation mobile app and website. This policy explains what information we handle when you use them, why we use it, and how to contact us about it.',
    sections: [
      {
        title: 'Information you provide',
        paragraphs: [
          'When you create an account, we collect your name, email address and password. If you choose Google Sign-In, Google and Firebase Authentication help verify your identity. We receive account information such as your name, email and a unique identifier, along with authentication tokens used to sign you in.',
          'For orders, we collect delivery details such as the recipient’s name, phone number, address and township, along with items ordered, payment method, payment slips and order status. For donations, we collect the donor’s name, email, optional phone number, amount, payment method, payment slip and any message you provide.',
          'School registration forms may include the school’s name, location, address and phone number, the signatory’s name and role, a signature image, teacher names and training status, and class and student counts. Please include only information needed for the form.',
        ],
      },
      {
        title: 'Information collected when you use the services',
        paragraphs: [
          'Our servers and hosting providers may process technical information such as IP addresses, request details, device or browser information and error logs to deliver and secure the services.',
          'The website uses cookies for sessions and request security, and browser storage for preferences and saved drafts. A donation draft can include the details and payment slip you entered. The mobile app uses device storage for settings and sign-in session information.',
          'If you allow website analytics, DSF records your IP address, estimated country and visit time for up to 30 days. You can withdraw consent in Analytics settings in the website footer.',
          'If you allow website analytics, Google Analytics uses cookies and receives information such as pages viewed, approximate location, and browser or device details to help us understand website usage. You can change your choice in Analytics settings in the website footer.',
          'When you view embedded YouTube content or thumbnails, YouTube may receive technical information such as your IP address and device or browser details. The website also loads fonts from Google.',
        ],
      },
      {
        title: 'How we use information',
        paragraphs: [
          'We use information to create and secure accounts, verify sign-ins, provide educational content, process school registrations, fulfill orders, review payments and donations, issue related updates or certificates, respond to requests, and maintain and protect the services.',
        ],
      },
      {
        title: 'When information is shared',
        paragraphs: [
          'We share information as needed with service providers that support the app and website, such as hosting and email providers, Google and Firebase for authentication, and YouTube for embedded media. Their handling of information is also subject to their own privacy policies.',
          'When you make a payment or place an order, the selected payment provider and delivery personnel may receive the information needed to process the payment or deliver the order. We may also disclose information when required by law or to protect the security of the services.',
        ],
      },
      {
        title: 'Retention and security',
        paragraphs: [
          'We keep information for as long as needed to provide the services, manage accounts and transactions, resolve issues, and meet applicable legal or recordkeeping obligations. The account deletion page removes records linked to the account from our active systems. Backups and records held independently by payment providers may follow their own retention schedules.',
          'We use measures intended to protect information, including access controls and secure connections. No method of transmission or storage is completely secure.',
        ],
      },
      {
        id: 'account-deletion',
        title: 'Account and data deletion requests',
        paragraphs: [
          'Use the account deletion page below to enter your account email, verify the code sent to it, and confirm permanent deletion. This removes your profile, sign in data, sessions, cart, notifications, linked orders and payments, donations, school registrations and associated uploads.',
          'Records created before account linking or without an account cannot be matched automatically. Contact us for help with those records or other privacy requests. Do not send your password or payment credentials.',
        ],
      },
      {
        title: 'Children and school information',
        paragraphs: [
          'The services include educational material. Parents, guardians or authorized school representatives should help children use forms that request personal information. If you believe a child has submitted personal information without appropriate permission, please contact us so we can review the request.',
        ],
      },
      {
        title: 'Changes to this policy',
        paragraphs: [
          'We may update this policy as the services change. The date at the top of this page shows when it was last updated.',
        ],
      },
    ],
    contact: 'Contact us',
    contactText: 'For privacy questions or deletion requests, email Dhamma School Foundation at',
  },
  my: {
    title: 'ကိုယ်ရေးအချက်အလက် မူဝါဒ',
    updated: 'နောက်ဆုံးပြင်ဆင်သည့်ရက် ၂၀၂၆ ဒီဇင်ဘာ ၂၂ ရက်',
    introduction: 'ဓမ္မစကူးလ် ဖောင်ဒေးရှင်းသည် Dhamma School Foundation မိုဘိုင်းအက်ပ်နှင့် ဝက်ဘ်ဆိုက်ကို စီမံဆောင်ရွက်ပါသည်။ ဤမူဝါဒတွင် ဝန်ဆောင်မှုများကို အသုံးပြုသည့်အခါ ကိုင်တွယ်သည့် အချက်အလက်များ၊ အသုံးပြုရသည့် ရည်ရွယ်ချက်များနှင့် ဆက်သွယ်နိုင်ပုံကို ဖော်ပြထားပါသည်။',
    sections: [
      {
        title: 'သင်ပေးအပ်သည့် အချက်အလက်များ',
        paragraphs: [
          'အကောင့်ဖွင့်သည့်အခါ အမည်၊ အီးမေးလ်လိပ်စာနှင့် စကားဝှက်ကို ရယူပါသည်။ Google ဖြင့် ဝင်ရောက်ပါက Google နှင့် Firebase Authentication တို့က သင်၏အထောက်အထားကို စစ်ဆေးပေးပါသည်။ အမည်၊ အီးမေးလ်၊ သီးခြားအမှတ်အသားနှင့် ဝင်ရောက်ရန် အသုံးပြုသည့် အတည်ပြုတိုကင်များကို လက်ခံရရှိပါသည်။',
          'အော်ဒါအတွက် လက်ခံသူအမည်၊ ဖုန်းနံပါတ်၊ လိပ်စာ၊ မြို့နယ်၊ မှာယူသည့်ပစ္စည်းများ၊ ငွေပေးချေမှုနည်းလမ်း၊ ပြေစာပုံနှင့် အော်ဒါအခြေအနေတို့ကို ရယူပါသည်။ အလှူအတွက် အလှူရှင်အမည်၊ အီးမေးလ်၊ ထည့်သွင်းလိုပါက ဖုန်းနံပါတ်၊ ငွေပမာဏ၊ ငွေပေးချေမှုနည်းလမ်း၊ ပြေစာပုံနှင့် မှတ်ချက်တို့ကို ရယူပါသည်။',
          'ကျောင်းစာရင်းသွင်းရာတွင် ကျောင်းအမည်၊ တည်နေရာ၊ လိပ်စာ၊ ဖုန်းနံပါတ်၊ လက်မှတ်ရေးထိုးသူ၏ အမည်နှင့် ရာထူး၊ လက်မှတ်ပုံ၊ ဆရာဆရာမအမည်နှင့် သင်တန်းအခြေအနေ၊ အတန်းနှင့် ကျောင်းသားဦးရေတို့ ပါဝင်နိုင်ပါသည်။ လိုအပ်သည့် အချက်အလက်များကိုသာ ထည့်သွင်းပါ။',
        ],
      },
      {
        title: 'အသုံးပြုစဉ် ရရှိနိုင်သည့် အချက်အလက်များ',
        paragraphs: [
          'ဝန်ဆောင်မှု ပေးပို့ရန်နှင့် လုံခြုံရေးအတွက် ဆာဗာနှင့် hosting ဝန်ဆောင်မှုပေးသူများက IP လိပ်စာ၊ တောင်းဆိုမှုအသေးစိတ်၊ စက် သို့မဟုတ် browser အချက်အလက်နှင့် အမှားမှတ်တမ်းများကို ကိုင်တွယ်နိုင်ပါသည်။',
          'ဝက်ဘ်ဆိုက်သည် session နှင့် လုံခြုံရေးအတွက် cookies ကို အသုံးပြုပြီး ဦးစားပေးဆက်တင်များနှင့် မူကြမ်းများအတွက် browser storage ကို အသုံးပြုပါသည်။ အလှူမူကြမ်းတွင် ဖြည့်ထားသောအချက်အလက်နှင့် ပြေစာပုံ ပါဝင်နိုင်ပါသည်။ မိုဘိုင်းအက်ပ်သည် ဆက်တင်နှင့် ဝင်ရောက်မှုဆိုင်ရာ အချက်အလက်များကို စက်တွင် သိမ်းဆည်းပါသည်။',
          'ဝက်ဘ်ဆိုက် အသုံးပြုမှုကို ခွင့်ပြုပါက DSF သည် သင်၏ IP လိပ်စာ၊ ခန့်မှန်းနိုင်ငံနှင့် ဝင်ရောက်ချိန်ကို ရက် ၃၀ အထိ သိမ်းဆည်းပါသည်။ ဝက်ဘ်ဆိုက်အောက်ခြေရှိ Analytics settings တွင် ခွင့်ပြုချက်ကို ပြန်လည်ရုပ်သိမ်းနိုင်ပါသည်။',
          'ဝက်ဘ်ဆိုက် အသုံးပြုမှုစာရင်းအချက်အလက်ကို ခွင့်ပြုပါက Google Analytics သည် cookies ကို အသုံးပြုပြီး ကြည့်ရှုသည့်စာမျက်နှာများ၊ ခန့်မှန်းတည်နေရာနှင့် browser သို့မဟုတ် စက်အချက်အလက်များကို လက်ခံရရှိပါသည်။ ဝက်ဘ်ဆိုက်အောက်ခြေရှိ Analytics settings တွင် သင့်ရွေးချယ်မှုကို ပြောင်းလဲနိုင်ပါသည်။',
          'YouTube ဗီဒီယို သို့မဟုတ် thumbnail ကို ကြည့်သည့်အခါ YouTube က IP လိပ်စာနှင့် စက် သို့မဟုတ် browser အချက်အလက်များကို ရရှိနိုင်ပါသည်။ ဝက်ဘ်ဆိုက်သည် Google ထံမှ ဖောင့်များကိုလည်း ရယူပါသည်။',
        ],
      },
      {
        title: 'အချက်အလက်များကို အသုံးပြုပုံ',
        paragraphs: [
          'အကောင့်ဖွင့်ခြင်းနှင့် လုံခြုံရေး၊ ဝင်ရောက်မှုစစ်ဆေးခြင်း၊ ပညာရေးအကြောင်းအရာ ပေးပို့ခြင်း၊ ကျောင်းစာရင်းများ စီမံခြင်း၊ အော်ဒါဖြည့်ဆည်းခြင်း၊ ငွေပေးချေမှုနှင့် အလှူများ စစ်ဆေးခြင်း၊ အခြေအနေသတင်း သို့မဟုတ် အသိအမှတ်ပြုလက်မှတ် ပေးပို့ခြင်း၊ မေးမြန်းချက်များ ဖြေကြားခြင်းနှင့် ဝန်ဆောင်မှုကို ကာကွယ်ထိန်းသိမ်းခြင်းတို့အတွက် အသုံးပြုပါသည်။',
        ],
      },
      {
        title: 'အချက်အလက် မျှဝေသည့်အခြေအနေများ',
        paragraphs: [
          'hosting နှင့် အီးမေးလ်ဝန်ဆောင်မှုများ၊ အကောင့်အတည်ပြုရန် Google နှင့် Firebase၊ ထည့်သွင်းပြသထားသည့် မီဒီယာအတွက် YouTube စသည့် ဝန်ဆောင်မှုပေးသူများနှင့် လိုအပ်သလို မျှဝေပါသည်။ ၎င်းတို့၏ ကိုယ်ရေးအချက်အလက် မူဝါဒများလည်း သက်ဆိုင်ပါသည်။',
          'ငွေပေးချေမှု သို့မဟုတ် အော်ဒါအတွက် သက်ဆိုင်ရာ ငွေပေးချေမှုဝန်ဆောင်မှုနှင့် ပို့ဆောင်သူတို့အား လိုအပ်သည့် အချက်အလက်များ ပေးနိုင်ပါသည်။ ဥပဒေအရ လိုအပ်ပါက သို့မဟုတ် ဝန်ဆောင်မှုလုံခြုံရေးအတွက်လည်း ထုတ်ဖော်နိုင်ပါသည်။',
        ],
      },
      {
        title: 'သိမ်းဆည်းမှုနှင့် လုံခြုံရေး',
        paragraphs: [
          'ဝန်ဆောင်မှုပေးရန်၊ အကောင့်နှင့် အရောင်းအဝယ်များ စီမံရန်၊ ပြဿနာဖြေရှင်းရန်နှင့် သက်ဆိုင်ရာ ဥပဒေ သို့မဟုတ် မှတ်တမ်းထိန်းသိမ်းရန် လိုအပ်သည့်ကာလအထိ အချက်အလက်များကို သိမ်းဆည်းပါသည်။ အကောင့်ဖျက်သည့်အခါ အကောင့်နှင့် ချိတ်ဆက်ထားသော မှတ်တမ်းများကို လက်ရှိစနစ်မှ ဖယ်ရှားပါသည်။ အရန်ကူးထားသော အချက်အလက်များနှင့် ငွေပေးချေမှုဝန်ဆောင်မှုများတွင် သီးခြားရှိသော မှတ်တမ်းများသည် ၎င်းတို့၏ သိမ်းဆည်းချိန်အတိုင်း ရှိနိုင်ပါသည်။',
          'ဝင်ရောက်ခွင့်ထိန်းချုပ်မှုနှင့် လုံခြုံသော ချိတ်ဆက်မှုများအပါအဝင် အကာအကွယ်များကို အသုံးပြုပါသည်။ အချက်အလက် ပေးပို့ခြင်းနှင့် သိမ်းဆည်းခြင်းတွင် အပြည့်အဝလုံခြုံမှုကို အာမခံ၍မရပါ။',
        ],
      },
      {
        id: 'account-deletion',
        title: 'အကောင့်နှင့် အချက်အလက် ဖျက်ပေးရန် တောင်းဆိုခြင်း',
        paragraphs: [
          'အောက်ပါ အကောင့်ဖျက်ရန် စာမျက်နှာတွင် သင့်အီးမေးလ်ကို ထည့်၍ ကုဒ်အတည်ပြုပြီး အပြီးတိုင်ဖျက်ရန် အတည်ပြုပါ။ ကိုယ်ရေးအချက်အလက်၊ ဝင်ရောက်မှု၊ ဈေးခြင်းတောင်း၊ အသိပေးချက်၊ ဆက်စပ်အော်ဒါနှင့် ငွေပေးချေမှု၊ အလှူ၊ ကျောင်းစာရင်းနှင့် ပုံဖိုင်များကို ဖျက်ပါမည်။',
          'အကောင့်နှင့် မချိတ်ဆက်ထားသော မှတ်တမ်းများအတွက် ကျွန်ုပ်တို့ထံ ဆက်သွယ်ပါ။ စကားဝှက် သို့မဟုတ် ငွေပေးချေမှုဆိုင်ရာ လျှို့ဝှက်အချက်အလက်များ မပို့ပါနှင့်။',
        ],
      },
      {
        title: 'ကလေးများနှင့် ကျောင်းဆိုင်ရာ အချက်အလက်များ',
        paragraphs: [
          'ဝန်ဆောင်မှုတွင် ပညာရေးအကြောင်းအရာများ ပါဝင်ပါသည်။ ကိုယ်ရေးအချက်အလက်တောင်းခံသည့် ဖောင်များကို ကလေးများအသုံးပြုရာတွင် မိဘ၊ အုပ်ထိန်းသူ သို့မဟုတ် ခွင့်ပြုထားသော ကျောင်းကိုယ်စားလှယ်က ကူညီသင့်ပါသည်။ သင့်လျော်သောခွင့်ပြုချက်မရှိဘဲ ကလေးတစ်ဦး၏ အချက်အလက်များ ပေးပို့ထားသည်ဟု ယူဆပါက ကျွန်ုပ်တို့ထံ ဆက်သွယ်ပါ။',
        ],
      },
      {
        title: 'မူဝါဒပြင်ဆင်ခြင်း',
        paragraphs: [
          'ဝန်ဆောင်မှုများ ပြောင်းလဲလာသည့်အခါ ဤမူဝါဒကို ပြင်ဆင်နိုင်ပါသည်။ ဤစာမျက်နှာ၏ အပေါ်တွင် နောက်ဆုံးပြင်ဆင်သည့်ရက်ကို ဖော်ပြထားပါသည်။',
        ],
      },
    ],
    contact: 'ဆက်သွယ်ရန်',
    contactText: 'ကိုယ်ရေးအချက်အလက်ဆိုင်ရာ မေးခွန်းများ သို့မဟုတ် ဖျက်ပေးရန် တောင်းဆိုချက်များအတွက် ဓမ္မစကူးလ် ဖောင်ဒေးရှင်းသို့ အီးမေးလ်ပို့ပါ',
  },
}

export default function PolicyPage() {
  const { language } = useLanguage()
  const content = policy[language] || policy.en

  return (
    <PageLayout title="Privacy Policy" breadcrumbItems={['Privacy Policy']}>
      <article lang={language === 'my' ? 'my' : 'en'} className="mx-auto max-w-4xl px-4 py-10 text-gray-700 sm:px-6 sm:py-14">
        <p className="mb-4 text-sm font-medium text-green-800">{content.updated}</p>
        <p className="text-base leading-8">{content.introduction}</p>
        {content.sections.map(({ id, title, paragraphs }) => (
          <section key={title} id={id} className="mt-9 scroll-mt-6">
            <h2 className="mb-3 text-xl font-semibold text-green-900 sm:text-2xl">{title}</h2>
            {paragraphs.map((paragraph) => (
              <p key={paragraph} className="mb-3 text-base leading-8">{paragraph}</p>
            ))}
            {id === 'account-deletion' && (
              <Link to="/delete-account/" className="font-medium text-green-800 underline">
                {language === 'my' ? 'အကောင့်ဖျက်ရန်' : 'Delete account'}
              </Link>
            )}
          </section>
        ))}
        <section className="mt-9 rounded-xl border border-green-200 bg-green-50 p-5">
          <h2 className="mb-2 text-xl font-semibold text-green-900">{content.contact}</h2>
          <p className="leading-8">
            {content.contactText}{' '}
            <a className="break-all font-medium text-green-800 underline" href={`mailto:${contactEmail}`}>
              {contactEmail}
            </a>
          </p>
        </section>
      </article>
    </PageLayout>
  )
}
