import React, { Component } from 'react'
import TopNavigation from '../components/TopNavigation'
import TopContent from '../components/TopContent'
import ContactSec from '../components/ContactSec'
import Footer from '../components/Footer'

export default class ConatctPage extends Component {
  render() {
    return (
      <div>
        <TopNavigation title="contact"/>
        <TopContent pageTitle="Contact us" />
        <ContactSec />
        <Footer />
      </div>
    )
  }
}
