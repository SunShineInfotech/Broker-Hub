"use client";

import * as React from "react";
import * as SelectPrimitive from "@radix-ui/react-select";
import { Check, ChevronDown, ChevronUp } from "lucide-react";

import { Switch } from "@/components/ui/switch";
import { cn } from "@/lib/utils";

const clearValue = "__clear_selection__";
const SelectSettings = React.createContext({ optional: false, hasValue: false });
const Select = ({children,value,defaultValue,onValueChange,required,...props}:React.ComponentProps<typeof SelectPrimitive.Root>) => {
  const [internal,setInternal] = React.useState(defaultValue || "");
  const cleared = React.useRef(false);
  const current = value ?? internal;
  const items:string[] = [];
  const labels:string[] = [];
  const collect = (nodes:React.ReactNode) => React.Children.forEach(nodes, child => {
    if (!React.isValidElement<{value?:string;disabled?:boolean;children?:React.ReactNode}>(child)) return;
    if (child.type === SelectItem) {
      if (child.props.value && !child.props.disabled) {items.push(child.props.value);labels.push(String(child.props.children).trim().toLowerCase());}
    } else collect(child.props.children);
  });
  collect(children);
  const signature=items.join("\u0000");
  React.useEffect(()=>{
    if (!current && !cleared.current && items.length===1) {
      const next=items[0];
      if (next) {setInternal(next);onValueChange?.(next);}
    }
  },[signature,current]);
  if(items.length===2&&labels.includes("active")&&labels.includes("inactive")){
    const active=items[labels.indexOf("active")]!,inactive=items[labels.indexOf("inactive")]!;
    return <div className="flex items-center gap-2"><Switch aria-label="Active status" checked={current===active} disabled={props.disabled} onCheckedChange={checked=>{const next=checked?active:inactive;setInternal(next);onValueChange?.(next);}}/><span className="text-sm">{current===active?"Active":"Inactive"}</span></div>;
  }
  return <SelectSettings.Provider value={{optional:!required,hasValue:!!current}}>
    <SelectPrimitive.Root {...props} required={required} value={value} defaultValue={defaultValue} onValueChange={next=>{
      cleared.current=next===clearValue;
      const result=next===clearValue?"":next;
      setInternal(result);onValueChange?.(result);
    }}>{children}</SelectPrimitive.Root>
  </SelectSettings.Provider>;
};

const SelectGroup = SelectPrimitive.Group;

const SelectValue = SelectPrimitive.Value;

const SelectTrigger = React.forwardRef<
  React.ElementRef<typeof SelectPrimitive.Trigger>,
  React.ComponentPropsWithoutRef<typeof SelectPrimitive.Trigger>
>(({ className, children, ...props }, ref) => (
  <SelectPrimitive.Trigger
    ref={ref}
    className={cn(
      "flex h-9 w-full items-center justify-between whitespace-nowrap rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-sm ring-offset-background cursor-pointer data-[placeholder]:text-muted-foreground focus:outline-hidden focus:ring-1 focus:ring-ring disabled:cursor-not-allowed disabled:opacity-50 [&>span]:line-clamp-1",
      className,
    )}
    {...props}
  >
    {children}
    <SelectPrimitive.Icon asChild>
      <ChevronDown className="h-4 w-4 opacity-50" />
    </SelectPrimitive.Icon>
  </SelectPrimitive.Trigger>
));
SelectTrigger.displayName = SelectPrimitive.Trigger.displayName;

const SelectScrollUpButton = React.forwardRef<
  React.ElementRef<typeof SelectPrimitive.ScrollUpButton>,
  React.ComponentPropsWithoutRef<typeof SelectPrimitive.ScrollUpButton>
>(({ className, ...props }, ref) => (
  <SelectPrimitive.ScrollUpButton
    ref={ref}
    className={cn("flex cursor-default items-center justify-center py-1", className)}
    {...props}
  >
    <ChevronUp className="h-4 w-4" />
  </SelectPrimitive.ScrollUpButton>
));
SelectScrollUpButton.displayName = SelectPrimitive.ScrollUpButton.displayName;

const SelectScrollDownButton = React.forwardRef<
  React.ElementRef<typeof SelectPrimitive.ScrollDownButton>,
  React.ComponentPropsWithoutRef<typeof SelectPrimitive.ScrollDownButton>
>(({ className, ...props }, ref) => (
  <SelectPrimitive.ScrollDownButton
    ref={ref}
    className={cn("flex cursor-default items-center justify-center py-1", className)}
    {...props}
  >
    <ChevronDown className="h-4 w-4" />
  </SelectPrimitive.ScrollDownButton>
));
SelectScrollDownButton.displayName = SelectPrimitive.ScrollDownButton.displayName;

const SelectContent = React.forwardRef<
  React.ElementRef<typeof SelectPrimitive.Content>,
  React.ComponentPropsWithoutRef<typeof SelectPrimitive.Content>
