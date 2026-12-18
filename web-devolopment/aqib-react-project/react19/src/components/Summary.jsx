import React, { Fragment } from 'react'
import { Container, Row, Col, Card } from 'react-bootstrap'
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome'
import { faGlobe, faLaptop, faStar, faCheckSquare } from '@fortawesome/free-solid-svg-icons'
import CountUp from 'react-countup'

export default function Summary() {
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
                      <CountUp end={3500} duration={2.5} enableScrollSpy scrollSpyOnce />
                    </h1>
                    <h4 className="countTitle">Students Worldwide</h4>
                    <hr className="bg-white w-25" />
                  </Col>

                  <Col>
                    <FontAwesomeIcon className="iconProject" icon={faLaptop} />
                    <h1 className="countNumber">
                      <CountUp end={22} duration={2.5} enableScrollSpy scrollSpyOnce />
                    </h1>
                    <h4 className="countTitle">Courses Published</h4>
                    <hr className="bg-white w-25" />
                  </Col>

                  <Col>
                    <FontAwesomeIcon className="iconProject" icon={faStar} />
                    <h1 className="countNumber">
                      <CountUp end={3500} duration={2.5} enableScrollSpy scrollSpyOnce />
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