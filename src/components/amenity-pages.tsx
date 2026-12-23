import { useEffect, useMemo, useState, type FormEvent } from "react";
import { Link, Outlet, useNavigate, useParams, useRouterState } from "@tanstack/react-router";
import { ImagePlus, Pencil, Plus, Search, Trash2 } from "lucide-react";
import { toast } from "sonner";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Switch } from "@/components/ui/switch";
import { ExportButton } from "@/components/ui/export-button";
import { FullScreenLoader } from "@/components/ui/full-screen-loader";

type Amenity = { id: number; name: string; icon: string | null; icon_url?: string | null; status: number; is_deleted?: number };
const base = (import.meta.env["VITE_API_URL"] || "").replace(/\/+$/, "");
const imageUrl = (row: Pick<Amenity, "icon_url">) => row.icon_url || "";

async function request(data: Record<string, unknown>, image?: File): Promise<any> {
  if (!base) throw new Error("VITE_API_URL is not configured");
  const form = new FormData();
  Object.entries(data).forEach(([key, value]) => form.append(key, String(value)));
  if (image) form.append("icon", image);
  let response: Response;
  try { response = await fetch(`${base}/amenity.php`, { method: "POST", body: form }); }
  catch { throw new Error("Could not connect to the amenities API"); }
  const raw = await response.text();
  let result: any;
  try { result = JSON.parse(raw); }
  catch { throw new Error(raw.replace(/<[^>]*>/g, " ").replace(/\s+/g, " ").trim().slice(0, 220) || "Amenities API returned invalid data"); }
  if (!response.ok || result.status !== "success") throw new Error(result.message || "Amenities request failed");
  return result.data;
}

export function AmenitiesPage() {
  const path = useRouterState({ select: state => state.location.pathname });
  const navigate = useNavigate();
  const [rows, setRows] = useState<Amenity[]>([]);
  const [query, setQuery] = useState("");
  const [applied, setApplied] = useState("");
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");
  const load = async () => {
    setLoading(true); setError("");
    try { setRows(await request({ type: 3, include_inactive: 1 }) || []); }
    catch (err) { setError(err instanceof Error ? err.message : "Unable to load amenities"); }
    finally { setLoading(false); }
  };
  useEffect(() => { if (path === "/amenities") void load(); }, [path]);
  const visible = useMemo(() => rows.filter(row => row.name.toLowerCase().includes(applied.toLowerCase())), [rows, applied]);
  const remove = async (row: Amenity) => {
    if (!window.confirm(`Delete “${row.name}”?`)) return;
    try { await request({ type: 4, id: row.id }); toast.success("Amenity deleted"); await load(); }
    catch (err) { toast.error(err instanceof Error ? err.message : "Unable to delete amenity"); }
  };
  if (path !== "/amenities") return <Outlet />;
  return <>{loading && <FullScreenLoader label="Loading amenities…" />}<header className="mb-6 flex flex-wrap items-end justify-between gap-3"><div><h1 className="text-2xl font-semibold">Amenities</h1><p className="mt-1 text-sm text-muted-foreground">Manage amenity names and icon images.</p></div><Button asChild><Link to="/amenities/new"><Plus className="mr-2 h-4 w-4"/>Add amenity</Link></Button></header><section className="rounded-xl border bg-card"><div className="flex flex-wrap items-center justify-between gap-3 border-b p-4"><span>{rows.length} amenities</span><div className="flex w-full max-w-xl flex-wrap gap-2"><div className="relative min-w-0 flex-1"><Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground"/><Input className="pl-9" placeholder="Search amenities" value={query} onChange={event=>setQuery(event.target.value)} onKeyDown={event=>{if(event.key==="Enter")setApplied(query.trim())}}/></div><Button variant="outline" onClick={()=>setApplied(query.trim())}><Search className="mr-2 h-4 w-4"/>Search</Button><ExportButton rows={visible as unknown as Record<string,unknown>[]} filename="amenities"/></div></div>{error&&<p className="p-4 text-sm text-destructive">{error}</p>}<div className="grid gap-3 p-3 md:hidden">{visible.map((row,index)=><article key={row.id} className="flex items-center gap-3 rounded-lg border bg-background p-4"><div className="grid h-12 w-12 shrink-0 place-items-center overflow-hidden rounded-md bg-muted">{row.icon?<img className="h-full w-full object-cover" src={imageUrl(row)} alt={`${row.name} icon`}/>:<ImagePlus className="h-5 w-5 text-muted-foreground"/>}</div><div className="min-w-0 flex-1"><h2 className="truncate font-semibold">{row.name}</h2><p className="text-xs text-muted-foreground">Sr. No. {index+1} · {row.status===1?"Active":"Inactive"}</p></div><Button asChild size="icon" variant="ghost" aria-label={`Edit ${row.name}`}><Link to="/amenities/$id/edit" params={{id:String(row.id)}}><Pencil className="h-4 w-4"/></Link></Button><Button size="icon" variant="ghost" aria-label={`Delete ${row.name}`} onClick={()=>void remove(row)}><Trash2 className="h-4 w-4"/></Button></article>)}</div><div className="hidden overflow-x-auto md:block"><table className="w-full min-w-[600px] text-left text-sm"><thead className="bg-muted text-xs uppercase text-muted-foreground"><tr>{["Sr. No.","Icon","Name","Status","Actions"].map(label=><th className="p-3" key={label}>{label}</th>)}</tr></thead><tbody className="divide-y">{visible.map((row,index)=><tr key={row.id}><td className="p-3">{index+1}</td><td className="p-3">{row.icon?<img className="h-10 w-10 rounded object-cover" src={imageUrl(row)} alt={`${row.name} icon`}/>:"—"}</td><td className="p-3 font-medium">{row.name}</td><td className="p-3">{row.status===1?"Active":"Inactive"}</td><td className="p-3"><Button asChild size="icon" variant="ghost" aria-label={`Edit ${row.name}`}><Link to="/amenities/$id/edit" params={{id:String(row.id)}}><Pencil className="h-4 w-4"/></Link></Button><Button size="icon" variant="ghost" aria-label={`Delete ${row.name}`} onClick={()=>void remove(row)}><Trash2 className="h-4 w-4"/></Button></td></tr>)}</tbody></table></div>{!visible.length&&!error&&<p className="p-10 text-center text-muted-foreground">No amenities found.</p>}</section></>;
}

