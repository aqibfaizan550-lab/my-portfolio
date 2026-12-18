import React, { Component, Fragment } from 'react';
import { Container, Row, Col } from 'react-bootstrap';
import { Link } from 'react-router-dom';
import RestClient from '../restapi/RestClient';
import AppUrl from '../restapi/AppUrl';

class AllCourses extends Component {
    constructor() {
        super();
        this.state = {
            myData: []
        };
    }

    componentDidMount() {
        RestClient.GetRequest(AppUrl.CourseAll)
            .then(result => {
                if (Array.isArray(result)) {
                    this.setState({ myData: result });
                } else {
                    this.setState({ myData: [] });
                }
            })
            .catch(error => {
                this.setState({ myData: [] });
            });
    }

    render() {
        const MyList = this.state.myData;

        // map کے اندر 'item' استعمال کیا ہے تاکہ conflict نہ ہو
        const MyView = Array.isArray(MyList) && MyList.map((item, index) => {
            return (
                <Col key={index} lg={6} md={12} sm={12} className="mb-4">
                    <Row>
                        <Col lg={6} md={6} sm={12} className="p-2">
                            {/* item.small_img استعمال کریں */}
                            <img className="courseImg img-fluid" src={item.small_img} alt={item.short_title} />
                        </Col>
                        <Col lg={6} md={6} sm={12}>
                            {/* item.short_title اور item.short_description استعمال کریں */}
                            <h5 className="text-justify serviceName">{item.short_title}</h5>
                            <p className="text-justify serviceDescription">{item.short_description}</p>
                            <Link className="courseViewMore float-left" to={"/courseDetail/" + item.id}>View Details</Link>
                        </Col>
                    </Row>
                </Col>
            );
        });

        return (
            <Fragment>
                <Container className='mt-5'>
                    <Row>
                        {MyView}
                    </Row>
                </Container>
            </Fragment>
        );
    }
}

export default AllCourses;