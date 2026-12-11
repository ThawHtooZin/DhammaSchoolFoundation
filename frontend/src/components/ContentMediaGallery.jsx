import { useEffect, useRef, useState } from 'react'
import { normalizeYouTubeEmbedUrl } from '../utils/publicContentMedia.js'
import { getContentMediaLayout } from '../utils/contentMediaLayout.js'
import { PublicImage } from './PublicContentMedia.jsx'

const layoutClasses = {
  single: 'aspect-video grid-cols-1',
  split: 'aspect-[3/2] grid-cols-2',
  featured: 'aspect-[4/3] grid-cols-2 grid-rows-2',
  'grid-four': 'aspect-square grid-cols-2 grid-rows-2',
  'grid-five': 'aspect-[2/3] grid-cols-2 grid-rows-3 sm:aspect-[3/2] sm:grid-cols-3 sm:grid-rows-2',
  'grid-six': 'aspect-[2/3] grid-cols-2 grid-rows-3 sm:aspect-[3/2] sm:grid-cols-3 sm:grid-rows-2',
  overflow: 'aspect-square grid-cols-2 grid-rows-2',
}

function MediaTile({ item, onOpen, presentation = 'grid' }) {
  const [videoReady, setVideoReady] = useState(false)
  const image = item.kind === 'image'
  const safeEmbedUrl = !image ? normalizeYouTubeEmbedUrl(item.url) : null
  const youtubeId = safeEmbedUrl?.split('/').at(-1)
  const youtubeThumbnail = youtubeId ? `https://img.youtube.com/vi/${youtubeId}/hqdefault.jpg` : null
  const cardPresentation = presentation === 'cards'

  return (
    <button
      aria-label={cardPresentation ? `Open ${item.title}` : `Open ${image ? 'image' : 'video'} ${item.index + 1}`}
      className={`group block h-full min-h-0 w-full overflow-hidden text-left focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-700 ${cardPresentation ? 'cursor-pointer rounded-lg border border-[var(--media-border)] bg-white shadow-sm transition-shadow duration-200 hover:shadow-lg' : 'relative bg-[#e8eee9]'}`}
      onClick={() => onOpen(item.index)}
      type="button"
    >
      <span className={`relative block w-full overflow-hidden bg-[#e8eee9] ${cardPresentation ? 'aspect-video' : 'h-full'}`}>
        {image ? (
          <PublicImage
            alt=""
            className="block h-full w-full object-cover"
            src={item.url}
          />
        ) : safeEmbedUrl ? (
          <span className="relative block h-full w-full bg-[#e8eee9]">
            {cardPresentation ? (
              <iframe
                aria-hidden="true"
                className="pointer-events-none block h-full w-full"
                loading="lazy"
                src={safeEmbedUrl}
                tabIndex={-1}
                title={`Video preview ${item.index + 1}`}
              />
            ) : (
              <PublicImage alt="" className="block h-full w-full object-cover" src={youtubeThumbnail} />
            )}
          </span>
        ) : item.url ? (
          <video
            aria-hidden="true"
            className={`absolute inset-0 h-full w-full bg-[#e8eee9] object-cover ${videoReady ? 'opacity-100' : 'opacity-0'}`}
            muted
            onLoadedData={() => setVideoReady(true)}
            playsInline
            preload="metadata"
            src={item.url}
          />
        ) : (
          <span className="flex h-full items-center justify-center px-3 text-center text-sm text-[#6c7b72]">
            Media unavailable
          </span>
        )}
        {!image && (
          <span className="pointer-events-none absolute inset-0 flex items-center justify-center">
            <span className="flex h-12 w-12 items-center justify-center rounded-full bg-[#075a36]/85 text-2xl text-white shadow-sm" aria-hidden="true">
              ▶
            </span>
          </span>
        )}
        {item.showHiddenCount && (
          <span className="absolute inset-0 flex items-center justify-center bg-black/55 text-3xl font-bold text-white">
            +{item.hiddenCount}
          </span>
        )}
      </span>
      {cardPresentation && (
        <span className="block px-3 py-2.5">
          <span className="line-clamp-2 block text-sm text-[var(--media-primary-text)]">{item.title}</span>
        </span>
      )}
    </button>
  )
}

