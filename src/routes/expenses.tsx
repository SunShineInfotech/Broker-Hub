import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/expenses")({
  head: () => ({ meta: trackDeskMeta("Expense", "Expense in TrackDesk, your property business workspace.") }),
  component: () => <TrackDeskPage page="finance" title="Expense" />,
});
