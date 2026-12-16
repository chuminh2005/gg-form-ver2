import { Component, OnInit, inject, signal } from '@angular/core';
import { Router, RouterLink, RouterLinkActive, RouterOutlet } from '@angular/router';
import { chuCaiDaiDien, tenVaiTroHienThi } from './dung-chung/xu-ly-loi-xac-thuc';
import { DichVuXacThuc } from './loi/dich-vu-xac-thuc';

@Component({
  imports: [RouterOutlet, RouterLink, RouterLinkActive],
  selector: 'app-root',
  styleUrl: './app.css',
  templateUrl: './app.html',
})
export class App implements OnInit {
  private readonly router = inject(Router);
  protected readonly xacThuc = inject(DichVuXacThuc);
  protected readonly title = signal('GG Form Ver2');
  protected readonly dangDangXuat = signal(false);

  protected readonly layChuCai = chuCaiDaiDien;
  protected readonly layTenVaiTro = tenVaiTroHienThi;

  ngOnInit(): void {
    if (this.xacThuc.daDangNhap()) {
      this.xacThuc.taiThongTinToi().subscribe();
    }
  }

  dangXuat(): void {
    if (this.dangDangXuat()) {
      return;
    }
    this.dangDangXuat.set(true);
    this.xacThuc.dangXuat().subscribe({
      next: () => {
        this.dangDangXuat.set(false);
        this.router.navigateByUrl('/dang-nhap');
      },
      error: () => {
        this.dangDangXuat.set(false);
        this.router.navigateByUrl('/dang-nhap');
      },
    });
  }
}
