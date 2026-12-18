import React, { useState, useEffect } from 'react';

export default function Team() {
  const [teachers, setTeachers] = useState([]);
  const [loading, setLoading] = useState(true);


  useEffect(() => {
    fetch('http://127.0.0.1:8000/api/teachers')
      .then((res) => {
        if (!res.ok) {
          throw new Error(`API Error: ${res.status}`);
        }
        return res.json();
      })
      .then((data) => {
        setTeachers(Array.isArray(data) ? data : data.data || []);
      })
      .catch((err) => {
        console.error('Error fetching teachers:', err);
      })
      .finally(() => {
        setLoading(false);
      });
  }, []);

  if (loading) {
    return <div className="text-center py-5">Loading teachers...</div>;
  }

  return (
    <div className="container-xxl py-5">
      <div className="container">
        <div className="text-center mx-auto mb-5 wow fadeInUp" style={{ maxWidth: '600px' }}>
          <h1 className="mb-3">Popular Teachers</h1>
          <p>Eirmod sed ipsum dolor sit rebum labore magna erat.</p>
        </div>
        <div className="row g-4">
          {teachers.map((t, idx) => (
            <div key={idx} className="col-lg-4 col-md-6">
              <div className="team-item position-relative">
                <img className="img-fluid rounded-circle w-75" src={t.image || 'img/team-1.jpg'} alt="" />
                <div className="team-text">
                  <h3>{t.name}</h3>
                  <p>{t.designation}</p>
                  <div className="d-flex align-items-center">
                    <a className="btn btn-square btn-primary mx-1" href="#"><i className="fab fa-facebook-f"></i></a>
                    <a className="btn btn-square btn-primary mx-1" href="#"><i className="fab fa-twitter"></i></a>
                    <a className="btn btn-square btn-primary mx-1" href="#"><i className="fab fa-instagram"></i></a>
                  </div>
                </div>
              </div>
            </div>
          ))}
        </div>
      </div>
    </div>
  );
}