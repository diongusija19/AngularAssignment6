import { Component, inject } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormBuilder, ReactiveFormsModule, Validators } from '@angular/forms';
import { Router, RouterLink } from '@angular/router';
import { AuthService } from '../../services/auth.service';

@Component({
  selector: 'app-register',
  imports: [CommonModule, ReactiveFormsModule, RouterLink],
  templateUrl: './register.component.html',
  styleUrl: './register.component.css'
})
export class RegisterComponent {
  private readonly formBuilder = inject(FormBuilder);

  isSubmitting = false;
  errorMessage = '';
  successMessage = '';

  registerForm = this.formBuilder.group({
    name: ['', [Validators.required, Validators.maxLength(120)]],
    email: ['', [Validators.required, Validators.email]],
    password: ['', [Validators.required, Validators.minLength(6)]]
  });

  constructor(
    private readonly authService: AuthService,
    private readonly router: Router
  ) {}

  onSubmit(): void {
    if (this.registerForm.invalid) {
      this.registerForm.markAllAsTouched();
      return;
    }

    const { name, email, password } = this.registerForm.getRawValue();
    this.isSubmitting = true;
    this.errorMessage = '';
    this.successMessage = '';

    this.authService
      .register({
        name: name ?? '',
        email: email ?? '',
        password: password ?? ''
      })
      .subscribe({
        next: () => {
          this.isSubmitting = false;
          this.successMessage = 'Registration successful. Redirecting to login...';
          setTimeout(() => this.router.navigateByUrl('/login'), 800);
        },
        error: (error) => {
          this.isSubmitting = false;
          this.errorMessage = error.error?.message ?? 'Registration failed.';
        }
      });
  }
}

