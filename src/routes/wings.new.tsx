import { createFileRoute } from "@tanstack/react-router";
import { WingGenerationForm } from "@/components/wing-pages";
export const Route=createFileRoute("/wings/new")({component:WingGenerationForm});
