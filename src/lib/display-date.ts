export function displayDate(value: string | null | undefined, withTime = false, fallback = "—"): string {
  if (!value) return fallback;
  const match = /^(\d{4})-(\d{2})-(\d{2})(?:[T ](\d{2}:\d{2}))?/.exec(value);
  if (!match) return fallback;
  return `${match[3]}-${match[2]}-${match[1]}${withTime && match[4] ? " " + match[4] : ""}`;
}
