export const pagePermissionSections = [
  { title: "Workspace", pages: [["/", "Dashboard"], ["/map", "Map"]] },
  { title: "Users", pages: [["/companies", "Companies"], ["/builders", "Brokers & builders"], ["/employees", "Employee"], ["/organization-tree", "Organization Tree"], ["/customers", "Customers"]] },
  { title: "Sites", pages: [["/projects", "Sites"], ["/wings", "Wings"], ["/units", "House Details"], ["/walk-ins", "Walking Customer List"], ["/reception", "Reception"]] },
  { title: "Leads", pages: [["/my-leads", "My Leads"], ["/leads", "All Leads"]] },
  { title: "Masters", pages: [["/amenities", "Amenities"], ["/lead-sources", "Lead Sources"]] },
  { title: "Follow-up", pages: [["/my-follow-ups", "My Follow-up"], ["/follow-ups", "All Follow-up"], ["/todays-follow-ups", "Today's Follow-up"]] },
  { title: "Properties", pages: [["/properties", "Properties"], ["/all-properties", "All Properties"]] },
  { title: "Lands", pages: [["/lands", "Lands"]] },
  { title: "Finance", pages: [["/finance-dashboard", "Overview"], ["/finance-accounts", "Accounts"], ["/finance-statement", "Account Statement"], ["/expense-categories", "Expense Category"], ["/finance", "Income"], ["/expenses", "Expense"]] },
  { title: "Attendance", pages: [["/my-attendance", "My Attendance"], ["/attendance", "All Attendance"], ["/todays-attendance", "Today's Attendance"]] },
  { title: "Locations", pages: [["/locations", "State"], ["/cities", "City"], ["/areas", "Area"]] },
  { title: "Reports", pages: [["/reports", "Attendance Report"], ["/attendance-report", "Attendance Summary"], ["/visitor-report", "Visitor Report"], ["/employee-report", "Employee Report"]] },
  { title: "Payroll", pages: [["/salary", "Salary Calculation"]] },
  { title: "Notifications", pages: [["/notifications", "Notifications"]] },
  { title: "Notice", pages: [["/notices", "Notice"]] },
  { title: "Task", pages: [["/my-tasks", "My Task"], ["/my-work", "My Work"], ["/tasks", "All Task"]] },
  { title: "Todo", pages: [["/my-todos", "My Todo"], ["/todos", "All Todo"]] },
  { title: "Profile", pages: [["/profile", "Profile"]] },
] as const;

export const pagePermissionCatalog = pagePermissionSections.flatMap(section => section.pages);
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
