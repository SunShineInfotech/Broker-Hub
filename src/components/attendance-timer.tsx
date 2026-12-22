import { createContext, useContext, useEffect, useState, type ReactNode } from "react";
import { Clock3 } from "lucide-react";

type TimerRow = { check_in_at: string | null; check_out_at: string | null } | null;
type TimerContextValue = { row: TimerRow; setRow: (row: TimerRow) => void };
const AttendanceTimerContext = createContext<TimerContextValue | null>(null);

export function AttendanceTimerProvider({ children }: { children: ReactNode }) {
  const [row, setRow] = useState<TimerRow>(null);
  return <AttendanceTimerContext.Provider value={{ row, setRow }}>{children}</AttendanceTimerContext.Provider>;
}

export function useAttendanceTimer() {
  const value = useContext(AttendanceTimerContext);
  if (!value) throw new Error("AttendanceTimerProvider is missing");
  return value;
}

const toTimestamp = (value: string) => new Date(value.replace(" ", "T") + (value.includes("+") || value.endsWith("Z") ? "" : "+05:30")).getTime();

export function AttendanceTimer({ className = "" }: { className?: string }) {
  const { row } = useAttendanceTimer();
  const [now, setNow] = useState(0);
  useEffect(() => {
    if (!row?.check_in_at || row.check_out_at) return;
    const tick = () => setNow(Date.now());
    tick();
    const interval = window.setInterval(tick, 1000);
    return () => window.clearInterval(interval);
  }, [row?.check_in_at, row?.check_out_at]);
  const start = row?.check_in_at ? toTimestamp(row.check_in_at) : 0;
  const end = row?.check_out_at ? toTimestamp(row.check_out_at) : now;
  const elapsed = start && end ? Math.max(0, Math.floor((end - start) / 1000)) : 0;
  const hours = String(Math.floor(elapsed / 3600)).padStart(2, "0");
  const minutes = String(Math.floor((elapsed % 3600) / 60)).padStart(2, "0");
  const seconds = String(elapsed % 60).padStart(2, "0");
  const running = Boolean(row?.check_in_at && !row.check_out_at);
  return <div className={`flex items-center gap-3 rounded-xl border bg-background px-4 py-2 shadow-sm ${className}`} role="timer" aria-label={`Working hours ${hours}:${minutes}:${seconds}`}><span className="flex size-9 items-center justify-center rounded-full bg-primary/10 text-primary"><Clock3 className="size-4"/></span><div><p className="text-xs font-medium text-muted-foreground">Working hours</p><p className="font-mono text-lg font-semibold tabular-nums">{hours}:{minutes}:{seconds}</p></div><span className={`ml-1 size-2 rounded-full ${running ? "animate-pulse bg-emerald-500" : "bg-muted-foreground/40"}`} aria-label={running ? "Timer running" : "Timer stopped"}/></div>;
}
