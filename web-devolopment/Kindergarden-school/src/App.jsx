import React from 'react';
import { Routes, Route } from 'react-router-dom';

// Pages import karein
import HomePage from './page/HomePage';
import AboutPage from './page/AboutPage';
import ClassesPage from './page/ClassesPage';
import ContactPage from './page/ContactPage';
import FacilitiesPage from './page/FacilitiesPage';
import CallToActionPage from './page/CallToActionPage';
import TeamPage from './page/TeamPage';
import AppointmentPage from './page/AppointmentPage';

export default function App() {
  return (
    <Routes>
      <Route path="/" element={<HomePage />} />
      <Route path="/facilities" element={<FacilitiesPage />} />
      <Route path="/ctapage" element={<CallToActionPage />} />
      <Route path='/team' element={<TeamPage />}/>
      <Route path="/appointment" element={<AppointmentPage />} />
      <Route path="/about" element={<AboutPage />} />
      <Route path="/classes" element={<ClassesPage />} />
      <Route path="/contact" element={<ContactPage />} />
    </Routes>
  );
}