export default function PaymentMethodLogo({ bank, label, text, color, logoUrl }) {
  if (logoUrl) {
    return <img className="h-12 w-12 shrink-0 rounded-xl border border-gray-100 bg-white object-contain p-1" src={logoUrl} alt={`${label} logo`} />
  }

  if (bank === 'kbzpay') {
    return (
      <svg className="h-12 w-12 shrink-0" viewBox="0 0 48 48" role="img" aria-label={label}>
        <rect width="48" height="48" rx="9" fill="#0754a5" />
        <path d="M8 10h6v12l9-12h7L20 24l10 14h-7l-9-12v12H8z" fill="#fff" />
        <text x="31" y="21" fill="#fff" fontSize="7" fontWeight="700" textAnchor="middle">KBZ</text>
        <text x="35" y="34" fill="#f5c84c" fontSize="8" fontWeight="700" textAnchor="middle">Pay</text>
      </svg>
    )
  }

  if (bank === 'aya_pay') {
    return (
      <svg className="h-12 w-12 shrink-0 rounded-xl border border-gray-100 bg-white" viewBox="0 0 48 48" role="img" aria-label={label}>
        <path d="M24 6c-7 0-13 4-13 10v16c0 6 6 10 13 10s13-4 13-10V16C37 10 31 6 24 6Zm0 8c3 0 5 1 5 3v3l-10 5v-8c0-2 2-3 5-3Zm-5 17 10-5v6c0 2-2 3-5 3s-5-1-5-3v-1Z" fill="#c8102e" />
      </svg>
    )
  }

  return (
    <span
      className="grid h-12 w-12 shrink-0 place-items-center rounded-xl text-xs font-extrabold tracking-tight text-white"
      style={{ backgroundColor: color || '#52665e' }}
      role="img"
      aria-label={label}
    >
      {text || label?.slice(0, 3).toUpperCase()}
    </span>
  )
}
