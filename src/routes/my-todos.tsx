import { createFileRoute } from "@tanstack/react-router";
import { TodoListPage } from "@/components/todo-notice-pages";
import { trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/my-todos")({
  head: () => ({ meta: trackDeskMeta("My Todo", "My Todo in TrackDesk, your property business workspace.") }),
  component: () => <TodoListPage scope="mine" />,
});
