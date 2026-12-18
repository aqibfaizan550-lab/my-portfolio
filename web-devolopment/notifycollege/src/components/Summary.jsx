import React, { Fragment, useEffect } from 'react'
import { Container, Row, Col, Card } from 'react-bootstrap'
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome'
import { faGlobe, faLaptop, faStar, faCheckSquare } from '@fortawesome/free-solid-svg-icons'
import CountUp from 'react-countup'
import RestClient from '../restapi/RestClient'
import AppUrl from '../restapi/AppUrl'
import { useState } from 'react'
export default function Summary() {
  const [{total_course, total_student, total_reviews}, setMydata] = useState({
    total_course: "...",
    total_student: "...",
    total_reviews: "...",
  });

  useEffect (() => {
    RestClient.GetRequest(AppUrl.TotalHomeDetails).then(result=>{
      setMydata({
        total_course: result[0].total_course,
        total_student: result[0].total_student,
        total_reviews: result[0].total_reviews,
      })
    }).catch(result=>{
      setMydata({
        total_course: "No result found",
        total_student: "No result found",
        total_reviews: "No result found",
      });
    })
  })
  return (
    <Fragment>
      <h1 className="text-center serviceMainTitle">SUMMARY</h1>
      <div className="bottom"></div>
      <Container fluid={true} className="summaryBanner p-0 mt-5">
        <div className="summaryBannerOverlay">
          <Container>
            <Row>
              <Col lg={8} md={6} sm={12}>
                <Row className="countSection text-center">
                  <Col>
                    <FontAwesomeIcon className="iconProject" icon={faGlobe} />
                    <h1 className="countNumber">
                      <CountUp end={total_student} duration={2.5} enableScrollSpy scrollSpyOnce />
                    </h1>
                    <h4 className="countTitle">Students Worldwide</h4>
                    <hr className="bg-white w-25" />
                  </Col>

                  <Col>
                    <FontAwesomeIcon className="iconProject" icon={faLaptop} />
                    <h1 className="countNumber">
                      <CountUp end={total_course} duration={2.5} enableScrollSpy scrollSpyOnce />
                    </h1>
                    <h4 className="countTitle">Courses Published</h4>
                    <hr className="bg-white w-25" />
                  </Col>

                  <Col>
                    <FontAwesomeIcon className="iconProject" icon={faStar} />
                    <h1 className="countNumber">
                      <CountUp end={total_student} duration={2.5} enableScrollSpy scrollSpyOnce />
                    </h1>
                    <h4 className="countTitle">Student Reviews</h4>
                    <hr className="bg-white w-25" />
                  </Col>
                </Row>
              </Col>
              <Col lg={4} md={6} sm={12}>
                <Card className="workCard">
                  <Card.Body>
                    <Card.Title className="cardTitle">What I Have Achieved</Card.Title>
                    <hr />
                    <div className="cardSubTitle text-justify">
                      <p><FontAwesomeIcon className="iconBullent" icon={faCheckSquare} /> Requirement Gathering</p>
                      <p><FontAwesomeIcon className="iconBullent" icon={faCheckSquare} /> System Analysis</p>
                      <p><FontAwesomeIcon className="iconBullent" icon={faCheckSquare} /> Coding Testing</p>
                      <p><FontAwesomeIcon className="iconBullent" icon={faCheckSquare} /> Implementation</p>
                    </div>
                  </Card.Body>
                </Card>
              </Col>
            </Row>
          </Container>
        </div>
      </Container>
    </Fragment>
  )
}