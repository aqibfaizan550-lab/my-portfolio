import React, { Component, Fragment } from 'react'
import { Container, Row, Col } from 'react-bootstrap'
import ecommerceIcon from '../assets/images/ecommerce.png'
import designIcon from '../assets/images/design.png'
import webIcon from '../assets/images/web.png'

import '../assets/css/bootstrap.min.css'
import '../assets/css/custom.css'
import RestClient from '../restapi/RestClient'
import AppUrl from '../restapi/AppUrl'

class Services extends Component {
    constructor(){
        super();
        this.state = {
            myData: []
        }
    }
    componentDidMount() {
        RestClient.GetRequest(AppUrl.Services).then(result => {
            // Check karein ke result valid array hai
            if (Array.isArray(result)) {
                this.setState({ myData: result });
            } else {
                this.setState({ myData: [] });
            }
        }).catch(error => {
            // Error aane par state ko empty array hi rakhein
            this.setState({ myData: [] });
        });
    }

    render() {
        const MyList = this.state.myData;

        // Callback parameter ko 'item' naam diya taake confusion na ho
        const MyView = Array.isArray(MyList) && MyList.map((item, index) => {
            return (
                <Col key={index} lg={4} md={6} sm={12}>
                    <div className="serviceCard text-center">
                        <img className="serviceIcon" src={item.service_logo} alt={item.service_name || "Service"} />
                        <h2 className="serviceName">{item.service_name}</h2>
                        <p className="serviceDescription">
                            {/* Optional chaining ?. use ki hai safe rendering ke liye */}
                            {item.service_description?.substring(0, 80)}...
                        </p>
                    </div>
                </Col>
            );
        });

        return (
            <Fragment>
                <Container className="text-center">
                    <h1 className="serviceMainTitle">MY SERVICES</h1>
                    <div className="bottom"></div>
                    <Row>
                        {MyView}
                    </Row>
                </Container>
            </Fragment>
        );
    }
}

export default Services;
