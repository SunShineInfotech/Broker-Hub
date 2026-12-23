import { useMemo, useState } from "react";
import { Search } from "lucide-react";
import { Checkbox } from "@/components/ui/checkbox";
import { Input } from "@/components/ui/input";
import { cn } from "@/lib/utils";
import {
  actionPermissionPages,
  getPagePermissionSections,
  selectAllExcludedPages,
  type PageAction,
  type PageActions,
  type PagePermissionEntry,
} from "@/lib/page-permissions";

type Props = {
  available?: readonly PagePermissionEntry[];
  selected: readonly string[];
  onChange: (pages: string[]) => void;
  allLabel?: string;
  /** Pass actions and onActionsChange to show Add / Edit / Delete per page */
  actions?: PageActions;
  onActionsChange?: (actions: PageActions) => void;
  /** Pages not shown in the list at all */
  hidePages?: readonly string[];
  /** Section titles the top "Select all" skips (their own section Select all still works) */
  skipSections?: readonly string[];
  /** Section titles picked only by hand: no Select all at all */
  manualSections?: readonly string[];
};

const actionList: [PageAction, string][] = [["add", "Add"], ["edit", "Edit"], ["delete", "Delete"]];

export function PagePermissionPicker({ available, selected, onChange, allLabel = "Select all pages", actions, onActionsChange, hidePages = [], skipSections = [], manualSections = [] }: Props) {
  const [query, setQuery] = useState("");
  const showActions = Boolean(actions && onActionsChange);

  const allSections = useMemo(() => getPagePermissionSections(available)
    .map(section => ({ ...section, pages: section.pages.filter(page => !hidePages.includes(page.page_key)) }))
    .filter(section => section.pages.length > 0), [available, hidePages]);

  const q = query.trim().toLowerCase();
  const sections = q
    ? allSections
      .map(section => section.title.toLowerCase().includes(q) ? section : { ...section, pages: section.pages.filter(page => page.page_label.toLowerCase().includes(q)) })
      .filter(section => section.pages.length > 0)
    : allSections;

  // Companies and Brokers & builders are never picked by "Select all"
  const bulk = (keys: string[]) => keys.filter(key => !selectAllExcludedPages.includes(key));
  const allKeys = allSections.flatMap(section => section.pages.map(page => page.page_key));
  const bulkKeys = bulk(allSections.filter(section => !skipSections.includes(section.title) && !manualSections.includes(section.title)).flatMap(section => section.pages.map(page => page.page_key)));
  const selectedCount = allKeys.filter(key => selected.includes(key)).length;
  const allChecked = bulkKeys.length > 0 && bulkKeys.every(key => selected.includes(key));

  const setActions = (keys: string[], value: boolean) => {
    if (!actions || !onActionsChange) return;
    const next = { ...actions };
    for (const key of keys) {
      if (!actionPermissionPages.includes(key)) continue;
      if (value) next[key] = { add: true, edit: true, delete: true };
      else delete next[key];
    }
    onActionsChange(next);
  };

  const toggle = (keys: string[], checked: boolean) => {
    const keySet = new Set(keys);
    onChange(checked ? [...new Set([...selected, ...keys])] : selected.filter(key => !keySet.has(key)));
    setActions(keys, checked);
  };

  const toggleAction = (key: string, action: PageAction, value: boolean) => {
    if (!actions || !onActionsChange) return;
    onActionsChange({ ...actions, [key]: { ...actions[key], [action]: value } });
  };

  const grid = showActions ? "grid-cols-[minmax(0,1fr)_repeat(4,2.75rem)]" : "grid-cols-[minmax(0,1fr)_2.75rem]";

  return <div className="space-y-3">
    {/* Toolbar */}
    <div className="flex flex-wrap items-center gap-2 rounded-lg border bg-muted/40 p-2">
      <div className="relative min-w-[180px] flex-1">
        <Search className="absolute left-2.5 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
        <Input value={query} onChange={e => setQuery(e.target.value)} placeholder="Search pages" className="h-9 bg-background pl-8" />
      </div>
      <span className="rounded-md bg-background px-2.5 py-1.5 text-xs font-medium text-muted-foreground">
        {selectedCount} / {allKeys.length} pages
      </span>
      <label className="flex h-9 cursor-pointer items-center gap-2 rounded-md border bg-background px-3 text-sm font-medium hover:bg-muted">
        <Checkbox checked={allChecked} onCheckedChange={value => toggle(bulkKeys, value === true)} />
        {allLabel}
      </label>
    </div>

    {/* Masonry columns, so short sections fill the gaps */}
    <div className="gap-3 md:columns-2">
      {sections.map(section => {
        const keys = section.pages.map(page => page.page_key);
        const sectionManual = manualSections.includes(section.title);
        const sectionBulk = sectionManual ? [] : bulk(keys);
        const count = keys.filter(key => selected.includes(key)).length;
        const sectionChecked = sectionBulk.length > 0 && sectionBulk.every(key => selected.includes(key));
        return <section key={section.title} className="mb-3 break-inside-avoid overflow-hidden rounded-lg border bg-card">
          <header className={cn("grid items-center gap-1 border-b bg-muted/60 px-3 py-2", grid)}>
            <div className="flex min-w-0 items-center gap-2">
              <h3 className="truncate text-sm font-semibold">{section.title}</h3>
              <span className={cn("rounded-full px-1.5 text-[11px] font-medium", count ? "bg-primary/10 text-primary" : "bg-muted text-muted-foreground")}>{count}/{keys.length}</span>
            </div>
            <div className="grid place-items-center">
              {sectionBulk.length > 0 && <Checkbox checked={sectionChecked} onCheckedChange={value => toggle(sectionBulk, value === true)} aria-label={`Select all ${section.title}`} title="Select all in section" />}
            </div>
            {showActions && actionList.map(([action, label]) => <span key={action} className="text-center text-[10px] font-semibold uppercase tracking-wide text-muted-foreground">{label}</span>)}
          </header>
          <div className="divide-y">
            {section.pages.map(page => {
              const checked = selected.includes(page.page_key);
              const hasActions = showActions && actionPermissionPages.includes(page.page_key);
              const manual = sectionManual || selectAllExcludedPages.includes(page.page_key);
              return <div key={page.page_key} className={cn("grid items-center gap-1 px-3 py-1.5 text-sm transition-colors hover:bg-muted/50", grid)}>
                <label htmlFor={`pp-${page.page_key}`} className={cn("flex min-w-0 cursor-pointer items-center gap-1.5", !checked && "text-muted-foreground")}>
                  <span className="truncate">{page.page_label}</span>
                  {manual && <span className="shrink-0 rounded bg-amber-500/10 px-1 text-[10px] font-medium text-amber-700 dark:text-amber-400">Manual</span>}
                </label>
                <div className="grid place-items-center">
                  <Checkbox id={`pp-${page.page_key}`} checked={checked} onCheckedChange={value => toggle([page.page_key], value === true)} aria-label={`Allow ${page.page_label}`} />
                </div>
                {showActions && actionList.map(([action, label]) => <div key={action} className="grid place-items-center">
                  {hasActions
                    ? <Checkbox disabled={!checked} checked={checked && actions?.[page.page_key]?.[action] === true} onCheckedChange={value => toggleAction(page.page_key, action, value === true)} aria-label={`${label} ${page.page_label}`} />
                    : <span className="text-xs text-muted-foreground/40">–</span>}
                </div>)}
              </div>;
            })}
          </div>
        </section>;
      })}
    </div>

    {!allSections.length && <p className="rounded-lg border border-dashed p-6 text-center text-sm text-muted-foreground">No pages have been enabled for this company.</p>}
    {allSections.length > 0 && !sections.length && <p className="rounded-lg border border-dashed p-6 text-center text-sm text-muted-foreground">No pages match “{query}”.</p>}
  </div>;
}
