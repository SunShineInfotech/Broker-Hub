import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/attendance")({
  head: () => ({ meta: trackDeskMeta("Attendance", "Manage Attendance in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="attendance" />,
});
