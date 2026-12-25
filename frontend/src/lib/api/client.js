// الرابط الافتراضي يطابق php artisan serve. ويمكن تغييره بـ PUBLIC_API_URL في frontend/.env
const DEFAULT_API_URL = "http://127.0.0.1:8000/api/v1";
const BASE_URL = (import.meta.env.PUBLIC_API_URL || DEFAULT_API_URL).replace(/\/+$/, "");

async function request(path, options = {}) {
  const normalizedPath = path.startsWith("/") ? path : `/${path}`;
  const url = `${BASE_URL}${normalizedPath}`;
  const hasBody = options.body !== undefined && options.body !== null;

  const headers = {
    Accept: "application/json",
    ...(hasBody ? { "Content-Type": "application/json" } : {}),
    ...options.headers,
  };

  let res;
  try {
    // no-store: لا نسمح بأي تخزين مؤقت لاستجابة لوحة التحكم
    res = await fetch(url, { cache: "no-store", ...options, headers });
  } catch {
    throw new Error(`تعذّر الاتصال بالباك اند على ${url} — تأكد أن php artisan serve يعمل.`);
  }

  if (!res.ok) {
    const error = new Error(`API error ${res.status}: ${url}`);
    error.status = res.status;
    throw error;
  }

  if (res.status === 204) return null;

  const text = await res.text();
  return text ? JSON.parse(text) : null;
}

export const client = {
  get: (path, options) => request(path, { ...options, method: "GET" }),
  post: (path, body, options) =>
    request(path, {
      ...options,
      method: "POST",
      body: JSON.stringify(body),
    }),
};