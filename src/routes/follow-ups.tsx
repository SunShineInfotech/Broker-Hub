import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/follow-ups")({
  validateSearch: (search: Record<string, unknown>): { view?: "add" } => search["view"] === "add" ? { view: "add" } : {},
  head: () => ({ meta: trackDeskMeta("All Follow-up", "All Follow-up in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="follow-ups" title="All Follow-up" />,
});
