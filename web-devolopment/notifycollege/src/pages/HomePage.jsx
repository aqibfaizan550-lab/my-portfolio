import React from 'react'
import TopBanner from "../components/TopBanner";
import Welcome from "../components/Welcome";
import Services from "../components/Services";
import TopNavigation from "../components/TopNavigation";
import RecentProject from "../components/RecentProject";
import Summary from "../components/Summary";
import Courses from "../components/Courses";
import Analysis from "../components/Analysis";
import Video from "../components/Video";
import ClientReview from "../components/ClientReview";
import AboutMe from "../components/AboutMe";
import Footer from "../components/Footer";


export default function HomePage() {
  return (
    <div>
      <TopNavigation title="home"/>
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
    </div>
  )
}
