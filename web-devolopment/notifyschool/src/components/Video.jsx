import React, { Component, Fragment } from 'react'
import { Col, Container, Modal, Row, Button } from 'react-bootstrap'
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome'
import { faVideoSlash } from '@fortawesome/free-solid-svg-icons'
import 'video-react/dist/video-react.css';
import { Player, BigPlayButton } from 'video-react';
import RestClient from '../restapi/RestClient';
import AppUrl from '../restapi/AppUrl';

class Video extends Component {
    constructor() {
        super();
        this.state = {
            show: false,
            video_description: "...",
            video_url: "...",
        }
    }

    componentDidMount(){
        RestClient.GetRequest(AppUrl.HomeVideo).then(result=>{
            this.setState({
                video_description:result[0]['video_description'],
                video_url:result[0]['video_url']
            });
        }).catch(error => {
            this.setState({ 
                video_description: "No data found!", 
                video_url: "No data found!" 
            })
        }) 
    }

    handleClose = () => this.setState({ show: false })
    handleShow = () => this.setState({ show: true })

    render() {
        return (
            <Fragment>
                <Container className="text-center">
                    <h1 className="serviceMainTitle">OUR VIDEOS</h1>
                    <div className="bottom"></div>
                    <Row>
                        <Col lg={6} md={6} sm={12}>
                            <p className="serviceDescription text-justify">
                                { this.state.video_description }
                            </p>
                        </Col>
                        <Col lg={6} md={6} sm={12} className="videoCard">
                            <FontAwesomeIcon onClick={this.handleShow} className="iconProject" icon={faVideoSlash} />
                        </Col>
                        <Modal show={this.state.show} onHide={this.handleClose}>
                            <Modal.Header closeButton>
                                <Modal.Title>Motivational Video</Modal.Title>
                            </Modal.Header>
                            <Modal.Body>
                                <Player>
                                    <source src={this.state.video_url} />
                                    <BigPlayButton position="center" />
                                </Player>
                            </Modal.Body>
                            <Modal.Footer>
                                <Button variant="secondary" onClick={this.handleClose}>
                                    Close
                                </Button>
                            </Modal.Footer>
                        </Modal>
                    </Row>
                </Container>
            </Fragment>
        )
    }
}

export default Video