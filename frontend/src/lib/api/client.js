// عميل HTTP موحّد. غير مستخدم الآن، وسيُستخدم عند ربط الباك اند.
const BASE_URL = import.meta.env.PUBLIC_API_URL;

async function request(path, options = {}) {
  if (!BASE_URL) throw new Error("PUBLIC_API_URL غير مضبوط في ملف .env");

  const res = await fetch(`${BASE_URL}${path}`, {
    headers: { "Content-Type": "application/json", ...options.headers },
    ...options,
  });

  if (!res.ok) throw new Error(`API error ${res.status}: ${path}`);
  return res.json();
}

export const client = {
  get: (path) => request(path),
  post: (path, body) => request(path, { method: "POST", body: JSON.stringify(body) }),
};
