import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/leads")({
  head: () => ({ meta: trackDeskMeta("All Leads", "All Leads in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="leads" title="All Leads" />,
});
