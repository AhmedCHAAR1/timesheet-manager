import { Component } from '@angular/core';
import { RouterOutlet } from '@angular/router'; // We only need the outlet here

@Component({
  selector: 'app-root',
  standalone: true,
  imports: [RouterOutlet], // Remove LayoutComponent from here
  template: '<router-outlet></router-outlet>', // Change this line!
  styleUrls: ['./app.css']
})
export class AppComponent {
  title = 'timesheet-app'; 
}