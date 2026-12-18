import React, { Fragment, useState, useEffect } from 'react';
import { Container, Nav, Navbar } from 'react-bootstrap';
import whiteLogo from '../assets/images/logo_white.png';
import blackLogo from '../assets/images/logo_black.png';
import { NavLink } from 'react-router-dom'; // Link ki jagah NavLink import karein
import { Link } from 'react-router-dom';

function TopNavigation(props) {
    const [scrolled, setScrolled] = useState(false);

    useEffect(() => {
        if (props.title) {
            document.title = `${props.title} - Notify College`;
        }

        const handleScroll = () => {
            setScrolled(window.scrollY > 100);
        };
        window.addEventListener('scroll', handleScroll);
        return () => window.removeEventListener('scroll', handleScroll);
    }, [props.title]);

    // Active style function
    const activeStyle = ({ isActive }) => ({
        color: isActive ? '#ffd900' : ''
    });

    return (
        <Fragment>
            <Navbar className={scrolled ? 'navBackgroundScroll' : 'navBackground'} collapseOnSelect fixed="top" expand="lg" variant={scrolled ? 'light' : 'dark'}>
                <Container>
                    <Navbar.Brand className={scrolled ? 'navTitleScroll' : 'navTitle'} href="/">
                        <img src={scrolled ? blackLogo : whiteLogo} alt="Logo" />
                    </Navbar.Brand>
                    <Navbar.Toggle aria-controls="basic-navbar-nav" />
                    <Navbar.Collapse id="basic-navbar-nav">
                        <Nav className='me-auto'></Nav>
                        <Nav>
                            <Nav.Link as={NavLink} style={activeStyle} className={scrolled ? 'navItemScroll' : 'navItem'} to="/">HOME</Nav.Link>
                            <Nav.Link as={NavLink} style={activeStyle} className={scrolled ? 'navItemScroll' : 'navItem'} to="/about">ABOUT US</Nav.Link>
                            <Nav.Link as={NavLink} style={activeStyle} className={scrolled ? 'navItemScroll' : 'navItem'} to="/services">SERVICES</Nav.Link>
                            <Nav.Link as={NavLink} style={activeStyle} className={scrolled ? 'navItemScroll' : 'navItem'} to="/course">COURSES</Nav.Link>
                            <Nav.Link as={NavLink} style={activeStyle} className={scrolled ? 'navItemScroll' : 'navItem'} to="/portfolio">PORTFOLIO</Nav.Link>
                            <Nav.Link as={NavLink} style={activeStyle} className={scrolled ? 'navItemScroll' : 'navItem'} to="/contact">CONTACT US</Nav.Link>
                        </Nav>
                    </Navbar.Collapse>
                </Container>
            </Navbar>
        </Fragment>
    );
}

export default TopNavigation;