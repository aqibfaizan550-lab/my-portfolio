import React from 'react';
import Navbar from '../component/Navbar';
import PageHeader from '../component/HeaderTop';
import ContactContent from '../component/ContactContent';
import Footer from '../component/Footer';

export default function ContactPage() {
  return (
    <div className="container-xxl bg-white p-0">
      <Navbar />
      <PageHeader title="Contact Us" pageName="Contact Us" />
      <ContactContent />
      <Footer />
      <a href="#" className="btn btn-lg btn-primary btn-lg-square back-to-top">
        <i className="bi bi-arrow-up"></i>
      </a>
    </div>
  );
}