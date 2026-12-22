import { createFileRoute } from "@tanstack/react-router";
import { trackDeskMeta } from "../components/trackdesk-app";
import { WingsPage } from "@/components/wing-pages";

export const Route = createFileRoute("/wings")({
  head: () => ({ meta: trackDeskMeta("Wings", "Wings in TrackDesk, your property business workspace.") }),
  component: WingsPage,
});
