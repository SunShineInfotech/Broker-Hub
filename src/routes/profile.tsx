import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskProfile, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/profile")({
  head: () => ({ meta: trackDeskMeta("Profile", "Profile in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskProfile  />,
});
