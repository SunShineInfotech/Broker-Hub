import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/my-todos")({
  head: () => ({ meta: trackDeskMeta("My Todo", "My Todo in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="todos" title="My Todo" />,
});
