import { createFileRoute } from "@tanstack/react-router";
import { ProjectOverview } from "@/components/project-overview";
export const Route = createFileRoute("/projects/$id/wings/$wingId")({ component: ProjectOverview });
