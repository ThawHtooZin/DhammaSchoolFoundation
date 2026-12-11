
import { useEffect, useRef, useState } from "react";
import { useLanguage } from "../../i18n/useLanguage.js";

const testimonials = [
    {
        id: "sayadaw-1",
        image: "/images/sayardawimages/1.jpg",
        imagePosition: "50% 42%",
        quote: "သင်ခန်းစာများနှင့် သင်ကြားရေးအထောက်အကူများကြောင့် ကျောင်းသားများအတွက် ဓမ္မကို ပိုမိုနားလည်လွယ်ပြီး စိတ်ဝင်စားဖွယ် သင်ကြားပေးနိုင်ပါသည်။ သင်ခန်းစာများနှင့် သင်ကြားရေးအထောက်အကူများကြောင့် ကျောင်းသားများအတွက် ဓမ္မကို ပိုမိုနားလည်လွယ်ပြီး စိတ်ဝင်စားဖွယ် သင်ကြားပေးနိုင်ပါသည်။ သင်ခန်းစာများနှင့် သင်ကြားရေးအထောက်အကူများကြောင့် ကျောင်းသားများအတွက် ဓမ္မကို ပိုမိုနားလည်လွယ်ပြီး စိတ်ဝင်စားဖွယ် သင်ကြားပေးနိုင်ပါသည်။ သင်ခန်းစာများနှင့် သင်ကြားရေးအထောက်အကူများကြောင့် ကျောင်းသားများအတွက် ဓမ္မကို ပိုမိုနားလည်လွယ်ပြီး စိတ်ဝင်စားဖွယ် သင်ကြားပေးနိုင်ပါသည်။ သင်ခန်းစာများနှင့် သင်ကြားရေးအထောက်အကူများကြောင့် ကျောင်းသားများအတွက် ဓမ္မကို ပိုမိုနားလည်လွယ်ပြီး စိတ်ဝင်စားဖွယ် သင်ကြားပေးနိုင်ပါသည်။ သင်ခန်းစာများနှင့် သင်ကြားရေးအထောက်အကူများကြောင့် ကျောင်းသားများအတွက် ဓမ္မကို ပိုမိုနားလည်လွယ်ပြီး စိတ်ဝင်စားဖွယ် သင်ကြားပေးနိုင်ပါသည်။ သင်ခန်းစာများနှင့် သင်ကြားရေးအထောက်အကူများကြောင့် ကျောင်းသားများအတွက် ဓမ္မကို ပိုမိုနားလည်လွယ်ပြီး စိတ်ဝင်စားဖွယ် သင်ကြားပေးနိုင်ပါသည်။ သင်ခန်းစာများနှင့် သင်ကြားရေးအထောက်အကူများကြောင့် ကျောင်းသားများအတွက် ဓမ္မကို ပိုမိုနားလည်လွယ်ပြီး စိတ်ဝင်စားဖွယ် သင်ကြားပေးနိုင်ပါသည်။ သင်ခန်းစာများနှင့် သင်ကြားရေးအထောက်အကူများကြောင့် ကျောင်းသားများအတွက် ဓမ္မကို ပိုမိုနားလည်လွယ်ပြီး စိတ်ဝင်စားဖွယ် သင်ကြားပေးနိုင်ပါသည်။",
        name: "အရှင်ဘဒ္ဒန္တသိရီကဉ္စနာဘိဝံသ (သမဏအာဇာနည်)",
        role: "ဓမ္မစကူးလ်ဖောင်ဒေးရှင်း (ဗဟို) ဥက္ကဋ္ဌဆရာတော်",
    },
    {
        id: "sayadaw-2",
        image: "/images/sayardawimages/2.jpg",
        imagePosition: "50% 42%",
        quote: "သင်ခန်းစာများနှင့် သင်ကြားရေးအထောက်အကူများကြောင့် ကျောင်းသားများအတွက် ဓမ္မကို ပိုမိုနားလည်လွယ်ပြီး စိတ်ဝင်စားဖွယ် သင်ကြားပေးနိုင်ပါသည်။",
        name: "ပါမောက္ခ အရှင် ဒေါက်တာဘဒ္ဒန္တဉာဏိန္ဒ",
        role: "ဓမ္မစကူးလ်ဖောင်ဒေးရှင်း (ဗဟို) ဒုတိယဥက္ကဋ္ဌဆရာတော်",
    },
    {
        id: "sayadaw-3",
        image: "/images/sayardawimages/3.jpg",
        imagePosition: "50% 42%",
        quote: "သင်ခန်းစာများနှင့် သင်ကြားရေးအထောက်အကူများကြောင့် ကျောင်းသားများအတွက် ဓမ္မကို ပိုမိုနားလည်လွယ်ပြီး စိတ်ဝင်စားဖွယ် သင်ကြားပေးနိုင်ပါသည်။",
        name: "အရှင်ဘဒ္ဒန္တသိရီကဉ္စနာဘိဝံသ",
        role: "ဓမ္မစကူးလ်ဖောင်ဒေးရှင်း (ဗဟို) နာယကဆရာတော်",
    },
    {
        id: "sayadaw-4",
        image: "/images/sayardawimages/4.jpg",
        imagePosition: "50% 42%",
        quote: "သင်ခန်းစာများနှင့် သင်ကြားရေးအထောက်အကူများကြောင့် ကျောင်းသားများအတွက် ဓမ္မကို ပိုမိုနားလည်လွယ်ပြီး စိတ်ဝင်စားဖွယ် သင်ကြားပေးနိုင်ပါသည်။",
        name: "အရှင်ဘဒ္ဒန္တသိရီကဉ္စနာဘိဝံသ",
        role: "ဓမ္မစကူးလ်ဖောင်ဒေးရှင်း (ဗဟို) ဆရာတော်",
    },
    {
        id: "sayadaw-5",
        image: "/images/sayardawimages/5.jpg",
        imagePosition: "50% 42%",
        quote: "သင်ခန်းစာများနှင့် သင်ကြားရေးအထောက်အကူများကြောင့် ကျောင်းသားများအတွက် ဓမ္မကို ပိုမိုနားလည်လွယ်ပြီး စိတ်ဝင်စားဖွယ် သင်ကြားပေးနိုင်ပါသည်။",
        name: "အရှင်ဘဒ္ဒန္တသိရီကဉ္စနာဘိဝံသ",
        role: "ဓမ္မစကူးလ်ဖောင်ဒေးရှင်း (ဗဟို) ဥက္ကဋ္ဌဆရာတော်",
    },
];

