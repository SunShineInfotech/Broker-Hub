import { QueryClient } from "@tanstack/react-query";
import { createRouter } from "@tanstack/react-router";
import { routeTree } from "./routeTree.gen";
import { FullScreenLoader } from "./components/ui/full-screen-loader";

export const getRouter = () => {
  // One client per request: a module-level QueryClient leaks cached data between SSR requests.
  const queryClient = new QueryClient();

  const router = createRouter({
    routeTree,
    context: { queryClient },
    basepath: import.meta.env.SSR
      ? "/"
      : (import.meta.env.VITE_BASE_PATH || "/").replace(/\/$/, "") || "/",
    scrollRestoration: true,
    defaultPreloadStaleTime: 0,

    defaultPendingMs: 150,
    defaultPendingComponent: () => <FullScreenLoader label="Loading page…" />,
  });

  return router;
};
