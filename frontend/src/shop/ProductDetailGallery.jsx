import { useState } from 'react'
import ItemImage from '../components/ItemImage.jsx'
import { useLanguage } from '../i18n/useLanguage.js'

export default function ProductDetailGallery({ product, variant }) {
  const { t } = useLanguage()
  const images = variant?.images?.length ? variant.images : [{ id: 'product', url: product.imageUrl, alt: product.name }]
  const [selectedId, setSelectedId] = useState(images[0]?.id)
  const current = images.find((image) => image.id === selectedId) || images[0]

  return (
    <div className="dsf-detail-gallery">
      <div className="dsf-detail-main-image">
        <ItemImage alt={current?.alt || product.name} className="h-full w-full object-contain" src={current?.url} />
      </div>
      {images.length > 1 && (
        <div aria-label={t('Product images')} className="dsf-detail-thumbnails">
          {images.map((image, index) => (
            <button aria-label={`${t('Show product image')} ${index + 1}`} aria-pressed={selectedId === image.id} key={image.id} onClick={() => setSelectedId(image.id)} type="button">
              <ItemImage alt="" className="h-full w-full object-cover" src={image.url} />
            </button>
          ))}
        </div>
      )}
    </div>
  )
}
