import { Download } from "lucide-react";
import { Button } from "@/components/ui/button";

export function ExportButton({ rows, records, filename }: { rows?: Record<string, unknown>[]; records?: Record<string, unknown>[]; filename: string }) {
  const data = rows ?? records ?? [];
  const download = () => {
    if (!data.length) return;
    const columns = [...new Set(data.flatMap((row) => Object.keys(row)))];
    const csv = [columns, ...data.map((row) => columns.map((key) => row[key] ?? ""))]
      .map((line) => line.map((value) => `"${String(value).replaceAll('"', '""')}"`).join(","))
      .join("\r\n");
    const url = URL.createObjectURL(new Blob([csv], { type: "text/csv;charset=utf-8" }));
    const anchor = document.createElement("a");
    anchor.href = url;
    anchor.download = `${filename}.csv`;
    anchor.click();
    URL.revokeObjectURL(url);
  };
  return <Button type="button" variant="outline" onClick={download} disabled={!data.length}><Download className="mr-2 h-4 w-4"/>Export</Button>;
}
