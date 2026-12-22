import { useCallback, useEffect, useMemo, useState } from "react";
import { ExternalLink, Image as ImageIcon, Search } from "lucide-react";
import { toast } from "sonner";
import { useEmployeeSession } from "@/components/trackdesk-app";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";
import { Switch } from "@/components/ui/switch";
import { ExportButton } from "@/components/ui/export-button";
import { FullScreenLoader } from "@/components/ui/full-screen-loader";
import { AttendanceTimer, useAttendanceTimer } from "@/components/attendance-timer";

type Employee = { id: number; full_name: string; mobile?: string; designation?: string | null };
type Attendance = {
  id: number; company_id: number; employee_id: number; full_name?: string; designation?: string | null; work_date: string;
  check_in_at: string | null; check_in_lat: string | null; check_in_lng: string | null; check_in_image: string | null;
  lunch1_start_at: string | null; lunch1_start_lat: string | null; lunch1_start_lng: string | null; lunch1_start_image: string | null;
  lunch1_stop_at: string | null; lunch1_stop_lat: string | null; lunch1_stop_lng: string | null; lunch1_stop_image: string | null;
  lunch2_start_at: string | null; lunch2_start_lat: string | null; lunch2_start_lng: string | null; lunch2_start_image: string | null;
  lunch2_stop_at: string | null; lunch2_stop_lat: string | null; lunch2_stop_lng: string | null; lunch2_stop_image: string | null;
  check_out_at: string | null; check_out_lat: string | null; check_out_lng: string | null; check_out_image: string | null; check_in_image_url?: string | null; lunch1_start_image_url?: string | null; lunch1_stop_image_url?: string | null; lunch2_start_image_url?: string | null; lunch2_stop_image_url?: string | null; check_out_image_url?: string | null;
  total_minutes: number | null; lunch_minutes: number | null; working_minutes: number | null; is_late: number; attendance_status: number;
};
const base = (import.meta.env["VITE_API_URL"] || "").replace(/\/+$/, "");
const localDate = (date = new Date()) => new Intl.DateTimeFormat("en-CA", { timeZone: "Asia/Kolkata", year: "numeric", month: "2-digit", day: "2-digit" }).format(date);
const dateDaysAgo = (days: number) => { const parts = localDate().split("-").map(Number); const date = new Date(Date.UTC(parts[0]!, parts[1]! - 1, parts[2]!)); date.setUTCDate(date.getUTCDate() - days); return date.toISOString().slice(0, 10); };
const timeText = (value: string | null) => value ? new Intl.DateTimeFormat("en-IN", { timeZone: "Asia/Kolkata", hour: "2-digit", minute: "2-digit", hour12: true }).format(new Date(value.replace(" ", "T") + (value.includes("+") || value.endsWith("Z") ? "" : "+05:30"))) : "—";
const dateText = (value: string) => new Intl.DateTimeFormat("en-IN", { timeZone: "Asia/Kolkata", dateStyle: "medium" }).format(new Date(`${value}T00:00:00+05:30`));
const durationText = (value: number | null) => value == null ? "—" : `${Math.floor(value / 60)}h ${value % 60}m`;
const statusText = (status: number | null) => status === 1 ? "Full day" : status === 2 ? "Half day" : status === 3 ? "Short day" : "In progress";
const eventFields = [
  ["Check in", "check_in"], ["Break 1 start", "lunch1_start"], ["Break 1 end", "lunch1_stop"],
  ["Break 2 start", "lunch2_start"], ["Break 2 end", "lunch2_stop"], ["Check out", "check_out"],
] as const;
type Step = typeof eventFields[number][1];

async function api(data: Record<string, unknown>) {
  if (!base) throw new Error("VITE_API_URL is not configured");
  let response: Response;
  try { response = await fetch(`${base}/attendance.php`, { method: "POST", headers: { "Content-Type": "application/json" }, body: JSON.stringify(data) }); }
  catch { throw new Error("Could not connect to attendance API"); }
  const raw = await response.text();
  let result: any;
  try { result = JSON.parse(raw); } catch { throw new Error(raw.replace(/<[^>]*>/g, " ").replace(/\s+/g, " ").trim().slice(0, 240) || "Attendance API returned invalid data"); }
  if (!response.ok || result.status !== "success") throw new Error(result.message || "Attendance request failed");
  return result;
}

