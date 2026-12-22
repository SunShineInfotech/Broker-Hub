import { useEffect, useRef, useState } from "react";
import { activityEvent } from "@/lib/api-activity";
import { SkylineLoader } from "@/components/ui/skyline-loader";

export function ApiLoadingIndicator() {
  const [visible, setVisible] = useState(false);
  const [takingLong, setTakingLong] = useState(false);
  const shownAt = useRef(0);
  const visibleRef = useRef(false);
  const timers = useRef<{ show?: ReturnType<typeof setTimeout>; hide?: ReturnType<typeof setTimeout>; long?: ReturnType<typeof setTimeout> }>({});

  useEffect(() => {
    const onActivity = (event: Event) => {
      const next = (event as CustomEvent<{ active: number }>).detail.active;
      if (next > 0) {
        if (timers.current.hide) clearTimeout(timers.current.hide);
        timers.current.hide = undefined;
        if (!visibleRef.current && !timers.current.show) {
          timers.current.show = setTimeout(() => {
            timers.current.show = undefined;
            shownAt.current = Date.now();
            visibleRef.current = true;
            setVisible(true);
          }, 180);
        }
        if (!timers.current.long) timers.current.long = setTimeout(() => setTakingLong(true), 4500);
        return;
      }
      if (timers.current.show) clearTimeout(timers.current.show);
      timers.current.show = undefined;
      if (timers.current.long) clearTimeout(timers.current.long);
      timers.current.long = undefined;
      setTakingLong(false);
      const remaining = Math.max(0, 420 - (Date.now() - shownAt.current));
      timers.current.hide = setTimeout(() => {
        timers.current.hide = undefined;
        visibleRef.current = false;
        setVisible(false);
      }, remaining);
    };
    window.addEventListener(activityEvent, onActivity);
    return () => {
      window.removeEventListener(activityEvent, onActivity);
      Object.values(timers.current).forEach(timer => timer && clearTimeout(timer));
    };
  }, []);

  if (!visible) return null;
  return (
    <div className="skyline-loader-overlay skyline-loader-overlay-soft" role="status" aria-live="polite" aria-atomic="true">
      <div className="skyline-loader-glass skyline-loader-glass-wide">
        <SkylineLoader label={takingLong ? "Still working…" : "Loading your workspace"} />
        <p className="skyline-loader-hint">{takingLong ? "Your data is taking a little longer to load." : "Fetching the latest information securely."}</p>
      </div>
    </div>
  );
}
