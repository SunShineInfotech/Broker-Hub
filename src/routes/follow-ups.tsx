import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/follow-ups")({
  head: () => ({ meta: trackDeskMeta("Follow-ups", "Manage Follow-ups in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="follow-ups" />,
});
