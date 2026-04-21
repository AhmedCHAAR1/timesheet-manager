// src/app/components/timesheet-list/timesheet-list.ts
import { Component, Input, OnInit, OnChanges, SimpleChanges } from '@angular/core';
import { CommonModule } from '@angular/common';
import { TimesheetService } from '../../services/timesheet';
import { TimesheetEntry } from '../../models/timesheet-entry.model';
import { MatDialog, MatDialogModule } from '@angular/material/dialog';
import { TimesheetFormComponent } from '../timesheet-form/timesheet-form';
import { Project } from '../../models/project.model';
import { ProjectService } from '../../services/project';

// Material Imports
import { MatTableModule } from '@angular/material/table';
import { MatButtonModule } from '@angular/material/button';
import { MatIconModule } from '@angular/material/icon';
import { MatProgressSpinnerModule } from '@angular/material/progress-spinner';
import { DecimalToHmPipe } from '../../pipes/decimal-to-hm-pipe';

@Component({
  selector: 'app-timesheet-list',
  standalone: true,
  imports: [
    CommonModule, MatTableModule, MatButtonModule, MatIconModule,
    MatProgressSpinnerModule, MatDialogModule, DecimalToHmPipe
  ],
  templateUrl: './timesheet-list.html',
  styleUrls: ['./timesheet-list.css']
})
export class TimesheetListComponent implements OnInit, OnChanges {
  @Input() projectId!: number;
  project: Project | null = null; // Holds the full project details
  dataSource: TimesheetEntry[] = [];
  isLoading = true;
  displayedColumns: string[] = ['work_package', 'work_date', 'hours', 'actions'];

  constructor(
    private timesheetService: TimesheetService,
    private projectService: ProjectService,
    public dialog: MatDialog
  ) {}

  // This hook runs whenever the projectId input changes.
  ngOnChanges(changes: SimpleChanges): void {
    // If the projectId has a new value, reload all the data.
    if (changes['projectId'] && this.projectId) {
      this.loadData(); // <-- Use the correct, combined loading method.
    }
  }

  // This hook runs once when the component is first created.
  ngOnInit(): void {
    // The ngOnChanges hook will handle the initial load, so this can be empty
    // or you can leave the check for safety.
    if (this.projectId) {
       this.loadData();
    }
  }

  // This is now the SINGLE source of truth for loading data for this component.
  loadData(): void {
    this.isLoading = true;
    // 1. Get the project details (for start/end dates).
    this.projectService.getProject(this.projectId).subscribe({
      next: (projectData) => {
        this.project = projectData;
        // 2. Once project details are loaded, get the timesheets.
        this.timesheetService.getTimesheetsForProject(this.projectId).subscribe({
          next: (timesheetData) => {
            this.dataSource = timesheetData;
            this.isLoading = false; // Stop spinner only after all data is loaded
          },
          error: (err) => {
            console.error("Failed to load timesheets", err);
            this.isLoading = false;
          }
        });
      },
      error: (err) => {
        console.error("Failed to load project details", err);
        this.isLoading = false;
      }
    });
  }

  addEntry(): void {
    const dialogRef = this.dialog.open(TimesheetFormComponent, {
      width: '500px',
      data: {
        projectId: this.projectId,
        projectStartDate: this.project?.start_date,
        projectEndDate: this.project?.end_date,
      }
    });
    dialogRef.afterClosed().subscribe(result => {
      if (result) {
        this.timesheetService.createTimesheet(this.projectId, result).subscribe(() => this.loadData());
      }
    });
  }

  editEntry(entry: TimesheetEntry): void {
    const dialogRef = this.dialog.open(TimesheetFormComponent, {
      width: '500px',
      data: {
        projectId: this.projectId,
        entry: entry,
        projectStartDate: this.project?.start_date,
        projectEndDate: this.project?.end_date,
      }
    });
    dialogRef.afterClosed().subscribe(result => {
      if (result) {
        this.timesheetService.updateTimesheet(entry.id, result).subscribe(() => this.loadData());
      }
    });
  }

  deleteEntry(id: number): void {
    if (confirm('Are you sure?')) {
      this.timesheetService.deleteTimesheet(id).subscribe(() => this.loadData());
    }
  }
}