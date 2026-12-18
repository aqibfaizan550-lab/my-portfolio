import React, { Component, Fragment, useEffect, useState } from 'react'
import { Container, Row, Col } from 'react-bootstrap'
import ecommerceIcon from '../assets/images/ecommerce.png'
import designIcon from '../assets/images/design.png'
import webIcon from '../assets/images/web.png'
import RestClient from "../restapi/RestClient";
import AppUrl from "../restapi/AppUrl";
import Loading from './Loading';

import '../assets/css/bootstrap.min.css'
import '../assets/css/custom.css'

export default function Services() {
    const [myData, setMyData] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        RestClient.GetRequest(AppUrl.Services)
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
        <Fragment>
            <Container className="text-center">
                <h1 className="serviceMainTitle">MY SERVICES</h1>
                <div className="bottom"></div>
                <Row>
                    {Array.isArray(myData) && myData.map((services, index) => (
                        <Col lg={4} md={6} sm={12} key={services.id || index}>
                            <div className="serviceCard text-center">
                                <img className="serviceIcon" src={services.service_logo} alt={services.service_name} />
                                <h2 className="serviceName">{services.service_name}</h2>
                                <p className="serviceDescription">{services.service_description}</p>
                            </div>
                        </Col>
                    ))}
                </Row>
            </Container>
        </Fragment>  
    )
}