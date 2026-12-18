import React, { useState } from 'react';
import { Col, Container, Modal, Row, Button } from 'react-bootstrap';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faVideoSlash } from '@fortawesome/free-solid-svg-icons';
import 'video-react/dist/video-react.css';
import { Player, BigPlayButton } from 'video-react';

const Video = () => {
    const [show, setShow] = useState(false);

    const handleClose = () => setShow(false);
    const handleShow = () => setShow(true);

    return (
        <Container className="text-center">
            <h1 className="serviceMainTitle">OUR VIDEOS</h1>
            <div className="bottom"></div>
            <Row>
                <Col lg={6} md={6} sm={12}>
                    <p className="serviceDescription text-justify">
                        Hi! I'm Ayaz Ahmed Mast. I'm a web developer with a serious love for teaching I am a founder of Al-Fateem Academy and a passionate Web Developer, Programmer & Instructor.<br /><br />
                        I am working for the last 15 years and have created several successful websites running on the internet.
                        I try to create a project-based course that helps you to learn professionally and make you feel as a
                        complete developer. Al-Fateem Academy exists to help you succeed in life.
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
                            <source src="https://media.w3.org/2010/05/sintel/trailer.mp4" />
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