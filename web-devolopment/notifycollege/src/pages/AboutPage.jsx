import React, { Fragment } from 'react'
import TopNavigation from '../components/TopNavigation';
import PageTop from '../components/PageTop';
import Footer from '../components/Footer';
import AboutDescription from '../components/AboutDescription';


export default function PortfolioPage() {
  return (
    <Fragment>
      <TopNavigation title="about" />
      <PageTop pageTitle="About"/>
      <AboutDescription />
      <Footer />
    </Fragment>
  )
}