function stepValues(row: Attendance | null, step: Step) {
  const key = step === "check_in" ? "check_in" : step === "check_out" ? "check_out" : step;
  return {
    at: row?.[`${key}_at` as keyof Attendance] as string | null | undefined,
    lat: row?.[`${key}_lat` as keyof Attendance] as string | null | undefined,
    lng: row?.[`${key}_lng` as keyof Attendance] as string | null | undefined,
    image: row?.[`${key}_image` as keyof Attendance] as string | null | undefined,
    imageUrl: row?.[`${key}_image_url` as keyof Attendance] as string | null | undefined,
  };
}
function AttendanceEvent({ row, step }: { row: Attendance | null; step: Step }) {
  const value = stepValues(row, step);
  const time = value.at ? timeText(value.at) : "—";
  const hasLocation = Boolean(value.lat && value.lng);
  const hasImage = Boolean(value.image);
  const content = <span className="inline-flex items-center gap-1.5">{time}{hasLocation && <ExternalLink className="h-3.5 w-3.5" aria-label="Open location"/>}</span>;
  return <div className="whitespace-nowrap text-sm">{value.at ? <span className="inline-flex items-center gap-2"><a className="font-medium text-primary underline-offset-4 hover:underline" href={hasLocation ? `https://www.google.com/maps?q=${encodeURIComponent(`${value.lat},${value.lng}`)}` : undefined} target={hasLocation ? "_blank" : undefined} rel={hasLocation ? "noreferrer" : undefined} onClick={event=>{if(!hasLocation)event.preventDefault()}}>{content}</a>{hasImage&&<button type="button" title="Open attendance image" aria-label="Open attendance image" className="text-muted-foreground hover:text-foreground" onClick={()=>window.open(value.imageUrl || "","_blank","popup,width=900,height=700,noopener,noreferrer")}><ImageIcon className="h-4 w-4"/></button>}</span> : <span className="text-muted-foreground">—</span>}</div>;
}

function ActionButtons({ employeeId, row, disabled, run }: { employeeId: number; row: Attendance | null; disabled: boolean; run: (employeeId: number, action: Step) => void }) {
  const checkedIn = Boolean(row?.check_in_at), checkedOut = Boolean(row?.check_out_at);
  const firstStarted = Boolean(row?.lunch1_start_at), firstDone = Boolean(row?.lunch1_stop_at);
  const secondStarted = Boolean(row?.lunch2_start_at), secondDone = Boolean(row?.lunch2_stop_at);
  const steps: { key: Step; label: string; enabled: boolean; done: boolean }[] = [
    { key: "check_in", label: "Check in", enabled: !checkedIn, done: checkedIn },
    { key: "lunch1_start", label: "Break 1 start", enabled: checkedIn && !checkedOut && !firstStarted, done: firstStarted },
    { key: "lunch1_stop", label: "Break 1 stop", enabled: checkedIn && !checkedOut && firstStarted && !firstDone, done: firstDone },
    { key: "lunch2_start", label: "Break 2 start", enabled: checkedIn && !checkedOut && firstDone && !secondStarted, done: secondStarted },
    { key: "lunch2_stop", label: "Break 2 stop", enabled: checkedIn && !checkedOut && secondStarted && !secondDone, done: secondDone },
    { key: "check_out", label: "Check out", enabled: checkedIn && !checkedOut && !(firstStarted && !firstDone) && !(secondStarted && !secondDone), done: checkedOut },
  ];
  return <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">{steps.map(step=><div key={step.key} className="flex min-w-0 items-center justify-between gap-3 rounded-xl border border-border/70 bg-background px-3 py-2.5 shadow-sm"><div className="min-w-0"><p className="text-xs font-medium text-muted-foreground">{step.label}</p><p className="truncate text-sm font-semibold">{step.done?timeText(stepValues(row,step.key).at||null):step.enabled?"Ready":"Waiting"}</p></div>{!step.done&&<Button className="shrink-0" size="sm" variant="outline" disabled={disabled||!step.enabled} onClick={()=>run(employeeId,step.key)}>{step.label}</Button>}</div>)}</div>;
}

