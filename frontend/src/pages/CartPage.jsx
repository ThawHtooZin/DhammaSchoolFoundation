import { useEffect } from 'react'
import { Link } from 'react-router-dom'
import ItemImage from '../components/ItemImage.jsx'
import PageLayout from '../components/PageLayout.jsx'
import { useFeedback } from '../components/useFeedback.js'
import { useLanguage } from '../i18n/useLanguage.js'
import { formatMmk } from '../shop/products.js'
import { useShop } from '../shop/useShop.js'

export default function CartPage() {
  const showFeedback = useFeedback()
  const { t } = useLanguage()
  const {
    cartItems,
    cartTotal,
    cartStatus,
    cartError,
    cartSaving,
    loadCart,
    setQuantity,
    removeFromCart,
    clearCart,
  } = useShop()

  useEffect(() => {
    const controller = new AbortController()
    void loadCart({ signal: controller.signal })
    return () => controller.abort()
  }, [loadCart])

  function updateQuantity(item, rawValue) {
    const quantity = Number(rawValue)
    if (!Number.isInteger(quantity) || quantity < 1 || quantity > 99) return
    if (item.quantity === quantity) return
    showFeedback(null)
    void setQuantity(item.variantId ? item.cartItemId : item.itemId, quantity, item.variantId)
      .then(() => showFeedback('Cart quantity updated.'))
      .catch(() => {})
  }

  function removeItem(item) {
    showFeedback(null)
    void removeFromCart(item.variantId ? item.cartItemId : item.itemId, item.variantId)
      .then(() => showFeedback('Item removed from your cart.', item.name))
      .catch(() => {})
  }

  function clearItems() {
    if (!window.confirm(t('Remove all items from your cart?'))) return
    showFeedback(null)
    void clearCart()
      .then(() => showFeedback('Cart cleared.'))
      .catch(() => {})
  }

  return (
    <PageLayout title="Cart" breadcrumbItems={['Cart']}>
      <div className="mx-auto max-w-5xl px-4 py-10 sm:px-6">
        {cartStatus === 'idle' || cartStatus === 'loading' ? (
          <div
            role="status"
            className="rounded-2xl border border-green-100 bg-white px-6 py-14 text-center text-gray-600 shadow-sm"
          >
            Loading your cart...
          </div>
        ) : cartStatus === 'error' ? (
          <div className="rounded-2xl border border-red-100 bg-white px-6 py-14 text-center shadow-sm">
            <p role="alert" className="text-gray-700">
              {cartError || 'We could not load your cart. Please try again.'}
            </p>
            <button
              type="button"
              onClick={() => void loadCart()}
              className="mt-5 rounded-lg bg-green-800 px-5 py-2.5 font-semibold text-white hover:bg-green-900"
            >
              Try again
            </button>
          </div>
        ) : cartItems.length === 0 ? (
          <div className="rounded-2xl border border-green-100 bg-white px-6 py-14 text-center shadow-sm">
            {cartError && (
              <p role="alert" className="mb-4 text-sm text-red-700">
                {cartError}
              </p>
            )}
            <h2 className="text-xl font-bold text-green-950">Your cart is empty</h2>
            <p className="mt-2 text-gray-600">Browse the shop to find foundation items.</p>
            <Link
              to="/shop"
              className="mt-6 inline-flex rounded-lg bg-green-800 px-5 py-2.5 font-semibold text-white hover:bg-green-900"
            >
              Browse shop
            </Link>
          </div>
        ) : (
          <>
            {cartError && (
              <p role="alert" className="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
                {cartError}
              </p>
            )}
            <div className="grid gap-6 lg:grid-cols-[minmax(0,1fr)_300px]">
              <section className="space-y-3" aria-label="Items in your cart">
                <div className="flex items-center justify-between px-1">
                  <h2 className="font-semibold text-green-950">Items in your cart</h2>
                  <button
                    type="button"
                    disabled={cartSaving}
                    onClick={clearItems}
                    className="text-sm text-red-700 underline-offset-2 hover:underline disabled:opacity-50"
                  >
                    Clear cart
                  </button>
                </div>
                {cartItems.map((item) => (
                  <article
                    key={item.id}
                    className="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-green-100 bg-white p-5 shadow-sm"
                  >
                    <div className="flex min-w-40 flex-1 items-center gap-4">
                      <ItemImage
                        alt={item.name}
                        className="h-20 w-20 shrink-0 rounded-xl bg-gray-50 object-contain"
                        src={item.imageUrl}
                      />
                      <div>
                        <p className="text-xs font-semibold uppercase tracking-wide text-green-700">
                          {item.category}
                        </p>
                        <h3 className="mt-1 font-semibold text-gray-900">{item.name}</h3>
                        {Object.keys(item.optionValues || {}).length > 0 && <p className="mt-1 text-sm text-gray-600">{Object.entries(item.optionValues).map(([key, value]) => `${key}: ${value}`).join(' · ')}</p>}
                        <p className="mt-1 text-sm text-gray-500">
                          {formatMmk(item.price)} each
                        </p>
                        {!item.isActive && (
                          <p className="mt-1 text-xs font-medium text-red-700">
                            This item is no longer available. Remove it to continue.
                          </p>
                        )}
                      </div>
                    </div>
                    <label className="flex items-center gap-2 text-sm text-gray-600">
                      Quantity
                      <input
                        aria-label={`Quantity for ${item.name}`}
                        className="w-20 rounded-lg border border-gray-300 px-2 py-1.5 text-gray-900"
                        disabled={cartSaving}
                        max="99"
                        min="1"
                        onChange={(event) => updateQuantity(item, event.target.value)}
                        type="number"
                        value={item.quantity}
                      />
                    </label>
                    <div className="text-right">
                      <p className="font-bold text-green-950">
                        {formatMmk(item.subtotal)}
                      </p>
                      <button
                        type="button"
                        aria-label={`Remove ${item.name} from cart`}
                        disabled={cartSaving}
                        onClick={() => removeItem(item)}
                        className="mt-1 inline-flex rounded p-1 text-red-700 hover:bg-red-50 disabled:opacity-50"
                      >
                        <svg
                          aria-hidden="true"
                          className="h-5 w-5"
                          fill="currentColor"
                          viewBox="0 0 24 24"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path d="M20 6h-3.155a.949.949 0 0 0-.064-.125l-1.7-2.124A1.989 1.989 0 0 0 13.519 3h-3.038a1.987 1.987 0 0 0-1.562.75l-1.7 2.125A.949.949 0 0 0 7.155 6H4a1 1 0 0 0 0 2h1v11a2 2 0 0 0 1.994 2h10.011A2 2 0 0 0 19 19V8h1a1 1 0 0 0 0-2zm-9.519-1h3.038l.8 1H9.681zm6.524 14H7V8h10z" />
                          <path d="M14 18a1 1 0 0 1-1-1v-7a1 1 0 0 1 2 0v7a1 1 0 0 1-1 1zM10 18a1 1 0 0 1-1-1v-7a1 1 0 0 1 2 0v7a1 1 0 0 1-1 1z" />
                        </svg>
                      </button>
                    </div>
                  </article>
                ))}
              </section>

              <aside className="h-fit rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
                <h2 className="text-lg font-bold text-green-950">Order summary</h2>
                <div className="mt-5 flex justify-between border-t border-gray-100 pt-4 text-sm">
                  <span className="text-gray-600">Subtotal</span>
                  <span className="font-semibold text-gray-900">{formatMmk(cartTotal)}</span>
                </div>
                <p className="mt-3 text-xs leading-5 text-gray-500">
                  Delivery arrangements will be confirmed by the foundation.
                </p>
                <Link
                  to="/payment"
                  aria-disabled={cartSaving || cartItems.some((item) => !item.isActive)}
                  className={`mt-6 flex justify-center rounded-lg px-5 py-3 font-semibold text-white ${
                    cartSaving || cartItems.some((item) => !item.isActive)
                      ? 'pointer-events-none bg-green-800/50'
                      : 'bg-green-800 hover:bg-green-900'
                  }`}
                >
                  Continue to payment
                </Link>
              </aside>
            </div>
          </>
        )}
      </div>
    </PageLayout>
  )
}
