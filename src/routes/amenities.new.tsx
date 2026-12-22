import { createFileRoute } from "@tanstack/react-router";
import { AmenityFormPage } from "@/components/amenity-pages";

export const Route = createFileRoute("/amenities/new")({ component: AmenityFormPage });
