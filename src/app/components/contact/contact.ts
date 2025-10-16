import { Component } from "@angular/core";
import { LocationService } from "../../services/location.service";
import {NgIf} from '@angular/common';

@Component({
    selector: "app-contact",
    standalone: true,
    imports: [NgIf],
    templateUrl: './contact.html',
    styleUrl: './contact.css'
})


export class Contact { 
  userData: any;
  user_city: any;
  user_phone: any;
  user_city_located: any;
  default_city: any;
  param: any;

  constructor(
    private location: LocationService,
  ) {}
       
    ngOnInit() {
      this.getData();
    }

    getData() {
      /*
        Получает данные от сервера и раскладывает в переменные.
      */
      this.location.getAPIData(this.param)
			.then(
				res => {
					this.userData = res;
          this.user_city = this.userData['user_city'];
          this.user_phone = this.userData['user_phone'];
          this.user_city_located = this.userData['user_city_located'];
          this.default_city = this.userData['default_city'];
      })
    }
}

