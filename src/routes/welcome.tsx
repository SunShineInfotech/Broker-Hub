import { createFileRoute } from "@tanstack/react-router";
import { useEmployeeSession } from "@/components/trackdesk-app";

export const Route = createFileRoute("/welcome")({ component: WelcomePage });
function WelcomePage() {
  const employee = useEmployeeSession();
  const name = String(employee?.["full_name"] ?? "");
  return <section className="rounded-xl bg-slate-900 px-6 py-12 text-white sm:px-10"><p className="text-sm font-medium text-amber-300">Broker Hub</p><h1 className="mt-3 text-3xl font-bold">Welcome{name ? `, ${name}` : ""}</h1><p className="mt-2 text-slate-300">Your workspace is ready.</p></section>;
}
