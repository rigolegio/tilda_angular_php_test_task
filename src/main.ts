import { bootstrapApplication } from '@angular/platform-browser';
import { appConfig } from './app/app.config';
import { Contact } from "./app/components/contact/contact";
bootstrapApplication(Contact, appConfig).catch(e => console.error(e));