// src/app/pages/report-form/report-form.ts
import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormBuilder, FormGroup, Validators, ReactiveFormsModule } from '@angular/forms';
import { ReportService } from '../../services/report';
import { ProjectService } from '../../services/project'; 
import { Project } from '../../models/project.model';

// MATERIAL MODULES
import { MatCardModule } from '@angular/material/card';
import { MatFormFieldModule } from '@angular/material/form-field';
import { MatInputModule } from '@angular/material/input';
import { MatButtonModule } from '@angular/material/button';
import { MatProgressSpinnerModule } from '@angular/material/progress-spinner';
import { MatSelectModule } from '@angular/material/select';
import { MatIconModule } from '@angular/material/icon'; // <--- ADD THIS 1

@Component({
  selector: 'app-report-form',
  standalone: true,
  imports: [
    CommonModule,
    ReactiveFormsModule,
    MatCardModule,
    MatFormFieldModule,
    MatInputModule,
    MatButtonModule,
    MatProgressSpinnerModule,
    MatSelectModule,
    MatIconModule // <--- ADD THIS 2
  ],
  templateUrl: './report-form.html',
  styleUrls: ['./report-form.css']
})
export class ReportFormComponent implements OnInit {
  reportForm: FormGroup;
  isDownloading = false; 
  isLoadingProjects = false;

  people: string[] = [];
  projectsForPerson: Project[] = [];

  constructor(
    private fb: FormBuilder,
    private reportService: ReportService,
    private projectService: ProjectService
  ) {
    this.reportForm = this.fb.group({
      person_name: ['', Validators.required],
      month: ['', [Validators.required, Validators.min(1), Validators.max(12)]],
      year: ['', [Validators.required, Validators.min(2020)]],
      project_id: [{ value: '', disabled: true }, Validators.required]
    });
    this.listenForProjectLookups();
  }

  ngOnInit(): void {
    this.projectService.getUniquePeople().subscribe(names => {
      this.people = names;
    });
  }

  listenForProjectLookups(): void {
    const lookupFields = ['person_name', 'month', 'year'];
    this.reportForm.valueChanges.subscribe(values => {
      const allFieldsFilled = lookupFields.every(field => values[field]);
      if (allFieldsFilled) {
        this.isLoadingProjects = true;
        this.projectsForPerson = [];
        this.reportForm.get('project_id')?.disable({ emitEvent: false });

        this.projectService.getProjectsForPersonInMonth(values).subscribe(projects => {
          this.projectsForPerson = projects;
          this.isLoadingProjects = false;
          if (projects.length > 0) {
            this.reportForm.get('project_id')?.enable({ emitEvent: false });
          }
        });
      }
    });
  }

  onSubmit(): void {
    if (this.reportForm.invalid) {
      return;
    }

    this.isDownloading = true;
    const formData = this.reportForm.value;

    this.reportService.downloadReport(this.reportForm.getRawValue()).subscribe({
      next: (blob) => {
        const a = document.createElement('a');
        const objectUrl = URL.createObjectURL(blob);
        a.href = objectUrl;
        a.download = `timesheet_${formData.person_name}_${formData.year}_${formData.month}.xlsx`;
        a.click();
        URL.revokeObjectURL(objectUrl);
        this.isDownloading = false;
      },
      error: (err) => {
        console.error('Failed to download report', err);
        alert('Error: Could not download the report.');
        this.isDownloading = false;
      }
    });
  }
}