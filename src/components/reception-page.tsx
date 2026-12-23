import { displayDate } from "@/lib/display-date";
import { CopyMobileButton } from "@/components/ui/copy-mobile-button";
import { useCallback, useEffect, useMemo, useRef, useState, type FormEvent } from "react";
import { useNavigate, useRouterState } from "@tanstack/react-router";
import { Building2, Clock3, MapPin, Plus, UserRound, Users } from "lucide-react";
import { toast } from "sonner";
import { useEmployeeSession } from "@/components/trackdesk-app";
import { Button } from "@/components/ui/button";

import { Input } from "@/components/ui/input";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";
import { locationApi, type AreaRecord, type CityRecord, type StateRecord } from "@/lib/location-api";

type Site = { id: number; name: string; state_id: number; city_id: number; area_id: number; address?: string };
type Visitor = { state_id?:number; city_id?:number; area_id?:number; id: number; customer_id: number; token_number: string; token_date: string; name: string; mobile: string; whatsapp_number?: string; email?: string; address?: string; pincode?: string; budget_min?: string; budget_max?: string; visit_at: string; guided_at?: string | null; status: number; site_name: string; visited_site_id: number; state_name?: string; city_name?: string; area_name?: string };
type FormData = { site_id: string; name: string; mobile: string; whatsapp_number: string; email: string; address: string; pincode: string; state_id: string; city_id: string; area_id: string; budget_min: string; budget_max: string };
const blankForm: FormData = { site_id: "", name: "", mobile: "", whatsapp_number: "", email: "", address: "", pincode: "", state_id: "", city_id: "", area_id: "", budget_min: "", budget_max: "" };
const apiBase = (import.meta.env["VITE_API_URL"] || "").replace(/\/+$/, "");
const localDateKey = (date = new Date()) => `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, "0")}-${String(date.getDate()).padStart(2, "0")}`;

