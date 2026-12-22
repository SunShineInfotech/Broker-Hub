import { createFileRoute } from "@tanstack/react-router";
import { trackDeskMeta } from "../components/trackdesk-app";
import { FinancePage } from "../components/finance-pages";

export const Route = createFileRoute("/finance-statement")({
  head: () => ({ meta: trackDeskMeta("Account Statement", "View account movements and running balances.") }),
  component: () => <FinancePage section="statement" />,
});
