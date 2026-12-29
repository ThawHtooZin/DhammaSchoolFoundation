import { useEffect, useState } from 'react'
import { Link, useNavigate, useSearchParams } from 'react-router-dom'
import PageLayout from '../components/PageLayout.jsx'
import PaymentMethodLogo from '../components/PaymentMethodLogo.jsx'
import { useFeedback } from '../components/useFeedback.js'
import { checkoutCart } from '../services/cartApi.js'
import { fetchOrder } from '../services/ordersApi.js'
import { fetchPaymentMethods, submitPayment } from '../services/paymentsApi.js'
import { mapApiOrder } from '../shop/commerceMappers.js'
import { formatMmk } from '../shop/products.js'
import { useShop } from '../shop/useShop.js'

const MAX_FILE_SIZE = 15 * 1024 * 1024
const DELIVERY_FIELDS = [
  { name: 'delivery_name', label: 'Delivery name', type: 'text', maxLength: 255 },
  { name: 'phone', label: 'Phone', type: 'tel', maxLength: 32 },
  { name: 'address', label: 'Delivery address', type: 'text', maxLength: 5000 },
  { name: 'township', label: 'Township', type: 'text', maxLength: 255 },
]

export default function PaymentPage() {
  const { cartItems, cartTotal, cartStatus, cartError, loadCart, clearCartAfterCheckout } =
    useShop()
  const navigate = useNavigate()
  const showFeedback = useFeedback()
  const [searchParams, setSearchParams] = useSearchParams()
  const orderId = searchParams.get('order_id')
  const [loadedOrderState, setLoadedOrderState] = useState({
    id: null,
    order: null,
    paymentMethods: [],
  })
  const [selectedMethodId, setSelectedMethodId] = useState('')
  const [delivery, setDelivery] = useState({
    delivery_name: '',
    phone: '',
    address: '',
    township: '',
  })
  const [receipt, setReceipt] = useState(null)
  const [checkoutErrors, setCheckoutErrors] = useState({})
  const [formError, setFormError] = useState('')
  const [flowErrorState, setFlowErrorState] = useState({
    key: '',
    message: '',
  })
  const [submitting, setSubmitting] = useState(false)
  const [retryCount, setRetryCount] = useState(0)
  const orderStateMatchesUrl = loadedOrderState.id === orderId
  const order = orderStateMatchesUrl ? loadedOrderState.order : null
  const paymentMethods = orderStateMatchesUrl ? loadedOrderState.paymentMethods : []
  const flowKey = `${orderId || ''}:${retryCount}`
  const flowError =
    flowErrorState.key === flowKey ? flowErrorState.message : ''
  const flowLoading = Boolean(orderId && !order && !flowError)

  useEffect(() => {
    if (!orderId) {
      const controller = new AbortController()
      Promise.resolve().then(() => {
        if (!controller.signal.aborted) {
          void loadCart({ signal: controller.signal })
        }
      })
      return () => controller.abort()
    }

    const controller = new AbortController()
    Promise.resolve()
      .then(() =>
        Promise.all([
          fetchOrder(orderId, { signal: controller.signal }),
          fetchPaymentMethods({ signal: controller.signal }),
        ]),
      )
      .then(([apiOrder, methods]) => {
        if (controller.signal.aborted) return
        setLoadedOrderState({
          id: orderId,
          order: mapApiOrder(apiOrder),
          paymentMethods: methods,
        })
        setSelectedMethodId((current) =>
          methods.some((method) => String(method.id) === current)
            ? current
            : String(methods[0]?.id || ''),
        )
      })
      .catch((error) => {
        if (controller.signal.aborted || error.name === 'AbortError') return
        setFlowErrorState({
          key: `${orderId}:${retryCount}`,
          message: error.message,
        })
      })

    return () => controller.abort()
  }, [orderId, retryCount, loadCart])

  async function handleCheckout(event) {
    event.preventDefault()
    setFormError('')
    setCheckoutErrors({})
    setSubmitting(true)

    try {
      const createdOrder = await checkoutCart(delivery)
      clearCartAfterCheckout()
      showFeedback('Order placed. Submit your payment slip to continue.')
      setSearchParams({ order_id: String(createdOrder.id) })
    } catch (error) {
      setFormError(error.message)
      setCheckoutErrors(error.errors || {})
    } finally {
      setSubmitting(false)
    }
  }

  function handleReceiptChange(event) {
    const file = event.target.files?.[0]
    setFormError('')

    if (!file) {
      setReceipt(null)
      return
    }

    if (!file.type.startsWith('image/')) {
      setReceipt(null)
      setFormError('Choose an image file for the payment slip.')
      return
    }

    if (file.size > MAX_FILE_SIZE) {
      setReceipt(null)
      setFormError('The payment slip must be 15 MB or smaller.')
      return
    }

    setReceipt(file)
  }

  async function handlePaymentSubmit(event) {
    event.preventDefault()
    setFormError('')

    if (!receipt) {
      setFormError('Please choose a KPay payment slip.')
      return
    }
    if (!selectedMethodId) {
      setFormError('Please select an active payment method.')
      return
    }

    setSubmitting(true)
    try {
      await submitPayment(order.apiId, {
        paymentMethodId: selectedMethodId,
        amount: order.total,
        slip: receipt,
      })
      showFeedback(null)
      navigate('/orders', {
        state: { paymentSubmitted: true, orderNumber: order.id },
      })
    } catch (error) {
      setFormError(error.message)
    } finally {
      setSubmitting(false)
    }
  }

  function handleDeliveryChange(event) {
    const { name, value } = event.target
    setDelivery((current) => ({ ...current, [name]: value }))
  }

  const summaryItems = order?.items || cartItems
  const summaryTotal = order?.total ?? cartTotal
  const canSubmitPayment =
    order && ['pending_payment', 'payment_rejected'].includes(order.statusCode)

  return (
    <PageLayout title="Payment" breadcrumbItems={['Cart', 'Payment']}>
      <div className="mx-auto grid max-w-5xl gap-6 px-4 py-10 sm:px-6 lg:grid-cols-[minmax(0,1fr)_320px]">
        <section className="rounded-2xl border border-green-100 bg-white p-6 shadow-sm sm:p-8">
          {flowLoading ||
          (!orderId && (cartStatus === 'idle' || cartStatus === 'loading')) ? (
            <p role="status" className="py-8 text-center text-gray-600">
              {orderId ? 'Loading your order...' : 'Loading your cart...'}
            </p>
          ) : flowError ? (
            <div className="py-8 text-center">
              <p role="alert" className="text-gray-700">{flowError}</p>
              <button
                type="button"
                onClick={() => setRetryCount((count) => count + 1)}
                className="mt-5 rounded-lg bg-green-800 px-5 py-2.5 font-semibold text-white hover:bg-green-900"
              >
                Try again
              </button>
            </div>
          ) : order && canSubmitPayment ? (
            <form onSubmit={handlePaymentSubmit}>
              <h2 className="text-xl font-bold text-green-950">Pay with KPay</h2>
              <p className="mt-2 text-sm leading-6 text-gray-600">
                Make your payment using an active account below, then upload the payment slip.
              </p>

              {order.canResubmitPayment && (
                <p className="mt-4 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-900">
                  Previous slip rejected: {order.rejectionReason || 'Please submit a new slip.'}
                </p>
              )}

              {paymentMethods.length === 0 ? (
                <p className="mt-5 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-900">
                  No active payment methods are available right now.
                </p>
              ) : (
                <fieldset className="mt-5 space-y-3">
                  <legend className="mb-2 text-sm font-semibold text-gray-800">
                    Choose a payment account
                  </legend>
                  {paymentMethods.map((method) => (
                    <label
                      key={method.id}
                      className="flex cursor-pointer gap-3 rounded-xl border border-green-100 p-4 text-sm shadow-sm"
                    >
                      <input
                        checked={selectedMethodId === String(method.id)}
                        name="payment_method_id"
                        onChange={() => setSelectedMethodId(String(method.id))}
                        type="radio"
                        value={method.id}
                      />
                      <PaymentMethodLogo label={method.name} text={method.logo_text} color={method.logo_color} logoUrl={method.logo_url} />
                      <span>
                        <span className="block font-semibold text-gray-900">{method.name}</span>
                        <span className="mt-1 block text-gray-700">
                          {method.account_name} · {method.phone_number}
                        </span>
                      </span>
                    </label>
                  ))}
                </fieldset>
              )}

              <label className="mt-6 block text-sm font-semibold text-gray-800">
                Payment slip
                <input
                  accept="image/*"
                  className="mt-2 block w-full rounded-lg border border-gray-300 p-3 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-green-100 file:px-3 file:py-2 file:font-semibold file:text-green-900"
                  onChange={handleReceiptChange}
                  required
                  type="file"
                />
              </label>
              {receipt && (
                <p className="mt-2 text-sm text-gray-600">Selected: {receipt.name}</p>
              )}
              {formError && (
                <p role="alert" className="mt-3 text-sm text-red-700">{formError}</p>
              )}
              <button
                type="submit"
                disabled={submitting || paymentMethods.length === 0}
                className="mt-6 w-full rounded-lg bg-green-800 px-5 py-3 font-semibold text-white hover:bg-green-900 disabled:cursor-not-allowed disabled:opacity-50"
              >
                {submitting ? 'Submitting payment...' : 'Submit payment slip'}
              </button>
            </form>
          ) : order ? (
            <div>
              <h2 className="text-xl font-bold text-green-950">Order payment status</h2>
              <p className="mt-3 text-sm leading-6 text-gray-600">
                {order.statusCode === 'payment_submitted'
                  ? 'Your payment slip has been submitted and is waiting for review.'
                  : `This order is ${order.status.toLowerCase()} and is not awaiting payment.`}
              </p>
              <Link
                to="/orders"
                className="mt-6 inline-flex rounded-lg bg-green-800 px-5 py-2.5 font-semibold text-white hover:bg-green-900"
              >
                View orders
              </Link>
            </div>
          ) : cartStatus === 'error' ? (
            <div className="py-8 text-center">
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
            <div className="py-8 text-center">
              <h2 className="text-xl font-bold text-green-950">Your cart is empty</h2>
              <p className="mt-2 text-gray-600">Add items from the shop before checkout.</p>
              <Link
                to="/cart"
                className="mt-6 inline-flex rounded-lg bg-green-800 px-5 py-2.5 font-semibold text-white hover:bg-green-900"
              >
                Return to cart
              </Link>
            </div>
          ) : (
            <form onSubmit={handleCheckout}>
              <h2 className="text-xl font-bold text-green-950">Delivery details</h2>
              <p className="mt-2 text-sm leading-6 text-gray-600">
                Enter the details for your order. The total is calculated securely from your cart.
              </p>
              <div className="mt-5 space-y-4">
                {DELIVERY_FIELDS.map((field) => (
                  <label
                    key={field.name}
                    className="block text-sm font-semibold text-gray-800"
                  >
                    {field.label}
                    <input
                      autoComplete={field.name === 'delivery_name' ? 'name' : undefined}
                      className="mt-2 w-full rounded-lg border border-gray-300 px-3 py-2.5 font-normal text-gray-900 outline-none focus:border-green-700 focus:ring-2 focus:ring-green-700/20"
                      maxLength={field.maxLength}
                      name={field.name}
                      onChange={handleDeliveryChange}
                      required
                      type={field.type}
                      value={delivery[field.name]}
                    />
                    {checkoutErrors[field.name]?.[0] && (
                      <span className="mt-1 block text-xs font-normal text-red-700">
                        {checkoutErrors[field.name][0]}
                      </span>
                    )}
                  </label>
                ))}
              </div>
              {formError && (
                <p role="alert" className="mt-4 text-sm text-red-700">{formError}</p>
              )}
              <button
                type="submit"
                disabled={submitting || cartItems.some((item) => !item.isActive)}
                className="mt-6 w-full rounded-lg bg-green-800 px-5 py-3 font-semibold text-white hover:bg-green-900 disabled:cursor-not-allowed disabled:opacity-50"
              >
                {submitting ? 'Creating order...' : 'Continue to payment'}
              </button>
            </form>
          )}
        </section>

        <aside className="h-fit rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
          <h2 className="text-lg font-bold text-green-950">Order summary</h2>
          <ul className="mt-4 divide-y divide-gray-100">
            {summaryItems.map((item) => (
              <li
                key={item.id}
                className="flex justify-between gap-3 py-3 text-sm"
              >
                <span className="text-gray-700">
                  {item.name} × {item.quantity}
                </span>
                <span className="whitespace-nowrap font-medium text-gray-900">
                  {formatMmk(item.subtotal)}
                </span>
              </li>
            ))}
          </ul>
          <div className="flex justify-between border-t border-gray-100 pt-4 font-bold text-green-950">
            <span>Total</span>
            <span>{formatMmk(summaryTotal)}</span>
          </div>
        </aside>
      </div>
    </PageLayout>
  )
}
