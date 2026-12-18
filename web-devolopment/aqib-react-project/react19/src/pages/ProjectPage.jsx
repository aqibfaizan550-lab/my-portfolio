import React from 'react'
import TopNavigation from '../components/TopNavigation'
import PageTop from '../components/PageTop'
import AllProjects from '../components/AllProjects'
import Footer from '../components/Footer'

export default function ProjectPage() {
  return (
    <div>
      <TopNavigation title="project"/>
      <PageTop pageTitle="Portfolio"/>
      <AllProjects/>
      <Footer />
    </div>
  )
}
