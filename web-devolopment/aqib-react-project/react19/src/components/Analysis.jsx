import React, { useState } from 'react';
import { ResponsiveContainer, BarChart, Bar, XAxis, Tooltip } from 'recharts';
import { Container, Row, Col } from 'react-bootstrap';


function Analysis() {
    const [data] = useState([
        { Technology: 'PHP', Projects: 100 },
        { Technology: 'MySqli', Projects: 90 },
        { Technology: 'Laravel', Projects: 95 },
        { Technology: 'React', Projects: 85 },
        { Technology: 'Opencart', Projects: 80 },
        { Technology: 'VueJs', Projects: 70 },
        { Technology: 'Django', Projects: 60 },
        { Technology: 'JavaScript', Projects: 100 }
    ]);

    const primaryColor = "#051b35";

    return (
        <Container>
            <h1 className="serviceMainTitle text-center">TECHNOLOGY USED</h1>
            <div className="bottom"></div>
            <Row>
                <Col lg={6} md={12} sm={12}>
                    <ResponsiveContainer width="100%" height={300}>
                        <BarChart data={data}>
                            <XAxis dataKey="Technology" />
                            <Tooltip />
                            <Bar dataKey="Projects" fill={primaryColor} />
                        </BarChart>
                    </ResponsiveContainer>
                </Col>
                <Col lg={6} md={12} sm={12}>
                    <p className="text-justify serviceDescription">
                        Hi! I'm Ayaz Ahmed Mast. I'm a web developer with a serious love for teaching.
                        I am a founder of Al-Fateem Academy and a passionate Web Developer, Programmer & Instructor.
                    </p>
                    <p className="text-justify serviceDescription">
                        I have been working for the last 15 years and have created several successful websites running on the internet.
                        I try to create a project-based course that helps you to learn professionally and make you feel as a
                        complete developer. Al-Fateem Academy exists to help you succeed in life.
                    </p>
                </Col>
            </Row>
        </Container>
    )
}

export default Analysis;