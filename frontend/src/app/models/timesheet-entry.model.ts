// src/app/models/timesheet-entry.model.ts
import { WorkPackage } from "./work-package.model";

export interface TimesheetEntry {
  id: number;
  project_id: number;
  work_package_id: number;
  work_date: string;
  hours: number;
  
  // This represents the nested Work Package data we get from the API
  // The '?' makes it optional, which is safer.
  work_package?: WorkPackage;
}