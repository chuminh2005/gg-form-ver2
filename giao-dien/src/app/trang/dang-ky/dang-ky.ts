import { Component, computed, inject, signal } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { Router, RouterLink } from '@angular/router';
import { phanTichLoiXacThuc } from '../../dung-chung/xu-ly-loi-xac-thuc';
import { DichVuXacThuc } from '../../loi/dich-vu-xac-thuc';

const BIEU_THUC_EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
const BIEU_THUC_USERNAME = /^[a-zA-Z0-9._-]+$/;

interface DoManhMatKhau {
  muc: 1 | 2 | 3;
  lop: 'yeu' | 'trung-binh' | 'manh';
  nhan: string;
}

@Component({
  selector: 'app-dang-ky',
  imports: [FormsModule, RouterLink],
  templateUrl: './dang-ky.html',
})
export class DangKy {
  protected readonly xacThuc = inject(DichVuXacThuc);
  private readonly router = inject(Router);

  protected readonly fullName = signal('');
  protected readonly username = signal('');
  protected readonly email = signal('');
  protected readonly password = signal('');
  protected readonly xacNhanMatKhau = signal('');

  protected readonly hienMatKhau = signal(false);
  protected readonly hienXacNhan = signal(false);
  protected readonly dangGui = signal(false);
  protected readonly loiChung = signal('');
  protected readonly loiTruong = signal<Record<string, string>>({});

  protected readonly doManhMatKhau = computed<DoManhMatKhau | null>(() => {
    const mk = this.password();
    if (!mk) {
      return null;
    }
    let diem = 0;
    if (mk.length >= 6) diem += 1;
    if (mk.length >= 10) diem += 1;
    if (/[A-Z]/.test(mk) && /[a-z]/.test(mk)) diem += 1;
    if (/\d/.test(mk)) diem += 1;
    if (/[^A-Za-z0-9]/.test(mk)) diem += 1;

    if (mk.length < 6 || diem <= 1) {
      return { muc: 1, lop: 'yeu', nhan: 'Yếu' };
    }
    if (diem <= 3) {
      return { muc: 2, lop: 'trung-binh', nhan: 'Trung bình' };
    }
    return { muc: 3, lop: 'manh', nhan: 'Mạnh' };
  });

  protected capNhatHoTen(giaTri: string): void {
    this.fullName.set(giaTri);
    this.xoaLoiTruong('full_name');
  }

  protected capNhatUsername(giaTri: string): void {
    this.username.set(giaTri);
    this.xoaLoiTruong('username');
  }

  protected capNhatEmail(giaTri: string): void {
    this.email.set(giaTri);
    this.xoaLoiTruong('email');
  }

  protected capNhatMatKhau(giaTri: string): void {
    this.password.set(giaTri);
    this.xoaLoiTruong('password');
    if (this.xacNhanMatKhau() && giaTri === this.xacNhanMatKhau()) {
      this.xoaLoiTruong('xac_nhan_mat_khau');
    }
  }

  protected capNhatXacNhan(giaTri: string): void {
    this.xacNhanMatKhau.set(giaTri);
    this.xoaLoiTruong('xac_nhan_mat_khau');
  }

  protected doiHienMatKhau(): void {
    this.hienMatKhau.update((v) => !v);
  }

  protected doiHienXacNhan(): void {
    this.hienXacNhan.update((v) => !v);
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

    const hoTenSach = this.fullName().trim();
    const usernameSach = this.username().trim();
    const emailSach = this.email().trim();
    const matKhau = this.password();
    const xacNhan = this.xacNhanMatKhau();

    if (!hoTenSach) {
      loi['full_name'] = 'Vui lòng nhập họ và tên.';
    } else if (hoTenSach.length > 255) {
      loi['full_name'] = 'Họ và tên không được vượt quá 255 ký tự.';
    }

    if (!usernameSach) {
      loi['username'] = 'Vui lòng nhập tên đăng nhập.';
    } else if (usernameSach.length > 100) {
      loi['username'] = 'Tên đăng nhập không được vượt quá 100 ký tự.';
    } else if (!BIEU_THUC_USERNAME.test(usernameSach)) {
      loi['username'] = 'Chỉ dùng chữ không dấu, số, dấu chấm, gạch dưới hoặc gạch ngang.';
    }

    if (!emailSach) {
      loi['email'] = 'Vui lòng nhập email.';
    } else if (!BIEU_THUC_EMAIL.test(emailSach)) {
      loi['email'] = 'Địa chỉ email không hợp lệ.';
    } else if (emailSach.length > 255) {
      loi['email'] = 'Email không được vượt quá 255 ký tự.';
    }

    if (!matKhau) {
      loi['password'] = 'Vui lòng nhập mật khẩu.';
    } else if (matKhau.length < 6) {
      loi['password'] = 'Mật khẩu phải có ít nhất 6 ký tự.';
    }

    if (!xacNhan) {
      loi['xac_nhan_mat_khau'] = 'Vui lòng nhập lại mật khẩu.';
    } else if (matKhau !== xacNhan) {
      loi['xac_nhan_mat_khau'] = 'Mật khẩu xác nhận không khớp.';
    }

    if (Object.keys(loi).length > 0) {
      this.loiTruong.set(loi);
      return;
    }

    this.loiTruong.set({});
    this.dangGui.set(true);

    this.xacThuc
      .dangKy({
        full_name: hoTenSach,
        username: usernameSach,
        email: emailSach,
        password: matKhau,
      })
      .subscribe({
        next: () => {
          this.dangGui.set(false);
          this.router.navigateByUrl('/bieu-mau');
        },
        error: (err) => {
          const ketQua = phanTichLoiXacThuc(err, 'Đăng ký thất bại. Vui lòng thử lại.');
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
