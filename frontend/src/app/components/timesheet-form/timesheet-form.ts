// src/app/components/timesheet-form/timesheet-form.ts

import { Component, Inject, OnInit } from '@angular/core';
import { CommonModule, formatDate } from '@angular/common';
import { FormBuilder, FormGroup, Validators, ReactiveFormsModule } from '@angular/forms';
import { MAT_DIALOG_DATA, MatDialogRef, MatDialogModule } from '@angular/material/dialog';
import { ProjectService } from '../../services/project';
import { WorkPackage } from '../../models/work-package.model';

// Material Imports
import { MatFormFieldModule } from '@angular/material/form-field';
import { MatInputModule } from '@angular/material/input';
import { MatButtonModule } from '@angular/material/button';
import { MatSelectModule } from '@angular/material/select';
import { MatDatepickerModule } from '@angular/material/datepicker';
import { provideNativeDateAdapter } from '@angular/material/core';

@Component({
  selector: 'app-timesheet-form',
  standalone: true,
  imports: [
    CommonModule,
    ReactiveFormsModule,
    MatDialogModule,
    MatFormFieldModule,
    MatInputModule,
    MatButtonModule,
    MatSelectModule,
    MatDatepickerModule
  ],
  providers: [provideNativeDateAdapter()],
  templateUrl: './timesheet-form.html',
  styleUrls: ['./timesheet-form.css']
})
export class TimesheetFormComponent implements OnInit {
  timesheetForm: FormGroup;
  workPackages: WorkPackage[] = [];
  isEditMode = false;
  minDate: Date | null = null;
  maxDate: Date | null = null;
  constructor(
    private fb: FormBuilder,
    private projectService: ProjectService,
    public dialogRef: MatDialogRef<TimesheetFormComponent>,
    @Inject(MAT_DIALOG_DATA) public data: any
  ) {
    this.isEditMode = !!this.data.entry;

    // New form structure with separate hours and minutes
    this.timesheetForm = this.fb.group({
      work_package_id: ['', Validators.required],
      work_date: [null, Validators.required],
      hours: ['', [Validators.required, Validators.min(0), Validators.max(23), Validators.pattern(/^\d+$/)]], // Whole numbers only
      minutes: ['', [Validators.required, Validators.min(0), Validators.max(59), Validators.pattern(/^\d+$/)]] // Whole numbers only
    });
    if (this.data.projectStartDate) {
      this.minDate = new Date(this.data.projectStartDate);
    }
    if (this.data.projectEndDate) {
      this.maxDate = new Date(this.data.projectEndDate);
    }
  }

  ngOnInit(): void {
    // Load work packages for the dropdown
    this.projectService.getProject(this.data.projectId).subscribe(project => {
      if (project.work_packages) {
        this.workPackages = project.work_packages;
      }
    });

    if (this.isEditMode) {
      // Logic to split decimal hours from the database into hours and minutes
      const decimalHours = this.data.entry.hours;
      const hours = Math.floor(decimalHours);
      const minutes = Math.round((decimalHours - hours) * 60);

      // Pre-fill the form with the split values
      this.timesheetForm.patchValue({
        ...this.data.entry, // Pre-fills work_package_id and work_date
        hours: hours,
        minutes: minutes
      });
    }
  }

  onSave(): void {
    if (this.timesheetForm.invalid) {
      return;
    }

    // Logic to combine separate hours and minutes into a single decimal value
    const formValue = this.timesheetForm.value;
    const hours = parseInt(formValue.hours, 10) || 0;
    const minutes = parseInt(formValue.minutes, 10) || 0;

    // Convert to a single decimal value (e.g., 4h 30m -> 4.5)
    const combinedHours = hours + (minutes / 60);

    // Prepare the final data object to send back to the list component
    const finalData = {
      work_package_id: formValue.work_package_id,
      work_date: formatDate(formValue.work_date, 'yyyy-MM-dd', 'en-US'),
      hours: combinedHours.toFixed(2) // Send to 2 decimal places, e.g., 4.50
    };

    // Close the dialog and pass the correctly formatted data
    this.dialogRef.close(finalData);
  }

  onCancel(): void {
    // Close the dialog without sending any data
    this.dialogRef.close();
  }
}