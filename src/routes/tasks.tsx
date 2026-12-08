import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/tasks")({
  head: () => ({ meta: trackDeskMeta("Tasks", "Manage Tasks in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="tasks" />,
});
