import DeafultLayout from '@/Layouts/DeafultLayout'
import { Link } from '@inertiajs/react'
import React from 'react'

function Home() {
  return (
    <div>

  <div>
  {/* ============================================================
   TOP BAR
   ============================================================ */}
  
  {/* ============================================================
   NAVBAR
   ============================================================ */}
  
  {/* ============================================================
   FIX 1 � SEARCH OVERLAY POPUP
   ============================================================ */}
  <div id="searchOv">
    <button className="sovclose" id="searchClose"><i className="fas fa-times" /></button>
    <div className="sovbox">
      <h4>What are you craving today?</h4>
      <div className="sovinput">
        <input type="text" id="searchInput" placeholder="Search burgers, pizza, chicken..." autoComplete="off" />
        <button><i className="fas fa-search" /></button>
      </div>
      {/* Categories inside search box */}
      <div className="sovcats">
        <div className="sovcat active" data-cat="all">
          <img src="/frontend/img/menu/1.jpg" alt />All Items
        </div>
        <div className="sovcat" data-cat="burgers">
          <img src="/frontend/img/menu/1.jpg" alt />Burgers
        </div>
        <div className="sovcat" data-cat="pizza">
          <img src="/frontend/img/menu/2.jpg" alt />Pizza
        </div>
        <div className="sovcat" data-cat="chicken">
          <img src="/frontend/img/menu/3.jpg" alt />Chicken
        </div>
        <div className="sovcat" data-cat="wraps">
          <img src="/frontend/img/menu/4.jpg" alt />Wraps
        </div>
        <div className="sovcat" data-cat="pasta">
          <img src="/frontend/img/menu/5.jpg" alt />Pasta
        </div>
        <div className="sovcat" data-cat="desserts">
          <img src="/frontend/img/menu/6.jpg" alt />Desserts
        </div>
      </div>
      <div className="sovtrend">
        <p><i className="fas fa-fire me-1" style={{color: 'var(--secondary)'}} />Trending Searches</p>
        <span className="ttag">Smash Burger</span>
        <span className="ttag">Nashville Chicken</span>
        <span className="ttag">Truffle Pizza</span>
        <span className="ttag">Lava Cake</span>
        <span className="ttag">Loaded Fries</span>
        <span className="ttag">Mango Shake</span>
      </div>
    </div>
  </div>
  {/* ============================================================
   HERO
   ============================================================ */}
  <section id="hero">
    <div className="hs hs1" />
    <div className="hs hs2" />
    <div className="hbgtxt">FOOD</div>
    <div className="container">
      <div className="row align-items-center g-5" style={{minHeight: '88vh'}}>
        <div className="col-lg-6">
          <div className="hbadge">
            <div className="hbi"><i className="fas fa-star" /></div>
            <span>#1 Rated Fast Food Restaurant in New York</span>
          </div>
          <h1 className="htitle">Delicious <span className="hl">Fast Food</span><br />for Every Moment</h1>
          <p className="hdesc">Experience bold flavors crafted from premium ingredients. From crispy burgers to gourmet pizzas - every bite is an adventure worth savoring.</p>
          <div className="d-flex flex-wrap gap-3 mb-2">
            <Link href="/menu" className="btn-red"><i className="fas fa-utensils" />Explore Menu</Link>
            {/* FIX 2: Magnific popup video trigger */}
            <a href="" className="magnific_popup btn-play popup-youtube">
              <div className="pico"><i className="fas fa-play" /></div>
              <span>Watch Our Story</span>
            </a>
          </div>
          <div className="hstats d-flex gap-3 flex-wrap mt-4">
            <div className="hstat"><span className="snum">850<em>+</em></span><small>Happy Customers</small></div>
            <div className="sdiv" />
            <div className="hstat"><span className="snum">120<em>+</em></span><small>Menu Items</small></div>
            <div className="sdiv" />
            <div className="hstat"><span className="snum">15<em>+</em></span><small>Expert Chefs</small></div>
            <div className="sdiv" />
            <div className="hstat"><span className="snum">12<em>yr</em></span><small>Experience</small></div>
          </div>
        </div>
        <div className="col-lg-6">
          <div style={{position: 'relative', textAlign: 'center'}}>
            <div className="hcircle">
              <img src="/frontend/img/banner-img.jpg" alt="Burger" />
            </div>
            <div className="fcard fc1">
              <div className="fcoi r"><i className="fas fa-fire" /></div>
              <div><span className="fcnum">Hot Deal</span><span className="fcsm">30% off today</span></div>
            </div>
            <div className="fcard fc2">
              <div className="fcoi y"><i className="fas fa-star" /></div>
              <div><span className="fcnum">4.9/5</span><span className="fcsm">2k+ reviews</span></div>
            </div>
            <div className="fcard fc3">
              <div className="fcoi g"><i className="fas fa-clock" /></div>
              <div><span className="fcnum">20 min</span><span className="fcsm">Fast delivery</span></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  {/* MARQUEE */}
  <div className="mqsec">
    <div className="mqtrack">
      <div className="mqitem"><i className="fas fa-circle" />Crispy Fried Chicken</div>
      <div className="mqitem"><i className="fas fa-circle" />Gourmet Burgers</div>
      <div className="mqitem"><i className="fas fa-circle" />Artisan Pizzas</div>
      <div className="mqitem"><i className="fas fa-circle" />Fresh Wraps &amp; Rolls</div>
      <div className="mqitem"><i className="fas fa-circle" />Loaded Fries</div>
      <div className="mqitem"><i className="fas fa-circle" />Ice Cream Shakes</div>
      <div className="mqitem"><i className="fas fa-circle" />Grilled Sandwiches</div>
      <div className="mqitem"><i className="fas fa-circle" />Crispy Fried Chicken</div>
      <div className="mqitem"><i className="fas fa-circle" />Gourmet Burgers</div>
      <div className="mqitem"><i className="fas fa-circle" />Artisan Pizzas</div>
      <div className="mqitem"><i className="fas fa-circle" />Fresh Wraps &amp; Rolls</div>
      <div className="mqitem"><i className="fas fa-circle" />Loaded Fries</div>
      <div className="mqitem"><i className="fas fa-circle" />Ice Cream Shakes</div>
      <div className="mqitem"><i className="fas fa-circle" />Grilled Sandwiches</div>
    </div>
  </div>
  {/* CATEGORY */}
  <section id="category">
    <div className="container">
      <div className="text-center mb-5" data-aos="fade-up">
        <span className="slbl">What We Offer</span>
        <h2 className="stitle">Browse by <span>Category</span></h2>
        <div className="sline" />
        <p className="sdesc mx-auto" style={{maxWidth: 480}}>From sizzling burgers to exotic world cuisines - find your favourite in our menu</p>
      </div>
      <div className="category-grid">
        <Link href="/menu?category=all" className="category-grid-link" data-aos="zoom-in" data-aos-delay={0}>
          <div className="catcard active" data-filter="all">
            <img className="catimg" src="/frontend/img/category/1.jpg" alt />
            <div className="catnm">All Items</div>
            <div className="catct">99 items</div>
          </div>
        </Link>
        <Link href="/menu?category=burgers" className="category-grid-link" data-aos="zoom-in" data-aos-delay={70}>
          <div className="catcard" data-filter="burgers">
            <img className="catimg" src="/frontend/img/category/2.jpg" alt />
            <div className="catnm">Burgers</div>
            <div className="catct">24 items</div>
          </div>
        </Link>
        <Link href="/menu?category=pizza" className="category-grid-link" data-aos="zoom-in" data-aos-delay={140}>
          <div className="catcard" data-filter="pizza">
            <img className="catimg" src="/frontend/img/category/3.jpg" alt />
            <div className="catnm">Pizza</div>
            <div className="catct">18 items</div>
          </div>
        </Link>
        <Link href="/menu?category=chicken" className="category-grid-link" data-aos="zoom-in" data-aos-delay={210}>
          <div className="catcard" data-filter="chicken">
            <img className="catimg" src="/frontend/img/category/4.jpg" alt />
            <div className="catnm">Fried Chicken</div>
            <div className="catct">15 items</div>
          </div>
        </Link>
        <Link href="/menu?category=wraps" className="category-grid-link" data-aos="zoom-in" data-aos-delay={280}>
          <div className="catcard" data-filter="wraps">
            <img className="catimg" src="/frontend/img/category/5.jpg" alt />
            <div className="catnm">Wraps</div>
            <div className="catct">12 items</div>
          </div>
        </Link>
        <Link href="/menu?category=desserts" className="category-grid-link" data-aos="zoom-in" data-aos-delay={350}>
          <div className="catcard" data-filter="desserts">
            <img className="catimg" src="/frontend/img/category/6.jpg" alt />
            <div className="catnm">Desserts</div>
            <div className="catct">20 items</div>
          </div>
        </Link>
      </div>
    </div>
  </section>
  {/* ABOUT */}
  <section id="about">
    <div className="container">
      <div className="row align-items-center g-5">
        <div className="col-lg-5" data-aos="fade-right">
          <div className="astack">
            <div className="aexp"><span className="anum">12+</span><small>Years of<br />Excellence</small></div>
            <div className="amain"><img src="/frontend/img/about1.jpg" alt="Restaurant" /></div>
            <div className="asm"><img src="/frontend/img/about2.jpg" alt /></div>
          </div>
        </div>
        <div className="col-lg-7" data-aos="fade-left">
          <span className="slbl">Our Story</span>
          <h2 className="stitle text-start">We Invite You to Visit<br />Our <span>Food Restaurant</span></h2>
          <div className="sline lft" />
          <p className="sdesc mb-4">Founded in 2012, Sarab began as a small corner joint with a big dream - to serve food that brings people together. Today we're proud to serve thousands of happy customers every week with the same passion that started it all.</p>
          <div className="mb-4">
            <div className="fti">
              <div className="ftico r"><i className="fas fa-leaf" /></div>
              <div>
                <h6>100% Fresh Ingredients</h6>
                <p>We source locally and sustainably. Every ingredient is hand-picked daily for maximum freshness.</p>
              </div>
            </div>
            <div className="fti">
              <div className="ftico y"><i className="fas fa-award" /></div>
              <div>
                <h6>Award-Winning Recipes</h6>
                <p>Our signature recipes have won national culinary awards 5 years in a row.</p>
              </div>
            </div>
            <div className="fti">
              <div className="ftico g"><i className="fas fa-shipping-fast" /></div>
              <div>
                <h6>Lightning-Fast Delivery</h6>
                <p>Order online and get hot, fresh food at your door in under 25 minutes, guaranteed.</p>
              </div>
            </div>
          </div>
          <a href="/menu" className="btn-red"><i className="fas fa-book-open" />View Full Menu</a>
        </div>
      </div>
    </div>
  </section>
  {/* ============================================================
   MENU � FIX 3 (filter works) + FIX 4 (plus opens popup)
   ============================================================ */}

  {/* ============================================================
   FIX 4 � MENU DETAIL POPUP MODAL
   ============================================================ */}
  <div id="menuPop">
    <div className="mpbox">
      <button className="mpclose" id="mpClose"><i className="fas fa-times" /></button>
      <div className="mpimg"><img id="mpImg" src alt /></div>
      <div className="mpbody">
        <div id="mpCat" />
        <div id="mpTitle" />
        <div id="mpStars" />
        <div id="mpDesc" />
        <div id="mpPrice" />
        <div className="mpmeta" id="mpMeta" />
        <div className="mpqty">
          <button className="mpqbtn" id="mpMinus">-</button>
          <span className="mpqnum" id="mpQnum">1</span>
          <button className="mpqbtn" id="mpPlus">+</button>
          <span style={{fontSize: '.82rem', color: '#aaa', marginLeft: 9}}>portion</span>
        </div>
        <div className="mptags" id="mpTags" />
        <button className="mpaddcart" id="mpAddCart"><i className="fas fa-shopping-cart" />Add to Cart</button>
      </div>
    </div>
  </div>
  {/* SPECIAL OFFER */}
  <section id="special">
    <div className="spbg" />
    <div className="container" style={{position: 'relative', zIndex: 2}}>
      <div className="row align-items-center g-5">
        <div className="col-lg-6" data-aos="fade-right">
          <div className="sptag"><i className="fas fa-bolt me-1" />Limited Time Offer</div>
          <h2 className="sptitle">Get 30% Off<br />Our Signature<br /><span>Burger</span> Meal</h2>
          <p className="spdesc">Don't miss our weekend special - grab our award-winning signature burger combo with loaded fries and a premium shake at an unbeatable price.</p>
          <div className="cdwrap">
            <div className="cditem"><span className="cdnum" id="cdH">08</span><span className="cdlbl">Hours</span></div>
            <div className="cditem"><span className="cdnum" id="cdM">45</span><span className="cdlbl">Minutes</span></div>
            <div className="cditem"><span className="cdnum" id="cdS">30</span><span className="cdlbl">Seconds</span></div>
          </div>
          <a href="#menu" className="btn-red"><i className="fas fa-shopping-cart" />Grab the Deal</a>
        </div>
        <div className="col-lg-6" data-aos="fade-left">
          <div className="spimgw">
            <div className="spglow" />
            <div className="sppbdg"><span className="old">$24.99</span><span className="np">$17.49</span></div>
            <img src="/frontend/img/off-img.jpg" alt="Special Burger" />
          </div>
        </div>
      </div>
    </div>
  </section>
  {/* ============================================================
   GALLERY � FIX 7 (click opens detail popup)
   ============================================================ */}
  <section id="gallery">
    <div className="container">
      <div className="text-center mb-5" data-aos="fade-up">
        <span className="slbl">Food Showcase</span>
        <h2 className="stitle">Let's See Our <span>Fast Food</span></h2>
        <div className="sline" />
      </div>
      <div className="ggrid" data-aos="fade-up">
        <div className="gitem" data-gi={0} data-gimg="img/portfolio/work1.jpg" data-gtitle="Gourmet Burgers" data-gdesc="Our award-winning smash burgers, hand-crafted with 100% premium beef, aged cheddar and house-made sauces.">
          <img src="/frontend/img/portfolio/work1.jpg" alt="Burgers" />
          <div className="gover"><span><i className="fas fa-expand-alt" /> Gourmet Burgers</span></div>
        </div>
        <div className="gitem" data-gi={1} data-gimg="img/portfolio/work2.jpg" data-gtitle="Wood-Fired Pizza" data-gdesc="Authentic Neapolitan-style pizzas fired at 900deg F in our wood-burning stone oven for the perfect char.">
          <img src="/frontend/img/portfolio/work2.jpg" alt="Pizza" />
          <div className="gover"><span><i className="fas fa-expand-alt" /> Wood-Fired Pizza</span></div>
        </div>
        <div className="gitem" data-gi={2} data-gimg="img/portfolio/work3.jpg" data-gtitle="Crispy Fried Chicken" data-gdesc="Double-brined, hand-battered chicken fried to golden perfection using our 15-spice secret blend.">
          <img src="/frontend/img/portfolio/work3.jpg" alt="Chicken" />
          <div className="gover"><span><i className="fas fa-expand-alt" /> Crispy Fried Chicken</span></div>
        </div>
        <div className="gitem" data-gi={3} data-gimg="img/portfolio/work4.jpg" data-gtitle="Sweet Desserts" data-gdesc="Handcrafted desserts - from molten lava cakes to artisan ice cream sundaes and seasonal pastries.">
          <img src="/frontend/img/portfolio/work4.jpg" alt="Desserts" />
          <div className="gover"><span><i className="fas fa-expand-alt" /> Sweet Desserts</span></div>
        </div>
        <div className="gitem" data-gi={4} data-gimg="img/portfolio/work5.jpg" data-gtitle="Fresh Wraps & Rolls" data-gdesc="Loaded fresh wraps packed with grilled proteins, crunchy vegetables and our house-made sauces.">
          <img src="/frontend/img/portfolio/work5.jpg" alt="Wraps" />
          <div className="gover"><span><i className="fas fa-expand-alt" /> Fresh Wraps &amp; Rolls</span></div>
        </div>
      </div>
    </div>
  </section>
  {/* FIX 7 � GALLERY POPUP */}
  <div id="galPop">
    <div className="gpbox">
      <button className="gpclose" id="gpClose"><i className="fas fa-times" /></button>
      <img id="gpImg" src alt />
      <div className="gpcap">
        <h5 id="gpTitle" />
        <p id="gpDesc" />
      </div>
      <div className="gpnav">
        <button id="gpPrev"><i className="fas fa-chevron-left me-1" />Prev</button>
        <button id="gpNext">Next <i className="fas fa-chevron-right ms-1" /></button>
      </div>
    </div>
  </div>
  {/* ============================================================
   HISTORY � FIX 8 (alternating left/right text)
   ============================================================ */}
  <section id="history">
    <div className="container">
      <div className="text-center mb-5" data-aos="fade-up">
        <span className="slbl">Our Journey</span>
        <h2 className="stitle">A History of <span>Restaurant</span></h2>
        <div className="sline" />
        <p className="sdesc mx-auto" style={{maxWidth: 480}}>From humble beginnings to the city's most beloved restaurant - every chapter written with passion.</p>
      </div>
      <div className="timeline" data-aos="fade-up">
        {/* ODD ? text on LEFT */}
        <div className="tli">
          <div className="tl-left">
            <div className="tlyear">2012</div>
            <h5>Evolution of Restaurants</h5>
            <p>Sarab opens its first 20-seat diner on Flavor Street. Within 3 months, lines stretch around the block every evening as word of our food spreads.</p>
          </div>
          <div className="tl-center">
            <div className="tldot" />
          </div>
          <div className="tl-right">
            <div className="tlyear">2012</div>
            <h5>Evolution of Restaurants</h5>
            <p>Sarab opens its first 20-seat diner on Flavor Street. Within 3 months, lines stretch around the block every evening as word of our food spreads.</p>
          </div>
        </div>
        {/* EVEN ? text on RIGHT */}
        <div className="tli">
          <div className="tl-left">
            <div className="tlyear">2015</div>
            <h5>Fine Dining &amp; The Concept</h5>
            <p>Expanding the vision - we introduced our signature tasting menu and hired our first Michelin-trained chef, elevating our craft to remarkable new heights.</p>
          </div>
          <div className="tl-center">
            <div className="tldot" />
          </div>
          <div className="tl-right">
            <div className="tlyear">2015</div>
            <h5>Fine Dining &amp; The Concept</h5>
            <p>Expanding the vision - we introduced our signature tasting menu and hired our first Michelin-trained chef, elevating our craft to remarkable new heights.</p>
          </div>
        </div>
        {/* ODD ? text on LEFT */}
        <div className="tli">
          <div className="tl-left">
            <div className="tlyear">2019</div>
            <h5>Modern Fast Food Origins</h5>
            <p>Launched our signature fast-food line, merging gourmet quality with speed and convenience. Within 6 months we won 3 prestigious culinary awards nationally.</p>
          </div>
          <div className="tl-center">
            <div className="tldot" />
          </div>
          <div className="tl-right">
            <div className="tlyear">2019</div>
            <h5>Modern Fast Food Origins</h5>
            <p>Launched our signature fast-food line, merging gourmet quality with speed and convenience. Within 6 months we won 3 prestigious culinary awards nationally.</p>
          </div>
        </div>
        {/* EVEN ? text on RIGHT */}
        <div className="tli">
          <div className="tl-left">
            <div className="tlyear">2026</div>
            <h5>National Expansion</h5>
            <p>Now operating in 8 cities across the US with an online delivery platform handling 10,000+ orders weekly - and growing every single day.</p>
          </div>
          <div className="tl-center">
            <div className="tldot" />
          </div>
          <div className="tl-right">
            <div className="tlyear">2026</div>
            <h5>National Expansion</h5>
            <p>Now operating in 8 cities across the US with an online delivery platform handling 10,000+ orders weekly - and growing every single day.</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  {/* CHEFS */}
 
  {/* HOURS */}
  <section id="hours">
    <div className="hrsbg" />
    <div className="container" style={{position: 'relative', zIndex: 2}}>
      <div className="text-center mb-5" data-aos="fade-up">
        <span className="slbl" style={{color: '#a5d6bc'}}>Opening Hours</span>
        <h2 className="stitle" style={{color: '#fff'}}>We're Open <span style={{color: 'var(--secondary)'}}>For You</span></h2>
        <div className="sline" />
      </div>
      <div className="row g-4 align-items-start">
        <div className="col-lg-5" data-aos="fade-right">
          <div className="hrscard">
            <div className="hrsrow">
              <span className="hrsday"><i className="fas fa-calendar-day me-2" style={{color: 'var(--secondary)'}} />Monday - Tuesday</span>
              <div className="d-flex align-items-center gap-2">
                <div className="hdot off" />
                <span className="hrstime" style={{color: '#ff6b6b'}}>Closed</span>
              </div>
            </div>
            <div className="hrsrow">
              <span className="hrsday"><i className="fas fa-calendar-day me-2" style={{color: 'var(--secondary)'}} />Wednesday - Thursday</span>
              <div className="d-flex align-items-center gap-2">
                <div className="hdot on" />
                <span className="hrstime">09:00 AM - 10:00 PM</span>
              </div>
            </div>
            <div className="hrsrow">
              <span className="hrsday"><i className="fas fa-calendar-day me-2" style={{color: 'var(--secondary)'}} />Friday</span>
              <div className="d-flex align-items-center gap-2">
                <div className="hdot on" />
                <span className="hrstime">09:00 AM - 11:00 PM</span>
              </div>
            </div>
            <div className="hrsrow">
              <span className="hrsday"><i className="fas fa-calendar-day me-2" style={{color: 'var(--secondary)'}} />Saturday</span>
              <div className="d-flex align-items-center gap-2">
                <div className="hdot on" />
                <span className="hrstime">10:00 AM - 11:30 PM</span>
              </div>
            </div>
            <div className="hrsrow">
              <span className="hrsday"><i className="fas fa-calendar-day me-2" style={{color: 'var(--secondary)'}} />Sunday</span>
              <div className="d-flex align-items-center gap-2">
                <div className="hdot on" />
                <span className="hrstime">11:00 AM - 09:00 PM</span>
              </div>
            </div>
          </div>
        </div>
        <div className="col-lg-3" data-aos="zoom-in">
          <div className="hrscta">
            <i className="fas fa-truck-fast fa-2x mb-3" style={{color: 'rgba(255,255,255,.8)'}} />
            <h4>Order Online</h4>
            <p>Get hot food delivered in 25 minutes</p>
            <a href="#menu" className="btnw">Order Now ?</a>
          </div>
        </div>
        <div className="col-lg-4" data-aos="fade-left">
          <div className="hrscard">
            <h5 style={{color: '#fff', marginBottom: 18, fontFamily: '"Poppins",sans-serif', fontSize: '.95rem', fontWeight: 700}}><i className="fas fa-map-marker-alt me-2" style={{color: 'var(--secondary)'}} />Find Us</h5>
            <div className="hrsrow"><span className="hrsday"><i className="fas fa-location-dot me-2" style={{color: 'var(--secondary)'}} />Address</span><span className="hrstime" style={{fontSize: '.8rem'}}>42 Flavor Street, NY</span></div>
            <div className="hrsrow"><span className="hrsday"><i className="fas fa-phone me-2" style={{color: 'var(--secondary)'}} />Phone</span><span className="hrstime" style={{fontSize: '.8rem'}}>+1 (800) 123-4567</span></div>
            <div className="hrsrow"><span className="hrsday"><i className="fas fa-envelope me-2" style={{color: 'var(--secondary)'}} />Email</span><span className="hrstime" style={{fontSize: '.8rem'}}>hello@sarabfood.com</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>
  {/* TESTIMONIALS */}

  {/* RESERVATION FORM */}

  {/* BLOG */}
  <section id="blog">
    <div className="container">
      <div className="text-center mb-5" data-aos="fade-up">
        <span className="slbl">News &amp; Updates</span>
        <h2 className="stitle">Our Latest <span>Blog</span> Posts</h2>
        <div className="sline" />
      </div>
      <div className="row g-4">
        <div className="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay={0}>
          <div className="blcard">
            <div className="blimg">
              <img src="/frontend/img/blog/1.jpg" alt />
              <div className="bldatebdg"><span className="bd">14</span><span className="bm">Mar</span></div>
            </div>
            <div className="blbody">
              <div className="bltag">Food &amp; Health</div>
              <div className="bltit"><a href="#">Healthy Fast Food: A Myth or Beautiful Reality</a></div>
              <div className="blmeta"><span><i className="fas fa-user" />James Writer</span><span><i className="fas fa-comment" />24 Comments</span></div>
              <a href="#" className="blmore">Read More <i className="fas fa-arrow-right" /></a>
            </div>
          </div>
        </div>
        <div className="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay={80}>
          <div className="blcard">
            <div className="blimg">
              <img src="/frontend/img/blog/2.jpg" alt />
              <div className="bldatebdg"><span className="bd">28</span><span className="bm">Feb</span></div>
            </div>
            <div className="blbody">
              <div className="bltag">Food Science</div>
              <div className="bltit"><a href="#">Is Fast Food Getting Healthier? Here's What We Found</a></div>
              <div className="blmeta"><span><i className="fas fa-user" />Sarah Grain</span><span><i className="fas fa-comment" />18 Comments</span></div>
              <a href="#" className="blmore">Read More <i className="fas fa-arrow-right" /></a>
            </div>
          </div>
        </div>
        <div className="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay={160}>
          <div className="blcard">
            <div className="blimg">
              <img src="/frontend/img/blog/3.jpg" alt />
              <div className="bldatebdg"><span className="bd">05</span><span className="bm">Jan</span></div>
            </div>
            <div className="blbody">
              <div className="bltag">Recipes</div>
              <div className="bltit"><a href="#">Innovative Hot Chickpeas Flake Crackin' Recipe at Home</a></div>
              <div className="blmeta"><span><i className="fas fa-user" />Chef Marcus</span><span><i className="fas fa-comment" />32 Comments</span></div>
              <a href="#" className="blmore">Read More <i className="fas fa-arrow-right" /></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  {/* NEWSLETTER */}
  <section id="newsletter">
    <div className="nlbg" />
    <div className="container">
      <div className="nlw text-center" data-aos="zoom-in">
        <span className="slbl" style={{color: 'rgba(255,255,255,.7)'}}>Stay Connected</span>
        <h2 className="mb-3" style={{color: '#fff'}}>Subscribe &amp; Get Exclusive <span style={{color: 'var(--secondary)'}}>Deals</span></h2>
        <p className="mb-4" style={{color: 'rgba(255,255,255,.78)'}}>Get 15% off your first order plus early access to new menu items</p>
        <div className="nl-form-wrap">
          <input className="nlinput" type="email" id="nlEmail" placeholder="Enter your email address..." />
          <button className="nlbtn" id="nlBtn"><i className="fas fa-paper-plane me-1" />Subscribe</button>
        </div>
        <p style={{color: 'rgba(255,255,255,.45)', fontSize: '.76rem', marginTop: 11}}><i className="fas fa-lock me-1" />No spam, unsubscribe anytime.</p>
      </div>
    </div>
  </section>
  {/* ============================================================
   FIX 6 � CONTACT FORM
   ============================================================ */}
  <section id="contact-section">
    <div className="container">
      <div className="text-center mb-5" data-aos="fade-up">
        <span className="slbl">Get In Touch</span>
        <h2 className="stitle">Contact <span>Us</span></h2>
        <div className="sline" />
        <p className="sdesc mx-auto" style={{maxWidth: 480}}>Have a question, feedback, or want to plan a special event? We'd love to hear from you.</p>
      </div>
      <div className="row g-4">
        <div className="col-lg-4" data-aos="fade-right">
          <div className="ctdark">
            <h4>Let's Talk</h4>
            <p className="ctsub">We typically respond within 2 hours during business hours.</p>
            <div className="ctitem">
              <div className="cticon"><i className="fas fa-map-marker-alt" /></div>
              <div className="ctinfo"><strong>Address</strong><span>42 Flavor Street, Manhattan,<br />New York, NY 10001</span></div>
            </div>
            <div className="ctitem">
              <div className="cticon"><i className="fas fa-phone-alt" /></div>
              <div className="ctinfo"><strong>Phone</strong><span>+1 (800) 123-4567</span></div>
            </div>
            <div className="ctitem">
              <div className="cticon"><i className="fas fa-envelope" /></div>
              <div className="ctinfo"><strong>Email</strong><span>hello@sarabfood.com</span></div>
            </div>
            <div className="ctitem">
              <div className="cticon"><i className="fas fa-clock" /></div>
              <div className="ctinfo"><strong>Working Hours</strong><span>Wed - Sun: 9 AM - 11 PM</span></div>
            </div>
            <div className="ctsocrow">
              <a href="#"><i className="fab fa-facebook-f" /></a>
              <a href="#"><i className="fab fa-instagram" /></a>
              <a href="#"><i className="fab fa-twitter" /></a>
              <a href="#"><i className="fab fa-youtube" /></a>
            </div>
          </div>
        </div>
        <div className="col-lg-8" data-aos="fade-left">
          <div className="fcard">
            <div className="row g-3">
              <div className="col-sm-6"><label className="flbl">Your Name *</label><input type="text" className="fctrl" placeholder="John Doe" /></div>
              <div className="col-sm-6"><label className="flbl">Email Address *</label><input type="email" className="fctrl" placeholder="you@email.com" /></div>
              <div className="col-sm-6"><label className="flbl">Phone Number</label><input type="tel" className="fctrl" placeholder="+1 (800) 000-0000" /></div>
              <div className="col-sm-6">
                <label className="flbl">Subject *</label>
                <select className="fctrl">
                  <option>General Inquiry</option>
                  <option>Catering &amp; Events</option>
                  <option>Feedback</option>
                  <option>Partnership</option>
                  <option>Media &amp; Press</option>
                </select>
              </div>
              <div className="col-12"><label className="flbl">Message *</label><textarea className="fctrl" rows={5} placeholder="Write your message here..." defaultValue={""} /></div>
              <div className="col-12"><button className="btn-red" id="ctcBtn"><i className="fas fa-paper-plane" />Send Message</button></div>
            </div>
            <div className="sucmsg" id="ctcOk">
              <i className="fas fa-check-circle" />
              <p>Message sent! We'll reply within 2 hours.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  {/* FOOTER */}
  
  {/* Floating cart */}
  {/* <div class="cartfl"><i class="fas fa-shopping-cart"></i><span>My Cart</span><div class="ccount" id="cartCount">0</div></div> */}
  {/* Back to top */}
  <button id="btt" onclick="window.scrollTo({top:0,behavior:'smooth'})"><i className="fas fa-chevron-up" /></button>
  {/* jQuery */}
  {/* Bootstrap 5 */}
  {/* AOS */}
  {/* Swiper */}
  {/* CounterUp */}
  {/* Main js */}
</div>


    </div>
  )
}
Home.layout = page=><DeafultLayout children={page} />
export default Home