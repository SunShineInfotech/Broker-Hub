import { createFileRoute } from "@tanstack/react-router";
import { TodoFormPage } from "@/components/todo-notice-pages";

export const Route = createFileRoute("/todos/new")({ component: TodoFormPage });
