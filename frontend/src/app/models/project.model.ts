// src/app/models/project.model.ts
import { WorkPackage } from "./work-package.model"; // Import the WorkPackage model
import { TimesheetEntry } from "./timesheet-entry.model";

export interface Project {
  id: number;
  title: string;
  beneficiary: string;
  person_name: string;
  grant_number: string;
  start_date: string;
  end_date: string;

  // These fields are optional because not every API call will return them.
  // This makes the interface more flexible.
  work_packages?: WorkPackage[];
  timesheets?: TimesheetEntry[];
}