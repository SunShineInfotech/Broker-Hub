import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/notices")({
  head: () => ({ meta: trackDeskMeta("Notices", "Manage Notices in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="notices" />,
});
