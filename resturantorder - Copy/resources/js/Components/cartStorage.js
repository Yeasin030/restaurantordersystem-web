const CART_STORAGE_KEY = 'restaurant-order-cart'

export function loadCart() {
  if (typeof window === 'undefined') return []

  const savedCart = window.localStorage.getItem(CART_STORAGE_KEY)
  return savedCart ? JSON.parse(savedCart) : []
}

export function saveCart(items) {
  if (typeof window !== 'undefined') {
    window.localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(items))
  }
}