function RecordEvents({ row }: { row: Attendance | null }) {
  return <div className="grid grid-cols-2 gap-x-4 gap-y-2 sm:grid-cols-3">{eventFields.map(([label, step])=><div key={step}><p className="text-[11px] text-muted-foreground">{label}</p><AttendanceEvent row={row} step={step}/></div>)}</div>;
}

export function MyAttendancePage() {
  const employee = useEmployeeSession();
  const { setRow: setTimerRow } = useAttendanceTimer();
  const companyId = Number(employee?.["company_id"]), employeeId = Number(employee?.["id"]);
  const [range, setRange] = useState({ start: dateDaysAgo(29), end: localDate() });
  const [rows, setRows] = useState<Attendance[]>([]);
  const [loading, setLoading] = useState(false), [busy, setBusy] = useState(false), [error, setError] = useState("");
  const load = useCallback(async () => {
    if (!companyId || !employeeId) { setError("Employee session is missing. Sign in again."); return; }
    setLoading(true); setError("");
    try { const result = await api({ type: 3, company_id: companyId, employee_id: employeeId, target_employee_id: employeeId, start_date: range.start, end_date: range.end }); setRows(result.data || []); }
    catch (err) { setError(err instanceof Error ? err.message : "Unable to load attendance"); }
    finally { setLoading(false); }
  }, [companyId, employeeId, range.start, range.end]);
  useEffect(() => { void load(); }, [load]);
  const today = rows.find(row => row.work_date === localDate()) || null;
  useEffect(() => { setTimerRow(today); return () => setTimerRow(null); }, [setTimerRow, today]);
  const run = async (_id: number, action: Step) => {
    setBusy(true); try { await api({ type: 1, company_id: companyId, employee_id: employeeId, action }); toast.success("Attendance updated"); await load(); }
    catch (err) { toast.error(err instanceof Error ? err.message : "Attendance update failed"); }
    finally { setBusy(false); }
  };
  const report = rows.map(row=>({Date:row.work_date,"Check in":row.check_in_at,"Break 1 start":row.lunch1_start_at,"Break 1 end":row.lunch1_stop_at,"Break 2 start":row.lunch2_start_at,"Break 2 end":row.lunch2_stop_at,"Check out":row.check_out_at,"Total minutes":row.total_minutes,"Break minutes":row.lunch_minutes,"Working minutes":row.working_minutes,"Status":statusText(row.attendance_status)}));
  return <>{loading&&<FullScreenLoader label="Loading attendance…"/>}<header className="mb-6 flex flex-wrap items-center justify-between gap-4"><div className="md:hidden"><AttendanceTimer/></div></header><section className="mb-5 rounded-xl border border-l-4 border-l-rose-800 bg-card p-4 shadow-sm sm:p-5"><div className="mb-4 flex flex-wrap items-center justify-between gap-3"><div><h2 className="font-semibold">Today · {dateText(localDate())}</h2><p className="mt-1 text-sm text-muted-foreground">{today?.check_in_at?`Checked in ${timeText(today.check_in_at)}`:"Record your attendance steps below"}</p></div><span className="rounded-full bg-muted px-3 py-1 text-xs font-medium text-muted-foreground">{today?.check_out_at?"Day completed":today?.check_in_at?"Checked in":"Not checked in"}</span></div><ActionButtons employeeId={employeeId} row={today} disabled={busy||!companyId||!employeeId} run={run}/></section><section className="rounded-xl border bg-card"><div className="flex flex-wrap items-end justify-between gap-3 border-b p-4"><div><h2 className="font-semibold">Attendance history</h2><p className="mt-1 text-xs text-muted-foreground">{rows.length} records</p></div><div className="flex flex-wrap items-end gap-2"><label className="grid gap-1 text-xs">Start date<Input type="date" value={range.start} max={range.end} onChange={e=>setRange(v=>({...v,start:e.target.value}))}/></label><label className="grid gap-1 text-xs">End date<Input type="date" value={range.end} max={localDate()} onChange={e=>setRange(v=>({...v,end:e.target.value}))}/></label><Button onClick={()=>void load()} disabled={loading}><Search className="mr-2 h-4 w-4"/>Search</Button><ExportButton rows={report} filename="my-attendance"/></div></div>{error&&<p className="p-4 text-sm text-destructive">{error}</p>}<div className="space-y-3 p-3 md:hidden">{rows.map(row=><article key={row.id} className="rounded-lg border p-4"><div className="mb-3 flex items-start justify-between"><div><h3 className="font-semibold">{dateText(row.work_date)}</h3><p className="text-xs text-muted-foreground">{row.is_late?"Late check in":"On time"}</p></div><span className="rounded-full bg-muted px-2 py-1 text-xs">{statusText(row.attendance_status)}</span></div><RecordEvents row={row}/><div className="mt-3 grid grid-cols-3 gap-2 border-t pt-3 text-xs"><span>Total {durationText(row.total_minutes)}</span><span>Break {durationText(row.lunch_minutes)}</span><span>Work {durationText(row.working_minutes)}</span></div></article>)}</div><div className="hidden overflow-x-auto md:block"><table className="w-full min-w-[1120px] text-left text-sm"><thead className="bg-muted text-xs uppercase text-muted-foreground"><tr>{["Date","Check in","Break 1 start","Break 1 end","Break 2 start","Break 2 end","Check out","Total","Break","Working","Status"].map(v=><th key={v} className="whitespace-nowrap p-3">{v}</th>)}</tr></thead><tbody className="divide-y">{rows.map(row=><tr key={row.id}><td className="whitespace-nowrap p-3">{dateText(row.work_date)}</td>{eventFields.map(([,step])=><td className="p-3" key={step}><AttendanceEvent row={row} step={step}/></td>)}<td className="whitespace-nowrap p-3">{durationText(row.total_minutes)}</td><td className="whitespace-nowrap p-3">{durationText(row.lunch_minutes)}</td><td className="whitespace-nowrap p-3">{durationText(row.working_minutes)}</td><td className="p-3">{statusText(row.attendance_status)}{row.is_late?" · Late":""}</td></tr>)}</tbody></table></div>{!rows.length&&!error&&<p className="p-10 text-center text-muted-foreground">No attendance records in this date range.</p>}</section></>;
}

