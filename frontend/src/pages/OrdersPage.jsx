import { useCallback, useEffect, useMemo, useState } from 'react'
import { Link, useLocation } from 'react-router-dom'
import PageLayout from '../components/PageLayout.jsx'
import { useFeedback } from '../components/useFeedback.js'
import { useLanguage } from '../i18n/useLanguage.js'
import { cancelOrder as requestCancelOrder, fetchAllOrders } from '../services/ordersApi.js'
import ProductArtwork from '../shop/ProductArtwork.jsx'
import { mapApiOrder } from '../shop/commerceMappers.js'
import { formatMmk } from '../shop/products.js'

export default function OrdersPage() {
  const location = useLocation()
  const showFeedback = useFeedback()
  const { t } = useLanguage()
  const [orders, setOrders] = useState([])
  const [loading, setLoading] = useState(true)
  const [loadError, setLoadError] = useState('')
  const [actionError, setActionError] = useState('')
  const [cancelingOrderId, setCancelingOrderId] = useState(null)
  const [statusFilter, setStatusFilter] = useState('All statuses')
  const [categoryFilter, setCategoryFilter] = useState('All categories')
  const [search, setSearch] = useState('')

  const loadOrders = useCallback(async ({ signal } = {}) => {
    setLoading(true)
    setLoadError('')

    try {
      const apiOrders = await fetchAllOrders({ signal })
      if (signal?.aborted) return
      setOrders(apiOrders.map(mapApiOrder))
    } catch (error) {
      if (signal?.aborted || error.name === 'AbortError') return
      setLoadError(error.message)
      setOrders([])
    } finally {
      if (!signal?.aborted) setLoading(false)
    }
  }, [])

  useEffect(() => {
    const controller = new AbortController()
    const timer = window.setTimeout(
      () => void loadOrders({ signal: controller.signal }),
      0,
    )
    return () => {
      window.clearTimeout(timer)
      controller.abort()
    }
  }, [loadOrders])

  const statusOptions = useMemo(
    () => ['All statuses', ...new Set(orders.map((order) => order.status))],
    [orders],
  )
  const categoryOptions = useMemo(
    () => [
      'All categories',
      ...new Set(orders.flatMap((order) => order.items.map((item) => item.category))),
    ],
    [orders],
  )

  const filteredOrders = useMemo(() => {
    const query = search.trim().toLowerCase()

    return orders.filter((order) => {
      const matchesStatus =
        statusFilter === 'All statuses' || order.status === statusFilter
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

  async function handleCancel(order) {
    if (!window.confirm(t('Cancel order {order}?').replace('{order}', order.id))) return

    setCancelingOrderId(order.apiId)
    setActionError('')
    try {
      await requestCancelOrder(order.apiId)
      showFeedback('Order cancelled.', order.id)
      await loadOrders()
    } catch (error) {
      setActionError(error.message)
    } finally {
      setCancelingOrderId(null)
    }
  }

  return (
    <PageLayout title="Orders" breadcrumbItems={['Orders']}>
      <section className="mx-auto max-w-5xl px-4 py-10 sm:px-6">
        {location.state?.paymentSubmitted && (
          <p role="status" className="mb-5 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-900">
            {t('Payment slip submitted for order {order}. It is pending review.').replace('{order}', location.state.orderNumber)}
          </p>
        )}
        {actionError && (
          <p role="alert" className="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
            {actionError}
          </p>
        )}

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
                {statusOptions.map((status) => (
                  <option key={status} value={status}>{status}</option>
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
                {categoryOptions.map((category) => (
                  <option key={category} value={category}>{category}</option>
                ))}
              </select>
            </label>
          </div>
        </div>

        {loading ? (
          <div role="status" className="rounded-2xl border border-green-100 bg-white px-6 py-12 text-center text-gray-600 shadow-sm">
            Loading your orders...
          </div>
        ) : loadError ? (
          <div className="rounded-2xl border border-red-100 bg-white px-6 py-12 text-center shadow-sm">
            <p role="alert" className="text-gray-700">{loadError}</p>
            <button
              type="button"
              onClick={() => void loadOrders()}
              className="mt-5 rounded-lg bg-green-800 px-5 py-2.5 font-semibold text-white hover:bg-green-900"
            >
              Try again
            </button>
          </div>
        ) : orders.length === 0 ? (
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
            {filteredOrders.map((order) => (
              <article
                key={order.apiId}
                className="rounded-2xl border border-green-100 bg-white p-5 shadow-sm sm:p-6"
              >
                <div className="flex flex-wrap items-start justify-between gap-3 border-b border-gray-100 pb-4">
                  <div>
                    <h2 className="font-bold text-green-950">{order.id}</h2>
                    <p className="mt-1 text-sm text-gray-500">
                      {new Date(order.createdAt).toLocaleString()}
                    </p>
                  </div>
                  <div className="flex items-center gap-3">
                    <span className="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-800">
                      {order.status}
                    </span>
                    {order.canCancel && (
                      <button
                        type="button"
                        disabled={cancelingOrderId === order.apiId}
                        onClick={() => void handleCancel(order)}
                        className="text-sm text-red-700 underline-offset-2 hover:underline disabled:opacity-50"
                      >
                        {cancelingOrderId === order.apiId ? 'Cancelling...' : 'Cancel order'}
                      </button>
                    )}
                  </div>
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
                            {Object.keys(item.optionValues || {}).length > 0 && <span className="mt-1 block text-xs text-gray-500">{Object.entries(item.optionValues).map(([key, value]) => `${key}: ${value}`).join(' · ')}</span>}
                          </p>
                          <p className="mt-0.5 text-xs text-gray-500">{item.category}</p>
                        </div>
                      </div>
                      <span className="font-medium text-gray-900">
                        {formatMmk(item.subtotal)}
                      </span>
                    </li>
                  ))}
                </ul>
                <div className="flex justify-between border-t border-gray-100 pt-4 font-bold text-green-950">
                  <span>Total</span>
                  <span>{formatMmk(order.total)}</span>
                </div>
                {order.payments.length > 0 && (
                  <div className="mt-4 border-t border-gray-100 pt-4">
                    <h3 className="text-sm font-semibold text-gray-800">Payment history</h3>
                    <ul className="mt-2 space-y-2">
                      {order.payments.map((payment) => (
                        <li key={payment.id} className="text-sm text-gray-600">
                          <span>{payment.status.replaceAll('_', ' ')}</span>
                          {payment.rejection_reason && (
                            <span>: {payment.rejection_reason}</span>
                          )}
                        </li>
                      ))}
                    </ul>
                  </div>
                )}
                {order.canResubmitPayment && (
                  <Link
                    to={`/payment?order_id=${order.apiId}`}
                    className="mt-4 inline-flex rounded-lg bg-green-800 px-4 py-2 font-semibold text-white hover:bg-green-900"
                  >
                    Resubmit payment slip
                  </Link>
                )}
              </article>
            ))}
          </div>
        )}
      </section>
    </PageLayout>
  )
}
