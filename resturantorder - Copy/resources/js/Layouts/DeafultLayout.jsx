import Footer from '@/Components/Footer'
import Navbar from '@/Components/Navbar'
import Topbar from '@/Components/Topbar'
import React from 'react'

function DeafultLayout({children}) {
  return (
    <div>
        <Topbar />
        <Navbar/>
        <main>
            
            {children}
        </main>
        <Footer/>
    </div>
  )
}

export default DeafultLayout