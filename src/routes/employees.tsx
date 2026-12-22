import { createFileRoute } from "@tanstack/react-router";
import { EmployeeMasterPage } from "../components/company-pages";
import { trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/employees")({
  head: () => ({ meta: trackDeskMeta("Employees", "Manage Employees in TrackDesk, your property business workspace.") }),
  component: EmployeeMasterPage,
});
