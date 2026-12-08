import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/finance")({
  head: () => ({ meta: trackDeskMeta("Income", "Income in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="finance" title="Income" />,
});
