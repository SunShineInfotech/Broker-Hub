import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/properties")({
  head: () => ({ meta: trackDeskMeta("Properties", "Manage Properties in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="properties" />,
});
