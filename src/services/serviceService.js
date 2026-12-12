import { services } from "../data/services.js";
// import { client } from "../lib/api/client.js";

export async function getAllServices() {
  return services; // لاحقاً: return client.get("/services");
}

export async function getServiceBySlug(slug) {
  const all = await getAllServices();
  return all.find((s) => s.slug === slug);
}
