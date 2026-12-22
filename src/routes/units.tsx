import { createFileRoute } from "@tanstack/react-router";
import { trackDeskMeta } from "../components/trackdesk-app";
import { HouseDetailsPage } from "@/components/wing-pages";

export const Route = createFileRoute("/units")({
  head: () => ({ meta: trackDeskMeta("House Details", "House Details in TrackDesk, your property business workspace.") }),
  component: HouseDetailsPage,
});
