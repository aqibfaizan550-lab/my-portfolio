import React, { Fragment, useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { Container, Row, Col, Card } from 'react-bootstrap';
import RestClient from '../restapi/RestClient';
import AppUrl from '../restapi/AppUrl';
import Loading from './Loading';

export default function RecentProject() {
    const [myData, setMyData] = useState([]);
    const [loading, setLoading] = useState(true);
    useEffect(() => {
        RestClient.GetRequest(AppUrl.ProjectHome)
            .then((result) => {
                setTimeout(() => {
                    if (Array.isArray(result)) {
                        setMyData(result);
                    } else if (result && Array.isArray(result.data)) {
                        setMyData(result.data);
                    } else {
                        setMyData([]);
                    }
                    setLoading(false);
                }, 300)
            })
            .catch(() => {
                setTimeout(() => {
                    setMyData([]);
                    setLoading(false);
                }, 3000);
            });
    }, []); 

    if(loading){
        return <Loading/>
    }
    return (
        <Fragment>
            <Container className="text-center">
                <h1 className="serviceMainTitle">RECENT PROJECTS</h1>
                <div className="bottom"></div>

                <Row>
                    {}
                    {Array.isArray(myData) && myData.map((projects, index) => (
                        <Col lg={4} md={6} sm={12} key={projects.id || index}>
                            <Card className="projectCard">
                                <Card.Img variant="top" src={projects.img_two} alt={projects.project_name} />
                                <Card.Body>
                                    <Card.Title className="serviceName">{projects.project_name}</Card.Title>
                                    <Card.Text className="serviceDescription">
                                        {projects.project_description}
                                    </Card.Text>
                                    <Link className="btn btn-primary" to={"projectdetail/"+projects.id}>View More</Link>
                                </Card.Body>
                            </Card>
                        </Col>
                    ))}
                </Row>
            </Container>
        </Fragment>
    );
}