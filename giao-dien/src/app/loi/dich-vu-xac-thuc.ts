import { Injectable } from '@angular/core';
import { KHOA_TOKEN } from './cau-hinh-api';

@Injectable({ providedIn: 'root' })
export class DichVuXacThuc {
  layToken(): string | null {
    return localStorage.getItem(KHOA_TOKEN);
  }

  luuToken(token: string): void {
    localStorage.setItem(KHOA_TOKEN, token);
  }

  xoaToken(): void {
    localStorage.removeItem(KHOA_TOKEN);
  }

  daDangNhap(): boolean {
    return Boolean(this.layToken());
  }
}
