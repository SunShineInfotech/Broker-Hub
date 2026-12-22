import { createFileRoute } from "@tanstack/react-router";
import { UnitDetailsStep } from "@/components/project-steps";

export const Route = createFileRoute("/projects/$id/units/$unitId")({ component: UnitDetailsStep });
