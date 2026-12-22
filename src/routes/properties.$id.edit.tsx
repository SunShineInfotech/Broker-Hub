import { createFileRoute } from "@tanstack/react-router";
import { PropertyFormPage } from "@/components/property-pages";
export const Route = createFileRoute("/properties/$id/edit")({ component: PropertyFormPage });
