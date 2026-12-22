import { createFileRoute } from "@tanstack/react-router";
import { TodaysAttendancePage } from "@/components/attendance-pages";
import { trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/todays-attendance")({
  head: () => ({ meta: trackDeskMeta("Today's Attendance", "Today's Attendance in TrackDesk, your property business workspace.") }),
  component: TodaysAttendancePage,
});
