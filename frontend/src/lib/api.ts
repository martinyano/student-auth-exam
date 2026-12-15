export type ApiUser = {
  id: number;
  name: string;
  email: string;
};

export type ApiError = {
  message: string;
  errors?: Record<string, string[]>;
};

export type RegisterPayload = {
  name: string;
  email: string;
  password: string;
  password_confirmation: string;
};

export type RegisterResponse = {
  message: string;
  user: ApiUser;
};

export type LoginPayload = {
  email: string;
  password: string;
};

export type LoginResponse = {
  message: string;
  user: ApiUser;
};

const API_URL = process.env.EXPO_PUBLIC_API_URL ?? "http://localhost:8000";

async function request<T>(path: string, options: RequestInit): Promise<T> {
  const response = await fetch(`${API_URL}${path}`, {
    ...options,
    headers: {
      Accept: "application/json",
      "Content-Type": "application/json",
      ...(options.headers ?? {}),
    },
  });

  const data = (await response.json().catch(() => null)) as
    | T
    | ApiError
    | null;

  if (!response.ok) {
    const error = (data ?? { message: "Request failed." }) as ApiError;
    throw error;
  }

  return data as T;
}

export function register(payload: RegisterPayload) {
  return request<RegisterResponse>("/api/register", {
    method: "POST",
    body: JSON.stringify(payload),
  });
}

export function login(payload: LoginPayload) {
  return request<LoginResponse>("/api/login", {
    method: "POST",
    body: JSON.stringify(payload),
  });
}
