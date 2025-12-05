import { Routes } from '@angular/router';
import { Landing } from './landing/landing';
import { Student } from './student/student';
import { Organization } from './organization/organization';
import { Admin } from './admin/admin';

export const routes: Routes = [
  { path: '', component: Landing },
  { path: 'student', component: Student },
  { path: 'organization', component: Organization },
  { path: 'admin', component: Admin },
  { path: '**', redirectTo: '' }
];
