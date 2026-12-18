import React, { useEffect, useRef } from 'react';
import { Col, Container, Row } from 'react-bootstrap';
import face from '../assets/images/face.png';
import { init } from 'ityped';

const AboutMe = () => {
    const myElementRef = useRef(null);
    const initializedRef = useRef(false); // Ref flag

    useEffect(() => {
        // Agar pehle se initialize ho chuka hai toh skip kar do
        if (initializedRef.current) return;

        if (myElementRef.current) {
            myElementRef.current.innerHTML = ""; 
            
            init(myElementRef.current, { 
                showCursor: true, 
                strings: ['Web Developer', '& Instructor'],
                backDelay: 1500,
                backSpeed: 50,
                typeSpeed: 100
            });

            initializedRef.current = true; // Set flag to true
        }
    }, []);

    return (
        <Container className="text-center">
            <h1 className="serviceMainTitle">ABOUT ME</h1>
            <div className="bottom"></div>
            <Row>
                <Col lg={6} md={6} sm={12}>
                    <div className="aboutMeImage">
                        <img className="aboutImg" src={face} alt="Ayaz Ahmed Mast" />
                    </div>
                </Col>
                <Col lg={6} md={6} sm={12}>
                    <div className="aboutMeBody">
                        <h2 className="aboutMeDetails">HI There, I'm</h2>
                        <h2 className="aboutMeTitle">Ayaz Ahmed Mast</h2>
                        <h3 className="aboutMeDetails">
                            Work as <span ref={myElementRef}></span>
                        </h3>
                    </div>
                </Col>
            </Row>
        </Container>
    );
};

export default AboutMe;