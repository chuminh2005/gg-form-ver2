import { Component, inject, signal } from '@angular/core';
import { RouterLink } from '@angular/router';
import { DichVuApi } from '../../loi/dich-vu-api';

@Component({
  selector: 'app-trang-chu',
  imports: [RouterLink],
  template: `
    <h2>Trang chủ — Khung dự án GG Form Ver2</h2>
    <p>Backend: Laravel 13 REST API (<code>may-chu/</code>) · Frontend: Angular 22 (<code>giao-dien/</code>)</p>

    <div style="margin: 16px 0;">
      <button type="button" (click)="kiemTraKetNoi()">Kiểm tra kết nối API (/api/kiem-tra)</button>
      @if (ketQua()) {
        <p style="margin-top: 8px;">{{ ketQua() }}</p>
      }
    </div>

    <h3>Danh sách trang khung</h3>
    <ul>
      <li><a routerLink="/dang-nhap">Đăng nhập</a></li>
      <li><a routerLink="/dang-ky">Đăng ký</a></li>
      <li><a routerLink="/bieu-mau">Danh sách biểu mẫu</a></li>
      <li><a routerLink="/bieu-mau/tao">Tạo / sửa biểu mẫu</a></li>
      <li><a routerLink="/ngan-hang-cau-hoi">Ngân hàng câu hỏi</a></li>
      <li><a routerLink="/lam-bai/1">Làm bài (mẫu id = 1)</a></li>
      <li><a routerLink="/ket-qua/1">Kết quả &amp; chấm điểm (mẫu id = 1)</a></li>
    </ul>
  `,
})
export class TrangChu {
  private readonly api = inject(DichVuApi);
  protected readonly ketQua = signal('');

  kiemTraKetNoi(): void {
    this.ketQua.set('Đang kiểm tra...');
    this.api.kiemTraMayChu().subscribe({
      next: (res) => this.ketQua.set(`Kết nối OK — ${res.ung_dung} (PHP ${res.php})`),
      error: () => this.ketQua.set('Chưa kết nối được API. Hãy chạy: php artisan serve trong thư mục may-chu/.'),
    });
  }
}
