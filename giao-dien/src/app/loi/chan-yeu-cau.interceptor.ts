import { HttpInterceptorFn } from '@angular/common/http';
import { inject } from '@angular/core';
import { DichVuXacThuc } from './dich-vu-xac-thuc';

export const chanYeuCauInterceptor: HttpInterceptorFn = (req, next) => {
  const token = inject(DichVuXacThuc).layToken();
  if (!token) {
    return next(req);
  }

  return next(
    req.clone({
      setHeaders: { Authorization: `Bearer ${token}` },
    }),
  );
};
