import DeafultLayout from '@/Layouts/DeafultLayout'
import React from 'react'

function Menu() {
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
        <button className="filtbtn active" data-f="all">All</button>
        <button className="filtbtn" data-f="burgers">Burgers</button>
        <button className="filtbtn" data-f="pizza">Pizza</button>
        <button className="filtbtn" data-f="chicken">Chicken</button>
        <button className="filtbtn" data-f="wraps">Wraps</button>
        <button className="filtbtn" data-f="desserts">Desserts</button>
        <button className="filtbtn" data-f="pasta">Pasta</button>
      </div>
      <div className="row g-4" id="mgrid">
        {/* CARD 1: Burgers */}
        <div className="col-sm-6 col-lg-4 mwrap" data-c="burgers" data-aos="fade-up">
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
                <button className="madd" title="View Details"><i className="fas fa-plus" /></button>
              </div>
            </div>
          </div>
        </div>
        {/* CARD 2: Pizza */}
        <div className="col-sm-6 col-lg-4 mwrap" data-c="pizza" data-aos="fade-up" data-aos-delay={80}>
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
                <button className="madd" title="View Details"><i className="fas fa-plus" /></button>
              </div>
            </div>
          </div>
        </div>
        {/* CARD 3: Chicken */}
        <div className="col-sm-6 col-lg-4 mwrap" data-c="chicken" data-aos="fade-up" data-aos-delay={160}>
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
                <button className="madd" title="View Details"><i className="fas fa-plus" /></button>
              </div>
            </div>
          </div>
        </div>
        {/* CARD 4: Wraps */}
        <div className="col-sm-6 col-lg-4 mwrap" data-c="wraps" data-aos="fade-up">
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
                <button className="madd" title="View Details"><i className="fas fa-plus" /></button>
              </div>
            </div>
          </div>
        </div>
        {/* CARD 5: Desserts */}
        <div className="col-sm-6 col-lg-4 mwrap" data-c="desserts" data-aos="fade-up" data-aos-delay={80}>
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
                <button className="madd" title="View Details"><i className="fas fa-plus" /></button>
              </div>
            </div>
          </div>
        </div>
        {/* CARD 6: Pasta */}
        <div className="col-sm-6 col-lg-4 mwrap" data-c="pasta" data-aos="fade-up" data-aos-delay={160}>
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
                <button className="madd" title="View Details"><i className="fas fa-plus" /></button>
              </div>
            </div>
          </div>
        </div>
      </div>
      {/* end #mgrid */}
      <div className="text-center mt-5"><a href="#" className="btn-red"><i className="fas fa-th-large" />View Full Menu</a></div>
    </div>
  </section>
        
    </div>
  )
}
Menu.layout = page=><DeafultLayout children={page} />

export default Menu