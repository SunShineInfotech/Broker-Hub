import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/notifications")({
  head: () => ({ meta: trackDeskMeta("Notifications", "Manage Notifications in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="notifications" />,
});
