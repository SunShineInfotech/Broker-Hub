// Shared property / site tables with an eye button that opens a details popup.
// Used by the All Properties page and the follow-up form.
import { useEffect, useState, type ReactNode } from "react";
import { Eye } from "lucide-react";
import { Button } from "@/components/ui/button";
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle } from "@/components/ui/dialog";
import type { PropertyFilter } from "@/components/property-list-filters";

export type Listing = {
  id: number; company_id: number; company_name?: string | null; state_id: number; city_id: number; area_id: number;
  listing_type: number; category: number; furnishing: number | null; title: string | null; description?: string | null;
  bhk: number | null; bathrooms: number | null; balconies: number | null; carpet_area: string | null; builtup_area?: string | null;
  floor_no?: number | null; total_floors?: number | null; facing?: string | null; property_age_years?: number | null;
  price: string | null; price_negotiable?: number | null; deposit?: string | null; maintenance?: string | null;
  loan_available?: number | null; available_from?: string | null; lease_months?: number | null; property_status: number; created_at?: string | null;
  area_name?: string | null; city_name?: string | null; state_name?: string | null;
  // Only sent for own company
  owner_name?: string | null; owner_mobile?: string | null; owner_alt_mobile?: string | null;
  address?: string | null; society_name?: string | null; landmark?: string | null;
  created_by_name?: string | null; created_by_mobile?: string | null;
  amenities?: number[]; images?: (string | { image_url?: string })[];
};

export type SiteListing = {
  id: number; name: string; state_id: number; city_id: number; area_id: number; address?: string | null; description?: string | null;
  state_name?: string | null; city_name?: string | null; area_name?: string | null; map_link?: string | null;
  total_wings?: number | null; total_units?: number | null; site_status?: number | null; construction_status?: number | null;
  land_area?: string | null; launch_date?: string | null; possession_date?: string | null; rera_no?: string | null; status?: number | null;
};

const apiBase = (import.meta.env["VITE_API_URL"] || "").replace(/\/+$/g, "");
export const typeName = (v: number) => ({ 1: "Sell", 2: "Rent", 3: "PG", 4: "Other" } as Record<number, string>)[Number(v)] || "—";
export const categoryName = (v: number) => ({ 1: "Residential", 2: "Commercial", 3: "Mixed use", 4: "Other" } as Record<number, string>)[Number(v)] || "—";
export const statusName = (v: number) => ({ 1: "Available", 2: "Sold", 3: "Under Contract" } as Record<number, string>)[Number(v)] || "—";
const furnishName = (v: number | null) => v ? ({ 1: "Unfurnished", 2: "Semi", 3: "Full" } as Record<number, string>)[Number(v)] || "—" : "—";
const yesNo = (v: number | null | undefined) => v === null || v === undefined ? "—" : Number(v) === 1 ? "Yes" : "No";
const place = (r: { area_name?: string | null; city_name?: string | null; state_name?: string | null }) => [r.area_name, r.city_name, r.state_name].filter(Boolean).join(", ") || "—";
const details = (r: Listing) => [r.bhk ? `${r.bhk} BHK` : "", r.carpet_area ? `${r.carpet_area} sq ft` : ""].filter(Boolean).join(" · ") || "—";
const imageUrl = (img: string | { image_url?: string }) => typeof img === "string" ? img : img.image_url || "";

/** Apply the PropertyListFilters values to a property list */
export function applyPropertyFilter(rows: Listing[], f: PropertyFilter, search = "") {
  const q = search.trim().toLowerCase();
  return rows.filter(r => (!q || `${r.company_name || ""} ${r.area_name || ""} ${r.city_name || ""} ${r.created_by_name || ""} ${r.title || ""} ${r.owner_name || ""}`.toLowerCase().includes(q))
    && (!f.state || String(r.state_id) === f.state) && (!f.city || String(r.city_id) === f.city) && (!f.area || String(r.area_id) === f.area)
    && (!f.bhk || String(r.bhk) === f.bhk) && (!f.min || Number(r.price) >= Number(f.min)) && (!f.max || Number(r.price) <= Number(f.max))
    && (!f.type || String(r.listing_type) === f.type) && (!f.category || String(r.category) === f.category)
    && (!f.furnishing || String(r.furnishing) === f.furnishing) && (!f.status || String(r.property_status) === f.status));
}

