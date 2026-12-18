import React, { Fragment } from 'react'
import TopNavigation from '../components/TopNavigation';
import PageTop from '../components/PageTop';
import Footer from '../components/Footer';
import AllProjects from '../components/AllProjects';


export default function PortfolioPage() {
  return (
    <Fragment>
      <TopNavigation PageTile="portfolio"/>
      <PageTop PageTile="Portfolio"/>
      <AllProjects />
      <Footer />
    </Fragment>
  )
}
