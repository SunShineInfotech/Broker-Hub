import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/my-leads")({
  head: () => ({ meta: trackDeskMeta("My Leads", "My Leads in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="leads" title="My Leads" />,
});
