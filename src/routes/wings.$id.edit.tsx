import { createFileRoute } from "@tanstack/react-router";
import { WingFormPage } from "@/components/wing-pages";
export const Route=createFileRoute("/wings/$id/edit")({component:WingFormPage});
