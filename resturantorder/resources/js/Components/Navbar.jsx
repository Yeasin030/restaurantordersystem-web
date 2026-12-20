import { Link, usePage } from '@inertiajs/react'
import React from 'react'

function Navbar() {
  const user = usePage().props.auth.user
  return (
    <div>
        <nav className="navbar navbar-expand-lg" id="nav">
    <div className="container">
      <a className="navbar-brand" href="/">
        <div className="blogo">
          <div className="bico"><i className="fas fa-utensils" /></div>
          <div>
            <div className="bname">Sar<span>ab</span></div>
            <div className="bsub">Fast Food &amp; Restaurant</div>
          </div>
        </div>
      </a>
      <button className="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
        <i className="fas fa-bars" style={{color: 'var(--primary)', fontSize: '1.35rem'}} />
      </button>
      <div className="collapse navbar-collapse" id="navmenu">
        <ul className="navbar-nav mx-auto">
          <li className="nav-item"><Link className="nav-link active" href="/">Home</Link></li>
          <li className="nav-item"><Link className="nav-link" href="/menu">Menu</Link></li>
          <li className="nav-item"><Link className="nav-link" href="/chefs">Chefs</Link></li>
          <li className="nav-item"><Link className="nav-link" href="/reservation">Reservation</Link></li>
          <li className="nav-item"><Link className="nav-link" href="/reviews">Reviews</Link></li>
          <li className="nav-item"><Link className="nav-link" href="#contact-section">Contact</Link></li>
          <li className="nav-item"><Link className="nav-link" href="#about">About</Link></li>
        </ul>
        <div className="d-flex align-items-center gap-1">
          {/* FIX 1: Search button */}
          <button id="navSearchBtn" title="Search"><i className="fas fa-search" /></button>
          {user?.role === 'admin' ? (
            <Link href={route('admin.dashboard')} className="nav-link nav-cta">
              <i className="fas fa-user-shield me-1" />Admin
            </Link>
          ) : user?.role === 'kitchen' ? (
            <Link href={route('kitchen.dashboard')} className="nav-link nav-cta">
              <i className="fas fa-utensils me-1" />Kitchen
            </Link>
          ) : user ? (
            <Link href="/profile" className="nav-link nav-cta" title="Profile">
              <i className="fas fa-user me-1" />{user.name.split(' ')[0]}
            </Link>
          ) : (
            <Link href="/login" className="nav-link nav-cta">
              <i className="fas fa-user me-1" />Login
            </Link>
          )}
          {user && (
            <Link href={route('logout')} method="post" as="button" className="nav-link nav-cta">
              <i className="fas fa-right-from-bracket me-1" />Log out
            </Link>
          )}
          <Link href="/menu" className="nav-link nav-cta"><i className="fas fa-shopping-bag me-1" />Order Now</Link>
        </div>
      </div>
    </div>
  </nav>
    </div>
  )
}

export default Navbar