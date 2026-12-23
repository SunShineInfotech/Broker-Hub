import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/todays-follow-ups")({
  validateSearch: (search: Record<string, unknown>): { view?: "add" } => search["view"] === "add" ? { view: "add" } : {},
  head: () => ({ meta: trackDeskMeta("Today's Follow-up", "Today's Follow-up in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="todays-follow-ups" />,
});
