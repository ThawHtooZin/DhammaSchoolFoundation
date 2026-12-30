import { useEffect, useLayoutEffect, useState } from "react";
import useEmblaCarousel from "embla-carousel-react";
import { useLanguage } from "../../i18n/useLanguage.js";

const testimonials = [
    {
        id: "01",
        image: "/images/testimonials/01.webp",
        name: "ဘဒ္ဒန္တကုမာရာဘိဝံသ",
        role: "ဗန်းမော်ဆရာတော်",
        quote: "သီရိလင်္ကာနိုင်ငံကို ရောက်သွားခဲ့စဉ်က သူတို့နိုင်ငံက ဓမ္မစကူးလ်တွေကို အထူးတလည် စိတ်ဝင်စားမိတယ်။ သီရိလင်္ကာနိုင်ငံက ဓမ္မစကူးလ်တွေလို မြန်မာပြည်မှာလည်း ဓမ္မစကူးလ်များ စနစ်တကျ ဖြစ်ပေါ်လာစေချင်တယ်။ ဖြစ်ပေါ်လာအောင်လည်း ဝိုင်းဝန်းကြိုးစားကြစေချင်ပါတယ်။",
    },
    {
        id: "02",
        image: "/images/testimonials/02.webp",
        name: "ဘဒ္ဒန္တတိလောကာဘိဝံသ",
        role: "ရွာမပရိယတ္တိစာသင်တိုက်",
        quote: "ဗုဒ္ဓဘုရားရှင် တည်ထောင်ခဲ့တဲ့ အလွန်အင်မတန် တန်ကြေးရှိလှတဲ့ သာသနာတော်မြတ်ကြီးကို ကလေးဘဝကနေ စပြီးတော့ သိရှိနားလည်အောင် ဖြန့်ဝေပေးဖို့ဟာ လက်ရှိဘာသာရေး ခေါင်းဆောင်တွေရဲ့ တာဝန်ဖြစ်တယ်။ ဒါကြောင့်မို့ ဓမ္မစကူးလ်တွေကို မဖြစ်မနေ ဖြစ်အောင်လုပ်ဆောင်ကြဖို့ တိုက်တွန်းပါတယ်။",
    },
    {
        id: "03",
        image: "/images/testimonials/03.webp",
        name: "ဘဒ္ဒန္တနာရဒါဘိဝံသ",
        role: "ပါဠိတက္ကသိုလ်ညောင်တုန်းကျောင်းတိုက်",
        quote: "လိမ္မာယဉ်ကျေးပြီး အမျိုးဘာသာကို ချစ်မြတ်နိုးတဲ့ အဖိုးတန် သားသမီးများ ဖြစ်စေချင်တဲ့ မိဘတိုင်း ဓမ္မစကူးလ်ကျောင်းတော်များ ဖြစ်ထွန်းပေါ်ပေါက်ရေး အားပေးသင့်ပါတယ်။",
    },
    {
        id: "04",
        image: "/images/testimonials/04.webp",
        name: "ဘဒ္ဒန္တနာယက",
        role: "ဖောင်တော်ဦးပရဟိတ",
        quote: "ယနေ့ မြန်မာနိုင်ငံမှာ မျိုးဆက်သစ်လူငယ်တွေအတွက် လက်တွေ့ဘဝမှာ ကျင့်သုံးနိုင်မယ့် ဗုဒ္ဓရဲ့ လမ်းညွှန်ချက်တွေကို စနစ်တကျ သင်ကြားပေးတဲ့ ကျောင်းတွေအများကြီး လိုအပ်နေတယ်။ အဲ့ဒီလိုအပ်ချက်က မြန်မာနိုင်ငံမှာ နှစ်ပေါင်းများစွာကတည်းက ကွက်လပ်ကြီး တစ်ခုလို ဖြစ်နေတယ်။ ဓမ္မစကူးလ်ဖောင်ဒေးရှင်းက အဲဒီ ကွက်လပ်ကြီးကို ဖြည့်ဆည်းပေးနိုင်လိမ့်မယ်လို့ ယုံကြည်ထားပါတယ်။",
    },
    {
        id: "05",
        image: "/images/testimonials/05.webp",
        name: "ဘဒ္ဒန္တသာသနဝရ",
        role: "စိန်ရတနာဓမ္မာစရိယစာသင်တိုက်",
        quote: "ဓမ္မစကူးလ်ဆိုတာ ဗုဒ္ဓဘာသာပျိုးခင်းပါ။\nဓမ္မစကူးလ် ကျောင်းသူ/ကျောင်းသားဆိုတာ ဗုဒ္ဓဘာသာပျိုးပင်လေးတွေပါ။",
    },
    {
        id: "07",
        image: "/images/testimonials/07.webp",
        name: "ဘဒ္ဒန္တထေရာသဘ",
        role: "နိုင်ငံတော်ပရိယတ္တိသာသနာ့တက္ကသိုလ်",
        quote: "ဓမ္မစကူးလ်ဖောင်ဒေးရှင်းအနေနဲ့ မြန်မာနိုင်ငံမှာ ဓမ္မစကူးလ်ကျောင်းတွေကို ဗုဒ္ဓဘာသာပညာရေးစနစ်အသွင် ပုံဖော်ကြည့်နေတာမို့ ယုံကြည်ချက်တူညီသူအားလုံး ညီညီညွတ်ညွတ်ဝိုင်းဝန်း အကောင်အထည်ဖော်ကြရမှာပါ။ CCA သင်ကြားရေးစနစ်ကို အခြေပြုပြီး မြန်မာပြည်အနှံ့မှာ စနစ်တကျထွန်းကားစေဖို့ သင်ကြားရေး တာဝန်ယူမည့် ဆရာ ဆရာမများ၊ ပံ့ပိုးကူညီမည့် စေတနာရှင်များ၊ ဒေသခံဆရာတော်များရဲ့ သီးခြားအင်အားစုများဟာ ဟန်ချက်ညီညီနဲ့ စဉ်ဆက်မပြတ် ပေါင်းစည်းလုပ်ဆောင်ရင် အောင်မြင်မှာပါ။",
    },
    {
        id: "08",
        image: "/images/testimonials/08.webp",
        name: "ဒေါက်တာဘဒ္ဒန္တဉာဏိန္ဒ",
        role: "ဓမ္မစကူးလ်ဖောင်ဒေးရှင်း",
        quote: "ဓမ္မစကူးလ်ဖောင်ဒေးရှင်းရဲ့ သင်ရိုးညွှန်းတမ်းမှာပါတဲ့ ဗုဒ္ဓဘာသာသင်ခန်းစာတွေဟာ လူငယ်တွေကို ဘာသာရေးအချက်အလက်တွေ သင်ပေးရုံ (Message)၊ အသိပညာ ဗဟုသုတတွေပေးရုံ (Klowledge)၊ သဘောပေါက်နားလည်လာရုံ (Understanding) တင်မကပဲ ဘဝမှာ လက်တွေ့ကျင့်သုံးလာနိုင်တဲ့အဆင့် (Practice) ထိရောက်အောင် ပညာရှင်တွေနဲ့ ပူးပေါင်းတိုင်ပင်ပြီး ရေးဆွဲထားတဲ့ ဗုဒ္ဓဘာသာစာရိတ္တပညာရေးစနစ်တစ်ခု (Buddhist Ethical Education) ဖြစ်ပါတယ်။",
    },
    {
        id: "09",
        image: "/images/testimonials/09.webp",
        name: "ဒေါက်တာဉာဏဝံသ",
        role: "ဓမ္မစကူးလ်ဖောင်ဒေးရှင်း",
        quote: "ကလေးများရဲ့ စိတ်နေသဘောထားဟာ နူးညံ့သိမ်မွေ့လွန်းလှပါတယ်။ ယနေ့ခေတ်မှာ ကလေးတွေဟာ ခေတ်သစ်ကမ္ဘာကြီးရဲ့ အရောင်အသွေးစုံ အသိတွေကို အလွယ်တကူ သင်ယူရရှိနေကြပါတယ်။ ဒီအသိတွေကို ဓမ္မအသိနဲ့ အချိန်မီညှိပေးဖို့ လိုအပ်ပါတယ်။ အဲ့ဒီလိုအပ်ချက်ကို ဓမ္မစကူးလ်ကျောင်းများက အကောင်းဆုံး ကူညီပံ့ပိုးပေးနိုင်ပါလိမ့်မယ်။",
    },
    {
        id: "10",
        image: "/images/testimonials/10.webp",
        name: "အရှင်မာနိတ",
        role: "ဓမ္မစကူးလ်ဖောင်ဒေးရှင်း",
        quote: "ဓမ္မစကူးလ် ဗုဒ္ဓဘာသာသင်ရိုးညွှန်းတမ်းတွေဟာ ဗုဒ္ဓဓမ္မတွေကို ကလေးဗဟိုပြု ချဉ်းကပ်နည်းနဲ့ ရေးဆွဲထားတဲ့ ဗုဒ္ဓဘာသာစာရိတ္တပညာရေးစနစ်တစ်ခု ဖြစ်ပါတယ်။ ဒီစနစ်က စစ်မှန်တဲ့ ဓမ္မအသိတွေကို မြန်မာဗုဒ္ဓဘာသာ လူငယ်မျိုးဆက်တွေရဲ့ ရင်ထဲ နှလုံးသားထဲအထိ စီးဝင်သွားစေမှာဖြစ်ပြီး လက်တွေ့ဘဝမှာ အသုံးချနိုင်တဲ့ နည်းလမ်းတွေကိုလည်း ဆောင်ကြဉ်းပေးပါလိမ့်မယ်။ ဒီလို အသိနှင့်အကျင့် ပေါင်းစပ်နိုင်တဲ့ လူငယ်မျိုးဆက်သစ်တွေဟာ အမျိုး၊ဘာသာ၊ သာသာနာတော်ကို အကောင်းဆုံး ဘယ်လို ထိန်းသိမ်း၊ ကာကွယ်စောင့်ရှောက်၊ တိုးတက်ပြန့်ပွားအောင် လုပ်ရမယ်ဆိုတာ သိကြပါလိမ့်မယ်။",
    },
    {
        id: "11",
        image: "/images/testimonials/11.webp",
        name: "အရှင်ရာဇိန္ဒာလင်္ကာရ",
        role: "ဓမ္မစကူးလ်ဖောင်ဒေးရှင်း",
        quote: "ကိုယ့်သားသမီးလေးတွေရဲ့ အနာဂတ်မှာ ဗုဒ္ဓဘာသာအကြောင်းအရာကိုသိပြီး လိမ္မာစေချင်တယ်၊ စည်းစနစ်တကျ တွေးခေါ်တတ်ပြီး ရဲရင့်တဲ့၊ ဦးဆောင်နိုင်တဲ့ ကလေးတွေအဖြစ်လည်း မြင်ချင်တယ်ဆိုရင် ဗုဒ္ဓဘာသာအကြောင်းအရာတွေကို စည်းစနစ်တကျသင်ပေးတဲ့ ဓမ္မစကူးလ်ကျောင်းတွေ အများအပြား ပေါ်ပေါက်လာအောင် တတ်နိုင်တဲ့ဘက်က အားပေးကူညီသင့်ပါတယ်။",
    },
    {
        id: "12",
        image: "/images/testimonials/12.webp",
        name: "အရှင်ဥတ္တမသာရ",
        role: "ဓမ္မစကူးလ်ဖောင်ဒေးရှင်း",
        quote: "ခေတ်သစ်နည်းစနစ်တွေနဲ့ စီမံဖန်တီးထားတဲ့ ဓမ္မစကူးလ် သင်ခန်းစာတွေက မျိုးဆက်သစ်ကလေးငယ်တွေကို မိရိုးဖလာကိုးကွယ်မှု အစဉ်အလာကို တော်လှန်ကျော်လွှားပြီး ယုံကြည်ကျင့်သုံးမှု လမ်းဟောင်းမှန်ကို ရောက်သွားအောင် ညွှန်ပြပေးနိုင်ပါလိမ့်မယ်။",
    },
    {
        id: "13",
        image: "/images/testimonials/13.webp",
        name: "ဒေါ်ခေမာစာရီ",
        role: "သမိဒ္ဓေါဒယ",
        quote: "ကလေးများအားလုံးကို အကောင်းဆုံးစိတ်နဲ့ ဘဝကို နေသွားနိုင်ဖို့၊ အကောင်းဆုံးအလုပ်တွေကို လုပ်သွားနိုင်ဖို့၊ မိမိရဲ့ပတ်ဝန်းကျင်ကို အကောင်းဆုံးတွေ ပေးသွားနိုင်ဖို့ ဓမ္မစကူးလ်ဖောင်ဒေးရှင်းက ကြိုးစားပေးနေပါတယ်။",
    },
    {
        id: "14",
        image: "/images/testimonials/14.webp",
        name: "ဒေါ်ကေတုမာလာ",
        role: "ဖားအောက်တောရ",
        quote: "အနာဂတ်မြန်မာနိုင်ငံတော်ကြီးနဲ့ အနာဂတ်သာသနာတော်ကြီးကို ပခုံးပြောင်း လွှဲယူကြမယ့် မျိုးဆက်သစ် လူတော်လူကောင်းတွေ ပေါ်ထွန်းလာဖို့ ခေတ်က တောင်းဆိုနေပါတယ်။ အဲဒီတောင်းဆိုချက်ကို ဖြည့်ဆည်းပေးဖို့ ဗုဒ္ဓဘာသာပညာရေးတစ်ခု လိုအပ်နေတယ်။ စနစ်ကျပြီး ရေရှည်တည်တံ့မယ့် ဗုဒ္ဓဘာသာပညာရေးစနစ်တစ်ခု ပေါ်ပေါက်လာဖို့ ဓမ္မစကူးလ်ဖောင်ဒေးရှင်းက ကြိုးစားပေးနေပါတယ်။",
    },
];

