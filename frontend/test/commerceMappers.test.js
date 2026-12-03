import assert from 'node:assert/strict'
import test from 'node:test'
import { mapApiCart, mapApiOrder } from '../src/shop/commerceMappers.js'

test('maps cart resources into the existing cart item shape and preserves server totals', () => {
  const cart = mapApiCart({
    id: 4,
    subtotal: 24000,
    items: [
      {
        item_id: 8,
        name: 'School book',
        category: 'Books',
        image_url: 'https://example.test/book.jpg',
        is_active: true,
        unit_price: 12000,
        quantity: 2,
        subtotal: 24000,
      },
    ],
  })

  assert.equal(cart.items[0].id, 8)
  assert.equal(cart.items[0].category, 'Books')
  assert.equal(cart.items[0].imageUrl, 'https://example.test/book.jpg')
  assert.equal(cart.items[0].subtotal, 24000)
  assert.equal(cart.subtotal, 24000)
})

test('maps order snapshots and status into the existing Orders screen shape', () => {
  const order = mapApiOrder({
    id: 14,
    order_number: 'DSF-ORDER-14',
    status: 'payment_rejected',
    created_at: '2026-12-03T10:00:00Z',
    total_amount: 18000,
    rejection_reason: 'Please upload a clearer slip.',
    items: [
      {
        id: 20,
        item_id: 5,
        item_name: 'Uniform',
        category: 'Clothing',
        unit_price: 9000,
        quantity: 2,
        subtotal: 18000,
      },
    ],
    payments: [],
  })

  assert.equal(order.apiId, 14)
  assert.equal(order.id, 'DSF-ORDER-14')
  assert.equal(order.status, 'Payment Rejected')
  assert.equal(order.canResubmitPayment, true)
  assert.equal(order.items[0].category, 'Clothing')
  assert.equal(order.items[0].subtotal, 18000)
})

test('rejects malformed commerce resources instead of substituting demo state', () => {
  assert.throws(() => mapApiCart({ items: [], subtotal: '0' }), /unsupported cart/)
  assert.throws(() => mapApiOrder({}), /unsupported order/)
})
