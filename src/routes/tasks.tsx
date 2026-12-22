import { Outlet, createFileRoute, useRouterState } from "@tanstack/react-router";
import { TaskListPage } from "@/components/task-pages";
import { trackDeskMeta } from "../components/trackdesk-app";

function TasksRoute(){const pathname=useRouterState({select:state=>state.location.pathname});return pathname==="/tasks"?<TaskListPage scope="all"/>:<Outlet/>;}

export const Route = createFileRoute("/tasks")({
  head: () => ({ meta: trackDeskMeta("All Task", "All Task in TrackDesk, your property business workspace.") }),
  component: TasksRoute,
});
