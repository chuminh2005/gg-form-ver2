export type MaLoaiCauHoi = 'text' | 'choice' | 'scale' | 'grid';
export type CheDoBieuMau = 'survey' | 'quiz' | 'exam_matrix';
export type CheDoChamDiem = 'absolute' | 'relative';
export type TrangThaiNopBai = 'in_progress' | 'submitted' | 'graded';
export type TrangThaiChiaSe = 'pending' | 'active' | 'revoked';

export interface NguoiDung {
  id_user: number;
  username: string;
  email: string;
  full_name: string;
  id_role: number;
  is_active: boolean;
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
