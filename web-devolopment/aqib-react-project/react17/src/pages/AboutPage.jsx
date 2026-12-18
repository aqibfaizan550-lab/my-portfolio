import React, { Component, Fragment } from 'react'
import { Container, Col, Row } from 'react-bootstrap';
import TopNavigation from '../components/TopNavigation';
import TopContent from '../components/TopContent';
import AboutContent from '../components/AboutContent';
import Footer from '../components/Footer';


export default class AboutPage extends Component {
  render() {
    return (
      <Fragment>
        <TopNavigation title="About" />
        <TopContent pageTitle="about us"/>
        <AboutContent />
        <Footer />
      </Fragment>
    )
  }
}
