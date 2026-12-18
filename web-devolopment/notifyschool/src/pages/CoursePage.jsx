import React, { Component } from 'react'
import TopNavigation from '../components/TopNavigation'
import TopContent from '../components/TopContent'
import AllCourses from '../components/AllCourses'
import Footer from '../components/Footer'

export default class CoursePage extends Component {
  render() {
    return (
      <div>
        <TopNavigation title="courses" />
        <TopContent pageTitle="Courses" />
        <AllCourses />
        <Footer />
      </div>
    )
  }
}
