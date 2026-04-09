export interface User {
  id: number;
  name: string;
  email: string;
}

export interface AuthPayload {
  name?: string;
  email: string;
  password: string;
}

export interface AuthResponse {
  message: string;
  user: User;
}