export function AmenityFormPage() {
  const { id } = useParams({ strict: false }) as { id?: string };
  const edit = Boolean(id);
  const navigate = useNavigate();
  const [name, setName] = useState("");
  const [status, setStatus] = useState(true);
  const [iconName, setIconName] = useState<string | null>(null);
  const [file, setFile] = useState<File | null>(null);
  const [preview, setPreview] = useState("");
  const [error, setError] = useState("");
  const [busy, setBusy] = useState(false);
  useEffect(() => {
    if (!edit || !id) return;
    let alive = true;
    request({ type: 3, include_inactive: 1 }).then((rows: Amenity[]) => {
      const row = rows.find(item => item.id === Number(id));
      if (!row) throw new Error("Amenity not found");
      if (alive) { setName(row.name); setStatus(row.status === 1); setIconName(row.icon); setPreview(imageUrl(row)); }
    }).catch(err => { if (alive) setError(err instanceof Error ? err.message : "Unable to load amenity"); });
    return () => { alive = false; };
  }, [edit, id]);
  useEffect(() => { if (!file) return; const url = URL.createObjectURL(file); setPreview(url); return () => URL.revokeObjectURL(url); }, [file]);
  const submit = async (event: FormEvent) => {
    event.preventDefault(); setBusy(true); setError("");
    try {
      await request({ type: edit ? 2 : 1, ...(edit ? { id: Number(id) } : {}), name: name.trim(), status: status ? 1 : 2 }, file || undefined);
      toast.success(edit ? "Amenity updated" : "Amenity added"); await navigate({ to: "/amenities" });
    } catch (err) { setError(err instanceof Error ? err.message : "Unable to save amenity"); }
    finally { setBusy(false); }
  };
  return <><header className="mb-6"><h1 className="text-2xl font-semibold">{edit ? "Edit amenity" : "Add amenity"}</h1><p className="mt-1 text-sm text-muted-foreground">Save an amenity with its image icon.</p></header><form onSubmit={event=>void submit(event)} className="grid max-w-2xl gap-5 rounded-xl border bg-card p-5"><label className="grid gap-1.5 text-sm"><span>Name <span className="text-destructive">*</span></span><Input required maxLength={60} value={name} onChange={event=>setName(event.target.value)}/></label><label className="grid gap-1.5 text-sm"><span>Icon image {!edit&&<span className="text-destructive">*</span>}</span><Input type="file" accept="image/jpeg,image/png,image/webp" required={!edit&&!iconName} onChange={event=>{const selected=event.target.files?.[0]||null;if(selected&&selected.size>5*1024*1024){setError("Icon image must be 5 MB or smaller");event.currentTarget.value="";return;}setError("");setFile(selected)}}/><span className="text-xs text-muted-foreground">JPG, PNG, or WEBP, up to 5 MB.</span></label>{preview&&<img src={preview} alt="Amenity icon preview" className="h-24 w-24 rounded-lg border object-cover"/>}<label className="flex items-center gap-3 text-sm">Active<Switch checked={status} onCheckedChange={setStatus}/></label>{error&&<p className="text-sm text-destructive">{error}</p>}<div className="flex gap-2"><Button type="button" variant="outline" asChild><Link to="/amenities">Cancel</Link></Button><Button disabled={busy}>{busy?"Saving…":edit?"Update amenity":"Save amenity"}</Button></div></form></>;
}
