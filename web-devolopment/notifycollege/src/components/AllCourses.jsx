import React, { Fragment, useEffect, useState } from 'react'
import { Col, Container, Row } from 'react-bootstrap'
import { Link } from 'react-router-dom'
import RestClient from '../restapi/RestClient'
import AppUrl from '../restapi/AppUrl'

const AllCourses = () => {
  const [myData, setMyData] = useState([]);

  useEffect(() => {
    RestClient.GetRequest(AppUrl.CourseAll).then(result => {
        if (Array.isArray(result)) {
            setMyData(result);
        } else {
            setMyData([]);
        }
    }).catch(error => {
        setMyData([]);
    });
  }, []);

  return (
    <Fragment>
        <Container>
            <h1 className="text-center serviceMainTitle">MY COURSES</h1>
            <div className="bottom"></div>
            <Row>
                <Col lg={12} md={12} sm={12}>
                    <Row>
                        {Array.isArray(myData) && myData.map((course, index) => (
                            <Fragment key={course.id || index}>
                                <Col lg={3} md={6} sm={12} className="p-2">
                                    <img className="courseImg" src={course.small_img} alt={course.short_title} />
                                </Col>
                                <Col lg={3} md={6} sm={12}>
                                    <h5 className="text-justify serviceName">{course.short_title}</h5>
                                    <p className="text-justify serviceDescription">{course.short_description}</p>
                                    <Link className="courseViewMore float-left" to="/coursedetail">View Details</Link>
                                </Col>
                            </Fragment>
                        ))}
                    </Row>
                </Col>
            </Row>
        </Container>
    </Fragment>
  )
}

export default AllCourses;