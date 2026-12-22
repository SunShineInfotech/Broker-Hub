import { createFileRoute } from "@tanstack/react-router";
import { TaskListPage } from "@/components/task-pages";
import { trackDeskMeta } from "../components/trackdesk-app";

export const Route = createFileRoute("/my-tasks")({
  head: () => ({ meta: trackDeskMeta("My Task", "My Task in TrackDesk, your property business workspace.") }),
  component: () => <TaskListPage scope="mine" />,
});
