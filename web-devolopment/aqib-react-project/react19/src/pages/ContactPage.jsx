import React from 'react'
import TopNavigation from '../components/TopNavigation'
import PageTop from '../components/PageTop'
import ContactSec from '../components/ContactSec'
import Footer from '../components/Footer'

export default function ContactPage() {
  return (
    <div>
      <TopNavigation title="Contact"/>
      <PageTop pageTitle="Contact us"/>
      <ContactSec />
      <Footer />
    </div>
  )
}