export function ReceptionPage() {
  const employee = useEmployeeSession();
  const companyId = Number(employee?.["company_id"] ?? 0), employeeId = Number(employee?.["id"] ?? 0);
  const navigate = useNavigate();
  const [visitors, setVisitors] = useState<Visitor[]>([]), [sites, setSites] = useState<Site[]>([]), [states, setStates] = useState<StateRecord[]>([]), [cities, setCities] = useState<CityRecord[]>([]), [areas, setAreas] = useState<AreaRecord[]>([]);
  const [loading, setLoading] = useState(true), [saving, setSaving] = useState(false), [busyGuide, setBusyGuide] = useState<number | null>(null), [now, setNow] = useState(Date.now()), [form, setForm] = useState<FormData>(blankForm);
  const [fromDate,setFromDate]=useState(localDateKey()),[toDate,setToDate]=useState(localDateKey());
  const filteredVisitors=visitors.filter(v=>v.token_date>=fromDate&&v.token_date<=toDate);
  const open=useRouterState({select:s=>new URLSearchParams(s.location.searchStr).get("view")==="add"});
  const setOpen=(value:boolean)=>{void navigate({to:"/reception",search:value?{view:"add"}:{}});};
  const request = useCallback(async (payload: Record<string, unknown>) => {
    const response = await fetch(`${apiBase}/reception.php`, { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ ...payload, company_id: companyId, employee_id: employeeId }) });
    const result = await response.json().catch(() => null);
    if (!response.ok || !result || result.status !== "success") throw new Error(result?.message || `Reception request failed (${response.status})`);
    return result.data;
  }, [companyId, employeeId]);
  const load = useCallback(async () => {
    if (!companyId || !employeeId) return;
    setLoading(true);
    try {
      const [rows, siteResponse] = await Promise.all([request({ type: 3 }), fetch(`${apiBase}/site.php`, { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify({ type: 3, company_id: companyId }) })]);
      const siteJson = await siteResponse.json().catch(() => null);
      if (!siteResponse.ok || siteJson?.status !== "success") throw new Error(siteJson?.message || "Unable to load sites");
      setVisitors(Array.isArray(rows) ? rows : []); setSites((siteJson.data || []).filter((site: Site & { status: number }) => Number(site.status) === 1));
    } catch (error) { toast.error(error instanceof Error ? error.message : "Unable to load Reception"); }
    finally { setLoading(false); }
  }, [companyId, employeeId, request]);
  useEffect(() => { void load(); void locationApi.listStates().then(setStates).catch(error => toast.error(error instanceof Error ? error.message : "Unable to load states")); }, [load]);
  useEffect(() => { const timer = window.setInterval(() => setNow(Date.now()), 1000); return () => window.clearInterval(timer); }, []);
  useEffect(() => { const stateId = Number(form.state_id); if (!stateId) { setCities([]); return; } void locationApi.listCities(stateId).then(setCities).catch(error => toast.error(error instanceof Error ? error.message : "Unable to load cities")); }, [form.state_id]);
  useEffect(() => { const stateId = Number(form.state_id), cityId = Number(form.city_id); if (!stateId || !cityId) { setAreas([]); return; } void locationApi.listAreas({ state_id: stateId, city_id: cityId }).then(setAreas).catch(error => toast.error(error instanceof Error ? error.message : "Unable to load areas")); }, [form.state_id, form.city_id]);
  useEffect(()=>{if(states.length===1&&states[0])setForm(f=>f.state_id?f:{...f,state_id:String(states[0]!.id)});},[states]);
  useEffect(()=>{if(cities.length===1&&cities[0])setForm(f=>f.city_id?f:{...f,city_id:String(cities[0]!.id)});},[cities]);
  useEffect(()=>{if(areas.length===1&&areas[0])setForm(f=>f.area_id?f:{...f,area_id:String(areas[0]!.id),pincode:f.pincode||areas[0]!.pincode||""});},[areas]);
  const [lookup,setLookup]=useState<"idle"|"loading"|"found"|"missing"|"error">("idle");
  const matchedMobile=useRef("");
  useEffect(()=>{
    const mobile=form.mobile.replace(/[^0-9]/g,"");
    if(matchedMobile.current&&matchedMobile.current!==mobile){
      matchedMobile.current="";
      setForm(current=>({...current,name:"",email:"",address:"",budget_min:"",budget_max:""}));
    }
    if(!open||mobile.length!==10||!companyId||!apiBase){setLookup("idle");return;}
    let active=true;
    const timer=window.setTimeout(async()=>{
      setLookup("loading");
      try{
        const response=await fetch(`${apiBase}/customer.php`,{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify({type:5,company_id:companyId,mobile})});
        const result=await response.json() as {status:string;message?:string;data?:{name:string;mobile:string;email:string|null;alt_mobile:string|null;state_id:number|null;city_id:number|null;area_id:number|null;address:string|null;budget_min:string|null;budget_max:string|null}|null};
        if(!response.ok||result.status!=="success")throw Error(result.message||"Customer lookup failed");
        if(!active)return;
        const customer=result.data;
        if(customer)matchedMobile.current=mobile;
        setLookup(customer?"found":"missing");
        if(customer)setForm(current=>({...current,
          name:customer.name||current.name,
          email:customer.email||current.email,
          whatsapp_number:current.whatsapp_number,
          state_id:customer.state_id?String(customer.state_id):current.state_id,
          city_id:customer.city_id?String(customer.city_id):current.city_id,
          area_id:customer.area_id?String(customer.area_id):current.area_id,
          address:customer.address||current.address,
          budget_min:customer.budget_min||current.budget_min,
          budget_max:customer.budget_max||current.budget_max
        }));
      }catch{if(active)setLookup("error");}
    },350);
    return()=>{active=false;window.clearTimeout(timer);};
  },[open,form.mobile,companyId]);
  const selectedSite = sites.find(site => String(site.id) === form.site_id);
  const today = new Date().toLocaleDateString();
  const waitingCount = useMemo(() => filteredVisitors.filter(visitor => Number(visitor.status) === 1).length, [filteredVisitors]);
  const setField = (field: keyof FormData, value: string) => setForm(current => ({ ...current, [field]: value }));
  const selectSite = (id: string) => { const site = sites.find(item => String(item.id) === id); setForm(current => ({ ...current, site_id: id, state_id: site ? String(site.state_id) : "", city_id: site ? String(site.city_id) : "", area_id: site ? String(site.area_id) : "" })); };
  const elapsed = (visitor: Visitor) => {
    const stamp=(v:string)=>new Date(v.replace(" ","T")+(/[zZ]|[+-]\d\d:\d\d$/.test(v)?"":"+05:30")).getTime();
    const start = stamp(String(visitor.visit_at));
    const end = visitor.guided_at ? stamp(String(visitor.guided_at)) : now;
    const seconds = Math.max(0, Math.floor((end - start) / 1000));
    return `${String(Math.floor(seconds / 3600)).padStart(2, "0")}:${String(Math.floor(seconds / 60) % 60).padStart(2, "0")}:${String(seconds % 60).padStart(2, "0")}`;
  };
  const saveVisitor = async (event: FormEvent<HTMLFormElement>) => {
    event.preventDefault(); setSaving(true);
    try {
      await request({ type: 1, ...form, site_id: Number(form.site_id), state_id: Number(form.state_id), city_id: Number(form.city_id), area_id: Number(form.area_id) });
      toast.success("Visitor registered and token generated"); setOpen(false); setForm(blankForm); await load();
    } catch (error) { toast.error(error instanceof Error ? error.message : "Unable to register visitor"); }
    finally { setSaving(false); }
  };
  const guideVisitor = async (visitor: Visitor) => {
    if (!window.confirm(`Are you sure you are going to show ${visitor.site_name} to ${visitor.name}?`)) return;
    setBusyGuide(visitor.id);
    try { await request({ type: 2, id: visitor.id });
      sessionStorage.setItem("brokerhub_guided_visitor",JSON.stringify({visitor,companyId,employeeId}));
      await load(); toast.success("Visitor marked as guided"); await navigate({ to: "/projects/$id", params: { id: String(visitor.visited_site_id) } }); }
    catch (error) { toast.error(error instanceof Error ? error.message : "Unable to guide visitor"); }
    finally { setBusyGuide(null); }
  };
  const fieldClass = "grid gap-1.5 text-sm font-medium text-foreground";
  return <div className="space-y-5"><div hidden={open}>
    <div className="flex flex-wrap items-center justify-between gap-3"><div><h1 className="text-xl font-semibold tracking-tight">Reception</h1><p className="mt-1 text-sm text-muted-foreground">Register visitors, issue today’s token and guide them through a site.</p></div><Button onClick={() => setOpen(true)}><Plus className="mr-2 size-4" />Add visitor</Button></div>
    <div className="grid gap-3 sm:grid-cols-3"><div className="rounded-xl border bg-card p-4"><div className="flex items-center gap-2 text-sm text-muted-foreground"><Users className="size-4" />Today’s visitors</div><p className="mt-2 text-2xl font-semibold">{visitors.filter(v => v.token_date === localDateKey()).length}</p></div><div className="rounded-xl border bg-card p-4"><div className="flex items-center gap-2 text-sm text-muted-foreground"><Clock3 className="size-4" />Waiting to be guided</div><p className="mt-2 text-2xl font-semibold">{waitingCount}</p></div><div className="rounded-xl border bg-card p-4"><div className="flex items-center gap-2 text-sm text-muted-foreground"><MapPin className="size-4" />Reception date</div><p className="mt-2 text-lg font-semibold">{today}</p></div></div>
    <div className="flex flex-wrap gap-3 rounded-xl border bg-card p-4">
      <label className="grid gap-1 text-sm">From date<Input type="date" value={fromDate} max={toDate} onChange={e=>setFromDate(e.target.value)}/></label>
      <label className="grid gap-1 text-sm">To date<Input type="date" value={toDate} min={fromDate} onChange={e=>setToDate(e.target.value)}/></label>
    </div>
    <section className="overflow-hidden rounded-xl border bg-card shadow-sm"><div className="flex flex-wrap items-center justify-between gap-3 border-b p-4"><div><h2 className="font-semibold">Visitor token list</h2><p className="mt-0.5 text-xs text-muted-foreground">Daily tokens restart at 001. Waiting timers stop when guided.</p></div><Button variant="outline" onClick={() => void load()} disabled={loading}>{loading ? "Loading…" : "Refresh"}</Button></div>
      {loading ? <div className="p-8 text-center text-sm text-muted-foreground">Loading visitors…</div> : filteredVisitors.length === 0 ? <div className="p-10 text-center"><UserRound className="mx-auto size-8 text-muted-foreground" /><p className="mt-3 font-medium">No visitors registered yet</p><p className="mt-1 text-sm text-muted-foreground">Add a visitor to create the first token for today.</p><Button className="mt-4" onClick={() => setOpen(true)}><Plus className="mr-2 size-4" />Add visitor</Button></div> : <>
        <div className="hidden overflow-x-auto md:block"><table className="w-full min-w-[960px] text-left text-sm"><thead className="bg-muted/70 text-xs uppercase text-muted-foreground"><tr>{["Token", "Visitor", "Site", "Location", "Budget", "Waiting time", "Action"].map(label => <th key={label} className="px-4 py-3 font-medium">{label}</th>)}</tr></thead><tbody className="divide-y">{filteredVisitors.map(visitor => <tr key={visitor.id} className="align-middle"><td className="px-4 py-4"><span className="rounded-lg bg-primary/10 px-3 py-1.5 font-bold text-primary">{visitor.token_number}</span><p className="mt-1 text-[11px] text-muted-foreground">{displayDate(visitor.token_date)}</p></td><td className="px-4 py-4"><p className="font-medium">{visitor.name}</p><p className="text-xs text-muted-foreground">{visitor.mobile}{visitor.whatsapp_number ? ` · WA ${visitor.whatsapp_number}` : ""}</p></td><td className="px-4 py-4">{visitor.site_name}</td><td className="px-4 py-4 text-xs text-muted-foreground">{[visitor.area_name, visitor.city_name, visitor.state_name].filter(Boolean).join(", ")}</td><td className="px-4 py-4">{visitor.budget_min || visitor.budget_max ? `₹${visitor.budget_min || "0"} – ₹${visitor.budget_max || "Any"}` : "—"}</td><td className="px-4 py-4"><span className={Number(visitor.status) === 1 ? "font-mono font-semibold text-amber-700" : "font-mono text-muted-foreground"}>{elapsed(visitor)}</span><p className="mt-1 text-[11px] text-muted-foreground">{Number(visitor.status) === 1 ? "Waiting" : "Guided"}</p></td><td className="px-4 py-4">{Number(visitor.status) === 1 ? <Button size="sm" onClick={() => void guideVisitor(visitor)} disabled={busyGuide === visitor.id}><Building2 className="mr-1.5 size-4" />{busyGuide === visitor.id ? "Opening…" : "Guide visitor"}</Button> : <Button size="sm" variant="outline" onClick={() => void guideVisitor(visitor)} disabled={busyGuide === visitor.id}>Open project</Button>}</td></tr>)}</tbody></table></div>
        <div className="divide-y md:hidden">{filteredVisitors.map(visitor => <article key={visitor.id} className="space-y-3 p-4"><div className="flex items-start gap-3"><span className="rounded-lg bg-primary/10 px-3 py-2 font-bold text-primary">{visitor.token_number}</span><div className="min-w-0 flex-1"><p className="truncate font-semibold">{visitor.name}</p><p className="text-xs text-muted-foreground">{visitor.mobile}{visitor.whatsapp_number ? ` · WA ${visitor.whatsapp_number}` : ""}</p></div><span className="rounded-full bg-muted px-2 py-1 text-xs">{Number(visitor.status) === 1 ? "Waiting" : "Guided"}</span></div><p className="text-sm"><Building2 className="mr-1.5 inline size-4 text-muted-foreground" />{visitor.site_name}</p><p className="text-xs text-muted-foreground">{[visitor.area_name, visitor.city_name, visitor.state_name].filter(Boolean).join(", ")}{visitor.pincode ? ` · ${visitor.pincode}` : ""}</p><div className="flex items-center justify-between border-t pt-3"><span className="flex items-center gap-1.5 font-mono text-sm"><Clock3 className="size-4 text-muted-foreground" />{elapsed(visitor)}</span>{<Button size="sm" onClick={() => void guideVisitor(visitor)} disabled={busyGuide === visitor.id}>{busyGuide === visitor.id ? "Opening…" : Number(visitor.status) === 1 ? "Guide visitor" : "Open project"}</Button>}</div></article>)}</div>
      </>}
    </section>
    </div>{open&&<section className="rounded-xl border bg-card p-5"><h1 className="text-xl font-semibold">Register a visitor</h1><p className="mb-4 text-sm text-muted-foreground">Save the visitor and issue a daily reception token.</p><form onSubmit={event => void saveVisitor(event)} className="space-y-4"><div className="grid gap-3 sm:grid-cols-2">
      <label className={fieldClass}>Site <Select value={form.site_id} onValueChange={selectSite}><SelectTrigger><SelectValue placeholder="Select site" /></SelectTrigger><SelectContent>{sites.map(site => <SelectItem key={site.id} value={String(site.id)}>{site.name}</SelectItem>)}</SelectContent></Select></label>
      <label className={fieldClass}>Mobile number <Input inputMode="numeric" value={form.mobile} onChange={e => setField("mobile", e.target.value.replace(/\D/g, "").slice(0, 10))} required minLength={10} maxLength={10} placeholder="10 digit mobile" /></label>
      <label className={fieldClass}>Visitor name <Input value={form.name} onChange={e => setField("name", e.target.value)} required maxLength={150} placeholder="Full name" /></label>
      <div><label className={fieldClass}>WhatsApp number <Input inputMode="numeric" value={form.whatsapp_number} onChange={e => setField("whatsapp_number", e.target.value.replace(/\D/g, "").slice(0, 10))} maxLength={10} placeholder="Optional" /></label><CopyMobileButton mobile={form.mobile} onCopy={v=>setField("whatsapp_number",v)}/></div>
      <label className={fieldClass}>Email <Input type="email" value={form.email} onChange={e => setField("email", e.target.value)} placeholder="Optional" /></label>
      <label className={fieldClass}>Pincode <Input inputMode="numeric" value={form.pincode} onChange={e => setField("pincode", e.target.value.replace(/\D/g, "").slice(0, 6))} maxLength={6} placeholder="6 digit pincode" /></label>
      <label className={fieldClass}>State <Select value={form.state_id} onValueChange={value => setForm(current => ({ ...current, state_id: value, city_id: "", area_id: "" }))}><SelectTrigger><SelectValue placeholder="Select state" /></SelectTrigger><SelectContent>{states.map(item => <SelectItem key={item.id} value={String(item.id)}>{item.name}</SelectItem>)}</SelectContent></Select></label>
      <label className={fieldClass}>City <Select value={form.city_id} onValueChange={value => setForm(current => ({ ...current, city_id: value, area_id: "" }))} disabled={!form.state_id}><SelectTrigger><SelectValue placeholder="Select city" /></SelectTrigger><SelectContent>{cities.map(item => <SelectItem key={item.id} value={String(item.id)}>{item.name}</SelectItem>)}</SelectContent></Select></label>
      <label className={fieldClass}>Area <Select value={form.area_id} onValueChange={value => { const item = areas.find(area => String(area.id) === value); setForm(current => ({ ...current, area_id: value, pincode: current.pincode || item?.pincode || "" })); }} disabled={!form.city_id}><SelectTrigger><SelectValue placeholder="Select area" /></SelectTrigger><SelectContent>{areas.map(item => <SelectItem key={item.id} value={String(item.id)}>{item.name}</SelectItem>)}</SelectContent></Select></label>
      <label className={`${fieldClass} sm:col-span-2`}>Address <Input value={form.address} onChange={e => setField("address", e.target.value)} placeholder="Street, building or landmark" /></label>
      <label className={fieldClass}>Minimum budget <Input inputMode="decimal" value={form.budget_min} onChange={e => setField("budget_min", e.target.value.replace(/[^\d.]/g, ""))} placeholder="₹ Minimum" /></label>
      <label className={fieldClass}>Maximum budget <Input inputMode="decimal" value={form.budget_max} onChange={e => setField("budget_max", e.target.value.replace(/[^\d.]/g, ""))} placeholder="₹ Maximum" /></label>
    </div>
    {lookup!=="idle"&&<p role="status" className="mt-3 text-sm text-muted-foreground">{{loading:"Checking customer…",found:"Existing customer found. Details filled in.",missing:"No matching customer. Enter the visitor details.",error:"Customer lookup failed. You can enter details manually."}[lookup]}</p>}
    <div className="mt-4 flex justify-end gap-2"><Button type="button" variant="outline" onClick={() => {setForm(blankForm);setOpen(false);}}>Cancel</Button><Button type="submit" disabled={saving || !selectedSite}>{saving ? "Saving…" : "Save visitor & issue token"}</Button></div></form></section>}
  </div>;
}
