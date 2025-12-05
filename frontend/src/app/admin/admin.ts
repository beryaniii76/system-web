import { Component, HostListener  } from '@angular/core';
import { CommonModule } from '@angular/common';
import { MatIconModule } from '@angular/material/icon';

@Component({
  selector: 'app-admin',
  standalone: true,
  imports: [CommonModule, MatIconModule],
  templateUrl: './admin.html',
  styleUrls: ['./admin.css']
})
export class Admin {

  showProfileMenu = false;
  isOpen = false;
  showStudentModal: boolean = false;
  showOrganizationModal: boolean = false;
  overIsOpen = false;

  toggleProfileMenu(event: Event) {
    event.stopPropagation();
    this.showProfileMenu = !this.showProfileMenu;
  }

  toggleDropdown(event: Event) {
    event.stopPropagation();
    this.isOpen = !this.isOpen;
  }
  
  toggleOverDropdown(event: Event) {
    event.stopPropagation();
    this.overIsOpen = !this.overIsOpen;
  }

  openStudent() {
    this.showStudentModal = true;
  }

  closeStudent() {
    this.showStudentModal = false;
  }


  openOrganization() {
    this.showOrganizationModal = true;
  }

  closeOrganization() {
    this.showOrganizationModal = false;
  }

  @HostListener('document:click', ['$event'])
  clickOutside(event: Event) {
    const target = event.target as HTMLElement;
    const modal = document.getElementById('createStudentModal');
    if (!target.closest('.add-users')) {
      this.isOpen = false;
    }

    if (!target.closest('#profile-icon')) {
      this.showProfileMenu = false;
    }
  }

}
