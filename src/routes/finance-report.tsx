import { createFileRoute } from "@tanstack/react-router";
import { TrackDeskPage, trackDeskMeta } from "../components/trackdesk-app";
import { FinancePage } from "../components/finance-pages";

export const Route = createFileRoute("/finance-report")({
  head: () => ({ meta: trackDeskMeta("Finance Report", "Finance Report in TrackDesk, your property business workspace.") }),
  component: () => <FinancePage section="overview" />,
});
