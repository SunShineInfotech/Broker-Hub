import { SkylineLoader } from "@/components/ui/skyline-loader";

export function FullScreenLoader({ label = "Loading data…" }: { label?: string }) {
  return (
    <div className="skyline-loader-overlay skyline-loader-overlay-page" role="status" aria-live="polite" aria-label={label}>
      <div className="skyline-loader-glass">
        <SkylineLoader label={label} />
      </div>
    </div>
  );
}
