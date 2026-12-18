import React, { Fragment, useEffect, useState } from 'react'
import { Container, Row, Col } from 'react-bootstrap'
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome'
import { faFacebook, faYoutube, faTwitter } from '@fortawesome/free-brands-svg-icons'
import { faEnvelope, faPhone } from '@fortawesome/free-solid-svg-icons'
import RestClient from '../restapi/RestClient'
import AppUrl from '../restapi/AppUrl'

export default function Footer() {
  // 1. Correct useState syntax
  const [footerData, setFooterData] = useState({
    address: "...",
    email: "...",
    phone: "...",
    facebook: "...",
    youtube: "...",
    twitter: "...",
    footer_credit: "...",
  });

  useEffect(() => {
    RestClient.GetRequest(AppUrl.FooterData)
      .then(result => {
        // 2. 'data' ki jagah 'result' use kiya
        if (result && result[0]) {
          setFooterData({
            address: result[0].address,
            email: result[0].email,
            phone: result[0].phone,
            youtube: result[0].youtube,
            facebook: result[0].facebook,
            twitter: result[0].twitter,
            footer_credit: result[0].footer_credit,
          });
        } else {
          setFooterData({
            address: 'No Record found',
            email: 'No Record found',
            phone: 'No Record found',
            youtube: 'No Record found',
            facebook: 'No Record found',
            twitter: 'No Record found',
            footer_credit: 'No Record found',
          });
        }
      })
      .catch(error => {
        console.error("Footer Data Error:", error);
      });
  }, []); // 3. Infinite loop rokne ke liye [] add kiya

  // Destructure values from state object
  const { address, phone, email, facebook, youtube, twitter, footer_credit } = footerData;

  return (
    <Fragment>
      <Container fluid={true} className="footerSection">
        <Row>
          <Col lg="3" md={6} sm={12} className="p-5 text-center">
            <h2 className="footerName">Follow Us </h2>
            <div className="social-container">
              <a href={facebook} className="facebook social">
                <FontAwesomeIcon icon={faFacebook} size="2x" />
              </a>
              <a href={youtube} className="youtube social">
                <FontAwesomeIcon icon={faYoutube} size="2x" />
              </a>
              <a href={twitter} className="twitter social">
                <FontAwesomeIcon icon={faTwitter} size="2x" />
              </a>
            </div>
          </Col>
          <Col lg="3" md={6} sm={12} className="p-5 text-justify">
            <h2 className="footerName">Address </h2>
            <p className="footerDescription">
              {address} <br />
              <FontAwesomeIcon icon={faEnvelope} /> Email : {email}<br />
              <FontAwesomeIcon icon={faPhone} /> Phone : {phone}<br />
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
        <a className="copyrightlink" href="#">{footer_credit}</a>
      </Container>
    </Fragment>
  );
}