import { useLanguage } from "../../i18n/useLanguage.js";

const AboutSection = () => {
  const { language, t } = useLanguage();

  return (
    <section className="mx-auto p-5 md:px-25 lg:px-52 py-20">
      <header className="mb-10 text-center">
        <p className={`mb-3 text-sm font-bold tracking-[0.2em] text-amber-700`}>
          ဓမ္မစကူးလ်ဖောင်ဒေးရှင်း
        </p>
        <h1 className="text-4xl font-bold text-green-900 sm:text-5xl font-myanmar leading-18">
          ပညာပြည့်ဝ နှလုံးလှဖို့ ဓမ္မအမွေ ဖြန့်ဝေစို့
        </h1>
        <div className="mx-auto mt-5 flex items-center justify-center gap-3">
          <span className="h-[1.5px] w-12 bg-amber-500/60" />

          <svg
            aria-hidden="true"
            viewBox="0 0 120 90"
            width="120"
            height="90"
            className="size-12 shrink-0"
          >
            <defs>
              <path
                id="about-leaf-shape"
                d="M60 8 C71 26 73 47 60 68 C47 47 49 26 60 8Z"
              />
            </defs>

            <g fill="#F59E0B">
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
              stroke="#F59E0B"
              strokeWidth="2.5"
              strokeLinecap="round"
              opacity=".6"
            />
          </svg>

          <span className="h-[1.5px] w-12 bg-amber-500/60" />
        </div>
        {/* <p className="mx-auto mt-5 max-w-3xl text-lg italic leading-8 text-white sm:text-2xl font-myanmar [-webkit-text-stroke:3px_green] [paint-order:stroke_fill]">
                    Dhamma School Foundation
                </p> */}
      </header>


      <div className="grid grid-cols-1 items-stretch gap-12 mt-15 md:grid-cols-2">

        {/* Vision Card */}
        <article className="group relative mt-8 flex h-full flex-col rounded-2xl border border-green-900/15 bg-white px-8 pb-9 pt-10 shadow-[0_15px_45px_rgba(20,83,45,0.08)] transition-all duration-300 hover:-translate-y-1 hover:border-amber-500/40 hover:shadow-[0_20px_55px_rgba(20,83,45,0.13)] sm:px-10">

          {/* Top Icon */}
          <div className="absolute -top-8 left-7 flex size-16 items-center justify-center rounded-full border-[3px] border-white bg-green-800 text-white shadow-md ring-1 ring-green-800/20 transition-colors duration-300 group-hover:bg-green-700">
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

          {/* Title */}
          <h2 className={`mb-5 font-serif text-3xl font-bold text-green-900 ${language === "my" ? "font-myanmar" : ""}`}>
            {t("Vision")}
          </h2>

          {/* Gold Accent */}
          <div className="mb-6 flex items-center gap-2">
            <span className="h-1 w-10 rounded-full bg-amber-500" />
            {/* <span className="size-1.5 rounded-full bg-amber-400" /> */}
          </div>

          <p className="mb-4 text-xl font-bold leading-9 font-myanmar text-green-800">
            ဓမ္မစကူးလ်ဖောင်ဒေးရှင်း၏ အဓိကရည်မှန်းချက်မှာ -
          </p>

          <p className="text-[17px] leading-9 text-slate-700">
            ဗုဒ္ဓသာသနာတော်နှင့် နိုင်ငံတော်အတွက် သားကောင်းရတနာ၊ သမီးကောင်းရတနာများ ပေါ်ထွန်းလာပြီး ငြိမ်းချမ်းသာယာသော လူ့အဖွဲ့အစည်းတစ်ရပ် ဖြစ်ပေါ်လာရန် ဖြစ်ပါသည်။
          </p>

          {/* Bottom Accent */}
          <div className="mt-auto pt-8">
            <div className="h-px w-full bg-gradient-to-r from-transparent via-amber-500/40 to-transparent" />
          </div>

        </article>


        {/* Mission Card */}
        <article className="group relative mt-8 flex h-full flex-col rounded-2xl border border-green-900/15 bg-white px-8 pb-9 pt-10 shadow-[0_15px_45px_rgba(20,83,45,0.08)] transition-all duration-300 hover:-translate-y-1 hover:border-amber-500/40 hover:shadow-[0_20px_55px_rgba(20,83,45,0.13)] sm:px-10">

          {/* Top Icon */}
          <div className="absolute -top-8 left-7 flex size-16 items-center justify-center rounded-full border-[3px] border-white bg-green-800 text-white shadow-md ring-1 ring-green-800/20 transition-colors duration-300 group-hover:bg-green-700">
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

          {/* Title */}
          <h2 className={`mb-5 font-serif text-3xl font-bold text-green-900 ${language === "my" ? "font-myanmar" : ""}`}>
            {t("Mission")}
          </h2>

          {/* Gold Accent */}
          <div className="mb-6 flex items-center gap-2">
            <span className="h-1 w-10 rounded-full bg-amber-500" />
            {/* <span className="size-1.5 rounded-full bg-amber-400" /> */}
          </div>

          {/* Mission List */}
          <ul className="space-y-3 text-[16px] leading-6 text-slate-700">

            <li className="flex items-start gap-3">
              <span className="mt-[15px] size-2 shrink-0 rounded-full bg-amber-500" />
              <span>
                ခေတ်မီသင်ကြားရေးနည်းစနစ်များ ပါဝင်သည့် အတန်းစဉ်အလိုက် ပြဌာန်းထားသော သင်ရိုး ညွှန်းတမ်းများဖြင့်သင်ကြားပေးသည့် ဓမ္မစကူးလ်ကျောင်းများ မြန်မာနိုင်ငံအနှံ့ ပေါ်ပေါက်လာပြီး မျိုးဆက်သစ်လူငယ်များ ဗုဒ္ဓတရားတော်များကို အခြေခံမှစ၍ လေ့လာသင်ကြားနိုင်ရန်၊
              </span>
            </li>

            <li className="flex items-start gap-3">
              <span className="mt-[15px] size-2 shrink-0 rounded-full bg-amber-500" />
              <span>
                မိရိုးဖလာဗုဒ္ဓဘာသာဝင်မှ ဗုဒ္ဓတရားတော်များကို လက်တွေ့ဘဝတွင် အသုံးချနိုင်သော အဆင့်မြင့် ဗုဒ္ဓဘာသာဝင်များဖြစ်လာရန်၊
              </span>
            </li>

            <li className="flex items-start gap-3">
              <span className="mt-[15px] size-2 shrink-0 rounded-full bg-amber-500" />
              <span>
                ဆရာနှင့်ဒကာ ညီညာစွာ လက်တွဲ၍ သာသနာပြုလုပ်ငန်းများ လုပ်ဆောင်သွားနိုင်ရန် တို့ဖြစ်ပါသည်။
              </span>
            </li>

          </ul>

          {/* Bottom Accent */}
          <div className="mt-auto pt-8">
            <div className="h-px w-full bg-gradient-to-r from-transparent via-amber-500/40 to-transparent" />
          </div>

        </article>

      </div>

    </section>
  );
};

export default AboutSection;
