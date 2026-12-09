import { useMutation, useQueryClient } from "@tanstack/react-query";
import { apiRequest } from "../../shared/api/client";

export type Task = {
  id: string; kind: "lesson" | "project" | "custom"; title: string; date: string; position: number;
  version: number; completedDate: string | null; href: string | null; lessonId: string | null;
  archivedLesson?: boolean;
};
type CalendarPractice = { lessonId: string; title: string; date: string; href: string; score: number };
export type Planner = { today: string; month: string; timezone: string; tasks: Task[]; practice: CalendarPractice[] };
type ProjectSource = { kind: "project"; projectSlug: string } & ({ projectStep: string } | { milestoneId: string });
export type TaskSource = { kind: "lesson"; lessonId: string } | ProjectSource | { kind: "custom"; id: string; title: string };

export const plannerKey = ["planner"] as const;
export const deviceTimezone = () => Intl.DateTimeFormat().resolvedOptions().timeZone || "Africa/Cairo";

export function loadPlanner(month: string) {
  const params = new URLSearchParams({ timezone: deviceTimezone() });
  if (month) params.set("month", month);
  return apiRequest<Planner>(`/me/planner?${params}`);
}

export function plannerWrite<T>(path: string, method: string, data: object) {
  return apiRequest<T>(`/me/planner/tasks${path}`, {
    method, body: JSON.stringify({ timezone: deviceTimezone(), ...data }),
  });
}

export function useAddPlanTask() {
  const client = useQueryClient();
  return useMutation({
    mutationFn: (source: TaskSource & { date?: string }) => plannerWrite<Task[]>("", "POST", source),
    onSuccess: async () => {
      await Promise.all([client.invalidateQueries({ queryKey: plannerKey }), client.invalidateQueries({ queryKey: ["project"] })]);
    },
  });
}
