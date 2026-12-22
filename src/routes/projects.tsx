import { createFileRoute } from "@tanstack/react-router";
import { trackDeskMeta } from "../components/trackdesk-app";
import { SitesPage } from "@/components/site-pages";

export const Route = createFileRoute("/projects")({
  head: () => ({ meta: trackDeskMeta("Sites", "Sites in TrackDesk, your property business workspace.") }),
  component: SitesPage,
});
