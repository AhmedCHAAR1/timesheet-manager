// src/app/services/project.ts

import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../../environments/environment';
import { Project } from '../models/project.model';

@Injectable({
  providedIn: 'root'
})
export class ProjectService {
  private apiUrl = environment.apiUrl; // Use the base API URL

  constructor(private http: HttpClient) { }

  // --- READ (All Projects) ---
  getProjects(): Observable<Project[]> {
    return this.http.get<Project[]>(`${this.apiUrl}/projects`);
  }

  // --- READ (One Project) ---
  getProject(id: number): Observable<Project> {
    return this.http.get<Project>(`${this.apiUrl}/projects/${id}`);
  }

  // --- CREATE ---
  createProject(projectData: Partial<Project>): Observable<Project> {
    return this.http.post<Project>(`${this.apiUrl}/projects`, projectData);
  }

  // --- UPDATE ---
  updateProject(id: number, projectData: Partial<Project>): Observable<Project> {
    return this.http.put<Project>(`${this.apiUrl}/projects/${id}`, projectData);
  }

  // --- DELETE ---
  deleteProject(id: number): Observable<void> {
    return this.http.delete<void>(`${this.apiUrl}/projects/${id}`);
  }

  // --- ADD THIS NEW METHOD ---
  // Gets a list of unique people names.
  getUniquePeople(): Observable<string[]> {
    // This calls the new /api/people endpoint we created in Laravel
    return this.http.get<string[]>(`${this.apiUrl}/people`);
  }
  // --- END OF NEW METHOD ---
  getProjectsForPersonInMonth(data: { person_name: string, month: number, year: number }): Observable<Project[]> {
    const url = `${this.apiUrl}/projects/find-by-person-and-month`;
  return this.http.post<Project[]>(url, data);
  }
}