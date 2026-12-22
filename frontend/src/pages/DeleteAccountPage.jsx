import { useEffect, useRef, useState } from 'react'
import PageLayout from '../components/PageLayout.jsx'
import { useAuth } from '../auth/useAuth.js'
import { useLanguage } from '../i18n/useLanguage.js'
import {
  confirmAccountDeletion,
  requestAccountDeletionCode,
  verifyAccountDeletionCode,
} from '../services/authApi.js'

const copy = {
  en: {
    title: 'Delete account',
    intro: 'Enter your account email to receive a verification code. You can review the data before confirming deletion.',
    email: 'Account email',
    getCode: 'Get code',
    code: 'Verification code',
    verify: 'Verify code',
    sent: 'If an account uses this email, a code will be sent. It expires in 10 minutes.',
    resend: 'Send another code',
    wait: 'Send another code in',
    seconds: 'seconds',
    change: 'Change email',
    review: 'Review deletion',
    confirmTitle: 'Permanently delete your account?',
    confirmText: 'Confirming will permanently delete your account and the following linked data. This cannot be undone.',
    items: [
      'Your profile, sign in details, sessions and access tokens',
      'Your cart and notifications',
      'Your orders, delivery details, payments and uploaded payment slips',
      'Your donations, payment slips and donation certificates',
      'School registrations submitted through your account, including signatures',
    ],
    limit: 'Records submitted without an account link cannot be matched automatically. Contact us for help with those records.',
    cancel: 'Cancel',
    confirm: 'Permanently delete',
    done: 'Your account has been deleted.',
    doneText: 'Your linked account data has been removed. Files awaiting removal are processed automatically.',
    again: 'Start over',
    invalid: 'The code is invalid or expired. Request a new code if needed.',
    expired: 'Verification has expired. Please request a new code.',
    limited: 'Too many attempts. Please wait and try again.',
    unavailable: 'We could not complete the request. Please try again or contact support.',
    support: 'Contact support',
  },
  my: {
    title: 'အကောင့်ဖျက်ရန်',
    intro: 'အတည်ပြုကုဒ်ရရှိရန် သင့်အကောင့်အီးမေးလ်ကို ထည့်ပါ။ မဖျက်မီ ဖျက်မည့်အချက်အလက်များကို စစ်ဆေးနိုင်ပါသည်။',
    email: 'အကောင့်အီးမေးလ်',
    getCode: 'ကုဒ်ရယူရန်',
    code: 'အတည်ပြုကုဒ်',
    verify: 'ကုဒ်အတည်ပြုရန်',
    sent: 'ဤအီးမေးလ်ဖြင့် အကောင့်ရှိပါက ကုဒ်ပေးပို့ပါမည်။ ကုဒ်သည် ၁၀ မိနစ်အတွင်း သက်တမ်းကုန်ပါမည်။',
    resend: 'ကုဒ်ထပ်ပို့ရန်',
    wait: 'ကုဒ်ထပ်ပို့ရန် စောင့်ရမည့်အချိန်',
    seconds: 'စက္ကန့်',
    change: 'အီးမေးလ်ပြောင်းရန်',
    review: 'ဖျက်မည့်အချက်အလက်များ ကြည့်ရန်',
    confirmTitle: 'အကောင့်ကို အပြီးတိုင်ဖျက်မည်လား။',
    confirmText: 'အတည်ပြုပါက သင့်အကောင့်နှင့် အောက်ပါဆက်စပ်အချက်အလက်များကို အပြီးတိုင်ဖျက်ပါမည်။ ပြန်လည်ရယူ၍ မရပါ။',
    items: [
      'ကိုယ်ရေးအချက်အလက်၊ ဝင်ရောက်မှုအချက်အလက်၊ session နှင့် access token များ',
      'ဈေးခြင်းတောင်းနှင့် အသိပေးချက်များ',
      'အော်ဒါ၊ ပို့ဆောင်ရေးအချက်အလက်၊ ငွေပေးချေမှုနှင့် ပြေစာပုံများ',
      'အလှူမှတ်တမ်း၊ ပြေစာပုံနှင့် အလှူအသိအမှတ်ပြုလက်မှတ်များ',
      'သင့်အကောင့်မှ တင်သွင်းထားသော ကျောင်းစာရင်းနှင့် လက်မှတ်ပုံများ',
    ],
    limit: 'အကောင့်နှင့် မချိတ်ဆက်ထားသော မှတ်တမ်းများကို အလိုအလျောက် ရှာမတွေ့နိုင်ပါ။ အကူအညီအတွက် ကျွန်ုပ်တို့ထံ ဆက်သွယ်ပါ။',
    cancel: 'ပယ်ဖျက်ရန်',
    confirm: 'အပြီးတိုင်ဖျက်ရန်',
    done: 'သင့်အကောင့်ကို ဖျက်ပြီးပါပြီ။',
    doneText: 'အကောင့်နှင့် ဆက်စပ်အချက်အလက်များကို ဖယ်ရှားပြီးပါပြီ။ ကျန်ရှိသောဖိုင်များကို အလိုအလျောက် ဖယ်ရှားပါမည်။',
    again: 'အစမှပြန်စရန်',
    invalid: 'ကုဒ်မှားနေပါသည် သို့မဟုတ် သက်တမ်းကုန်ပါပြီ။ လိုအပ်ပါက ကုဒ်အသစ်ရယူပါ။',
    expired: 'အတည်ပြုချိန်ကုန်ပါပြီ။ ကုဒ်အသစ်တောင်းယူပါ။',
    limited: 'ကြိုးစားမှုများလွန်းပါသည်။ ခဏစောင့်ပြီး ပြန်ကြိုးစားပါ။',
    unavailable: 'တောင်းဆိုချက်ကို မပြီးမြောက်နိုင်ပါ။ ထပ်ကြိုးစားပါ သို့မဟုတ် အကူအညီတောင်းပါ။',
    support: 'အကူအညီတောင်းရန်',
  },
}

