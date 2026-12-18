import React, { Component, Fragment } from 'react'
import { Container, Row, Col } from 'react-bootstrap'
import ecommerceIcon from '../assets/images/ecommerce.png'
import designIcon from '../assets/images/design.png'
import webIcon from '../assets/images/web.png'

import '../assets/css/bootstrap.min.css'
import '../assets/css/custom.css'

class Services extends Component {
    render() {
        return (
            <Fragment>
                <Container className="text-center">
                    <h1 className="serviceMainTitle">MY SERVICES</h1>
                    <div className="bottom"></div>
                    <Row>
                        <Col lg={4} md={6} sm={12}>
                            <div className="serviceCard text-center">
                                <img className="serviceIcon" src={ecommerceIcon} />
                                <h2 className="serviceName">Ecommerce</h2>
                                <p className="serviceDescription">I will design and develop ecommerce online store website.</p>
                            </div>
                        </Col>
                        <Col lg={4} md={6} sm={12}>
                            <div className="serviceCard text-center">
                                <img className="serviceIcon" src={designIcon} />
                                <h2 className="serviceName">Web Design</h2>
                                <p className="serviceDescription">Qualified web design and attractive effects which catches visitor’s Eye.</p>
                            </div>
                        </Col>
                        <Col lg={4} md={6} sm={12}>
                            <div className="serviceCard text-center">
                                <img className="serviceIcon" src={webIcon} />
                                <h2 className="serviceName">Web Development</h2>
                                <p className="serviceDescription">Clean and fresh issue free code to make your website dynamic perfectly.</p>
                            </div>
                        </Col>
                    </Row>
                </Container>
            </Fragment>
        )
    }
}

export default Services;
