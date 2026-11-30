import { useLanguage } from "../i18n/LanguageContext.jsx";

const Banner = ({ bannerText, breadcrumbItems = [], burmeseText }) => {
  const { language, t } = useLanguage();
  const breadcrumbs = ["Home", ...breadcrumbItems];
  const displayText = language === "my" ? t(bannerText) : bannerText;

  return (
    <div
      className="relative isolate flex h-[220px] items-center overflow-hidden border-b-2 border-[#d6b66e] bg-gradient-to-r from-[#0b3f2a] via-[#145b3b] to-[#1d7049] px-5 text-white sm:px-8 lg:px-16"
    >
      <svg
        aria-hidden="true"
        focusable="false"
        viewBox="0 0 120 90"
        className="pointer-events-none absolute -right-20 top-1/2 h-64 w-64 -translate-y-1/2 scale-[0.8] text-white opacity-[0.08] sm:-right-12 sm:h-80 sm:w-80 lg:right-8 lg:h-96 lg:w-96"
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
        <nav aria-label="Breadcrumb" className="mb-2 text-xs font-medium tracking-wide text-emerald-100/80 sm:text-sm">
          <ol className="flex items-center gap-2">
            {breadcrumbs.map((item, index) => (
              <li key={`${item}-${index}`} className="flex items-center gap-2">
                {index > 0 && <span aria-hidden="true" className="text-[#d6b66e]">›</span>}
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
        <h1 className="font-eng text-3xl font-semibold leading-tight tracking-wide sm:text-4xl lg:text-5xl">
          {displayText}
        </h1>
        <div aria-hidden="true" className="my-2 h-0.5 w-14 rounded-full bg-[#d6b66e]" />
        {burmeseText && (
          <p lang="my" className="font-myanmar text-sm text-emerald-50/90 sm:text-base">
            {burmeseText}
          </p>
        )}
      </div>
    </div>
  );
};

export default Banner;