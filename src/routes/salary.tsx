import { createFileRoute } from "@tanstack/react-router";
import { SalaryPage } from "@/components/salary-page";
import { trackDeskMeta } from "@/components/trackdesk-app";

export const Route = createFileRoute("/salary")({
  head: () => ({ meta: trackDeskMeta("Salary Calculation", "Prepare, save and print employee salary slips.") }),
  component: SalaryPage,
});
