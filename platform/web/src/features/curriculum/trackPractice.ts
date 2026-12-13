import type { LessonSummary } from "../../entities/curriculum";

export const difficulties = ["junior", "mid-level", "applied", "senior", "advanced", "production"];

export function practiceCount(lessons: LessonSummary[], level = "") {
  return lessons.reduce((total, lesson) => {
    const counts = lesson.practiceByDifficulty ?? {};
    return total + (level ? counts[level] ?? 0 : Object.values(counts).reduce((sum, n) => sum + n, 0));
  }, 0);
}

export function practiceUrl(path: "/questions" | "/interview-studio", track: string, difficulty = "") {
  const params = new URLSearchParams({track});
  if (difficulty) params.set("difficulty", difficulty);
  return path + "?" + params;
}
