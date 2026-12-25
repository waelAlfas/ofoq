const API_BASE = import.meta.env.PUBLIC_API_URL ?? 'http://127.0.0.1:8000/api/v1';

export interface ServiceItem {
  id: number;
  title: string;
  slug: string;
  icon: string | null;
  summary: string | null;
  description?: string | null;
  features: string[];
  image_url: string | null;
}

export interface ProjectItem {
  id: number;
  title: string;
  slug: string;
  category: string | null;
  year: number | null;
  accent: string;
  summary: string | null;
  description?: string | null;
  challenge?: string | null;
  solution?: string | null;
  tags: string[];
  cover_url: string | null;
  gallery_urls?: string[];
  client_name?: string | null;
  project_url?: string | null;
  is_featured: boolean;
  is_example: boolean;
}

async function fetchJson<T>(path: string): Promise<T> {
  const res = await fetch(`${API_BASE}${path}`, {
    headers: { Accept: 'application/json' },
  });

  if (!res.ok) {
    throw new Error(`OFOQ API error (${res.status}) on ${path}`);
  }

  const json = await res.json();
  return json.data as T;
}

export const ofoqApi = {
  services: () => fetchJson<ServiceItem[]>('/services'),
  service: (slug: string) => fetchJson<ServiceItem>(`/services/${encodeURIComponent(slug)}`),
  projects: (params?: { category?: string; featured?: boolean }) => {
    const qs = new URLSearchParams();
    if (params?.category) qs.set('category', params.category);
    if (params?.featured) qs.set('featured', '1');
    const query = qs.toString() ? `?${qs.toString()}` : '';
    return fetchJson<ProjectItem[]>(`/projects${query}`);
  },
  project: (slug: string) => fetchJson<ProjectItem>(`/projects/${encodeURIComponent(slug)}`),
};
