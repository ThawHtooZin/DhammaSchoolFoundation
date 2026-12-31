import { useEffect, useRef, useState } from 'react'
import { useNavigate } from 'react-router-dom'
import PageLayout from '../components/PageLayout.jsx'
import PaymentMethodLogo from '../components/PaymentMethodLogo.jsx'
import { useAuth } from '../auth/useAuth.js'
import { useLanguage } from '../i18n/useLanguage.js'
import { submitDonation } from '../services/donationsApi.js'
import { fetchPaymentMethods } from '../services/paymentsApi.js'
import { clearDonationDraft, loadDonationDraft, saveDonationDraft } from '../services/donationDraft.js'

const newKey = () => globalThis.crypto?.randomUUID?.() || 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, (character) => {
  const random = Math.floor(Math.random() * 16)
  return (character === 'x' ? random : (random & 0x3) | 0x8).toString(16)
})
export default function DonatePage() {
  const { language, t } = useLanguage()
  const { user, status } = useAuth()
  const navigate = useNavigate()
  const [paymentMethods, setPaymentMethods] = useState(null)
  const [paymentMethodsError, setPaymentMethodsError] = useState('')
  const [copiedMethodId, setCopiedMethodId] = useState(null)
  const [values, setValues] = useState({ donor_name: '', email: '', phone: '', amount: '', message: '', payment_method_id: '' })
  const [slip, setSlip] = useState(null)
  const [preview, setPreview] = useState('')
  const [submitError, setSubmitError] = useState('')
  const [submitting, setSubmitting] = useState(false)
  const [submitted, setSubmitted] = useState(false)
  const [requestKey, setRequestKey] = useState(newKey)
  const [draftReady, setDraftReady] = useState(false)
  const fileInput = useRef(null)
  const selectedMethod = paymentMethods?.find((method) => String(method.id) === String(values.payment_method_id)) ?? paymentMethods?.[0]
  const donorNameValue = values.donor_name || (status === 'authenticated' ? user?.name : '') || ''
  const emailValue = status === 'authenticated' ? (user?.email || values.email) : values.email

  useEffect(() => {
    const controller = new AbortController()
    fetchPaymentMethods({ signal: controller.signal }).then(setPaymentMethods).catch((error) => {
      if (error.name !== 'AbortError') setPaymentMethodsError(error.message)
    })
    return () => controller.abort()
  }, [])

  useEffect(() => {
    let active = true
    loadDonationDraft().then((draft) => {
      if (!active || !draft) return
      const draftValues = { donor_name: '', email: '', phone: '', amount: '', message: '', payment_method_id: '', ...(draft.values || {}) }
      if (status === 'authenticated' && user) {
        draftValues.donor_name ||= user.name || ''
        draftValues.email = user.email || draftValues.email
      }
      setValues(draftValues)
      if (draft.slip?.blob) {
        const restoredSlip = new File([draft.slip.blob], draft.slip.name || 'payment-slip', {
          type: draft.slip.type || 'image/jpeg',
          lastModified: draft.slip.lastModified || Date.now(),
        })
        setSlip(restoredSlip)
        setPreview(URL.createObjectURL(restoredSlip))
      }
      setRequestKey(draft.idempotencyKey || newKey())
    }).catch(() => {
      if (active) setSubmitError('Unable to restore your saved donation. Please try again.')
    }).finally(() => {
      if (active) setDraftReady(true)
    })
    return () => { active = false }
  }, [status, user])

  useEffect(() => () => {
    if (preview) URL.revokeObjectURL(preview)
  }, [preview])

  function setField(event) {
    const { name, value } = event.target
    setValues((current) => ({ ...current, [name]: value }))
    setSubmitError('')
    setRequestKey(newKey())
  }

  function setPhoneField(event) {
    const value = event.target.value
      .replace(/[^0-9+()\s-]/g, '')
      .replace(/\+/g, (character, index) => (index === 0 ? character : ''))
    setValues((current) => ({ ...current, phone: value }))
    setSubmitError('')
    setRequestKey(newKey())
  }

  function chooseSlip(event) {
    const file = event.target.files?.[0]
    if (!file) return
    if (!['image/jpeg', 'image/png'].includes(file.type) || file.size > 5 * 1024 * 1024) {
      setSubmitError(t('Choose a JPG or PNG image under 5 MB.'))
      event.target.value = ''
      return
    }
    setSlip(file)
    setPreview(URL.createObjectURL(file))
    setSubmitError('')
    setRequestKey(newKey())
  }

  async function copyNumber(method) {
    if (!method?.phone_number) return
    if (method.id !== selectedMethod?.id) {
      setValues((current) => ({ ...current, payment_method_id: String(method.id) }))
      setSubmitError('')
      setRequestKey(newKey())
    }
    try {
      await navigator.clipboard.writeText(method.phone_number)
    } catch {
      const input = document.createElement('textarea')
      input.value = method.phone_number
      input.style.position = 'fixed'
      input.style.opacity = '0'
      document.body.appendChild(input)
      input.select()
      document.execCommand('copy')
      input.remove()
    }
    setCopiedMethodId(method.id)
    window.setTimeout(() => setCopiedMethodId(null), 1800)
  }

  async function handleSubmit(event) {
    event.preventDefault()
    setSubmitError('')
    if (!slip) { setSubmitError(t('Upload your payment slip.')); return }
    if (!selectedMethod || (status === 'authenticated' && !selectedMethod.available)) {
      setSubmitError(t('Selected payment method account details are unavailable. Choose another method or try again later.'))
      return
    }
    const donationValues = { ...values, payment_method_id: String(selectedMethod.id), language }
    setSubmitting(true)
    try {
      if (status !== 'authenticated') {
        await saveDonationDraft(donationValues, slip, requestKey)
        navigate('/login', {
          state: {
            from: { pathname: '/donate' },
            donation: { donor_name: values.donor_name, email: values.email },
          },
        })
        return
      }
      await submitDonation({ ...donationValues, donor_name: donorNameValue, email: emailValue, amount: Number(values.amount) }, slip, requestKey)
      await clearDonationDraft().catch(() => {})
      window.dispatchEvent(new Event('notifications:refresh'))
      setSubmitted(true)
    } catch (error) {
      setSubmitError(error.message || t('Unable to submit your donation. Please try again.'))
      if (error.status === 409) setRequestKey(newKey())
    } finally { setSubmitting(false) }
  }

  function startAnotherDonation() {
    setSubmitted(false)
    setValues({ donor_name: user?.name || '', email: user?.email || '', phone: '', amount: '', message: '', payment_method_id: '' })
    setSlip(null)
    setPreview('')
    if (fileInput.current) fileInput.current.value = ''
    setRequestKey(newKey())
  }

  return (
    <PageLayout title="Donate" breadcrumbItems={['Donate']}>
      <div className="bg-[#f8f7f2] py-8 lg:py-12">
        <div className="site-content-width grid gap-6 lg:grid-cols-[1fr_1.08fr] lg:gap-8">
          <section className="space-y-4">
            <div className="rounded-xl border border-gray-200 bg-white p-5">
              <h2 className="font-semibold text-gray-900">{t('Payment methods')}</h2>
              <div className="my-4 border-t border-gray-100" />
              {paymentMethods ? paymentMethods.length ? <div className="space-y-3">{paymentMethods.map((method) => (
                <article key={method.id} className={`flex items-center gap-2 rounded-xl border p-3 transition ${method.id === selectedMethod?.id ? 'border-green-700 bg-green-50/50' : 'border-gray-200 hover:border-gray-300'}`}>
                  <label className="flex min-w-0 flex-1 cursor-pointer items-center gap-3">
                    <input required type="radio" name="payment_method_id" value={method.id} checked={method.id === selectedMethod?.id} onChange={setField} className="accent-green-800" />
                    <PaymentMethodLogo label={method.name} text={method.logo_text} color={method.logo_color} logoUrl={method.logo_url} />
                    <span className="min-w-0 flex-1">
                      <span className="block truncate text-sm font-semibold text-gray-900">{method.account_name || method.name}{method.phone_number ? `: ${method.phone_number}` : ''}</span>
                      <span className="mt-0.5 block text-xs text-gray-500">{method.name}</span>
                      {!method.available && <span className="mt-1 block text-xs text-gray-500">{t('Account details are not available yet.')}</span>}
                      {copiedMethodId === method.id && <span role="status" className="mt-1 block text-xs text-green-800">{t('Account number copied')}</span>}
                    </span>
                  </label>
                  {method.phone_number && <button type="button" onClick={() => copyNumber(method)} className="rounded-lg p-2 text-[#164d37] hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-green-700" aria-label={copiedMethodId === method.id ? t('Account number copied') : t('Copy payment account number')} title={t('Copy payment account number')}>
                    {copiedMethodId === method.id ? <svg aria-hidden="true" className="h-5 w-5" viewBox="0 0 20 20" fill="none"><path d="m4 10 4 4 8-8" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round" /></svg> : <svg aria-hidden="true" className="h-5 w-5" viewBox="0 0 20 20" fill="none"><rect x="7" y="6" width="9" height="11" rx="1.5" stroke="currentColor" strokeWidth="1.5" /><path d="M13 6V4.5A1.5 1.5 0 0 0 11.5 3h-7A1.5 1.5 0 0 0 3 4.5v9A1.5 1.5 0 0 0 4.5 15H7" stroke="currentColor" strokeWidth="1.5" /></svg>}
                  </button>}
                </article>
              ))}<p className="text-sm text-gray-500">{t('Choose a payment method, transfer your donation, and upload your payment slip.')}</p></div> : <p className="text-sm text-gray-500">{t('No active payment methods are available yet.')}</p> : <p role={paymentMethodsError ? 'alert' : 'status'} className="text-sm text-gray-500">{paymentMethodsError || t('Loading payment methods…')}</p>}
            </div>
          </section>

          <section className="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-7">
            <h2 className="mb-5 text-2xl font-semibold text-[#164d37]">{t('Donation details')}</h2>
            <form className="space-y-4" onSubmit={handleSubmit}>
              <label className="block text-sm text-gray-600">{t('Donor name')}<input required name="donor_name" autoComplete="name" maxLength="255" value={donorNameValue} onChange={setField} placeholder={t('Full name')} className="mt-2 block w-full rounded-full border border-gray-200 px-4 py-3 text-gray-900 outline-none focus:border-green-700 focus:ring-2 focus:ring-green-100" /></label>
              <label className="block text-sm text-gray-600">{t('Email address')}{status === 'authenticated' && <span className="ml-2 text-xs text-gray-500">{t('Account email')}</span>}<input required type="email" name="email" autoComplete="email" maxLength="255" readOnly={status === 'authenticated'} value={emailValue} onChange={setField} placeholder={t('Email address')} className={`mt-2 block w-full rounded-full border border-gray-200 px-4 py-3 text-gray-900 outline-none focus:border-green-700 focus:ring-2 focus:ring-green-100 ${status === 'authenticated' ? 'cursor-not-allowed bg-gray-50' : ''}`} /></label>
              <label className="block text-sm text-gray-600">{t('Phone number (optional)')}<input type="tel" name="phone" autoComplete="tel" inputMode="tel" maxLength="32" pattern="\+?[0-9][0-9 ()-]{5,30}" value={values.phone} onChange={setPhoneField} placeholder={t('Phone number (optional)')} className="mt-2 block w-full rounded-full border border-gray-200 px-4 py-3 text-gray-900 outline-none focus:border-green-700 focus:ring-2 focus:ring-green-100" /></label>
              <label className="block text-sm text-gray-600">{t('Donation amount (MMK)')}<input required type="number" name="amount" min="1" step="1" value={values.amount} onChange={setField} className="mt-2 block w-full rounded-full border border-gray-200 px-4 py-3 text-gray-900 outline-none focus:border-green-700 focus:ring-2 focus:ring-green-100" /></label>
              <label className="block text-sm text-gray-600">{t('Donation message (optional)')}<textarea name="message" maxLength="2000" rows="3" value={values.message} onChange={setField} placeholder={t('Your message')} className="mt-2 block w-full resize-y rounded-xl border border-gray-200 px-4 py-3 text-gray-900 outline-none focus:border-green-700 focus:ring-2 focus:ring-green-100" /></label>
              <div><label className="block text-sm text-gray-600" htmlFor="payment-slip">{t('Payment slip')}</label><input ref={fileInput} id="payment-slip" type="file" accept="image/jpeg,image/png,.jpg,.jpeg,.png" onChange={chooseSlip} className="sr-only" /><button type="button" onClick={() => fileInput.current?.click()} className="mt-2 flex min-h-28 w-full flex-col items-center justify-center rounded-xl border border-dashed border-[#a8bda9] px-4 py-3 text-center hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-green-700">{preview ? <img className="mb-2 max-h-40 rounded-lg object-contain" src={preview} alt={t('Payment slip preview')} /> : <span className="text-2xl text-[#164d37]" aria-hidden="true">⇧</span>}<span className="font-medium text-gray-900">{slip?.name || t('Upload payment slip')}</span><span className="mt-1 text-xs text-gray-500">{t('JPG or PNG · up to 5 MB')}</span></button></div>
              {submitError && <p role="alert" className="rounded-lg bg-red-50 p-3 text-sm text-red-700">{submitError}</p>}
              {!draftReady && <p role="status" className="text-sm text-gray-500">{t('Restoring your saved donation…')}</p>}
              {status === 'authenticated' && selectedMethod && !selectedMethod.available && <p role="status" className="text-sm text-gray-500">{t('Selected payment method account details are unavailable. Choose another method or try again later.')}</p>}
              <button type="submit" disabled={submitting || !paymentMethods || paymentMethods.length === 0 || !selectedMethod || !draftReady || status === 'loading' || (status === 'authenticated' && !selectedMethod.available)} className="w-full rounded-xl bg-[#164d37] px-5 py-3.5 font-medium text-white transition hover:bg-[#103d2b] disabled:cursor-not-allowed disabled:opacity-60">{submitting ? t('Submitting…') : t('Submit donation')}</button>
              <p className="text-sm text-gray-500">{t('Your certificate will be emailed after verification.')}</p>
            </form>
          </section>
        </div>
      </div>
      {submitted && <div className="fixed inset-0 z-[100] grid place-items-center bg-black/50 p-4" role="presentation"><section role="dialog" aria-modal="true" aria-labelledby="donation-success-title" className="w-full max-w-xl rounded-3xl bg-white p-7 text-center shadow-2xl sm:p-10"><img className="mx-auto h-24 w-24 object-contain" src="/images/dhammaschoollogo.png" alt={t('Dhamma School Foundation Logo')} /><h2 id="donation-success-title" className={`mt-5 text-3xl font-semibold text-[#164d37] sm:text-4xl ${language === 'my' ? 'leading-[1.5]' : 'leading-normal'}`}>{t('Donation Submitted Successfully!')}</h2><button type="button" onClick={startAnotherDonation} className="mt-7 rounded-xl bg-[#164d37] px-8 py-3 font-medium text-white hover:bg-[#103d2b]">{t('Close')}</button></section></div>}
    </PageLayout>
  )
}
