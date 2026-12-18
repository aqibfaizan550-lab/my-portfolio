import React from 'react'
import Navbar from '../component/Navbar'
import PageHeader from '../component/HeaderTop'
import Footer from '../component/Footer'
import CallToAction from '../component/CallToAction'
export default function CallToActionPage() {
  return (
    <div>
      <Navbar />
      <PageHeader path="call to action" title="call to action" />
      <CallToAction />
      <Footer/>
    </div>
  )
}
