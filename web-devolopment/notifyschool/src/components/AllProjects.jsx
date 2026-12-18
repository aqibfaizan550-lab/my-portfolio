import React, { Component, Fragment } from 'react'
import { Link } from 'react-router-dom/cjs/react-router-dom.min';
import { Container, Row, Col, Card, Button } from 'react-bootstrap'
import RestClient from '../restapi/RestClient';
import AppUrl from '../restapi/AppUrl';

class AllProjects extends Component {
    constructor(){
        super();
        this.state = {
            myData: [],
            isLoading: true 
        }        
    }

    componentDidMount(){
        RestClient.GetRequest(AppUrl.ProjectAll).then(result=>{
            this.setState({myData: Array.isArray(result) ? result : [], isLoading: false})
        }).catch(error=>{
            this.setState({myData: [], isLoading: false}) 
        })
    }

    render() {
        const MyList = this.state.myData;

        // Agar data load ho raha hai ya array nahi hai toh safe check
        const MyView = Array.isArray(MyList) && MyList.length > 0 ? MyList.map((item, index)=>{
            return(
                <Col lg={4} md={6} sm={12} key={index}>
                    <Card className="projectCard mb-4">
                        <Card.Img variant="top" src={item.img_one} />
                        <Card.Body>
                            <Card.Title className="serviceName">{item.project_name}</Card.Title>
                            <Card.Text className="serviceDescription">
                                {item.project_description ? item.project_description.slice(0, 80) : ''}
                            </Card.Text>
                            <Link to="/projectDetail" className="btn btn-primary">Visit Website</Link>
                        </Card.Body>
                    </Card>
                </Col>
            );
        }) : <Col><p>Data Not found</p></Col>; // Yahan message show kar dein agar data na ho

        return (
            <Fragment>
                <Container className="text-center mt-5">
                    <Row>
                        {MyView}
                    </Row>
                </Container>
            </Fragment>
        )
    }
}

export default AllProjects;