import { Routes } from '@angular/router';

export const routes: Routes = [
  {
    path: '',
    title: 'GG Form Ver2 — Biểu mẫu & Đề thi thông minh',
    loadComponent: () => import('./trang/trang-chu/trang-chu').then((m) => m.TrangChu),
  },
  {
    path: 'dang-nhap',
    title: 'Đăng nhập — GG Form Ver2',
    loadComponent: () => import('./trang/dang-nhap/dang-nhap').then((m) => m.DangNhap),
  },
  {
    path: 'dang-ky',
    title: 'Đăng ký — GG Form Ver2',
    loadComponent: () => import('./trang/dang-ky/dang-ky').then((m) => m.DangKy),
  },
  {
    path: 'bieu-mau',
    title: 'Danh sách biểu mẫu — GG Form Ver2',
    loadComponent: () => import('./trang/danh-sach-bieu-mau/danh-sach-bieu-mau').then((m) => m.DanhSachBieuMau),
  },
  {
    path: 'bieu-mau/tao',
    loadComponent: () => import('./trang/tao-sua-bieu-mau/tao-sua-bieu-mau').then((m) => m.TaoSuaBieuMau),
  },
  {
    path: 'ngan-hang-cau-hoi',
    title: 'Ngân hàng câu hỏi — GG Form Ver2',
    loadComponent: () => import('./trang/ngan-hang-cau-hoi/ngan-hang-cau-hoi').then((m) => m.NganHangCauHoi),
  },
  {
    path: 'lam-bai/:id',
    loadComponent: () => import('./trang/lam-bai/lam-bai').then((m) => m.LamBai),
  },
  {
    path: 'ket-qua/:id',
    loadComponent: () => import('./trang/ket-qua-va-cham-diem/ket-qua-va-cham-diem').then((m) => m.KetQuaVaChamDiem),
  },
  { path: '**', redirectTo: '' },
];
