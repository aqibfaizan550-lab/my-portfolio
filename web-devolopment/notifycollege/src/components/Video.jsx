import React, { useEffect, useState } from 'react';
import { Col, Container, Modal, Row, Button } from 'react-bootstrap';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faVideoSlash } from '@fortawesome/free-solid-svg-icons';
import 'video-react/dist/video-react.css';
import { Player, BigPlayButton } from 'video-react';
import RestClient from '../restapi/RestClient';
import AppUrl from '../restapi/AppUrl';

const Video = () => {
    const [show, setShow] = useState(false);

    const handleClose = () => setShow(false);
    const handleShow = () => setShow(true);

    // Standard state initialization
    const [myData, setMyData] = useState({ 
        video_description: "Loading...", 
        video_url: "" 
    });

    useEffect(() => {
        RestClient.GetRequest(AppUrl.HomeVideo).then(result => {
            if (result && result[0]) {
                setMyData({
                    video_description: result[0].video_description,
                    video_url: result[0].video_url,
                });
            } else {
                setMyData({ 
                    video_description: 'Video Description Not found', 
                    video_url: 'Video Url Not found' 
                });
            }
        }).catch(error => {
            setMyData({
                video_description: "video description not found",
                video_url: "video url not found",
            });
        });
    }, []);

    return (
        <Container className="text-center">
            <h1 className="serviceMainTitle">OUR VIDEOS</h1>
            <div className="bottom"></div>
            <Row>
                <Col lg={6} md={6} sm={12}>
                    <p className="serviceDescription text-justify">
                        {myData.video_description}
                    </p>
                </Col>
                <Col lg={6} md={6} sm={12} className="videoCard">
                    <FontAwesomeIcon onClick={handleShow} className="iconProject" icon={faVideoSlash} />
                </Col>
                <Modal show={show} onHide={handleClose}>
                    <Modal.Header closeButton>
                        <Modal.Title>Motivational Video</Modal.Title>
                    </Modal.Header>
                    <Modal.Body>
                        <Player>
                            <source src={myData.video_url} />
                            <BigPlayButton position="center" />
                        </Player>
                    </Modal.Body>
                    <Modal.Footer>
                        <Button variant="secondary" onClick={handleClose}>
                            Close
                        </Button>
                    </Modal.Footer>
                </Modal>
            </Row>
        </Container>
    );
};

export default Video;