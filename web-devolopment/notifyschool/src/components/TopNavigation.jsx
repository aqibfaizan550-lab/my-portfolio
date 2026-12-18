import React, { Component, Fragment } from 'react'
import { Container, Nav, Navbar } from 'react-bootstrap';
import { NavLink } from "react-router-dom"
import whiteLogo from '../assets/images/logo_white.png';
import blackLogo from '../assets/images/logo_black.png';
import '../assets/css/bootstrap.min.css';
import '../assets/css/custom.css';
class TopNavigation extends Component {
    constructor(props) {
        super();
        this.state = {
            navBarTitle: "navTitle",
            navBarLogo: [whiteLogo],
            navBarBackground: "navBackground",
            navItem: "navItem",
            navVariant: "dark",
            pageTitle: props.title
        }
    }

    onScroll = () => {
        if (window.scrollY > 100) {
            this.setState({
                navBarTitle: "navTitleScroll",
                navBarLogo: [blackLogo],
                navBarBackground: "navBackgroundScroll",
                navItem: "navItemScroll",
                navVariant: "light"
            })
        } else if (window.scrollY < 100) {
            this.setState({
                navBarTitle: "navTitle",
                navBarLogo: [whiteLogo],
                navBarBackground: "navBackground",
                navItem: "navItem",
                navVariant: "dark"
            })
        }
    }

    componentDidMount() {
        window.addEventListener('scroll', this.onScroll);
    }

    render() {
        return (
            <Fragment>
                <title>{this.state.pageTitle} - Notify Schools</title>
                <Navbar className={this.state.navBarBackground} collapseOnSelect fixed="top" expand="lg" variant={this.state.navVariant}>
                    <Container>
                        {/* <Navbar.Brand className={this.state.navBarTitle} href="#home">Notify Schools</Navbar.Brand> */}
                        <Navbar.Brand className={this.state.navBarTitle} href="#home"><img src={this.state.navBarLogo} alt="Logo" /></Navbar.Brand>
                        <Navbar.Toggle aria-controls="basic-navbar-nav" />
                        <Navbar.Collapse id="basic-navbar-nav">
                            <Nav className='me-auto'></Nav>
                        <Nav>
                            <Nav.Link as={NavLink} exact activeStyle={{ color: '#ffd900' }} className={this.state.navItem} to="/">HOME</Nav.Link>
                            <Nav.Link as={NavLink} exact activeStyle={{ color: '#ffd900' }} className={this.state.navItem} to="/about">ABOUT US</Nav.Link>
                            <Nav.Link as={NavLink} exact activeStyle={{ color: '#ffd900' }} className={this.state.navItem} to="/services">SERVICES</Nav.Link>
                            <Nav.Link as={NavLink} exact activeStyle={{ color: '#ffd900' }} className={this.state.navItem} to="/courses">COURSES</Nav.Link>
                            <Nav.Link as={NavLink} exact activeStyle={{ color: '#ffd900' }} className={this.state.navItem} to="/porfolio">PORTFOLIO</Nav.Link>
                            <Nav.Link as={NavLink} exact activeStyle={{ color: '#ffd900' }} className={this.state.navItem} to="/contact">CONTACT US</Nav.Link>
                        </Nav>
                        </Navbar.Collapse>
                    </Container>
                </Navbar>
            </Fragment>
        )
    }
}

export default TopNavigation;
