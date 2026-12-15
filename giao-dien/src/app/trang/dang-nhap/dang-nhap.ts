import { Component } from '@angular/core';

@Component({
  selector: 'app-dang-nhap',
  template: `
    <h2>Đăng nhập</h2>
    <p>Gọi POST /api/xac-thuc/dang-nhap và lưu token qua DichVuXacThuc.</p>
    <p><em>Trang khung — chưa cài đặt giao diện chi tiết.</em></p>
  `,
})
export class DangNhap {}