/** Sites only match the location part of the filter */
export function applySiteFilter(rows: SiteListing[], f: PropertyFilter, search = "") {
  const q = search.trim().toLowerCase();
  return rows.filter(s => (s.status == null || Number(s.status) === 1)
    && (!q || `${s.name} ${s.area_name || ""} ${s.city_name || ""}`.toLowerCase().includes(q))
    && (!f.state || String(s.state_id) === f.state) && (!f.city || String(s.city_id) === f.city) && (!f.area || String(s.area_id) === f.area));
}

function useAmenityNames() {
  const [names, setNames] = useState<Record<string, string>>({});
  useEffect(() => {
    let active = true;
    void fetch(`${apiBase}/amenity.php`, { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ type: 3 }) })
      .then(r => r.json()).then(result => { if (active && Array.isArray(result?.data)) setNames(Object.fromEntries(result.data.map((x: { id: number; name: string }) => [String(x.id), x.name]))); })
      .catch(() => {});
    return () => { active = false; };
  }, []);
  return names;
}

const eyeButton = (onClick: () => void, label: string) => <Button type="button" size="icon" variant="ghost" aria-label={label} onClick={onClick}><Eye className="h-4 w-4" /></Button>;

type PropertyTableProps = {
  rows: Listing[];
  companyId: number;
  /** Show the company column (All Properties) */
  showCompany?: boolean;
  /** Pass to show a Select button */
  selected?: string;
  onSelect?: (id: string) => void;
  empty?: string;
};

export function PropertyTable({ rows, companyId, showCompany = true, selected, onSelect, empty = "No properties found." }: PropertyTableProps) {
  const [viewing, setViewing] = useState<Listing | null>(null);
  const mine = (r: Listing) => Number(r.company_id) === companyId;
  const tag = (r: Listing) => showCompany && mine(r) && <span className="ml-1.5 rounded bg-primary/10 px-1.5 py-0.5 text-[10px] font-medium text-primary">Your company</span>;
  const owner = (r: Listing) => mine(r) ? <>{r.owner_name || "—"}{r.owner_mobile && <span className="block text-xs text-muted-foreground">{r.owner_mobile}</span>}</> : <span className="text-xs text-muted-foreground">Hidden</span>;
  const select = (r: Listing) => onSelect && <Button type="button" size="sm" variant={selected === String(r.id) ? "default" : "outline"} onClick={() => onSelect(selected === String(r.id) ? "" : String(r.id))}>{selected === String(r.id) ? "Selected" : "Select"}</Button>;
  const heads = ["Property", ...(showCompany ? ["Company"] : []), "Location", "Type", "Category", "Details", "Price", "Status", "Owner", "Added by", ""];

  if (!rows.length) return <p className="p-6 text-center text-sm text-muted-foreground">{empty}</p>;
  return <>
    {/* Mobile cards */}
    <div className="grid gap-3 p-3 md:hidden">{rows.map(r => <article key={r.id} className={`space-y-1.5 rounded-lg border p-4 ${selected === String(r.id) ? "border-primary bg-primary/5" : ""}`}>
      <div className="flex items-start justify-between gap-2"><div><h3 className="font-semibold">{r.title || "Property"}</h3>{showCompany && <p className="text-sm">{r.company_name}{tag(r)}</p>}</div><div className="flex items-center gap-1">{eyeButton(() => setViewing(r), "View property details")}{select(r)}</div></div>
      <p className="text-sm text-muted-foreground">{place(r)}</p>
      <p className="text-sm">{typeName(r.listing_type)} · {categoryName(r.category)} · {details(r)}</p>
      <p className="text-sm">Price: {r.price || "—"} · {statusName(r.property_status)}</p>
      {mine(r) && <p className="text-sm">Owner: {r.owner_name || "—"}{r.owner_mobile ? ` · ${r.owner_mobile}` : ""}</p>}
      <p className="text-xs text-muted-foreground">Added by {r.created_by_name || "—"}{r.created_by_mobile ? ` · ${r.created_by_mobile}` : ""}</p>
    </article>)}</div>

    {/* Desktop table */}
    <div className="hidden overflow-x-auto md:block"><table className="w-full min-w-[1000px] text-left text-sm">
      <thead className="sticky top-0 bg-muted text-xs uppercase text-muted-foreground"><tr>{heads.map((x, i) => <th className="whitespace-nowrap p-3" key={x || i}>{x}</th>)}</tr></thead>
      <tbody className="divide-y">{rows.map(r => <tr key={r.id} className={selected === String(r.id) ? "bg-primary/5" : "hover:bg-muted/40"}>
        <td className="p-3 font-medium">{r.title || "Property"}</td>
        {showCompany && <td className="p-3">{r.company_name || "—"}{tag(r)}</td>}
        <td className="p-3">{place(r)}</td>
        <td className="p-3">{typeName(r.listing_type)}</td>
        <td className="p-3">{categoryName(r.category)}</td>
        <td className="p-3">{details(r)}</td>
        <td className="p-3">{r.price || "—"}</td>
        <td className="p-3">{statusName(r.property_status)}</td>
        <td className="p-3">{owner(r)}</td>
        <td className="p-3">{r.created_by_name || "—"}{r.created_by_mobile && <span className="block text-xs text-muted-foreground">{r.created_by_mobile}</span>}</td>
        <td className="p-3"><div className="flex items-center gap-1">{eyeButton(() => setViewing(r), "View property details")}{select(r)}</div></td>
      </tr>)}</tbody>
    </table></div>
    <PropertyDetailsDialog property={viewing} mine={viewing ? mine(viewing) : false} onClose={() => setViewing(null)} />
  </>;
}

