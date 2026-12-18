import React, { Component, Fragment } from 'react'
import { Link } from 'react-router-dom'
import { Col, Container, Row } from 'react-bootstrap'
import RestClient from '../restapi/RestClient';
import AppUrl from '../restapi/AppUrl';
import Loading from './Loading';

class Courses extends Component {
    constructor(){
        super();
        this.state = {
            myData: [],
            loading: true
        }
    }

    componentDidMount(){
        RestClient.GetRequest(AppUrl.CourseHome).then(result => {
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
        if(this.state.loading === true){
            return <Loading />
        }
        const MyList = this.state.myData;

        const MyView = Array.isArray(MyList) && MyList.map((item, index) => {
            return (
                <Col key={index} lg={6} md={12} sm={12} className="mb-4">
                    <Row>
                        <Col lg={6} md={6} sm={12} className="p-2">
                            <img className="courseImg" src={item.small_img} alt={item.short_title || "Course"} />
                        </Col>
                        <Col lg={6} md={6} sm={12}>
                            <h5 className="text-justify serviceName">{item.short_title}</h5>
                            <p className="text-justify serviceDescription">
                                {item.short_description}
                            </p>
                            <Link className="courseViewMore float-left" to="/courseDetail">View Details</Link>
                        </Col>
                    </Row>
                </Col>
            );
        });

        return (
            <Fragment>
                <Container>
                    <h1 className="text-center serviceMainTitle">MY COURSES</h1>
                    <div className="bottom"></div>
                    <Row>
                        {MyView}
                    </Row>
                </Container>
            </Fragment>
        );
    }
}

export default Courses;