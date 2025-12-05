import { Component } from '@angular/core';
import { CommonModule } from '@angular/common';
import { HttpClient, HttpClientModule } from '@angular/common/http';
import { FormsModule } from '@angular/forms';
import { Router, RouterModule } from '@angular/router';

@Component({
  selector: 'app-landing',
  standalone: true,
  imports: [CommonModule, FormsModule, HttpClientModule, RouterModule],
  templateUrl: './landing.html',
  styleUrls: ['./landing.css']
})
export class Landing {

  showStudentForm = false;
  showOrgForm = false;

  // STUDENT FIELDS
  studentId: number | null = null;
  studentPassword: string = '';

  // ORGANIZATION FIELDS
  orgId: number | null = null;
  orgPassword: string = '';
  orgName: string = '';
  orgRole: string = ''; // ADD THIS - missing property


  constructor(private http: HttpClient, private router: Router) {}

  // UI toggles
  toggleStudentForm() {
    this.showStudentForm = true;
    this.showOrgForm = false;
  }

  toggleOrgForm() {
    this.showOrgForm = true;
    this.showStudentForm = false;
  }

  toggleOrgFormButton() {
    this.toggleOrgForm();
  }

  toggleStudentFormButton() {
    this.toggleStudentForm();
  }

  // ADD THIS METHOD - it's called from your template
  updateOrgRole() {
    // This method is triggered when orgName select changes
    // You can add logic here if needed, or leave it empty
    console.log('Organization selected:', this.orgName);
  }

  // STUDENT LOGIN
  loginStudent() {
    if (!this.studentId || !this.studentPassword) {
      alert("Please fill all student fields.");
      return;
    }

    this.http.post('http://localhost:8080/api/student/login', {
      schoolid: this.studentId,
      password: this.studentPassword
    }).subscribe({
      next: (res: any) => {
        alert("Student login successful!");
        localStorage.setItem('user', JSON.stringify(res.user));
        this.router.navigate(['/student']);
      },
      error: () => {
        alert("Invalid student login credentials.");
      }
    });
  }

  // ORGANIZATION LOGIN
  loginOrg() {
    if (!this.orgId || !this.orgPassword || !this.orgName) {
      alert("Please fill ALL organization fields.");
      return;
    }

    if (!this.orgRole) {
      alert("Please select an organization role.");
      return;
    }

    this.http.post('http://localhost:8080/api/organization/login', {
      schoolid: this.orgId,
      password: this.orgPassword,
    }).subscribe({
      next: (res: any) => {
        const user = res.user;
        localStorage.setItem('user', JSON.stringify(user));

        // ROLE-BASED REDIRECTION
        if (user.role === 'lnu_admin') {
          alert("Admin login successful!");
          this.router.navigate(['/admin']);
        } else {
          alert("Organization login successful!");
          this.router.navigate(['/organization']);
        }
      },
      error: () => {
        alert("Invalid organization login credentials.");
      }
    });
  }
}