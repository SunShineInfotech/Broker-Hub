import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/areas")({
  head: () => ({ meta: trackDeskMeta("Area", "Area in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="locations" title="Area" />,
});
