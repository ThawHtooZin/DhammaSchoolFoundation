import { useState } from 'react'

const FALLBACK_IMAGE = '/images/item-placeholder.svg'

export default function ItemImage({ src, alt, className = '' }) {
  const originalSource = src || FALLBACK_IMAGE
  const [failedSource, setFailedSource] = useState(null)
  const imageSource =
    failedSource === originalSource ? FALLBACK_IMAGE : originalSource

  function handleError() {
    if (originalSource !== FALLBACK_IMAGE) {
      setFailedSource(originalSource)
    }
  }

  return (
    <img
      alt={alt}
      className={className}
      decoding="async"
      loading="lazy"
      onError={handleError}
      src={imageSource}
    />
  )
}
