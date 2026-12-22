import { createFileRoute } from "@tanstack/react-router";
import { NoticesRoute } from "@/components/todo-notice-pages";
import { trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/notices")({
  head: () => ({ meta: trackDeskMeta("Notices", "Manage Notices in TrackDesk, your property business workspace.") }),
  component: NoticesRoute,
});
