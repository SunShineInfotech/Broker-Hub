import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskLogin, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/login")({
  head: () => ({ meta: trackDeskMeta("Login", "Sign in to TrackDesk with your mobile number.") }),
  component: () => <TrackDeskLogin />,
});
