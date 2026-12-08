import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/units")({
  head: () => ({ meta: trackDeskMeta("House Numbers", "House Numbers in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="units" title="House Numbers" />,
});
