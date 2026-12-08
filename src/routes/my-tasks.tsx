import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/my-tasks")({
  head: () => ({ meta: trackDeskMeta("My Task", "My Task in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="tasks" title="My Task" />,
});
