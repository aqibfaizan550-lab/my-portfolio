import React, { useState, useEffect } from 'react';

export default function Facilities() {
  const [facilities, setFacilities] = useState([]);
  const [loading, setLoading] = useState(true);


  useEffect(() => {
    fetch('http://127.0.0.1:8000/api/facilities')
      .then((res) => {
        if (!res.ok) {
          throw new Error(`API Error: ${res.status}`);
        }
        return res.json();
      })
      .then((data) => {
        setFacilities(Array.isArray(data) ? data : data.data || []);
      })
      .catch((err) => {
        console.error('Error fetching facilities:', err);
      })
      .finally(() => {
        setLoading(false);
      });
  }, []);

  if (loading) {
    return <div className="text-center py-5">Loading facilities...</div>;
  }

  return (
    <div className="container-xxl py-5">
      <div className="container">
        <div className="text-center mx-auto mb-5 wow fadeInUp" style={{ maxWidth: '600px' }}>
          <h1 className="mb-3">School Facilities</h1>
          <p>Eirmod sed ipsum dolor sit rebum labore magna erat.</p>
        </div>
        <div className="row g-4">
          {facilities.map((f, idx) => (
            <div key={idx} className="col-lg-3 col-sm-6">
              <div className="facility-item">
                <div className={`facility-icon ${f.color_class || 'bg-primary'}`}>
                  <span className={f.color_class || 'bg-primary'}></span>
                  <i className={`fa ${f.icon || 'fa-bus-alt'} fa-3x text-primary`}></i>
                  <span className={f.color_class || 'bg-primary'}></span>
                </div>
                <div className={`facility-text ${f.color_class || 'bg-primary'}`}>
                  <h3 className="text-primary mb-3">{f.title}</h3>
                  <p className="mb-0">{f.description}</p>
                </div>
              </div>
            </div>
          ))}
        </div>
      </div>
    </div>
  );
}