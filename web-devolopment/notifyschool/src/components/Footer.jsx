import React, { Component, Fragment } from 'react'
import { Container, Row, Col } from 'react-bootstrap'
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome'
import { faFacebook } from '@fortawesome/free-brands-svg-icons'
import { faYoutube } from '@fortawesome/free-brands-svg-icons'
import { faTwitter } from '@fortawesome/free-brands-svg-icons'
import { faEnvelope } from '@fortawesome/free-solid-svg-icons'
import { faPhone } from '@fortawesome/free-solid-svg-icons'
import RestClient from '../restapi/RestClient';
import AppUrl from '../restapi/AppUrl';


class Footer extends Component {
    constructor(){
        super();
        this.state={ 
            address:"...",
            email:"...",
            phone:"...",
            facebook:"...",
            youtube:"...",
            twitter:"...",
            footer_credit:"..." 
        }
    }
    
    componentDidMount(){
        RestClient.GetRequest(AppUrl.FooterData).then(result=>{
            this.setState({
                address:result[0]['address'],
                email:result[0]['email'],
                phone:result[0]['phone'],
                facebook:result[0]['facebook'],
                youtube:result[0]['youtube'],
                twitter:result[0]['twitter'],
                footer_credit:result[0]['footer_credit']     
            });
        }).catch(error => {
            this.setState({ 
                address:'No record found!',
                email:'No record found!',
                phone:'No record found!',
                facebook:'No record found!',
                youtube:'No record found!',
                twitter:'No record found!',
                footer_credit:'No record found!'})
        });
    }

    render() {
        return (
            <Fragment>
                <Container fluid={true} className="footerSection">
                    <Row>
                        <Col lg="3" md={6} sm={12} className="p-5 text-center">
                            <h2 className="footerName">Follow Us </h2>
                            <div className="social-container">
                                <a href={this.state.facebook} target='_blank' className="facebook social">
                                    <FontAwesomeIcon icon={faFacebook} size="2x" />
                                </a>
                                <a href={this.state.youtube} target='_blank' className="youtube social">
                                    <FontAwesomeIcon icon={faYoutube} size="2x" />
                                </a>
                                <a href={this.state.twitter} target='_blank' className="twitter social">
                                    <FontAwesomeIcon icon={faTwitter} size="2x" />
                                </a>
                            </div>

                        </Col>
                        <Col lg="3" md={6} sm={12} className="p-5 text-justify">
                            <h2 className="footerName">Address </h2>
                            <p className="footerDescription">
                               {this.state.address} <br></br>
                                <FontAwesomeIcon icon={faEnvelope} /> Email : {this.state.email}<br></br>
                                <FontAwesomeIcon icon={faPhone} /> Phone : {this.state.phone}<br></br>
                            </p>
                        </Col>
                        <Col lg="3" md={6} sm={12} className="p-5 text-justify">
                            <h2 className="footerName">Information </h2>
                            <a className="footerLink" href="#">About Me </a> <br></br>
                            <a className="footerLink" href="#">Company Profile </a> <br></br>
                            <a className="footerLink" href="#">Contact Us  </a> <br></br>
                        </Col>
                        <Col lg="3" md={6} sm={12} className="p-5 text-justify">
                            <h2 className="footerName">Policy  </h2>
                            <a className="footerLink" href="#">Refund Policy  </a> <br></br>
                            <a className="footerLink" href="#">Terms And Condition  </a> <br></br>
                            <a className="footerLink" href="#">Privacy Policy   </a> <br></br>
                        </Col>

                    </Row>
                </Container>
                <Container fluid={true} className="text-center copyrightSection">
                    <a className="copyrightlink" href="#">{this.state.footer_credit}</a>
                </Container>
            </Fragment>
        )
    }
}

export default Footer;
