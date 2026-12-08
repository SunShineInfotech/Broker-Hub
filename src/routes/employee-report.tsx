import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/employee-report")({
  head: () => ({ meta: trackDeskMeta("Employee Report", "Employee Report in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="reports" title="Employee Report" />,
});
