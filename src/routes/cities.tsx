import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/cities")({
  head: () => ({ meta: trackDeskMeta("City", "City in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="locations" title="City" />,
});
