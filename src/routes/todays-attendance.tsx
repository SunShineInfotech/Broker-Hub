import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/todays-attendance")({
  head: () => ({ meta: trackDeskMeta("Today's Attendance", "Today's Attendance in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="attendance" title="Today's Attendance" />,
});
