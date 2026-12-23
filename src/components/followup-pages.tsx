import { displayDate } from "@/lib/display-date";
import { lastMonthDate, todayDate } from "@/lib/date-defaults";
import { SmartNativeSelect } from "@/components/ui/smart-native-select";
import { useNavigate, useRouterState } from "@tanstack/react-router";
import { useCallback, useEffect, useMemo, useState, type FormEvent, type ReactNode } from "react";
import { Check, Download, Pencil, Plus, Search, Trash2 } from "lucide-react";
import { toast } from "sonner";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { FullScreenLoader } from "@/components/ui/full-screen-loader";
import { useEmployeeSession } from "@/components/trackdesk-app";
import { PropertyListFilters, type PropertyFilter } from "@/components/property-list-filters";
import { PropertyTable, SiteTable, applyPropertyFilter, applySiteFilter, type Listing, type SiteListing } from "@/components/property-browser";
import { locationApi, type AreaRecord, type CityRecord, type StateRecord } from "@/lib/location-api";

const base=(import.meta.env["VITE_API_URL"]||"").replace(/\/+$/,"");
type Reply<T>={status:"success"|"error";message?:string;data?:T;total?:number;can_add?:boolean;can_edit?:boolean;can_delete?:boolean;can_view_all?:boolean};
type Lead={source_name?:string|null;city_name?:string|null;area_name?:string|null;stage?:number;id:number;name:string;mobile:string;city_id:number;state_id:number|null;area_id:number|null;interest_type:number;budget_min:string;budget_max:string};
type Employee={id:number;full_name:string};
type Followup={id:number;lead_id:number;lead_name:string;mobile:string;followup_type:number;scheduled_at:string;assigned_to:number;assigned_name:string;property_id:number|null;property_title:string|null;property_price:string|null;bhk:number|null;carpet_area:string|null;listing_type:number|null;site_id:number|null;site_name:string|null;followup_status:number;outcome_note:string|null;remarks:string|null;city_name:string|null;area_name:string|null;completed_at:string|null};
type Property={description?:string|null;address?:string|null;society_name?:string|null;landmark?:string|null;floor_no?:number|null;total_floors?:number|null;bathrooms?:number|null;balconies?:number|null;builtup_area?:string|null;furnishing?:number|null;property_status?:number;deposit?:string|null;maintenance?:string|null;site_name?:string|null;state_name?:string|null;id:number;title:string;listing_type:number;category:number;price:string;bhk:number|null;carpet_area:string|null;state_id:number;city_id:number;area_id:number;city_name?:string;area_name?:string;site_id:number|null;status:number;is_deleted:number};
type Site={description?:string|null;project_type?:number;property_type?:number|null;construction_status?:number;land_area?:string|null;land_area_unit?:number|null;launch_date?:string|null;possession_date?:string|null;rera_no?:string|null;state_name?:string|null;city_name?:string|null;area_name?:string|null;map_link?:string|null;id:number;name:string;state_id:number;city_id:number;area_id:number;address:string|null;total_wings:number;total_units:number;site_status:number;status:number};
async function api<T>(endpoint:string,data:Record<string,unknown>):Promise<Reply<T>>{if(!base)throw new Error("VITE_API_URL is not configured");const r=await fetch(`${base}/${endpoint}.php`,{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(data)});const x=await r.json().catch(()=>null) as Reply<T>|null;if(!r.ok||!x||x.status!=="success")throw new Error(x?.message||`${endpoint} request failed (${r.status})`);return x;}
function useSession(){const e=useEmployeeSession();let saved:{employee?:Record<string,unknown>;company?:Record<string,unknown>}|null=null;if(typeof window!=="undefined")try{saved=JSON.parse(localStorage.getItem("brokerhub_employee_session")||"null");}catch{saved=null;}return{company_id:Number(e?.["company_id"]??saved?.company?.["company_id"]),employee_id:Number(e?.["id"]??saved?.employee?.["id"])};}
function Field({label,children}:{label:string;children:ReactNode}){return <label className="grid gap-1.5 text-sm font-medium">{label}{children}</label>;}
function SelectField({label,value,onChange,children}:{label:string;value:string;onChange:(v:string)=>void;children:ReactNode}){return <Field label={label}><SmartNativeSelect className="h-10 min-w-0 rounded-md border border-input bg-background px-3 text-sm" value={value} onChange={e=>onChange(e.target.value)}>{children}</SmartNativeSelect></Field>;}
function leadOptionLabel(l:Lead){
 const statuses:Record<number,string>={1:"New",2:"Contacted",3:"Qualified",4:"Site Visit",5:"Converted",6:"Lost"};
 return [l.name,l.mobile,statuses[Number(l.stage)],l.source_name,l.area_name,l.city_name].filter(Boolean).join(" · ");
}
function dateValue(value:string){return displayDate(value,true);}
const modeNames:Record<number,string>={1:"Call",2:"WhatsApp",3:"Visit",4:"Meeting"};const propertyTypes:Record<number,string>={1:"Sell",2:"Rent",3:"PG",4:"Other"};
function localDateTime(){const d=new Date();return `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,"0")}-${String(d.getDate()).padStart(2,"0")}T${String(d.getHours()).padStart(2,"0")}:${String(d.getMinutes()).padStart(2,"0")}`;}


