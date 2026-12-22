import { createFileRoute } from "@tanstack/react-router";
import { NoticeFormPage } from "@/components/todo-notice-pages";

export const Route = createFileRoute("/notices/$id/edit")({ component: NoticeFormPage });
