import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/wings")({
  head: () => ({ meta: trackDeskMeta("Wings", "Wings in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="units" title="Wings" />,
});
