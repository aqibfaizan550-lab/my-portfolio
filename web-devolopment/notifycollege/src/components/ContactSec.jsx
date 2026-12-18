import React, { useState, useEffect, Fragment } from 'react';
import { Col, Container, Form, Row, Button } from 'react-bootstrap';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faEnvelope, faPhone } from '@fortawesome/free-solid-svg-icons';
import RestClient from '../restapi/RestClient';
import AppUrl from '../restapi/AppUrl';

export default function ContactSec() {
    const [address, setAddress] = useState("...");
    const [emailData, setEmailData] = useState("...");
    const [phone, setPhone] = useState("...");

    // Form states
    const [name, setName] = useState('');
    const [email, setEmail] = useState('');
    const [message, setMessage] = useState('');

    useEffect(() => {
        RestClient.GetRequest(AppUrl.FooterData)
            .then(result => {
                if (result && result.length > 0) {
                    setAddress(result[0]['address'] || 'No record found');
                    setEmailData(result[0]['email'] || 'No record found');
                    setPhone(result[0]['phone'] || 'No record found');
                }
            })
            .catch(error => {
                setAddress('No record found');
                setEmailData('No record found');
                setPhone('No record found');
            });
    }, []);

    const sendContact = (e) => {
        e.preventDefault();

        let jsonObject = { name: name, email: email, message: message };

        RestClient.PostRequest(AppUrl.ContactSend, jsonObject)
            .then(result => {
                if (result && result.message) {
                    alert(result.message);
                    setName('');
                    setEmail('');
                    setMessage('');
                } else {
                    alert("Opss! something went wrong.");
                }
            })
            .catch(error => {
                alert("Opss! something went wrong.");
            });
    };

    return (
        <Fragment>
            <Container className="mt-5">
                <Row>
                    <Col lg={6} md={6} sm={12}>
                        <h1 className="serviceName">Quick Connect</h1>
                        <Form onSubmit={sendContact}>
                            <Form.Group>
                                <Form.Control 
                                    className='mb-3' 
                                    type="text" 
                                    placeholder="Enter Your Name" 
                                    value={name}
                                    onChange={(e) => setName(e.target.value)}
                                    required
                                />
                            </Form.Group>
                            <Form.Group>
                                <Form.Control 
                                    className='mb-3' 
                                    type="email" 
                                    placeholder="Enter Your Email" 
                                    value={email}
                                    onChange={(e) => setEmail(e.target.value)}
                                    required
                                />
                            </Form.Group>
                            <Form.Group>
                                <Form.Control 
                                    className='mb-3' 
                                    as="textarea" 
                                    rows={3} 
                                    placeholder='Enter Your Message' 
                                    value={message}
                                    onChange={(e) => setMessage(e.target.value)}
                                    required
                                />
                            </Form.Group>
                            <Button variant="primary" type="submit">
                                Submit
                            </Button>
                        </Form>
                    </Col>
                    <Col lg={6} md={6} sm={12}>
                        <h1 className="serviceName">Discuss Now</h1>
                        <p className="serviceDescription">
                            {address}<br />
                            <FontAwesomeIcon icon={faEnvelope} /> Email : {emailData}<br />
                            <FontAwesomeIcon icon={faPhone} /> Phone : {phone}<br />
                        </p>
                    </Col>
                </Row>
            </Container>
        </Fragment>
    );
}