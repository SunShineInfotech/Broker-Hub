import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/employees")({
  head: () => ({ meta: trackDeskMeta("Employees", "Manage Employees in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="employees" />,
});
