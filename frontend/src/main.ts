import { bootstrapApplication } from '@angular/platform-browser';
import { App } from './app/app';
import { appConfig } from './app/app.config';
import { importProvidersFrom } from '@angular/core';
import { MatIconModule } from '@angular/material/icon';

bootstrapApplication(App, {
  providers: [
    ...appConfig.providers,
    importProvidersFrom(MatIconModule)
  ]
});
