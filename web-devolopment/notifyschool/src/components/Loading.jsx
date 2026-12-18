import React, { Component, Fragment } from 'react'
import { Container, Row, Col } from 'react-bootstrap'
import LoaderIcon from '../assets/images/loader.svg';

export default class Loading extends Component {
  render() {
    return (
      <Fragment>
        <Container>
            <Row>
                <Col>
                    <img src={LoaderIcon} alt="" className='LoaderAnimation'/>
                </Col>
            </Row>
        </Container>
      </Fragment>
    )
  }
}
