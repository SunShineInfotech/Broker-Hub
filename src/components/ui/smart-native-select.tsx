import * as React from "react";
import { Check, ChevronDown, Search, X } from "lucide-react";
import { Popover, PopoverTrigger, PopoverContent } from "@/components/ui/popover";

export function SmartNativeSelect({children,value,defaultValue,required,onChange,...props}:React.SelectHTMLAttributes<HTMLSelectElement>){
 const ref=React.useRef<HTMLSelectElement>(null);
 const searchRef=React.useRef<HTMLInputElement>(null);
 const [open,setOpen]=React.useState(false),[search,setSearch]=React.useState("");
 const [internal,setInternal]=React.useState(String(defaultValue??""));
 const cleared=React.useRef(false);
 const options:{value:string;label:string;disabled:boolean}[]=[];
 const collect=(nodes:React.ReactNode)=>React.Children.forEach(nodes,child=>{
   if(!React.isValidElement<{value?:string|number;disabled?:boolean;children?:React.ReactNode}>(child))return;
   if(child.type==="option")options.push({value:String(child.props.value??child.props.children??""),label:String(child.props.children??""),disabled:!!child.props.disabled});
   else collect(child.props.children);
 });
 collect(children);
 const current=String(value??internal);
 const available=options.filter(o=>o.value&&!o.disabled);
 const choose=(next:string)=>{
   const el=ref.current;if(!el)return;
   Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype,"value")?.set?.call(el,next);
   el.dispatchEvent(new Event("change",{bubbles:true}));
 };
 const signature=available.map(o=>o.value).join("|");
 React.useEffect(()=>{
   if(!cleared.current&&!current&&available.length===1&&available[0])choose(available[0].value);
 },[signature,current]);
 const labels=available.map(o=>o.label.toLowerCase());
 const active=available.find(o=>o.label.toLowerCase()==="active");
 const inactive=available.find(o=>o.label.toLowerCase()==="inactive");
 const hidden=<select {...props} ref={ref} value={value??internal} required={required} tabIndex={-1} className="sr-only" onChange={e=>{
   cleared.current=e.target.value==="";setInternal(e.target.value);onChange?.(e);
 }}>{!required&&!options.some(o=>o.value==="")&&<option value="">Clear selection</option>}{children}</select>;
 if(available.length===2&&active&&inactive)return <div className="flex items-center gap-2">
   <input type="checkbox" role="switch" aria-label="Active status" checked={current===active.value} disabled={props.disabled} onChange={e=>choose(e.target.checked?active.value:inactive.value)}/>
   <span>{current===active.value?"Active":"Inactive"}</span>{hidden}</div>;
 return <>{hidden}<Popover open={open} onOpenChange={v=>{setOpen(v);if(!v)setSearch("");}}>
 <PopoverTrigger asChild><button type="button" disabled={props.disabled} aria-label={props["aria-label"]||"Select option"} className="flex h-10 w-full items-center justify-between gap-2 rounded-md border border-input bg-background px-3 text-sm disabled:opacity-50">
 <span className="truncate">{options.find(o=>o.value===current)?.label||options.find(o=>!o.value)?.label||"Select option"}</span><ChevronDown className="size-4 shrink-0 opacity-50"/></button></PopoverTrigger>
 <PopoverContent align="start" sideOffset={6} collisionPadding={12}
 className="w-[max(var(--radix-popover-trigger-width),15rem)] max-w-[var(--radix-popover-content-available-width)] overflow-hidden rounded-xl border border-border bg-popover p-0 shadow-lg"
 onOpenAutoFocus={e=>{e.preventDefault();searchRef.current?.focus();}}>
 <div className="border-b border-border p-2.5">
 <div className="flex items-center gap-2 rounded-lg border border-input bg-background px-2.5 focus-within:ring-2 focus-within:ring-ring">
 <Search className="size-4 shrink-0 text-muted-foreground"/>
 <input ref={searchRef} value={search} onChange={e=>setSearch(e.target.value)} placeholder="Search options…" aria-label="Search options" className="h-9 min-w-0 flex-1 bg-transparent text-sm outline-none placeholder:text-muted-foreground"/>
 {search&&<button type="button" aria-label="Clear search" onClick={()=>{setSearch("");searchRef.current?.focus();}}><X className="size-4 text-muted-foreground"/></button>}
 </div></div>
 <div className="max-h-[min(18rem,max(4rem,calc(var(--radix-popover-content-available-height)_-_5rem)))] overflow-y-auto p-1.5">
 {available.filter(o=>o.label.toLowerCase().includes(search.toLowerCase())).map(o=><button type="button" key={o.value} disabled={o.disabled}
 className={`flex w-full items-center justify-between gap-3 rounded-lg px-3 py-2 text-left text-sm outline-none hover:bg-accent hover:text-accent-foreground focus-visible:ring-2 focus-visible:ring-ring ${current===o.value?"bg-accent font-medium text-accent-foreground":""}`}
 onClick={()=>{choose(o.value);setOpen(false);}}><span className="min-w-0 break-words">{o.label}</span>{current===o.value&&<Check className="size-4 shrink-0 text-primary"/>}</button>)}
 {!available.some(o=>o.label.toLowerCase().includes(search.toLowerCase()))&&<p className="px-3 py-5 text-center text-sm text-muted-foreground">No matching options</p>}
 </div>
 {!required&&current&&<div className="border-t border-border p-1.5"><button type="button" className="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm text-muted-foreground hover:bg-accent" onClick={()=>{choose("");setOpen(false);}}><X className="size-4"/>Clear selection</button></div>}
 </PopoverContent></Popover></>;
}
