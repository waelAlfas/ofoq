
//APIاستيراد مصادر البيانات الاحتياطية وعميل الـ 
import { services as fallbackServices } from "../data/services.js";
import { client } from "../lib/api/client.js";

function normalizeService(item) {
  return {
    ...item,
    image: item.image ?? item.image_url ?? null,
    features: Array.isArray(item.features) ? item.features : [],
  };
}

// أثناء التطوير نُظهر الخطأ بدل إخفائه حتى تعرف فوراً أن الواجهة لا تقرأ من لوحة التحكم.
// في الإنتاج نسقط للبيانات الاحتياطية مع تسجيل واضح بدل أن ينهار الموقع.
function onApiError(error) {
  if (import.meta.env.DEV) throw error;
  console.error("[serviceService] فشل الـ API، تُعرض بيانات احتياطية قديمة:", error.message);
}

export async function getAllServices() {
  try {
    const response = await client.get("/services");
    const list = Array.isArray(response) ? response : response?.data;
    if (!Array.isArray(list)) throw new Error("استجابة غير متوقعة من /services");
    return list.map(normalizeService);
  } catch (error) {
    onApiError(error);
  }

  return fallbackServices.map(normalizeService);
}

export async function getServiceBySlug(slug) {
  try {
    const response = await client.get(`/services/${encodeURIComponent(slug)}`);
    const item = response?.data ?? response;
    if (item && item.slug) return normalizeService(item);
  } catch (error) {
    // 404 تعني: غير موجودة أو ما زالت مسودة، فلا نعرض نسخة قديمة بدلاً منها
    if (error.status === 404) return undefined;
    onApiError(error);
  }

  const all = await getAllServices();
  return all.find((s) => s.slug === slug);
}