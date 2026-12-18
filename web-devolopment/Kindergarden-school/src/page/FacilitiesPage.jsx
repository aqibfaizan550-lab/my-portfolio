import React from 'react'
import HeaderTop from '../component/HeaderTop'
import Facilities from '../component/Facilities'
import Navbar from '../component/Navbar'
import Footer from '../component/Footer'

export default function FacilitiesPage() {
  return (
    <div>
      <Navbar />
      <HeaderTop path="facilities" title="facilities"/>
      <Facilities />
      <Footer />
    </div>
  )
}
