import { HttpClient } from '@angular/common/http';
import { Injectable, inject } from '@angular/core';
import { Observable } from 'rxjs';
import { PhanHoiKiemTra } from '../dung-chung/kieu-du-lieu.model';
import { DIA_CHI_API } from './cau-hinh-api';

@Injectable({ providedIn: 'root' })
export class DichVuApi {
  private readonly http = inject(HttpClient);

  get<T>(duongDan: string): Observable<T> {
    return this.http.get<T>(`${DIA_CHI_API}${duongDan}`);
  }

  post<T>(duongDan: string, duLieu: unknown): Observable<T> {
    return this.http.post<T>(`${DIA_CHI_API}${duongDan}`, duLieu);
  }

  put<T>(duongDan: string, duLieu: unknown): Observable<T> {
    return this.http.put<T>(`${DIA_CHI_API}${duongDan}`, duLieu);
  }

  patch<T>(duongDan: string, duLieu: unknown): Observable<T> {
    return this.http.patch<T>(`${DIA_CHI_API}${duongDan}`, duLieu);
  }

  delete<T>(duongDan: string): Observable<T> {
    return this.http.delete<T>(`${DIA_CHI_API}${duongDan}`);
  }

  kiemTraMayChu(): Observable<PhanHoiKiemTra> {
    return this.get<PhanHoiKiemTra>('/kiem-tra');
  }
}
