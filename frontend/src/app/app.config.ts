// Your existing, correct imports
import { ApplicationConfig, provideZoneChangeDetection, importProvidersFrom } from '@angular/core';
import { provideRouter } from '@angular/router';
import { routes } from './app.routes';
import { provideHttpClient } from '@angular/common/http';
import { provideAnimationsAsync } from '@angular/platform-browser/animations/async';

// 1. Import our new SharedMaterialModule
import { SharedMaterialModule } from './shared-material/shared-material-module';

export const appConfig: ApplicationConfig = {
  providers: [
    // Your existing, correct providers
    provideZoneChangeDetection({ eventCoalescing: true }), 
    provideRouter(routes), 
    provideAnimationsAsync(),
    provideHttpClient(),
    
    // 2. Add ONLY this new line to the end of your existing providers array
    importProvidersFrom(SharedMaterialModule)
  ]
};