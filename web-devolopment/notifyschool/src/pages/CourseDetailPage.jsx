import React, { Component } from 'react'
import TopNavigation from '../components/TopNavigation'
import Footer from '../components/Footer'
import TopContent from '../components/TopContent'
import CourseDetail from '../components/CourseDetail'

export default class CourseDetailPage extends Component {
  render() {
    return (
      <div>
        <TopNavigation title="course Detail" />
        <TopContent pageTitle="course Detail" />
        <CourseDetail />
        <Footer />
      </div>
    )
  }
}
