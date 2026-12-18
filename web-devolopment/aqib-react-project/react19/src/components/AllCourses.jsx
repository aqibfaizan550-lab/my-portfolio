import React, { Component, Fragment } from 'react'
import { Col, Container, Row } from 'react-bootstrap'

export default function AllCourses() {
  return (
    <Fragment>
        <Container>
            <h1 className="text-center serviceMainTitle">MY COURSES</h1>
            <div className="bottom"></div>
            <Row>
                <Col lg={6} md={12} sm={12}>
                    <Row>
                        <Col lg={6} md={6} sm={12} className="p-2" >
                            <img className="courseImg" src="https://image.freepik.com/free-photo/learner-lesson_1098-14155.jpg" />
                        </Col>
                        <Col lg={6} md={6} sm={12}>
                            <h5 className="text-justify serviceName">Laravel  </h5>
                            <p className="text-justify serviceDescription">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                            <a className="courseViewMore float-left" href="#" >View Details</a>
                        </Col>
                        <Col lg={6} md={6} sm={12} className="p-2">
                            <img className="courseImg" src="https://image.freepik.com/free-photo/coach-by-whiteboard_1098-12970.jpg" />
                        </Col>
                        <Col lg={6} md={6} sm={12}>
                            <h5 className="text-justify serviceName">Core PHP  </h5>
                            <p className="text-justify serviceDescription">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                            <a className="courseViewMore float-left" href="#" >View Details</a>
                        </Col>
                    </Row>
                </Col>
                <Col lg={6} md={12} sm={12}>
                    <Row>
                        <Col lg={6} md={6} sm={12} className="p-2">
                            <img className="courseImg" src="https://image.freepik.com/free-photo/shocked-male-student-poses-desktop-home-office-uses-laptop-computer-searching-online-education-course-browses-distance-learning-website_273609-34548.jpg" />
                        </Col>
                        <Col lg={6} md={6} sm={12}>
                            <h5 className="text-justify serviceName">WordPress  </h5>
                            <p className="text-justify serviceDescription">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                            <a className="courseViewMore float-left" href="#" >View Details</a>
                        </Col>
                        <Col lg={6} md={6} sm={12} className="p-2">
                            <img className="courseImg" src="https://image.freepik.com/free-photo/training-managers_1098-16067.jpg" />
                        </Col>
                        <Col lg={6} md={6} sm={12}>
                            <h5 className="text-justify serviceName">Next JS  </h5>
                            <p className="text-justify serviceDescription">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                            <a className="courseViewMore float-left" href="#" >View Details</a>
                        </Col>
                    </Row>
                </Col>
            </Row>
                                <Row>
                <Col lg={6} md={12} sm={12}>
                    <Row>
                        <Col lg={6} md={6} sm={12} className="p-2" >
                            <img className="courseImg" src="https://image.freepik.com/free-photo/learner-lesson_1098-14155.jpg" />
                        </Col>
                        <Col lg={6} md={6} sm={12}>
                            <h5 className="text-justify serviceName">Laravel  </h5>
                            <p className="text-justify serviceDescription">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                            <a className="courseViewMore float-left" href="#" >View Details</a>
                        </Col>
                        <Col lg={6} md={6} sm={12} className="p-2">
                            <img className="courseImg" src="https://image.freepik.com/free-photo/coach-by-whiteboard_1098-12970.jpg" />
                        </Col>
                        <Col lg={6} md={6} sm={12}>
                            <h5 className="text-justify serviceName">Core PHP  </h5>
                            <p className="text-justify serviceDescription">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                            <a className="courseViewMore float-left" href="#" >View Details</a>
                        </Col>
                    </Row>
                </Col>
                <Col lg={6} md={12} sm={12}>
                    <Row>
                        <Col lg={6} md={6} sm={12} className="p-2">
                            <img className="courseImg" src="https://image.freepik.com/free-photo/shocked-male-student-poses-desktop-home-office-uses-laptop-computer-searching-online-education-course-browses-distance-learning-website_273609-34548.jpg" />
                        </Col>
                        <Col lg={6} md={6} sm={12}>
                            <h5 className="text-justify serviceName">WordPress  </h5>
                            <p className="text-justify serviceDescription">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                            <a className="courseViewMore float-left" href="#" >View Details</a>
                        </Col>
                        <Col lg={6} md={6} sm={12} className="p-2">
                            <img className="courseImg" src="https://image.freepik.com/free-photo/training-managers_1098-16067.jpg" />
                        </Col>
                        <Col lg={6} md={6} sm={12}>
                            <h5 className="text-justify serviceName">Next JS  </h5>
                            <p className="text-justify serviceDescription">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                            <a className="courseViewMore float-left" href="#" >View Details</a>
                        </Col>
                    </Row>
                </Col>
            </Row>
        </Container>


    </Fragment>
  )
}
