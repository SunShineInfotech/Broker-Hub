import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/reception")({
  validateSearch: (search: Record<string, unknown>): { view?: "add" } => search["view"] === "add" ? { view: "add" } : {},
  head: () => ({ meta: trackDeskMeta("Reception", "Register visitors, issue daily tokens and guide visitors to a site.") }),
  component: () => <TrackDeskPage page="reception" />,
});
