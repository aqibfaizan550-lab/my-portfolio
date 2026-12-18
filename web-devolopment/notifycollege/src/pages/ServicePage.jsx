import React, { Fragment } from 'react'
import AllServices from '../components/AllServices'
import TopNavigation from '../components/TopNavigation'
import Footer from '../components/Footer'

const ServicePage = () => {
  return (
    <Fragment>
      <TopNavigation />
      <AllServices />
      <Footer />
    </Fragment>
  )
}

export default ServicePage;