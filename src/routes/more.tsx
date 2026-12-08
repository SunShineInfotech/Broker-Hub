import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskMore, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/more")({
  head: () => ({ meta: trackDeskMeta("More", "More in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskMore  />,
});
