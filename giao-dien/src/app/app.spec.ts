import { provideHttpClient } from '@angular/common/http';
import { provideHttpClientTesting } from '@angular/common/http/testing';
import { TestBed } from '@angular/core/testing';
import { provideRouter } from '@angular/router';
import { App } from './app';
import { KHOA_NGUOI_DUNG, KHOA_TOKEN } from './loi/cau-hinh-api';

describe('App', () => {
  beforeEach(async () => {
    localStorage.removeItem(KHOA_TOKEN);
    localStorage.removeItem(KHOA_NGUOI_DUNG);

    await TestBed.configureTestingModule({
      imports: [App],
      providers: [provideRouter([]), provideHttpClient(), provideHttpClientTesting()],
    }).compileComponents();
  });

  it('should create the app', () => {
    const fixture = TestBed.createComponent(App);
    expect(fixture.componentInstance).toBeTruthy();
  });

  it('should render title and auth links when logged out', async () => {
    const fixture = TestBed.createComponent(App);
    await fixture.whenStable();
    const compiled = fixture.nativeElement as HTMLElement;
    expect(compiled.querySelector('h1')?.textContent).toContain('GG Form Ver2');
    expect(compiled.textContent).toContain('Đăng nhập');
    expect(compiled.textContent).toContain('Đăng ký');
  });
});
