// src/app/app.routes.ts
import { Routes } from '@angular/router';
import { LayoutComponent } from './layout/layout';
import { ProjectListComponent } from './components/project-list/project-list';
import { ProjectFormComponent } from './components/project-form/project-form';
import { ReportFormComponent } from './pages/report-form/report-form';

export const routes: Routes = [
  {
    path: '',
    component: LayoutComponent,
    children: [
      // WHEN THE APP OPENS, GO DIRECTLY TO THE PROJECTS LIST
      { path: '', redirectTo: 'projects', pathMatch: 'full' },

      // THIS IS OUR MAIN "DASHBOARD" PAGE FOR MANAGING PROJECTS
      { path: 'projects', component: ProjectListComponent },

      // ROUTES FOR CREATING AND EDITING A PROJECT
      { path: 'projects/new', component: ProjectFormComponent },
      { path: 'projects/:id/edit', component: ProjectFormComponent },

      // THE REPORT PAGE IS STILL AVAILABLE
      { path: 'report', component: ReportFormComponent },
    ]
  }
];