import { projects } from "../data/projects.js";
// import { client } from "../lib/api/client.js";

export async function getAllProjects() {
  return projects; // لاحقاً: return client.get("/projects");
}

export async function getProjectBySlug(slug) {
  const all = await getAllProjects();
  return all.find((p) => p.slug === slug);
}

export async function getFeaturedProjects(limit = 3) {
  const all = await getAllProjects();
  return all.filter((p) => p.featured).slice(0, limit);
}
