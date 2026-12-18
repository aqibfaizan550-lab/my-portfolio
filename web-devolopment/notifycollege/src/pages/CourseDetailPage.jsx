import React from 'react'
import { Fragment } from 'react'
import TopNavigation from '../components/TopNavigation'
import Footer from '../components/Footer'
import PageTop from '../components/PageTop'
import CourseDetail from '../components/CourseDetail'

export default function CourseDetailPage() {
  return (
    <Fragment>
      <TopNavigation title="course Detail"/>
      <PageTop pageTitle="Course Detail"/>
      <CourseDetail />
      <Footer />
    </Fragment>
  )
}
