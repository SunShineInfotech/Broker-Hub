import { useEffect, useRef, useState, type CSSProperties } from "react";
import { Link, useNavigate, useParams } from "@tanstack/react-router";
import { Building2, MapPin } from "lucide-react";
import { FullScreenLoader } from "@/components/ui/full-screen-loader";
import { useEmployeeSession } from "@/components/trackdesk-app";

type ProjectWing = { id:number; site_id:number; name:string; total_floors:number };
type ProjectPhoto = { id:number; image_url:string };
type ProjectSite = { id:number; name:string; address:string|null; images?:ProjectPhoto[] };
const api=(import.meta.env["VITE_API_URL"]||"").replace(/\/+$/,"");
async function getData(file:string,payload:Record<string,unknown>){const response=await fetch(`${api}/${file}.php`,{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify(payload)});const raw=await response.text();let result:any;try{result=JSON.parse(raw)}catch{throw Error("Project data could not be read")};if(!response.ok||result.status!=="success")throw Error(result.message||"Could not load this project");return result.data}

export function ProjectWingStepPage(){
 const {id}=useParams({from:"/projects/$id/"});
 const employee=useEmployeeSession();
 const companyId=Number(employee?.["company_id"]);
 const navigate=useNavigate();
 const [site,setSite]=useState<ProjectSite|null>(null);
 const [wings,setWings]=useState<ProjectWing[]>([]);
 const [loading,setLoading]=useState(true);
 const [error,setError]=useState("");
 const [hovered,setHovered]=useState<number|null>(null);
 const [choosing,setChoosing]=useState<number|null>(null);
 const [failedPhoto,setFailedPhoto]=useState<string|null>(null);
 const timer=useRef<number|undefined>();
 useEffect(()=>()=>{if(timer.current)window.clearTimeout(timer.current)},[]);
 useEffect(()=>{let alive=true;const load=async()=>{try{const [sites,allWings]=await Promise.all([getData("site",{type:3,company_id:companyId}),getData("wing",{type:3,company_id:companyId})]);if(!alive)return;const selected=(sites as ProjectSite[]).find(row=>Number(row.id)===Number(id));if(!selected)throw Error("Project not found.");setSite(selected);setWings((allWings as ProjectWing[]).filter(wing=>Number(wing.site_id)===Number(id)))}catch(e){if(alive)setError(e instanceof Error?e.message:"Unable to load project towers")}finally{if(alive)setLoading(false)}};if(companyId)void load();else{setError("Company session is missing.");setLoading(false)}return()=>{alive=false}},[companyId,id]);
 const openWing=(wing:ProjectWing)=>{if(choosing!==null)return;setHovered(wing.id);setChoosing(wing.id);timer.current=window.setTimeout(()=>void navigate({to:"/projects/$id/wings/$wingId",params:{id:String(id),wingId:String(wing.id)}}),470)};
 const photo=site?.images?.[0]?.image_url;
 const showPhoto=Boolean(photo)&&failedPhoto!==photo;
 return <div className="min-h-[calc(100vh-64px)] bg-[radial-gradient(ellipse_at_50%_0%,#dceaff_0%,#f4f8ff_45%,#f8fafc_100%)] px-3 py-4 sm:px-5 lg:px-8">
  {loading&&<FullScreenLoader label="Loading project towers…"/>}
  <div className="mx-auto max-w-[1600px]">
   <header className="mb-4 flex min-h-[76px] flex-wrap items-center justify-between gap-3 rounded-2xl border border-white/80 bg-white/90 px-4 py-3 shadow-lg shadow-blue-900/5 backdrop-blur sm:px-6"><div className="flex min-w-0 items-center gap-3"><span className="grid size-11 shrink-0 place-items-center rounded-xl bg-blue-50 text-[#153864]"><Building2 className="size-6"/></span><div className="min-w-0"><h1 className="truncate text-lg font-bold text-slate-900 sm:text-xl">{site?.name||"Project"}</h1><p className="mt-0.5 flex items-center gap-1 truncate text-xs text-slate-500 sm:text-sm"><MapPin className="size-3.5 shrink-0"/>{site?.address||"Select a tower to explore"}</p></div></div><Link to="/projects" className="rounded-full px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">Projects</Link></header>
   <nav aria-label="Project steps" className="mx-auto mb-4 flex max-w-3xl items-center justify-center px-2 sm:mb-6"><div className="flex items-center gap-2 text-blue-700"><span className="grid size-9 place-items-center rounded-full bg-blue-600 text-sm font-bold text-white shadow-lg shadow-blue-600/25">1</span><span className="hidden text-sm font-semibold sm:block">Select Wing</span></div><span className="mx-3 h-px min-w-6 flex-1 bg-blue-300 sm:mx-6"/><div className="flex items-center gap-2 text-slate-500"><span className="grid size-9 place-items-center rounded-full border border-slate-300 bg-white text-sm font-semibold">2</span><span className="hidden text-sm sm:block">View Availability</span></div><span className="mx-3 h-px min-w-6 flex-1 bg-slate-300 sm:mx-6"/><div className="flex items-center gap-2 text-slate-500"><span className="grid size-9 place-items-center rounded-full border border-slate-300 bg-white text-sm font-semibold">3</span><span className="hidden text-sm sm:block">Check Details</span></div></nav>
   {error&&<p className="mb-3 rounded-xl border border-red-200 bg-white p-4 text-sm text-red-700">{error}</p>}
   {site&&<section className={`project-scene relative isolate h-[68vh] min-h-[410px] max-h-[790px] overflow-hidden rounded-[26px] border border-white/80 bg-transparent shadow-2xl shadow-blue-950/15 sm:min-h-[530px] lg:min-h-[620px] ${choosing!==null?"project-scene-zoom":""}`} style={choosing!==null?{"--scene-focus-x":`${((wings.findIndex(wing=>wing.id===choosing)+.5)/Math.max(wings.length,1))*100}%`} as CSSProperties:undefined}>
    {showPhoto?<div className="project-architecture-enter absolute inset-0 z-0"><img src={photo} alt={`${site.name} aerial project view`} onError={()=>setFailedPhoto(photo||"")} className="project-architecture-image h-full w-full object-cover"/></div>:<div className="project-satellite-ground absolute inset-0 z-0"><div className="satellite-park satellite-park-one"/><div className="satellite-park satellite-park-two"/><div className="satellite-road satellite-road-one"/><div className="satellite-road satellite-road-two"/><div className="satellite-path"/></div>}
    <div className="absolute inset-0 z-[1] bg-gradient-to-b from-sky-900/5 via-transparent to-slate-950/25"/>
    {!showPhoto&&<div className="project-tower-row absolute inset-x-0 bottom-[10%] z-[2] flex h-[78%] items-center justify-center gap-3 px-4 sm:gap-8 sm:px-12">{wings.slice(0,5).map((wing,index)=>{const selected=hovered===wing.id||choosing===wing.id;const dimmed=(hovered!==null||choosing!==null)&&!selected;return <div key={wing.id} className={`tower-rise tower-architecture relative ${selected?"tower-selected":""} ${dimmed?"tower-dimmed":""}`} style={{animationDelay:`${index*120}ms`}}><div className="satellite-building-roof"><div className="satellite-roof-core"><div className="satellite-roof-grid">{Array.from({length:24},(_,i)=><span key={i}/>)}</div><div className="satellite-roof-equipment"><i/><i/><i/></div></div><div className="satellite-roof-annex satellite-roof-annex-one"/><div className="satellite-roof-annex satellite-roof-annex-two"/><div className="satellite-roof-shadow"/></div><div className="satellite-tower-base"><span/><span/><span/></div></div>})}</div>}
    {wings.map((wing,index)=>{const width=100/Math.max(wings.length,1);const active=hovered===wing.id||choosing===wing.id;const dimmed=(hovered!==null||choosing!==null)&&!active;const label=/\bwing\b/i.test(wing.name)?wing.name:`${wing.name} Wing`;return <button key={wing.id} type="button" aria-label={`Select ${label}`} onMouseEnter={()=>setHovered(wing.id)} onMouseLeave={()=>setHovered(null)} onFocus={()=>setHovered(wing.id)} onBlur={()=>setHovered(null)} onClick={()=>openWing(wing)} className={`project-wing-hotspot absolute inset-y-[13%] z-10 flex flex-col items-center transition-all duration-300 ${dimmed?"opacity-45":"opacity-100"} ${active?"project-wing-focused":""}`} style={{left:`${index*width}%`,width:`${width}%`}}><span className={`project-wing-label mt-1 rounded-full px-4 py-2 text-sm font-bold shadow-xl transition-all duration-300 sm:mt-2 sm:px-6 sm:py-2.5 sm:text-base ${active?"scale-110 bg-blue-600 text-white":"bg-white/95 text-slate-900"}`}>{label}</span><span className={`mt-1 size-0 border-x-[10px] border-t-[12px] border-x-transparent ${active?"border-t-blue-600":"border-t-white/95"}`}/><span className="sr-only">{wing.total_floors} floors</span></button>})}
    <div className="pointer-events-none absolute inset-x-0 bottom-0 z-20 flex justify-center px-3 pb-4 sm:pb-6"><div className="rounded-full border border-white/70 bg-white/90 px-4 py-2.5 text-xs font-medium text-slate-700 shadow-lg backdrop-blur sm:px-6 sm:py-3 sm:text-sm">Choose a wing to view available units</div></div>
   </section>}
   {!loading&&!error&&wings.length===0&&<p className="mt-3 rounded-xl bg-white/85 p-4 text-sm text-slate-600">No towers have been added to this project yet.</p>}
  </div>
 </div>
}
