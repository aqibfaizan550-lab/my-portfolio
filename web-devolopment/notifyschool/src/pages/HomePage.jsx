import React, { Component, Fragment } from 'react'
import TopBanner from '../components/TopBanner';
import Services from '../components/Services';
import Welcome from '../components/Welcome';
import TopNavigation from '../components/TopNavigation';
import Analysis from '../components/Analysis';
import Summary from '../components/Summary';
import RecentProject from '../components/RecentProject';
import Courses from '../components/Courses';
import Video from '../components/Video';
import ClientReview from '../components/ClientReview';
import AboutMe from '../components/AboutMe';
import Footer from '../components/Footer';

class HomePage extends Component {
    render() {
        return (
            <Fragment>
                <TopNavigation title="home" />
                <TopBanner />
                <Welcome />
                <Services />
                <Analysis />
                <Courses />
                <Summary />
                <RecentProject />
                <Video />
                <ClientReview />
                <AboutMe />
                <Footer />
            </Fragment>
        )
    }
}

export default HomePage;
