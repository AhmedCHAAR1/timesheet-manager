import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule } from '@angular/forms';
import { ProjectService } from '../../services/project';

// MATERIAL MODULES
import { MatCardModule } from '@angular/material/card';
import { MatTableModule } from '@angular/material/table';
import { MatButtonModule } from '@angular/material/button';
import { MatIconModule } from '@angular/material/icon';
import { MatProgressSpinnerModule } from '@angular/material/progress-spinner';
import { MatTooltipModule } from '@angular/material/tooltip';

@Component({
  selector: 'app-project-list',
  standalone: true,
  imports: [
    CommonModule, RouterModule, FormsModule,
    MatCardModule, MatTableModule, MatButtonModule, MatIconModule, MatProgressSpinnerModule, MatTooltipModule
  ],
  templateUrl: './project-list.html',
  styleUrls: ['./project-list.css']
})
export class ProjectListComponent implements OnInit {
  projects: any[] = [];
  isLoading = true;
  lastUpdate: Date = new Date();
  searchQuery: string = '';

  constructor(private projectService: ProjectService) { }

  ngOnInit(): void {
    this.loadProjects();
  }

  loadProjects(): void {
    this.isLoading = true;
    this.projectService.getProjects().subscribe({
      next: (data) => {
        this.projects = data;
        this.isLoading = false;
        this.lastUpdate = new Date();
      },
      error: () => this.isLoading = false
    });
  }

  get filteredProjects() {
    return this.projects.filter(p => 
      (p.title?.toLowerCase().includes(this.searchQuery.toLowerCase())) ||
      (p.person_name?.toLowerCase().includes(this.searchQuery.toLowerCase())) ||
      (p.grant_number?.toLowerCase().includes(this.searchQuery.toLowerCase()))
    );
  }

  deleteProject(id: number): void {
    if (confirm('Supprimer ce projet ?')) {
      this.projectService.deleteProject(id).subscribe(() => this.loadProjects());
    }
  }
}