import { useEffect, useRef, useState } from 'react'
import PageLayout from '../components/PageLayout.jsx'
import ProductArtwork from '../shop/ProductArtwork.jsx'
import { CATEGORIES, formatMmk, PRODUCTS } from '../shop/products.js'
import { useShop } from '../shop/useShop.js'

function ProductCard({ product, quantity, onQuantityChange, onAdd }) {
  return (
    <article className="overflow-hidden rounded-2xl border border-green-100 bg-white p-3 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
      <ProductArtwork category={product.category} variant={product.variant} />
      <div className="px-2 pb-2 pt-4">
        <p className="text-xs font-semibold uppercase tracking-wider text-green-700">
          {product.category}
        </p>
        <h3 className="mt-1 min-h-12 text-base font-semibold leading-6 text-gray-900">
          {product.name}
        </h3>
        <p className="mt-1 text-lg font-bold text-green-950">
          {formatMmk(product.price)}
        </p>
        <div className="mt-4 flex items-center justify-between">
          <span className="text-sm font-medium text-gray-700">Quantity</span>
          <div className="flex items-center rounded-lg border border-gray-200">
            <button
              type="button"
              aria-label={`Decrease quantity for ${product.name}`}
              disabled={quantity <= 1}
              onClick={() => onQuantityChange(quantity - 1)}
              className="px-3 py-2 text-green-900 hover:bg-green-50 disabled:opacity-40"
            >
              −
            </button>
            <input
              aria-label={`Quantity for ${product.name}`}
              className="w-12 border-x border-gray-200 py-2 text-center text-sm text-gray-900 outline-none"
              max="99"
              min="1"
              onChange={(event) => onQuantityChange(Number(event.target.value))}
              type="number"
              value={quantity}
            />
            <button
              type="button"
              aria-label={`Increase quantity for ${product.name}`}
              disabled={quantity >= 99}
              onClick={() => onQuantityChange(quantity + 1)}
              className="px-3 py-2 text-green-900 hover:bg-green-50 disabled:opacity-40"
            >
              +
            </button>
          </div>
        </div>
        <button
          type="button"
          onClick={onAdd}
          className="mt-3 w-full rounded-lg bg-green-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-700 focus:ring-offset-2"
        >
          Add {quantity} to cart
        </button>
      </div>
    </article>
  )
}

export default function ShopPage() {
  const { addToCart } = useShop()
  const [category, setCategory] = useState('All')
  const [search, setSearch] = useState('')
  const [quantities, setQuantities] = useState({})
  const [toast, setToast] = useState(null)
  const toastId = useRef(0)
  const activeToastId = toast?.id
  const searchTerm = search.trim().toLowerCase()
  const products = PRODUCTS.filter(
    (product) =>
      (category === 'All' || product.category === category) &&
      `${product.name} ${product.category} ${product.variant}`
        .toLowerCase()
        .includes(searchTerm),
  )

  function handleAddToCart(product) {
    const quantity = quantities[product.id] || 1
    addToCart(product.id, quantity)
    setToast({
      id: ++toastId.current,
      message:
        quantity === 1
          ? `${product.name} added to your cart.`
          : `${quantity} × ${product.name} added to your cart.`,
      fading: false,
    })
  }

  function changeQuantity(productId, quantity) {
    setQuantities((current) => ({
      ...current,
      [productId]: Math.max(1, Math.min(99, quantity || 1)),
    }))
  }

  useEffect(() => {
    if (activeToastId === undefined) return undefined

    const fadeTimeout = window.setTimeout(() => {
      setToast((current) =>
        current?.id === activeToastId ? { ...current, fading: true } : current,
      )
    }, 2700)
    const removeTimeout = window.setTimeout(() => {
      setToast((current) => (current?.id === activeToastId ? null : current))
    }, 3000)

    return () => {
      window.clearTimeout(fadeTimeout)
      window.clearTimeout(removeTimeout)
    }
  }, [activeToastId])

  return (
    <PageLayout title="Shop" breadcrumbItems={['Shop']}>
      <main className="min-h-[65vh] bg-[#f5f8f4] px-4 py-10 sm:px-6 lg:py-14">
        <div className="mx-auto max-w-7xl">
          <div className="grid gap-6 lg:grid-cols-[220px_minmax(0,1fr)]">
            <aside className="h-fit rounded-2xl border border-green-100 bg-white p-5 shadow-sm">
              <h2 className="text-base font-bold text-green-950">Category</h2>
              <div className="mt-4 flex flex-wrap gap-2 lg:flex-col">
                {CATEGORIES.map((item) => (
                  <button
                    key={item}
                    type="button"
                    aria-pressed={category === item}
                    onClick={() => setCategory(item)}
                    className={`rounded-full px-4 py-2 text-left text-sm transition ${
                      category === item
                        ? 'bg-green-800 text-white'
                        : 'bg-green-50 text-green-900 hover:bg-green-100'
                    }`}
                  >
                    {item}
                  </button>
                ))}
              </div>
            </aside>

            <section aria-labelledby="products-heading">
              <div className="mb-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                  <h2
                    id="products-heading"
                    className="text-2xl font-bold text-green-950"
                  >
                    {category === 'All' ? 'All products' : category}
                  </h2>
                  <p className="mt-1 text-sm text-gray-500">
                    {products.length} items
                  </p>
                </div>
                <label className="w-full sm:max-w-xs">
                  <span className="sr-only">Search products</span>
                  <input
                    className="w-full rounded-xl border border-green-100 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm outline-none placeholder:text-gray-400 focus:border-green-700 focus:ring-2 focus:ring-green-700/20"
                    onChange={(event) => setSearch(event.target.value)}
                    placeholder="Search products..."
                    type="search"
                    value={search}
                  />
                </label>
              </div>

              {products.length === 0 ? (
                <div className="rounded-2xl border border-green-100 bg-white px-6 py-12 text-center text-gray-600">
                  No products match your search.
                </div>
              ) : (
                <div className="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                  {products.map((product) => (
                    <ProductCard
                      key={product.id}
                      product={product}
                      quantity={quantities[product.id] || 1}
                      onQuantityChange={(quantity) =>
                        changeQuantity(product.id, quantity)
                      }
                      onAdd={() => handleAddToCart(product)}
                    />
                  ))}
                </div>
              )}
            </section>
          </div>
        </div>
      </main>
      {toast && (
        <div
          role="status"
          className={`fixed bottom-5 right-5 z-[100] max-w-[calc(100vw-2.5rem)] rounded-xl bg-green-700 px-5 py-4 font-medium text-white shadow-xl transition-all duration-300 ${
            toast.fading
              ? 'translate-y-2 opacity-0'
              : 'translate-y-0 opacity-100'
          }`}
        >
          {toast.message}
        </div>
      )}
    </PageLayout>
  )
}
