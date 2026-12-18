import React, { Component, Fragment } from 'react'
import { Link } from 'react-router-dom'
import { Container, Row, Col, Card, Button } from 'react-bootstrap'
import RestClient from '../restapi/RestClient'
import AppUrl from '../restapi/AppUrl'
import Loading from './Loading'

class RecentProject extends Component {
    
    constructor(){
        super();
        this.state={
            myData: [],
            loading: true
        }
    }

    componentDidMount(){
        RestClient.GetRequest(AppUrl.ProjectHome).then(result => {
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
        if(this.state.Loading == true){
            return <Loading />            
        }
        const MyList = this.state.myData;

        const MyView = MyList.map((item, index) => {
            return (
                <Col key={index} lg={4} md={6} sm={12}>
                    <Card className="projectCard">
                        <Card.Img variant="top" src={item.img_one} />
                        <Card.Body>
                            <Card.Title className="serviceName">{item.project_name}</Card.Title>
                            <Card.Text className="serviceDescription">
                                {/* Optional chaining ?. use ki hai taake undefined hone par error na aaye */}
                                {item.project_description?.slice(0, 80)}...
                            </Card.Text>
                            <Button variant="primary"><Link className="link-style" to={"/projectdetails/"+item.id}> View More </Link></Button>
                        </Card.Body>
                    </Card>
                </Col>
            );
        });
        
        return (
            <Fragment>
                <Container className="text-center">
                    <h1 className="serviceMainTitle">RECENT PROJECTS</h1>
                    <div className="bottom"></div>

                    <Row>
                        {MyView}
                    </Row>
                </Container>
            </Fragment>
        )
    }
}

export default RecentProject