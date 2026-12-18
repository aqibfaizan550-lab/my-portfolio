import React from 'react'
import Navbar from '../component/Navbar'
import Footer from '../component/Footer'
import HeaderTop from '../component/HeaderTop'
import Team from '../component/Team'

export default function TeamPage() {
  return (
    <div>
      <Navbar />
      <HeaderTop path="Team" title="Team" />
      <Team />
      <Footer />
    </div>
  )
}
