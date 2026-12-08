import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/builders")({
  head: () => ({ meta: trackDeskMeta("Builders", "Manage Builders in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="builders" />,
});
