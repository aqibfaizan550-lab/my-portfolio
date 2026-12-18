import React, { Component, Fragment } from 'react'
import { Container, Row, Col } from 'react-bootstrap'
import RestClient from '../restapi/RestClient'
import AppUrl from '../restapi/AppUrl'
import Loading from './Loading';

class Services extends Component {
    constructor() {
        super();
        this.state={
            myData: [],
            Loading: true,
        }
    }

    componentDidMount(){
        RestClient.GetRequest(AppUrl.Services).then(result => {
            // Yahan setTimeout lagaya hai 3 seconds (3000ms) ke delay ke liye
            setTimeout(() => {
                if (Array.isArray(result)) {
                    this.setState({ myData: result, loading: false });
                } else {
                    this.setState({ myData: [], loading: false });
                }
            }, 3000); // 3 seconds delay taake loader saaf nazar aaye

        }).catch(error => {
            setTimeout(() => {
                this.setState({ myData: [], loading: false });
            }, 3000);
        });
    }


    render() {
        if(this.state.loading == true){
            return <Loading />
        }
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