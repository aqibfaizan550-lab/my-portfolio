import React, { Component, Fragment } from 'react'
import { Col, Container, Row } from 'react-bootstrap'
import pageone from '../assets/images/page1.png';
import pagetwo from '../assets/images/page2.png';
import pagethree from '../assets/images/page3.png';
import imgone from '../assets/images/19.png';
import imgtwo from '../assets/images/20.png';
import imgthree from '../assets/images/21.png';

export default class Welcome extends Component {
  render() {
    return (
      <Fragment>

        <div className="intro-area--top">
            <Container>
                <Row>
                    <Col lg={12} md={12} sm={12}>
                    <div className="section-title text-center">
                        <div className="intro-area-inner">
                            <h6 className="sub-title double-line">Welcome</h6>
                            <h2 className="maintitle">An exemplary<br></br>learning community</h2>
                            <Container className="text-center mt-5">
                                <Row> 
                                    <Col lg={4} md={6} sm={12}>
                                        <img src={pageone}/>
                                        <h1 className="serviceName">Easy As it Gets </h1>
                                        <p className="serviceDescription">Lorem ipsum dolor</p>
                                    </Col>
                                    <Col lg={4} md={6} sm={12}>
                                        <img src={pagetwo}/>
                                        <h1 className="serviceName">Easy As it Gets </h1>
                                        <p className="serviceDescription">Lorem ipsum dolor</p>
                                    </Col>
                                    <Col lg={4} md={6} sm={12}>
                                        <img src={pagethree}/>
                                        <h1 className="serviceName">Easy As it Gets </h1>
                                        <p className="serviceDescription">Lorem ipsum dolor</p>
                                    </Col>
                                </Row>
                                <Row className='intro-footer bg-base text-center mt-5'>
                                    <Col lg={4} md={6} sm={12}>
                                        <Row>
                                            <Col lg={6} md={6} sm={12}>
                                                <img src={imgone} className='sideImg'/>
                                            </Col>
                                            <Col lg={6} md={6} sm={12}>
                                                <h5 className="text-justify homeIntro">Development</h5>
                                                <p className="text-justify serviceDescription">Lorem ipsum dolor</p>
                                            </Col>
                                        </Row>
                                    </Col>
                                    <Col lg={4} md={6} sm={12}>
                                        <Row>
                                            <Col lg={6} md={6} sm={12}>
                                                <img src={imgtwo} className='sideImg'/>
                                            </Col>
                                            <Col lg={6} md={6} sm={12}>
                                                <h5 className="text-justify homeIntro">Designing</h5>
                                                <p className="text-justify serviceDescription">Lorem ipsum dolor</p>
                                            </Col>
                                        </Row>
                                    </Col>
                                    <Col lg={4} md={6} sm={12}>
                                        <Row>
                                            <Col lg={6} md={6} sm={12}>
                                                <img src={imgthree} className='sideImg'/>
                                            </Col>
                                            <Col lg={6} md={6} sm={12}>
                                                <h5 className="text-justify homeIntro">Video</h5>
                                                <p className="text-justify serviceDescription">Lorem ipsum dolor</p>
                                            </Col>
                                        </Row>
                                    </Col>
                                </Row>
                            </Container>
                        </div>
                    </div>
                    </Col>
                </Row>
            </Container>
        </div>

      </Fragment>
    )
  }
}
