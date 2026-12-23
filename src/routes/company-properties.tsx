import { createFileRoute } from "@tanstack/react-router";
import { PropertiesPage } from "@/components/property-pages";

// All properties of the logged in employee's company, with "Added by"
export const Route = createFileRoute("/company-properties")({ component: () => <PropertiesPage scope="company" /> });
