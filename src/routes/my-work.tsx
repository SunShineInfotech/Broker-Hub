import { createFileRoute } from "@tanstack/react-router";
import { TaskListPage } from "@/components/task-pages";
import { trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/my-work")({
  head: () => ({ meta: trackDeskMeta("My Work", "Tasks assigned to the signed-in employee.") }),
  component: () => <TaskListPage scope="work" />,
});
