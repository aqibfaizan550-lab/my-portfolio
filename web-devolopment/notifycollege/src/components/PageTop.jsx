import React, { Fragment } from 'react'
import { Container, Row, Col } from 'react-bootstrap'

export default function PageTop(props) {
  return (
    <Fragment>
      <Container fluid={true} className="topFixedPage p-0">
        <div className="topPageOverlay">
          <Container className="topContentPage">
            <Row>
              <Col className="text-center">
                <h4 className="topPageTitle">{props.pageTitle}</h4>
              </Col>
            </Row>
          </Container>
        </div>
      </Container>
    </Fragment>
  )
}