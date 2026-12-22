import { createFileRoute } from "@tanstack/react-router";
import { CompaniesPage } from "@/components/company-pages";
export const Route=createFileRoute("/companies")({component:CompaniesPage});
