import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/lands")({
  head: () => ({ meta: trackDeskMeta("Lands", "Manage Lands in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="lands" />,
});
