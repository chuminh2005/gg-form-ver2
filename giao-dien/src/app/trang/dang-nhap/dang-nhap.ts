import { Component, inject, signal } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { Router, RouterLink } from '@angular/router';
import { phanTichLoiXacThuc } from '../../dung-chung/xu-ly-loi-xac-thuc';
import { DichVuXacThuc } from '../../loi/dich-vu-xac-thuc';

const BIEU_THUC_EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

@Component({
  selector: 'app-dang-nhap',
  imports: [FormsModule, RouterLink],
  templateUrl: './dang-nhap.html',
})
export class DangNhap {
  protected readonly xacThuc = inject(DichVuXacThuc);
  private readonly router = inject(Router);

  protected readonly email = signal('');
  protected readonly password = signal('');
  protected readonly hienMatKhau = signal(false);
  protected readonly dangGui = signal(false);
  protected readonly loiChung = signal('');
  protected readonly loiTruong = signal<Record<string, string>>({});

  protected capNhatEmail(giaTri: string): void {
    this.email.set(giaTri);
    this.xoaLoiTruong('email');
  }

  protected capNhatMatKhau(giaTri: string): void {
    this.password.set(giaTri);
    this.xoaLoiTruong('password');
  }

  protected doiHienMatKhau(): void {
    this.hienMatKhau.update((v) => !v);
  }

  protected dangXuatNhanh(): void {
    this.xacThuc.dangXuat().subscribe();
  }

  protected guiForm(): void {
    if (this.dangGui()) {
      return;
    }

    this.loiChung.set('');
    const loi: Record<string, string> = {};
    const emailSach = this.email().trim();
    const matKhau = this.password();

    if (!emailSach) {
      loi['email'] = 'Vui lòng nhập email.';
    } else if (!BIEU_THUC_EMAIL.test(emailSach)) {
      loi['email'] = 'Địa chỉ email không hợp lệ.';
    }

    if (!matKhau) {
      loi['password'] = 'Vui lòng nhập mật khẩu.';
    }

    if (Object.keys(loi).length > 0) {
      this.loiTruong.set(loi);
      return;
    }

    this.loiTruong.set({});
    this.dangGui.set(true);

    this.xacThuc
      .dangNhap({
        email: emailSach,
        password: matKhau,
      })
      .subscribe({
        next: () => {
          this.dangGui.set(false);
          this.router.navigateByUrl('/bieu-mau');
        },
        error: (err) => {
          const ketQua = phanTichLoiXacThuc(err, 'Đăng nhập thất bại. Vui lòng thử lại.');
          this.loiChung.set(ketQua.thongBaoChung);
          this.loiTruong.set(ketQua.loiTruong);
          this.dangGui.set(false);
        },
      });
  }

  private xoaLoiTruong(truong: string): void {
    if (this.loiChung()) {
      this.loiChung.set('');
    }
    const hienTai = this.loiTruong();
    if (!hienTai[truong]) {
      return;
    }
    const banSao = { ...hienTai };
    delete banSao[truong];
    this.loiTruong.set(banSao);
  }
}
