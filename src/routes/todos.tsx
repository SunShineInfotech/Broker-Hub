import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/todos")({
  head: () => ({ meta: trackDeskMeta("To-dos", "Manage To-dos in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="todos" />,
});
