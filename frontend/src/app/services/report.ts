// src/app/services/report.ts
import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../../environments/environment';

@Injectable({
  providedIn: 'root'
})
export class ReportService {
  private apiUrl = environment.apiUrl;

  constructor(private http: HttpClient) { }

  // This method sends the form data to the backend to get the Excel file
  downloadReport(reportData: { person_name: string, month: number, year: number, project_id: number }): Observable<Blob> {
    const url = `${environment.apiUrl}/timesheets/export`;
  return this.http.post(url, reportData, { responseType: 'blob' });
  }
}