import { useMemo, useState } from 'react'
import { Link } from 'react-router-dom'
import PageLayout from '../components/PageLayout.jsx'
import ProductArtwork from '../shop/ProductArtwork.jsx'
import { formatMmk } from '../shop/products.js'
import { useShop } from '../shop/useShop.js'

const ORDER_STATUSES = ['All statuses', 'Ordered', 'Delivered']
const ORDER_CATEGORIES = ['All categories', 'Towels', 'Clothing']
const LEGACY_DEMO_STATUS = 'Demo order — not submitted to the foundation'

function getOrderStatus(order) {
  if (!order.status || order.status === LEGACY_DEMO_STATUS) return 'Ordered'
  return order.status
}

export default function OrdersPage() {
  const { orders } = useShop()
  const [statusFilter, setStatusFilter] = useState('All statuses')
  const [categoryFilter, setCategoryFilter] = useState('All categories')
  const [search, setSearch] = useState('')

  const filteredOrders = useMemo(() => {
    const query = search.trim().toLowerCase()

    return orders.filter((order) => {
      const status = getOrderStatus(order)
      const matchesStatus =
        statusFilter === 'All statuses' || status === statusFilter
      const matchesCategory =
        categoryFilter === 'All categories' ||
        order.items.some((item) => item.category === categoryFilter)
      const matchesSearch =
        !query ||
        order.id.toLowerCase().includes(query) ||
        order.items.some((item) => item.name.toLowerCase().includes(query))

      return matchesStatus && matchesCategory && matchesSearch
    })
  }, [orders, statusFilter, categoryFilter, search])

  return (
    <PageLayout title="Orders" breadcrumbItems={['Orders']}>
      <section className="mx-auto max-w-5xl px-4 py-10 sm:px-6">
        <div className="mb-6 rounded-2xl border border-green-100 bg-white p-4 shadow-sm sm:p-5">
          <div className="grid gap-4 sm:grid-cols-3">
            <label className="text-sm font-medium text-gray-700">
              Search orders
              <input
                className="mt-1.5 w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-900 outline-none focus:border-green-700 focus:ring-2 focus:ring-green-700/20"
                onChange={(event) => setSearch(event.target.value)}
                placeholder="Order number or item"
                type="search"
                value={search}
              />
            </label>
            <label className="text-sm font-medium text-gray-700">
              Status
              <select
                className="mt-1.5 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-gray-900 outline-none focus:border-green-700 focus:ring-2 focus:ring-green-700/20"
                onChange={(event) => setStatusFilter(event.target.value)}
                value={statusFilter}
              >
                {ORDER_STATUSES.map((status) => (
                  <option key={status} value={status}>
                    {status}
                  </option>
                ))}
              </select>
            </label>
            <label className="text-sm font-medium text-gray-700">
              Category
              <select
                className="mt-1.5 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-gray-900 outline-none focus:border-green-700 focus:ring-2 focus:ring-green-700/20"
                onChange={(event) => setCategoryFilter(event.target.value)}
                value={categoryFilter}
              >
                {ORDER_CATEGORIES.map((category) => (
                  <option key={category} value={category}>
                    {category}
                  </option>
                ))}
              </select>
            </label>
          </div>
        </div>

        {orders.length === 0 ? (
          <div className="rounded-2xl border border-green-100 bg-white px-6 py-12 text-center shadow-sm">
            <h2 className="text-xl font-bold text-green-950">No orders yet</h2>
            <p className="mt-2 text-gray-600">Your orders will appear here.</p>
            <Link
              to="/shop"
              className="mt-6 inline-flex rounded-lg bg-green-800 px-5 py-2.5 font-semibold text-white hover:bg-green-900"
            >
              Visit the shop
            </Link>
          </div>
        ) : filteredOrders.length === 0 ? (
          <div className="rounded-2xl border border-green-100 bg-white px-6 py-12 text-center shadow-sm">
            <h2 className="text-lg font-bold text-green-950">No matching orders</h2>
            <p className="mt-2 text-gray-600">
              Try changing or clearing your filters.
            </p>
            <button
              type="button"
              onClick={() => {
                setStatusFilter('All statuses')
                setCategoryFilter('All categories')
                setSearch('')
              }}
              className="mt-5 font-semibold text-green-800 underline-offset-2 hover:underline"
            >
              Clear filters
            </button>
          </div>
        ) : (
          <div className="space-y-4">
            {filteredOrders.map((order) => {
              const status = getOrderStatus(order)

              return (
                <article
                  key={order.id}
                  className="rounded-2xl border border-green-100 bg-white p-5 shadow-sm sm:p-6"
                >
                  <div className="flex flex-wrap items-start justify-between gap-3 border-b border-gray-100 pb-4">
                    <div>
                      <h2 className="font-bold text-green-950">{order.id}</h2>
                      <p className="mt-1 text-sm text-gray-500">
                        {new Date(order.createdAt).toLocaleString()}
                      </p>
                    </div>
                    <span className="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-800">
                      {status}
                    </span>
                  </div>
                  <ul className="divide-y divide-gray-100">
                    {order.items.map((item) => (
                      <li
                        key={item.id}
                        className="flex items-center justify-between gap-4 py-3 text-sm"
                      >
                        <div className="flex min-w-0 items-center gap-3">
                          <div className="w-16 shrink-0">
                            <ProductArtwork
                              category={item.category}
                              compact
                              variant={item.variant}
                            />
                          </div>
                          <div className="min-w-0">
                            <p className="text-gray-800">
                              {item.name} × {item.quantity}
                            </p>
                            <p className="mt-0.5 text-xs text-gray-500">
                              {item.category}
                            </p>
                          </div>
                        </div>
                        <span className="font-medium text-gray-900">
                          {formatMmk(item.price * item.quantity)}
                        </span>
                      </li>
                    ))}
                  </ul>
                  <div className="flex justify-between border-t border-gray-100 pt-4 font-bold text-green-950">
                    <span>Total</span>
                    <span>{formatMmk(order.total)}</span>
                  </div>
                  {order.receiptFileName && (
                    <p className="mt-3 text-xs text-gray-500">
                      Selected receipt: {order.receiptFileName}
                    </p>
                  )}
                </article>
              )
            })}
          </div>
        )}
      </section>
    </PageLayout>
  )
}
