import { Outlet, createFileRoute, useRouterState } from "@tanstack/react-router";
import { TodoListPage } from "@/components/todo-notice-pages";
import { trackDeskMeta } from "../components/trackdesk-app";

function TodosRoute(){const pathname=useRouterState({select:s=>s.location.pathname});return pathname==="/todos"?<TodoListPage scope="all"/>:<Outlet/>;}

export const Route = createFileRoute("/todos")({
  head: () => ({ meta: trackDeskMeta("All Todo", "All Todo in TrackDesk, your property business workspace.") }),
  component: TodosRoute,
});
