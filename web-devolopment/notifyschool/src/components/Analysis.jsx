import React, { Component, Fragment } from 'react';
import { Col, Container, Row } from 'react-bootstrap';
import { Bar, BarChart, ResponsiveContainer, Tooltip, XAxis } from 'recharts';
import RestClient from '../restapi/RestClient';
import AppUrl from '../restapi/AppUrl';

class Analysis extends Component {
    constructor() {
        super();
        this.state = {
            data: [],
            techDesc: "Loading..."
        }
    }

    componentDidMount() {
        // Chart Data fetch karne ke liye
        RestClient.GetRequest(AppUrl.ChartData).then(result => {
            this.setState({ data: result });
        }).catch(error => {
            console.error("Error fetching chart data:", error);
            this.setState({ data: [] });
        });

        // Technology Description fetch karne ke liye
        RestClient.GetRequest(AppUrl.HomeTechDesc).then(result => {
            if (result && result.length > 0) {
                // Assuming API returns array of objects like [{ tech_description: "..." }]
                this.setState({ techDesc: result[0]['tech_description'] });
            }
        }).catch(error => {
            console.error("Error fetching tech description:", error);
            this.setState({ techDesc: "Failed to load description." });
        });
    }

    render() {
        var blue = "#051b35";
        return (
            <Fragment>
                <Container>
                    <h1 className="serviceMainTitle text-center">TECHNOLOGY USED</h1>
                    <div className="bottom"></div>
                    <Row>
                        <Col lg={6} md={12} sm={12}>
                            <ResponsiveContainer width="100%" height={300}>
                                <BarChart width={100} height={300} data={this.state.data}>
                                    <XAxis dataKey="Techonology" />
                                    <Tooltip />
                                    <Bar dataKey="Projects" fill={blue}></Bar>
                                </BarChart>
                            </ResponsiveContainer>
                        </Col>
                        <Col lg={6} md={12} sm={12}>
                            <p className="text-justify serviceDescription">
                                {this.state.techDesc}
                            </p>
                        </Col>
                    </Row>
                </Container>
            </Fragment>
        )
    }
}

export default Analysis;