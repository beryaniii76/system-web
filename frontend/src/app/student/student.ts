import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';
import { MatIconModule } from '@angular/material/icon';

@Component({
  selector: 'app-student',
  standalone: true,
  imports: [CommonModule, MatIconModule],
  templateUrl: './student.html',
  styleUrls: ['./student.css']
})
export class Student {
  showProfileMenu = false;

  toggleProfileMenu() {
    this.showProfileMenu = !this.showProfileMenu;
    console.log("Profile modal toggled:", this.showProfileMenu);
  }
}