>(({ className, children, position = "popper", ...props }, ref) => {
  const settings=React.useContext(SelectSettings);
  const [search,setSearch]=React.useState("");
  const searchRef=React.useRef<HTMLInputElement>(null);
  React.useEffect(()=>{const timer=window.setTimeout(()=>searchRef.current?.focus(),40);return()=>window.clearTimeout(timer);},[]);
  const matches=(node:React.ReactNode):React.ReactNode=>React.Children.map(node,child=>{
    if(!React.isValidElement<{children?:React.ReactNode}>(child))return child;
    if(child.type===SelectItem)return String(child.props.children??"").toLowerCase().includes(search.toLowerCase())?child:null;
    return child.props.children?React.cloneElement(child,{},matches(child.props.children)):child;
  });

  return (
  <SelectPrimitive.Portal>
    <SelectPrimitive.Content
      ref={ref}
      className={cn(
        "relative z-50 flex max-h-[var(--radix-select-content-available-height)] min-w-[min(15rem,100vw)] flex-col overflow-hidden rounded-xl border border-border bg-popover text-popover-foreground shadow-lg data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:fade-in-0 data-[state=closed]:zoom-out-95 data-[state=open]:zoom-in-95 data-[side=bottom]:slide-in-from-top-2 data-[side=left]:slide-in-from-right-2 data-[side=right]:slide-in-from-left-2 data-[side=top]:slide-in-from-bottom-2 origin-(--radix-select-content-transform-origin)",
        position === "popper" &&
          "data-[side=bottom]:translate-y-1 data-[side=left]:-translate-x-1 data-[side=right]:translate-x-1 data-[side=top]:-translate-y-1",
        className,
      )}
      onKeyDownCapture={event=>{if(event.target!==searchRef.current && event.key.length===1 && !event.ctrlKey && !event.metaKey && !event.altKey){event.preventDefault();event.stopPropagation();setSearch(v=>v+event.key);searchRef.current?.focus();}}}
      position={position}
      {...props}
    >
      <SelectScrollUpButton />
      <SelectPrimitive.Viewport
        className={cn(
          "min-h-0 overflow-y-auto p-1.5",
          position === "popper" &&
            "w-full min-w-[var(--radix-select-trigger-width)]",
        )}
      >
        <input ref={searchRef} aria-label="Search options" placeholder="Search options…" value={search} onChange={e=>setSearch(e.target.value)} onKeyDown={e=>{if(e.key!=="Escape")e.stopPropagation();}} className="sticky top-0 z-10 mb-2 h-9 w-full rounded-lg border border-input bg-background px-3 text-sm outline-none focus:ring-2 focus:ring-ring"/>
        {settings.optional && settings.hasValue && <SelectPrimitive.Item value={clearValue} className="cursor-pointer rounded-sm px-2 py-1.5 text-sm text-muted-foreground focus:bg-accent"><SelectPrimitive.ItemText>Clear selection</SelectPrimitive.ItemText></SelectPrimitive.Item>}
        {matches(children)}
      </SelectPrimitive.Viewport>
      <SelectScrollDownButton />
    </SelectPrimitive.Content>
  </SelectPrimitive.Portal>
  );
});
SelectContent.displayName = SelectPrimitive.Content.displayName;

const SelectLabel = React.forwardRef<
  React.ElementRef<typeof SelectPrimitive.Label>,
  React.ComponentPropsWithoutRef<typeof SelectPrimitive.Label>
>(({ className, ...props }, ref) => (
  <SelectPrimitive.Label
    ref={ref}
    className={cn("px-2 py-1.5 text-sm font-semibold", className)}
    {...props}
  />
));
SelectLabel.displayName = SelectPrimitive.Label.displayName;

const SelectItem = React.forwardRef<
  React.ElementRef<typeof SelectPrimitive.Item>,
  React.ComponentPropsWithoutRef<typeof SelectPrimitive.Item>
>(({ className, children, ...props }, ref) => (
  <SelectPrimitive.Item
    ref={ref}
    className={cn(
      "relative flex w-full cursor-default select-none items-center rounded-lg py-2 pl-3 pr-8 text-sm focus:outline-hidden focus:bg-accent data-[state=checked]:bg-accent data-[state=checked]:font-medium focus:text-accent-foreground data-[disabled]:pointer-events-none data-[disabled]:opacity-50",
      className,
    )}
    {...props}
  >
    <span className="absolute right-2 flex h-3.5 w-3.5 items-center justify-center">
      <SelectPrimitive.ItemIndicator>
        <Check className="h-4 w-4" />
      </SelectPrimitive.ItemIndicator>
    </span>
    <SelectPrimitive.ItemText>{children}</SelectPrimitive.ItemText>
  </SelectPrimitive.Item>
));
SelectItem.displayName = SelectPrimitive.Item.displayName;

const SelectSeparator = React.forwardRef<
  React.ElementRef<typeof SelectPrimitive.Separator>,
  React.ComponentPropsWithoutRef<typeof SelectPrimitive.Separator>
>(({ className, ...props }, ref) => (
  <SelectPrimitive.Separator
    ref={ref}
    className={cn("-mx-1 my-1 h-px bg-muted", className)}
    {...props}
  />
));
SelectSeparator.displayName = SelectPrimitive.Separator.displayName;

export {
  Select,
  SelectGroup,
  SelectValue,
  SelectTrigger,
  SelectContent,
  SelectLabel,
  SelectItem,
  SelectSeparator,
  SelectScrollUpButton,
  SelectScrollDownButton,
};
