import React from 'react'
import { Fragment } from 'react'
import TopNavigation from '../components/TopNavigation'
import PageTop from '../components/PageTop'
import Footer from '../components/Footer'
import ProjectDetail from '../components/ProjectDetail'

export default function ProjectDetailPage() {
  
  return (
    <Fragment>
        <TopNavigation title="project Detail" />
        <PageTop pageTitle="Project Detail"/>
        <ProjectDetail />
        <Footer />
    </Fragment>
  )
}
