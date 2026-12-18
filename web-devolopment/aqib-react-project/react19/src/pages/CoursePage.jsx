import React, { Fragment } from 'react'
import TopNavigation from '../components/TopNavigation'
import PageTop from '../components/PageTop'
import AllCourses from '../components/AllCourses'
import Footer from '../components/Footer'

export default function CoursePage() {
  return (
    <Fragment>
      <TopNavigation title="courses" />
      <PageTop pageTitle="Courses"/>
      <AllCourses />
      <Footer />
    </Fragment>
  )
}
