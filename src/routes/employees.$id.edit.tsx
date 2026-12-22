import { createFileRoute } from "@tanstack/react-router";
import { EmployeeFormPage } from "../components/employee-form-page";
import { trackDeskMeta } from "../components/trackdesk-app";

export const Route=createFileRoute("/employees/$id/edit")({head:()=>({meta:trackDeskMeta("Edit employee","Update employee details and page permissions.")}),component:EmployeeFormPage});
