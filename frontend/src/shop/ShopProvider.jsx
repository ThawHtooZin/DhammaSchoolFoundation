import { useCallback, useMemo, useState } from 'react'
import { PRODUCTS } from './products.js'
import { ShopContext } from './shopContext.js'

const CART_STORAGE_KEY = 'dsf-shop-cart'
const ORDERS_STORAGE_KEY = 'dsf-shop-orders'

function readStoredArray(key) {
  const storedValue = window.localStorage.getItem(key)
  if (!storedValue) return []

  const value = JSON.parse(storedValue)
  if (!Array.isArray(value)) {
    throw new Error(`Saved shop data for "${key}" is invalid.`)
  }

  return value
}

export function ShopProvider({ children }) {
  const [cart, setCart] = useState(readStoredArray(CART_STORAGE_KEY))
  const [orders, setOrders] = useState(readStoredArray(ORDERS_STORAGE_KEY))

  const cartItems = useMemo(
    () =>
      cart.flatMap((cartItem) => {
        const product = PRODUCTS.find((item) => item.id === cartItem.productId)
        return product ? [{ ...product, quantity: cartItem.quantity }] : []
      }),
    [cart],
  )

  const cartTotal = useMemo(
    () => cartItems.reduce((total, item) => total + item.price * item.quantity, 0),
    [cartItems],
  )

  const updateCart = useCallback((nextCart) => {
    setCart(nextCart)
    window.localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(nextCart))
  }, [])

  const addToCart = useCallback((productId, quantity = 1) => {
    const productExists = PRODUCTS.some((product) => product.id === productId)
    if (!productExists) {
      throw new Error('That product is not available.')
    }
    if (!Number.isInteger(quantity) || quantity < 1) {
      throw new Error('Quantity must be a positive whole number.')
    }

    const existing = cart.find((item) => item.productId === productId)
    updateCart(
      existing
        ? cart.map((item) =>
            item.productId === productId
              ? { ...item, quantity: item.quantity + quantity }
              : item,
          )
        : [...cart, { productId, quantity }],
    )
  }, [cart, updateCart])

  const setQuantity = useCallback((productId, quantity) => {
    if (quantity <= 0) {
      updateCart(cart.filter((item) => item.productId !== productId))
      return
    }

    updateCart(
      cart.map((item) =>
        item.productId === productId ? { ...item, quantity } : item,
      ),
    )
  }, [cart, updateCart])

  const removeFromCart = useCallback((productId) => {
    updateCart(cart.filter((item) => item.productId !== productId))
  }, [cart, updateCart])

  const placeOrder = useCallback(({ receiptFileName }) => {
    if (cartItems.length === 0) {
      throw new Error('Your cart is empty.')
    }

    const order = {
      id: `DSF-${Date.now()}`,
      createdAt: new Date().toISOString(),
      items: cartItems,
      total: cartTotal,
      receiptFileName,
      status: 'Ordered',
    }
    const nextOrders = [order, ...orders]

    setOrders(nextOrders)
    window.localStorage.setItem(ORDERS_STORAGE_KEY, JSON.stringify(nextOrders))
    updateCart([])

    return order
  }, [cartItems, cartTotal, orders, updateCart])

  const value = useMemo(
    () => ({
      cartItems,
      cartTotal,
      orders,
      addToCart,
      setQuantity,
      removeFromCart,
      placeOrder,
    }),
    [cartItems, cartTotal, orders, addToCart, setQuantity, removeFromCart, placeOrder],
  )

  return <ShopContext.Provider value={value}>{children}</ShopContext.Provider>
}
