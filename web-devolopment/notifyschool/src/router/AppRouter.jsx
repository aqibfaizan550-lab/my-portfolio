import React, { Component, Fragment } from 'react'
import { Switch, Route } from "react-router-dom";
import HomePage from '../pages/HomePage'
import AboutPage from '../pages/AboutPage'
import AllServicesPage from '../pages/ServicePage' 
import AllCoursesPage from '../pages/CoursePage'   
import PortfolioPage from '../pages/PortfolioPage'
import ContactPage from '../pages/ContactPage'
import projectDetail from '../pages/ProjectDetailPage';
import CourseDetail from '../pages/CourseDetailPage';
class AppRouter extends Component {
    render() {
        return (
            <Fragment>
                <Switch>
                    <Route exact path="/" component={HomePage} />
                    <Route exact path="/about" component={AboutPage} />
                    <Route exact path="/services" component={AllServicesPage} />
                    <Route exact path="/courses" component={AllCoursesPage} />
                    <Route exact path="/porfolio" component={PortfolioPage} />
                    <Route exact path="/contact" component={ContactPage} />
                    <Route exact path="/projectdetails/:ProjectID" component={projectDetail} />
                    <Route exact path="/courseDetail" component={CourseDetail} />

                </Switch>
            </Fragment>
        )
    }
}

export default AppRouter