import React, { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import { Col, Container, Row } from "react-bootstrap";
import RestClient from "../restapi/RestClient";
import AppUrl from "../restapi/AppUrl";
import Loading from './Loading';

const Courses = () => {
    const [myData, setMyData] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        RestClient.GetRequest(AppUrl.CourseHome)
            .then((result) => {
                setTimeout(() => {
                    if (Array.isArray(result)) {
                        setMyData(result);
                    } else {
                        setMyData([]);
                    }
                    setLoading(false);
                }, 3000);
            })
            .catch(() => {
                setTimeout(() => {
                    setMyData([]);
                    setLoading(false);
                }, 3000);
            });
    }, []);

    if (loading) {
        return <Loading />;
    }

    return (
        <Container>
            <h1 className="text-center serviceMainTitle">
                MY COURSES
            </h1>

            <div className="bottom"></div>

            <Row>
                {Array.isArray(myData) && myData.map((course, index) => (
                    <Col lg={6} md={12} sm={12} key={course.id || index} >
                        <Row>
                            <Col lg={6} md={6} sm={12} className="p-2">
                                <img className="courseImg" src={course.small_img} alt={course.short_title} />
                            </Col>

                            <Col lg={6} md={6} sm={12}>
                                <h5 className="text-justify serviceName">
                                    {course.short_title}
                                </h5>

                                <p className="text-justify serviceDescription">
                                    {course.short_description}
                                </p>

                                <Link className="courseViewMore float-left" to="/courseDetail" >
                                    View Details
                                </Link>
                            </Col>
                        </Row>
                    </Col>
                ))}
            </Row>
        </Container>
    );
};

export default Courses;