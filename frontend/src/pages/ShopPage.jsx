import { useEffect, useMemo, useRef, useState } from 'react'
import ItemImage from '../components/ItemImage.jsx'
import PageLayout from '../components/PageLayout.jsx'
import { useLanguage } from '../i18n/useLanguage.js'
import { formatMmk, mapApiItemToProduct } from '../shop/products.js'
import CategoryNavigation from '../shop/CategoryNavigation.jsx'
import ProductDetailGallery from '../shop/ProductDetailGallery.jsx'
import VariantSelector from '../shop/VariantSelector.jsx'
import { useShop } from '../shop/useShop.js'
import { fetchAllItems, fetchCategories } from '../services/itemsApi.js'

function sameOptions(left = {}, right = {}) {
  const leftEntries = Object.entries(left).sort(([a], [b]) => a.localeCompare(b))
  const rightEntries = Object.entries(right).sort(([a], [b]) => a.localeCompare(b))
  return JSON.stringify(leftEntries) === JSON.stringify(rightEntries)
}

function ProductCard({ product, onOpen, t, language }) {
  const variant = product.variants.find((item) => item.id === product.defaultVariantId)
  const categoryLabel = language === 'my' ? product.categoryNameMm || product.category : product.category
  return (
    <article className="dsf-product-card">
      <button aria-label={`View ${product.name}`} className="dsf-product-card-image" onClick={onOpen} type="button">
        <ItemImage alt={product.name} className="h-full w-full object-contain" src={variant?.images?.[0]?.url || product.imageUrl} />
        <span className="dsf-product-card-action">{t('View product')} <span aria-hidden="true">↗</span></span>
      </button>
      <div className="dsf-product-card-copy">
        <p>{t(categoryLabel)}</p>
        <h3><button onClick={onOpen} type="button">{product.name}</button></h3>
        <span>{formatMmk(variant?.price ?? product.price)}</span>
      </div>
    </article>
  )
}

function ProductDetail({ product, onClose, onAdd, adding, error, t, language }) {
  const defaultVariant = product.variants.find((variant) => variant.isDefault) || product.variants[0]
  const [selection, setSelection] = useState(defaultVariant?.optionValues || {})
  const [quantity, setQuantity] = useState(1)
  const [selectedVariant, setSelectedVariant] = useState(defaultVariant)
  const panelRef = useRef(null)

  useEffect(() => {
    const variant = product.variants.find((item) => sameOptions(item.optionValues, selection))
    if (variant) {
      setSelectedVariant(variant)
      setQuantity((current) => Math.min(current, Math.max(1, variant.stock || 1)))
    }
  }, [product, selection])

  useEffect(() => {
    panelRef.current?.focus()
    const onKeyDown = (event) => { if (event.key === 'Escape') onClose() }
    window.addEventListener('keydown', onKeyDown)
    return () => window.removeEventListener('keydown', onKeyDown)
  }, [onClose])

  function selectOption(group, value) {
    setSelection((current) => ({ ...current, [group]: value }))
  }

  const available = Boolean(selectedVariant?.isActive && selectedVariant.stock > 0)
  const categoryLabel = language === 'my' ? product.categoryNameMm || product.category : product.category

  return (
    <div className="dsf-detail-backdrop" onMouseDown={(event) => { if (event.target === event.currentTarget) onClose() }}>
      <section aria-labelledby="dsf-detail-title" aria-modal="true" className="dsf-detail-panel" ref={panelRef} role="dialog" tabIndex={-1}>
        <button aria-label={t('Close')} className="dsf-detail-close" onClick={onClose} type="button">×</button>
        <ProductDetailGallery key={`${product.id}-${selectedVariant?.id}`} product={product} variant={selectedVariant} />
        <div className="dsf-detail-info">
          <p className="dsf-detail-category">{t(categoryLabel)}</p>
          <h2 id="dsf-detail-title">{product.name}</h2>
          <p className="dsf-detail-price">{formatMmk(selectedVariant?.price ?? product.price)}</p>
          <VariantSelector product={product} selection={selection} onSelect={selectOption} />
          <div className="dsf-purchase-row">
            <label className="dsf-quantity-control"><span>{t('Quantity')}</span><input aria-label={t('Quantity')} max={Math.max(1, selectedVariant?.stock || 1)} min="1" onChange={(event) => setQuantity(Math.max(1, Number(event.target.value) || 1))} type="number" value={quantity} /></label>
            <button disabled={!available || quantity > selectedVariant?.stock || adding} onClick={() => onAdd(product, selectedVariant, quantity)} type="button">{adding ? t('Adding to cart…') : t('Add to cart')}</button>
          </div>
          {!available && <p aria-live="polite" className="dsf-stock-message">{t('Out of stock')}</p>}
          {error && <p aria-live="polite" className="dsf-stock-message">{error}</p>}
        </div>
      </section>
    </div>
  )
}

