import React, { Component, Fragment } from 'react'
import TopNavigation from '../components/TopNavigation'
import TopContent from '../components/TopContent'
import AllServices from '../components/AllServices'
import Footer from '../components/Footer'

export default class ServicePage extends Component {
  render() {
    return (
      <Fragment>
        <TopNavigation title="services"/>
        <TopContent pageTitle="services" />
        <AllServices />
        <Footer />
      </Fragment>
    )
  }
}
