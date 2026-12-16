import { HttpErrorResponse } from '@angular/common/http';

export interface KetQuaLoiXacThuc {
  thongBaoChung: string;
  loiTruong: Record<string, string>;
}

const TEN_TRUONG: Record<string, string> = {
  full_name: 'Họ và tên',
  username: 'Tên đăng nhập',
  email: 'Email',
  password: 'Mật khẩu',
};

function dichThongBaoTruong(truong: string, goc: string): string {
  const nhan = TEN_TRUONG[truong] ?? truong;
  const thuong = goc.toLowerCase();

  if (thuong.includes('required')) {
    return `Vui lòng nhập ${nhan.toLowerCase()}.`;
  }
  if (thuong.includes('already been taken')) {
    if (truong === 'email') {
      return 'Email này đã được sử dụng.';
    }
    if (truong === 'username') {
      return 'Tên đăng nhập này đã được sử dụng.';
    }
    return `${nhan} đã tồn tại.`;
  }
  if (thuong.includes('valid email')) {
    return 'Địa chỉ email không hợp lệ.';
  }
  const khopMin = thuong.match(/at least (\d+)/);
  if (khopMin) {
    return `${nhan} phải có ít nhất ${khopMin[1]} ký tự.`;
  }
  const khopMax = thuong.match(/greater than (\d+)/);
  if (khopMax) {
    return `${nhan} không được vượt quá ${khopMax[1]} ký tự.`;
  }
  return goc;
}

function chuanHoaThongBaoChung(thongBao: string): string {
  const thuong = thongBao.trim().toLowerCase();
  if (thuong.includes('email hoac mat khau khong dung')) {
    return 'Email hoặc mật khẩu không đúng.';
  }
  if (thuong.includes('tai khoan da bi khoa')) {
    return 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.';
  }
  return thongBao;
}

export function phanTichLoiXacThuc(err: unknown, macDinh: string): KetQuaLoiXacThuc {
  if (!(err instanceof HttpErrorResponse)) {
    return { thongBaoChung: macDinh, loiTruong: {} };
  }

  if (err.status === 0) {
    return {
      thongBaoChung: 'Không thể kết nối đến máy chủ API. Hãy kiểm tra backend đang chạy tại cổng 8000.',
      loiTruong: {},
    };
  }

  const body = err.error as {
    thong_bao?: string;
    message?: string;
    errors?: Record<string, string[]>;
  } | null;

  const loiTruong: Record<string, string> = {};
  if (body?.errors && typeof body.errors === 'object') {
    for (const [truong, danhSach] of Object.entries(body.errors)) {
      const dauTien = danhSach?.[0];
      if (dauTien) {
        loiTruong[truong] = dichThongBaoTruong(truong, dauTien);
      }
    }
  }

  if (Object.keys(loiTruong).length > 0) {
    return {
      thongBaoChung: 'Vui lòng kiểm tra lại thông tin được đánh dấu bên dưới.',
      loiTruong,
    };
  }

  if (body?.thong_bao) {
    return {
      thongBaoChung: chuanHoaThongBaoChung(body.thong_bao),
      loiTruong: {},
    };
  }

  if (err.status >= 500) {
    return {
      thongBaoChung: 'Máy chủ đang gặp sự cố. Vui lòng thử lại sau ít phút.',
      loiTruong: {},
    };
  }

  return { thongBaoChung: macDinh, loiTruong: {} };
}

export function tenVaiTroHienThi(code?: string | null): string {
  switch (code) {
    case 'admin':
      return 'Quản trị viên';
    case 'creator':
      return 'Người tạo';
    case 'respondent':
      return 'Người làm bài';
    default:
      return 'Thành viên';
  }
}

export function chuCaiDaiDien(tenDayDu?: string | null): string {
  const sach = (tenDayDu ?? '').trim();
  if (!sach) {
    return 'U';
  }
  const tu = sach.split(/\s+/);
  if (tu.length === 1) {
    return tu[0].slice(0, 2).toUpperCase();
  }
  return `${tu[0][0]}${tu[tu.length - 1][0]}`.toUpperCase();
}
