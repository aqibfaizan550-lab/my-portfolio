import React, { Component, Fragment } from 'react'
import TopNavigation from '../components/TopNavigation';
import TopContent from '../components/TopContent';
import Footer from '../components/Footer';
import AllProjects from '../components/AllProjects';

class PortfolioPage extends Component {

    
    render() {
        return (
            <Fragment>
                <TopNavigation title="portfolio" />
                <TopContent pageTitle="portfolio" />
                <AllProjects />
                <Footer />
            </Fragment>
        )
    }
}

export default PortfolioPage;
