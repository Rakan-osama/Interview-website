import { CalendarPlus, Check } from "lucide-react";
import { Link } from "react-router-dom";
import { apiErrorMessage } from "../../shared/api/client";
import { useOnlineStatus } from "../../shared/hooks/useOnlineStatus";
import { useAddPlanTask, type TaskSource } from "./plannerApi";

export function AddToPlan({ source, label = "Add to plan" }: { source: TaskSource; label?: string }) {
  const add = useAddPlanTask();
  const online = useOnlineStatus();
  return <div className="add-to-plan">
    <button className="button secondary" type="button" disabled={!online || add.isPending} onClick={() => add.mutate(source)}>
      {add.isSuccess ? <Check size={17} /> : <CalendarPlus size={17} />}{add.isPending ? "Adding…" : label}
    </button>
    {add.isSuccess && <Link role="status" to="/planner">In your study plan</Link>}
    {add.isError && <span className="error" role="alert">{apiErrorMessage(add.error, "Could not add this task. Try again.")}</span>}
    {!online && <small>Connect to add to your plan.</small>}
  </div>;
}
