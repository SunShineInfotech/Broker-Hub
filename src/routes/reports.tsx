import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/reports")({
  head: () => ({ meta: trackDeskMeta("Reports", "Manage Reports in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="reports" />,
});
