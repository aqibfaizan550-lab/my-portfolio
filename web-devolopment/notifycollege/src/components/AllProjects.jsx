import React, { Fragment, useEffect, useState } from 'react'
import { Container, Row, Col, Card } from 'react-bootstrap'
import RestClient from '../restapi/RestClient';
import AppUrl from '../restapi/AppUrl';
import { Link } from 'react-router-dom';

const AllProject = () => {
    const [myData, setMyData] = useState([]);

    useEffect(() => {
        RestClient.GetRequest(AppUrl.ProjectAll || AppUrl.CourseAll)
            .then(result => {
                if (Array.isArray(result)) {
                    setMyData(result);
                } else {
                    setMyData([]); // Fixed: setMyData: "Data Not Found" -> setMyData([])
                }
            })
            .catch(error => {
                setMyData([]);
            });
    }, []);

    return (
        <Fragment>
            <Container className="text-center">
                <h1 className="serviceMainTitle">RECENT PROJECTS</h1>
                <div className="bottom"></div>

                <Row>
                    {Array.isArray(myData) && myData.map((project, index) => (
                        <Col lg={4} md={6} sm={12} key={project.id || index} className="mb-4">
                            <Card className="projectCard">
                                <Card.Img variant="top" src={project.img_two} />
                                <Card.Body>
                                    <Card.Title className="serviceName">
                                        {project.project_name}
                                    </Card.Title>
                                    <Card.Text className="serviceDescription">
                                        {project.project_description}
                                    </Card.Text>
                                    <Link className="btn btn-primary" to="/projectDetail">
                                        Visit Website
                                    </Link>
                                </Card.Body>
                            </Card>
                        </Col>
                    ))}
                </Row>
            </Container>
        </Fragment>
    )
}

export default AllProject;