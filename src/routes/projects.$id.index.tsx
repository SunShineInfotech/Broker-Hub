import { createFileRoute } from "@tanstack/react-router";
import { ProjectWingStepPage } from "@/components/project-wing-step";

export const Route = createFileRoute("/projects/$id/")({ component: ProjectWingStepPage });
