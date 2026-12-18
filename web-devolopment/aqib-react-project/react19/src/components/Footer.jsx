import React, { Component, Fragment } from 'react'
import { Container, Row, Col } from 'react-bootstrap'
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome'
// faTwitter ki jagah faXTwitter import karein:
import { faFacebook, faYoutube, faTwitter } from '@fortawesome/free-brands-svg-icons'
import { faEnvelope, faPhone } from '@fortawesome/free-solid-svg-icons'

export default function Footer() {
  return (
    <Fragment>
      <Container fluid={true} className="footerSection">
        <Row>
          <Col lg="3" md={6} sm={12} className="p-5 text-center">
            <h2 className="footerName">Follow Us </h2>
            <div className="social-container">
              <a href="#" className="facebook social">
                <FontAwesomeIcon icon={faFacebook} size="2x" />
              </a>
              <a href="#" className="youtube social">
                <FontAwesomeIcon icon={faYoutube} size="2x" />
              </a>
              <a href="#" className="twitter social">
                <FontAwesomeIcon icon={faTwitter} size="2x" />
              </a>
            </div>
          </Col>
          <Col lg="3" md={6} sm={12} className="p-5 text-justify">
            <h2 className="footerName">Address </h2>
            <p className="footerDescription">
              Off#91, Falak Corporate City Bolton Market, Karachi, Pakistan. <br />
              <FontAwesomeIcon icon={faEnvelope} /> Email : Support@afa.com<br />
              <FontAwesomeIcon icon={faPhone} /> Phone : 3411811<br />
            </p>
          </Col>
          <Col lg="3" md={6} sm={12} className="p-5 text-justify">
            <h2 className="footerName">Information </h2>
            <a className="footerLink" href="#">About Me </a> <br />
            <a className="footerLink" href="#">Company Profile </a> <br />
            <a className="footerLink" href="#">Contact Us </a> <br />
          </Col>
          <Col lg="3" md={6} sm={12} className="p-5 text-justify">
            <h2 className="footerName">Policy </h2>
            <a className="footerLink" href="#">Refund Policy </a> <br />
            <a className="footerLink" href="#">Terms And Condition </a> <br />
            <a className="footerLink" href="#">Privacy Policy </a> <br />
          </Col>
        </Row>
      </Container>
      <Container fluid={true} className="text-center copyrightSection">
        <a className="copyrightlink" href="#">© Copyright 2009-2026 by Al-Fateem Academy, All Rights Reserved</a>
      </Container>
    </Fragment>
  );
}