function MediaViewerItem({ item, title, zoomLevel }) {
  if (!item?.url) {
    return <p className="p-8 text-center text-white">This media is unavailable.</p>
  }

  if (item.kind === 'image') {
    return (
      <div className="grid min-h-full min-w-full place-items-center">
        <div className="transition-transform duration-150" style={{ transform: `scale(${zoomLevel})` }}>
          <PublicImage
            alt={title}
            className="block h-auto w-auto max-h-[calc(100dvh-3rem)] max-w-[calc(100vw-1.5rem)] rounded-xl object-contain sm:max-h-[calc(100dvh-6rem)] sm:max-w-[calc(100vw-3rem)]"
            src={item.url}
          />
        </div>
      </div>
    )
  }

  const embedUrl = normalizeYouTubeEmbedUrl(item.url)
  if (embedUrl) {
    return (
      <div className="aspect-video h-auto max-h-[calc(100dvh-3rem)] w-full max-w-[calc(100vw-1.5rem)] sm:max-h-[calc(100dvh-6rem)] sm:max-w-[calc(100vw-3rem)]">
        <iframe
          allow="accelerometer; encrypted-media; picture-in-picture; fullscreen"
          allowFullScreen
          className="h-full w-full"
          referrerPolicy="strict-origin-when-cross-origin"
          src={embedUrl}
          title={`${title} video`}
        />
      </div>
    )
  }

  return (
    <video
      aria-label={`${title} video`}
      className="block h-auto w-auto max-h-[calc(100dvh-3rem)] max-w-[calc(100vw-1.5rem)] rounded-xl object-contain sm:max-h-[calc(100dvh-6rem)] sm:max-w-[calc(100vw-3rem)]"
      controls
      playsInline
      preload="metadata"
      src={item.url}
    >
      Your browser does not support this video.
    </video>
  )
}

