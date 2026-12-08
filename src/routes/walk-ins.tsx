import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/walk-ins")({
  head: () => ({ meta: trackDeskMeta("Walking customers", "Manage Walking customers in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="walk-ins" />,
});
