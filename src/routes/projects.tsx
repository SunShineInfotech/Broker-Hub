import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/projects")({
  head: () => ({ meta: trackDeskMeta("Sites & projects", "Manage Sites & projects in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="projects" />,
});
