import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/customers")({
  head: () => ({ meta: trackDeskMeta("Customers", "Manage Customers in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="customers" />,
});
