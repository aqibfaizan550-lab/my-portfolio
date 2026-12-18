import React from 'react';
import Navbar from '../component/Navbar';
import Carousel from '../component/Carousel';
import Facilities from '../component/Facilities';
import About from '../component/About';
import CallToAction from '../component/CallToAction';
import Classes from '../component/Classes';
import Appointment from '../component/Appointment';
import Team from '../component/Team';
import Footer from '../component/Footer';

export default function HomePage() {
  return (
    <div className="container-xxl bg-white p-0">
      <Navbar />
      <Carousel />
      <Facilities />
      <About />
      <CallToAction />
      <Classes />
      <Appointment />
      <Team />
      <Footer />
      <a href="#" className="btn btn-lg btn-primary btn-lg-square back-to-top">
        <i className="bi bi-arrow-up"></i>
      </a>
    </div>
  );
}