const emptyInventoryFilter:PropertyFilter={state:"",city:"",area:"",bhk:"",min:"",max:"",type:"",category:"",furnishing:"",status:""};

// Properties and sites with the same filters, tables and detail popup as All Properties
const leadStageNames:Record<string,string>={"1":"New","2":"Contacted","3":"Qualified","4":"Site Visit","5":"Converted","6":"Lost"};

function InventoryBrowser({properties,sites,companyId,loading,error,onRetry,selected,onSelect}:{properties:Property[];sites:Site[];companyId:number;loading:boolean;error:string;onRetry:()=>void;selected?:string;onSelect:(id:string)=>void}){
 const [filters,setFilters]=useState<PropertyFilter>(emptyInventoryFilter);
 const [tab,setTab]=useState<"properties"|"sites">("properties");
 const shownProperties=applyPropertyFilter((properties as unknown as Listing[]).filter(p=>Number((p as {status?:number}).status??1)===1||Number(p.company_id)===companyId),filters);
 const shownSites=applySiteFilter(sites as unknown as SiteListing[],filters);
 return <>
  <div className="space-y-3 border-b p-3">
   <div><h3 className="font-semibold">Properties and sites</h3><p className="text-xs text-muted-foreground">Filter by location, price, BHK and more. Use the eye button for full details.</p></div>
   <PropertyListFilters onSearch={setFilters}/>
   <div className="inline-flex rounded-lg border bg-muted/40 p-0.5 text-sm">
    {([["properties",`Properties (${shownProperties.length})`],["sites",`Sites (${shownSites.length})`]] as const).map(([key,label])=><button key={key} type="button" onClick={()=>setTab(key)} className={`rounded-md px-3 py-1.5 font-medium ${tab===key?"bg-background shadow-sm":"text-muted-foreground hover:text-foreground"}`}>{label}</button>)}
   </div>
  </div>
  <div className="max-h-[60vh] overflow-y-auto">
   {loading?<p className="p-3 text-sm text-muted-foreground">Loading properties and sites…</p>:<>
    {error&&<div className="space-y-2 p-3"><p className="text-sm text-muted-foreground">{error}</p><Button type="button" size="sm" variant="outline" onClick={onRetry}>Retry</Button></div>}
    {tab==="properties"
     ?<PropertyTable rows={shownProperties} companyId={companyId} selected={selected??""} onSelect={onSelect} empty="No properties match the current filters."/>
     :<SiteTable rows={shownSites} empty="No sites match the current filters."/>}
   </>}
  </div>
 </>;
}

