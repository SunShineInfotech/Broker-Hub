import { createFileRoute } from "@tanstack/react-router";
import { useCallback, useEffect, useState } from "react";
import { Search } from "lucide-react";
import { useEmployeeSession } from "@/components/trackdesk-app";
import { Input } from "@/components/ui/input";
import { FullScreenLoader } from "@/components/ui/full-screen-loader";
import { PropertyListFilters, type PropertyFilter } from "@/components/property-list-filters";
import { PropertyTable, applyPropertyFilter, type Listing } from "@/components/property-browser";

const api = (import.meta.env["VITE_API_URL"] || "").replace(/\/+$/g, "");
const emptyFilter: PropertyFilter = { state: "", city: "", area: "", bhk: "", min: "", max: "", type: "", category: "", furnishing: "", status: "" };

export const Route = createFileRoute("/all-properties")({ component: AllPropertiesPage });

function AllPropertiesPage() {
  const session = useEmployeeSession();
  const companyId = Number(session?.["company_id"]), employeeId = Number(session?.["id"]);
  const [rows, setRows] = useState<Listing[]>([]), [query, setQuery] = useState(""), [loading, setLoading] = useState(true), [error, setError] = useState("");
  const [filters, setFilters] = useState<PropertyFilter>(emptyFilter);

  const load = useCallback(async () => {
    setLoading(true); setError("");
    try {
      const response = await fetch(`${api}/property.php`, { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ type: 7, company_id: companyId, employee_id: employeeId }) });
      const result = await response.json();
      if (!response.ok || result.status !== "success") throw Error(result.message || "Unable to load all properties");
      setRows(result.data || []);
    } catch (e) { setError(e instanceof Error ? e.message : "Unable to load all properties"); setRows([]); }
    finally { setLoading(false); }
  }, [companyId, employeeId]);
  useEffect(() => { void load(); }, [load]);

  const shown = applyPropertyFilter(rows, filters, query);

  return <>
    {loading && <FullScreenLoader label="Loading all properties…" />}
    <header className="mb-5"><h1 className="text-2xl font-semibold">All Properties</h1><p className="mt-1 text-sm text-muted-foreground">Listings from your company and all other companies. Owner details are shown only for your company.</p></header>
    <PropertyListFilters onSearch={setFilters} />
    <section className="overflow-hidden rounded-xl border bg-card">
      <div className="flex flex-wrap items-center justify-between gap-3 border-b p-4"><strong>{shown.length} properties</strong><div className="relative w-full sm:max-w-sm"><Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" /><Input className="pl-9" placeholder="Search company, area or employee" value={query} onChange={e => setQuery(e.target.value)} /></div></div>
      {error && <p className="p-4 text-sm text-destructive">{error}</p>}
      {!loading && !error && <PropertyTable rows={shown} companyId={companyId} />}
    </section>
  </>;
}
