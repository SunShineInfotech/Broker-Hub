import { createFileRoute } from "@tanstack/react-router";
import { TaskDetailsPage } from "@/components/task-pages";

export const Route = createFileRoute("/tasks/$id")({ component: TaskDetailsPage });
