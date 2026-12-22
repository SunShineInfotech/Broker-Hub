import { Checkbox } from "@/components/ui/checkbox";
import { getPagePermissionSections, type PagePermissionEntry } from "@/lib/page-permissions";

type Props = {
  available?: readonly PagePermissionEntry[];
  selected: readonly string[];
  onChange: (pages: string[]) => void;
  allLabel?: string;
};

export function PagePermissionPicker({ available, selected, onChange, allLabel = "Select all pages" }: Props) {
  const sections = getPagePermissionSections(available);
  const visiblePages = sections.flatMap(section => section.pages.map(page => page.page_key));
  const selectedVisible = visiblePages.filter(page => selected.includes(page));
  const toggle = (keys: string[], checked: boolean) => {
    const keySet = new Set(keys);
    onChange(checked
      ? [...new Set([...selected, ...keys])]
      : selected.filter(key => !keySet.has(key)));
  };

  return <div className="space-y-3">
    <div className="flex justify-end">
      <label className="flex cursor-pointer items-center gap-2 rounded-md px-2 py-1 text-sm font-medium hover:bg-muted">
        <Checkbox checked={visiblePages.length > 0 && selectedVisible.length === visiblePages.length} onCheckedChange={value => toggle(visiblePages, value === true)} />
        {allLabel}
      </label>
    </div>
    <div className="grid gap-3 sm:grid-cols-2">
      {sections.map(section => {
        const keys = section.pages.map(page => page.page_key);
        const count = keys.filter(key => selected.includes(key)).length;
        return <section key={section.title} className="overflow-hidden rounded-lg border bg-card">
          <header className="flex items-center justify-between gap-3 border-b bg-muted/50 px-3 py-2.5">
            <h3 className="text-sm font-semibold">{section.title}</h3>
            <label className="flex cursor-pointer items-center gap-2 text-xs font-medium text-muted-foreground hover:text-foreground">
              <Checkbox checked={count === keys.length} onCheckedChange={value => toggle(keys, value === true)} />
              Select all
            </label>
          </header>
          <div className="grid gap-1 p-2">
            {section.pages.map(page => <label key={page.page_key} className="flex cursor-pointer items-center gap-2 rounded-md px-2 py-2 text-sm hover:bg-muted">
              <Checkbox checked={selected.includes(page.page_key)} onCheckedChange={value => toggle([page.page_key], value === true)} />
              {page.page_label}
            </label>)}
          </div>
        </section>;
      })}
    </div>
    {!sections.length && <p className="rounded-lg border border-dashed p-6 text-sm text-muted-foreground">No pages have been enabled for this company.</p>}
  </div>;
}
