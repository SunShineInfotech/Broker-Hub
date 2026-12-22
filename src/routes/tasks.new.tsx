import { createFileRoute } from "@tanstack/react-router";
import { TaskFormPage } from "@/components/task-pages";

export const Route = createFileRoute("/tasks/new")({ component: TaskFormPage });
