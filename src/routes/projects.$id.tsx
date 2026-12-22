import { createFileRoute } from "@tanstack/react-router";
import { Outlet } from "@tanstack/react-router";
import { trackDeskMeta } from "@/components/trackdesk-app";

export const Route = createFileRoute("/projects/$id")({
  head: () => ({ meta: trackDeskMeta("Project Availability", "Review project wings, floors, and unit availability.") }),
  component: Outlet,
});
