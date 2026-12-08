import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/locations")({
  head: () => ({ meta: trackDeskMeta("Locations", "Manage Locations in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="locations" />,
});
