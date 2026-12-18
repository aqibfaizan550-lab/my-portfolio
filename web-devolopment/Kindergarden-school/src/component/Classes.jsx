import React, { useState, useEffect } from 'react';

export default function Classes() {
  const [classItems, setClassItems] = useState([]);
  const [loading, setLoading] = useState(true);


  useEffect(() => {
    fetch('http://127.0.0.1:8000/api/classes')
      .then((res) => {
        if (!res.ok) {
          throw new Error(`API Error: ${res.status}`);
        }
        return res.json();
      })
      .then((data) => {
        setClassItems(Array.isArray(data) ? data : data.data || []);
      })
      .catch((err) => {
        console.error('Error fetching classes:', err);
      })
      .finally(() => {
        setLoading(false);
      });
  }, []);

  if (loading) {
    return <div className="text-center py-5">Loading classes...</div>;
  }

  return (
    <div className="container-xxl py-5">
      <div className="container">
        <div className="text-center mx-auto mb-5 wow fadeInUp" style={{ maxWidth: '600px' }}>
          <h1 className="mb-3">School Classes</h1>
          <p>Eirmod sed ipsum dolor sit rebum labore magna erat.</p>
        </div>
        <div className="row g-4">
          {classItems.map((item, index) => (
            <div key={index} className="col-lg-4 col-md-6">
              <div className="classes-item">
                <div className="bg-light rounded-circle w-75 mx-auto p-3">
                  <img className="img-fluid rounded-circle" src={item.image || 'img/classes-1.jpg'} alt="" />
                </div>
                <div className="bg-light rounded p-4 pt-5 mt-n5">
                  <a className="d-block text-center h3 mt-3 mb-4" href="#">{item.title}</a>
                  <div className="d-flex align-items-center justify-content-between mb-4">
                    <div className="d-flex align-items-center">
                      <img className="rounded-circle flex-shrink-0" src="img/user.jpg" alt="" style={{ width: '45px', height: '45px' }} />
                      <div className="ms-3">
                        <h6 className="text-primary mb-1">{item.teacher_name || 'Jhon Doe'}</h6>
                        <small>Teacher</small>
                      </div>
                    </div>
                    <span className="bg-primary text-white rounded-pill py-2 px-3">${item.price}</span>
                  </div>
                  <div className="row g-1">
                    <div className="col-4">
                      <div className="border-top border-3 border-primary pt-2">
                        <h6 className="text-primary mb-1">Age:</h6>
                        <small>{item.age_group || '3-5 Years'}</small>
                      </div>
                    </div>
                    <div className="col-4">
                      <div className="border-top border-3 border-success pt-2">
                        <h6 className="text-success mb-1">Time:</h6>
                        <small>{item.time_slot || '9-10 AM'}</small>
                      </div>
                    </div>
                    <div className="col-4">
                      <div className="border-top border-3 border-warning pt-2">
                        <h6 className="text-warning mb-1">Capacity:</h6>
                        <small>{item.capacity || 30} Kids</small>
                      </div>
                    </div>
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