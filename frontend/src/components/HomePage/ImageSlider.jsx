import { useEffect, useState } from 'react'

const slides = [
  {
    src: '/images/heroimages/hero1.jpeg',
    alt: 'Dhamma School Foundation gathering',
  },
  {
    src: '/images/heroimages/hero2.jpeg',
    alt: 'Dhamma School Foundation activity',
  },
  {
    src: '/images/heroimages/hero3.jpeg',
    alt: 'Dhamma School Foundation event',
  },
  {
    src: '/images/heroimages/hero4.jpeg',
    alt: 'Dhamma School Foundation community',
  },
  {
    src: '/images/heroimages/hero5.jpeg',
    alt: 'Dhamma School Foundation celebration',
  },
]

function ImageSlider({
  autoPlayIntervalMs = 5000,
  transitionDurationMs = 700,
}) {
  const [activeIndex, setActiveIndex] = useState(0)

  useEffect(() => {
    if (autoPlayIntervalMs <= 0) return undefined

    const intervalId = window.setInterval(() => {
      setActiveIndex((index) => (index + 1) % slides.length)
    }, autoPlayIntervalMs)

    return () => window.clearInterval(intervalId)
  }, [autoPlayIntervalMs])

  const showPrevious = () => {
    setActiveIndex((index) => (index - 1 + slides.length) % slides.length)
  }

  const showNext = () => {
    setActiveIndex((index) => (index + 1) % slides.length)
  }

  return (
    <section
      aria-label="Featured photos"
      aria-roledescription="carousel"
      className="relative h-[35vh] md:h-[65vh] w-full overflow-hidden bg-gray-900"
    >
      {slides.map((slide, index) => (
        <img
          key={slide.src}
          src={slide.src}
          alt={slide.alt}
          aria-hidden={index !== activeIndex}
          className="absolute inset-0 h-full w-full object-fill md:object-cover transition-opacity ease-in-out"
          draggable="false"
          style={{
            opacity: index === activeIndex ? 1 : 0,
            transitionDuration: `${transitionDurationMs}ms`,
          }}
        />
      ))}

      <button
        type="button"
        aria-label="Previous slide"
        onClick={showPrevious}
        className="absolute left-5 top-1/2 grid size-11 -translate-y-1/2 place-items-center rounded-full bg-black/35 text-3xl text-white transition-colors hover:bg-black/60 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
      >
        <svg
          aria-hidden="true"
          viewBox="0 0 24 24"
          fill="none"
          className="size-6"
        >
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
        aria-label="Next slide"
        onClick={showNext}
        className="absolute right-5 top-1/2 grid size-11 -translate-y-1/2 place-items-center rounded-full bg-black/35 text-3xl text-white transition-colors hover:bg-black/60 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
      >
        <svg
          aria-hidden="true"
          viewBox="0 0 24 24"
          fill="none"
          className="size-6"
        >
          <path
            d="m9 18 6-6-6-6"
            stroke="currentColor"
            strokeWidth="1.8"
            strokeLinecap="round"
            strokeLinejoin="round"
          />
        </svg>
      </button>

      <div className="absolute inset-x-0 bottom-0 flex items-end justify-between bg-gradient-to-t from-black/60 to-transparent px-6 pb-5 pt-12 w-full">
        <div className="flex items-center gap-2">
          {slides.map((slide, index) => (
            <button
              key={slide.src}
              type="button"
              aria-label={`Go to slide ${index + 1}`}
              aria-current={index === activeIndex}
              onClick={() => setActiveIndex(index)}
              className={`h-2.5 rounded-full transition-all ${
                index === activeIndex
                  ? 'w-7 bg-white'
                  : 'w-2.5 bg-white/60 hover:bg-white'
              }`}
            />
          ))}
        </div>
        <p
          aria-live="polite"
          className="text-sm font-medium tabular-nums text-white"
        >
          {String(activeIndex + 1).padStart(2, '0')} /{' '}
          {String(slides.length).padStart(2, '0')}
        </p>
      </div>
    </section>
  )
}

export default ImageSlider