export function ContentMediaGallery({ media, title = 'Post media', presentation = 'grid' }) {
  const overlayRef = useRef(null)
  const previouslyFocusedElement = useRef(null)
  const [activeIndex, setActiveIndex] = useState(0)
  const [viewerOpen, setViewerOpen] = useState(false)
  const [zoomLevel, setZoomLevel] = useState(1)
  const { layout, visibleItems, hiddenCount } = getContentMediaLayout(media)
  const allItems = Array.isArray(media) ? media : []
  const displayedItems = presentation === 'cards'
    ? allItems.map((item, index) => ({ ...item, index, showHiddenCount: false }))
    : visibleItems
  const itemCount = allItems.length
  const activeItem = allItems[activeIndex]

  useEffect(() => {
    if (!viewerOpen) return undefined

    const previousOverflow = document.body.style.overflow
    document.body.style.overflow = 'hidden'
    overlayRef.current?.focus()

    function handleKeyDown(event) {
      if (event.key === 'Escape') {
        event.preventDefault()
        setViewerOpen(false)
      } else if (itemCount > 1 && event.key === 'ArrowLeft') {
        event.preventDefault()
        setActiveIndex((index) => (index - 1 + itemCount) % itemCount)
        setZoomLevel(1)
      } else if (itemCount > 1 && event.key === 'ArrowRight') {
        event.preventDefault()
        setActiveIndex((index) => (index + 1) % itemCount)
        setZoomLevel(1)
      }
    }

    document.addEventListener('keydown', handleKeyDown)
    return () => {
      document.body.style.overflow = previousOverflow
      document.removeEventListener('keydown', handleKeyDown)
      previouslyFocusedElement.current?.focus?.()
    }
  }, [itemCount, viewerOpen])

  function openViewer(index) {
    previouslyFocusedElement.current = document.activeElement
    setActiveIndex(index)
    setZoomLevel(1)
    setViewerOpen(true)
  }

  function moveViewer(direction) {
    setActiveIndex((index) => (index + direction + allItems.length) % allItems.length)
    setZoomLevel(1)
  }

  if (layout === 'empty') {
    return (
      <div className="flex aspect-video items-center justify-center rounded-xl bg-[#f2f8f4] text-sm font-medium text-[#075a36]">
        No media available
      </div>
    )
  }

  return (
    <>
      <div className={presentation === 'cards'
        ? 'grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-3'
        : `grid auto-rows-fr gap-1 overflow-hidden rounded-xl ${layoutClasses[layout]}`}>
        {displayedItems.map((item) => {
          let positionClass = ''
          if (presentation !== 'cards' && layout === 'featured' && item.index === 0) positionClass = 'row-span-2'
          if (presentation !== 'cards' && layout === 'grid-five' && item.index === 0) {
            positionClass = 'col-span-2 row-span-1 sm:col-span-1 sm:row-span-2'
          }

          return (
            <div
              className={`${presentation === 'cards' ? 'min-w-0' : 'relative min-h-0'} ${positionClass}`}
              key={`${item.id ?? item.url ?? item.index}-${item.index}`}
            >
              <MediaTile item={{ ...item, hiddenCount }} onOpen={openViewer} presentation={presentation} />
            </div>
          )
        })}
      </div>
      {viewerOpen && (
        <div
          aria-label={`${title} gallery`}
          aria-modal="true"
          className="fixed inset-0 z-[1000] grid h-dvh w-full place-items-center overflow-hidden bg-[rgba(8,16,13,0.86)] p-3 text-white sm:p-6"
          onClick={(event) => {
            if (event.target === event.currentTarget) setViewerOpen(false)
          }}
          ref={overlayRef}
          role="dialog"
          tabIndex={-1}
        >
          <div className="relative h-full max-h-[820px] w-full max-w-[1100px] min-h-0 min-w-0 overflow-hidden">
            <div className="absolute inset-x-0 top-0 z-10 flex items-center justify-between gap-4 p-3">
              <p aria-live="polite" className="rounded bg-black/45 px-2 py-1 text-sm">{activeIndex + 1} of {allItems.length}</p>
              <button
                aria-label="Close media viewer"
                className="rounded-full bg-black/45 px-3 py-1 text-2xl hover:bg-black/70 focus-visible:outline-2 focus-visible:outline-white"
                onClick={() => setViewerOpen(false)}
                type="button"
              >
                ×
              </button>
            </div>
            <div className="grid h-full min-h-0 min-w-0 place-items-center overflow-auto">
              <MediaViewerItem item={activeItem} title={title} zoomLevel={zoomLevel} />
            </div>
            {allItems.length > 1 && (
              <>
                <button
                  aria-label="Previous media"
                  className="absolute left-2 top-1/2 z-10 -translate-y-1/2 rounded-full bg-black/60 px-3 py-2 text-xl"
                  onClick={() => moveViewer(-1)}
                  type="button"
                >
                  ‹
                </button>
                <button
                  aria-label="Next media"
                  className="absolute right-2 top-1/2 z-10 -translate-y-1/2 rounded-full bg-black/60 px-3 py-2 text-xl"
                  onClick={() => moveViewer(1)}
                  type="button"
                >
                  ›
                </button>
              </>
            )}
            {activeItem?.kind === 'image' && (
              <div className="absolute bottom-4 left-1/2 z-20 flex -translate-x-1/2 items-center gap-2 rounded-full bg-black/60 p-2 shadow-lg">
                <button
                  aria-label="Zoom out"
                  className="rounded-full px-3 py-1 text-sm hover:bg-white/15 disabled:opacity-40"
                  disabled={zoomLevel <= 1}
                  onClick={() => setZoomLevel((level) => Math.max(1, level - 0.25))}
                  type="button"
                >
                  −
                </button>
                <span aria-live="polite" className="min-w-12 text-center text-xs">{Math.round(zoomLevel * 100)}%</span>
                <button
                  aria-label="Zoom in"
                  className="rounded-full px-3 py-1 text-sm hover:bg-white/15 disabled:opacity-40"
                  disabled={zoomLevel >= 3}
                  onClick={() => setZoomLevel((level) => Math.min(3, level + 0.25))}
                  type="button"
                >
                  +
                </button>
                <button
                  aria-label="Reset zoom"
                  className="rounded-full px-3 py-1 text-xs hover:bg-white/15"
                  disabled={zoomLevel === 1}
                  onClick={() => setZoomLevel(1)}
                  type="button"
                >
                  Reset
                </button>
              </div>
            )}
          </div>
        </div>
      )}
    </>
  )
}
