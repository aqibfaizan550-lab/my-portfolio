
import React, { Fragment, useEffect, useState } from 'react';
import { Container, Row, Col, Button } from 'react-bootstrap';
import { useParams } from 'react-router-dom';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faCheckSquare } from '@fortawesome/free-solid-svg-icons';
import RestClient from '../restapi/RestClient';
import AppUrl from '../restapi/AppUrl';

export default function ProjectDetail() {
  const { ProjectID } = useParams();

  const [projectName, setProjectName] = useState('');
  const [projectDescription, setProjectDescription] = useState('');
  const [projectFeatures, setProjectFeatures] = useState('');
  const [projectImage, setProjectImage] = useState('');
  const [livePreview, setLivePreview] = useState('');

  useEffect(() => {
    RestClient.GetRequest(AppUrl.ProjectDetails + ProjectID)
      .then(result => {
        console.log('Project API Result:', result);

        if (result && result.project_name) {
          setProjectName(result.project_name);
          setProjectDescription(result.project_description);
          setProjectFeatures(result.project_features);
          setProjectImage(result.img_two);
          setLivePreview(result.live_preview);
        } else {
          console.log('Project record nahi mila.');
        }
      })
      .catch(error => {
        console.error('Project Details Error:', error);
      });
  }, [ProjectID]);

  return (
    <Fragment>
      <Container className="mt-5">
        <Row>
          <Col lg={6} md={6} sm={12}>
            <div className="about-thumb-wrap after-shape">
              <img
                src={projectImage}
                alt={projectName || 'Project Thumb'}
                className="img-fluid"
              />
            </div>
          </Col>

          <Col lg={6} md={6} sm={12} className="mt-5">
            <div className="project-details">
              <h1 className="projectDetailsText">
                {projectName}
              </h1>

              <p className="detailsName">
                {projectDescription}
              </p>

              <p className="cardSubTitle text-justify">
                <FontAwesomeIcon
                  className="iconBullent"
                  icon={faCheckSquare}
                />{' '}
                {projectFeatures}
              </p>

              {livePreview && (
                <Button
                  variant="info"
                  href={livePreview}
                  target="_blank"
                  rel="noreferrer"
                >
                  Live Preview
                </Button>
              )}
            </div>
          </Col>
        </Row>
      </Container>
    </Fragment>
  );
}
