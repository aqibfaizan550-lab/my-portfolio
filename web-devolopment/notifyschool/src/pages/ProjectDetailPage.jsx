import React, { Component } from 'react'
import TopNavigation from '../components/TopNavigation'
import Footer from '../components/Footer'
import TopContent from '../components/TopContent'
import ProjectDetail from '../components/ProjectDetail'


export default class ProjectDetailPage extends Component {
  constructor({match}){
          super();
          this.state={
              ProjectPassedID:match.params.ProjectID
          }
      }
  render() {
    return (
      <div>
        <TopNavigation title="project Detail" />
        <TopContent pageTitle="Project Detail"/>
        <ProjectDetail id={this.state.ProjectPassedID} />
        <Footer />
      </div>
    )
  }
}
