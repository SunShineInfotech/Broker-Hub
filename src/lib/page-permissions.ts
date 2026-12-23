export const pagePermissionSections = [
  { title: "Workspace", pages: [["/", "Dashboard"], ["/map", "Map"]] },
  { title: "Users", pages: [["/companies", "Companies"], ["/builders", "Brokers & builders"], ["/employees", "Employee"], ["/organization-tree", "Organization Tree"], ["/customers", "Customers"]] },
  { title: "Masters", pages: [["/amenities", "Amenities"], ["/lead-sources", "Lead Sources"], ["/notices", "Notice"]] },
  { title: "Sites", pages: [["/projects", "Sites"], ["/wings", "Wings"], ["/units", "House Details"], ["/walk-ins", "Walking Customer List"], ["/reception", "Reception"]] },
  { title: "Leads & Follow-up", pages: [["/my-leads", "My Leads"], ["/leads", "All Leads"], ["/my-follow-ups", "My Follow-up"], ["/follow-ups", "All Follow-up"], ["/todays-follow-ups", "Today's Follow-up"]] },
  { title: "Properties", pages: [["/properties", "My Properties"], ["/company-properties", "Company Properties"], ["/all-properties", "All Properties"]] },
  { title: "Lands", pages: [["/lands", "Lands"]] },
  { title: "Finance", pages: [["/finance-dashboard", "Overview"], ["/finance-accounts", "Accounts"], ["/finance-statement", "Account Statement"], ["/expense-categories", "Expense Category"], ["/finance", "Income"], ["/expenses", "Expense"]] },
  { title: "Attendance", pages: [["/my-attendance", "My Attendance"], ["/attendance", "All Attendance"], ["/todays-attendance", "Today's Attendance"]] },
  { title: "Locations", pages: [["/locations", "State"], ["/cities", "City"], ["/areas", "Area"]] },
  { title: "Reports", pages: [["/reports", "Attendance Report"], ["/attendance-report", "Attendance Summary"], ["/visitor-report", "Visitor Report"], ["/employee-report", "Employee Report"]] },
  { title: "Payroll", pages: [["/salary", "Salary Calculation"]] },
  { title: "Task", pages: [["/my-tasks", "My Task"], ["/my-work", "My Work"], ["/tasks", "All Task"]] },
  { title: "Todo", pages: [["/my-todos", "My Todo"], ["/todos", "All Todo"]] },
  { title: "Profile & Notifications", pages: [["/profile", "Profile"], ["/notifications", "Notifications"]] },
] as const;

// Pages skipped by "Select all"; they must be ticked one by one
export const selectAllExcludedPages: readonly string[] = ["/companies", "/builders"];

// Pages whose add / edit / delete buttons are controlled per employee
export const actionPermissionPages: readonly string[] = [
  "/leads", "/my-leads", "/follow-ups", "/my-follow-ups", "/todays-follow-ups", "/lead-sources", "/notices",
  "/tasks", "/my-tasks", "/todos", "/my-todos", "/attendance", "/my-attendance", "/todays-attendance", "/attendance-report",
  "/finance", "/finance-dashboard", "/finance-accounts", "/finance-statement", "/expenses", "/expense-categories",
  // Users, Sites, Properties, Lands, Locations, Profile & Notifications
  "/companies", "/builders", "/employees", "/organization-tree", "/customers",
  "/projects", "/wings", "/units", "/walk-ins", "/reception",
  "/properties", "/company-properties", "/all-properties", "/lands",
  "/locations", "/cities", "/areas",
  "/profile", "/notifications",
];
export type PageAction = "add" | "edit" | "delete";
export type PageActions = Record<string, Partial<Record<PageAction, boolean>>>;

type PagePermissionPair = (typeof pagePermissionSections)[number]["pages"][number];
export const pagePermissionCatalog = pagePermissionSections.flatMap(section => section.pages as readonly PagePermissionPair[]);
export type PagePermission = (typeof pagePermissionCatalog)[number][0];

export type PagePermissionEntry = { page_key: string; page_label: string };

export function getPagePermissionSections(available?: readonly PagePermissionEntry[]) {
  const allowed = available ? new Set(available.map(page => page.page_key)) : null;
  return pagePermissionSections.map(section => ({
    title: section.title,
    pages: section.pages
      .filter(([key]) => !allowed || allowed.has(key))
      .map(([page_key, page_label]) => ({ page_key, page_label })),
  })).filter(section => section.pages.length > 0);
}
