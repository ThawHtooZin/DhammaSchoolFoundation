import { useEffect, useRef } from 'react'

function InlineInput({ label, value, onChange, className = 'w-36' }) {
  return (
    <input
      aria-label={label}
      className={`mx-1 inline-block max-w-full border-0 border-b border-dotted border-gray-700 bg-transparent px-1 py-0.5 text-center text-base outline-none focus:border-green-700 focus:ring-0 ${className}`}
      value={value}
      onChange={(event) => onChange(event.target.value)}
    />
  )
}

function DetailLine({ label, value, onChange, error, children }) {
  return (
    <div className="grid grid-cols-[minmax(0,1fr)_8.5rem] items-center gap-3 sm:grid-cols-[minmax(0,1fr)_10rem]">
      <div className="min-w-0">
        {children || (
          <input
            aria-label={label}
            className="w-full border-0 border-b border-dotted border-gray-700 bg-transparent px-1 py-1 text-base outline-none focus:border-green-700 focus:ring-0"
            value={value}
            onChange={(event) => onChange(event.target.value)}
          />
        )}
        {error && <p className="mt-1 text-sm text-red-700" role="alert">{error}</p>}
      </div>
      <span className="text-right text-base">{label}</span>
    </div>
  )
}

export default function SchoolRegisterForm({ draft, errors, submitError = '', onChange, onSignatureChange, onContinue }) {
  const signatureImageRef = useRef(null)

  useEffect(() => {
    if (!draft.signatureFile || !signatureImageRef.current) return undefined
    const preview = URL.createObjectURL(draft.signatureFile)
    signatureImageRef.current.src = preview
    return () => URL.revokeObjectURL(preview)
  }, [draft.signatureFile])

  function change(field) {
    return (value) => onChange(field, value)
  }

  return (
    <form onSubmit={onContinue} className="mx-auto max-w-5xl bg-white px-5 py-8 text-gray-950 sm:px-10 sm:py-12 lg:px-16">
      <div className="mx-auto max-w-4xl">
        <div className="space-y-5 text-[1.05rem] leading-[2.15] sm:text-lg">
          {submitError && <p className="rounded border border-red-200 bg-red-50 p-3 text-sm leading-relaxed text-red-800" role="alert">{submitError}</p>}
          <p>သို့</p>
          <p className="font-semibold">မေတ္တာကျောင်း မှတ်ပုံတင်လျှောက်လွှာ (ပုံစံ)</p>
          <p>သဒ္ဓါတရားနှင့် အသိပညာတိုးပွားစေရန်</p>
          <p>ဓမ္မပညာရေးအောင်မြင်စွာ သင်ကြားနိုင်ရန်</p>

          <div className="flex justify-end py-5">
            <label className="flex items-center gap-2 whitespace-nowrap">
              <span>နေ့စွဲ</span>
              <input
                aria-label="နေ့စွဲ"
                type="date"
                value={draft.applicationDate}
                onChange={(event) => onChange('applicationDate', event.target.value)}
                className="w-40 border-0 border-b border-dotted border-gray-700 bg-transparent px-1 py-1 text-base focus:border-green-700 focus:ring-0"
              />
            </label>
          </div>

          <p>အကြောင်းအရာ ။ ။ 2026 - 2027 ပညာသင်နှစ်တွင် မှတ်ပုံတင်ထားသော မေတ္တာကျောင်းများ စာရင်း</p>
          <p>
            အထက်ပါအကြောင်းအရာနှင့်ပတ်သက်၍
            <InlineInput label="ကျောင်းအမည်" value={draft.schoolName} onChange={change('schoolName')} className="w-40 sm:w-56" />
            ကျောင်းသည်
          </p>
          {errors.schoolName && <p className="-mt-4 text-sm text-red-700" role="alert">ကျောင်းအမည် — {errors.schoolName}</p>}
          <p>
            <InlineInput label="ကျေးရွာ" value={draft.village} onChange={change('village')} className="w-36 sm:w-48" />
            ကျေးရွာ၊
            <InlineInput label="မြို့နယ်" value={draft.township} onChange={change('township')} className="w-36 sm:w-48" />
            မြို့နယ်၊
            <InlineInput label="တိုင်း၊ ပြည်နယ်" value={draft.stateRegion} onChange={change('stateRegion')} className="w-36 sm:w-48" />
            တိုင်း/ပြည်နယ်
          </p>
          {['village', 'township', 'stateRegion'].some((field) => errors[field]) && <p className="-mt-4 text-sm text-red-700" role="alert">ရွာ၊ မြို့နယ်နှင့် တိုင်း/ပြည်နယ် အချက်အလက်များကို စစ်ဆေးပါ။</p>}
          <p>
            <InlineInput label="တည်ထောင်သည့် ခုနှစ်" value={draft.establishedYear} onChange={change('establishedYear')} className="w-24" />
            ခုနှစ်မှ စတင်၍ အတန်း
            <InlineInput label="အတန်းအရေအတွက်" value={draft.classCount} onChange={change('classCount')} className="w-16" />
            တန်း၊ ကျောင်းသား / ကျောင်းသူ စုစုပေါင်း
            <InlineInput label="ကျောင်းသား၊ ကျောင်းသူ စုစုပေါင်းဦးရေ" value={draft.studentCount} onChange={change('studentCount')} className="w-20" />
            ဦးရှိ၍ ဖွင့်လှစ်ထားသော
          </p>
          {['establishedYear', 'classCount', 'studentCount'].some((field) => errors[field]) && <p className="-mt-4 text-sm text-red-700" role="alert">ကျောင်းစတင်သည့်နှစ်၊ အတန်းအရေအတွက်နှင့် စုစုပေါင်းဦးရေကို စစ်ဆေးပါ။</p>}
          <p>မေတ္တာကျောင်း ဖြစ်ပါသည်။</p>
        </div>

        <section className="mt-16 ml-auto w-full max-w-xl space-y-4" aria-label="ကျောင်းတာဝန်ခံ အချက်အလက်">
          <DetailLine label="ကျောင်းတာဝန်ခံ ရာထူး" value={draft.signatoryRole} onChange={change('signatoryRole')} />
          <DetailLine label="လက်မှတ်" error={errors.signatureFile}>
            <div className="flex min-w-0 items-center gap-3">
              {draft.signatureFile && <img ref={signatureImageRef} alt="လက်မှတ်ပုံ" className="h-12 w-24 shrink-0 rounded border border-gray-200 object-contain" />}
              <label className="min-w-0 cursor-pointer rounded border border-gray-300 px-3 py-2 text-sm text-green-900 hover:bg-green-50">
                ပုံရွေးရန်
                <input aria-label="လက်မှတ်ပုံရွေးရန်" type="file" accept="image/png,image/jpeg,image/webp" onChange={(event) => onSignatureChange(event.target.files?.[0] || null)} className="sr-only" />
              </label>
            </div>
          </DetailLine>
          <DetailLine label="အမည်" value={draft.signatoryName} onChange={change('signatoryName')} error={errors.signatoryName} />
          <DetailLine label="လိပ်စာ" value={draft.schoolAddress} onChange={change('schoolAddress')} error={errors.schoolAddress} />
          <DetailLine label="ဖုန်းနံပါတ်" value={draft.phone} onChange={change('phone')} error={errors.phone} />
        </section>

        {errors.applicationDate && <p className="mt-4 text-right text-sm text-red-700" role="alert">နေ့စွဲ — {errors.applicationDate}</p>}
        <div className="mt-12 flex justify-end">
          <button type="submit" className="rounded-md bg-[#126B36] px-6 py-3 text-center font-semibold text-white shadow-sm transition hover:bg-green-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-800">
            ကျောင်းမှတ်ပုံတင်ရန်
          </button>
        </div>
      </div>
    </form>
  )
}
