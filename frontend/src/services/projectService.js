import { projects as fallbackProjects } from "../data/projects.js";
import { client } from "../lib/api/client.js";

function normalizeProject(item) {
  const {
    featured: _featured,
    is_featured: _isFeatured,
    example: _example,
    is_example: _isExample,
    challenge: _challenge,
    solution: _solution,
    accent: _accent,
    ...rest
  } = item ?? {};

  return {
    ...rest,
    cover: rest.cover ?? rest.cover_url ?? null,
    gallery: Array.isArray(rest.gallery) ? rest.gallery : (rest.gallery_urls ?? []),
    tags: Array.isArray(rest.tags) ? rest.tags : [],
  };
}

// أثناء التطوير نُظهر الخطأ، وفي الإنتاج نسقط للبيانات الاحتياطية مع تسجيل واضح
function onApiError(error) {
  if (import.meta.env.DEV) throw error;
  console.error("[projectService] فشل الـ API، تُعرض بيانات احتياطية قديمة:", error.message);
}

export async function getAllProjects(params = {}) {
  try {
    const query = new URLSearchParams();
    if (params.category) query.set("category", params.category);

    const suffix = query.toString() ? `?${query.toString()}` : "";
    const response = await client.get(`/projects${suffix}`);
    const list = Array.isArray(response) ? response : response?.data;
    if (!Array.isArray(list)) throw new Error("استجابة غير متوقعة من /projects");
    return list.map(normalizeProject);
  } catch (error) {
    onApiError(error);
  }

  return fallbackProjects.map(normalizeProject);
}

export async function getProjectBySlug(slug) {
  try {
    const response = await client.get(`/projects/${encodeURIComponent(slug)}`);
    const item = response?.data ?? response;
    if (item && item.slug) return normalizeProject(item);
  } catch (error) {
    // 404 تعني: غير موجود أو ما زال مسودة
    if (error.status === 404) return undefined;
    onApiError(error);
  }

  const all = await getAllProjects();
  return all.find((p) => p.slug === slug);
}

export async function getLatestProjects(limit = 3) {
  const all = await getAllProjects();
  return all.slice(0, limit);
}

// توافق مؤقت في حال بقاء استدعاء قديم
export async function getFeaturedProjects(limit = 3) {
  return getLatestProjects(limit);
}