function PropertyDetailsDialog({ property: p, mine, onClose }: { property: Listing | null; mine: boolean; onClose: () => void }) {
  const amenityNames = useAmenityNames();
  return <Dialog open={p !== null} onOpenChange={open => { if (!open) onClose(); }}>
    <DialogContent className="max-h-[90vh] overflow-y-auto sm:max-w-2xl">
      {p && <>
        <DialogHeader>
          <DialogTitle>{p.title || "Property"}</DialogTitle>
          <DialogDescription>{[p.company_name, place(p)].filter(Boolean).join(" · ")}</DialogDescription>
        </DialogHeader>
        {!!p.images?.length && <div className="flex gap-2 overflow-x-auto pb-1">{p.images.map(imageUrl).filter(Boolean).map(src => <img key={src} src={src} alt="" className="h-28 w-40 shrink-0 rounded-md border object-cover" />)}</div>}
        <DetailGroup title="Basic">
          <Detail label="Type" value={typeName(p.listing_type)} />
          <Detail label="Category" value={categoryName(p.category)} />
          <Detail label="Status" value={statusName(p.property_status)} />
          <Detail label="Furnishing" value={furnishName(p.furnishing)} />
          <Detail label="BHK" value={p.bhk} />
          <Detail label="Bathrooms" value={p.bathrooms} />
          <Detail label="Balconies" value={p.balconies} />
          <Detail label="Facing" value={p.facing} />
          <Detail label="Carpet area" value={p.carpet_area && `${p.carpet_area} sq ft`} />
          <Detail label="Built-up area" value={p.builtup_area && `${p.builtup_area} sq ft`} />
          <Detail label="Floor" value={p.floor_no != null ? `${p.floor_no}${p.total_floors ? ` of ${p.total_floors}` : ""}` : null} />
          <Detail label="Property age" value={p.property_age_years != null ? `${p.property_age_years} years` : null} />
        </DetailGroup>
        <DetailGroup title="Price">
          <Detail label="Price" value={p.price} />
          <Detail label="Negotiable" value={yesNo(p.price_negotiable)} />
          <Detail label="Deposit" value={p.deposit} />
          <Detail label="Maintenance" value={p.maintenance} />
          <Detail label="Loan available" value={yesNo(p.loan_available)} />
          <Detail label="Available from" value={p.available_from} />
          <Detail label="Lease (months)" value={p.lease_months} />
        </DetailGroup>
        <DetailGroup title="Location">
          <Detail label="State" value={p.state_name} />
          <Detail label="City" value={p.city_name} />
          <Detail label="Area" value={p.area_name} />
          {mine && <>
            <Detail label="Society" value={p.society_name} />
            <Detail label="Landmark" value={p.landmark} />
            <Detail label="Address" value={p.address} wide />
          </>}
        </DetailGroup>
        {mine && <DetailGroup title="Owner">
          <Detail label="Name" value={p.owner_name} />
          <Detail label="Mobile" value={p.owner_mobile} />
          <Detail label="WhatsApp" value={p.owner_alt_mobile} />
        </DetailGroup>}
        <DetailGroup title="Added by">
          <Detail label="Employee" value={p.created_by_name} />
          <Detail label="Mobile" value={p.created_by_mobile} />
          <Detail label="Added on" value={p.created_at?.slice(0, 10)} />
        </DetailGroup>
        {!!p.amenities?.length && <DetailGroup title="Amenities"><p className="col-span-full text-sm">{p.amenities.map(id => amenityNames[String(id)] || `#${id}`).join(", ")}</p></DetailGroup>}
        {p.description && <DetailGroup title="Description"><p className="col-span-full whitespace-pre-line text-sm">{p.description}</p></DetailGroup>}
        {!mine && <p className="rounded-md bg-muted px-3 py-2 text-xs text-muted-foreground">Owner name, number and address are hidden for other companies' listings.</p>}
      </>}
    </DialogContent>
  </Dialog>;
}

export function SiteTable({ rows, empty = "No sites found." }: { rows: SiteListing[]; empty?: string }) {
  const [viewing, setViewing] = useState<SiteListing | null>(null);
  if (!rows.length) return <p className="p-6 text-center text-sm text-muted-foreground">{empty}</p>;
  return <>
    <div className="grid gap-3 p-3 md:hidden">{rows.map(s => <article key={s.id} className="space-y-1.5 rounded-lg border p-4">
      <div className="flex items-start justify-between gap-2"><h3 className="font-semibold">{s.name}</h3>{eyeButton(() => setViewing(s), "View site details")}</div>
      <p className="text-sm text-muted-foreground">{place(s)}</p>
      <p className="text-sm">{s.total_wings ?? 0} wings · {s.total_units ?? 0} units{s.land_area ? ` · ${s.land_area}` : ""}</p>
    </article>)}</div>
    <div className="hidden overflow-x-auto md:block"><table className="w-full min-w-[760px] text-left text-sm">
      <thead className="sticky top-0 bg-muted text-xs uppercase text-muted-foreground"><tr>{["Site", "Location", "Wings", "Units", "Land area", "RERA", "Possession", ""].map((x, i) => <th className="whitespace-nowrap p-3" key={x || i}>{x}</th>)}</tr></thead>
      <tbody className="divide-y">{rows.map(s => <tr key={s.id} className="hover:bg-muted/40">
        <td className="p-3 font-medium">{s.name}</td>
        <td className="p-3">{place(s)}</td>
        <td className="p-3">{s.total_wings ?? "—"}</td>
        <td className="p-3">{s.total_units ?? "—"}</td>
        <td className="p-3">{s.land_area || "—"}</td>
        <td className="p-3">{s.rera_no || "—"}</td>
        <td className="p-3">{s.possession_date || "—"}</td>
        <td className="p-3">{eyeButton(() => setViewing(s), "View site details")}</td>
      </tr>)}</tbody>
    </table></div>
    <Dialog open={viewing !== null} onOpenChange={open => { if (!open) setViewing(null); }}>
      <DialogContent className="max-h-[90vh] overflow-y-auto sm:max-w-2xl">
        {viewing && <>
          <DialogHeader><DialogTitle>{viewing.name}</DialogTitle><DialogDescription>{place(viewing)}</DialogDescription></DialogHeader>
          <DetailGroup title="Site">
            <Detail label="Wings" value={viewing.total_wings} />
            <Detail label="Units" value={viewing.total_units} />
            <Detail label="Land area" value={viewing.land_area} />
            <Detail label="RERA no." value={viewing.rera_no} />
            <Detail label="Launch date" value={viewing.launch_date} />
            <Detail label="Possession" value={viewing.possession_date} />
          </DetailGroup>
          <DetailGroup title="Location">
            <Detail label="State" value={viewing.state_name} />
            <Detail label="City" value={viewing.city_name} />
            <Detail label="Area" value={viewing.area_name} />
            <Detail label="Address" value={viewing.address} wide />
            {viewing.map_link && <Detail label="Map" value={<a href={viewing.map_link} target="_blank" rel="noreferrer" className="text-primary underline">Open map</a>} wide />}
          </DetailGroup>
          {viewing.description && <DetailGroup title="Description"><p className="col-span-full whitespace-pre-line text-sm">{viewing.description}</p></DetailGroup>}
        </>}
      </DialogContent>
    </Dialog>
  </>;
}

function DetailGroup({ title, children }: { title: string; children: ReactNode }) {
  return <section className="space-y-2"><h3 className="text-xs font-semibold uppercase tracking-wide text-muted-foreground">{title}</h3><dl className="grid grid-cols-2 gap-x-4 gap-y-2 rounded-lg border p-3 sm:grid-cols-3">{children}</dl></section>;
}

function Detail({ label, value, wide }: { label: string; value: ReactNode; wide?: boolean }) {
  return <div className={wide ? "col-span-full" : ""}><dt className="text-xs text-muted-foreground">{label}</dt><dd className="text-sm font-medium">{value === null || value === undefined || value === "" ? "—" : value}</dd></div>;
}
