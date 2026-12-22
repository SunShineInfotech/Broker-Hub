import { createFileRoute } from "@tanstack/react-router";
import { WingFloorsStep } from "@/components/project-steps";

export const Route = createFileRoute("/projects/$id/wings/$wingId")({ component: WingFloorsStep });
