import { createFileRoute } from "@tanstack/react-router";
import { MyAttendancePage } from "@/components/attendance-pages";
import { trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/my-attendance")({
  head: () => ({ meta: trackDeskMeta("My Attendance", "My Attendance in TrackDesk, your property business workspace.") }),
  component: MyAttendancePage,
});
