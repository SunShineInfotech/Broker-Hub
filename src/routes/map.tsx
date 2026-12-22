import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/map")({
  head: () => ({ meta: trackDeskMeta("Map", "View company properties and sites on a free OpenStreetMap map.") }),
  component: () => <TrackDeskPage page="map" />,
});
