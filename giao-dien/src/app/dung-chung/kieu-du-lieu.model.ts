export type MaLoaiCauHoi = 'text' | 'choice' | 'scale' | 'grid';
export type CheDoBieuMau = 'survey' | 'quiz' | 'exam_matrix';
export type CheDoChamDiem = 'absolute' | 'relative';
export type TrangThaiNopBai = 'in_progress' | 'submitted' | 'graded';
export type TrangThaiChiaSe = 'pending' | 'active' | 'revoked';

export interface VaiTro {
  id_role: number;
  code: string;
  name: string;
  description: string | null;
}

export interface NguoiDung {
  id_user: number;
  username: string;
  email: string;
  full_name: string;
  id_role: number;
  is_active: boolean;
  vai_tro?: VaiTro | null;
}

export interface DuLieuDangNhap {
  email: string;
  password: string;
}

export interface DuLieuDangKy {
  username: string;
  email: string;
  password: string;
  full_name: string;
}

export interface PhanHoiXacThuc {
  thong_bao: string;
  token: string;
  nguoi_dung: NguoiDung;
}

export interface PhanHoiThongTinToi {
  nguoi_dung: NguoiDung;
}

export interface ChuDe {
  id_topic: number;
  name: string;
  description: string | null;
}

export interface MucDoKho {
  id_difficult: number;
  name: string;
  level_rank: number;
}

export interface PhanHoiKiemTra {
  trang_thai: string;
  ung_dung: string;
  php: string;
  thoi_gian: string;
}
