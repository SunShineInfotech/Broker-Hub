import { createFileRoute } from "@tanstack/react-router";
import { trackDeskMeta } from "../components/trackdesk-app";
import { FinancePage } from "../components/finance-pages";

export const Route = createFileRoute("/finance-dashboard")({
  head: () => ({ meta: trackDeskMeta("Finance Overview", "Company finance dashboard and cash flow summary.") }),
  component: () => <FinancePage section="overview" />,
});
