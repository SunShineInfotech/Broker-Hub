import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/my-leads")({
  validateSearch: (search: Record<string, unknown>): { view?: "add" } => search["view"] === "add" ? { view: "add" } : {},
  head: () => ({ meta: trackDeskMeta("My Leads", "My Leads in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="my-leads" />,
});
