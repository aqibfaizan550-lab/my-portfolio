import React from 'react'
import Navbar from '../component/Navbar'
import Footer from '../component/Footer'
import PageHeader from '../component/HeaderTop'
import Appointment from '../component/Appointment'

export default function AppointmentPage() {
  return (
    <div>
      <Navbar />
      <PageHeader path="appointment" title="appointment"/>
      <Appointment />
      <Footer />
    </div>
  )
}
