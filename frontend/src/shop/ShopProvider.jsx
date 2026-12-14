import { useCallback, useMemo, useState } from 'react'
import {
  addCartItem as requestAddCartItem,
  clearCart as requestClearCart,
  fetchCart,
  removeCartItem as requestRemoveCartItem,
  updateCartItem as requestUpdateCartItem,
} from '../services/cartApi.js'
import { mapApiCart } from './commerceMappers.js'
import { ShopContext } from './shopContext.js'

export function ShopProvider({ children }) {
  const [cart, setCart] = useState(null)
  const [cartStatus, setCartStatus] = useState('idle')
  const [cartError, setCartError] = useState('')
  const [cartSaving, setCartSaving] = useState(false)

  const cartItems = useMemo(() => cart?.items || [], [cart])
  const cartTotal = cart?.subtotal || 0

  const loadCart = useCallback(async ({ signal } = {}) => {
    setCartStatus('loading')
    setCartError('')

    try {
      const currentCart = mapApiCart(await fetchCart({ signal }))
      setCart(currentCart)
      setCartStatus('ready')
      return currentCart
    } catch (error) {
      if (signal?.aborted || error?.name === 'AbortError') return null
      setCartStatus('error')
      setCartError(error.message)
      return null
    }
  }, [])

  const mutateCart = useCallback(async (request) => {
    setCartSaving(true)
    setCartError('')

    try {
      const nextCart = mapApiCart(await request())
      setCart(nextCart)
      setCartStatus('ready')
      return nextCart
    } catch (error) {
      setCartError(error.message)
      throw error
    } finally {
      setCartSaving(false)
    }
  }, [])

  const addToCart = useCallback(
    (itemId, quantity = 1, variantId = null) => {
      if (!Number.isInteger(quantity) || quantity < 1) {
        return Promise.reject(new Error('Quantity must be a positive whole number.'))
      }

      return mutateCart(() => requestAddCartItem(itemId, quantity, variantId))
    },
    [mutateCart],
  )

  const setQuantity = useCallback(
    (itemId, quantity, variantId = null) => {
      if (!Number.isInteger(quantity) || quantity < 1) {
        return Promise.reject(new Error('Quantity must be a positive whole number.'))
      }

      return mutateCart(() => requestUpdateCartItem(itemId, quantity, variantId))
    },
    [mutateCart],
  )

  const removeFromCart = useCallback(
    (itemId, variantId = null) => mutateCart(() => requestRemoveCartItem(itemId, variantId)),
    [mutateCart],
  )

  const clearCart = useCallback(
    () => mutateCart(() => requestClearCart()),
    [mutateCart],
  )

  const clearCartAfterCheckout = useCallback(() => {
    setCart((currentCart) =>
      currentCart ? { ...currentCart, items: [], subtotal: 0 } : currentCart,
    )
    setCartStatus('ready')
    setCartError('')
  }, [])

  const value = useMemo(
    () => ({
      cartItems,
      cartTotal,
      cartStatus,
      cartError,
      cartSaving,
      loadCart,
      addToCart,
      setQuantity,
      removeFromCart,
      clearCart,
      clearCartAfterCheckout,
    }),
    [
      cartItems,
      cartTotal,
      cartStatus,
      cartError,
      cartSaving,
      loadCart,
      addToCart,
      setQuantity,
      removeFromCart,
      clearCart,
      clearCartAfterCheckout,
    ],
  )

  return <ShopContext.Provider value={value}>{children}</ShopContext.Provider>
}
