import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/tasks")({
  head: () => ({ meta: trackDeskMeta("All Task", "All Task in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="tasks" title="All Task" />,
});
