import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/my-attendance")({
  head: () => ({ meta: trackDeskMeta("My Attendance", "My Attendance in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="attendance" title="My Attendance" />,
});
