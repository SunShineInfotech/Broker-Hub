import { Outlet, createFileRoute, useRouterState } from "@tanstack/react-router";
import { AmenitiesPage } from "@/components/amenity-pages";
import { trackDeskMeta } from "../components/trackdesk-app";

function AmenitiesRoute() {
  const pathname = useRouterState({ select: router => router.location.pathname });
  return pathname === "/amenities" ? <AmenitiesPage /> : <Outlet />;
}

export const Route = createFileRoute("/amenities")({
  head: () => ({ meta: trackDeskMeta("Amenities", "Manage property amenities in Broker Hub.") }),
  component: AmenitiesRoute,
});
