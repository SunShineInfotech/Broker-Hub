import { useEffect, useState } from "react";
import { Button } from "@/components/ui/button";
export function TemporaryIssue(){
 const [visible,setVisible]=useState(false);
 useEffect(()=>{const show=()=>setVisible(true);window.addEventListener("brokerhub:temporary-issue",show);return()=>window.removeEventListener("brokerhub:temporary-issue",show);},[]);
 if(!visible)return null;
 return <div role="alert" className="fixed bottom-4 left-1/2 z-[100] flex w-[min(95vw,520px)] -translate-x-1/2 items-center gap-3 rounded-xl border bg-card p-4 shadow-lg">
 <p className="flex-1 text-sm">We're experiencing a temporary issue. Please click Retry to try again.</p>
 <Button type="button" onClick={()=>window.location.reload()}>Retry</Button></div>;
}
