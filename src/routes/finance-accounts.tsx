import { createFileRoute } from "@tanstack/react-router";
import { trackDeskMeta } from "../components/trackdesk-app";
import { FinancePage } from "../components/finance-pages";

export const Route = createFileRoute("/finance-accounts")({
  head: () => ({ meta: trackDeskMeta("Finance Accounts", "Manage company accounts, balances, and transfers.") }),
  component: () => <FinancePage section="accounts" />,
});
