import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/reception")({
  head: () => ({ meta: trackDeskMeta("Reception", "Register visitors, issue daily tokens and guide visitors to a site.") }),
  component: () => <TrackDeskPage page="reception" />,
});
