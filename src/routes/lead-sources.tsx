import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/lead-sources")({
  head: () => ({ meta: trackDeskMeta("Lead Sources", "Manage lead sources for your company.") }),
  component: () => <TrackDeskPage page="lead-sources" />,
});
