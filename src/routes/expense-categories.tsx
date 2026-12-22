import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";
import { FinancePage } from "../components/finance-pages";

export const Route = createFileRoute("/expense-categories")({
  head: () => ({ meta: trackDeskMeta("Expense categories", "Manage Expense categories in TrackDesk, your property business workspace.") }),
  component: () => <FinancePage section="categories" />,
});
