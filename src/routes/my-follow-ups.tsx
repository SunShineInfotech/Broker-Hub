import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/my-follow-ups")({
  validateSearch: (search: Record<string, unknown>): { view?: "add"; lead_id?: string; lead_name?: string; mobile?: string; stage?: string } => search["view"] === "add" ? { view: "add", lead_id: String(search["lead_id"]||""), lead_name: String(search["lead_name"]||""), mobile: String(search["mobile"]||""), stage: String(search["stage"]||"") } : {},
  head: () => ({ meta: trackDeskMeta("My Follow-up", "My Follow-up in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="my-follow-ups" />,
});
