import React, { Component, Fragment } from 'react'
import { Col, Container, Form, Row, Button } from 'react-bootstrap'
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome'
import { faEnvelope } from '@fortawesome/free-solid-svg-icons'
import { faPhone } from '@fortawesome/free-solid-svg-icons'
import RestClient from '../restapi/RestClient'
import AppUrl from '../restapi/AppUrl'

class ContactSec extends Component {
    constructor(){
        super();
        this.state={ 
            address:"...",
            email:"...",
            phone:"..."    
        }
        // 'this' ko bind karna lazmi hai taake function ke andar state ya methods theek se kaam karein
        this.sendContact = this.sendContact.bind(this);
    }

    componentDidMount(){         
        RestClient.GetRequest(AppUrl.FooterData).then(result=>{
            this.setState({
                address:result[0]['address'],
                email:result[0]['email'],
                phone:result[0]['phone'] 
            });
        }).catch(error => {
            this.setState({ 
                address:'No record found',
                email:'No record found',
                phone:'No record found' 
            })
        }) 
     }

     sendContact() {
        let name = document.getElementById("name").value;
        let email = document.getElementById("email").value;
        let message = document.getElementById("message").value;

        let jsonObject = { name: name, email: email, message: message };

        // Axios khud object ko JSON mein convert kar deta hai, JSON.stringify ki zaroorat nahi
        RestClient.PostRequest(AppUrl.ContactSend, jsonObject).then(result => {
            if(result && result.message) {
                alert(result.message); // Laravel controller ka success message
            } else {
                alert("Opss! something went wrong.");
            }
        }).catch(error => {
            alert("Opss! something went wrong.");
        });
     }

    render() {
        return (
            <Fragment>
                <Container className="mt-5">
                    <Row>
                        <Col lg={6} md={6} sm={12}>
                            <h1 className="serviceName">Quick Connect</h1>
                            <Form>
                                <Form.Group>
                                    <Form.Control id="name" className='mb-3' type="text" placeholder="Enter Your Name" />
                                </Form.Group>
                                <Form.Group>
                                    <Form.Control id="email" className='mb-3' type="email" placeholder="Enter Your Email" />
                                </Form.Group>
                                <Form.Group>
                                    <Form.Control id="message" className='mb-3' as="textarea" rows={3} placeholder='Enter Your Message' />
                                </Form.Group>
                                <Button variant="primary" onClick={this.sendContact}>
                                    Submit
                                </Button>
                            </Form>
                        </Col>
                        <Col lg={6} md={6} sm= {12}>
                            <h1 className="serviceName">Discuss Now</h1>
                            <p className="serviceDescription">
                                Off#91, Falak Corporate City, Bolton Market, Karachi.<br></br>
                                <FontAwesomeIcon icon={faEnvelope} /> Email : {this.state.email}<br></br>
                                <FontAwesomeIcon icon={faPhone} /> Phone : {this.state.phone}<br></br>
                            </p>
                        </Col>
                    </Row>
                </Container>
            </Fragment>
        )
    }
}

export default ContactSec;