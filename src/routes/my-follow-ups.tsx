import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/my-follow-ups")({
  head: () => ({ meta: trackDeskMeta("My Follow-up", "My Follow-up in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="follow-ups" title="My Follow-up" />,
});
