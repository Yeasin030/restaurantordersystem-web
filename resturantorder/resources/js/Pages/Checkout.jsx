import DeafultLayout from '@/Layouts/DeafultLayout'
import { Link } from '@inertiajs/react'
import React, { useEffect, useState } from 'react'
import { loadCart, saveCart } from '@/Components/cartStorage'

function Checkout() {
  const [cartItems, setCartItems] = useState(loadCart)
  const [notice, setNotice] = useState('')
  const [paymentMethod, setPaymentMethod] = useState('cash_on_delivery')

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
  const deliveryFee = cartItems.length > 0 ? 2.5 : 0
  const total = subtotal + deliveryFee

  const handleSubmit = (event) => {
    event.preventDefault()
    setNotice('This checkout demo does not submit your contact details or payment. Your cart remains saved in this browser.')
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
                  </div>
                  <div className="col-sm-6">
                    <label className="flbl" htmlFor="checkout-phone">Phone number *</label>
                    <input className="fctrl" id="checkout-phone" name="phone" type="tel" autoComplete="tel" placeholder="+1 (555) 000-0000" required />
                  </div>
                  <div className="col-sm-6">
                    <label className="flbl" htmlFor="checkout-email">Email address *</label>
                    <input className="fctrl" id="checkout-email" name="email" type="email" autoComplete="email" placeholder="you@example.com" required />
                  </div>
                  <div className="col-sm-6">
                    <label className="flbl" htmlFor="checkout-table">Table number *</label>
                    <select className="fctrl" id="checkout-table" name="table_number" defaultValue="" required>
                      <option value="" disabled>Select a table</option>
                      {Array.from({ length: 20 }, (_, index) => index + 1).map((tableNumber) => (
                        <option value={tableNumber} key={tableNumber}>Table {tableNumber}</option>
                      ))}
                    </select>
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
                    ? 'Online payment is not connected yet. No payment will be collected.'
                    : 'Cash on delivery is available. Order submission is not connected yet.'}
                </p>

                {notice && <p className="checkout-notice" role="status">{notice}</p>}
                <button className="checkout-submit" type="submit" disabled={cartItems.length === 0}>
                  Place order <i className="fas fa-arrow-right" />
                </button>
                <p className="checkout-secure-note"><i className="fas fa-lock" /> This demo does not save or send your payment details.</p>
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
                      <div><span>Delivery</span><span>${deliveryFee.toFixed(2)}</span></div>
                      <div className="checkout-total"><strong>Total</strong><strong>${total.toFixed(2)}</strong></div>
                    </div>
                    <p className="checkout-delivery-estimate"><i className="fas fa-clock" /> Estimated delivery: 30–45 minutes</p>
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
