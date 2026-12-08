import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/reports")({
  head: () => ({ meta: trackDeskMeta("Attendance Report", "Attendance Report in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="reports" title="Attendance Report" />,
});
