import DeafultLayout from '@/Layouts/DeafultLayout'
import { Link, router } from '@inertiajs/react'
import React, { useEffect, useState } from 'react'
import { loadCart, saveCart } from '@/Components/cartStorage'

function Checkout() {
  const [cartItems, setCartItems] = useState(loadCart)
  const [paymentMethod, setPaymentMethod] = useState('cash_on_delivery')
  const [processing, setProcessing] = useState(false)
  const [errors, setErrors] = useState({})
  const [orderConfirmation, setOrderConfirmation] = useState(null)

  useEffect(() => {
    saveCart(cartItems)
  }, [cartItems])

  const updateQuantity = (productId, change) => {
    setCartItems((items) =>
      items
        .map((item) =>
          item.id === productId ? { ...item, quantity: item.quantity + change } : item
        )
        .filter((item) => item.quantity > 0)
    )
  }

  const subtotal = cartItems.reduce((total, item) => total + item.price * item.quantity, 0)
  const total = subtotal
  const cartError = errors.items || Object.entries(errors).find(([key]) => key.startsWith('items.'))?.[1]

  const handleSubmit = (event) => {
    event.preventDefault()
    setProcessing(true)
    setErrors({})

    const formData = new FormData(event.currentTarget)
    const orderData = Object.fromEntries(formData.entries())
    orderData.payment_method = paymentMethod
    orderData.items = cartItems.map((item) => ({
      id: item.id,
      quantity: item.quantity,
    }))

    router.post(route('orders.store'), orderData, {
      preserveScroll: true,
      onSuccess: (page) => {
        setOrderConfirmation(page.props.flash?.order_confirmation)
        setCartItems([])
      },
      onError: (validationErrors) => setErrors(validationErrors),
      onFinish: () => setProcessing(false),
    })
  }

  return (
    <div>
      <section className="checkout-page">
        <div className="container">
          <div className="text-center checkout-intro">
            <span className="slbl">Almost there</span>
            <h1 className="stitle">Complete Your <span>Order</span></h1>
            <div className="sline" />
            <p className="sdesc mx-auto">Add your contact details and review your order.</p>
          </div>

          <div className="row g-4 align-items-start">
            <div className="col-lg-7">
              {orderConfirmation && (
                <div className="checkout-order-confirmation" role="status">
                  <i className="fas fa-circle-check" />
                  <span>
                    <strong>Order #{orderConfirmation.number} placed</strong>
                    <small>Total: ${Number(orderConfirmation.total).toFixed(2)} · The kitchen has received your order.</small>
                  </span>
                </div>
              )}
              <form className="checkout-form-card" onSubmit={handleSubmit}>
                <div className="checkout-section-heading">
                  <span>01</span>
                  <div>
                    <h2>Contact information</h2>
                    <p>We’ll use these details for your order updates.</p>
                  </div>
                </div>

                <div className="row g-3">
                  <div className="col-sm-6">
                    <label className="flbl" htmlFor="checkout-name">Full name *</label>
                    <input className="fctrl" id="checkout-name" name="name" autoComplete="name" placeholder="Your name" required />
                    {errors.name && <small className="checkout-field-error">{errors.name}</small>}
                  </div>
                  <div className="col-sm-6">
                    <label className="flbl" htmlFor="checkout-phone">Phone number *</label>
                    <input className="fctrl" id="checkout-phone" name="phone" type="tel" autoComplete="tel" placeholder="+1 (555) 000-0000" required />
                    {errors.phone && <small className="checkout-field-error">{errors.phone}</small>}
                  </div>
                  <div className="col-sm-6">
                    <label className="flbl" htmlFor="checkout-email">Email address *</label>
                    <input className="fctrl" id="checkout-email" name="email" type="email" autoComplete="email" placeholder="you@example.com" required />
                    {errors.email && <small className="checkout-field-error">{errors.email}</small>}
                  </div>
                  <div className="col-sm-6">
                    <label className="flbl" htmlFor="checkout-table">Table number *</label>
                    <select className="fctrl" id="checkout-table" name="table_number" defaultValue="" required>
                      <option value="" disabled>Select a table</option>
                      {Array.from({ length: 20 }, (_, index) => index + 1).map((tableNumber) => (
                        <option value={tableNumber} key={tableNumber}>Table {tableNumber}</option>
                      ))}
                    </select>
                    {errors.table_number && <small className="checkout-field-error">{errors.table_number}</small>}
                  </div>
                </div>

                <div className="checkout-section-heading checkout-second-heading">
                  <span>02</span>
                  <div>
                    <h2>Payment method</h2>
                    <p>Choose how you’d like to pay.</p>
                  </div>
                </div>
                <label className={`checkout-payment-option ${paymentMethod === 'cash_on_delivery' ? 'selected' : ''}`}>
                  <input
                    type="radio"
                    name="payment_method"
                    value="cash_on_delivery"
                    checked={paymentMethod === 'cash_on_delivery'}
                    onChange={() => setPaymentMethod('cash_on_delivery')}
                  />
                  <span className="checkout-payment-icon"><i className="fas fa-money-bill-wave" /></span>
                  <span>
                    <strong>Cash on delivery</strong>
                    <small>Pay when your order arrives</small>
                  </span>
                  {paymentMethod === 'cash_on_delivery' && <i className="fas fa-check-circle checkout-payment-check" />}
                </label>
                <label className={`checkout-payment-option checkout-online-payment ${paymentMethod === 'online_payment' ? 'selected' : ''}`}>
                  <input
                    type="radio"
                    name="payment_method"
                    value="online_payment"
                    checked={paymentMethod === 'online_payment'}
                    onChange={() => setPaymentMethod('online_payment')}
                  />
                  <span className="checkout-payment-icon"><i className="fas fa-credit-card" /></span>
                  <span>
                    <strong>Online payment</strong>
                    <small>Card or supported online wallet</small>
                  </span>
                  {paymentMethod === 'online_payment' && <i className="fas fa-check-circle checkout-payment-check" />}
                </label>
                <p className="checkout-payment-note">
                  {paymentMethod === 'online_payment'
                    ? 'Online payment is not connected yet. The order will be saved as unpaid.'
                    : 'Cash on delivery is available. Payment is due when your order arrives.'}
                </p>

                {cartError && <p className="checkout-notice" role="alert">{cartError}</p>}
                <button className="checkout-submit" type="submit" disabled={cartItems.length === 0 || processing}>
                  {processing ? 'Placing order...' : 'Place order'} <i className="fas fa-arrow-right" />
                </button>
                <p className="checkout-secure-note"><i className="fas fa-lock" /> Card details are not collected. Online payments are not processed yet.</p>
              </form>
            </div>

            <div className="col-lg-5">
              <aside className="checkout-summary">
                <div className="checkout-summary-heading">
                  <div>
                    <span className="slbl">Order summary</span>
                    <h2>Your items</h2>
                  </div>
                  <span className="checkout-item-count">
                    {cartItems.reduce((count, item) => count + item.quantity, 0)}
                  </span>
                </div>

                {cartItems.length === 0 ? (
                  <div className="checkout-empty">
                    <i className="fas fa-shopping-basket" />
                    <p>Your cart is empty.</p>
                    <Link href="/menu" className="checkout-back-link">Browse the menu</Link>
                  </div>
                ) : (
                  <>
                    <div className="checkout-items">
                      {cartItems.map((item) => (
                        <div className="checkout-item" key={item.id}>
                          <img src={item.image} alt={item.title} />
                          <div className="checkout-item-details">
                            <strong>{item.title}</strong>
                            <span>${item.price.toFixed(2)} each</span>
                            <div className="menu-cart-quantity">
                              <button type="button" aria-label={`Remove one ${item.title}`} onClick={() => updateQuantity(item.id, -1)}>-</button>
                              <span>{item.quantity}</span>
                              <button type="button" aria-label={`Add one ${item.title}`} onClick={() => updateQuantity(item.id, 1)}>+</button>
                            </div>
                          </div>
                          <strong className="checkout-item-price">${(item.price * item.quantity).toFixed(2)}</strong>
                        </div>
                      ))}
                    </div>
                    <div className="checkout-costs">
                      <div><span>Subtotal</span><span>${subtotal.toFixed(2)}</span></div>
                      <div className="checkout-total"><strong>Total</strong><strong>${total.toFixed(2)}</strong></div>
                    </div>
                    <p className="checkout-delivery-estimate"><i className="fas fa-clock" /> Branch service and tax charges, if any, are calculated at checkout.</p>
                  </>
                )}
              </aside>
              <Link href="/menu" className="checkout-back-menu"><i className="fas fa-arrow-left" /> Back to menu</Link>
            </div>
          </div>
        </div>
      </section>
    </div>
  )
}

Checkout.layout = (page) => <DeafultLayout children={page} />

export default Checkout
