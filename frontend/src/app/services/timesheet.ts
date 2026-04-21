// src/app/services/timesheet.ts
import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../../environments/environment';
import { TimesheetEntry } from '../models/timesheet-entry.model'; // We'll use the model we created earlier

@Injectable({
  providedIn: 'root'
})
export class TimesheetService {
  private apiUrl = environment.apiUrl;

  constructor(private http: HttpClient) { }

  // --- READ (All for a specific project) ---
  getTimesheetsForProject(projectId: number): Observable<TimesheetEntry[]> {
    return this.http.get<TimesheetEntry[]>(`${this.apiUrl}/projects/${projectId}/timesheets`);
  }

  // --- CREATE ---
  createTimesheet(projectId: number, entryData: Partial<TimesheetEntry>): Observable<TimesheetEntry> {
    return this.http.post<TimesheetEntry>(`${this.apiUrl}/projects/${projectId}/timesheets`, entryData);
  }

  // --- UPDATE ---
  updateTimesheet(timesheetId: number, entryData: Partial<TimesheetEntry>): Observable<TimesheetEntry> {
    return this.http.put<TimesheetEntry>(`${this.apiUrl}/timesheets/${timesheetId}`, entryData);
  }

  // --- DELETE ---
  deleteTimesheet(timesheetId: number): Observable<void> {
    return this.http.delete<void>(`${this.apiUrl}/timesheets/${timesheetId}`);
  }
}