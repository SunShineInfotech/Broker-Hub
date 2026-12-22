import { createFileRoute } from "@tanstack/react-router";
import { VisitorReportPage } from "@/components/report-pages";
import { trackDeskMeta } from "@/components/trackdesk-app";

export const Route = createFileRoute("/visitor-report")({
  head: () => ({ meta: trackDeskMeta("Visitor Report", "Visitor traffic by site, employee and date.") }),
  component: VisitorReportPage,
});