export function FollowupPage({scope}:{scope:"mine"|"today"|"all"}){
 const navigate=useNavigate();
 const createOnly=useRouterState({select:state=>new URLSearchParams(state.location.searchStr).get("view")==="add"});
 const selectedLeadId=useRouterState({select:state=>new URLSearchParams(state.location.searchStr).get("lead_id")||""});
 const selectedLabel=useRouterState({select:state=>new URLSearchParams(state.location.searchStr).get("lead_name")||""});
 const selectedMobile=useRouterState({select:state=>new URLSearchParams(state.location.searchStr).get("mobile")||""});
 const selectedStage=useRouterState({select:state=>new URLSearchParams(state.location.searchStr).get("stage")||""});
 const listPath=scope==="mine"?"/my-follow-ups":scope==="today"?"/todays-follow-ups":"/follow-ups";
 const session=useSession();const [rows,setRows]=useState<Followup[]>([]);const [leads,setLeads]=useState<Lead[]>([]);const [employees,setEmployees]=useState<Employee[]>([]);const [properties,setProperties]=useState<Property[]>([]);const [sites,setSites]=useState<Site[]>([]);const [states,setStates]=useState<StateRecord[]>([]);const [cities,setCities]=useState<CityRecord[]>([]);const [areas,setAreas]=useState<AreaRecord[]>([]);const [loading,setLoading]=useState(false);const [loaded,setLoaded]=useState(false);const [permissions,setPermissions]=useState({add:false,edit:false,del:false,all:false});const today=todayDate();const initialFrom=lastMonthDate();const initialTo=todayDate();
 const [filters,setFilters]=useState({search:"",from_date:initialFrom,to_date:initialTo,status:"",lead_id:"",employee_id:""});const [formOpen,setFormOpen]=useState(false);const [edit,setEdit]=useState<Followup|null>(null);const [form,setForm]=useState({lead_id:"",followup_type:"1",scheduled_at:localDateTime(),assigned_to:String(session.employee_id||""),property_id:"",remarks:""});const [browser,setBrowser]=useState({state_id:"",city_id:"",area_id:"",price_min:"",price_max:"",bhk:""});const [complete,setComplete]=useState<Followup|null>(null);const [doneNote,setDoneNote]=useState("");const [nextAt,setNextAt]=useState("");
 const payload=useMemo(()=>({type:3,...session,scope,from_date:filters.from_date,to_date:filters.to_date,followup_status:filters.status?Number(filters.status):undefined,lead_id:filters.lead_id?Number(filters.lead_id):undefined,filter_employee_id:scope==="all"&&filters.employee_id?Number(filters.employee_id):undefined}),[scope,session.company_id,session.employee_id,filters.from_date,filters.to_date,filters.status,filters.lead_id,filters.employee_id]);
 const load=useCallback(async()=>{if(!session.company_id||!session.employee_id){toast.error("Employee session is missing. Sign in again.");return;}setLoading(true);try{const r=await api<Followup[]>("followup",payload);setRows(r.data||[]);setPermissions({add:!!r.can_add,edit:!!r.can_edit,del:!!r.can_delete,all:!!r.can_view_all});setLoaded(true);}catch(e){toast.error(e instanceof Error?e.message:"Unable to load follow-ups");}finally{setLoading(false);}},[session.company_id,session.employee_id,payload]);
 useEffect(()=>{void load();},[load]);
 useEffect(()=>{void Promise.all([api<Lead[]>("lead",{type:3,...session,scope:scope==="mine"?"mine":"all"}).then(r=>setLeads(Array.isArray(r.data)?r.data:[])),
 api<{employees:Employee[]}>("followup",{type:6,...session}).then(r=>setEmployees(r.data?.employees||[])),locationApi.listStates().then(setStates)]).catch(e=>toast.error(e instanceof Error?e.message:"Unable to load follow-up form data"));},[session.company_id,session.employee_id,scope]);
 const [inventoryLoading,setInventoryLoading]=useState(false);
 const [inventoryErrors,setInventoryErrors]=useState<{properties?:string;sites?:string}>({});
 const loadInventory=useCallback(async()=>{
   if(!session.company_id||!session.employee_id)return;
   setInventoryLoading(true);setInventoryErrors({});
   const results=await Promise.allSettled([
     api<Property[]>("property",{type:7,...session}).catch(()=>api<Property[]>("property",{type:3,...session})).then(r=>setProperties(Array.isArray(r.data)?r.data:[])),
     api<Site[]>("site",{type:3,...session}).then(r=>setSites(Array.isArray(r.data)?r.data:[]))
   ]);
   setInventoryErrors({
     ...(results[0]?.status==="rejected"?{properties:"Unable to load properties."}:{}),
     ...(results[1]?.status==="rejected"?{sites:"Unable to load sites."}:{})
   });
   setInventoryLoading(false);
 },[session.company_id,session.employee_id]);
 useEffect(()=>{void loadInventory();},[loadInventory]);

 useEffect(()=>{let active=true;setCities([]);if(!browser.state_id)return;void locationApi.listCities(Number(browser.state_id)).then(items=>{if(!active)return;setCities(items);}).catch(e=>{if(active)toast.error(e.message);});return()=>{active=false;};},[browser.state_id]);
 useEffect(()=>{let active=true;setAreas([]);if(!browser.city_id)return;void locationApi.listAreas({city_id:Number(browser.city_id)}).then(items=>{if(!active)return;setAreas(items);}).catch(e=>{if(active)toast.error(e.message);});return()=>{active=false;};},[browser.city_id]);
 const visible=rows.filter(r=>!filters.search||`${r.lead_name} ${r.mobile} ${r.property_title||""} ${r.site_name||""} ${r.assigned_name||""}`.toLowerCase().includes(filters.search.toLowerCase()));
 const leadOptions=useMemo(()=>{
   const unique=new Map<string,Lead>();
   for(const lead of leads){
     const key=lead.mobile?.trim()?lead.name.trim().toLowerCase()+"|"+lead.mobile.replace(/\D/g,""):String(lead.id);
     const previous=unique.get(key);
     if(!previous||String(lead.id)===form.lead_id)unique.set(key,lead);
   }
   return [...unique.values()];
 },[leads,form.lead_id]);
 const [history,setHistory]=useState<Followup[]>([]);
 const [historyLoading,setHistoryLoading]=useState(false);
 const [historyError,setHistoryError]=useState("");
 useEffect(()=>{
   let active=true;
   setHistory([]);setHistoryError("");
   if(!form.lead_id||!session.company_id||!session.employee_id){setHistoryLoading(false);return;}
   setHistoryLoading(true);
   void api<Followup[]>("followup",{type:3,...session,scope,lead_id:Number(form.lead_id)}).then(r=>{
     if(active)setHistory((Array.isArray(r.data)?r.data:[]).filter(x=>String(x.lead_id)===form.lead_id).sort((a,b)=>b.scheduled_at.localeCompare(a.scheduled_at)));
   }).catch(()=>{if(active)setHistoryError("Previous follow-ups could not be loaded.");}).finally(()=>{if(active)setHistoryLoading(false);});
   return()=>{active=false;};
 },[form.lead_id,session.company_id,session.employee_id,scope]);
 const [leadStatus,setLeadStatus]=useState("");
 useEffect(()=>{
   const lead=leads.find(l=>String(l.id)===form.lead_id);
   setLeadStatus(String(lead?.stage||(form.lead_id===selectedLeadId?selectedStage:"")||""));
 },[form.lead_id,leads,selectedLeadId,selectedStage]);
 const setField=(key:string,value:string)=>setForm(v=>({...v,[key]:value}));const setBrowserField=(key:string,value:string)=>setBrowser(v=>({...v,[key]:value,...(key==="state_id"?{city_id:"",area_id:""}:{}),...(key==="city_id"?{area_id:""}:{})}));
 const openForm=(row?:Followup)=>{setEdit(row||null);setForm(row?{lead_id:String(row.lead_id),followup_type:String(row.followup_type),scheduled_at:row.scheduled_at.replace(" ","T").slice(0,16),assigned_to:String(row.assigned_to),property_id:String(row.property_id||""),remarks:row.remarks||""}:{lead_id:"",followup_type:"1",scheduled_at:localDateTime(),assigned_to:String(session.employee_id||""),property_id:"",remarks:""});setFormOpen(true);};
 const save=async(e:FormEvent)=>{e.preventDefault();const leadId=Number(form.lead_id)||Number(selectedLeadId)||0;if(leadId<=0){toast.error("Select a lead before saving");return;}try{await api("followup",{type:edit?2:1,...session,...(edit?{id:edit.id}:{}),lead_id:leadId,followup_type:Number(form.followup_type),scheduled_at:form.scheduled_at,assigned_to:Number(form.assigned_to),property_id:Number(form.property_id)||null,remarks:form.remarks,lead_stage:Number(leadStatus)||0});if(Number(leadStatus))setLeads(old=>old.map(l=>Number(l.id)===leadId?{...l,stage:Number(leadStatus)}:l));toast.success(edit?"Follow-up updated":"Follow-up scheduled");setFormOpen(false);if(createOnly){void navigate({to:listPath,search:{}});}else await load();}catch(e){toast.error(e instanceof Error?e.message:"Unable to save follow-up");}};
 const markDone=async(e:FormEvent)=>{e.preventDefault();if(!complete)return;try{await api("followup",{type:5,...session,id:complete.id,outcome_note:doneNote,next_at:nextAt});toast.success("Follow-up completed");setComplete(null);setDoneNote("");setNextAt("");await load();}catch(e){toast.error(e instanceof Error?e.message:"Unable to complete follow-up");}};
 const remove=async(row:Followup)=>{if(!window.confirm(`Delete this follow-up for ${row.lead_name}?`))return;try{await api("followup",{type:4,...session,id:row.id});toast.success("Follow-up deleted");await load();}catch(e){toast.error(e instanceof Error?e.message:"Unable to delete follow-up");}};
 const exportCsv=()=>{const csv=[["Lead","Mobile","Date and time","Type","Assigned","Property","Site","Status","Notes"],...visible.map(r=>[r.lead_name,r.mobile,r.scheduled_at,modeNames[r.followup_type],r.assigned_name,r.property_title||"",r.site_name||"",r.followup_status===1?"Pending":"Completed",r.outcome_note||r.remarks||""])].map(line=>line.map(v=>`"${String(v??"").replaceAll('"','""')}"`).join(",")).join("\r\n");const a=document.createElement("a");a.href=URL.createObjectURL(new Blob([csv],{type:"text/csv"}));a.download=`${scope}-followups.csv`;a.click();URL.revokeObjectURL(a.href);};
 useEffect(()=>{if(createOnly){setEdit(null);setForm({lead_id:selectedLeadId,followup_type:"1",scheduled_at:localDateTime(),assigned_to:String(session.employee_id||""),property_id:"",remarks:""});setBrowser({state_id:"",city_id:"",area_id:"",price_min:"",price_max:"",bhk:""});}},[createOnly,selectedLeadId,session.employee_id]);
 if(createOnly)return <><h1 className="mb-2 text-2xl font-semibold">Add follow-up</h1><p className="mb-5 text-sm text-muted-foreground">Schedule a lead follow-up and browse matching properties and sites.</p><form onSubmit={save} className="w-full rounded-xl border bg-card p-4 sm:p-6"><div className="mb-4 flex items-start justify-between"><div><h2 className="text-xl font-semibold">{edit?"Edit follow-up":"Add follow-up"}</h2><p className="text-sm text-muted-foreground">Schedule a lead follow-up and browse matching properties and sites.</p></div><Button type="button" variant="ghost" onClick={()=>void navigate({to:listPath,search:{}})}>Close</Button></div><div className="grid gap-5 lg:grid-cols-2"><div className="space-y-3"><SelectField label="Lead *" value={form.lead_id} onChange={v=>setField("lead_id",v)}><option value="">Select lead</option>{selectedLeadId&&!leads.some(l=>String(l.id)===selectedLeadId)&&selectedLabel&&<option value={selectedLeadId}>{selectedLabel} · {selectedMobile}</option>}{leadOptions.map(l=><option value={l.id} key={l.id}>{leadOptionLabel(l)}</option>)}</SelectField>{form.lead_id&&(()=>{
 const lead=leads.find(l=>String(l.id)===form.lead_id);
 const stage=Number(lead?.stage||(form.lead_id===selectedLeadId?selectedStage:""));
 const labels:Record<number,string>={1:"New",2:"Contacted",3:"Qualified",4:"Site Visit",5:"Converted",6:"Lost"};
 const amount=(v:string|undefined)=>v&&Number(v)>0?Number(v).toLocaleString("en-IN",{style:"currency",currency:"INR",maximumFractionDigits:0}):"—";
 return <section className="rounded-lg border bg-muted/30 p-3">
 <h3 className="mb-2 text-sm font-semibold">Lead details</h3>
 <dl className="grid gap-2 text-sm sm:grid-cols-2">
 <div><dt className="text-muted-foreground">Customer</dt><dd className="font-medium">{lead?.name||selectedLabel||"—"}</dd></div>
 <div><dt className="text-muted-foreground">Mobile</dt><dd className="font-medium">{lead?.mobile||selectedMobile||"—"}</dd></div>
 <div><dt className="text-muted-foreground">Current status</dt><dd className="font-medium">{labels[stage]||"—"}</dd></div>
 <div><dt className="text-muted-foreground">Budget</dt><dd className="font-medium">{amount(lead?.budget_min)} – {amount(lead?.budget_max)}</dd></div>
 </dl></section>;
})()}<div className="grid gap-3 sm:grid-cols-2"><SelectField label="Lead status" value={leadStatus} onChange={setLeadStatus}><option value="">Keep current status</option>{Object.entries(leadStageNames).map(([k,v])=><option key={k} value={k}>{v}</option>)}</SelectField><SelectField label="Communication type *" value={form.followup_type} onChange={v=>setField("followup_type",v)}>{Object.entries(modeNames).map(([k,v])=><option value={k} key={k}>{v}</option>)}</SelectField><Field label="Date and time *"><Input type="datetime-local" value={form.scheduled_at} onChange={e=>setField("scheduled_at",e.target.value)} required/></Field></div>{scope==="all"&&<SelectField label="Assigned employee" value={form.assigned_to} onChange={v=>setField("assigned_to",v)}>{employees.map(e=><option key={e.id} value={e.id}>{e.full_name}</option>)}</SelectField>}<Field label="Notes"><textarea className="min-h-28 rounded-md border border-input bg-background px-3 py-2 text-sm" value={form.remarks} onChange={e=>setField("remarks",e.target.value)} placeholder="Call details or reminder notes"/></Field><div className="rounded-lg border bg-muted/30 p-3 text-sm"><p className="font-medium">Selected property</p><p className="mt-1 text-muted-foreground">{properties.find(p=>String(p.id)===form.property_id)?.title||"No property selected"}</p></div><div className="flex justify-end gap-2"><Button type="button" variant="outline" onClick={()=>void navigate({to:listPath,search:{}})}>Cancel</Button><Button type="submit">Save follow-up</Button></div></div><aside className="min-w-0 rounded-lg border p-4">
 <h3 className="font-semibold">Previous follow-up conversations</h3>
 {!form.lead_id?<p className="mt-2 text-sm text-muted-foreground">Select a lead to see previous follow-ups.</p>:
 historyLoading?<p className="mt-2 text-sm text-muted-foreground">Loading conversations…</p>:
 historyError?<p className="mt-2 text-sm text-muted-foreground">{historyError}</p>:
 !history.length?<p className="mt-2 text-sm text-muted-foreground">No previous follow-ups found.</p>:
 <div className="mt-3 max-h-80 space-y-2 overflow-y-auto overscroll-contain pr-1">{history.map(h=><article key={h.id} className="rounded-lg border p-3 text-sm">
 <p className="font-medium">{modeNames[h.followup_type]||"Follow-up"} · {displayDate(h.scheduled_at,true)}</p>
 <p className="text-xs text-muted-foreground">{h.assigned_name||"Unassigned"} · {h.followup_status===1?"Pending":"Completed"}</p>
 {(h.property_title||h.site_name)&&<div className="mt-2 rounded-md bg-primary/5 px-2.5 py-1.5 text-xs"><span className="text-muted-foreground">Liked property: </span><span className="font-medium">{h.property_title||"Property"}</span>{[h.bhk?`${h.bhk} BHK`:"",h.property_price&&Number(h.property_price)>0?Number(h.property_price).toLocaleString("en-IN",{style:"currency",currency:"INR",maximumFractionDigits:0}):"",h.site_name||""].filter(Boolean).map(x=><span key={x} className="text-muted-foreground"> · {x}</span>)}</div>}
 <p className="mt-2 whitespace-pre-wrap">{h.outcome_note||h.remarks||"No conversation notes."}</p>
 </article>)}</div>}
 </aside></div><div className="mt-5"><aside className="min-w-0 rounded-lg border"><InventoryBrowser properties={properties} sites={sites} companyId={Number(session.company_id)} loading={inventoryLoading} error={[inventoryErrors.properties,inventoryErrors.sites].filter(Boolean).join(" ")} onRetry={()=>void loadInventory()} selected={form.property_id} onSelect={id=>setField("property_id",id)}/></aside></div></form></>;
 const title=scope==="mine"?"My Follow-up":scope==="today"?"Today’s Follow-up":"All Follow-up";
 return <>
 <div className="min-w-0"><div className="min-w-0">
 <section className="mb-5 rounded-xl border bg-card shadow-sm">
 <div className="border-b px-5 py-4"><h2 className="text-sm font-semibold">Filter follow-ups</h2><p className="mt-1 text-sm text-muted-foreground">Narrow follow-ups by date, employee, lead, or status.</p></div>
 {scope==="today"?<div className="flex flex-wrap items-center justify-between gap-3 p-4"><p className="text-sm text-muted-foreground">Showing follow-ups due today · {new Date().toLocaleDateString()}</p><Button onClick={()=>void load()}><Search className="mr-2 h-4 w-4"/>Refresh list</Button></div>:<div className="grid gap-3 p-4 sm:grid-cols-2 xl:grid-cols-5">
 {scope==="all"&&<SelectField label="Employee" value={filters.employee_id} onChange={v=>setFilters(f=>({...f,employee_id:v}))}><option value="">All reporting team</option>{employees.map(person=><option key={person.id} value={person.id}>{person.full_name}</option>)}</SelectField>}
 <Field label="From"><Input type="date" value={filters.from_date} onChange={e=>setFilters(v=>({...v,from_date:e.target.value}))}/></Field>
 <Field label="To"><Input type="date" value={filters.to_date} onChange={e=>setFilters(v=>({...v,to_date:e.target.value}))}/></Field>
 <SelectField label="Lead" value={filters.lead_id} onChange={v=>setFilters(f=>({...f,lead_id:v}))}><option value="">All leads</option>{selectedLeadId&&!leads.some(l=>String(l.id)===selectedLeadId)&&selectedLabel&&<option value={selectedLeadId}>{selectedLabel} · {selectedMobile}</option>}{leadOptions.map(l=><option value={l.id} key={l.id}>{l.name} · {l.mobile}</option>)}</SelectField>
 <SelectField label="Status" value={filters.status} onChange={v=>setFilters(f=>({...f,status:v}))}><option value="">All statuses</option><option value="1">Pending</option><option value="2">Completed</option><option value="3">Cancelled</option></SelectField>
 <div className="flex items-end justify-end sm:col-span-2 xl:col-span-5"><Button onClick={()=>void load()}><Search className="mr-2 h-4 w-4"/>Search</Button></div>
 </div>}
 </section>
 <section className="overflow-hidden rounded-xl border bg-card shadow-sm">
 <div className="flex flex-wrap items-center gap-3 border-b p-4">
 <h2 className="text-base font-semibold">{title}</h2>
 <div className="relative order-3 w-full flex-1 sm:order-none sm:min-w-[220px] lg:ml-2"><Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground"/><Input className="pl-9" placeholder="Search lead, phone, property…" value={filters.search} onChange={e=>setFilters(v=>({...v,search:e.target.value}))} aria-label="Search follow-ups"/></div>
 <div className="ml-auto flex w-full gap-2 sm:w-auto"><Button className="flex-1 sm:flex-none" onClick={()=>void navigate({to:listPath,search:{view:"add"}})} disabled={!permissions.add}><Plus className="mr-2 h-4 w-4"/>Add follow-up</Button><Button className="flex-1 sm:flex-none" variant="outline" onClick={exportCsv} disabled={!visible.length}><Download className="mr-2 h-4 w-4"/>Export</Button></div>
 </div>
 <div className="flex items-center justify-between border-b px-4 py-3 text-sm"><span>{loaded?`${visible.length} records`:"Loading follow-ups…"}</span><span className="text-xs text-muted-foreground">{scope==="today"?new Date().toLocaleDateString():"Sorted by scheduled date"}</span></div>
 <div className="hidden overflow-x-auto md:block"><table className="w-full min-w-[980px] text-left text-sm"><thead className="bg-muted text-xs uppercase text-muted-foreground"><tr>{["Lead","Scheduled","Type","Property / site","Assigned to","Status","Notes","Actions"].map(x=><th className="px-3 py-3" key={x}>{x}</th>)}</tr></thead><tbody className="divide-y">{visible.map(row=><tr key={row.id} className="hover:bg-muted/30"><td className="px-3 py-3"><p className="font-semibold">{row.lead_name}</p><p className="text-xs text-muted-foreground">{row.mobile}</p></td><td className="px-3 py-3">{dateValue(row.scheduled_at)}</td><td className="px-3 py-3">{modeNames[row.followup_type]||"—"}</td><td className="px-3 py-3">{row.property_title||row.site_name||"—"}{row.property_title&&row.site_name&&<p className="text-xs text-muted-foreground">{row.site_name}</p>}<p className="text-xs text-muted-foreground">{row.property_price?`₹${Number(row.property_price).toLocaleString("en-IN")}`:""}{row.bhk?` · ${row.bhk} BHK`:""}</p></td><td className="px-3 py-3">{row.assigned_name||"—"}</td><td className="px-3 py-3">{row.followup_status===1?"Pending":row.followup_status===2?"Completed":"Cancelled"}</td><td className="max-w-52 truncate px-3 py-3 text-muted-foreground" title={row.outcome_note||row.remarks||""}>{row.outcome_note||row.remarks||"—"}</td><td className="px-3 py-3"><div className="flex">{row.followup_status===1&&<Button size="icon" variant="ghost" title="Complete" onClick={()=>{setComplete(row);setDoneNote("");setNextAt("");}}><Check className="h-4 w-4"/></Button>}{row.followup_status===1&&permissions.edit&&<Button size="icon" variant="ghost" title="Edit" onClick={()=>openForm(row)}><Pencil className="h-4 w-4"/></Button>}{permissions.del&&<Button size="icon" variant="ghost" title="Delete" onClick={()=>void remove(row)}><Trash2 className="h-4 w-4 text-destructive"/></Button>}</div></td></tr>)}</tbody></table></div>
 <div className="grid gap-3 p-3 md:hidden">{visible.map(row=><article key={row.id} className="space-y-3 rounded-lg border p-3"><div className="flex items-start justify-between gap-2"><div><h3 className="font-semibold">{row.lead_name}</h3><p className="text-sm text-muted-foreground">{row.mobile}</p></div><span className="rounded-full bg-muted px-2 py-1 text-xs">{row.followup_status===1?"Pending":row.followup_status===2?"Completed":"Cancelled"}</span></div><div className="grid grid-cols-2 gap-2 text-sm"><p><span className="text-muted-foreground">When: </span>{dateValue(row.scheduled_at)}</p><p><span className="text-muted-foreground">Type: </span>{modeNames[row.followup_type]}</p><p><span className="text-muted-foreground">Property: </span>{row.property_title||row.site_name||"—"}</p><p><span className="text-muted-foreground">Assigned: </span>{row.assigned_name||"—"}</p></div>{(row.remarks||row.outcome_note)&&<p className="text-sm text-muted-foreground">{row.outcome_note||row.remarks}</p>}<div className="flex justify-end border-t pt-2">{row.followup_status===1&&<Button size="sm" variant="outline" onClick={()=>{setComplete(row);setDoneNote("");setNextAt("");}}><Check className="mr-2 h-4 w-4"/>Done</Button>}{row.followup_status===1&&permissions.edit&&<Button size="icon" variant="ghost" onClick={()=>openForm(row)} aria-label="Edit"><Pencil className="h-4 w-4"/></Button>}{permissions.del&&<Button size="icon" variant="ghost" onClick={()=>void remove(row)} aria-label="Delete"><Trash2 className="h-4 w-4 text-destructive"/></Button>}</div></article>)}{loaded&&visible.length===0&&<p className="py-10 text-center text-sm text-muted-foreground">No follow-ups found.</p>}</div></section>
 </div></div>
 {formOpen&&<div className="fixed inset-0 z-50 overflow-y-auto bg-black/40 p-3" role="presentation" onMouseDown={e=>{if(e.target===e.currentTarget)setFormOpen(false);}}><form onSubmit={save} className="mx-auto my-3 w-full max-w-6xl rounded-xl bg-background p-4 shadow-xl sm:p-5"><div className="mb-4 flex items-start justify-between"><div><h2 className="text-xl font-semibold">{edit?"Edit follow-up":"Add follow-up"}</h2><p className="text-sm text-muted-foreground">Schedule a lead follow-up and browse matching properties and sites.</p></div><Button type="button" variant="ghost" onClick={()=>setFormOpen(false)}>Close</Button></div><div className="grid gap-5"><div className="space-y-3"><SelectField label="Lead *" value={form.lead_id} onChange={v=>setField("lead_id",v)}><option value="">Select lead</option>{selectedLeadId&&!leads.some(l=>String(l.id)===selectedLeadId)&&selectedLabel&&<option value={selectedLeadId}>{selectedLabel} · {selectedMobile}</option>}{leadOptions.map(l=><option value={l.id} key={l.id}>{l.name} · {l.mobile}</option>)}</SelectField>{form.lead_id&&(()=>{
 const lead=leads.find(l=>String(l.id)===form.lead_id);
 const stage=Number(lead?.stage||(form.lead_id===selectedLeadId?selectedStage:""));
 const labels:Record<number,string>={1:"New",2:"Contacted",3:"Qualified",4:"Site Visit",5:"Converted",6:"Lost"};
 const amount=(v:string|undefined)=>v&&Number(v)>0?Number(v).toLocaleString("en-IN",{style:"currency",currency:"INR",maximumFractionDigits:0}):"—";
 return <section className="rounded-lg border bg-muted/30 p-3">
 <h3 className="mb-2 text-sm font-semibold">Lead details</h3>
 <dl className="grid gap-2 text-sm sm:grid-cols-2">
 <div><dt className="text-muted-foreground">Customer</dt><dd className="font-medium">{lead?.name||selectedLabel||"—"}</dd></div>
 <div><dt className="text-muted-foreground">Mobile</dt><dd className="font-medium">{lead?.mobile||selectedMobile||"—"}</dd></div>
 <div><dt className="text-muted-foreground">Current status</dt><dd className="font-medium">{labels[stage]||"—"}</dd></div>
 <div><dt className="text-muted-foreground">Budget</dt><dd className="font-medium">{amount(lead?.budget_min)} – {amount(lead?.budget_max)}</dd></div>
 </dl></section>;
})()}<div className="grid gap-3 sm:grid-cols-2"><SelectField label="Lead status" value={leadStatus} onChange={setLeadStatus}><option value="">Keep current status</option>{Object.entries(leadStageNames).map(([k,v])=><option key={k} value={k}>{v}</option>)}</SelectField><SelectField label="Communication type *" value={form.followup_type} onChange={v=>setField("followup_type",v)}>{Object.entries(modeNames).map(([k,v])=><option value={k} key={k}>{v}</option>)}</SelectField><Field label="Date and time *"><Input type="datetime-local" value={form.scheduled_at} onChange={e=>setField("scheduled_at",e.target.value)} required/></Field></div>{scope==="all"&&<SelectField label="Assigned employee" value={form.assigned_to} onChange={v=>setField("assigned_to",v)}>{employees.map(e=><option key={e.id} value={e.id}>{e.full_name}</option>)}</SelectField>}<Field label="Notes"><textarea className="min-h-28 rounded-md border border-input bg-background px-3 py-2 text-sm" value={form.remarks} onChange={e=>setField("remarks",e.target.value)} placeholder="Call details or reminder notes"/></Field><div className="rounded-lg border bg-muted/30 p-3 text-sm"><p className="font-medium">Selected property</p><p className="mt-1 text-muted-foreground">{properties.find(p=>String(p.id)===form.property_id)?.title||"No property selected"}</p></div><div className="flex justify-end gap-2"><Button type="button" variant="outline" onClick={()=>setFormOpen(false)}>Cancel</Button><Button type="submit">Save follow-up</Button></div></div><aside className="min-w-0 rounded-lg border"><InventoryBrowser properties={properties} sites={sites} companyId={Number(session.company_id)} loading={inventoryLoading} error={[inventoryErrors.properties,inventoryErrors.sites].filter(Boolean).join(" ")} onRetry={()=>void loadInventory()} selected={form.property_id} onSelect={id=>setField("property_id",id)}/></aside></div></form></div>}
 {complete&&<div className="fixed inset-0 z-50 grid place-items-center bg-black/40 p-4" role="presentation" onMouseDown={e=>{if(e.target===e.currentTarget)setComplete(null);}}><form onSubmit={markDone} className="w-full max-w-md space-y-4 rounded-xl bg-background p-5 shadow-xl"><div><h2 className="text-lg font-semibold">Complete follow-up</h2><p className="text-sm text-muted-foreground">{complete.lead_name} · {complete.mobile}</p></div><Field label="Communication notes"><textarea className="min-h-24 rounded-md border border-input bg-background px-3 py-2 text-sm" value={doneNote} onChange={e=>setDoneNote(e.target.value)}/></Field><Field label="Next follow-up date (optional)"><Input type="datetime-local" value={nextAt} onChange={e=>setNextAt(e.target.value)}/></Field><p className="text-xs text-muted-foreground">Completing this item removes it from Today’s Follow-up. A next date creates a new pending item.</p><div className="flex justify-end gap-2"><Button type="button" variant="outline" onClick={()=>setComplete(null)}>Cancel</Button><Button type="submit">Complete</Button></div></form></div>}{loading&&<FullScreenLoader label="Loading follow-ups…"/>}</>;
}
