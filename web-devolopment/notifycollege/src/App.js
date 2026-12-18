import HomePage from "./pages/HomePage";
import AboutPage from "./pages/AboutPage";
import ServicePage from "./pages/ServicePage";
import CoursePage from "./pages/CoursePage";
import ContactPage from "./pages/ContactPage";
import { Routes, Route } from 'react-router-dom';
import ProjectPage from "./pages/ProjectPage";
import CourseDetailPage from "./pages/CourseDetailPage";
import ProjectDetailPage from "./pages/ProjectDetailPage";

function App() {
  return (
    <Routes>
      <Route path="/" element={<HomePage />} />
      <Route path="/contact" element={<ContactPage />} />
      <Route path="/about" element={<AboutPage />} />
      <Route path="/services" element={<ServicePage />} />
      <Route path="/portfolio" element={<ProjectPage />} />
      <Route path="/course" element={<CoursePage />} />
      <Route path="/coursedetail" element={<CourseDetailPage />}/>
      <Route path="/projectdetail/:ProjectID" element={<ProjectDetailPage />}/>
    </Routes>
  );
}

export default App;