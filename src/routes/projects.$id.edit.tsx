import { createFileRoute } from "@tanstack/react-router";
import { SiteFormPage } from "@/components/site-pages";
export const Route=createFileRoute("/projects/$id/edit")({component:SiteFormPage});
