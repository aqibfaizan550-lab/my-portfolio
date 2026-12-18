import React, { Component, Fragment } from 'react'
import { Container, Row, Col, Card } from 'react-bootstrap'
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome'
import { faCheckSquare } from '@fortawesome/free-solid-svg-icons'
import { faGlobe } from '@fortawesome/free-solid-svg-icons'
import { faLaptop } from '@fortawesome/free-solid-svg-icons'
import { faStar } from '@fortawesome/free-solid-svg-icons'
import CountUp from 'react-countup'
import VisibilitySensor from 'react-visibility-sensor'
import RestClient from '../restapi/RestClient'
import AppUrl from '../restapi/AppUrl'

class Summary extends Component {
    constructor(){
        super();
        this.state={
            total_course: "...",
            total_student: "...",
            total_review: "..."
        };
    }

    componentDidMount(){
        RestClient.GetRequest(AppUrl.TotalHomeDetails).then(result=>{
            this.setState({
                total_course: result[0]['total_course'],
                total_student: result[0]['total_student'],
                total_reviews: result[0]['total_reviews'],
            })
        }).catch(error=>{
            this.setState({
                total_course: "No data found!",
                total_review: "No data found!",
                total_student: "No data found!",
            })
        })
    }
    render() {
        return (
            <Fragment>
                <h1 className="text-center serviceMainTitle">SUMMARY</h1>
                <div className="bottom"></div>
                <Container fluid={true} className="summaryBanner p-0 mt-5" >
                    <div className="summaryBannerOverlay">
                        <Container>
                            <Row>
                                <Col lg={8} md={6} sm={12}>
                                    <Row className="countSection text-center">
                                        <Col>
                                            <FontAwesomeIcon className="iconProject" icon={faGlobe} />
                                            <h1 className="countNumber">
                                                <CountUp start={0} end={this.state.total_student}>
                                                    {({ countUpRef, start }) => (
                                                        <VisibilitySensor onChange={start} delayedCall>
                                                            <span ref={countUpRef} />
                                                        </VisibilitySensor>
                                                    )}
                                                </CountUp>
                                            </h1>
                                            <h4 className="countTitle">Students Worldwide</h4>
                                            <hr className="bg-white w-25" />
                                        </Col>

                                        <Col>
                                            <FontAwesomeIcon className="iconProject" icon={faLaptop} />
                                            <h1 className="countNumber">
                                                <CountUp start={0} end={this.state.total_course}>
                                                    {({ countUpRef, start }) => (
                                                        <VisibilitySensor onChange={start} delayedCall>
                                                            <span ref={countUpRef} />
                                                        </VisibilitySensor>
                                                    )}
                                                </CountUp>
                                            </h1>
                                            <h4 className="countTitle">Courses Published</h4>
                                            <hr className="bg-white w-25" />
                                        </Col>

                                        <Col>
                                            <FontAwesomeIcon className="iconProject" icon={faStar} />
                                            <h1 className="countNumber">
                                                <CountUp start={0} end={this.state.total_student}>
                                                    {({ countUpRef, start }) => (
                                                        <VisibilitySensor onChange={start} delayedCall>
                                                            <span ref={countUpRef} />
                                                        </VisibilitySensor>
                                                    )}
                                                </CountUp>
                                            </h1>
                                            <h4 className="countTitle">Student Reviews</h4>
                                            <hr className="bg-white w-25" />
                                        </Col>
                                    </Row>
                                </Col>
                                <Col lg={4} md={6} sm={12}>
                                    <Card className="workCard" >
                                        <Card.Body>
                                            <Card.Title className="cardTitle" >What I Have Achieved</Card.Title>
                                            <hr />
                                            <Card.Text>
                                                <p className="cardSubTitle text-justify"><FontAwesomeIcon className="iconBullent" icon={faCheckSquare} /> Requirment Gathering </p>
                                                <p className="cardSubTitle text-justify"><FontAwesomeIcon className="iconBullent" icon={faCheckSquare} /> System Analysis </p>
                                                <p className="cardSubTitle text-justify"><FontAwesomeIcon className="iconBullent" icon={faCheckSquare} /> Coding Testing </p>
                                                <p className="cardSubTitle text-justify"><FontAwesomeIcon className="iconBullent" icon={faCheckSquare} /> Implementation </p>
                                            </Card.Text>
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
}

export default Summary
