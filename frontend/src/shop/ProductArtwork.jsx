export default function ProductArtwork({ category, variant, compact = false }) {
  const isTowel = category === 'Towels'

  return (
    <div
      className={`flex ${
        compact ? 'aspect-square' : 'aspect-[4/3]'
      } items-center justify-center overflow-hidden rounded-xl bg-gradient-to-br from-green-50 via-white to-amber-50`}
    >
      {isTowel ? (
        <svg
          aria-hidden="true"
          className={compact ? 'h-12 w-12' : 'h-36 w-36'}
          viewBox="0 0 160 120"
        >
          <rect x="36" y="16" width="88" height="88" rx="8" fill="#ecf1e8" />
          <rect x="42" y="22" width="76" height="76" rx="5" fill="#2f6b4f" />
          <path d="M47 36h66M47 45h66M47 75h66M47 84h66" stroke="#d6b66e" strokeWidth="2" opacity=".8" />
          <path d="M48 53h64M48 61h64" stroke="#ffffff" strokeWidth="1.5" opacity=".35" />
        </svg>
      ) : (
        <svg
          aria-hidden="true"
          className={compact ? 'h-12 w-12' : 'h-36 w-36'}
          viewBox="0 0 160 120"
        >
          <path
            d="m55 20 17-8h16l17 8 20 17-13 18-11-8v57H49V47l-11 8-13-18 20-17 10-0Z"
            fill="#2f6b4f"
          />
          <path d="M69 14c1 10 5 15 11 15s10-5 11-15" fill="none" stroke="#d6b66e" strokeWidth="3" />
          <path d="M61 60h38M61 66h38" stroke="#d6b66e" strokeWidth="2" opacity=".8" />
        </svg>
      )}
      <span className="sr-only">{variant}</span>
    </div>
  )
}
