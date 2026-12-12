const MediaLoadingSkeleton = ({ variant = 'grid', count = 6 }) => {
  const items = Array.from({ length: count }, (_, index) => index)

  if (variant === 'tracks') {
    return (
      <div aria-hidden="true" className="space-y-3">
        {items.map((item) => (
          <div className="media-card p-5" key={item}>
            <div className="mb-4 flex items-center gap-3">
              <div className="media-skeleton size-10 shrink-0 rounded-xl" />
              <div className="min-w-0 flex-1 space-y-2">
                <div className="media-skeleton h-4 w-2/3 rounded" />
                <div className="media-skeleton h-3 w-1/3 rounded" />
              </div>
            </div>
            <div className="media-skeleton h-10 w-full rounded-lg" />
          </div>
        ))}
      </div>
    )
  }

  if (variant === 'magazines') {
    return (
      <div aria-hidden="true" className="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
        {items.map((item) => (
          <div className="min-w-0" key={item}>
            <div className="media-skeleton aspect-[2/3] w-full rounded-[14px]" />
            <div className="mt-4 space-y-3">
              <div className="media-skeleton h-7 w-3/4 rounded" />
              <div className="media-skeleton h-5 w-1/3 rounded" />
              <div className="media-skeleton h-5 w-1/2 rounded" />
            </div>
          </div>
        ))}
      </div>
    )
  }

  return (
    <div aria-hidden="true" className="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
      {items.map((item) => (
        <div className="media-card overflow-hidden" key={item}>
          <div className={`media-skeleton w-full ${variant === 'magazines' ? 'aspect-[3/4]' : 'aspect-[16/10]'}`} />
          <div className="space-y-3 p-5">
            <div className="media-skeleton h-3 w-1/3 rounded" />
            <div className="media-skeleton h-5 w-3/4 rounded" />
            <div className="media-skeleton h-3 w-full rounded" />
            {variant === 'magazines' && <div className="media-skeleton h-10 w-full rounded-lg" />}
          </div>
        </div>
      ))}
    </div>
  )
}

export default MediaLoadingSkeleton
