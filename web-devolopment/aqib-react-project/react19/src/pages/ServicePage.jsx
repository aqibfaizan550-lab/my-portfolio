import React, { Fragment } from 'react'
import TopNavigation from '../components/TopNavigation'
import PageTop from '../components/PageTop'
import AllServices from '../components/AllServices'
import Footer from '../components/Footer'

export default function ServicePage() {
  return (
    <Fragment>
      <TopNavigation title="services"/>
      <PageTop pageTitle="Services"/>
      <AllServices />
      <Footer />
    </Fragment>
  )
}
