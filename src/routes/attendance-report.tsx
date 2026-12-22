import { createFileRoute } from "@tanstack/react-router";
import { AttendanceReportPage } from "@/components/report-pages";
import { trackDeskMeta } from "@/components/trackdesk-app";

export const Route = createFileRoute("/attendance-report")({
  head: () => ({ meta: trackDeskMeta("Attendance Summary", "Attendance totals and working hours by employee.") }),
  component: AttendanceReportPage,
});
