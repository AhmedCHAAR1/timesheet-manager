import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormBuilder, FormGroup, Validators, ReactiveFormsModule, FormArray } from '@angular/forms';
import { Router, ActivatedRoute, Params, RouterModule } from '@angular/router';
import { ProjectService } from '../../services/project';
import { Project } from '../../models/project.model';
import { WorkPackage } from '../../models/work-package.model';

// Material
import { MatCardModule } from '@angular/material/card';
import { MatFormFieldModule } from '@angular/material/form-field';
import { MatInputModule } from '@angular/material/input';
import { MatButtonModule } from '@angular/material/button';
import { MatDatepickerModule } from '@angular/material/datepicker';
import { provideNativeDateAdapter } from '@angular/material/core';
import { MatIconModule } from '@angular/material/icon';
import { MatTabsModule } from '@angular/material/tabs';
import { MatDividerModule } from '@angular/material/divider';
import { TimesheetListComponent } from '../timesheet-list/timesheet-list'; 

@Component({
  selector: 'app-project-form',
  standalone: true,
  imports: [
    CommonModule, ReactiveFormsModule, RouterModule, MatCardModule, MatFormFieldModule,
    MatInputModule, MatButtonModule, MatDatepickerModule, MatIconModule, MatTabsModule,
    MatDividerModule, TimesheetListComponent
  ],
  providers: [provideNativeDateAdapter()],
  templateUrl: './project-form.html',
  styleUrls: ['./project-form.css']
})
export class ProjectFormComponent implements OnInit {
  projectForm: FormGroup;
  isEditMode = false;
  projectId: number | null = null;

  constructor(
    private fb: FormBuilder,
    private projectService: ProjectService,
    private router: Router,
    private route: ActivatedRoute
  ) {
    this.projectForm = this.fb.group({
      title: ['', Validators.required],
      beneficiary: ['', Validators.required],
      person_name: ['', Validators.required],
      grant_number: ['', Validators.required],
      start_date: [null, Validators.required],
      end_date: [null, Validators.required],
      work_packages: this.fb.array([])
    });
  }

  get work_packages(): FormArray {
    return this.projectForm.get('work_packages') as FormArray;
  }

  ngOnInit(): void {
    this.route.params.subscribe((params: Params) => {
      if (params['id']) {
        this.isEditMode = true;
        this.projectId = +params['id'];
        this.projectService.getProject(this.projectId).subscribe(project => {
          this.projectForm.patchValue(project);
          this.work_packages.clear();
          if (project.work_packages) {
            project.work_packages.forEach(wp => {
              this.work_packages.push(this.fb.group({
                id: [wp.id],
                code: [wp.code, Validators.required],
                description: [wp.description, Validators.required]
              }));
            });
          }
        });
      } else {
        this.addWorkPackage();
      }
    });
  }

  addWorkPackage(): void {
    this.work_packages.push(this.fb.group({
      id: [null],
      code: ['', Validators.required],
      description: ['', Validators.required]
    }));
  }

  removeWorkPackage(index: number): void {
    this.work_packages.removeAt(index);
  }

  onSubmit(): void {
    if (this.projectForm.invalid) return;

    const request = (this.isEditMode && this.projectId)
      ? this.projectService.updateProject(this.projectId, this.projectForm.value)
      : this.projectService.createProject(this.projectForm.value);

    request.subscribe({
      next: () => this.router.navigate(['/projects']),
      error: (err) => console.error('Save failed', err)
    });
  }
}