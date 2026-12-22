import { createFileRoute } from "@tanstack/react-router";
import { CompanyFormPage } from "@/components/company-pages";
export const Route=createFileRoute("/companies/new")({component:()=> <CompanyFormPage/>});
