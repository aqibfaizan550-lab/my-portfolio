import React, { Fragment, useEffect, useState } from 'react';
import { Container, Row, Col } from 'react-bootstrap';
import "slick-carousel/slick/slick.css";
import "slick-carousel/slick/slick-theme.css";
import Slider from "react-slick";
import RestClient from '../restapi/RestClient';
import AppUrl from '../restapi/AppUrl';

export default function ClientReview() {
  const [myData, setMyData] = useState([]);

  useEffect(() => {
    RestClient.GetRequest(AppUrl.ClientReview)
      .then(result => {
        console.log("ClientReview Result:", result);

        if (Array.isArray(result)) {
          setMyData(result);
        } else if (result && Array.isArray(result.data)) { 
          setMyData(result.data);
        } else {
          setMyData([]);
        }
      })
      .catch(error => {
        console.error("API Error:", error);
        setMyData([]);
      });
  }, []); // 👈 1. Dependency array [] yahan zaroori hai

  var settings = {
    autoplay: true, // 👈 2. 'autoplay' lowercase 'p' ke sath
    autoplaySpeed: 3000,
    dots: true,
    infinite: true,
    speed: 1000,
    arrows: false,
    vertical: true,
    verticalSwiping: true,
    slidesToShow: 1,
    slidesToScroll: 1,
    initialSlide: 0,
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          infinite: true,
          dots: true
        }
      },
      {
        breakpoint: 600,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          initialSlide: 1
        }
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1
        }
      }
    ]
  };

  return (
    <Fragment>
      <Container fluid={true} className="siderBack text-center">
        <h1 className="reviewMainTitle p-3">TESTIMONIAL</h1>
        <div className="reviewbottom"></div>
        
        {myData.length > 0 ? (
          <Slider {...settings}>
            {myData.map((clientreview, index) => (
              <div key={clientreview.id || index}>
                <Row className="text-center justify-content-center">
                  <Col lg={6} md={6} sm={12}>
                    <img 
                      className="circleImg" 
                      src={clientreview.client_img || clientreview.client_title} 
                      alt={clientreview.client_name || "Client"} 
                    />
                    <h2 className="reviewName">{clientreview.client_name}</h2>
                    <p className="reviewDescription">{clientreview.client_description}</p>
                  </Col>
                </Row>
              </div>
            ))}
          </Slider>
        ) : (
          <p className="text-white p-3">Loading Testimonials...</p>
        )}
      </Container>
    </Fragment>
  );
}