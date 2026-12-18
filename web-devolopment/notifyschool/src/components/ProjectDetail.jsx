import React, { useState, useEffect, Fragment } from 'react';
import { Col, Container, Row, Button } from 'react-bootstrap';
import { useParams } from 'react-router-dom'; 
import AppUrl from '../restapi/AppUrl'; 
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faCheckSquare } from '@fortawesome/free-solid-svg-icons';
import RestClient from '../restapi/RestClient';

export default function ProjectDetails() {
  const { id } = useParams();

  const [project, setProject] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    RestClient.GetRequest(AppUrl.ProjectDetails + id)
      .then(result => {
        console.log("API Result:", result); // F12 console mein check karne ke liye
        if (result && result.length > 0) {
          setProject(result[0]);
        }
        setLoading(false);
      })
      .catch(err => {
        console.error("Error fetching project details:", err);
        setLoading(false);
      });
  }, [id]);

  if (loading) {
    return (
      <Container className="mt-5 text-center">
        <h2>Loading Project Details...</h2>
      </Container>
    );
  }

  if (!project) {
    return (
      <Container className="mt-5 text-center">
        <h2>Koi record nahi mila.</h2>
      </Container>
    );
  }

  return (
    <Fragment>
      <Container className="mt-5">
        <Row>
          <Col lg={6} md={6} sm={12}>
            <div className="about-thumb-wrap after-shape">
              <img src={project.img_two} alt="Project Thumb" width={500} height={400} className="img-fluid" />
            </div>
          </Col>
          <Col lg={6} md={6} sm={12} className="mt-5">
            <div className="project-details">
              <h1 className="projectDetailsText">{project.project_name}</h1>  
              <p className="detailsName">{project.project_description}</p>
              <p className="cardSubTitle text-justify">
                <FontAwesomeIcon className="iconBullent" icon={faCheckSquare} /> {project.project_features} 
              </p>
              <Button variant="info" href={project.live_preview} target="_blank" rel="noreferrer"> 
                Live Preview 
              </Button>
            </div>
          </Col>
        </Row>
      </Container>
    </Fragment>
  );
}