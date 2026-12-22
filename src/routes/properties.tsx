import { Outlet, createFileRoute, useRouterState } from "@tanstack/react-router";
import { PropertiesPage } from "@/components/property-pages";

function PropertiesRoute() {
  const pathname = useRouterState({ select: (router) => router.location.pathname });
  return pathname === "/properties" ? <PropertiesPage /> : <Outlet />;
}

export const Route = createFileRoute("/properties")({ component: PropertiesRoute });
