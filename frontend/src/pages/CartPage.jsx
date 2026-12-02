import { Link } from 'react-router-dom'
import PageLayout from '../components/PageLayout.jsx'
import { formatMmk } from '../shop/products.js'
import { useShop } from '../shop/useShop.js'

export default function CartPage() {
  const { cartItems, cartTotal, setQuantity, removeFromCart } = useShop()

  return (
    <PageLayout title="Cart" breadcrumbItems={['Cart']}>
      <div className="mx-auto max-w-5xl px-4 py-10 sm:px-6">
        {cartItems.length === 0 ? (
          <div className="rounded-2xl border border-green-100 bg-white px-6 py-14 text-center shadow-sm">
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
          <div className="grid gap-6 lg:grid-cols-[minmax(0,1fr)_300px]">
            <section className="space-y-3" aria-label="Items in your cart">
              {cartItems.map((item) => (
                <article
                  key={item.id}
                  className="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-green-100 bg-white p-5 shadow-sm"
                >
                  <div className="min-w-40 flex-1">
                    <p className="text-xs font-semibold uppercase tracking-wide text-green-700">
                      {item.category}
                    </p>
                    <h2 className="mt-1 font-semibold text-gray-900">{item.name}</h2>
                    <p className="mt-1 text-sm text-gray-500">{formatMmk(item.price)} each</p>
                  </div>
                  <label className="flex items-center gap-2 text-sm text-gray-600">
                    Quantity
                    <input
                      aria-label={`Quantity for ${item.name}`}
                      className="w-20 rounded-lg border border-gray-300 px-2 py-1.5 text-gray-900"
                      max="99"
                      min="1"
                      onChange={(event) =>
                        setQuantity(item.id, Number(event.target.value))
                      }
                      type="number"
                      value={item.quantity}
                    />
                  </label>
                  <div className="text-right">
                    <p className="font-bold text-green-950">
                      {formatMmk(item.price * item.quantity)}
                    </p>
                    <button
                      type="button"
                      onClick={() => removeFromCart(item.id)}
                      className="mt-1 text-sm text-red-700 underline-offset-2 hover:underline"
                    >
                      Remove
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
                className="mt-6 flex justify-center rounded-lg bg-green-800 px-5 py-3 font-semibold text-white hover:bg-green-900"
              >
                Continue to payment
              </Link>
            </aside>
          </div>
        )}
      </div>
    </PageLayout>
  )
}
