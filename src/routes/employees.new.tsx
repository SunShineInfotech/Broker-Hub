import { createFileRoute } from "@tanstack/react-router";
import { EmployeeFormPage } from "../components/employee-form-page";
import { trackDeskMeta } from "../components/trackdesk-app";

export const Route=createFileRoute("/employees/new")({head:()=>({meta:trackDeskMeta("Add employee","Create an employee account and assign company-approved pages.")}),component:EmployeeFormPage});
