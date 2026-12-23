import { Copy } from "lucide-react";
import { Button } from "@/components/ui/button";
export function CopyMobileButton({mobile,onCopy}:{mobile:string;onCopy:(value:string)=>void}){
 return <Button type="button" variant="ghost" size="sm" className="mt-1 h-7 px-2 text-xs" disabled={!mobile.trim()} onClick={()=>onCopy(mobile)}><Copy className="size-3"/>Copy mobile</Button>;
}
