import { useLanguage } from "../i18n/useLanguage.js";

const Banner = ({ bannerText, breadcrumbItems = [], tone }) => {
  const { language, t } = useLanguage();
  const breadcrumbs = ["Home", ...breadcrumbItems];
  const displayText = language === "my" ? t(bannerText) : bannerText;
  const solid = tone === "solid";
  const useMyanmarFont = solid && language === "my";
  return (
    <div
      className={`relative isolate flex h-[140px] items-center overflow-hidden border-b-2 border-[var(--banner-gold)] px-2 py-5 text-white md:px-10 lg:px-42 xl:px-52 ${
        solid
          ? "justify-center bg-green-700 text-center [--banner-gold:var(--color-yellow-500)]"
          : "bg-gradient-to-r from-[#0b3f2a] via-[#145b3b] to-[#1d7049] [--banner-gold:#d6b66e]"
      }`}
    >
      <svg
        aria-hidden="true"
        focusable="false"
        viewBox="0 0 120 90"
        className={`pointer-events-none absolute -right-20 top-1/2 h-64 w-64 -translate-y-1/2 scale-[0.6] text-white opacity-[0.20] sm:-right-12 sm:h-80 sm:w-80 lg:right-8 lg:h-96 lg:w-96 ${solid ? "hidden" : ""}`}
      >
        <defs>
          <path id="banner-leaf-shape" d="M60 8 C71 26 73 47 60 68 C47 47 49 26 60 8Z" />
        </defs>
        <g fill="currentColor">
          <g opacity=".45">
            <use href="#banner-leaf-shape" transform="rotate(-62 60 68)" />
            <use href="#banner-leaf-shape" transform="rotate(62 60 68)" />
          </g>
          <g opacity=".7">
            <use href="#banner-leaf-shape" transform="rotate(-32 60 68)" />
            <use href="#banner-leaf-shape" transform="rotate(32 60 68)" />
          </g>
          <use href="#banner-leaf-shape" />
          <ellipse cx="60" cy="80" rx="28" ry="3" opacity=".15" />
        </g>
        <path
          d="M22 72 Q60 86 98 72"
          fill="none"
          stroke="currentColor"
          strokeWidth="2.5"
          strokeLinecap="round"
          opacity=".6"
        />
      </svg>

      <div className="relative z-10 w-full max-w-5xl">
        <nav
          aria-label="Breadcrumb"
          className={`mb-2 text-xs font-medium sm:text-sm ${solid ? "text-white" : "text-emerald-100/80"} ${useMyanmarFont ? "font-myanmar tracking-normal" : "tracking-wide"}`}
        >
          <ol className={`flex items-center gap-2 ${solid ? "justify-center" : ""}`}>
            {breadcrumbs.map((item, index) => (
              <li key={`${item}-${index}`} className="flex items-center gap-2">
                {index > 0 && <span aria-hidden="true" className="text-[var(--banner-gold)]">›</span>}
                {index === 0 ? (
                  <a href="/" className="transition-colors hover:text-white">{t(item)}</a>
                ) : (
                  <span aria-current={index === breadcrumbs.length - 1 ? "page" : undefined}>
                    {t(item)}
                  </span>
                )}
              </li>
            ))}
          </ol>
        </nav>
        <h1 className={`text-3xl font-semibold sm:text-4xl lg:text-5xl ${useMyanmarFont ? "font-myanmar leading-snug tracking-normal" : "font-eng leading-tight tracking-wide"}`}>
          {displayText}
        </h1>
        <div aria-hidden="true" className={`my-2 h-0.5 w-14 rounded-full bg-[var(--banner-gold)] ${solid ? "mx-auto" : ""}`} />
      </div>
    </div>
  );
};

export default Banner;