function AttendanceTeamPage({ todayOnly }: { todayOnly: boolean }) {
  const employee = useEmployeeSession();
  const companyId = Number(employee?.["company_id"]), employeeId = Number(employee?.["id"]);
  const today = localDate();
  const [employees, setEmployees] = useState<Employee[]>([]), [rows, setRows] = useState<Attendance[]>([]);
  const [canManage, setCanManage] = useState(false), [selected, setSelected] = useState("all");
  const [range, setRange] = useState({ start: dateDaysAgo(29), end: today });
  const [loading, setLoading] = useState(false), [busyId, setBusyId] = useState<number|null>(null), [searched, setSearched] = useState(todayOnly), [error, setError] = useState("");
  const loadEmployees = useCallback(async()=>{
    if(!companyId||!employeeId){setError("Employee session is missing. Sign in again.");return;}
    try { const result=await api({type:5,company_id:companyId,employee_id:employeeId});setEmployees(result.data||[]);setCanManage(Boolean(result.can_manage)); }
    catch(err){setError(err instanceof Error?err.message:"Unable to load company employees");}
  },[companyId,employeeId]);
  const search = useCallback(async(start=range.start,end=range.end,target=selected)=>{
    if(!companyId||!employeeId)return;
    setLoading(true);setError("");
    try { const result=await api({type:3,company_id:companyId,employee_id:employeeId,start_date:start,end_date:end,...(target!=="all"?{target_employee_id:Number(target)}:{})});setRows(result.data||[]);setCanManage(Boolean(result.can_manage));setSearched(true); }
    catch(err){setError(err instanceof Error?err.message:"Unable to load attendance");}
    finally{setLoading(false);}
  },[companyId,employeeId,range.start,range.end,selected]);
  useEffect(()=>{void loadEmployees();},[loadEmployees]);
  useEffect(()=>{if(todayOnly)void search(today,today,"all");},[todayOnly,search,today]);
  const run = async(targetId:number,action:Step)=>{
    setBusyId(targetId);try{await api({type:1,company_id:companyId,employee_id:employeeId,target_employee_id:targetId,action});toast.success("Attendance step recorded");await search(todayOnly?today:range.start,todayOnly?today:range.end,selected);}
    catch(err){toast.error(err instanceof Error?err.message:"Could not update attendance");}finally{setBusyId(null);}
  };
  const rowByEmployee=useMemo(()=>new Map(rows.map(row=>[Number(row.employee_id),row])),[rows]);
  const shownEmployees=employees.filter(item=>selected==="all"||item.id===Number(selected));
  const exportRows=rows.map(row=>({Employee:row.full_name,Date:row.work_date,"Check in":row.check_in_at,"Break 1 start":row.lunch1_start_at,"Break 1 end":row.lunch1_stop_at,"Break 2 start":row.lunch2_start_at,"Break 2 end":row.lunch2_stop_at,"Check out":row.check_out_at,"Total minutes":row.total_minutes,"Break minutes":row.lunch_minutes,"Working minutes":row.working_minutes,Status:statusText(row.attendance_status)}));
  return <>{loading&&<FullScreenLoader label={todayOnly?"Loading today’s attendance…":"Searching attendance…"}/>}<header className="mb-6"><h1 className="text-2xl font-semibold">{todayOnly?"Today’s Attendance":"Attendance"}</h1><p className="mt-1 text-sm text-muted-foreground">{todayOnly?`Attendance steps for ${dateText(today)}.`:"Review employee attendance for a selected date range."}</p></header><section className="rounded-xl border bg-card"><div className="flex flex-wrap items-end justify-between gap-3 border-b p-4">{todayOnly?<div className="flex flex-wrap items-end gap-3"><div><h2 className="font-semibold">Today · {dateText(today)}</h2><p className="mt-1 text-xs text-muted-foreground">{employees.length} employees in your reporting team</p></div><label className="grid min-w-48 gap-1 text-xs">Employee<Select value={selected} onValueChange={value=>{setSelected(value);void search(today,today,value)}}><SelectTrigger><SelectValue placeholder="Select employee"/></SelectTrigger><SelectContent><SelectItem value="all">All reporting team</SelectItem>{employees.map(item=><SelectItem value={String(item.id)} key={item.id}>{item.full_name}</SelectItem>)}</SelectContent></Select></label></div>:<><div className="flex flex-wrap items-end gap-2"><label className="grid min-w-48 gap-1 text-xs">Employee<Select value={selected} onValueChange={setSelected}><SelectTrigger><SelectValue placeholder="Select employee"/></SelectTrigger><SelectContent><SelectItem value="all">All employees</SelectItem>{employees.map(item=><SelectItem value={String(item.id)} key={item.id}>{item.full_name}</SelectItem>)}</SelectContent></Select></label><label className="grid gap-1 text-xs">Start date<Input type="date" value={range.start} max={range.end} onChange={e=>setRange(v=>({...v,start:e.target.value}))}/></label><label className="grid gap-1 text-xs">End date<Input type="date" value={range.end} max={today} onChange={e=>setRange(v=>({...v,end:e.target.value}))}/></label><Button onClick={()=>void search()} disabled={loading}><Search className="mr-2 h-4 w-4"/>Search</Button></div><ExportButton rows={exportRows} filename="attendance"/></>}{todayOnly&&<ExportButton rows={exportRows} filename="todays-attendance"/>}</div>{error&&<p className="p-4 text-sm text-destructive">{error}</p>}{todayOnly&&!canManage&&!error&&<p className="p-4 text-sm text-muted-foreground">You can view company attendance but do not have permission to update another employee’s record.</p>}<div className="space-y-3 p-3 md:hidden">{shownEmployees.map(person=>{const row=rowByEmployee.get(person.id)||null;return <article key={person.id} className="rounded-lg border p-4"><div className="mb-3 flex items-start justify-between gap-3"><div><h2 className="font-semibold">{person.full_name}</h2><p className="text-xs text-muted-foreground">{person.designation||person.mobile||`Employee #${person.id}`}</p></div><span className="rounded-full bg-muted px-2 py-1 text-xs">{row?statusText(row.attendance_status):"Not checked in"}</span></div>{row?<><RecordEvents row={row}/><div className="mt-3 grid grid-cols-3 gap-2 border-t pt-3 text-xs"><span>Total {durationText(row.total_minutes)}</span><span>Break {durationText(row.lunch_minutes)}</span><span>Work {durationText(row.working_minutes)}</span></div></>:<p className="text-sm text-muted-foreground">No attendance record for today.</p>}{todayOnly&&canManage&&<div className="mt-4 overflow-x-auto border-t pt-3"><ActionButtons employeeId={person.id} row={row} disabled={busyId!==null} run={run}/></div>}</article>})}{!todayOnly&&searched&&rows.length===0&&<p className="p-10 text-center text-muted-foreground">No attendance records found.</p>}</div><div className="hidden overflow-x-auto md:block"><table className={`w-full ${todayOnly?"min-w-[1650px]":"min-w-[1450px]"} text-left text-sm`}><thead className="bg-muted text-xs uppercase text-muted-foreground"><tr>{["Employee",...(todayOnly?[]:["Date"]),"Check in","Break 1 start","Break 1 end","Break 2 start","Break 2 end","Check out","Total","Break","Working","Status",...(todayOnly&&canManage?["Attendance actions"]:[])].map(label=><th key={label} className="whitespace-nowrap p-3">{label}</th>)}</tr></thead><tbody className="divide-y">{todayOnly?shownEmployees.map(person=>{const row=rowByEmployee.get(person.id)||null;return <tr key={person.id}><td className="p-3"><span className="font-medium">{person.full_name}</span><span className="mt-0.5 block text-xs text-muted-foreground">{person.designation||person.mobile||`#${person.id}`}</span></td>{eventFields.map(([,step])=><td className="p-3" key={step}><AttendanceEvent row={row} step={step}/></td>)}<td className="p-3">{durationText(row?.total_minutes??null)}</td><td className="p-3">{durationText(row?.lunch_minutes??null)}</td><td className="p-3">{durationText(row?.working_minutes??null)}</td><td className="p-3">{row?statusText(row.attendance_status):"Not checked in"}</td>{canManage&&<td className="max-w-[720px] overflow-x-auto p-3"><ActionButtons employeeId={person.id} row={row} disabled={busyId!==null} run={run}/></td>}</tr>}):rows.map(row=><tr key={row.id}><td className="p-3"><span className="font-medium">{row.full_name}</span><span className="mt-0.5 block text-xs text-muted-foreground">{row.designation||`Employee #${row.employee_id}`}</span></td><td className="whitespace-nowrap p-3">{dateText(row.work_date)}</td>{eventFields.map(([,step])=><td className="p-3" key={step}><AttendanceEvent row={row} step={step}/></td>)}<td className="p-3">{durationText(row.total_minutes)}</td><td className="p-3">{durationText(row.lunch_minutes)}</td><td className="p-3">{durationText(row.working_minutes)}</td><td className="p-3">{statusText(row.attendance_status)}{row.is_late?" · Late":""}</td></tr>)}</tbody></table></div>{!todayOnly&&!searched&&<p className="p-10 text-center text-muted-foreground">Choose an employee or date range and click Search.</p>}{!todayOnly&&searched&&rows.length===0&&!error&&<p className="p-10 text-center text-muted-foreground">No attendance records found.</p>}{todayOnly&&employees.length===0&&!error&&<p className="p-10 text-center text-muted-foreground">No active employees found.</p>}</section></>;
}

export function AttendanceRangePage(){return <AttendanceTeamPage todayOnly={false}/>;}
export function TodaysAttendancePage(){return <AttendanceTeamPage todayOnly/>;}
