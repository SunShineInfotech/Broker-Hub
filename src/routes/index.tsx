import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/")({
  head: () => ({ meta: trackDeskMeta("Dashboard", "Today's leads, follow-ups and property activity at a glance.") }),
  component: () => <TrackDeskPage page="dashboard" />,
});
