export function SkylineLoader({ label = "Loading", compact = false }: { label?: string; compact?: boolean }) {
  return <div className={`skyline-loader ${compact ? "skyline-loader-compact" : ""}`}>
    <svg className="skyline-loader-mark" viewBox="0 0 200 200" role="img" aria-label="TrackDesk loading animation">
      <defs><path id="skyline-loader-top" d="M20,100 A80,80 0 0 1 180,100" /><path id="skyline-loader-bottom" d="M180,100 A80,80 0 0 1 20,100" /></defs>
      <circle cx="100" cy="100" r="80" fill="none" stroke="var(--skyline-secondary)" strokeOpacity=".22" strokeWidth="2" />
      <g className="skyline-loader-orbit"><circle cx="100" cy="100" r="64" fill="none" stroke="var(--skyline-ink)" strokeOpacity=".38" strokeWidth="5" strokeDasharray="1 8.2" /></g>
      <g className="skyline-loader-comet"><circle cx="100" cy="100" r="80" fill="none" stroke="var(--skyline-accent)" strokeWidth="4" strokeLinecap="round" strokeDasharray="150 353" /></g>
      <g className="skyline-loader-bars">
        <rect className="skyline-bar" x="68" y="86" width="8" height="34" rx="2.5" style={{ animationDelay: "0s" }} />
        <rect className="skyline-bar" x="82" y="70" width="8" height="50" rx="2.5" style={{ animationDelay: ".15s" }} />
        <rect className="skyline-bar" x="96" y="56" width="8" height="64" rx="2.5" style={{ animationDelay: ".3s" }} />
        <rect className="skyline-bar" x="110" y="74" width="8" height="46" rx="2.5" style={{ animationDelay: ".45s" }} />
        <rect className="skyline-bar" x="124" y="90" width="8" height="30" rx="2.5" style={{ animationDelay: ".6s" }} />
      </g>
      <rect x="62" y="124" width="76" height="2" rx="1" fill="var(--skyline-secondary)" opacity=".6" />
      <circle className="skyline-node-pulse" cx="20" cy="100" r="6" fill="none" stroke="var(--skyline-secondary)" strokeWidth="1.5" />
      <circle className="skyline-node-pulse skyline-node-delay" cx="180" cy="100" r="6" fill="none" stroke="var(--skyline-secondary)" strokeWidth="1.5" />
      <circle cx="20" cy="100" r="5" fill="var(--skyline-ink)" />
      <circle cx="180" cy="100" r="5" fill="var(--skyline-ink)" />
      <circle className="skyline-dot" r="3.2"><animateMotion dur="2.4s" repeatCount="indefinite"><mpath href="#skyline-loader-top" /></animateMotion></circle>
      <circle className="skyline-dot skyline-dot-secondary" r="2.4"><animateMotion dur="2.4s" begin="-.65s" repeatCount="indefinite"><mpath href="#skyline-loader-bottom" /></animateMotion></circle>
    </svg>
    {!compact && <div className="skyline-loader-caption"><span className="skyline-loader-brand">TRACKDESK</span><span className="skyline-loader-label">{label}</span></div>}
  </div>;
}
