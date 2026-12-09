import { Check, ChevronLeft, ChevronRight } from "lucide-react";
import type { Planner } from "./plannerApi";

const dayFormat = new Intl.DateTimeFormat("en", { dateStyle: "full", timeZone: "UTC" });
const monthFormat = new Intl.DateTimeFormat("en", { month: "long", year: "numeric", timeZone: "UTC" });
const asDate = (date: string) => new Date(`${date}T00:00:00Z`);
export const formatPlannerDay = (date: string) => dayFormat.format(asDate(date));
export function shiftPlannerMonth(month: string, offset: number) {
  const date = asDate(`${month}-01`);
  date.setUTCMonth(date.getUTCMonth() + offset);
  return date.toISOString().slice(0, 7);
}

export function PlannerCalendar({ data, selected, drop, select }: { data: Planner; selected: string; drop?: string; select: (date: string) => void }) {
  const { month, today, tasks, practice } = data;
  const first = asDate(`${month}-01`);
  const count = new Date(Date.UTC(first.getUTCFullYear(), first.getUTCMonth() + 1, 0)).getUTCDate();
  const offset = (first.getUTCDay() + 6) % 7;
  const days = Array.from({ length: Math.ceil((offset + count) / 7) * 7 }, (_, index) => index - offset + 1);
  const completion = new Map<string, number>();
  for (const date of [...practice.map((item) => item.date), ...tasks.flatMap((task) => task.kind !== "lesson" && task.completedDate ? [task.completedDate] : [])]) {
    completion.set(date, (completion.get(date) ?? 0) + 1);
  }
  const navigate = (by: number) => select(`${shiftPlannerMonth(month, by)}-01`);
  return <section className="planner-calendar" aria-labelledby="planner-month">
    <div className="planner-section-heading"><h2 id="planner-month">{monthFormat.format(first)}</h2><div className="planner-calendar-controls">
      <button type="button" aria-label="Previous month" onClick={() => navigate(-1)}><ChevronLeft size={19} /></button>
      <button type="button" aria-label="Next month" onClick={() => navigate(1)}><ChevronRight size={19} /></button>
    </div></div>
    <div className="planner-month-grid">
      {["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"].map((day) => <span className="planner-weekday" key={day}>{day}</span>)}
      {days.map((day) => {
        if (day < 1 || day > count) return <span key={day} />;
        const date = `${month}-${String(day).padStart(2, "0")}`;
        const finished = completion.get(date) ?? 0;
        const planned = tasks.some((task) => task.date === date && !task.completedDate);
        return <button type="button" key={date} data-drop-date={date} aria-pressed={date === selected}
          aria-current={date === today ? "date" : undefined} aria-label={`${formatPlannerDay(date)}, ${finished} done${planned ? ", tasks planned" : ""}`}
          className={drop === date ? "drop-active" : undefined} onClick={() => select(date)}>
          <span>{day}</span><span className="planner-day-meta">{finished > 0 && <b>{finished}</b>}{planned && <i />}</span>
        </button>;
      })}
    </div>
    <p className="planner-calendar-key"><span><i /> Planned</span><span><b><Check size={11} /></b> Done</span></p>
  </section>;
}
