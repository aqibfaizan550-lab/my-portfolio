import React, { Fragment, useEffect, useState } from 'react'
import { Container, Row, Col } from 'react-bootstrap'

import '../assets/css/bootstrap.min.css'
import '../assets/css/custom.css'
import RestClient from '../restapi/RestClient'
import AppUrl from '../restapi/AppUrl'

const AllServices = () => {
    const [myData, setMyData] = useState([]);

    useEffect(() => {
        RestClient.GetRequest(AppUrl.Services)
            .then((result) => {
                if (Array.isArray(result)) {
                    setMyData(result);
                } else {
                    setMyData([]);
                }
            })
            .catch((error) => {
                setMyData([]);
            });
    }, []);

    return (
        <Fragment>
            <Container className="text-center">
                <h1 className="serviceMainTitle">MY SERVICES</h1>
                <div className="bottom"></div>
                <Row>
                    {Array.isArray(myData) && myData.map((service, index) => (
                        <Col lg={4} md={6} sm={12} key={service.id || index}>
                            <div className="serviceCard text-center">
                                <img className="serviceIcon" src={service.service_logo} alt={service.service_name} />
                                <h2 className="serviceName">{service.service_name}</h2>
                                <p className="serviceDescription">{service.service_description}</p>
                            </div>
                        </Col>
                    ))}
                </Row>
            </Container>
        </Fragment>  
    )
}

export default AllServices;