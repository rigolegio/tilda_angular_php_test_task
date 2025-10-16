import { Injectable, inject } from '@angular/core';
import { HttpClient, HttpParams, HttpHeaders, HttpErrorResponse } from '@angular/common/http';


@Injectable({
  providedIn: 'root'
})
export class LocationService {
  private http = inject(HttpClient);
  private apiUrl = 'http://localhost:8000/src/backend'; 
  userData: any;
  token: string = 'get_user_data';


  getAPIData(data: any) {
    const url: string = '/api.php';
    const responseType = 'json';
    const time = 15000;

    return new Promise((resolve, reject) => {
      this.httpGet(url, data, time, responseType).then(
        (res) => {
          resolve(res);
        },
        (err) => {
          reject(err);
        }
      );
    });
  }

  httpGet(url: string, data: any, time: number, response: any) {
    var params = `?data=`+this.token;

    return new Promise((resolve, reject) => {
      this.http
        .get(this.apiUrl + url + params, { responseType: response })
        .subscribe(
          (res) => {
            resolve(res);
          }
        );
    });
  }
  
}