export default function ShopPage() {
  const { addToCart } = useShop()
  const { t, language } = useLanguage()
  const [items, setItems] = useState([])
  const [categories, setCategories] = useState([])
  const [categoryId, setCategoryId] = useState(null)
  const [status, setStatus] = useState('loading')
  const [errorMessage, setErrorMessage] = useState('')
  const [retryCount, setRetryCount] = useState(0)
  const [search, setSearch] = useState('')
  const [selectedProduct, setSelectedProduct] = useState(null)
  const [toast, setToast] = useState('')
  const [detailError, setDetailError] = useState('')
  const [adding, setAdding] = useState(false)
  const toastId = useRef(0)
  const productsSectionRef = useRef(null)
  const products = useMemo(() => items.map(mapApiItemToProduct).filter((product) =>
    (categoryId === null || product.categoryId === categoryId)
    && `${product.name} ${product.category} ${product.categoryNameMm || ''}`.toLowerCase().includes(search.trim().toLowerCase()),
  ), [items, categoryId, search])
  const selectedCategory = categories.find((category) => category.id === categoryId)
  const listHeading = selectedCategory
    ? (language === 'my' ? selectedCategory.name_mm || selectedCategory.name : selectedCategory.name)
    : t('All items')

  useEffect(() => {
    const controller = new AbortController()
    const options = { signal: controller.signal }
    Promise.all([fetchAllItems(options), fetchCategories(options)]).then(([result, categoryResult]) => {
      if (controller.signal.aborted) return
      setItems(result)
      setCategories(categoryResult)
      setStatus('success')
    }).catch((error) => {
      if (controller.signal.aborted || error.name === 'AbortError') return
      setErrorMessage(error.message)
      setStatus('error')
    })
    return () => controller.abort()
  }, [retryCount])

  async function handleAdd(product, variant, quantity) {
    setAdding(true)
    setDetailError('')
    try {
      await addToCart(product.id, quantity, variant?.id)
      setSelectedProduct(null)
      setToast(`${product.name} added to your cart.`)
      toastId.current += 1
    } catch (error) {
      setDetailError(error.status === 401
        ? t('Please sign in to add items to your cart.')
        : error.status === 422
          ? t('Please choose an available variant and quantity.')
          : error.message)
    } finally {
      setAdding(false)
    }
  }

  function handleCategorySelect(nextCategory) {
    setCategoryId(nextCategory)
    productsSectionRef.current?.scrollIntoView({
      behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
      block: 'start',
    })
  }

  return (
    <PageLayout title={t('Shop')} breadcrumbItems={[t('Shop')]}>
      <main className="dsf-shop-page">
        <div className="dsf-shop-container">
          {status === 'loading' ? <p className="dsf-shop-message" role="status">{t('Loading items…')}</p>
            : status === 'error' ? <div className="dsf-shop-message" role="alert"><p>{errorMessage || t('Unable to load shop items.')}</p><button onClick={() => { setStatus('loading'); setRetryCount((count) => count + 1) }} type="button">{t('Try again')}</button></div>
              : <>
                {categories.length > 0 && <CategoryNavigation categories={categories} selected={categoryId} onSelect={handleCategorySelect} />}
                <section aria-labelledby="dsf-products-heading" className="dsf-product-section" ref={productsSectionRef}>
                  <div className="dsf-product-toolbar">
                    <h2 id="dsf-products-heading">{listHeading}</h2>
                    <label><span className="sr-only">{t('Search products')}</span><input onChange={(event) => setSearch(event.target.value)} placeholder={t('Search products')} type="search" value={search} /></label>
                  </div>
                  {products.length === 0 ? <p className="dsf-shop-message">{t(items.length ? 'No products match your search.' : 'No active items are available right now.')}</p>
                    : <div className="dsf-product-grid">{products.map((product) => <ProductCard key={product.id} onOpen={() => { setDetailError(''); setSelectedProduct(product) }} product={product} t={t} language={language} />)}</div>}
                </section>
              </>}
        </div>
      </main>
      {selectedProduct && <ProductDetail adding={adding} error={detailError} onAdd={handleAdd} onClose={() => setSelectedProduct(null)} product={selectedProduct} t={t} language={language} />}
      {toast && <div className="dsf-shop-toast" key={toastId.current} role="status">{toast}<button aria-label={t('Close')} onClick={() => setToast('')} type="button">×</button></div>}
    </PageLayout>
  )
}
