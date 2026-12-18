import React, { useState, useEffect } from 'react';
import { Container, Row, Col, Button } from 'react-bootstrap';
import RestClient from '../restapi/RestClient'; // 👈 Class import karein
import AppUrl from '../restapi/AppUrl';
import '../assets/css/bootstrap.min.css';
import '../assets/css/custom.css';

export default function TopBanner() {
    const [{ title, subtitle }, setData] = useState({ title: '...', subtitle: '...' });

    useEffect(() => {
        RestClient.GetRequest(AppUrl.HomeTopTitle).then(data => {
            if (data && data[0]) {
                setData({
                    title: data[0].home_title,
                    subtitle: data[0].home_subtitle,
                });
            } else {
                setData({ title: 'Title Not found', subtitle: 'Subtitle Not found' });
            }
        });
    }, []);

    return (
        <Container fluid className="topFixedBanner p-0">
            <div className="topBannerOverlay">
                <Container className="topContent">
                    <Row>
                        <Col className="text-center">
                            <h1 className="topTitle">{title}</h1>
                            <h4 className="topSubTitle">{subtitle}</h4>
                            <Button variant="primary">Learn More</Button>
                        </Col>
                    </Row>
                </Container>
            </div>
        </Container>
    );
}