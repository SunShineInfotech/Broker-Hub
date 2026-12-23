import { SmartNativeSelect } from "@/components/ui/smart-native-select";
import { Home } from "lucide-react";
import { useRef, useState, useEffect, type FormEvent } from "react";
import { useParams, Link } from "@tanstack/react-router";
import { useProjectData, request } from "./project-steps";
import { useEmployeeSession } from "./trackdesk-app";
import { Input } from "@/components/ui/input";
import { toast } from "sonner";
import { Button } from "@/components/ui/button";
import { FullScreenLoader } from "@/components/ui/full-screen-loader";

export function ProjectOverview(){
 const {site,wings,units,loading,error}=useProjectData();
 const employee=useEmployeeSession();
 const [visitor,setVisitor]=useState<{name:string;mobile:string;email?:string;whatsapp_number?:string;address?:string;state_id?:number;city_id?:number;area_id?:number;budget_min?:string;budget_max?:string;token_number:string;visited_site_id:number}|null>(null);
 const [addingLead,setAddingLead]=useState(false);
 useEffect(()=>{
   try{const raw=sessionStorage.getItem("brokerhub_guided_visitor");if(!raw)return;
     const data=JSON.parse(raw);if(Number(data.companyId)===Number(employee?.["company_id"])&&Number(data.employeeId)===Number(employee?.["id"])&&Number(data.visitor?.visited_site_id)===Number(site?.id))setVisitor(data.visitor);
   }catch{setVisitor(null);}
 },[site?.id,employee]);
 const addLead=async()=>{
   if(!visitor||!site)return;
   setAddingLead(true);
   try{
     const base=(import.meta.env["VITE_API_URL"]||"").replace(/\/+$/,"");
     if(!base)throw Error("API URL is not configured");
     const company_id=Number(employee?.["company_id"]),employee_id=Number(employee?.["id"]);
     const call=async(endpoint:string,payload:Record<string,unknown>)=>{const response=await fetch(`${base}/${endpoint}.php`,{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify({company_id,employee_id,...payload})});const result=await response.json();if(!response.ok||result.status!=="success")throw Error(result.message||"Request failed");return result.data;};
     const sources=await call("lead_source",{type:3}) as {id:number;name:string;status:number}[];
     const source=sources.find(x=>Number(x.status)===1&&/walk[ -]?in|reception/i.test(x.name));
     if(!source)throw Error("Create an active Walk-in or Reception lead source first.");
     if(!visitor.city_id)throw Error("Visitor city is required to add a lead.");
     await call("lead",{type:1,name:visitor.name,mobile:visitor.mobile,email:visitor.email||"",whatsapp_number:visitor.whatsapp_number||"",state_id:visitor.state_id||site.state_id,city_id:visitor.city_id,area_id:visitor.area_id||0,source_id:source.id,interest_type:1,property_category:Number(site.project_type)===2?2:1,budget_min:Number(visitor.budget_min)||0,budget_max:Number(visitor.budget_max)||0,priority:2,stage:1,assigned_to:employee_id,remarks:["Reception token: "+visitor.token_number,"Project: "+site.name,visitor.address?"Visitor address: "+visitor.address:""].filter(Boolean).join("\n")});
     sessionStorage.removeItem("brokerhub_guided_visitor");setVisitor(null);toast.success("Lead added");
   }catch(e){toast.error(e instanceof Error?e.message:"Unable to add lead");}finally{setAddingLead(false);}
 };

 const [booking,setBooking]=useState(false),[saving,setSaving]=useState(false),[customer,setCustomer]=useState({name:"",mobile:"",email:""});
 const params=useParams({strict:false}) as {wingId?:string;unitId?:string};
 const [wing,setWing]=useState(params.wingId||""),[unit,setUnit]=useState(params.unitId||"");
 const wingSection=useRef<HTMLElement>(null),unitSection=useRef<HTMLElement>(null);
 useEffect(()=>{setWing(params.wingId||"");setUnit(params.unitId||"");},[params.wingId,params.unitId]);
 const scroll=(ref:typeof wingSection)=>window.requestAnimationFrame(()=>ref.current?.scrollIntoView({behavior:"smooth",block:"start"}));
 const selected=units.find(u=>String(u.id)===unit);
 const currentWing=wings.find(w=>String(w.id)===wing);
 const chooseWing=(id:string)=>{setWing(id);setUnit("");setBooking(false);if(id)scroll(wingSection);};
 const chooseUnit=(id:string)=>{setUnit(id);setBooking(false);if(id)scroll(unitSection);};
 const book=async(event:FormEvent)=>{event.preventDefault();if(!selected)return;setSaving(true);try{await request("booking",{company_id:Number(employee?.["company_id"]),employee_id:Number(employee?.["id"]),house_detail_id:Number(selected.id),...customer});toast.success("Unit booked. Refresh the project to see its latest status.");setBooking(false);setCustomer({name:"",mobile:"",email:""});window.location.reload();}catch(e){toast.error(e instanceof Error?e.message:"Unable to book unit");}finally{setSaving(false);}};

 return <main className="mx-auto max-w-5xl space-y-5 p-4 sm:p-6">
 <Link to="/projects" className="text-sm text-primary">← All projects</Link>
 {loading&&<FullScreenLoader label="Loading project…"/>}{error&&<p className="text-destructive">{error}</p>}
 {visitor&&<div className="flex flex-wrap items-center justify-between gap-3 rounded-xl border bg-card p-4"><div><p className="font-semibold">Guided visitor · {visitor.name}</p><p className="text-sm text-muted-foreground">{visitor.mobile}</p></div><Button disabled={addingLead} onClick={()=>void addLead()}>{addingLead?"Adding…":"Add in lead"}</Button></div>}
 {site&&<><header className="rounded-xl border bg-card p-5"><h1 className="text-2xl font-semibold">{site.name}</h1><p className="mt-1 text-sm text-muted-foreground">{site.address||"Address not provided"}</p><p className="mt-3 text-sm">{wings.length} wings · {units.length} units</p></header>
 <section className="rounded-xl border bg-card p-4 sm:p-5"><label className="grid gap-2 text-sm font-semibold">Wings
 <SmartNativeSelect className="h-10 rounded-md border bg-background px-3 font-normal" value={wing} onChange={e=>chooseWing(e.target.value)}><option value="">Select wing</option>{wings.map(w=><option key={w.id} value={w.id}>{w.name}</option>)}</SmartNativeSelect></label></section>
 {currentWing&&<section ref={wingSection} className="scroll-mt-20 rounded-2xl border bg-card p-4 shadow-sm sm:p-6">
 <div className="mb-4 flex flex-wrap items-center justify-between gap-2"><div><h2 className="text-lg font-semibold">{currentWing.name} · Units</h2><p className="text-sm text-muted-foreground">Choose a unit to view its details.</p></div></div>
 <div className="space-y-2">{[...new Set(units.filter(u=>String(u.wing_id)===wing).map(u=>Number(u.floor_no)))].sort((a,b)=>b-a).map(floor=>{
 const flats=units.filter(u=>String(u.wing_id)===wing&&Number(u.floor_no)===floor);
 const free=flats.filter(u=>Number(u.status)===1).length;
 return <div key={floor} className="flex flex-col overflow-hidden rounded-xl border sm:flex-row">
 <div className="flex shrink-0 items-center justify-between gap-4 border-b bg-muted/50 px-4 py-3 sm:w-48 sm:border-b-0 sm:border-r"><strong>{floor===0?"Ground Floor":`Floor ${floor}`}</strong><span className="text-xs text-muted-foreground">{free}/{flats.length} free</span></div>
 <div className="flex flex-wrap gap-2 p-2">{flats.map(u=><button key={u.id} type="button" onClick={()=>chooseUnit(String(u.id))} className={`rounded-lg border px-3 py-2 text-sm font-medium ${Number(u.status)===1?"border-emerald-200 bg-emerald-50 text-emerald-800":"border-rose-200 bg-rose-50 text-rose-800"} ${unit===String(u.id)?"ring-2 ring-primary":""}`}><span className="mr-1.5">●</span>{currentWing.name}-{u.flat_no}</button>)}</div></div>;
 })}</div>{!units.some(u=>String(u.wing_id)===wing)&&<p className="text-sm text-muted-foreground">No units found for this wing.</p>}</section>}
 {selected&&<section ref={unitSection} className="scroll-mt-20 grid gap-5 rounded-2xl border bg-card p-4 shadow-sm sm:p-5 lg:grid-cols-[0.9fr_1fr]">
 <div className="flex min-h-52 flex-col items-center justify-center rounded-xl bg-slate-100 p-6 text-center text-slate-900"><span className="rounded-2xl bg-white p-5 text-blue-700 shadow-sm"><Home className="size-9"/></span><p className="mt-4 text-sm text-slate-500">{site.name}</p><h2 className="text-2xl font-bold">{selected.wing_name} · {selected.flat_no}</h2><p className="text-sm">Floor {selected.floor_no}</p></div>
 <div><div className="flex flex-wrap items-center justify-between gap-2"><div><p className="text-xs font-semibold uppercase tracking-widest text-primary">Selected residence</p><h2 className="text-xl font-semibold">Unit details</h2></div><span className="rounded-full bg-muted px-3 py-1 text-xs">{Number(selected.status)===1?"Available":"Sold"}</span></div>
 <table className="my-4 w-full text-left text-sm"><tbody className="divide-y">{[["Unit number",`${selected.wing_name}-${selected.flat_no}`],["Floor",selected.floor_no],["Configuration",`${selected.bhk} BHK`],["Carpet area",`${selected.sqft} Sq.Ft.`],["Property type",({1:"Apartment",2:"Bungalow",3:"Row house",4:"Tenement"} as Record<number,string>)[Number(selected.property_type)]||"—"],["Availability",Number(selected.status)===1?"Ready for enquiry":"Sold"]].map(([label,value])=><tr key={label}><th className="p-2 font-medium text-muted-foreground">{label}</th><td className="p-2 font-semibold">{value}</td></tr>)}</tbody></table>
  {Number(selected.status)===1&&<Button className="mt-4" onClick={()=>setBooking(!booking)}>Book unit</Button>}
 {booking&&<form onSubmit={event=>void book(event)} className="mt-4 grid gap-3"><h3 className="font-semibold">Customer details</h3><label>Name<Input required value={customer.name} onChange={e=>setCustomer(c=>({...c,name:e.target.value}))}/></label><label>Mobile<Input required pattern="[0-9]{10}" value={customer.mobile} onChange={e=>setCustomer(c=>({...c,mobile:e.target.value.replace(/[^0-9]/g,"").slice(0,10)}))}/></label><label>Email<Input type="email" value={customer.email} onChange={e=>setCustomer(c=>({...c,email:e.target.value}))}/></label><div className="flex gap-2"><Button type="button" variant="outline" onClick={()=>setBooking(false)}>Cancel</Button><Button disabled={saving}>Confirm booking</Button></div></form>}</div></section>}
 </>}</main>;
}
