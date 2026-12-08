import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/todos")({
  head: () => ({ meta: trackDeskMeta("All Todo", "All Todo in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="todos" title="All Todo" />,
});