const arrowClass = "z-10 grid size-11 place-items-center self-center rounded-full border-2 border-white bg-green-900 text-white shadow-lg shadow-green-950/25 hover:bg-green-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-900 lg:size-12";

const TestimonialsSection = () => {
    const { language, t } = useLanguage();
    const [activeIndex, setActiveIndex] = useState(0);
    const [emblaRef, emblaApi] = useEmblaCarousel({
        align: "start",
        loop: true,
        slidesToScroll: 1,
    });

    useEffect(() => {
        if (!emblaApi) return undefined;

        const updateActiveIndex = () => setActiveIndex(emblaApi.selectedScrollSnap());
        emblaApi.on("select", updateActiveIndex);
        emblaApi.on("reInit", updateActiveIndex);
        updateActiveIndex();

        return () => {
            emblaApi.off("select", updateActiveIndex);
            emblaApi.off("reInit", updateActiveIndex);
        };
    }, [emblaApi]);

    useLayoutEffect(() => {
        if (!emblaApi) return undefined;

        const viewport = emblaApi.rootNode();
        const slide = emblaApi.slideNodes()[activeIndex];
        const fitActiveSlide = () => {
            viewport.style.height = `${slide.getBoundingClientRect().height}px`;
        };

        fitActiveSlide();
        const observer = new ResizeObserver(fitActiveSlide);
        observer.observe(slide);
        return () => observer.disconnect();
    }, [activeIndex, emblaApi]);

    const reduceMotion = () => window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    return (
        <section
            aria-labelledby="testimonials-heading"
            aria-roledescription={t("carousel")}
            className="relative overflow-hidden bg-[#f5f7f0] py-10 sm:py-12 lg:py-16 2xl:py-20"
        >
            <div aria-hidden="true" className="pointer-events-none absolute -right-24 -top-28 size-80 rounded-full bg-green-100/70" />
            <div aria-hidden="true" className="pointer-events-none absolute -bottom-36 -left-20 size-96 rounded-full bg-amber-100/50" />

            <div className="site-content-width relative max-w-6xl">
                <header className="mb-6 text-center sm:mb-8 lg:mb-10">
                    <h2
                        id="testimonials-heading"
                        className={`${language === "my" ? "font-myanmar" : ""} text-3xl font-bold leading-relaxed text-green-900 sm:text-4xl`}
                    >
                        {t("Testimonials title")}
                    </h2>
                    <div aria-hidden="true" className="mx-auto mt-4 flex items-center justify-center gap-3">
                        <span className="h-px w-12 bg-amber-500/70" />
                        <span className="size-2 rotate-45 border border-amber-500" />
                        <span className="h-px w-12 bg-amber-500/70" />
                    </div>
                </header>

                <div className="grid grid-cols-[auto_minmax(0,1fr)_auto] items-center gap-x-3 gap-y-2 lg:gap-x-4">
                    <div className="testimonials-viewport col-span-3 row-start-1 self-start lg:col-span-1 lg:col-start-2" ref={emblaRef}>
                        <div className="testimonials-track items-start">
                            {testimonials.map((item, index) => (
                                <div
                                    key={item.id}
                                    className="testimonials-slide"
                                    aria-hidden={index !== activeIndex}
                                >
                                    <article lang="my" className="flex flex-col overflow-hidden rounded-3xl border border-green-900/10 bg-white shadow-sm shadow-green-950/5 md:flex-row">
                                        <div className="flex min-w-0 flex-1 flex-col p-4 sm:p-6 lg:p-7">
                                            <span aria-hidden="true" className="font-serif text-5xl leading-none text-amber-500">“</span>
                                            <blockquote className="-mt-1 flex-1">
                                                <p className="whitespace-pre-line font-testimonial-myanmar text-base leading-7 tracking-normal text-slate-700 sm:text-lg sm:leading-8">
                                                    {item.quote}
                                                </p>
                                            </blockquote>
                                            <div aria-hidden="true" className="mt-4 h-1 w-10 rounded-full bg-amber-500 sm:mt-5" />
                                        </div>
                                        <div className="flex min-w-0 items-center gap-3 border-t border-green-900/10 bg-green-50/60 p-4 md:w-[34%] md:max-w-[19rem] md:shrink-0 md:flex-col md:items-stretch md:gap-0 md:border-l md:border-t-0 md:p-0">
                                            <img
                                                src={item.image}
                                                alt=""
                                                loading="lazy"
                                                className="size-14 shrink-0 object-cover object-top md:aspect-square md:h-auto md:w-full"
                                            />
                                            <div className="min-w-0 [overflow-wrap:anywhere] md:flex md:flex-1 md:flex-col md:justify-center md:p-4 md:text-center">
                                                <h3 className="font-testimonial-myanmar text-lg leading-relaxed text-green-950 md:text-xl xl:text-2xl">
                                                    {item.name}
                                                </h3>
                                                <p className="mt-1 font-testimonial-myanmar text-sm leading-relaxed text-slate-600 md:text-base xl:text-lg">
                                                    {item.role}
                                                </p>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                            ))}
                        </div>
                    </div>

                    <button
                        type="button"
                        aria-label={t("Previous testimonial")}
                        onClick={() => emblaApi?.scrollPrev(reduceMotion())}
                        className={`${arrowClass} col-start-1 row-start-2 lg:row-start-1`}
                    >
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" className="size-5">
                            <path d="m15 18-6-6 6-6" stroke="currentColor" strokeWidth="2.4" strokeLinecap="round" strokeLinejoin="round" />
                        </svg>
                    </button>
                    <button
                        type="button"
                        aria-label={t("Next testimonial")}
                        onClick={() => emblaApi?.scrollNext(reduceMotion())}
                        className={`${arrowClass} col-start-3 row-start-2 lg:row-start-1`}
                    >
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" className="size-5">
                            <path d="m9 18 6-6-6-6" stroke="currentColor" strokeWidth="2.4" strokeLinecap="round" strokeLinejoin="round" />
                        </svg>
                    </button>

                    <div className="col-span-3 row-start-3 mx-auto flex flex-wrap justify-center max-[379px]:max-w-44 sm:col-span-1 sm:col-start-2 sm:row-start-2">
                        {testimonials.map((item, index) => (
                            <button
                                key={item.id}
                                type="button"
                                aria-label={`${t("Go to testimonial")} ${index + 1}`}
                                aria-current={index === activeIndex ? "true" : undefined}
                                onClick={() => emblaApi?.scrollTo(index, reduceMotion())}
                                className="group grid size-6 place-items-center rounded-full focus-visible:outline-2 focus-visible:outline-green-900"
                            >
                                <span aria-hidden="true" className={`h-2.5 rounded-full motion-safe:transition-all ${index === activeIndex ? "w-5 bg-green-800" : "w-2.5 bg-green-800/25 group-hover:bg-green-800/50"}`} />
                            </button>
                        ))}
                    </div>
                    <p aria-live="polite" className="col-start-2 row-start-2 text-center text-sm tabular-nums text-slate-600 sm:row-start-3">
                        {String(activeIndex + 1).padStart(2, "0")} / {String(testimonials.length).padStart(2, "0")}
                    </p>
                </div>
            </div>
        </section>
    );
};

export default TestimonialsSection;
