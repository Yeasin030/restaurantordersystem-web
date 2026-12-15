import React from 'react'

function Topbar() {
  return (
    <div>
    <div id="topbar">
      <div className="container">
        <div className="d-flex justify-content-between align-items-center flex-wrap gap-2">
          <div className="top-contact d-flex flex-wrap">
            <span><i className="fas fa-phone-alt" />+1 (800) 123-4567</span>
            <span><i className="fas fa-envelope" />hello@sarabfood.com</span>
            <span><i className="fas fa-map-marker-alt" />42 Flavor Street, NY</span>
          </div>
          <div className="d-flex align-items-center gap-3">
            <span className="ttag"><i className="fas fa-fire me-1" />Free Delivery Today!</span>
            <div className="tsoc">
              <a href="#"><i className="fab fa-facebook-f" /></a>
              <a href="#"><i className="fab fa-instagram" /></a>
              <a href="#"><i className="fab fa-tiktok" /></a>
              <a href="#"><i className="fab fa-youtube" /></a>
            </div>
          </div>
        </div>
      </div>
    </div>

    </div>
  )
}

export default Topbar