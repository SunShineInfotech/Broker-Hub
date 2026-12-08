import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/finance-report")({
  head: () => ({ meta: trackDeskMeta("Finance Report", "Finance Report in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="reports" title="Finance Report" />,
});
