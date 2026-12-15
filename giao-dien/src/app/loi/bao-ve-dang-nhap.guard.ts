import { inject } from '@angular/core';
import { CanActivateFn, Router } from '@angular/router';
import { DichVuXacThuc } from './dich-vu-xac-thuc';

export const baoVeDangNhapGuard: CanActivateFn = () => {
  const xacThuc = inject(DichVuXacThuc);
  if (xacThuc.daDangNhap()) {
    return true;
  }
  return inject(Router).createUrlTree(['/dang-nhap']);
};
