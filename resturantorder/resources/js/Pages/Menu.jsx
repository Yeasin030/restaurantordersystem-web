import DeafultLayout from '@/Layouts/DeafultLayout'
import { Link, usePage } from '@inertiajs/react'
import React, { useEffect, useState } from 'react'
import { loadCart, saveCart } from '@/Components/cartStorage'

function Menu() {
  const { url } = usePage()
  const [cartItems, setCartItems] = useState(loadCart)
  const [isCartOpen, setIsCartOpen] = useState(false)

  const filters = [
    { label: 'All', value: 'all' },
    { label: 'Burgers', value: 'burgers' },
    { label: 'Pizza', value: 'pizza' },
    { label: 'Chicken', value: 'chicken' },
    { label: 'Wraps', value: 'wraps' },
    { label: 'Desserts', value: 'desserts' },
    { label: 'Pasta', value: 'pasta' },
  ]
  const getFilterFromUrl = () => {
    const requestedFilter = new URLSearchParams(url.split('?')[1] || '').get('category')
    return filters.some((filter) => filter.value === requestedFilter) ? requestedFilter : 'all'
  }
  const [activeFilter, setActiveFilter] = useState(getFilterFromUrl)

  useEffect(() => {
    saveCart(cartItems)
  }, [cartItems])

  useEffect(() => {
    setActiveFilter(getFilterFromUrl())
  }, [url])

  const addToCart = (product) => {
    setCartItems((items) => {
      const existingItem = items.find((item) => item.id === product.id)

      if (existingItem) {
        return items.map((item) =>
          item.id === product.id ? { ...item, quantity: item.quantity + 1 } : item
        )
      }

      return [...items, { ...product, quantity: 1 }]
    })
    setIsCartOpen(true)
  }

  const updateQuantity = (productId, change) => {
    setCartItems((items) =>
      items
        .map((item) =>
          item.id === productId ? { ...item, quantity: item.quantity + change } : item
        )
        .filter((item) => item.quantity > 0)
    )
  }

  const cartCount = cartItems.reduce((count, item) => count + item.quantity, 0)
  const cartTotal = cartItems.reduce((total, item) => total + item.price * item.quantity, 0)

  return (
    <div>
                <section id="menu">
    <div className="container">
      <div className="text-center mb-5" data-aos="fade-up">
        <span className="slbl">What's Cooking</span>
        <h2 className="stitle">Our Delicious <span>Menu</span></h2>
        <div className="sline" />
      </div>
      {/* FIX 3 � filter buttons */}
      <div className="text-center mb-4" data-aos="fade-up">
        {filters.map((filter) => (
          <button
            className={`filtbtn ${activeFilter === filter.value ? 'active' : ''}`}
            data-f={filter.value}
            data-react-filter="true"
            type="button"
            aria-pressed={activeFilter === filter.value}
            key={filter.value}
            onClick={() => setActiveFilter(filter.value)}
          >
            {filter.label}
          </button>
        ))}
      </div>
      <div className="row g-4" id="mgrid">
        {/* CARD 1: Burgers */}
        <div className={`col-sm-6 col-lg-4 mwrap ${activeFilter !== 'all' && activeFilter !== 'burgers' ? 'gone' : ''}`} data-c="burgers">
          <div className="mcard" data-img="/frontend/img/menu/1.jpg" data-title="Classic Smash Burger" data-cat="Burgers" data-price="$14.99" data-old="$18.99" data-rating="4.9" data-reviews={128} data-cal={620} data-time={12} data-desc="Double smashed patty, cheddar cheese, caramelized onions, house pickles and our legendary special sauce. Made fresh to order on a toasted brioche bun." data-tags="Spicy,Bestseller,Beef">
            <div className="mimg">
              <img src="/frontend/img/menu/1.jpg" alt="Smash Burger" />
              <div className="mbdg hot"><i className="fas fa-star" /> Hot</div>
              <div className="mhrt"><i className="far fa-heart" /></div>
            </div>
            <div className="mbody">
              <div className="mcat">Burgers</div>
              <div className="mtit">Classic Smash Burger</div>
              <div className="mdesc">Double smashed patty, cheddar, caramelized onions, pickles &amp; special sauce</div>
              <div className="mfoot">
                <div>
                  <div className="mprice">$14.99 <small>$18.99</small></div>
                  <div className="mstars"><i className="fas fa-star" /> <span style={{color: '#bbb', fontSize: '.7rem'}}>(128)</span></div>
                </div>
                <button className="madd" title="Add Classic Smash Burger to cart" aria-label="Add Classic Smash Burger to cart" onClick={() => addToCart({ id: 'smash-burger', title: 'Classic Smash Burger', image: '/frontend/img/menu/1.jpg', price: 14.99 })}><i className="fas fa-plus" /></button>
              </div>
            </div>
          </div>
        </div>
        {/* CARD 2: Pizza */}
        <div className={`col-sm-6 col-lg-4 mwrap ${activeFilter !== 'all' && activeFilter !== 'pizza' ? 'gone' : ''}`} data-c="pizza">
          <div className="mcard" data-img="/frontend/img/menu/2.jpg" data-title="Margherita Royale" data-cat="Pizza" data-price="$19.99" data-old="$24.99" data-rating="4.8" data-reviews={95} data-cal={480} data-time={18} data-desc="San Marzano tomatoes, fresh buffalo mozzarella, fragrant basil leaves, drizzled with Italian truffle oil on a hand-stretched sourdough base." data-tags="Vegetarian,New,Italian">
            <div className="mimg">
              <img src="/frontend/img/menu/2.jpg" alt="Pizza" />
              <div className="mbdg new"><i className="fas fa-star" /> New</div>
              <div className="mhrt"><i className="far fa-heart" /></div>
            </div>
            <div className="mbody">
              <div className="mcat">Pizza</div>
              <div className="mtit">Margherita Royale</div>
              <div className="mdesc">San Marzano tomatoes, buffalo mozzarella, basil &amp; truffle oil on sourdough</div>
              <div className="mfoot">
                <div>
                  <div className="mprice">$19.99 <small>$24.99</small></div>
                  <div className="mstars"><i className="fas fa-star" /> <span style={{color: '#bbb', fontSize: '.7rem'}}>(95)</span></div>
                </div>
                <button className="madd" title="Add Margherita Royale to cart" aria-label="Add Margherita Royale to cart" onClick={() => addToCart({ id: 'margherita-pizza', title: 'Margherita Royale', image: '/frontend/img/menu/2.jpg', price: 19.99 })}><i className="fas fa-plus" /></button>
              </div>
            </div>
          </div>
        </div>
        {/* CARD 3: Chicken */}
        <div className={`col-sm-6 col-lg-4 mwrap ${activeFilter !== 'all' && activeFilter !== 'chicken' ? 'gone' : ''}`} data-c="chicken">
          <div className="mcard" data-img="/frontend/img/menu/3.jpg" data-title="Nashville Hot Chicken" data-cat="Chicken" data-price="$12.99" data-old="$16.99" data-rating={5.0} data-reviews={210} data-cal={710} data-time={15} data-desc="Extra-crispy fried chicken tossed in our signature fiery Nashville spice blend, served with honey drizzle and house pickles on a toasted brioche bun." data-tags="Spicy,Bestseller,Crispy">
            <div className="mimg">
              <img src="/frontend/img/menu/3.jpg" alt="Chicken" />
              <div className="mbdg"><i className="fas fa-star" /> Best Seller</div>
              <div className="mhrt"><i className="far fa-heart" /></div>
            </div>
            <div className="mbody">
              <div className="mcat">Chicken</div>
              <div className="mtit">Nashville Hot Chicken</div>
              <div className="mdesc">Crispy fried chicken in fiery Nashville spice blend with honey drizzle</div>
              <div className="mfoot">
                <div>
                  <div className="mprice">$12.99 <small>$16.99</small></div>
                  <div className="mstars"><i className="fas fa-star" /> <span style={{color: '#bbb', fontSize: '.7rem'}}>(210)</span></div>
                </div>
                <button className="madd" title="Add Nashville Hot Chicken to cart" aria-label="Add Nashville Hot Chicken to cart" onClick={() => addToCart({ id: 'nashville-chicken', title: 'Nashville Hot Chicken', image: '/frontend/img/menu/3.jpg', price: 12.99 })}><i className="fas fa-plus" /></button>
              </div>
            </div>
          </div>
        </div>
        {/* CARD 4: Wraps */}
        <div className={`col-sm-6 col-lg-4 mwrap ${activeFilter !== 'all' && activeFilter !== 'wraps' ? 'gone' : ''}`} data-c="wraps">
          <div className="mcard" data-img="/frontend/img/menu/4.jpg" data-title="Loaded Fajita Wrap" data-cat="Wraps" data-price="$10.99" data-old data-rating="4.5" data-reviews={74} data-cal={520} data-time={10} data-desc="Grilled chicken strips, saut�ed bell peppers and onions, sour cream, fresh guacamole and salsa wrapped in a warm flour tortilla with melted cheddar." data-tags="Grilled,Fresh,Mexican">
            <div className="mimg">
              <img src="/frontend/img/menu/4.jpg" alt="Wrap" />
              <div className="mhrt"><i className="far fa-heart" /></div>
            </div>
            <div className="mbody">
              <div className="mcat">Wraps</div>
              <div className="mtit">Loaded Fajita Wrap</div>
              <div className="mdesc">Grilled chicken, peppers, sour cream &amp; guacamole in a warm tortilla</div>
              <div className="mfoot">
                <div>
                  <div className="mprice">$10.99</div>
                  <div className="mstars"><i className="fas fa-star" /> <span style={{color: '#bbb', fontSize: '.7rem'}}>(74)</span></div>
                </div>
                <button className="madd" title="Add Loaded Fajita Wrap to cart" aria-label="Add Loaded Fajita Wrap to cart" onClick={() => addToCart({ id: 'fajita-wrap', title: 'Loaded Fajita Wrap', image: '/frontend/img/menu/4.jpg', price: 10.99 })}><i className="fas fa-plus" /></button>
              </div>
            </div>
          </div>
        </div>
        {/* CARD 5: Desserts */}
        <div className={`col-sm-6 col-lg-4 mwrap ${activeFilter !== 'all' && activeFilter !== 'desserts' ? 'gone' : ''}`} data-c="desserts">
          <div className="mcard" data-img="/frontend/img/menu/5.jpg" data-title="Nutella Lava Cake" data-cat="Desserts" data-price="$8.99" data-old="$11.99" data-rating="4.9" data-reviews={56} data-cal={390} data-time={8} data-desc="Warm molten chocolate cake with a gooey Nutella center, served alongside Madagascar vanilla bean ice cream with salted caramel drizzle and fresh berries." data-tags="Sweet,New,Chocolate">
            <div className="mimg">
              <img src="/frontend/img/menu/5.jpg" alt="Lava Cake" />
              <div className="mbdg new"><i className="fas fa-star" /> New</div>
              <div className="mhrt"><i className="far fa-heart" /></div>
            </div>
            <div className="mbody">
              <div className="mcat">Desserts</div>
              <div className="mtit">Nutella Lava Cake</div>
              <div className="mdesc">Molten chocolate cake with Nutella center, vanilla ice cream &amp; caramel</div>
              <div className="mfoot">
                <div>
                  <div className="mprice">$8.99 <small>$11.99</small></div>
                  <div className="mstars"><i className="fas fa-star" /> <span style={{color: '#bbb', fontSize: '.7rem'}}>(56)</span></div>
                </div>
                <button className="madd" title="Add Nutella Lava Cake to cart" aria-label="Add Nutella Lava Cake to cart" onClick={() => addToCart({ id: 'lava-cake', title: 'Nutella Lava Cake', image: '/frontend/img/menu/5.jpg', price: 8.99 })}><i className="fas fa-plus" /></button>
              </div>
            </div>
          </div>
        </div>
        {/* CARD 6: Pasta */}
        <div className={`col-sm-6 col-lg-4 mwrap ${activeFilter !== 'all' && activeFilter !== 'pasta' ? 'gone' : ''}`} data-c="pasta">
          <div className="mcard" data-img="/frontend/img/menu/6.jpg" data-title="Truffle Mushroom Pasta" data-cat="Pasta" data-price="$16.99" data-old data-rating="4.9" data-reviews={88} data-cal={560} data-time={20} data-desc="Al dente tagliatelle tossed with mixed wild mushrooms, freshly shaved black truffle, aged parmesan, fresh thyme and a touch of cream in garlic butter." data-tags="Vegetarian,Chef's Pick,Italian">
            <div className="mimg">
              <img src="/frontend/img/menu/6.jpg" alt="Pasta" />
              <div className="mbdg hot">Chef's Pick</div>
              <div className="mhrt"><i className="far fa-heart" /></div>
            </div>
            <div className="mbody">
              <div className="mcat">Pasta</div>
              <div className="mtit">Truffle Mushroom Pasta</div>
              <div className="mdesc">Al dente tagliatelle, wild mushrooms, black truffle, parmesan &amp; thyme</div>
              <div className="mfoot">
                <div>
                  <div className="mprice">$16.99</div>
                  <div className="mstars"><i className="fas fa-star" /> <span style={{color: '#bbb', fontSize: '.7rem'}}>(88)</span></div>
                </div>
                <button className="madd" title="Add Truffle Mushroom Pasta to cart" aria-label="Add Truffle Mushroom Pasta to cart" onClick={() => addToCart({ id: 'mushroom-pasta', title: 'Truffle Mushroom Pasta', image: '/frontend/img/menu/6.jpg', price: 16.99 })}><i className="fas fa-plus" /></button>
              </div>
            </div>
          </div>
        </div>
      </div>
      {/* end #mgrid */}
      <div className="text-center mt-5"><a href="#" className="btn-red"><i className="fas fa-th-large" />View Full Menu</a></div>
    </div>
  </section>
      <button
        className="menu-cart-toggle"
        type="button"
        aria-label={`Open cart, ${cartCount} items`}
        aria-expanded={isCartOpen}
        onClick={() => setIsCartOpen((open) => !open)}
      >
        <i className="fas fa-shopping-cart" />
        <span>My Cart</span>
        <span className="menu-cart-count">{cartCount}</span>
      </button>

      {isCartOpen && (
        <aside className="menu-cart-panel" aria-label="Shopping cart">
          <div className="menu-cart-header">
            <div>
              <h3>Your Cart</h3>
              <span>{cartCount} {cartCount === 1 ? 'item' : 'items'}</span>
            </div>
            <button type="button" aria-label="Close cart" onClick={() => setIsCartOpen(false)}>
              <i className="fas fa-times" />
            </button>
          </div>

          {cartItems.length === 0 ? (
            <p className="menu-cart-empty">Your cart is empty. Add something delicious!</p>
          ) : (
            <>
              <div className="menu-cart-items">
                {cartItems.map((item) => (
                  <div className="menu-cart-item" key={item.id}>
                    <img src={item.image} alt={item.title} />
                    <div className="menu-cart-item-info">
                      <strong>{item.title}</strong>
                      <span>${item.price.toFixed(2)}</span>
                      <div className="menu-cart-quantity">
                        <button type="button" aria-label={`Remove one ${item.title}`} onClick={() => updateQuantity(item.id, -1)}>-</button>
                        <span>{item.quantity}</span>
                        <button type="button" aria-label={`Add one ${item.title}`} onClick={() => updateQuantity(item.id, 1)}>+</button>
                      </div>
                    </div>
                    <strong className="menu-cart-line-total">${(item.price * item.quantity).toFixed(2)}</strong>
                  </div>
                ))}
              </div>
              <div className="menu-cart-total">
                <span>Subtotal</span>
                <strong>${cartTotal.toFixed(2)}</strong>
              </div>
              <Link href="/checkout" className="menu-cart-checkout">Continue to checkout</Link>
            </>
          )}
        </aside>
      )}
    </div>
  )
}
Menu.layout = page=><DeafultLayout children={page} />

export default Menu