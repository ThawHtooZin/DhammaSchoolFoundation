import { useLanguage } from "../../i18n/LanguageContext.jsx";

const AboutSection = () => {
  const { language, t } = useLanguage();

  return (
    <section className="mx-auto p-5 md:px-25 lg:px-52 py-20">
      <header className="mb-10 text-center">
        <h1 className="text-4xl font-bold text-green-900 sm:text-5xl font-myanmar leading-18">
          ပညာပြည့်ဝ နှလုံးလှဖို့ ဓမ္မအမွေ ဖြန့်ဝေစို့
        </h1>
        <svg
          aria-hidden="true"
          viewBox="0 0 120 90"
          width="120"
          height="90"
          className="mx-auto mt-6 size-12 text-slate-500"
        >
          <defs>
            <path
              id="about-leaf-shape"
              d="M60 8 C71 26 73 47 60 68 C47 47 49 26 60 8Z"
            />
          </defs>
          <g fill="#1F2A44">
            <g opacity=".45">
              <use href="#about-leaf-shape" transform="rotate(-62 60 68)" />
              <use href="#about-leaf-shape" transform="rotate(62 60 68)" />
            </g>
            <g opacity=".7">
              <use href="#about-leaf-shape" transform="rotate(-32 60 68)" />
              <use href="#about-leaf-shape" transform="rotate(32 60 68)" />
            </g>
            <use href="#about-leaf-shape" />
            <ellipse cx="60" cy="80" rx="28" ry="3" opacity=".15" />
          </g>
          <path
            d="M22 72 Q60 86 98 72"
            fill="none"
            stroke="#1F2A44"
            strokeWidth="2.5"
            strokeLinecap="round"
            opacity=".6"
          />
        </svg>
        {/* <p className="mx-auto mt-5 max-w-3xl text-lg italic leading-8 text-white sm:text-2xl font-myanmar [-webkit-text-stroke:3px_green] [paint-order:stroke_fill]">
                    Dhamma School Foundation
                </p> */}
      </header>

      <div className="grid grid-cols-1 md:grid-cols-2 gap-12 mt-15">
        <article className="relative rounded-xl border border-green-900/15 bg-white/90 px-8 pb-8 pt-10 sm:px-10 shadow-lg">
          <div className="absolute -top-8 left-7 flex size-16 items-center justify-center rounded-full border-2 border-green-800 bg-green-700 text-white ring-4 ring-green-200">
            <svg
              aria-hidden="true"
              viewBox="0 0 24 24"
              fill="none"
              className="size-8"
            >
              <path
                d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"
                stroke="currentColor"
                strokeWidth="1.8"
                strokeLinejoin="round"
              />
              <circle
                cx="12"
                cy="12"
                r="2.7"
                stroke="currentColor"
                strokeWidth="1.8"
              />
            </svg>
          </div>
          <h2
            className={`mb-5 font-serif text-3xl font-bold text-green-900 ${language === "my" ? "font-myanmar" : ""}`}
          >
            {t("Vision")}
          </h2>
          <p className="mb-4 text-lg font-medium text-green-800">
            Lorem ipsum dolor sit amet consectetur adipisicing elit.
            Necessitatibus, quam.
          </p>
          <p className="leading-relaxed text-slate-700">
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Nobis
            officia autem aut, quod a adipisci voluptas recusandae in quasi.
            Omnis rem quod, alias aut ut itaque excepturi, explicabo tempore
            magni ratione quis, distinctio accusantium esse accusamus dolorum
            totam magnam illum in quasi! Distinctio tempore nihil voluptatibus
            expedita dolorum laborum explicabo!
          </p>
        </article>
        <article className="relative rounded-xl border border-green-900/15 bg-white/90 px-8 pb-8 pt-10 sm:px-10 shadow-lg">
          <div className="absolute -top-8 left-7 flex size-16 items-center justify-center rounded-full border-2 border-green-800 bg-green-700 text-white ring-4 ring-green-200">
            <svg
              aria-hidden="true"
              viewBox="0 0 24 24"
              fill="none"
              className="size-8"
            >
              <path
                d="M12 19c-4.1 0-7.5-2.6-8.5-6.2 2.4.3 4.2 1.1 5.5 2.5-.8-2.8-.2-5.8 3-9.3 3.2 3.5 3.8 6.5 3 9.3 1.3-1.4 3.1-2.2 5.5-2.5C19.5 16.4 16.1 19 12 19Z"
                fill="currentColor"
              />
              <path
                d="M12 19v2"
                stroke="currentColor"
                strokeWidth="1.8"
                strokeLinecap="round"
              />
            </svg>
          </div>
          <h2
            className={`mb-5 font-serif text-3xl font-bold text-green-900 ${language === "my" ? "font-myanmar" : ""}`}
          >
            {t("Mission")}
          </h2>
          <p className="mb-4 text-lg font-medium text-green-800">
            Lorem ipsum dolor sit amet consectetur adipisicing elit.
            Necessitatibus, quam.
          </p>
          <p className="leading-relaxed text-slate-700">
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Nobis
            officia autem aut, quod a adipisci voluptas recusandae in quasi.
            Omnis rem quod, alias aut ut itaque excepturi, explicabo tempore
            magni ratione quis, distinctio accusantium esse accusamus dolorum
            totam magnam illum in quasi! Distinctio tempore nihil voluptatibus
            expedita dolorum laborum explicabo!
          </p>
        </article>
      </div>
    </section>
  );
};

export default AboutSection;
