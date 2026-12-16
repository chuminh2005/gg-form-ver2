import { Injectable, computed, inject, signal } from '@angular/core';
import { Observable, catchError, finalize, map, of, tap } from 'rxjs';
import {
  DuLieuDangKy,
  DuLieuDangNhap,
  NguoiDung,
  PhanHoiThongTinToi,
  PhanHoiXacThuc,
} from '../dung-chung/kieu-du-lieu.model';
import { KHOA_NGUOI_DUNG, KHOA_TOKEN } from './cau-hinh-api';
import { DichVuApi } from './dich-vu-api';

function docStorage(khoa: string): string | null {
  try {
    return typeof localStorage !== 'undefined' ? localStorage.getItem(khoa) : null;
  } catch {
    return null;
  }
}

function ghiStorage(khoa: string, giaTri: string): void {
  try {
    if (typeof localStorage !== 'undefined') {
      localStorage.setItem(khoa, giaTri);
    }
  } catch {
    // Bo qua khi trinh duyet chan storage
  }
}

function xoaStorage(khoa: string): void {
  try {
    if (typeof localStorage !== 'undefined') {
      localStorage.removeItem(khoa);
    }
  } catch {
    // Bo qua khi trinh duyet chan storage
  }
}

function docNguoiDungTuStorage(): NguoiDung | null {
  const chuoi = docStorage(KHOA_NGUOI_DUNG);
  if (!chuoi) {
    return null;
  }
  try {
    return JSON.parse(chuoi) as NguoiDung;
  } catch {
    xoaStorage(KHOA_NGUOI_DUNG);
    return null;
  }
}

@Injectable({ providedIn: 'root' })
export class DichVuXacThuc {
  private readonly api = inject(DichVuApi);

  private readonly tokenSignal = signal<string | null>(docStorage(KHOA_TOKEN));
  private readonly nguoiDungSignal = signal<NguoiDung | null>(docNguoiDungTuStorage());

  readonly nguoiDungHienTai = this.nguoiDungSignal.asReadonly();
  readonly trangThaiDangNhap = computed(() => Boolean(this.tokenSignal()));

  layToken(): string | null {
    return this.tokenSignal();
  }

  luuToken(token: string): void {
    ghiStorage(KHOA_TOKEN, token);
    this.tokenSignal.set(token);
  }

  luuPhien(token: string, nguoiDung: NguoiDung): void {
    ghiStorage(KHOA_TOKEN, token);
    ghiStorage(KHOA_NGUOI_DUNG, JSON.stringify(nguoiDung));
    this.tokenSignal.set(token);
    this.nguoiDungSignal.set(nguoiDung);
  }

  xoaToken(): void {
    xoaStorage(KHOA_TOKEN);
    xoaStorage(KHOA_NGUOI_DUNG);
    this.tokenSignal.set(null);
    this.nguoiDungSignal.set(null);
  }

  daDangNhap(): boolean {
    return Boolean(this.tokenSignal());
  }

  dangNhap(duLieu: DuLieuDangNhap): Observable<PhanHoiXacThuc> {
    return this.api
      .post<PhanHoiXacThuc>('/xac-thuc/dang-nhap', duLieu)
      .pipe(tap((res) => this.luuPhien(res.token, res.nguoi_dung)));
  }

  dangKy(duLieu: DuLieuDangKy): Observable<PhanHoiXacThuc> {
    return this.api
      .post<PhanHoiXacThuc>('/xac-thuc/dang-ky', duLieu)
      .pipe(tap((res) => this.luuPhien(res.token, res.nguoi_dung)));
  }

  taiThongTinToi(): Observable<NguoiDung | null> {
    if (!this.tokenSignal()) {
      return of(null);
    }
    return this.api.get<PhanHoiThongTinToi>('/xac-thuc/toi').pipe(
      map((res) => res.nguoi_dung),
      tap((nguoiDung) => {
        ghiStorage(KHOA_NGUOI_DUNG, JSON.stringify(nguoiDung));
        this.nguoiDungSignal.set(nguoiDung);
      }),
      catchError((err: { status?: number }) => {
        if (err?.status === 401) {
          this.xoaToken();
        }
        return of(null);
      }),
    );
  }

  dangXuat(): Observable<unknown> {
    if (!this.tokenSignal()) {
      this.xoaToken();
      return of(null);
    }
    return this.api.post('/xac-thuc/dang-xuat', {}).pipe(
      catchError(() => of(null)),
      finalize(() => this.xoaToken()),
    );
  }
}
