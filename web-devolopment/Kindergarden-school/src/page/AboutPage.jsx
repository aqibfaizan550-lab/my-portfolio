import React from 'react';
import Navbar from '../component/Navbar';
import HeaderTop from '../component/HeaderTop';
import About from '../component/About';
import CallToAction from '../component/CallToAction';
import Team from '../component/Team';
import Footer from '../component/Footer';

export default function AboutPage() {
  return (
    <div className="container-xxl bg-white p-0">
      {/* Header / Navbar */}
      <Navbar />

      {/* Page Title Banner */}
      <HeaderTop title="About Us" pageName="About Us" />

      {/* Main About Details */}
      <About />

      {/* Become a Teacher Call to Action */}
      <CallToAction />

      {/* Teachers / Team Section */}
      <Team />

      {/* Footer */}
      <Footer />

      {/* Back to Top Button */}
      <a href="#" className="btn btn-lg btn-primary btn-lg-square back-to-top">
        <i className="bi bi-arrow-up"></i>
      </a>
    </div>
  );
}