const carouselTestimonials = [
    ...testimonials,
    ...testimonials,
    ...testimonials,
];

const getVisibleCardCount = () => {
    if (window.matchMedia("(min-width: 80rem)").matches) return 3;
    if (window.matchMedia("(min-width: 48rem)").matches) return 2;
    return 1;
};

const normalizeTrackPosition = (index) =>
    ((index % testimonials.length) + testimonials.length) % testimonials.length +
    testimonials.length;

const TestimonialsSection = () => {
    const { language, t } = useLanguage();
    const [activeIndex, setActiveIndex] = useState(0);
    const [selectedIndex, setSelectedIndex] = useState(0);
    const [visibleCardCount, setVisibleCardCount] = useState(getVisibleCardCount);
    const [trackIndex, setTrackIndex] = useState(testimonials.length);
    const [isTrackTransitionEnabled, setIsTrackTransitionEnabled] = useState(true);
    const [isTeachingOpen, setIsTeachingOpen] = useState(false);
    const teachingDialogRef = useRef(null);
    const testimonial = testimonials[selectedIndex];

    useEffect(() => {
        const updateVisibleCardCount = () => {
            setVisibleCardCount(getVisibleCardCount());
        };
        window.addEventListener("resize", updateVisibleCardCount);
        return () => window.removeEventListener("resize", updateVisibleCardCount);
    }, []);

    useEffect(() => {
        if (!isTeachingOpen) return undefined;

        const previousOverflow = document.body.style.overflow;
        const previousFocus = document.activeElement;
        document.body.style.overflow = "hidden";
        teachingDialogRef.current?.focus();

        const closeOnEscape = (event) => {
            if (event.key === "Escape") setIsTeachingOpen(false);
            if (event.key !== "Tab") return;

            const focusableElements = teachingDialogRef.current?.querySelectorAll(
                'a[href], button:not([disabled]), textarea, input, select, [tabindex]:not([tabindex="-1"])'
            );
            if (!focusableElements?.length) {
                event.preventDefault();
                teachingDialogRef.current?.focus();
                return;
            }

            const firstElement = focusableElements[0];
            const lastElement = focusableElements[focusableElements.length - 1];
            if (event.shiftKey && document.activeElement === firstElement) {
                event.preventDefault();
                lastElement.focus();
            } else if (!event.shiftKey && document.activeElement === lastElement) {
                event.preventDefault();
                firstElement.focus();
            }
        };

        document.addEventListener("keydown", closeOnEscape);
        return () => {
            document.body.style.overflow = previousOverflow;
            document.removeEventListener("keydown", closeOnEscape);
            previousFocus?.focus?.();
        };
    }, [isTeachingOpen]);

    const showPrevious = () => {
        setActiveIndex((index) => (index - 1 + testimonials.length) % testimonials.length);
        const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        setTrackIndex((index) => {
            const previousIndex = index - 1;
            return reduceMotion ? normalizeTrackPosition(previousIndex) : previousIndex;
        });
    };

    const showNext = () => {
        setActiveIndex((index) => (index + 1) % testimonials.length);
        const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        setTrackIndex((index) => {
            const nextIndex = index + 1;
            return reduceMotion ? normalizeTrackPosition(nextIndex) : nextIndex;
        });
    };

    const normalizeTrack = (event) => {
        if (event.target !== event.currentTarget) return;

        if (trackIndex < testimonials.length || trackIndex >= testimonials.length * 2) {
            setIsTrackTransitionEnabled(false);
            setTrackIndex(normalizeTrackPosition(trackIndex));
            window.requestAnimationFrame(() => setIsTrackTransitionEnabled(true));
        }
    };

    return (
        <section
            aria-labelledby="testimonials-heading"
            aria-roledescription={t("carousel")}
            className="relative overflow-hidden bg-[#f5f7f0] px-5 py-16 sm:py-12"
        >
            {/* Background Decorations */}
            <div
                aria-hidden="true"
                className="pointer-events-none absolute -right-24 -top-28 size-80 rounded-full bg-green-100/70"
            />
            <div
                aria-hidden="true"
                className="pointer-events-none absolute -bottom-36 -left-20 size-96 rounded-full bg-amber-100/50"
            />

            <div className="relative mx-auto max-w-6xl">

                {/* Section Heading */}
                <header className="mb-5 text-center">
                    <p className={`mb-3 text-sm font-bold tracking-[0.2em] text-amber-700`}>
                        ဓမ္မစကူးလ်ဖောင်ဒေးရှင်း
                    </p>

                    <h2
                        id="testimonials-heading"
                        className={`text-3xl font-bold text-green-900 sm:text-4xl font-myanmar leading-18`}
                    >
                        ဆရာတော်ကြီးများ၏ ဩဝါဒကထာ
                    </h2>

                    <div className="mx-auto mt-3 flex items-center justify-center gap-3">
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

                </header>

                <div className="relative px-12 sm:px-14">
                    <div className="overflow-hidden">
                        <div
                            className="testimonials-track"
                            onTransitionEnd={normalizeTrack}
                            style={{
                                "--testimonial-track-mobile": `${carouselTestimonials.length * 100}%`,
                                "--testimonial-track-tablet": `${carouselTestimonials.length * 50}%`,
                                "--testimonial-track-desktop": `${carouselTestimonials.length * (100 / 3)}%`,
                                "--testimonial-slide-width": `${100 / carouselTestimonials.length}%`,
                                transform: `translateX(-${trackIndex * (100 / carouselTestimonials.length)}%)`,
                                transition: isTrackTransitionEnabled ? undefined : "none",
                            }}
                        >
                        {carouselTestimonials.map((item, slideIndex) => {
                            const index = slideIndex % testimonials.length;
                            const isVisible =
                                slideIndex >= trackIndex &&
                                slideIndex < trackIndex + visibleCardCount;
                            return (
                                <div
                                    key={`${item.id}-${slideIndex}`}
                                    className="testimonials-slide"
                                    aria-hidden={!isVisible}
                                >
                                    <div
                                        role="button"
                                        tabIndex={isVisible ? 0 : -1}
                                        aria-haspopup="dialog"
                                        aria-expanded={isTeachingOpen && selectedIndex === index}
                                        onClick={() => {
                                            setSelectedIndex(index);
                                            setIsTeachingOpen(true);
                                        }}
                                        onKeyDown={(event) => {
                                            if (event.key === "Enter" || event.key === " ") {
                                                event.preventDefault();
                                                setSelectedIndex(index);
                                                setIsTeachingOpen(true);
                                            }
                                        }}
                                        className="cursor-pointer overflow-hidden rounded-3xl border border-green-900/10 text-left transition-all duration-300 hover:-translate-y-1 bg-white focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-4"
                                    >
                                        <div className="relative h-56">
                                            <img
                                                src={item.image}
                                                alt={item.name}
                                                className="absolute inset-0 h-full w-full object-cover"
                                                style={{ objectPosition: item.imagePosition }}
                                            />
                                            <div className="absolute inset-0 bg-gradient-to-t from-green-950/40 via-transparent to-transparent" />
                                            <span className={`absolute bottom-4 left-4 rounded-full border border-white/30 bg-white/90 px-3 py-1.5 text-xs font-semibold tracking-wide text-green-900 ${language === "my" ? "font-myanmar" : ""}`}>
                                                ဩဝါဒကထာ
                                            </span>
                                        </div>

                                        <div className="flex min-h-64 flex-col p-5 sm:p-6">
                                            <blockquote>
                                                <p className="line-clamp-4 whitespace-pre-line text-sm leading-8 text-slate-700 sm:text-base">
                                                    {item.quote}
                                                </p>
                                            </blockquote>

                                            <div className="mt-auto border-t border-green-900/10 pt-4">
                                                <div className="mb-3 h-1 w-10 rounded-full bg-amber-500" />
                                                <h3 className="text-base font-bold leading-7 text-green-950 sm:text-lg font-myanmar">
                                                    {item.name}
                                                </h3>
                                                <p className="mt-1 text-sm leading-6 text-slate-500 font-myanmar">
                                                    {item.role}
                                                </p>
                                                <span className={`mt-3 flex items-center gap-2 text-sm font-semibold text-amber-600 ${language === "my" ? "font-myanmar" : ""}`}>
                                                    {language === "my" ? "အပြည့်အစုံ ဖတ်ရှုရန်" : "Read full teaching"}
                                                    <svg
                                                        aria-hidden="true"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        className="size-4"
                                                    >
                                                        <path
                                                            d="M5 12h14m-6-6 6 6-6 6"
                                                            stroke="currentColor"
                                                            strokeWidth="2"
                                                            strokeLinecap="round"
                                                            strokeLinejoin="round"
                                                        />
                                                    </svg>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            );
                        })}
                        </div>
                    </div>

                    <button
                        type="button"
                        aria-label={t("Previous testimonial")}
                        onClick={showPrevious}
                        className="absolute left-0 top-1/2 z-10 grid size-11 -translate-y-1/2 place-items-center rounded-full border border-green-900/15 bg-white text-green-900 shadow-md transition hover:bg-green-800 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-800"
                    >
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" className="size-5">
                            <path
                                d="m15 18-6-6 6-6"
                                stroke="currentColor"
                                strokeWidth="1.8"
                                strokeLinecap="round"
                                strokeLinejoin="round"
                            />
                        </svg>
                    </button>
                    <button
                        type="button"
                        aria-label={t("Next testimonial")}
                        onClick={showNext}
                        className="absolute right-0 top-1/2 z-10 grid size-11 -translate-y-1/2 place-items-center rounded-full border border-green-900/15 bg-white text-green-900 shadow-md transition hover:bg-green-800 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-800"
                    >
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" className="size-5">
                            <path
                                d="m9 18 6-6-6-6"
                                stroke="currentColor"
                                strokeWidth="1.8"
                                strokeLinecap="round"
                                strokeLinejoin="round"
                            />
                        </svg>
                    </button>
                </div>

                {/* Full Teaching Modal */}
                {isTeachingOpen && (
                    <div
                        className="fixed inset-0 z-50 flex items-center justify-center bg-green-950/60 p-3 backdrop-blur-sm sm:p-6"
                        onClick={() => setIsTeachingOpen(false)}
                    >
                        <div
                            role="dialog"
                            aria-modal="true"
                            aria-labelledby="teaching-modal-title"
                            ref={teachingDialogRef}
                            tabIndex={-1}
                            className="relative flex max-h-[90vh] w-full max-w-4xl flex-col overflow-hidden rounded-3xl bg-white shadow-2xl"
                            onClick={(e) => e.stopPropagation()}
                        >

                            {/* Modal Header */}
                            <div className="flex shrink-0 items-center justify-between border-b border-green-900/10 px-6 py-5 sm:px-8">
                                <div>
                                    <p className={`text-xs font-semibold tracking-widest text-amber-600 ${language === "my" ? "font-myanmar" : ""}`}>
                                        ဩဝါဒကထာ
                                    </p>

                                    <h2
                                        id="teaching-modal-title"
                                        className={`mt-1 text-lg font-bold text-green-950 sm:text-xl ${language === "my" ? "font-myanmar" : ""}`}
                                    >
                                        {testimonial.name}
                                    </h2>
                                </div>

                                <button
                                    type="button"
                                    onClick={() => setIsTeachingOpen(false)}
                                    aria-label="Close teaching"
                                    className="flex size-10 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-600 transition hover:bg-amber-50 hover:text-amber-700"
                                >
                                    <svg
                                        aria-hidden="true"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        className="size-5"
                                    >
                                        <path
                                            d="m18 6-12 12M6 6l12 12"
                                            stroke="currentColor"
                                            strokeWidth="2"
                                            strokeLinecap="round"
                                        />
                                    </svg>
                                </button>
                            </div>

                            {/* Scrollable Teaching Content */}
                            <div className="overflow-y-auto overscroll-contain">
                                <div className="p-6 sm:p-9">

                                    {/* Sayadaw Portrait */}
                                    <div className="mb-8 flex flex-col items-center gap-4 text-center">
                                        <img
                                            src={testimonial.image}
                                            alt={testimonial.name}
                                            className="size-28 rounded-2xl object-cover shadow-md"
                                            style={{ objectPosition: testimonial.imagePosition }}
                                        />

                                        <div>
                                            <h3 className={`text-lg font-bold leading-8 text-green-950 ${language === "my" ? "font-myanmar" : ""}`}>
                                                {testimonial.name}
                                            </h3>

                                            <p className={`mt-1 text-sm leading-7 text-slate-500 ${language === "my" ? "font-myanmar" : ""}`}>
                                                {testimonial.role}
                                            </p>
                                        </div>
                                    </div>

                                    {/* Decorative Divider */}
                                    <div className="mb-8 flex items-center justify-center gap-3">
                                        <span className="h-px w-12 bg-amber-500/60" />
                                        <span className="size-2 rotate-45 border border-amber-500" />
                                        <span className="h-px w-12 bg-amber-500/60" />
                                    </div>

                                    {/* Complete Teaching */}
                                    <blockquote>
                                        <p
                                            className={`whitespace-pre-line text-base leading-9 text-slate-700 sm:text-lg sm:leading-10 ${language === "my" ? "font-myanmar" : ""}`}
                                        >
                                            {testimonial.quote}
                                        </p>
                                    </blockquote>

                                </div>
                            </div>

                            {/* Modal Footer */}
                            <div className="shrink-0 border-t border-green-900/10 bg-white px-6 py-4 text-center">
                                <button
                                    type="button"
                                    onClick={() => setIsTeachingOpen(false)}
                                    className={`rounded-full bg-green-900 px-7 py-3 text-sm font-semibold text-white transition hover:bg-green-800 ${language === "my" ? "font-myanmar" : ""}`}
                                >
                                    {language === "my" ? "ပိတ်ရန်" : "Close"}
                                </button>
                            </div>

                        </div>
                    </div>
                )}


                <div className="mt-8 flex items-center justify-center">
                    <div className="flex items-center gap-2">
                        {testimonials.map((item, index) => (
                            <button
                                key={item.id}
                                type="button"
                                aria-label={`${t("Go to testimonial")} ${index + 1}`}
                                aria-current={index === activeIndex ? "true" : undefined}
                                onClick={() => {
                                    const forwardDistance =
                                        (index - activeIndex + testimonials.length) % testimonials.length;
                                    const backwardDistance =
                                        forwardDistance - testimonials.length;
                                    const distance =
                                        forwardDistance <= Math.abs(backwardDistance)
                                            ? forwardDistance
                                            : backwardDistance;
                                    setActiveIndex(index);
                                    const reduceMotion =
                                        window.matchMedia("(prefers-reduced-motion: reduce)").matches;
                                    setTrackIndex((current) => {
                                        const nextIndex = current + distance;
                                        return reduceMotion
                                            ? normalizeTrackPosition(nextIndex)
                                            : nextIndex;
                                    });
                                }}
                                className={`h-2.5 rounded-full transition-all ${index === activeIndex
                                    ? "w-8 bg-green-800"
                                    : "w-2.5 bg-green-800/25 hover:bg-green-800/50"
                                    }`}
                            />
                        ))}
                    </div>
                </div>

                {/* Slide Counter */}
                <p className="mt-4 text-center text-sm tabular-nums text-slate-500">
                    {String(activeIndex + 1).padStart(2, "0")} / {String(testimonials.length).padStart(2, "0")}
                </p>

            </div>
        </section>
    );
};

export default TestimonialsSection;
