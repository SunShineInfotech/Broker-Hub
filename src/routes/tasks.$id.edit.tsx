import { createFileRoute } from "@tanstack/react-router";
import { TaskFormPage } from "@/components/task-pages";

export const Route = createFileRoute("/tasks/$id/edit")({ component: TaskFormPage });
