import React from 'react';
import Navbar from '../component/Navbar';
import HeaderTop from '../component/HeaderTop';
import ClassesComponent from '../component/Classes'; // Agar aapka component Classes.jsx naam se hai
import Appointment from '../component/Appointment';
import Footer from '../component/Footer';

export default function Classes() {
  return (
    <div className="container-xxl bg-white p-0">
      {/* Navbar */}
      <Navbar />

      {/* Page Header Banner */}
      <HeaderTop title="Classes" pageName="Classes" />

      {/* Classes Grid Section */}
      <ClassesComponent />

      {/* Appointment Form Section */}
      <Appointment />

      {/* Testimonials Slider Section */}

      {/* Footer */}
      <Footer />

      {/* Back to Top Button */}
      <a href="#" className="btn btn-lg btn-primary btn-lg-square back-to-top">
        <i className="bi bi-arrow-up"></i>
      </a>
    </div>
  );
}