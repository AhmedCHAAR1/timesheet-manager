// src/app/models/work-package.model.ts

export interface WorkPackage {
  id: number | null; // ID can be null for new work packages
  project_id?: number;
  code: string;
  description: string;
}