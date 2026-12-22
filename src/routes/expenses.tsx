import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";
import { FinancePage } from "../components/finance-pages";

export const Route = createFileRoute("/expenses")({
  head: () => ({ meta: trackDeskMeta("Expense", "Expense in TrackDesk, your property business workspace.") }),
  component: () => <FinancePage section="expense" />,
});
