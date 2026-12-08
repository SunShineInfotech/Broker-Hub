import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/todays-follow-ups")({
  head: () => ({ meta: trackDeskMeta("Today's Follow-up", "Today's Follow-up in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="follow-ups" title="Today's Follow-up" />,
});