export default function DeleteAccountPage() {
  const { language } = useLanguage()
  const { refreshUser } = useAuth()
  const text = copy[language] || copy.en
  const [stage, setStage] = useState('email')
  const [email, setEmail] = useState('')
  const [code, setCode] = useState('')
  const [token, setToken] = useState('')
  const [reviewOpen, setReviewOpen] = useState(false)
  const [busy, setBusy] = useState(false)
  const [error, setError] = useState('')
  const [seconds, setSeconds] = useState(0)
  const [resendAt, setResendAt] = useState(0)
  const dialog = useRef(null)

  useEffect(() => {
    const element = dialog.current
    if (reviewOpen && !element.open) element.showModal()
    if (!reviewOpen && element.open) element.close()
  }, [reviewOpen])

  useEffect(() => {
    if (!resendAt) return undefined
    const timer = window.setInterval(() => {
      const remaining = Math.max(0, Math.ceil((resendAt - Date.now()) / 1000))
      setSeconds(remaining)
      if (!remaining) window.clearInterval(timer)
    }, 1000)
    return () => window.clearInterval(timer)
  }, [resendAt])

  function reset() {
    setStage('email')
    setCode('')
    setToken('')
    setReviewOpen(false)
    setError('')
    setSeconds(0)
    setResendAt(0)
  }

  async function sendCode(event) {
    event?.preventDefault()
    if (busy) return
    setBusy(true)
    setError('')
    try {
      await requestAccountDeletionCode(email.trim(), language)
      setEmail(email.trim())
      setCode('')
      setStage('code')
      setSeconds(60)
      setResendAt(Date.now() + 60000)
    } catch (requestError) {
      setError(requestError.status === 429 ? text.limited : text.unavailable)
    } finally {
      setBusy(false)
    }
  }

  async function verifyCode(event) {
    event.preventDefault()
    if (busy) return
    setBusy(true)
    setError('')
    try {
      const response = await verifyAccountDeletionCode(email, code)
      setToken(response.token)
      setCode('')
      setStage('verified')
      setReviewOpen(true)
    } catch (requestError) {
      setError(requestError.status === 422 ? text.invalid : requestError.status === 429 ? text.limited : text.unavailable)
    } finally {
      setBusy(false)
    }
  }

  async function deleteAccount() {
    if (busy || !token) return
    setBusy(true)
    setError('')
    try {
      await confirmAccountDeletion(token)
      setToken('')
      setEmail('')
      setStage('done')
      setReviewOpen(false)
      void refreshUser()
    } catch (requestError) {
      if (requestError.status === 422) {
        reset()
        setError(text.expired)
      } else {
        setError(requestError.status === 429 ? text.limited : text.unavailable)
      }
    } finally {
      setBusy(false)
    }
  }

  const primary = 'rounded-lg bg-green-700 px-5 py-3 font-semibold text-white hover:bg-green-800 disabled:cursor-not-allowed disabled:opacity-60'
  const field = 'w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-gray-900 focus:border-green-700 focus:outline-2 focus:outline-green-700'

  return (
    <PageLayout title="Delete account" breadcrumbItems={['Delete account']}>
      <section lang={language === 'my' ? 'my' : 'en'} className="mx-auto max-w-xl px-4 py-10 sm:px-6 sm:py-14">
        <div className="rounded-2xl border border-green-200 bg-white p-6 shadow-sm sm:p-8">
          <h1 className="mb-3 text-2xl font-semibold text-green-900">{text.title}</h1>
          <p className="mb-6 leading-7 text-gray-700">{text.intro}</p>

          {stage === 'email' && (
            <form onSubmit={sendCode} className="space-y-4">
              <label className="block font-medium text-gray-800" htmlFor="deletion-email">{text.email}</label>
              <input id="deletion-email" className={field} type="email" autoComplete="email" maxLength={255}
                required value={email} onChange={(event) => setEmail(event.target.value)} disabled={busy} />
              <button className={primary} disabled={busy} type="submit">{text.getCode}</button>
            </form>
          )}

          {stage === 'code' && (
            <form onSubmit={verifyCode} className="space-y-4">
              <p className="text-sm text-gray-600">{text.sent}</p>
              <p className="break-all font-medium text-gray-800">{email}</p>
              <label className="block font-medium text-gray-800" htmlFor="deletion-code">{text.code}</label>
              <input id="deletion-code" className={field} inputMode="numeric" autoComplete="one-time-code"
                pattern="[0-9]{6}" maxLength={6} required value={code} disabled={busy}
                onChange={(event) => setCode(event.target.value.replace(/[^0-9]/g, ''))} />
              <button className={primary} disabled={busy || code.length !== 6} type="submit">{text.verify}</button>
              <div className="flex flex-wrap gap-4 text-sm font-medium text-green-800">
                <button type="button" className="underline disabled:opacity-60" disabled={busy || seconds > 0} onClick={sendCode}>
                  {seconds > 0 ? text.wait + ' ' + seconds + ' ' + text.seconds : text.resend}
                </button>
                <button type="button" className="underline" disabled={busy} onClick={reset}>{text.change}</button>
              </div>
            </form>
          )}

          {stage === 'verified' && (
            <div className="flex flex-wrap gap-4">
              <button className={primary} onClick={() => { setError(''); setReviewOpen(true) }}>{text.review}</button>
              <button className="font-medium text-green-800 underline" onClick={reset}>{text.change}</button>
            </div>
          )}
          {stage === 'done' && (
            <div role="status" className="space-y-3 text-green-900">
              <p className="font-semibold">{text.done}</p>
              <p>{text.doneText}</p>
              <button className="font-medium underline" onClick={reset}>{text.again}</button>
            </div>
          )}

          {error && !reviewOpen && (
            <p role="alert" className="mt-4 text-sm text-red-700">
              {error} <a className="underline" href="mailto:contact@dhammaschoolfoundation.org">{text.support}</a>
            </p>
          )}
        </div>

        <dialog ref={dialog} role="alertdialog" aria-labelledby="deletion-title" aria-describedby="deletion-description"
          onCancel={(event) => { event.preventDefault(); if (!busy) setReviewOpen(false) }}
          className="m-auto max-h-[90vh] w-[calc(100%_-_2rem)] max-w-lg overflow-y-auto rounded-2xl bg-white p-6 text-gray-800 shadow-xl backdrop:bg-black/50 sm:p-8">
          <h2 id="deletion-title" className="mb-3 text-xl font-semibold text-red-800">{text.confirmTitle}</h2>
          <p id="deletion-description" className="mb-4 leading-7">{text.confirmText}</p>
          <ul className="mb-4 list-disc space-y-2 pl-5">
            {text.items.map((item) => <li key={item}>{item}</li>)}
          </ul>
          <p className="mb-5 text-sm text-gray-600">{text.limit}</p>
          {error && reviewOpen && (
            <p role="alert" className="mb-4 text-sm text-red-700">
              {error} <a className="underline" href="mailto:contact@dhammaschoolfoundation.org">{text.support}</a>
            </p>
          )}
          <div className="flex flex-wrap justify-end gap-3">
            <button type="button" autoFocus disabled={busy} onClick={() => setReviewOpen(false)}
              className="rounded-lg border border-gray-300 px-4 py-2 font-medium">{text.cancel}</button>
            <button type="button" disabled={busy} onClick={deleteAccount}
              className="rounded-lg bg-red-700 px-4 py-2 font-semibold text-white hover:bg-red-800 disabled:opacity-60">{text.confirm}</button>
          </div>
        </dialog>
      </section>
    </PageLayout>
  )
}
