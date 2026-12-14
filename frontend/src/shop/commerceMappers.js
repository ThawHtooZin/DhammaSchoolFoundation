const ORDER_STATUS_LABELS = {
  pending_payment: 'Ordered',
  payment_submitted: 'Payment Submitted',
  payment_approved: 'Payment Approved',
  payment_rejected: 'Payment Rejected',
  processing: 'Processing',
  delivered: 'Delivered',
  cancelled: 'Cancelled',
}

export function mapApiCart(cart) {
  if (!cart || !Array.isArray(cart.items) || !Number.isInteger(cart.subtotal)) {
    throw new Error('The server returned an unsupported cart response.')
  }

  return {
    id: cart.id,
    subtotal: cart.subtotal,
    items: cart.items.map((item) => {
      if (
        !Number.isInteger(item.item_id) ||
        !Number.isInteger(item.unit_price) ||
        !Number.isInteger(item.quantity) ||
        !Number.isInteger(item.subtotal)
      ) {
        throw new Error('The server returned an unsupported cart item.')
      }

      return {
        id: item.cart_item_id || item.item_id,
        cartItemId: item.cart_item_id || item.item_id,
        itemId: item.item_id,
        variantId: item.variant_id,
        optionValues: item.option_values || {},
        name: item.name,
        category: item.category,
        imageUrl: item.image_url,
        isActive: item.is_active,
        price: item.unit_price,
        quantity: item.quantity,
        subtotal: item.subtotal,
      }
    }),
  }
}

export function mapApiOrder(order) {
  if (!order || !Array.isArray(order.items) || !Array.isArray(order.payments)) {
    throw new Error('The server returned an unsupported order response.')
  }

  return {
    apiId: order.id,
    id: order.order_number,
    status: ORDER_STATUS_LABELS[order.status] || order.status,
    statusCode: order.status,
    createdAt: order.created_at,
    total: order.total_amount,
    rejectionReason: order.rejection_reason,
    canCancel: ['pending_payment', 'payment_submitted'].includes(order.status),
    canResubmitPayment: order.status === 'payment_rejected',
    items: order.items.map((item) => ({
      id: item.id,
      itemId: item.item_id,
      variantId: item.variant_id,
      optionValues: item.option_values || {},
      name: item.item_name,
      category: item.category || 'Uncategorized',
      variant: item.category || 'Uncategorized',
      price: item.unit_price,
      quantity: item.quantity,
      subtotal: item.subtotal,
    })),
    payments: order.payments,
  }
}
