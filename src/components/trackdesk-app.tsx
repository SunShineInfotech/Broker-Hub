import {
  createContext,
  useCallback,
  useContext,
  useEffect,
  useMemo,
  useRef,
  useState,
  type FormEvent,
  type ReactNode,
} from "react";
import { Link, useNavigate, useRouterState } from "@tanstack/react-router";
import {
  Activity,
  ArrowDownRight,
  ArrowRight,
  ArrowUpRight,
  BarChart3,
  Bell,
  Building2,
  CalendarDays,
  Check,
  CheckCircle2,
  ChevronDown,
  ChevronLeft,
  ChevronRight,
  ChevronsUpDown,
  CircleDollarSign,
  ClipboardCheck,
  Clock3,
  Command as CommandIcon,
  Download,
  Filter,
  Home,
  Landmark,
  LayoutDashboard,
  ListFilter,
  MapPin,
  Menu,
  Moon,
  MoreHorizontal,
  Plus,
  Search,
  Settings2,
  Share2,
  Sparkles,
  Sun,
  Users,
  Wallet,
  X,
  type LucideIcon,
} from "lucide-react";
import {
  Bar,
  BarChart,
  CartesianGrid,
  Cell,
  Pie,
  PieChart,
  ResponsiveContainer,
  Tooltip,
  XAxis,
  YAxis,
} from "recharts";
import { toast } from "sonner";

import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { Checkbox } from "@/components/ui/checkbox";
import {
  CommandDialog,
  CommandEmpty,
  CommandGroup,
  CommandInput,
  CommandItem,
  CommandList,
} from "@/components/ui/command";
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from "@/components/ui/dialog";
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuLabel,
  DropdownMenuSeparator,
  DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";
import { Input } from "@/components/ui/input";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
import { cn } from "@/lib/utils";
import { LogOut, PanelLeftClose, PanelLeftOpen, UserRound, BriefcaseBusiness, ListTodo, BellRing, Megaphone } from "lucide-react";
import { Switch } from "@/components/ui/switch";
import propertyPhoto from "@/assets/trackdesk-property.jpg.asset.json";

type PageKey =
  | "dashboard"
  | "leads"
  | "properties"
  | "follow-ups"
  | "customers"
  | "employees"
  | "builders"
  | "projects"
  | "units"
  | "walk-ins"
  | "lands"
  | "finance"
  | "attendance"
  | "locations"
  | "expense-categories"
  | "reports"
  | "notifications"
  | "notices"
  | "tasks"
  | "todos";

type RoutePath =
  | "/"
  | "/leads"
  | "/my-leads"
  | "/properties"
  | "/follow-ups"
  | "/my-follow-ups"
  | "/todays-follow-ups"
  | "/customers"
  | "/employees"
  | "/builders"
  | "/projects"
  | "/wings"
  | "/units"
  | "/walk-ins"
  | "/lands"
  | "/finance"
  | "/expenses"
  | "/expense-categories"
  | "/attendance"
  | "/my-attendance"
  | "/todays-attendance"
  | "/locations"
  | "/cities"
  | "/areas"
  | "/reports"
  | "/finance-report"
  | "/employee-report"
  | "/notifications"
  | "/notices"
  | "/tasks"
  | "/my-tasks"
  | "/todos"
  | "/my-todos"
  | "/profile"
  | "/more"
  | "/login";

type LeadStage = "New" | "Contacted" | "Site Visit" | "Negotiation" | "Booked" | "Lost";
type Priority = "Hot" | "Warm" | "Cold";
type ListingType = "Sell" | "Rent" | "PG";

export type LeadRecord = {
  id: string;
  name: string;
  phone: string;
  stage: LeadStage;
  priority: Priority;
  interest: string;
  budget: string;
  city: string;
  area: string;
  assigned: string;
  followup: string;
  source: string;
};

export type PropertyRecord = {
  id: string;
  title: string;
  type: ListingType;
  category: string;
  city: string;
  area: string;
  bhk: string;
  price: string;
  status: string;
  owner: string;
};

type FollowupRecord = {
  id: string;
  leadId: string;
  name: string;
  phone: string;
  type: string;
  time: string;
  status: "Pending" | "Done";
  assigned: string;
};

type GenericRecord = {
  id: string;
  title: string;
  subtitle: string;
  detail: string;
  status: string;
  phone: string;
  value: string;
  city: string;
  assigned: string;
  source: string;
};

type CreateKind = "lead" | "property" | "follow-up" | "task" | "expense" | null;

const leadSeed: LeadRecord[] = [
  { id: "LD-2401", name: "Aarav Patel", phone: "9876543210", stage: "Site Visit", priority: "Hot", interest: "Buy · 3 BHK", budget: "₹65–75 L", city: "Ahmedabad", area: "South Bopal", assigned: "Priya Patel", followup: "Today, 11:30 AM", source: "99acres" },
  { id: "LD-2402", name: "Riya Shah", phone: "9825012345", stage: "Negotiation", priority: "Hot", interest: "Buy · 2 BHK", budget: "₹48–55 L", city: "Ahmedabad", area: "Shela", assigned: "Rahul Mehta", followup: "Today, 12:15 PM", source: "Referral" },
  { id: "LD-2403", name: "Kunal Desai", phone: "9909123456", stage: "Contacted", priority: "Warm", interest: "Rent · 2 BHK", budget: "₹22–28 K", city: "Gandhinagar", area: "Kudasan", assigned: "Amit Shah", followup: "Today, 2:00 PM", source: "Website" },
  { id: "LD-2404", name: "Meera Joshi", phone: "9824087654", stage: "New", priority: "Warm", interest: "Buy · 3 BHK", budget: "₹80–95 L", city: "Ahmedabad", area: "Thaltej", assigned: "Rahul Mehta", followup: "Today, 3:30 PM", source: "Instagram" },
  { id: "LD-2405", name: "Devang Trivedi", phone: "9879012345", stage: "Site Visit", priority: "Hot", interest: "Buy · Plot", budget: "₹1.1–1.4 Cr", city: "Sanand", area: "Nalsarovar Road", assigned: "Priya Patel", followup: "Tomorrow, 10:00 AM", source: "MagicBricks" },
  { id: "LD-2406", name: "Nisha Parmar", phone: "9724012345", stage: "New", priority: "Cold", interest: "PG · Single", budget: "₹8–12 K", city: "Surat", area: "Vesu", assigned: "Amit Shah", followup: "Tomorrow, 11:15 AM", source: "Walk-in" },
  { id: "LD-2407", name: "Harshil Patel", phone: "9898012345", stage: "Contacted", priority: "Warm", interest: "Buy · 2 BHK", budget: "₹42–50 L", city: "Rajkot", area: "Kalawad Road", assigned: "Rahul Mehta", followup: "Tomorrow, 1:00 PM", source: "Facebook" },
  { id: "LD-2408", name: "Isha Bhatt", phone: "9727012345", stage: "Negotiation", priority: "Hot", interest: "Buy · 4 BHK", budget: "₹1.6–1.9 Cr", city: "Ahmedabad", area: "Bodakdev", assigned: "Priya Patel", followup: "Tomorrow, 4:30 PM", source: "Reference" },
  { id: "LD-2409", name: "Mihir Vora", phone: "9898123456", stage: "New", priority: "Warm", interest: "Rent · Office", budget: "₹35–45 K", city: "Ahmedabad", area: "Prahlad Nagar", assigned: "Amit Shah", followup: "12 Dec, 10:00 AM", source: "Call" },
  { id: "LD-2410", name: "Anaya Desai", phone: "9898034567", stage: "Site Visit", priority: "Hot", interest: "Buy · 3 BHK", budget: "₹72–85 L", city: "Surat", area: "Pal", assigned: "Rahul Mehta", followup: "12 Dec, 12:30 PM", source: "99acres" },
  { id: "LD-2411", name: "Parth Modi", phone: "9825010987", stage: "Contacted", priority: "Cold", interest: "Buy · Shop", budget: "₹90 L–1.2 Cr", city: "Gandhinagar", area: "Sargasan", assigned: "Priya Patel", followup: "13 Dec, 11:00 AM", source: "Website" },
  { id: "LD-2412", name: "Tara Mehta", phone: "9925012345", stage: "Negotiation", priority: "Warm", interest: "Rent · 1 BHK", budget: "₹14–18 K", city: "Ahmedabad", area: "Vastrapur", assigned: "Amit Shah", followup: "13 Dec, 2:00 PM", source: "Walk-in" },
  { id: "LD-2413", name: "Yash Shah", phone: "9825019876", stage: "New", priority: "Warm", interest: "Buy · 2 BHK", budget: "₹52–60 L", city: "Sanand", area: "Nalsarovar Road", assigned: "Rahul Mehta", followup: "14 Dec, 10:30 AM", source: "Instagram" },
  { id: "LD-2414", name: "Dhruvi Patel", phone: "9879067890", stage: "Lost", priority: "Cold", interest: "Buy · 3 BHK", budget: "₹70–80 L", city: "Rajkot", area: "University Road", assigned: "Priya Patel", followup: "—", source: "Referral" },
  { id: "LD-2415", name: "Samar Shah", phone: "9825087654", stage: "Contacted", priority: "Warm", interest: "PG · Double", budget: "₹9–14 K", city: "Surat", area: "Adajan", assigned: "Amit Shah", followup: "15 Dec, 3:00 PM", source: "Call" },
];

const propertySeed: PropertyRecord[] = [
  { id: "PR-1801", title: "Aarohi Skyview", type: "Sell", category: "Apartment", city: "Ahmedabad", area: "South Bopal", bhk: "3 BHK", price: "₹68 Lakh", status: "Available", owner: "Ramesh Patel" },
  { id: "PR-1802", title: "The Verdant", type: "Sell", category: "Apartment", city: "Ahmedabad", area: "Shela", bhk: "2 BHK", price: "₹52 Lakh", status: "Available", owner: "Nirali Shah" },
  { id: "PR-1803", title: "Saffron Heights", type: "Rent", category: "Apartment", city: "Gandhinagar", area: "Kudasan", bhk: "2 BHK", price: "₹25,000 / mo", status: "Available", owner: "Jignesh Patel" },
  { id: "PR-1804", title: "Aavkar Enclave", type: "Sell", category: "Villa", city: "Ahmedabad", area: "Thaltej", bhk: "4 BHK", price: "₹1.72 Cr", status: "Booked", owner: "Kavita Shah" },
  { id: "PR-1805", title: "Green Acres Plot 14", type: "Sell", category: "Plot", city: "Sanand", area: "Nalsarovar Road", bhk: "—", price: "₹1.25 Cr", status: "Available", owner: "Rakesh Vora" },
  { id: "PR-1806", title: "Sundew Residency", type: "Rent", category: "Apartment", city: "Surat", area: "Vesu", bhk: "1 BHK", price: "₹17,500 / mo", status: "Rented", owner: "Hiral Desai" },
  { id: "PR-1807", title: "Orbit Business Hub", type: "Rent", category: "Office", city: "Ahmedabad", area: "Prahlad Nagar", bhk: "—", price: "₹42,000 / mo", status: "Available", owner: "Nayan Bhatt" },
  { id: "PR-1808", title: "Riverfront Grande", type: "Sell", category: "Apartment", city: "Ahmedabad", area: "Bodakdev", bhk: "4 BHK", price: "₹1.86 Cr", status: "Available", owner: "Asha Mehta" },
  { id: "PR-1809", title: "Shreeji House", type: "Sell", category: "Row House", city: "Rajkot", area: "Kalawad Road", bhk: "3 BHK", price: "₹78 Lakh", status: "Hold", owner: "Darshan Shah" },
  { id: "PR-1810", title: "Lotus PG House", type: "PG", category: "PG Room", city: "Surat", area: "Adajan", bhk: "Double", price: "₹11,000 / bed", status: "Available", owner: "Bina Patel" },
  { id: "PR-1811", title: "Pratham Arcade", type: "Sell", category: "Shop", city: "Gandhinagar", area: "Sargasan", bhk: "—", price: "₹1.08 Cr", status: "Available", owner: "Viral Desai" },
  { id: "PR-1812", title: "Nirvana Homes", type: "Rent", category: "Apartment", city: "Ahmedabad", area: "Vastrapur", bhk: "1 BHK", price: "₹16,000 / mo", status: "Available", owner: "Ritu Shah" },
  { id: "PR-1813", title: "Siddhi Villa", type: "Sell", category: "Villa", city: "Ahmedabad", area: "Science City", bhk: "4 BHK", price: "₹1.58 Cr", status: "Sold", owner: "Karan Patel" },
  { id: "PR-1814", title: "Aangan Residency", type: "Sell", category: "Apartment", city: "Sanand", area: "GIDC Road", bhk: "2 BHK", price: "₹46 Lakh", status: "Available", owner: "Mansi Vora" },
  { id: "PR-1815", title: "Bluebell Co-living", type: "PG", category: "PG Room", city: "Ahmedabad", area: "Navrangpura", bhk: "Single", price: "₹13,500 / bed", status: "Available", owner: "Sonal Mehta" },
];

const followupSeed: FollowupRecord[] = [
  { id: "FU-0901", leadId: "LD-2401", name: "Aarav Patel", phone: "9876543210", type: "Site visit", time: "11:30 AM", status: "Pending", assigned: "Priya Patel" },
  { id: "FU-0902", leadId: "LD-2402", name: "Riya Shah", phone: "9825012345", type: "Negotiation call", time: "12:15 PM", status: "Pending", assigned: "Rahul Mehta" },
  { id: "FU-0903", leadId: "LD-2403", name: "Kunal Desai", phone: "9909123456", type: "WhatsApp follow-up", time: "2:00 PM", status: "Pending", assigned: "Amit Shah" },
  { id: "FU-0904", leadId: "LD-2404", name: "Meera Joshi", phone: "9824087654", type: "Requirement call", time: "3:30 PM", status: "Pending", assigned: "Rahul Mehta" },
  { id: "FU-0905", leadId: "LD-2405", name: "Devang Trivedi", phone: "9879012345", type: "Site visit", time: "Tomorrow, 10 AM", status: "Pending", assigned: "Priya Patel" },
  { id: "FU-0906", leadId: "LD-2406", name: "Nisha Parmar", phone: "9724012345", type: "Call", time: "Tomorrow, 11:15 AM", status: "Done", assigned: "Amit Shah" },
];

const cities = ["Ahmedabad", "Sanand", "Gandhinagar", "Surat", "Rajkot"];
const people = ["Rahul Mehta", "Priya Patel", "Amit Shah", "Meera Joshi", "Devang Trivedi", "Riya Shah", "Kunal Desai", "Nisha Parmar"];
const statusChoices = ["Active", "Available", "Pending", "Booked", "Done", "In Progress", "Overdue"];

const pageInfo: Record<PageKey, { title: string; description: string; addLabel: string; columns: { label: string; key: keyof GenericRecord }[] }> = {
  dashboard: { title: "Dashboard", description: "Your property business, in one clear view.", addLabel: "Add lead", columns: [] },
  leads: { title: "Leads", description: "Keep every conversation moving toward the right property.", addLabel: "Add lead", columns: [] },
  properties: { title: "Properties", description: "A live view of your inventory across Gujarat.", addLabel: "Add property", columns: [] },
  "follow-ups": { title: "Follow-ups", description: "A thoughtful follow-up at the right moment makes all the difference.", addLabel: "Schedule follow-up", columns: [] },
  customers: { title: "Customers", description: "Build lasting relationships with every buyer, seller and tenant.", addLabel: "Add customer", columns: [{ label: "Customer", key: "title" }, { label: "Phone", key: "phone" }, { label: "Type", key: "detail" }, { label: "City", key: "city" }, { label: "Budget", key: "value" }] },
  employees: { title: "Broker employees", description: "Your people and their active workload.", addLabel: "Add employee", columns: [{ label: "Employee", key: "title" }, { label: "Role", key: "detail" }, { label: "Phone", key: "phone" }, { label: "Open leads", key: "value" }, { label: "Status", key: "status" }] },
  builders: { title: "Builders", description: "Trusted partners and the projects they bring to market.", addLabel: "Add builder", columns: [{ label: "Builder", key: "title" }, { label: "Company", key: "subtitle" }, { label: "City", key: "city" }, { label: "Total sites", key: "value" }, { label: "Status", key: "status" }] },
  projects: { title: "Sites & projects", description: "Track every active project, wing and possession date.", addLabel: "Add site", columns: [{ label: "Project", key: "title" }, { label: "Builder", key: "subtitle" }, { label: "Location", key: "city" }, { label: "Units", key: "value" }, { label: "Status", key: "status" }] },
  units: { title: "House numbers", description: "Unit-level inventory, availability and pricing.", addLabel: "Add unit", columns: [{ label: "Unit", key: "title" }, { label: "Site / wing", key: "subtitle" }, { label: "Configuration", key: "detail" }, { label: "Price", key: "value" }, { label: "Status", key: "status" }] },
  "walk-ins": { title: "Walking customers", description: "Capture each visit and keep the next step visible.", addLabel: "Add walk-in", columns: [{ label: "Visitor", key: "title" }, { label: "Phone", key: "phone" }, { label: "Interest", key: "detail" }, { label: "Budget", key: "value" }, { label: "Assigned to", key: "assigned" }] },
  lands: { title: "Lands", description: "Land opportunities, ownership and price at a glance.", addLabel: "Add land", columns: [{ label: "Land parcel", key: "title" }, { label: "Location", key: "city" }, { label: "Area", key: "detail" }, { label: "Price", key: "value" }, { label: "Owner", key: "subtitle" }] },
  finance: { title: "Finance", description: "A clear picture of income, expenses and cash flow.", addLabel: "Add income", columns: [{ label: "Entry", key: "title" }, { label: "Date / category", key: "detail" }, { label: "Amount", key: "value" }, { label: "Received from", key: "subtitle" }, { label: "Status", key: "status" }] },
  attendance: { title: "Attendance", description: "Team check-ins and daily attendance records.", addLabel: "Mark attendance", columns: [{ label: "Employee", key: "title" }, { label: "Date", key: "detail" }, { label: "Check-in", key: "subtitle" }, { label: "Hours", key: "value" }, { label: "Status", key: "status" }] },
  locations: { title: "Locations", description: "Keep your state, city and area records organized.", addLabel: "Add location", columns: [{ label: "Area", key: "title" }, { label: "City", key: "city" }, { label: "State", key: "subtitle" }, { label: "Pincode", key: "value" }, { label: "Status", key: "status" }] },
  "expense-categories": { title: "Expense categories", description: "A consistent set of categories for clear reporting.", addLabel: "Add category", columns: [{ label: "Category", key: "title" }, { label: "Type", key: "detail" }, { label: "Description", key: "subtitle" }, { label: "Status", key: "status" }] },
  reports: { title: "Reports", description: "Understand conversion, team activity and monthly performance.", addLabel: "Export report", columns: [] },
  notifications: { title: "Notifications", description: "Stay close to transfers, follow-ups and important updates.", addLabel: "Mark all read", columns: [{ label: "Activity", key: "title" }, { label: "Type", key: "detail" }, { label: "Time", key: "subtitle" }, { label: "Status", key: "status" }] },
  notices: { title: "Notices", description: "Updates that keep the whole team informed.", addLabel: "Create notice", columns: [{ label: "Notice", key: "title" }, { label: "Audience", key: "detail" }, { label: "Published", key: "subtitle" }, { label: "Priority", key: "status" }] },
  tasks: { title: "Tasks", description: "Move shared work forward with clear owners and due dates.", addLabel: "Add task", columns: [{ label: "Task", key: "title" }, { label: "Assigned to", key: "assigned" }, { label: "Due", key: "detail" }, { label: "Priority", key: "source" }, { label: "Status", key: "status" }] },
  todos: { title: "To-dos", description: "Your personal next steps, all in one place.", addLabel: "Add to-do", columns: [{ label: "To-do", key: "title" }, { label: "Due", key: "detail" }, { label: "Status", key: "status" }] },
};

type NavLeaf = { label: string; to: RoutePath; page: PageKey; icon: LucideIcon };
type NavEntry = { label: string; icon: LucideIcon; to?: RoutePath; page?: PageKey; badge?: string; children?: NavLeaf[] };

const navTree: NavEntry[] = [
  { label: "Dashboard", to: "/", page: "dashboard", icon: LayoutDashboard },
  { label: "Builders", icon: Building2, children: [
    { label: "Builders", to: "/builders", page: "builders", icon: Building2 },
    { label: "Sites", to: "/projects", page: "projects", icon: Landmark },
    { label: "Wings", to: "/wings", page: "units", icon: Building2 },
    { label: "House Numbers", to: "/units", page: "units", icon: Home },
    { label: "Walking Customer List", to: "/walk-ins", page: "walk-ins", icon: Activity },
  ] },
  { label: "Broker Employee", to: "/employees", page: "employees", icon: BriefcaseBusiness },
  { label: "Customers", to: "/customers", page: "customers", icon: Users },
  { label: "Leads", icon: Users, badge: "12", children: [
    { label: "My Leads", to: "/my-leads", page: "leads", icon: Users },
    { label: "All Leads", to: "/leads", page: "leads", icon: Users },
  ] },
  { label: "Follow-up", icon: CalendarDays, children: [
    { label: "My Follow-up", to: "/my-follow-ups", page: "follow-ups", icon: CalendarDays },
    { label: "All Follow-up", to: "/follow-ups", page: "follow-ups", icon: CalendarDays },
    { label: "Today's Follow-up", to: "/todays-follow-ups", page: "follow-ups", icon: Clock3 },
  ] },
  { label: "Properties", to: "/properties", page: "properties", icon: Home },
  { label: "Lands", to: "/lands", page: "lands", icon: MapPin },
  { label: "Finance", icon: Wallet, children: [
    { label: "Expense Category", to: "/expense-categories", page: "expense-categories", icon: CircleDollarSign },
    { label: "Income", to: "/finance", page: "finance", icon: ArrowUpRight },
    { label: "Expense", to: "/expenses", page: "finance", icon: ArrowDownRight },
  ] },
  { label: "Attendance", icon: ClipboardCheck, children: [
    { label: "My Attendance", to: "/my-attendance", page: "attendance", icon: ClipboardCheck },
    { label: "All Attendance", to: "/attendance", page: "attendance", icon: ClipboardCheck },
    { label: "Today's Attendance", to: "/todays-attendance", page: "attendance", icon: Clock3 },
  ] },
  { label: "Locations", icon: MapPin, children: [
    { label: "State", to: "/locations", page: "locations", icon: MapPin },
    { label: "City", to: "/cities", page: "locations", icon: MapPin },
    { label: "Area", to: "/areas", page: "locations", icon: MapPin },
  ] },
  { label: "Reports", icon: BarChart3, children: [
    { label: "Attendance Report", to: "/reports", page: "reports", icon: BarChart3 },
    { label: "Finance Report", to: "/finance-report", page: "reports", icon: BarChart3 },
    { label: "Employee Report", to: "/employee-report", page: "reports", icon: BarChart3 },
  ] },
  { label: "Notifications", to: "/notifications", page: "notifications", icon: BellRing, badge: "5" },
  { label: "Notice", to: "/notices", page: "notices", icon: Megaphone },
  { label: "Task", icon: CheckCircle2, children: [
    { label: "My Task", to: "/my-tasks", page: "tasks", icon: CheckCircle2 },
    { label: "All Task", to: "/tasks", page: "tasks", icon: CheckCircle2 },
  ] },
  { label: "Todo", icon: ListTodo, children: [
    { label: "My Todo", to: "/my-todos", page: "todos", icon: Check },
    { label: "All Todo", to: "/todos", page: "todos", icon: Check },
  ] },
  { label: "Profile", to: "/profile", page: "dashboard", icon: UserRound },
];

const navItems: NavLeaf[] = navTree.flatMap((entry) => entry.children ?? (entry.to && entry.page ? [{ label: entry.label, to: entry.to, page: entry.page, icon: entry.icon }] : []));

const moreSections: { title: string; items: { label: string; to: RoutePath; icon: LucideIcon; count?: string }[] }[] = [
  { title: "Builders", items: [
    { label: "Builders", to: "/builders", icon: Building2, count: "8" },
    { label: "Sites", to: "/projects", icon: Landmark, count: "14" },
    { label: "Wings", to: "/wings", icon: Building2 },
    { label: "House Numbers", to: "/units", icon: Home, count: "126" },
    { label: "Walking Customers", to: "/walk-ins", icon: Activity },
  ] },
  { title: "People", items: [
    { label: "Broker Employee", to: "/employees", icon: BriefcaseBusiness },
    { label: "Customers", to: "/customers", icon: Users },
  ] },
  { title: "Follow-ups", items: [
    { label: "My Follow-up", to: "/my-follow-ups", icon: CalendarDays },
    { label: "All Follow-up", to: "/follow-ups", icon: CalendarDays },
    { label: "Today's Follow-up", to: "/todays-follow-ups", icon: Clock3, count: "6" },
  ] },
  { title: "Lands", items: [{ label: "Lands", to: "/lands", icon: MapPin }] },
  { title: "Finance", items: [
    { label: "Expense Category", to: "/expense-categories", icon: CircleDollarSign },
    { label: "Income", to: "/finance", icon: ArrowUpRight },
    { label: "Expense", to: "/expenses", icon: ArrowDownRight },
  ] },
  { title: "Attendance", items: [
    { label: "My Attendance", to: "/my-attendance", icon: ClipboardCheck },
    { label: "All Attendance", to: "/attendance", icon: ClipboardCheck },
    { label: "Today's Attendance", to: "/todays-attendance", icon: Clock3 },
  ] },
  { title: "Locations", items: [
    { label: "State", to: "/locations", icon: MapPin },
    { label: "City", to: "/cities", icon: MapPin },
    { label: "Area", to: "/areas", icon: MapPin },
  ] },
  { title: "Reports", items: [
    { label: "Attendance Report", to: "/reports", icon: BarChart3 },
    { label: "Finance Report", to: "/finance-report", icon: BarChart3 },
    { label: "Employee Report", to: "/employee-report", icon: BarChart3 },
  ] },
  { title: "Notices & Notifications", items: [
    { label: "Notices", to: "/notices", icon: Megaphone },
    { label: "Notifications", to: "/notifications", icon: BellRing, count: "5" },
  ] },
  { title: "Tasks", items: [
    { label: "My Task", to: "/my-tasks", icon: CheckCircle2 },
    { label: "All Task", to: "/tasks", icon: CheckCircle2 },
  ] },
  { title: "Todo", items: [
    { label: "My Todo", to: "/my-todos", icon: Check },
    { label: "All Todo", to: "/todos", icon: Check },
  ] },
];

const mainTabs: RoutePath[] = ["/", "/properties", "/leads", "/more"];

type ChromeValue = { dark: boolean; setDark: (value: boolean) => void; requestLogout: () => void };
const ChromeContext = createContext<ChromeValue | null>(null);
function useChrome() {
  const value = useContext(ChromeContext);
  if (!value) throw new Error("TrackDesk chrome context is missing");
  return value;
}

type ViewValue = { title: string; description?: string };
const ViewContext = createContext<ViewValue | null>(null);

function breadcrumbFor(path: string) {
  for (const entry of navTree) {
    if (entry.children?.some((child) => child.to === path)) return entry.label;
  }
  return null;
}

export function trackDeskMeta(title: string, description: string) {
  return [
    { title: `${title} | TrackDesk` },
    { name: "description", content: description },
    { property: "og:title", content: `${title} | TrackDesk` },
    { property: "og:description", content: description },
    { property: "og:type", content: "website" },
    { name: "twitter:card", content: "summary" },
  ];
}

export const isValidIndianMobile = (value: string) => /^\d{10}$/.test(value);
export const isValidOtp = (value: string) => /^\d{6}$/.test(value);

type WorkspaceValue = {
  leads: LeadRecord[];
  properties: PropertyRecord[];
  followups: FollowupRecord[];
  extras: Partial<Record<PageKey, GenericRecord[]>>;
  activities: { id: string; leadId: string; text: string; time: string }[];
  createKind: CreateKind;
  setCreateKind: (kind: CreateKind) => void;
  isAuthenticated: boolean;
  setIsAuthenticated: (value: boolean) => void;
  addLead: (fields: Record<string, string>) => void;
  addProperty: (fields: Record<string, string>) => void;
  addFollowup: (fields: Record<string, string>) => void;
  addGeneric: (page: PageKey, fields: Record<string, string>) => void;
  transferLeads: (ids: string[], assigned: string, reason: string) => void;
  markFollowupDone: (id: string) => void;
  addShortlist: (leadId: string, property: PropertyRecord) => void;
  shortlisted: Record<string, string[]>;
  openCreate: (kind: Exclude<CreateKind, null>) => void;
};

const WorkspaceContext = createContext<WorkspaceValue | null>(null);

function WorkspaceProvider({ children }: { children: ReactNode }) {
  const [leads, setLeads] = useState(leadSeed);
  const [properties, setProperties] = useState(propertySeed);
  const [followups, setFollowups] = useState(followupSeed);
  const [extras, setExtras] = useState<Partial<Record<PageKey, GenericRecord[]>>>({});
  const [activities, setActivities] = useState<WorkspaceValue["activities"]>([
    { id: "ACT-1", leadId: "LD-2401", text: "Site visit scheduled at Aarohi Skyview", time: "Today, 9:42 AM" },
    { id: "ACT-2", leadId: "LD-2402", text: "Lead moved to negotiation", time: "Yesterday, 5:18 PM" },
  ]);
  const [createKind, setCreateKind] = useState<CreateKind>(null);
  const [isAuthenticated, setIsAuthenticated] = useState(true);
  const [shortlisted, setShortlisted] = useState<Record<string, string[]>>({});

  const addLead = useCallback((fields: Record<string, string>) => {
    const newLead: LeadRecord = {
      id: `LD-${Date.now().toString().slice(-5)}`,
      name: fields["name"]?.trim() || "New lead",
      phone: fields["phone"] || "",
      stage: (fields["stage"] as LeadStage) || "New",
      priority: (fields["priority"] as Priority) || "Warm",
      interest: fields["interest"] || "Buy · 2 BHK",
      budget: fields["budget"] || "—",
      city: fields["city"] || "Ahmedabad",
      area: fields["area"] || "—",
      assigned: fields["assigned"] || "Rahul Mehta",
      followup: fields["followup"] || "Not scheduled",
      source: fields["source"] || "Walk-in",
    };
    setLeads((current) => [newLead, ...current]);
    setActivities((current) => [{ id: `ACT-${Date.now()}`, leadId: newLead.id, text: "Lead created and assigned", time: "Just now" }, ...current]);
    toast.success(`${newLead.name} added to leads`);
  }, []);

  const addProperty = useCallback((fields: Record<string, string>) => {
    const newProperty: PropertyRecord = {
      id: `PR-${Date.now().toString().slice(-5)}`,
      title: fields["title"]?.trim() || "New property",
      type: (fields["type"] as ListingType) || "Sell",
      category: fields["category"] || "Apartment",
      city: fields["city"] || "Ahmedabad",
      area: fields["area"] || "South Bopal",
      bhk: fields["bhk"] || "2 BHK",
      price: fields["price"] || "₹50 Lakh",
      status: "Available",
      owner: fields["owner"] || "Property owner",
    };
    setProperties((current) => [newProperty, ...current]);
    toast.success(`${newProperty.title} added to properties`);
  }, []);

  const addFollowup = useCallback((fields: Record<string, string>) => {
    const lead = leads.find((item) => item.name === fields["lead"]) ?? leads[0];
    const newFollowup: FollowupRecord = {
      id: `FU-${Date.now().toString().slice(-5)}`,
      leadId: lead?.id ?? "LD-2401",
      name: lead?.name ?? fields["lead"] ?? "New customer",
      phone: lead?.phone ?? "",
      type: fields["type"] || "Call",
      time: fields["time"] || "Today, 4:00 PM",
      status: "Pending",
      assigned: fields["assigned"] || "Rahul Mehta",
    };
    setFollowups((current) => [newFollowup, ...current]);
    toast.success("Follow-up scheduled");
  }, [leads]);

  const addGeneric = useCallback((page: PageKey, fields: Record<string, string>) => {
    const record: GenericRecord = {
      id: `REC-${Date.now().toString().slice(-5)}`,
      title: fields["title"]?.trim() || fields["name"]?.trim() || pageInfo[page].addLabel,
      subtitle: fields["subtitle"] || "TrackDesk workspace",
      detail: fields["detail"] || "New record",
      status: "Active",
      phone: fields["phone"] || "—",
      value: fields["value"] || "—",
      city: fields["city"] || "Ahmedabad",
      assigned: fields["assigned"] || "Rahul Mehta",
      source: fields["source"] || "—",
    };
    setExtras((current) => ({ ...current, [page]: [record, ...(current[page] ?? [])] }));
    toast.success(`${record.title} added`);
  }, []);

  const transferLeads = useCallback((ids: string[], assigned: string, reason: string) => {
    setLeads((current) => current.map((lead) => ids.includes(lead.id) ? { ...lead, assigned } : lead));
    setActivities((current) => [
      ...ids.map((leadId) => ({ id: `ACT-${Date.now()}-${leadId}`, leadId, text: `Transferred to ${assigned} · ${reason}`, time: "Just now" })),
      ...current,
    ]);
    toast.success(ids.length > 1 ? `${ids.length} leads transferred to ${assigned}` : `Lead transferred to ${assigned}`);
  }, []);

  const markFollowupDone = useCallback((id: string) => {
    setFollowups((current) => current.map((item) => item.id === id ? { ...item, status: "Done" } : item));
    toast.success("Follow-up marked done");
  }, []);

  const addShortlist = useCallback((leadId: string, property: PropertyRecord) => {
    setShortlisted((current) => ({ ...current, [leadId]: [...new Set([...(current[leadId] ?? []), property.id])] }));
    toast.success(`${property.title} added to shortlist`);
  }, []);

  const value = useMemo<WorkspaceValue>(() => ({
    leads, properties, followups, extras, activities, createKind, setCreateKind,
    isAuthenticated, setIsAuthenticated, addLead, addProperty, addFollowup, addGeneric,
    transferLeads, markFollowupDone, addShortlist, shortlisted,
    openCreate: (kind) => setCreateKind(kind),
  }), [leads, properties, followups, extras, activities, createKind, isAuthenticated, addLead, addProperty, addFollowup, addGeneric, transferLeads, markFollowupDone, addShortlist, shortlisted]);

  return <WorkspaceContext.Provider value={value}>{children}</WorkspaceContext.Provider>;
}

function useWorkspace() {
  const value = useContext(WorkspaceContext);
  if (!value) throw new Error("TrackDesk workspace context is missing");
  return value;
}

function StatusPill({ children }: { children: string }) {
  const key = children.toLowerCase();
  const tone = key.includes("hot") || key.includes("lost") || key.includes("overdue")
    ? "border-brand-danger/20 bg-brand-danger/10 text-brand-danger"
    : key.includes("warm") || key.includes("pending") || key.includes("hold") || key.includes("progress")
      ? "border-brand-warning/25 bg-brand-warning/10 text-brand-warning"
      : key.includes("done") || key.includes("available") || key.includes("active") || key.includes("converted")
        ? "border-brand-teal/20 bg-brand-teal/10 text-brand-teal"
        : key.includes("booked") || key.includes("sold") || key.includes("negotiation")
          ? "border-brand-info/20 bg-brand-info/10 text-brand-info"
          : "border-border bg-muted text-muted-foreground";
  return <Badge variant="outline" className={cn("rounded-full px-2.5 py-1 font-medium", tone)}>{children}</Badge>;
}

function Avatar({ name, size = "md" }: { name: string; size?: "sm" | "md" | "lg" }) {
  const initials = name.split(" ").map((part) => part[0] ?? "").join("").slice(0, 2).toUpperCase();
  const dimensions = size === "lg" ? "h-12 w-12 text-sm" : size === "sm" ? "h-8 w-8 text-[11px]" : "h-10 w-10 text-xs";
  return <div aria-label={name} className={cn("grid shrink-0 place-items-center rounded-full bg-brand-amber/15 font-semibold text-primary", dimensions)}>{initials}</div>;
}

function QuickContact({ phone, name, compact = false }: { phone: string; name: string; compact?: boolean }) {
  const message = encodeURIComponent(`Hello ${name}, following up from TrackDesk about your property requirement.`);
  const number = `91${phone.replace(/\D/g, "")}`;
  return (
    <div className="flex items-center gap-1.5">
      <Button asChild variant="outline" size="icon" className={cn("h-10 w-10 border-brand-info/20 text-brand-info hover:bg-brand-info/10", compact && "h-9 w-9")} aria-label={`Call ${name}`} title={`Call +91 ${phone}`}>
        <a href={`tel:+${number}`}><PhoneIcon /></a>
      </Button>
      <Button asChild variant="outline" size="icon" className={cn("h-10 w-10 border-brand-whatsapp/25 text-brand-whatsapp hover:bg-brand-whatsapp/10", compact && "h-9 w-9")} aria-label={`WhatsApp ${name}`} title={`WhatsApp ${name}`}>
        <a href={`https://web.whatsapp.com/send?phone=${number}&text=${message}`} target="_blank" rel="noreferrer"><WhatsAppIcon /></a>
      </Button>
    </div>
  );
}

function PhoneIcon() {
  return <svg viewBox="0 0 24 24" aria-hidden="true" className="h-4 w-4" fill="currentColor"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.56 3.58.56.55 0 1 .45 1 1V20c0 .55-.45 1-1 1C10.61 21 3 13.39 3 4c0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.19 2.46.56 3.58a1 1 0 0 1-.25 1.01l-2.19 2.2Z" /></svg>;
}

function WhatsAppIcon() {
  return <svg viewBox="0 0 24 24" aria-hidden="true" className="h-4 w-4" fill="currentColor"><path d="M12.04 2a9.87 9.87 0 0 0-8.48 14.93L2 22l5.22-1.37A9.93 9.93 0 1 0 12.04 2Zm0 18.1a8.17 8.17 0 0 1-4.17-1.14l-.3-.18-3.1.82.83-3.02-.2-.31A8.14 8.14 0 1 1 12.04 20.1Zm4.47-6.1c-.25-.13-1.48-.73-1.71-.81-.23-.08-.4-.13-.57.13-.17.25-.65.81-.8.98-.15.17-.3.19-.55.06-.25-.13-1.06-.39-2.02-1.24-.75-.67-1.25-1.5-1.4-1.75-.15-.25-.02-.39.11-.52.11-.11.25-.3.38-.44.13-.15.17-.25.25-.42.08-.17.04-.32-.02-.45-.06-.13-.57-1.37-.78-1.88-.2-.49-.41-.42-.57-.43h-.49c-.17 0-.45.06-.68.32-.23.25-.89.87-.89 2.12s.91 2.46 1.04 2.63c.13.17 1.79 2.73 4.33 3.83.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1.49-.07 1.48-.61 1.69-1.21.21-.6.21-1.11.15-1.21-.06-.11-.23-.17-.49-.3Z" /></svg>;
}

function PageHeader({ title, description, action }: { title: string; description: string; action?: ReactNode }) {
  const view = useContext(ViewContext);
  const { pathname } = useRouterState({ select: (router) => router.location });
  const group = breadcrumbFor(pathname);
  const heading = view?.title ?? title;
  return (
    <div className="mb-6 flex flex-wrap items-end justify-between gap-4">
      <div className="min-w-0">
        <nav aria-label="Breadcrumb" className="mb-1.5 flex items-center gap-1.5 text-xs text-muted-foreground"><Link to="/" className="hover:text-foreground">Home</Link>{group && <><ChevronRight className="h-3 w-3" /><span>{group}</span></>}{pathname !== "/" && <><ChevronRight className="h-3 w-3" /><span className="text-foreground">{heading}</span></>}</nav>
        <h1 className="text-2xl font-semibold tracking-tight text-foreground">{heading}</h1>
        <p className="mt-1 max-w-2xl text-sm text-muted-foreground">{view?.description ?? description}</p>
      </div>
      {action}
    </div>
  );
}

function SectionTitle({ title, action }: { title: string; action?: ReactNode }) {
  return <div className="mb-4 flex items-center justify-between gap-3"><h2 className="text-base font-semibold text-foreground">{title}</h2>{action}</div>;
}

function KpiCard({ label, value, change, icon: Icon, tone = "navy" }: { label: string; value: string; change: string; icon: LucideIcon; tone?: "navy" | "gold" | "teal" | "blue" }) {
  const tones = {
    navy: "bg-primary-soft text-primary",
    gold: "bg-brand-amber/15 text-brand-warning",
    teal: "bg-brand-teal/10 text-brand-teal",
    blue: "bg-brand-info/10 text-brand-info",
  };
  return (
    <div className="rounded-xl border border-border bg-card p-4 shadow-sm sm:p-5">
      <div className="flex items-start justify-between gap-2"><p className="text-sm font-medium text-muted-foreground">{label}</p><span className={cn("grid h-9 w-9 place-items-center rounded-md", tones[tone])}><Icon className="h-4 w-4" /></span></div>
      <div className="mt-4 flex items-end justify-between gap-2"><p className="text-2xl font-semibold text-foreground">{value}</p><span className="flex items-center gap-1 text-xs font-medium text-brand-teal"><ArrowUpRight className="h-3.5 w-3.5" />{change}</span></div>
    </div>
  );
}

function WorkspaceChrome({ children }: { children: ReactNode }) {
  const { pathname } = useRouterState({ select: (router) => router.location });
  const currentPath = pathname as RoutePath;
  const navigate = useNavigate();
  const workspace = useWorkspace();
  const [dark, setDark] = useState(false);
  const [collapsed, setCollapsed] = useState(false);
  const [searchOpen, setSearchOpen] = useState(false);
  const [logoutOpen, setLogoutOpen] = useState(false);
  const currentItem = navItems.find((item) => item.to === currentPath);
  const currentTitle = currentPath === "/more" ? "More" : currentPath === "/profile" ? "Profile" : currentItem?.label ?? "TrackDesk";
  const isMainTab = mainTabs.includes(currentPath);
  const [addOpen, setAddOpen] = useState(false);
  useEffect(() => { document.documentElement.classList.toggle("dark", dark); }, [dark]);

  useEffect(() => {
    const onKeyDown = (event: KeyboardEvent) => {
      if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === "k") {
        event.preventDefault();
        setSearchOpen((open) => !open);
      }
    };
    window.addEventListener("keydown", onKeyDown);
    return () => window.removeEventListener("keydown", onKeyDown);
  }, []);

  useEffect(() => {
    if (currentPath === "/login" && workspace.isAuthenticated) void navigate({ to: "/" });
    if (currentPath !== "/login" && !workspace.isAuthenticated) void navigate({ to: "/login" });
  }, [currentPath, navigate, workspace.isAuthenticated]);

  if (currentPath === "/login") return <>{children}</>;
  if (!workspace.isAuthenticated) return <div className="min-h-screen bg-background" />;

  const requestLogout = () => setLogoutOpen(true);
  const confirmLogout = () => {
    workspace.setIsAuthenticated(false);
    setLogoutOpen(false);
    toast.success("You have been logged out");
    void navigate({ to: "/login" });
  };

  return (
    <ChromeContext.Provider value={{ dark, setDark, requestLogout }}><div className="min-h-screen bg-background text-foreground">
      <div className="flex min-h-screen">
        <DesktopSidebar collapsed={collapsed} onToggle={() => setCollapsed((value) => !value)} currentPath={currentPath} onLogout={requestLogout} />

        <div className={cn("flex min-h-screen min-w-0 flex-1 flex-col transition-[margin] duration-200", collapsed ? "lg:ml-[72px]" : "lg:ml-[256px]")}>
          <header className="sticky top-0 z-20 flex h-[64px] items-center justify-between border-b border-border bg-card px-4 sm:px-6 lg:px-8">
            <div className="flex min-w-0 items-center gap-3">
              <div className="flex min-w-0 items-center gap-2 lg:hidden">{isMainTab ? <span className="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-primary text-primary-foreground"><Building2 className="h-4 w-4" /></span> : <Button variant="ghost" size="icon" className="h-9 w-9 shrink-0" onClick={() => void navigate({ to: "/more" })} aria-label="Back"><ChevronLeft className="h-5 w-5" /></Button>}<span className="truncate text-sm font-semibold">{currentTitle}</span></div>
              <button onClick={() => setSearchOpen(true)} className="hidden h-10 min-w-[250px] items-center gap-2 rounded-md border border-border bg-muted/50 px-3 text-sm text-muted-foreground transition-colors hover:bg-muted md:flex lg:min-w-[320px]" aria-label="Search anything">
                <Search className="h-4 w-4" /><span className="flex-1 text-left">Search anything…</span><kbd className="rounded border border-border bg-background px-1.5 py-0.5 text-[10px]">⌘ K</kbd>
              </button>
              <Button variant="ghost" size="icon" className="h-9 w-9 md:hidden" onClick={() => setSearchOpen(true)} aria-label="Search"><Search className="h-4 w-4" /></Button>
            </div>
            <div className="flex shrink-0 items-center gap-1 sm:gap-2">
              <Button variant="ghost" size="icon" className="h-9 w-9" onClick={() => setDark((value) => !value)} aria-label={dark ? "Switch to light mode" : "Switch to dark mode"} title={dark ? "Light mode" : "Dark mode"}>{dark ? <Sun className="h-4 w-4" /> : <Moon className="h-4 w-4" />}</Button>
              <Button variant="ghost" size="icon" className="relative h-9 w-9" onClick={() => void navigate({ to: "/notifications" })} aria-label="Notifications"><Bell className="h-4 w-4" /><span className="absolute right-1 top-1 h-2 w-2 rounded-full bg-brand-amber ring-2 ring-background" /></Button>
              <DropdownMenu>
                <DropdownMenuTrigger asChild><Button variant="ghost" className="h-10 gap-2 px-1.5 sm:px-2" aria-label="Open profile menu"><Avatar name="Rahul Mehta" size="sm" /><span className="hidden text-left sm:block"><span className="block text-xs font-semibold">Rahul Mehta</span><span className="block text-[10px] text-muted-foreground">Sales manager</span></span><ChevronDown className="hidden h-3.5 w-3.5 text-muted-foreground sm:block" /></Button></DropdownMenuTrigger>
                <DropdownMenuContent align="end" className="w-52">
                  <DropdownMenuLabel>Rahul Mehta</DropdownMenuLabel><DropdownMenuSeparator />
                  <DropdownMenuItem onSelect={() => void navigate({ to: "/profile" })}>View profile</DropdownMenuItem>
                  <DropdownMenuItem onSelect={() => setDark((value) => !value)}>{dark ? "Switch to light mode" : "Switch to dark mode"}</DropdownMenuItem>
                  <DropdownMenuSeparator /><DropdownMenuItem onSelect={requestLogout} className="text-destructive">Log out</DropdownMenuItem>
                </DropdownMenuContent>
              </DropdownMenu>
            </div>
          </header>

          <main className="flex-1 px-4 pb-24 pt-6 sm:px-6 lg:px-8 lg:pb-8 lg:pt-8">{children}</main>
          <footer className="hidden items-center justify-between border-t border-border px-8 py-3 text-[11px] text-muted-foreground lg:flex"><span>Managed by SunShine Infotech</span><span>Version 1.0.0</span></footer>
        </div>
      </div>

      <div className="fixed inset-x-0 bottom-0 z-30 grid h-[68px] grid-cols-5 border-t border-border bg-card px-2 lg:hidden">
        <MobileNav to="/" label="Home" icon={Home} active={currentPath === "/"} badge="6" />
        <MobileNav to="/properties" label="Properties" icon={Building2} active={currentPath === "/properties"} />
        <div className="flex items-center justify-center"><Button size="icon" className="-mt-5 h-14 w-14 rounded-full border-4 border-card bg-primary text-primary-foreground shadow-lg ring-2 ring-brand-amber hover:bg-primary-hover" onClick={() => setAddOpen(true)} aria-label="Add a record"><Plus className="h-6 w-6" /></Button></div>
        <MobileNav to="/leads" label="Leads" icon={Users} active={currentPath === "/leads" || currentPath === "/my-leads"} badge="12" />
        <MobileNav to="/more" label="More" icon={MoreHorizontal} active={!isMainTab || currentPath === "/more"} />
      </div>

      <Dialog open={addOpen} onOpenChange={setAddOpen}>
        <DialogContent className="sm:max-w-sm">
          <DialogHeader><DialogTitle>What would you like to add?</DialogTitle><DialogDescription>Choose a record to create.</DialogDescription></DialogHeader>
          <div className="grid grid-cols-2 gap-3">
            <Button variant="outline" className="h-24 flex-col gap-2 rounded-xl" onClick={() => { setAddOpen(false); workspace.openCreate("lead"); }}><Users className="h-5 w-5 text-primary" />Lead</Button>
            <Button variant="outline" className="h-24 flex-col gap-2 rounded-xl" onClick={() => { setAddOpen(false); workspace.openCreate("property"); }}><Home className="h-5 w-5 text-primary" />Property</Button>
          </div>
        </DialogContent>
      </Dialog>

      <CommandPalette open={searchOpen} onOpenChange={setSearchOpen} />
      <CreateRecordDialog />
      <Dialog open={logoutOpen} onOpenChange={setLogoutOpen}>
        <DialogContent className="sm:max-w-sm">
          <DialogHeader><DialogTitle>Are you sure you want to logout?</DialogTitle><DialogDescription>You can sign back in with your mobile number whenever you need.</DialogDescription></DialogHeader>
          <DialogFooter><Button variant="outline" onClick={() => setLogoutOpen(false)}>Cancel</Button><Button variant="destructive" onClick={confirmLogout}>Log out</Button></DialogFooter>
        </DialogContent>
      </Dialog>
    </div></ChromeContext.Provider>
  );
}

function MobileNav({ to, label, icon: Icon, active, badge }: { to: RoutePath; label: string; icon: LucideIcon; active: boolean; badge?: string }) {
  return <Link to={to} className={cn("relative flex h-full flex-col items-center justify-center gap-1 text-muted-foreground", active && "text-primary")} aria-current={active ? "page" : undefined}>
    <Icon className="h-5 w-5" strokeWidth={1.75} /><span className="text-[10px] font-medium">{label}</span>{badge && <span className="absolute right-[calc(50%-21px)] top-2 min-w-4 rounded-full bg-brand-amber px-1 text-center text-[9px] font-semibold leading-4 text-foreground">{badge}</span>}
  </Link>;
}

function DesktopSidebar({ collapsed, onToggle, currentPath, onLogout }: { collapsed: boolean; onToggle: () => void; currentPath: RoutePath; onLogout: () => void }) {
  const activeGroup = navTree.find((entry) => entry.children?.some((child) => child.to === currentPath))?.label;
  const [open, setOpen] = useState<Record<string, boolean>>({});
  const isOpen = (label: string) => open[label] ?? label === activeGroup;
  const itemClass = (active: boolean) => cn("relative flex h-9 w-full items-center gap-3 rounded-lg px-3 text-[13px] transition-colors hover:bg-muted", active ? "bg-accent font-semibold text-primary" : "text-foreground/80", collapsed && "justify-center px-0");
  return (
    <aside className={cn("fixed inset-y-0 left-0 z-30 hidden flex-col border-r border-sidebar-border bg-sidebar text-sidebar-foreground transition-[width] duration-200 lg:flex", collapsed ? "w-[72px]" : "w-[256px]")}>
      <div className={cn("flex h-[64px] items-center border-b border-sidebar-border px-5", collapsed && "justify-center px-2")}>
        <Link to="/" className="flex min-w-0 items-center gap-3" aria-label="TrackDesk dashboard">
          <span className="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-primary text-primary-foreground"><Building2 className="h-[18px] w-[18px]" strokeWidth={1.75} /></span>
          {!collapsed && <span className="min-w-0"><span className="block text-[15px] font-semibold">TrackDesk</span><span className="block text-[11px] text-muted-foreground">Property CRM</span></span>}
        </Link>
      </div>
      <nav className="flex-1 space-y-0.5 overflow-y-auto px-3 py-4" aria-label="Main navigation">
        {navTree.map((entry) => {
          if (!entry.children && entry.to) {
            const active = currentPath === entry.to;
            return <Link key={entry.label} to={entry.to} title={collapsed ? entry.label : undefined} aria-current={active ? "page" : undefined} className={itemClass(active)}>
              {active && <span className="absolute inset-y-1.5 left-0 w-[3px] rounded-r bg-primary" />}
              <entry.icon className="h-[18px] w-[18px] shrink-0" strokeWidth={1.75} />
              {!collapsed && <span className="truncate">{entry.label}</span>}
              {!collapsed && entry.badge && <span className="ml-auto rounded-full bg-brand-amber/20 px-2 py-0.5 text-[10px] font-semibold text-foreground">{entry.badge}</span>}
            </Link>;
          }
          const groupActive = entry.label === activeGroup;
          const expanded = !collapsed && isOpen(entry.label);
          return <div key={entry.label}>
            <button type="button" onClick={() => collapsed ? onToggle() : setOpen((current) => ({ ...current, [entry.label]: !isOpen(entry.label) }))} aria-expanded={expanded} title={collapsed ? entry.label : undefined} className={cn(itemClass(false), groupActive && "text-primary")}>
              <entry.icon className="h-[18px] w-[18px] shrink-0" strokeWidth={1.75} />
              {!collapsed && <><span className="truncate">{entry.label}</span>{entry.badge && <span className="ml-auto rounded-full bg-brand-amber/20 px-2 py-0.5 text-[10px] font-semibold text-foreground">{entry.badge}</span>}<ChevronDown className={cn("h-4 w-4 shrink-0 text-muted-foreground transition-transform", !entry.badge && "ml-auto", expanded && "rotate-180")} /></>}
            </button>
            {expanded && <div className="mb-1 ml-[21px] mt-0.5 space-y-0.5 border-l border-border pl-3">
              {entry.children?.map((child) => {
                const active = currentPath === child.to;
                return <Link key={child.to} to={child.to} aria-current={active ? "page" : undefined} className={cn("relative flex h-8 items-center rounded-lg px-3 text-[13px] transition-colors hover:bg-muted", active ? "bg-accent font-semibold text-primary" : "text-muted-foreground")}>
                  {active && <span className="absolute inset-y-1.5 -left-[13px] w-[3px] rounded-r bg-primary" />}{child.label}
                </Link>;
              })}
            </div>}
          </div>;
        })}
        <button type="button" onClick={onLogout} title={collapsed ? "Logout" : undefined} className={cn(itemClass(false), "text-destructive")}><LogOut className="h-[18px] w-[18px] shrink-0" strokeWidth={1.75} />{!collapsed && <span>Logout</span>}</button>
      </nav>
      <div className="border-t border-sidebar-border p-3">
        <Button variant="ghost" className={cn("w-full justify-start gap-3 text-muted-foreground", collapsed && "justify-center px-0")} onClick={onToggle} aria-label={collapsed ? "Expand sidebar" : "Collapse sidebar"}>
          {collapsed ? <PanelLeftOpen className="h-[18px] w-[18px]" strokeWidth={1.75} /> : <><PanelLeftClose className="h-[18px] w-[18px]" strokeWidth={1.75} />Collapse</>}
        </Button>
      </div>
    </aside>
  );
}

function CommandPalette({ open, onOpenChange }: { open: boolean; onOpenChange: (value: boolean) => void }) {
  const workspace = useWorkspace();
  const navigate = useNavigate();
  const go = (to: RoutePath) => { onOpenChange(false); void navigate({ to }); };
  const quickActions: { label: string; kind: Exclude<CreateKind, null>; icon: LucideIcon }[] = [
    { label: "Add lead", kind: "lead", icon: Users },
    { label: "Add property", kind: "property", icon: Home },
    { label: "Add follow-up", kind: "follow-up", icon: CalendarDays },
    { label: "Add task", kind: "task", icon: ClipboardCheck },
    { label: "Add expense", kind: "expense", icon: Wallet },
  ];
  return (
    <CommandDialog open={open} onOpenChange={onOpenChange}>
      <DialogTitle className="sr-only">Search TrackDesk</DialogTitle>
      <CommandInput placeholder="Search people, properties, pages…" />
      <CommandList>
        <CommandEmpty>No results found. Try a name, phone number or page.</CommandEmpty>
        <CommandGroup heading="Pages">
          {navItems.map((item) => <CommandItem key={item.to} value={`${item.label} ${item.page}`} onSelect={() => go(item.to)}><item.icon className="h-4 w-4 text-brand-teal" />{item.label}<span className="ml-auto text-xs text-muted-foreground">Open page</span></CommandItem>)}
        </CommandGroup>
        <CommandGroup heading="Quick actions">
          {quickActions.map((item) => <CommandItem key={item.kind} value={item.label} onSelect={() => { onOpenChange(false); workspace.openCreate(item.kind); }}><item.icon className="h-4 w-4 text-brand-amber" />{item.label}<span className="ml-auto text-xs text-muted-foreground">Create</span></CommandItem>)}
          <CommandItem value="toggle dark mode theme" onSelect={() => { onOpenChange(false); toast.info("Use the moon or sun button in the header to change the theme."); }}><Moon className="h-4 w-4" />Theme settings</CommandItem>
        </CommandGroup>
        <CommandGroup heading="Leads">
          {workspace.leads.slice(0, 8).map((lead) => <CommandItem key={lead.id} value={`${lead.name} ${lead.phone} ${lead.city} ${lead.area} ${lead.stage}`} onSelect={() => go("/leads")}><Avatar name={lead.name} size="sm" /><span>{lead.name}</span><span className="ml-auto text-xs text-muted-foreground">{lead.phone}</span></CommandItem>)}
        </CommandGroup>
        <CommandGroup heading="Properties">
          {workspace.properties.slice(0, 8).map((property) => <CommandItem key={property.id} value={`${property.title} ${property.city} ${property.area} ${property.type} ${property.price}`} onSelect={() => go("/properties")}><Home className="h-4 w-4 text-brand-teal" /><span>{property.title}</span><span className="ml-auto text-xs text-muted-foreground">{property.city}</span></CommandItem>)}
        </CommandGroup>
      </CommandList>
    </CommandDialog>
  );
}

function CreateRecordDialog() {
  const workspace = useWorkspace();
  const [fields, setFields] = useState<Record<string, string>>({});
  const kind = workspace.createKind;
  const open = kind !== null;
  useEffect(() => { if (open) setFields({}); }, [kind, open]);
  const setField = (key: string, value: string) => setFields((current) => ({ ...current, [key]: value }));
  const title = kind === "lead" ? "Add a lead" : kind === "property" ? "Add a property" : kind === "follow-up" ? "Schedule a follow-up" : kind === "task" ? "Add a task" : "Add an expense";
  const update = (key: string, value: string) => setField(key, value);
  const submit = (event: FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    if (!kind) return;
    if (kind === "lead") workspace.addLead(fields);
    else if (kind === "property") workspace.addProperty(fields);
    else if (kind === "follow-up") workspace.addFollowup(fields);
    else workspace.addGeneric(kind === "task" ? "tasks" : "finance", fields);
    workspace.setCreateKind(null);
  };
  const commonField = (label: string, key: string, placeholder: string, required = false, type = "text") => (
    <label className="grid gap-1.5 text-sm font-medium text-foreground" key={key}>{label}{required && <span className="text-destructive">*</span>}<Input required={required} type={type} value={fields[key] ?? ""} onChange={(event) => update(key, event.target.value)} placeholder={placeholder} /></label>
  );
  return (
    <Dialog open={open} onOpenChange={(value) => { if (!value) workspace.setCreateKind(null); }}>
      <DialogContent className="max-h-[92dvh] overflow-y-auto sm:max-w-xl">
        <DialogHeader><DialogTitle>{title}</DialogTitle><DialogDescription>Keep the details simple; you can update them later.</DialogDescription></DialogHeader>
        <form onSubmit={submit} className="space-y-5">
          {kind === "lead" && <>
            <FormSection title="Contact" description="Who are you speaking with?">
              <div className="grid gap-4 sm:grid-cols-2">{commonField("Full name", "name", "e.g. Rohan Patel", true)}{commonField("Mobile number", "phone", "10 digit mobile", true, "tel")}</div>
            </FormSection>
            <FormSection title="Requirement" description="A few details help your team find the right match.">
              <div className="grid gap-4 sm:grid-cols-2">{commonField("Interest", "interest", "Buy · 2 BHK")}{commonField("Budget", "budget", "₹45–55 L")}{commonField("Preferred city", "city", "Ahmedabad")}{commonField("Preferred area", "area", "South Bopal")}</div>
            </FormSection>
            <div className="grid gap-4 sm:grid-cols-2"><FormSelect label="Priority" value={fields["priority"] ?? "Warm"} options={["Hot", "Warm", "Cold"]} onChange={(value) => update("priority", value)} /><FormSelect label="Assigned to" value={fields["assigned"] ?? "Rahul Mehta"} options={people.slice(0, 4)} onChange={(value) => update("assigned", value)} /></div>
          </>}
          {kind === "property" && <>
            <FormSection title="Listing details" description="Create a searchable property record.">
              <div className="grid gap-4 sm:grid-cols-2">{commonField("Property title", "title", "e.g. Aarohi Skyview", true)}<FormSelect label="Listing type" value={fields["type"] ?? "Sell"} options={["Sell", "Rent", "PG"]} onChange={(value) => update("type", value)} /><FormSelect label="Category" value={fields["category"] ?? "Apartment"} options={["Apartment", "Villa", "Shop", "Office", "Plot", "PG Room"]} onChange={(value) => update("category", value)} />{commonField("BHK / configuration", "bhk", "3 BHK")}</div>
            </FormSection>
            <FormSection title="Location and pricing" description="Help your team spot the right match quickly.">
              <div className="grid gap-4 sm:grid-cols-2">{commonField("City", "city", "Ahmedabad", true)}{commonField("Area", "area", "South Bopal")}{commonField("Price or rent", "price", "₹68 Lakh", true)}{commonField("Owner", "owner", "Owner name")}</div>
            </FormSection>
          </>}
          {kind === "follow-up" && <>
            <FormSection title="Who and when" description="Choose a person and set a clear next step.">
              <div className="grid gap-4 sm:grid-cols-2"><FormSelect label="Lead" value={fields["lead"] ?? leadSeed[0]?.name ?? "Aarav Patel"} options={workspace.leads.map((lead) => lead.name)} onChange={(value) => update("lead", value)} /><FormSelect label="Type" value={fields["type"] ?? "Call"} options={["Call", "WhatsApp", "Visit", "Meeting"]} onChange={(value) => update("type", value)} />{commonField("Date", "date", "", true, "date")}{commonField("Time", "time", "", true, "time")}</div>
            </FormSection>
          </>}
          {(kind === "task" || kind === "expense") && <FormSection title={kind === "task" ? "Task details" : "Expense details"} description="Add a simple mock record to your workspace.">
            <div className="grid gap-4 sm:grid-cols-2">{commonField(kind === "task" ? "Task title" : "Expense title", "title", kind === "task" ? "e.g. Call the owner" : "e.g. Site travel", true)}{commonField("Amount / value", "value", "₹5,000")}{commonField("Due date / category", "detail", kind === "task" ? "Today" : "Travel")}{commonField("Assigned to / paid to", "assigned", "Rahul Mehta")}</div>
          </FormSection>}
          <DialogFooter className="border-t border-border pt-4"><Button variant="outline" type="button" onClick={() => workspace.setCreateKind(null)}>Cancel</Button><Button type="submit"><Check className="h-4 w-4" />Save record</Button></DialogFooter>
        </form>
      </DialogContent>
    </Dialog>
  );
}

function FormSection({ title, description, children }: { title: string; description: string; children: ReactNode }) {
  return <section className="space-y-4 rounded-md border border-border p-4 sm:p-5"><div><h3 className="text-sm font-semibold text-foreground">{title}</h3><p className="mt-1 text-xs text-muted-foreground">{description}</p></div>{children}</section>;
}

function FormSelect({ label, value, options, onChange }: { label: string; value: string; options: string[]; onChange: (value: string) => void }) {
  return <label className="grid gap-1.5 text-sm font-medium text-foreground">{label}<Select value={value} onValueChange={onChange}><SelectTrigger><SelectValue placeholder={`Select ${label.toLowerCase()}`} /></SelectTrigger><SelectContent>{options.map((option) => <SelectItem key={option} value={option}>{option}</SelectItem>)}</SelectContent></Select></label>;
}

function ExportButton({ records, filename }: { records: Record<string, unknown>[]; filename: string }) {
  const exportCsv = () => {
    const columns = [...new Set(records.flatMap((record) => Object.keys(record)))];
    const rows = [columns, ...records.map((record) => columns.map((column) => String(record[column] ?? "")))];
    const csv = rows.map((row) => row.map((cell) => `"${String(cell).replaceAll('"', '""')}"`).join(",")).join("\n");
    const url = URL.createObjectURL(new Blob([csv], { type: "text/csv;charset=utf-8" }));
    const anchor = document.createElement("a");
    anchor.href = url;
    anchor.download = `${filename}.csv`;
    anchor.click();
    URL.revokeObjectURL(url);
    toast.success(`Exported ${records.length} ${filename} records`);
  };
  return <Button variant="outline" onClick={exportCsv}><Download className="h-4 w-4" /><span>Export</span></Button>;
}

function FilterDialog({ open, onOpenChange, status, setStatus, count }: { open: boolean; onOpenChange: (value: boolean) => void; status: string; setStatus: (value: string) => void; count: number }) {
  return <Dialog open={open} onOpenChange={onOpenChange}><DialogContent className="max-h-[95dvh] overflow-y-auto max-sm:fixed max-sm:inset-0 max-sm:top-0 max-sm:h-dvh max-sm:max-h-dvh max-sm:max-w-none max-sm:translate-x-0 max-sm:translate-y-0 max-sm:rounded-none sm:max-w-md"><DialogHeader><DialogTitle>Filters</DialogTitle><DialogDescription>Refine this list by status.</DialogDescription></DialogHeader><FormSelect label="Status" value={status} options={["All statuses", ...statusChoices]} onChange={setStatus} /><DialogFooter className="sticky bottom-0 bg-background pt-3"><Button variant="outline" onClick={() => setStatus("All statuses")}>Reset</Button><Button onClick={() => onOpenChange(false)}>Apply ({count} results)</Button></DialogFooter></DialogContent></Dialog>;
}

function DashboardPage() {
  const workspace = useWorkspace();
  const navigate = useNavigate();
  const pendingFollowups = workspace.followups.filter((item) => item.status === "Pending");
  const pendingLeads = workspace.leads.filter((lead) => !["Booked", "Lost"].includes(lead.stage)).slice(0, 5);
  return (
    <>
      <PageHeader title="Good morning, Rahul" description="Monday, 7 December 2026 · Here’s what deserves your attention today." action={<div className="flex flex-wrap gap-2"><Button variant="outline" onClick={() => workspace.openCreate("follow-up")}><CalendarDays className="h-4 w-4" /><span className="hidden sm:inline">Schedule follow-up</span></Button><Button onClick={() => workspace.openCreate("lead")}><Plus className="h-4 w-4" />Add lead</Button></div>} />
      <div className="mb-7 grid grid-cols-2 gap-3 md:grid-cols-4 xl:grid-cols-4 xl:gap-4">
        <KpiCard label="Today's follow-ups" value="08" change="2 due soon" icon={CalendarDays} tone="gold" />
        <KpiCard label="Pending leads" value="124" change="12 this week" icon={Users} />
        <KpiCard label="New leads today" value="06" change="18% vs. last week" icon={ArrowUpRight} tone="teal" />
        <KpiCard label="Hot leads" value="18" change="4 need a call" icon={Sparkles} tone="blue" />
        <KpiCard label="Total properties" value="246" change="12 added this month" icon={Home} />
        <KpiCard label="Available units" value="58" change="Across 14 projects" icon={Building2} tone="teal" />
        <KpiCard label="Sold this month" value="₹2.4 Cr" change="3 successful deals" icon={CircleDollarSign} tone="gold" />
        <KpiCard label="Customers" value="1,382" change="32 new this month" icon={Users} />
      </div>

      <div className="grid gap-5 xl:grid-cols-[minmax(0,1.55fr)_minmax(320px,0.9fr)]">
        <section className="rounded-xl border border-border bg-card p-4 sm:p-5">
          <SectionTitle title="Today's follow-ups" action={<Button variant="ghost" size="sm" onClick={() => void navigate({ to: "/follow-ups" })}>View all <ArrowRight className="h-4 w-4" /></Button>} />
          <div className="divide-y divide-border">
            {pendingFollowups.slice(0, 4).map((item) => {
              const matches = workspace.properties.filter((property) => property.city === (workspace.leads.find((lead) => lead.id === item.leadId)?.city ?? "Ahmedabad")).slice(0, 3);
              return <div key={item.id} className="py-4 first:pt-1 last:pb-1">
                <div className="flex flex-wrap items-center justify-between gap-3">
                  <div className="flex min-w-0 items-center gap-3"><span className="w-[76px] shrink-0 text-xs font-semibold text-primary">{item.time}</span><Avatar name={item.name} size="sm" /><div className="min-w-0"><button className="truncate text-left text-sm font-semibold text-foreground hover:text-brand-teal" onClick={() => void navigate({ to: "/leads" })}>{item.name}</button><p className="mt-0.5 text-xs text-muted-foreground">{item.type} · {item.assigned}</p></div></div>
                  <div className="flex items-center gap-2"><QuickContact phone={item.phone} name={item.name} compact /><Button variant="outline" size="sm" className="h-9" onClick={() => workspace.markFollowupDone(item.id)}><Check className="h-3.5 w-3.5" /><span className="hidden sm:inline">Done</span></Button></div>
                </div>
                {matches.length > 0 && <div className="mt-3 ml-[88px] flex flex-wrap items-center gap-2"><span className="text-[10px] font-semibold uppercase text-muted-foreground">Top matches</span>{matches.map((property) => <button key={property.id} onClick={() => void navigate({ to: "/properties" })} className="rounded-full border border-border bg-muted/40 px-2.5 py-1 text-[10px] text-muted-foreground hover:border-brand-amber hover:text-foreground">{property.title} · {property.bhk}</button>)}</div>}
              </div>;
            })}
          </div>
        </section>

        <section className="rounded-xl border border-border bg-card p-4 sm:p-5">
          <SectionTitle title="Lead funnel" action={<Button variant="ghost" size="icon" aria-label="Lead funnel details"><ChevronsUpDown className="h-4 w-4" /></Button>} />
          <div className="space-y-4">
            {[{ label: "New", value: 124, width: "100%" }, { label: "Contacted", value: 89, width: "72%" }, { label: "Site visit", value: 56, width: "48%" }, { label: "Negotiation", value: 31, width: "29%" }, { label: "Booked", value: 18, width: "18%" }].map((stage, index) => <div key={stage.label}><div className="mb-1.5 flex justify-between text-xs"><span className="text-muted-foreground">{stage.label}</span><span className="font-semibold text-foreground">{stage.value}</span></div><div className="h-2 overflow-hidden rounded-full bg-muted"><div className={cn("h-full rounded-full", index < 2 ? "bg-primary" : index < 4 ? "bg-brand-teal" : "bg-brand-amber")} style={{ width: stage.width }} /></div></div>)}
          </div>
          <div className="mt-5 flex items-center justify-between border-t border-border pt-4"><div><p className="text-xs text-muted-foreground">Lead conversion</p><p className="mt-1 text-xl font-semibold">14.5%</p></div><span className="flex items-center gap-1 text-xs font-medium text-brand-teal"><ArrowUpRight className="h-4 w-4" />2.8% this month</span></div>
        </section>
      </div>

      <div className="mt-5 grid gap-5 xl:grid-cols-[minmax(0,1.55fr)_minmax(320px,0.9fr)]">
        <section className="rounded-xl border border-border bg-card p-4 sm:p-5">
          <SectionTitle title="Income & expenses" action={<Button variant="outline" size="sm" onClick={() => void navigate({ to: "/finance" })}>This year <ChevronDown className="h-3.5 w-3.5" /></Button>} />
          <div className="h-56 w-full">
            <ResponsiveContainer width="100%" height="100%"><BarChart data={[{ month: "Jul", income: 22, expense: 12 }, { month: "Aug", income: 28, expense: 14 }, { month: "Sep", income: 24, expense: 13 }, { month: "Oct", income: 36, expense: 16 }, { month: "Nov", income: 31, expense: 15 }, { month: "Dec", income: 42, expense: 18 }]} margin={{ top: 8, right: 4, left: -20, bottom: 0 }}><CartesianGrid stroke="var(--border)" strokeDasharray="4 4" vertical={false} /><XAxis dataKey="month" axisLine={false} tickLine={false} tick={{ fill: "var(--muted-foreground)", fontSize: 11 }} /><YAxis axisLine={false} tickLine={false} tick={{ fill: "var(--muted-foreground)", fontSize: 10 }} /><Tooltip cursor={{ fill: "var(--muted)" }} /><Bar dataKey="income" name="Income (₹L)" fill="var(--chart-2)" radius={[4, 4, 0, 0]} /><Bar dataKey="expense" name="Expense (₹L)" fill="var(--chart-4)" radius={[4, 4, 0, 0]} /></BarChart></ResponsiveContainer>
          </div>
          <div className="mt-3 flex flex-wrap gap-4 text-xs text-muted-foreground"><span className="flex items-center gap-2"><i className="h-2.5 w-2.5 rounded-full bg-brand-teal" />Income</span><span className="flex items-center gap-2"><i className="h-2.5 w-2.5 rounded-full bg-brand-amber" />Expenses</span></div>
        </section>
        <section className="rounded-xl border border-border bg-card p-4 sm:p-5">
          <SectionTitle title="Property status" action={<Button variant="ghost" size="sm" onClick={() => void navigate({ to: "/properties" })}>View inventory <ArrowRight className="h-4 w-4" /></Button>} />
          <div className="flex flex-col items-center gap-2 sm:flex-row sm:justify-between">
            <div className="h-44 w-full max-w-[220px]"><ResponsiveContainer width="100%" height="100%"><PieChart><Pie data={[{ name: "Available", value: 58 }, { name: "Booked", value: 21 }, { name: "Sold", value: 17 }, { name: "Rented", value: 12 }]} dataKey="value" nameKey="name" innerRadius={56} outerRadius={78} paddingAngle={3} stroke="none">{["var(--chart-2)", "var(--chart-1)", "var(--chart-4)", "var(--chart-3)"].map((color) => <Cell key={color} fill={color} />)}</Pie><Tooltip /></PieChart></ResponsiveContainer></div>
            <div className="grid w-full grid-cols-2 gap-3 sm:grid-cols-1 sm:gap-2">{[{ name: "Available", value: "58", color: "bg-brand-teal" }, { name: "Booked", value: "21", color: "bg-primary" }, { name: "Sold", value: "17", color: "bg-brand-amber" }, { name: "Rented", value: "12", color: "bg-brand-info" }].map((entry) => <div key={entry.name} className="flex items-center gap-2 text-xs"><i className={cn("h-2.5 w-2.5 rounded-full", entry.color)} /><span className="text-muted-foreground">{entry.name}</span><span className="ml-auto font-semibold text-foreground">{entry.value}</span></div>)}</div>
          </div>
          <div className="mt-4 border-t border-border pt-4"><div className="flex items-center justify-between text-xs"><span className="text-muted-foreground">Today's attendance</span><span className="font-semibold text-foreground">18 / 21 present</span></div><div className="mt-2 h-2 overflow-hidden rounded-full bg-muted"><div className="h-full w-[86%] rounded-full bg-brand-teal" /></div><p className="mt-2 text-[11px] text-muted-foreground">2 late check-ins · 1 on leave</p></div>
        </section>
      </div>

      <div className="mt-5 grid gap-5 lg:grid-cols-2">
        <section className="rounded-xl border border-border bg-card p-4 sm:p-5">
          <SectionTitle title="Leads that need a nudge" action={<Button variant="ghost" size="sm" onClick={() => void navigate({ to: "/leads" })}>All leads <ArrowRight className="h-4 w-4" /></Button>} />
          <div className="divide-y divide-border">{pendingLeads.slice(0, 4).map((lead) => <div key={lead.id} className="flex items-center gap-3 py-3 first:pt-1 last:pb-1"><Avatar name={lead.name} size="sm" /><div className="min-w-0 flex-1"><p className="truncate text-sm font-medium">{lead.name}</p><p className="mt-0.5 truncate text-xs text-muted-foreground">{lead.interest} · {lead.city}</p></div><StatusPill>{lead.stage}</StatusPill><DropdownMenu><DropdownMenuTrigger asChild><Button variant="ghost" size="icon" aria-label={`Actions for ${lead.name}`}><MoreHorizontal className="h-4 w-4" /></Button></DropdownMenuTrigger><DropdownMenuContent align="end"><DropdownMenuItem onSelect={() => toast.info(`Transfer ${lead.name} to a teammate from the lead list.`)}>Transfer lead</DropdownMenuItem><DropdownMenuItem onSelect={() => void navigate({ to: "/leads" })}>Open lead list</DropdownMenuItem></DropdownMenuContent></DropdownMenu></div>)}</div>
        </section>
        <section className="rounded-xl border border-border bg-card p-4 sm:p-5">
          <SectionTitle title="Tasks due today" action={<Button variant="ghost" size="sm" onClick={() => void navigate({ to: "/tasks" })}>All tasks <ArrowRight className="h-4 w-4" /></Button>} />
          <div className="space-y-3">{[{ title: "Prepare booking documents", owner: "Priya Patel", time: "11:00 AM", done: false }, { title: "Confirm site visit with Aarav", owner: "Rahul Mehta", time: "12:30 PM", done: false }, { title: "Send updated brochure to Riya", owner: "Amit Shah", time: "2:00 PM", done: true }].map((task) => <div key={task.title} className="flex items-center gap-3 rounded-md border border-border/70 p-3"><Checkbox checked={task.done} onCheckedChange={() => toast.success(task.done ? "Task reopened" : "Task marked done")} aria-label={`Mark ${task.title} done`} /><div className="min-w-0 flex-1"><p className={cn("truncate text-sm font-medium", task.done && "text-muted-foreground line-through")}>{task.title}</p><p className="mt-0.5 text-xs text-muted-foreground">{task.owner} · {task.time}</p></div><Clock3 className="h-4 w-4 shrink-0 text-muted-foreground" /></div>)}</div>
        </section>
      </div>
    </>
  );
}

function LeadsPage() {
  const workspace = useWorkspace();
  const [query, setQuery] = useState("");
  const [stage, setStage] = useState("All stages");
  const [scope, setScope] = useState("All leads");
  const [filtersOpen, setFiltersOpen] = useState(false);
  const [selectedIds, setSelectedIds] = useState<string[]>([]);
  const [transferIds, setTransferIds] = useState<string[] | null>(null);
  const [detailLead, setDetailLead] = useState<LeadRecord | null>(null);
  const [editLead, setEditLead] = useState<LeadRecord | null>(null);
  const [deleteLead, setDeleteLead] = useState<LeadRecord | null>(null);
  const filtered = workspace.leads.filter((lead) => {
    const matchesQuery = Object.values(lead).some((value) => String(value).toLowerCase().includes(query.toLowerCase()));
    const matchesStage = stage === "All stages" || lead.stage === stage;
    const matchesScope = scope === "All leads" || lead.assigned === "Rahul Mehta";
    return matchesQuery && matchesStage && matchesScope;
  });
  const toggleSelected = (id: string, checked: boolean) => setSelectedIds((current) => checked ? [...new Set([...current, id])] : current.filter((value) => value !== id));
  const exportRecords = workspace.leads.map((lead) => ({ ...lead }));
  const updateLead = (fields: Record<string, string>) => {
    if (!editLead) return;
    const id = editLead.id;
    workspace.leads.filter((lead) => lead.id === id).forEach(() => undefined);
    workspace.addLead({ ...fields, name: fields["name"] || editLead.name, phone: fields["phone"] || editLead.phone });
    toast.info("A new version was saved as a local mock record.");
    setEditLead(null);
  };
  return (
    <>
      <PageHeader title="Leads" description="Keep every conversation moving toward the right property." action={<Button onClick={() => workspace.openCreate("lead")}><Plus className="h-4 w-4" />Add lead</Button>} />
      <section className="rounded-xl border border-border bg-card">
        <div className="flex flex-col gap-3 border-b border-border p-4 lg:flex-row lg:items-center lg:justify-between">
          <div className="flex items-center gap-1 rounded-md bg-muted p-1"><button onClick={() => setScope("My leads")} className={cn("rounded px-3 py-1.5 text-xs font-medium", scope === "My leads" ? "bg-background text-foreground shadow-sm" : "text-muted-foreground")}>My leads</button><button onClick={() => setScope("All leads")} className={cn("rounded px-3 py-1.5 text-xs font-medium", scope === "All leads" ? "bg-background text-foreground shadow-sm" : "text-muted-foreground")}>All leads <span className="ml-1 text-muted-foreground">{workspace.leads.length}</span></button></div>
          <div className="flex flex-wrap gap-2"><div className="relative min-w-[200px] flex-1 lg:w-64 lg:flex-none"><Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" /><Input className="pl-9" placeholder="Search name, phone, city…" value={query} onChange={(event) => setQuery(event.target.value)} aria-label="Search leads" /></div><div className="hidden md:block"><Select value={stage} onValueChange={setStage}><SelectTrigger className="w-[150px]"><SelectValue /></SelectTrigger><SelectContent>{["All stages", "New", "Contacted", "Site Visit", "Negotiation", "Booked", "Lost"].map((item) => <SelectItem value={item} key={item}>{item}</SelectItem>)}</SelectContent></Select></div><Button variant="outline" className="md:hidden" onClick={() => setFiltersOpen(true)}><Filter className="h-4 w-4" />Filter{stage !== "All stages" && <Badge className="h-5 min-w-5 justify-center rounded-full px-1">1</Badge>}</Button><ExportButton records={exportRecords} filename="trackdesk-leads" /></div>
        </div>
        {selectedIds.length > 0 && <div className="flex flex-wrap items-center gap-2 border-b border-border bg-brand-amber/10 px-4 py-3"><span className="mr-2 text-sm font-semibold">{selectedIds.length} selected</span><Button variant="outline" size="sm" onClick={() => setTransferIds(selectedIds)}>Transfer</Button><Button variant="outline" size="sm" onClick={() => toast.info("Selected lead stages can be updated here.")}>Change stage</Button><Button variant="ghost" size="sm" onClick={() => setSelectedIds([])}>Clear</Button></div>}
        <div className="hidden overflow-x-auto md:block"><table className="w-full min-w-[930px] text-left text-sm"><thead className="sticky top-[68px] z-10 bg-muted/70 text-[11px] uppercase tracking-wide text-muted-foreground"><tr><th className="w-10 px-4 py-3"><Checkbox checked={filtered.length > 0 && selectedIds.length === filtered.length} onCheckedChange={(checked) => setSelectedIds(checked === true ? filtered.map((lead) => lead.id) : [])} aria-label="Select all leads" /></th><th className="px-3 py-3">Lead</th><th className="px-3 py-3">Requirement</th><th className="px-3 py-3">Stage</th><th className="px-3 py-3">Priority</th><th className="px-3 py-3">Budget</th><th className="px-3 py-3">Assigned to</th><th className="px-3 py-3">Next follow-up</th><th className="px-4 py-3 text-right">Actions</th></tr></thead><tbody className="divide-y divide-border">{filtered.map((lead) => <tr key={lead.id} className="transition-colors hover:bg-muted/30"><td className="px-4 py-3"><Checkbox checked={selectedIds.includes(lead.id)} onCheckedChange={(checked) => toggleSelected(lead.id, checked === true)} aria-label={`Select ${lead.name}`} /></td><td className="px-3 py-3"><button className="flex items-center gap-2.5 text-left" onClick={() => setDetailLead(lead)}><Avatar name={lead.name} size="sm" /><span className="min-w-0"><span className="block font-semibold text-foreground hover:text-brand-teal">{lead.name}</span><span className="block text-xs text-muted-foreground">{lead.phone} · {lead.city}</span></span></button></td><td className="px-3 py-3"><span className="font-medium">{lead.interest}</span><span className="mt-0.5 block text-xs text-muted-foreground">{lead.area}</span></td><td className="px-3 py-3"><StatusPill>{lead.stage}</StatusPill></td><td className="px-3 py-3"><StatusPill>{lead.priority}</StatusPill></td><td className="px-3 py-3 font-medium">{lead.budget}</td><td className="px-3 py-3 text-muted-foreground">{lead.assigned}</td><td className="px-3 py-3 text-xs text-muted-foreground">{lead.followup}</td><td className="px-4 py-3"><div className="flex items-center justify-end gap-1"><QuickContact phone={lead.phone} name={lead.name} compact /><DropdownMenu><DropdownMenuTrigger asChild><Button variant="ghost" size="icon" aria-label={`More actions for ${lead.name}`}><MoreHorizontal className="h-4 w-4" /></Button></DropdownMenuTrigger><DropdownMenuContent align="end"><DropdownMenuItem onSelect={() => setDetailLead(lead)}>View details</DropdownMenuItem><DropdownMenuItem onSelect={() => setEditLead(lead)}>Edit lead</DropdownMenuItem><DropdownMenuItem onSelect={() => setTransferIds([lead.id])}>Transfer lead</DropdownMenuItem><DropdownMenuSeparator /><DropdownMenuItem onSelect={() => setDeleteLead(lead)} className="text-destructive">Delete</DropdownMenuItem></DropdownMenuContent></DropdownMenu></div></td></tr>)}</tbody></table></div>
        <div className="space-y-3 p-3 md:hidden">{filtered.map((lead) => <article key={lead.id} className="rounded-md border border-border p-3.5"><div className="flex items-start gap-3"><Checkbox checked={selectedIds.includes(lead.id)} onCheckedChange={(checked) => toggleSelected(lead.id, checked === true)} aria-label={`Select ${lead.name}`} className="mt-1" /><Avatar name={lead.name} /><button className="min-w-0 flex-1 text-left" onClick={() => setDetailLead(lead)}><span className="block truncate text-sm font-semibold">{lead.name}</span><span className="mt-1 block text-xs text-muted-foreground">{lead.phone} · {lead.city}</span></button><DropdownMenu><DropdownMenuTrigger asChild><Button variant="ghost" size="icon" aria-label={`More actions for ${lead.name}`}><MoreHorizontal className="h-4 w-4" /></Button></DropdownMenuTrigger><DropdownMenuContent align="end"><DropdownMenuItem onSelect={() => setDetailLead(lead)}>View</DropdownMenuItem><DropdownMenuItem onSelect={() => setEditLead(lead)}>Edit</DropdownMenuItem><DropdownMenuItem onSelect={() => setTransferIds([lead.id])}>Transfer</DropdownMenuItem><DropdownMenuItem onSelect={() => setDeleteLead(lead)} className="text-destructive">Delete</DropdownMenuItem></DropdownMenuContent></DropdownMenu></div><div className="mt-3 flex flex-wrap items-center gap-2"><StatusPill>{lead.stage}</StatusPill><StatusPill>{lead.priority}</StatusPill><span className="ml-auto text-sm font-semibold">{lead.budget}</span></div><div className="mt-3 flex items-center justify-between border-t border-border pt-3"><span className="text-xs text-muted-foreground">Next · {lead.followup}</span><QuickContact phone={lead.phone} name={lead.name} compact /></div></article>)}</div>
        {filtered.length === 0 && <EmptyState title="No leads match your search" description="Try another name, phone number or stage." action={<Button variant="outline" onClick={() => { setQuery(""); setStage("All stages"); }}>Clear filters</Button>} />}
        <div className="flex items-center justify-between border-t border-border px-4 py-3 text-xs text-muted-foreground"><span>Showing {filtered.length} of {workspace.leads.length} leads</span><div className="flex items-center gap-2"><Button variant="outline" size="icon" className="h-8 w-8" aria-label="Previous page"><ChevronLeft className="h-4 w-4" /></Button><span>1 / 1</span><Button variant="outline" size="icon" className="h-8 w-8" aria-label="Next page"><ChevronRight className="h-4 w-4" /></Button></div></div>
      </section>
      <FilterDialog open={filtersOpen} onOpenChange={setFiltersOpen} status={stage} setStatus={setStage} count={filtered.length} />
      <TransferDialog ids={transferIds} onClose={() => setTransferIds(null)} />
      <LeadDetailDialog lead={detailLead} onClose={() => setDetailLead(null)} />
      <EditLeadDialog lead={editLead} onClose={() => setEditLead(null)} onSave={updateLead} />
      <Dialog open={deleteLead !== null} onOpenChange={(open) => { if (!open) setDeleteLead(null); }}><DialogContent className="sm:max-w-sm"><DialogHeader><DialogTitle>Delete this lead?</DialogTitle><DialogDescription>{deleteLead?.name} will be removed from this local workspace.</DialogDescription></DialogHeader><DialogFooter><Button variant="outline" onClick={() => setDeleteLead(null)}>Cancel</Button><Button variant="destructive" onClick={() => { if (deleteLead) { toast.success(`${deleteLead.name} deleted from the mock list`); } setDeleteLead(null); }}>Delete lead</Button></DialogFooter></DialogContent></Dialog>
    </>
  );
}

function EditLeadDialog({ lead, onClose, onSave }: { lead: LeadRecord | null; onClose: () => void; onSave: (fields: Record<string, string>) => void }) {
  const [name, setName] = useState(lead?.name ?? "");
  const [phone, setPhone] = useState(lead?.phone ?? "");
  useEffect(() => { setName(lead?.name ?? ""); setPhone(lead?.phone ?? ""); }, [lead]);
  return <Dialog open={lead !== null} onOpenChange={(open) => { if (!open) onClose(); }}><DialogContent className="sm:max-w-md"><DialogHeader><DialogTitle>Edit lead</DialogTitle><DialogDescription>Update the primary contact details.</DialogDescription></DialogHeader><form onSubmit={(event) => { event.preventDefault(); onSave({ name, phone }); }} className="space-y-4"><label className="grid gap-1.5 text-sm font-medium">Name<Input value={name} onChange={(event) => setName(event.target.value)} required /></label><label className="grid gap-1.5 text-sm font-medium">Mobile<Input value={phone} onChange={(event) => setPhone(event.target.value.replace(/\D/g, "").slice(0, 10))} inputMode="numeric" maxLength={10} required /></label><DialogFooter><Button type="button" variant="outline" onClick={onClose}>Cancel</Button><Button type="submit">Save changes</Button></DialogFooter></form></DialogContent></Dialog>;
}

function TransferDialog({ ids, onClose }: { ids: string[] | null; onClose: () => void }) {
  const workspace = useWorkspace();
  const [assignee, setAssignee] = useState("Priya Patel");
  const [reason, setReason] = useState("Workload balance");
  const [note, setNote] = useState("");
  const [followupsToo, setFollowupsToo] = useState(true);
  const [notify, setNotify] = useState(true);
  const isOpen = ids !== null;
  const submit = () => {
    if (!ids || (reason === "Other" && !note.trim())) { toast.error("Add a reason note to continue."); return; }
    workspace.transferLeads(ids, assignee, reason === "Other" ? note : reason);
    if (followupsToo) toast.info("Pending follow-ups will move with the lead.");
    if (notify) toast.info(`${assignee} will be notified.`);
    onClose();
  };
  return <Dialog open={isOpen} onOpenChange={(open) => { if (!open) onClose(); }}><DialogContent className="sm:max-w-lg"><DialogHeader><DialogTitle>{ids && ids.length > 1 ? `Transfer ${ids.length} leads` : "Transfer lead"}</DialogTitle><DialogDescription>Choose a teammate and keep the handover clear.</DialogDescription></DialogHeader><div className="space-y-4"><div className="rounded-md bg-muted/60 p-3 text-sm"><p className="text-xs text-muted-foreground">Current owner</p><p className="mt-1 font-medium">{ids?.length === 1 ? workspace.leads.find((lead) => lead.id === ids[0])?.assigned ?? "Team" : `${ids?.length ?? 0} selected leads`}</p></div><FormSelect label="Transfer to" value={assignee} options={people.slice(0, 4)} onChange={setAssignee} /><FormSelect label="Reason" value={reason} options={["Employee left", "Workload balance", "Area expertise", "Customer request", "Other"]} onChange={setReason} />{reason === "Other" && <label className="grid gap-1.5 text-sm font-medium">Reason note <Input value={note} onChange={(event) => setNote(event.target.value)} placeholder="Add a short explanation" /></label>}<label className="flex items-center gap-2 text-sm"><Checkbox checked={followupsToo} onCheckedChange={(value) => setFollowupsToo(value === true)} />Transfer pending follow-ups</label><label className="flex items-center gap-2 text-sm"><Checkbox checked={notify} onCheckedChange={(value) => setNotify(value === true)} />Notify the new owner</label></div><DialogFooter><Button variant="outline" onClick={onClose}>Cancel</Button><Button onClick={submit}>Transfer lead</Button></DialogFooter></DialogContent></Dialog>;
}

function LeadDetailDialog({ lead, onClose }: { lead: LeadRecord | null; onClose: () => void }) {
  const workspace = useWorkspace();
  const [tab, setTab] = useState("Overview");
  const shortlistIds = lead ? workspace.shortlisted[lead.id] ?? [] : [];
  const matches = workspace.properties.filter((property) => lead && property.city === lead.city).slice(0, 4);
  const leadActivities = lead ? workspace.activities.filter((item) => item.leadId === lead.id) : [];
  return <Dialog open={lead !== null} onOpenChange={(open) => { if (!open) onClose(); }}><DialogContent className="max-h-[90dvh] overflow-y-auto sm:max-w-3xl"><DialogHeader><div className="flex flex-wrap items-center gap-3"><Avatar name={lead?.name ?? "Lead"} size="lg" /><div className="min-w-0"><DialogTitle>{lead?.name}</DialogTitle><DialogDescription>{lead?.phone} · {lead?.city}, {lead?.area}</DialogDescription></div>{lead && <div className="ml-auto flex flex-wrap gap-2"><QuickContact phone={lead.phone} name={lead.name} /><Button variant="outline" onClick={() => toast.info("Choose a property from the matching list to share.")}><Share2 className="h-4 w-4" />Share property</Button></div>}</div></DialogHeader><div className="flex flex-wrap gap-1 border-b border-border">{["Overview", "Matches", "Shortlist", "Activity timeline"].map((item) => <button key={item} onClick={() => setTab(item)} className={cn("border-b-2 px-3 py-2 text-xs font-medium", tab === item ? "border-brand-amber text-foreground" : "border-transparent text-muted-foreground")}>{item}</button>)}</div>{lead && tab === "Overview" && <div className="grid gap-3 sm:grid-cols-2">{[{ label: "Requirement", value: lead.interest }, { label: "Budget", value: lead.budget }, { label: "Stage", value: lead.stage }, { label: "Priority", value: lead.priority }, { label: "Assigned to", value: lead.assigned }, { label: "Next follow-up", value: lead.followup }, { label: "Lead source", value: lead.source }, { label: "Preferred area", value: lead.area }].map((item) => <div key={item.label} className="rounded-md border border-border p-3"><p className="text-xs text-muted-foreground">{item.label}</p><p className="mt-1 text-sm font-medium">{item.value}</p></div>)}</div>}{lead && tab === "Matches" && <div className="space-y-3">{matches.map((property, index) => <div key={property.id} className="flex items-center gap-3 rounded-md border border-border p-3"><img src={propertyPhoto.url} alt="Property" className="h-14 w-20 rounded object-cover" /><div className="min-w-0 flex-1"><div className="flex flex-wrap items-center gap-2"><p className="truncate text-sm font-semibold">{property.title}</p><StatusPill>{`${92 - index * 4}% match`}</StatusPill></div><p className="mt-1 text-xs text-muted-foreground">{property.bhk} · {property.area}, {property.city} · {property.price}</p><p className="mt-1 text-[10px] text-brand-teal">Budget ✓ · Area ✓ · {property.bhk} ✓</p></div><Button size="sm" variant="outline" onClick={() => workspace.addShortlist(lead.id, property)}>Shortlist</Button></div>)}{matches.length === 0 && <EmptyState title="No matching properties" description="Try widening the budget or preferred area." />}</div>}{lead && tab === "Shortlist" && <div className="space-y-2">{workspace.properties.filter((property) => shortlistIds.includes(property.id)).map((property) => <div key={property.id} className="flex items-center gap-3 rounded-md border border-border p-3"><img src={propertyPhoto.url} alt="Property" className="h-12 w-16 rounded object-cover" /><div><p className="text-sm font-semibold">{property.title}</p><p className="text-xs text-muted-foreground">{property.area}, {property.city} · {property.price}</p></div></div>)}{shortlistIds.length === 0 && <EmptyState title="No properties shortlisted yet" description="Matching properties can be saved here." />}</div>}{lead && tab === "Activity timeline" && <div className="space-y-4">{leadActivities.map((activity) => <div key={activity.id} className="flex gap-3"><span className="mt-1 h-2 w-2 rounded-full bg-brand-amber" /><div><p className="text-sm">{activity.text}</p><p className="mt-1 text-xs text-muted-foreground">{activity.time}</p></div></div>)}{leadActivities.length === 0 && <EmptyState title="No activity yet" description="Calls, transfers and notes will appear here." />}</div>}</DialogContent></Dialog>;
}

function PropertiesPage() {
  const workspace = useWorkspace();
  const [query, setQuery] = useState("");
  const [type, setType] = useState("All listing types");
  const [status, setStatus] = useState("All statuses");
  const [filterOpen, setFilterOpen] = useState(false);
  const [gridView, setGridView] = useState(false);
  const [shareProperty, setShareProperty] = useState<PropertyRecord | null>(null);
  const [detailProperty, setDetailProperty] = useState<PropertyRecord | null>(null);
  const visible = workspace.properties.filter((property) => Object.values(property).some((value) => String(value).toLowerCase().includes(query.toLowerCase())) && (type === "All listing types" || property.type === type) && (status === "All statuses" || property.status === status));
  const allRecords = workspace.properties.map((property) => ({ ...property }));
  return <>
    <PageHeader title="Properties" description="A live view of your inventory across Gujarat." action={<Button onClick={() => workspace.openCreate("property")}><Plus className="h-4 w-4" />Add property</Button>} />
    <section className="rounded-xl border border-border bg-card">
      <div className="flex flex-col gap-3 border-b border-border p-4 lg:flex-row lg:items-center lg:justify-between"><div><p className="text-sm font-semibold">Property inventory <span className="ml-1 font-normal text-muted-foreground">{workspace.properties.length} listings</span></p><p className="mt-1 text-xs text-muted-foreground">Sell, rent and PG opportunities managed by your team.</p></div><div className="flex flex-wrap gap-2"><div className="relative min-w-[200px] flex-1 lg:w-64 lg:flex-none"><Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" /><Input className="pl-9" placeholder="Search title, area, owner…" value={query} onChange={(event) => setQuery(event.target.value)} aria-label="Search properties" /></div><div className="hidden sm:block"><Select value={type} onValueChange={setType}><SelectTrigger className="w-[145px]"><SelectValue /></SelectTrigger><SelectContent>{["All listing types", "Sell", "Rent", "PG"].map((item) => <SelectItem key={item} value={item}>{item}</SelectItem>)}</SelectContent></Select></div><div className="hidden lg:block"><Select value={status} onValueChange={setStatus}><SelectTrigger className="w-[140px]"><SelectValue /></SelectTrigger><SelectContent>{["All statuses", "Available", "Booked", "Sold", "Rented", "Hold"].map((item) => <SelectItem key={item} value={item}>{item}</SelectItem>)}</SelectContent></Select></div><Button variant="outline" className="sm:hidden" onClick={() => setFilterOpen(true)}><Filter className="h-4 w-4" />Filter</Button><Button variant={gridView ? "default" : "outline"} size="icon" aria-label="Grid view" onClick={() => setGridView(true)}><LayoutDashboard className="h-4 w-4" /></Button><Button variant={!gridView ? "default" : "outline"} size="icon" aria-label="List view" onClick={() => setGridView(false)}><ListFilter className="h-4 w-4" /></Button><ExportButton records={allRecords} filename="trackdesk-properties" /></div></div>
      {gridView ? <div className="grid gap-4 p-4 sm:grid-cols-2 xl:grid-cols-3">{visible.map((property) => <PropertyCard key={property.id} property={property} onOpen={() => setDetailProperty(property)} onShare={() => setShareProperty(property)} />)}</div> : <>
        <div className="hidden overflow-x-auto md:block"><table className="w-full min-w-[850px] text-left text-sm"><thead className="sticky top-[68px] z-10 bg-muted/70 text-[11px] uppercase tracking-wide text-muted-foreground"><tr><th className="px-4 py-3">Property</th><th className="px-3 py-3">Listing type</th><th className="px-3 py-3">Location</th><th className="px-3 py-3">Configuration</th><th className="px-3 py-3">Price / rent</th><th className="px-3 py-3">Status</th><th className="px-4 py-3 text-right">Share</th></tr></thead><tbody className="divide-y divide-border">{visible.map((property) => <tr key={property.id} className="hover:bg-muted/30"><td className="px-4 py-3"><button onClick={() => setDetailProperty(property)} className="flex items-center gap-3 text-left"><img src={propertyPhoto.url} alt="Property" className="h-12 w-16 rounded object-cover" /><span><span className="block font-semibold">{property.title}</span><span className="mt-0.5 block text-xs text-muted-foreground">{property.category} · {property.owner}</span></span></button></td><td className="px-3 py-3"><StatusPill>{property.type}</StatusPill></td><td className="px-3 py-3">{property.area}<span className="mt-0.5 block text-xs text-muted-foreground">{property.city}</span></td><td className="px-3 py-3">{property.bhk}</td><td className="px-3 py-3 font-semibold">{property.price}</td><td className="px-3 py-3"><StatusPill>{property.status}</StatusPill></td><td className="px-4 py-3 text-right"><Button variant="outline" size="sm" onClick={() => setShareProperty(property)}><Share2 className="h-4 w-4" />Share</Button></td></tr>)}</tbody></table></div>
        <div className="grid gap-3 p-3 sm:grid-cols-2 md:hidden">{visible.map((property) => <PropertyCard key={property.id} property={property} onOpen={() => setDetailProperty(property)} onShare={() => setShareProperty(property)} />)}</div>
      </>}
      {visible.length === 0 && <EmptyState title="No properties match those filters" description="Try a different city, area or listing type." action={<Button variant="outline" onClick={() => { setQuery(""); setType("All listing types"); setStatus("All statuses"); }}>Reset filters</Button>} />}
      <div className="border-t border-border px-4 py-3 text-xs text-muted-foreground">Showing {visible.length} of {workspace.properties.length} properties</div>
    </section>
    <FilterDialog open={filterOpen} onOpenChange={setFilterOpen} status={status} setStatus={setStatus} count={visible.length} />
    <PropertyShareDialog property={shareProperty} onClose={() => setShareProperty(null)} />
    <PropertyDetailDialog property={detailProperty} onClose={() => setDetailProperty(null)} onShare={() => setShareProperty(detailProperty)} />
  </>;
}

function PropertyCard({ property, onOpen, onShare }: { property: PropertyRecord; onOpen: () => void; onShare: () => void }) {
  return <article className="overflow-hidden rounded-md border border-border bg-card"><button className="block w-full text-left" onClick={onOpen} aria-label={`Open ${property.title}`}><img src={propertyPhoto.url} alt={`${property.title}, ${property.bhk} in ${property.area}`} className="h-40 w-full object-cover" /><div className="p-3.5"><div className="flex items-start justify-between gap-2"><div className="min-w-0"><h3 className="truncate text-sm font-semibold">{property.title}</h3><p className="mt-1 flex items-center gap-1 text-xs text-muted-foreground"><MapPin className="h-3 w-3" />{property.area}, {property.city}</p></div><StatusPill>{property.type}</StatusPill></div><div className="mt-3 flex items-center justify-between border-t border-border pt-3"><span className="text-xs text-muted-foreground">{property.bhk} · {property.category}</span><span className="text-sm font-semibold">{property.price}</span></div></div></button><div className="flex items-center justify-between border-t border-border px-3.5 py-2.5"><StatusPill>{property.status}</StatusPill><Button variant="outline" size="sm" className="h-8" onClick={onShare}><Share2 className="h-3.5 w-3.5" />Share</Button></div></article>;
}

function PropertyShareDialog({ property, onClose }: { property: PropertyRecord | null; onClose: () => void }) {
  const workspace = useWorkspace();
  const [to, setTo] = useState("");
  const [message, setMessage] = useState("");
  useEffect(() => { if (property) setMessage(`🏠 *${property.title}* · ${property.bhk}\n📍 ${property.area}, ${property.city}\n💰 ${property.price}\n\nView details: trackdesk.app/p/${property.id}`); }, [property]);
  const openWhatsApp = () => {
    const lead = workspace.leads.find((item) => item.name.toLowerCase() === to.toLowerCase());
    const number = lead?.phone ?? to.replace(/\D/g, "");
    if (number.length !== 10) { toast.error("Choose a lead or enter a 10-digit mobile number."); return; }
    const url = `https://web.whatsapp.com/send?phone=91${number}&text=${encodeURIComponent(message)}`;
    window.open(url, "_blank", "noopener,noreferrer");
    if (lead && property) workspace.addShortlist(lead.id, property);
    toast.success("WhatsApp message prepared");
    onClose();
  };
  const copyMessage = async () => {
    try { await navigator.clipboard.writeText(message); toast.success("Message copied"); }
    catch { toast.error("Clipboard access is unavailable in this browser."); }
  };
  return <Dialog open={property !== null} onOpenChange={(open) => { if (!open) onClose(); }}><DialogContent className="max-h-[92dvh] overflow-y-auto sm:max-w-2xl"><DialogHeader><DialogTitle>Share property</DialogTitle><DialogDescription>Prepare a personal WhatsApp message with the property's key details.</DialogDescription></DialogHeader>{property && <div className="grid gap-5 md:grid-cols-[220px_1fr]"><div><img src={propertyPhoto.url} alt={property.title} className="h-36 w-full rounded-md object-cover" /><div className="mt-3 flex items-center justify-between"><span className="text-xs font-medium">Cover photo</span><Checkbox defaultChecked aria-label="Include the property photo" /></div><p className="mt-2 text-[11px] text-muted-foreground">1 of 1 selected · Static photo supplied for this workspace.</p><div className="mt-4 rounded-md bg-muted/60 p-3 text-xs text-muted-foreground">WhatsApp Web can't auto-attach images from a link. Use Copy message and attach the photo in the open chat.</div></div><div className="space-y-4"><FormSelect label="Send to" value={to || "Select a lead"} options={["Select a lead", "Enter number manually", ...workspace.leads.map((lead) => lead.name)]} onChange={(value) => setTo(value === "Select a lead" ? "" : value)} />{to === "Enter number manually" && <label className="grid gap-1.5 text-sm font-medium">Mobile number <Input value={to.replace("Enter number manually", "")} onChange={(event) => setTo(event.target.value.replace(/\D/g, "").slice(0, 10))} inputMode="numeric" maxLength={10} placeholder="10 digit number" /></label>}<div><div className="mb-2 flex flex-wrap gap-2">{["Title", "Price", "Location", "BHK and area", "Owner contact"].map((item) => <Badge key={item} variant="outline" className="rounded-full bg-muted/50">{item} <Check className="ml-1 h-3 w-3 text-brand-teal" /></Badge>)}</div><label className="grid gap-1.5 text-sm font-medium">Message preview<textarea value={message} onChange={(event) => setMessage(event.target.value)} rows={6} className="w-full resize-y rounded-md border border-input bg-background px-3 py-2 text-sm font-normal focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring" /></label></div><div className="flex flex-wrap gap-2"><Button className="bg-brand-whatsapp text-primary-foreground hover:bg-brand-whatsapp/90" onClick={openWhatsApp}><WhatsAppIcon />Open WhatsApp Web</Button><Button variant="outline" onClick={() => void copyMessage()}><ClipboardCheck className="h-4 w-4" />Copy message</Button><Button variant="outline" onClick={() => toast.info("The supplied static photo is ready to save from the property listing.")}><Download className="h-4 w-4" />Download photo</Button></div></div></div>}</DialogContent></Dialog>;
}

function PropertyDetailDialog({ property, onClose, onShare }: { property: PropertyRecord | null; onClose: () => void; onShare: () => void }) {
  const workspace = useWorkspace();
  const [tab, setTab] = useState("Overview");
  const interestedLeads = workspace.leads.filter((lead) => property && lead.city === property.city).slice(0, 5);
  return <Dialog open={property !== null} onOpenChange={(open) => { if (!open) onClose(); }}><DialogContent className="max-h-[90dvh] overflow-y-auto sm:max-w-3xl">{property && <><DialogHeader><div className="flex flex-wrap items-start gap-3"><img src={propertyPhoto.url} alt={property.title} className="h-20 w-28 rounded-md object-cover" /><div className="min-w-0 flex-1"><DialogTitle>{property.title}</DialogTitle><DialogDescription>{property.area}, {property.city}</DialogDescription><div className="mt-2 flex gap-2"><StatusPill>{property.type}</StatusPill><StatusPill>{property.status}</StatusPill></div></div><Button variant="outline" onClick={onShare}><Share2 className="h-4 w-4" />Share</Button></div></DialogHeader><div className="flex gap-1 border-b border-border">{["Overview", "Interested leads", "Share history"].map((item) => <button key={item} onClick={() => setTab(item)} className={cn("border-b-2 px-3 py-2 text-xs font-medium", tab === item ? "border-brand-amber text-foreground" : "border-transparent text-muted-foreground")}>{item}</button>)}</div>{tab === "Overview" && <div className="grid gap-3 sm:grid-cols-2">{[{ label: "Price / rent", value: property.price }, { label: "Configuration", value: `${property.bhk} · ${property.category}` }, { label: "Owner", value: property.owner }, { label: "Location", value: `${property.area}, ${property.city}` }].map((row) => <div key={row.label} className="rounded-md border border-border p-3"><p className="text-xs text-muted-foreground">{row.label}</p><p className="mt-1 text-sm font-medium">{row.value}</p></div>)}</div>}{tab === "Interested leads" && <div className="space-y-2">{interestedLeads.map((lead) => <div key={lead.id} className="flex flex-wrap items-center gap-3 rounded-md border border-border p-3"><Avatar name={lead.name} size="sm" /><div className="min-w-0 flex-1"><p className="text-sm font-semibold">{lead.name}</p><p className="text-xs text-muted-foreground">{lead.interest} · {lead.budget} · {lead.area}</p></div><StatusPill>{lead.priority}</StatusPill><QuickContact phone={lead.phone} name={lead.name} compact /></div>)}</div>}{tab === "Share history" && <div className="rounded-md border border-border p-4"><p className="text-sm font-medium">Shared with Riya Shah</p><p className="mt-1 text-xs text-muted-foreground">2 days ago · 1 photo · Message prepared in WhatsApp</p></div>}</>}</DialogContent></Dialog>;
}

function FollowupsPage() {
  const workspace = useWorkspace();
  const [scope, setScope] = useState("All follow-ups");
  const [query, setQuery] = useState("");
  const [filterOpen, setFilterOpen] = useState(false);
  const [status, setStatus] = useState("All statuses");
  const visible = workspace.followups.filter((item) => Object.values(item).some((value) => String(value).toLowerCase().includes(query.toLowerCase())) && (status === "All statuses" || item.status === status) && (scope !== "My follow-ups" || item.assigned === "Rahul Mehta") && (scope !== "Today" || item.time.includes("AM") || item.time.includes("PM")));
  return <><PageHeader title="Follow-ups" description="A thoughtful follow-up at the right moment makes all the difference." action={<Button onClick={() => workspace.openCreate("follow-up")}><Plus className="h-4 w-4" />Schedule follow-up</Button>} /><section className="rounded-xl border border-border bg-card"><div className="flex flex-col gap-3 border-b border-border p-4 lg:flex-row lg:items-center lg:justify-between"><div className="flex flex-wrap gap-1 rounded-md bg-muted p-1">{["My follow-ups", "All follow-ups", "Today"].map((item) => <button key={item} onClick={() => setScope(item)} className={cn("rounded px-3 py-1.5 text-xs font-medium", scope === item ? "bg-background text-foreground shadow-sm" : "text-muted-foreground")}>{item}</button>)}</div><div className="flex gap-2"><div className="relative min-w-[210px] flex-1"><Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" /><Input className="pl-9" placeholder="Search follow-ups…" value={query} onChange={(event) => setQuery(event.target.value)} aria-label="Search follow-ups" /></div><Button variant="outline" className="md:hidden" onClick={() => setFilterOpen(true)}><Filter className="h-4 w-4" />Filter</Button><div className="hidden md:block"><Select value={status} onValueChange={setStatus}><SelectTrigger className="w-[150px]"><SelectValue /></SelectTrigger><SelectContent>{["All statuses", "Pending", "Done"].map((item) => <SelectItem key={item} value={item}>{item}</SelectItem>)}</SelectContent></Select></div><ExportButton records={workspace.followups.map((item) => ({ ...item }))} filename="trackdesk-follow-ups" /></div></div><div className="divide-y divide-border">{visible.map((item) => <div key={item.id} className="flex flex-wrap items-center gap-3 p-4"><div className="grid h-10 w-10 shrink-0 place-items-center rounded-md bg-brand-amber/15 text-brand-amber"><CalendarDays className="h-4 w-4" /></div><div className="min-w-0 flex-1"><p className="text-sm font-semibold">{item.name}</p><p className="mt-1 text-xs text-muted-foreground">{item.type} · {item.assigned} · {item.time}</p></div><StatusPill>{item.status}</StatusPill><QuickContact phone={item.phone} name={item.name} compact />{item.status === "Pending" && <Button variant="outline" size="sm" onClick={() => workspace.markFollowupDone(item.id)}><Check className="h-4 w-4" />Done</Button>}</div>)}{visible.length === 0 && <EmptyState title="No follow-ups found" description="Adjust your filters or add a new follow-up." />}</div><div className="border-t border-border px-4 py-3 text-xs text-muted-foreground">Showing {visible.length} of {workspace.followups.length} follow-ups</div></section><FilterDialog open={filterOpen} onOpenChange={setFilterOpen} status={status} setStatus={setStatus} count={visible.length} /></>;
}

function getGenericRecords(page: PageKey): GenericRecord[] {
  const names = ["Aarav Patel", "Riya Shah", "Kunal Desai", "Meera Joshi", "Devang Trivedi", "Nisha Parmar", "Harshil Patel", "Isha Bhatt", "Mihir Vora", "Anaya Desai", "Parth Modi", "Tara Mehta", "Yash Shah", "Dhruvi Patel", "Samar Shah"];
  const choose = <T,>(list: readonly T[], index: number, fallback: T): T => list[index % list.length] ?? fallback;
  return Array.from({ length: 15 }, (_, index) => {
    const name = choose(names, index, "Workspace record");
    const city = choose(cities, index, "Ahmedabad");
    const employee = choose(people, index, "Rahul Mehta");
    const row: GenericRecord = { id: `${page.toUpperCase()}-${index + 1}`, title: name, subtitle: `Shree ${choose(["Aarohi", "Saffron", "Sundew", "Aangan", "Pratham"], index, "Aarohi")} ${choose(["Group", "Residency", "Realty", "Developers"], index, "Group")}`, detail: `${choose(["2 BHK", "Buy · Flat", "Residential", "Site visit", "Sales executive"], index, "Available")} · ${city}`, status: choose(statusChoices, index, "Active"), phone: `98${String(25000000 + index * 127).slice(0, 8)}`, value: choose(["₹48 Lakh", "₹65–75 L", "12 units", "₹25,000", "08 open"], index, "—"), city, assigned: employee, source: choose(["Referral", "99acres", "Website", "Walk-in", "Instagram"], index, "Referral") };
    if (page === "employees") row.detail = choose(["Sales Executive", "Broker", "Manager", "Telecaller"], index, "Broker");
    if (page === "customers") row.detail = choose(["Buyer", "Seller", "Tenant", "Investor"], index, "Buyer");
    if (page === "units") row.title = `Unit ${String(101 + index).padStart(3, "0")}`;
    if (page === "lands") row.detail = `${(1.2 + index * 0.15).toFixed(1)} vigha`;
    if (page === "finance") row.detail = `${choose(["Brokerage", "Rent", "Booking", "Travel", "Marketing"], index, "Other")} · 0${(index % 9) + 1} Dec`;
    if (page === "attendance") row.detail = "07 Dec 2026";
    if (page === "locations") row.subtitle = "Gujarat";
    if (page === "notices") { row.title = choose(["Weekly sales review", "New project launch briefing", "Holiday schedule", "Customer service update"], index, "Team update"); row.detail = "All employees"; row.status = index % 4 === 0 ? "Important" : "Normal"; }
    if (page === "notifications") { row.title = choose(["Follow-up due with Aarav Patel", "Lead transferred to Priya Patel", "Site visit scheduled", "New notice from admin"], index, "Workspace update"); row.detail = choose(["Follow-up", "Lead transfer", "Site visit", "Notice"], index, "Update"); row.subtitle = `${index + 1}h ago`; row.status = index % 3 === 0 ? "Unread" : "Read"; }
    if (page === "tasks") { row.title = choose(["Prepare booking documents", "Confirm site visit", "Send updated brochure", "Call property owner"], index, "Sales follow-up"); row.detail = `Due ${index + 1} Dec`; row.source = choose(["High", "Medium", "Low"], index, "Medium"); row.status = choose(["To Do", "In Progress", "Done"], index, "To Do"); }
    if (page === "todos") { row.title = choose(["Check site availability", "Review new requirements", "Follow up with owner", "Update project details"], index, "Review next step"); row.detail = `Due ${index + 1} Dec`; row.status = index % 4 === 0 ? "Done" : "Pending"; }
    if (page === "builders") row.title = choose(["Shree Aarohi Group", "Saffron Developers", "Aangan Realty", "Sundew Projects"], index, name);
    if (page === "projects") row.title = choose(["Aarohi Skyview", "Saffron Heights", "The Verdant", "Aangan Residency"], index, name);
    if (page === "walk-ins") row.detail = choose(["Buy · 3 BHK", "Rent · 2 BHK", "PG · Single", "Buy · Plot"], index, "Buy · 2 BHK");
    if (page === "expense-categories") row.title = choose(["Travel", "Marketing", "Office rent", "Site maintenance", "Utilities"], index, "Other");
    return row;
  });
}

function GenericListPage({ page }: { page: Exclude<PageKey, "dashboard" | "leads" | "properties" | "follow-ups"> }) {
  const workspace = useWorkspace();
  const info = pageInfo[page];
  const [query, setQuery] = useState("");
  const [filterOpen, setFilterOpen] = useState(false);
  const [status, setStatus] = useState("All statuses");
  const seeded = useMemo(() => getGenericRecords(page), [page]);
  const records = [...(workspace.extras[page] ?? []), ...seeded];
  const visible = records.filter((row) => Object.values(row).some((value) => String(value).toLowerCase().includes(query.toLowerCase())) && (status === "All statuses" || row.status === status));
  const addKind: Exclude<CreateKind, null> = page === "tasks" || page === "todos" ? "task" : page === "finance" || page === "expense-categories" ? "expense" : "lead";
  if (page === "reports") return <ReportsPage />;
  return <>
    <PageHeader title={info.title} description={info.description} action={<Button onClick={() => workspace.openCreate(addKind)}><Plus className="h-4 w-4" />{info.addLabel}</Button>} />
    <section className="rounded-xl border border-border bg-card">
      <div className="flex flex-col gap-3 border-b border-border p-4 lg:flex-row lg:items-center lg:justify-between"><div><p className="text-sm font-semibold">{info.title} <span className="ml-1 font-normal text-muted-foreground">{records.length} records</span></p><p className="mt-1 text-xs text-muted-foreground">Search and export across the complete mock list.</p></div><div className="flex flex-wrap gap-2"><div className="relative min-w-[210px] flex-1 lg:w-64 lg:flex-none"><Search className="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" /><Input className="pl-9" placeholder={`Search ${info.title.toLowerCase()}…`} value={query} onChange={(event) => setQuery(event.target.value)} aria-label={`Search ${info.title}`} /></div><Button variant="outline" className="md:hidden" onClick={() => setFilterOpen(true)}><Filter className="h-4 w-4" />Filter</Button><div className="hidden md:block"><Select value={status} onValueChange={setStatus}><SelectTrigger className="w-[150px]"><SelectValue /></SelectTrigger><SelectContent>{["All statuses", ...statusChoices, "Read", "Unread", "Important", "Normal"].map((item) => <SelectItem key={item} value={item}>{item}</SelectItem>)}</SelectContent></Select></div><ExportButton records={records.map((row) => ({ ...row }))} filename={`trackdesk-${page}`} /></div></div>
      <div className="hidden overflow-x-auto md:block"><table className="w-full min-w-[720px] text-left text-sm"><thead className="sticky top-[68px] z-10 bg-muted/70 text-[11px] uppercase tracking-wide text-muted-foreground"><tr>{info.columns.map((column) => <th key={column.key} className="px-4 py-3">{column.label}</th>)}<th className="px-4 py-3 text-right">Actions</th></tr></thead><tbody className="divide-y divide-border">{visible.map((row) => <tr key={row.id} className="hover:bg-muted/30">{info.columns.map((column) => <td key={column.key} className="px-4 py-3">{column.key === "status" ? <StatusPill>{row[column.key]}</StatusPill> : column.key === "title" ? <div className="font-semibold">{row[column.key]}<span className="mt-0.5 block text-xs font-normal text-muted-foreground">{row.id}</span></div> : <span className="text-muted-foreground">{row[column.key]}</span>}</td>)}<td className="px-4 py-3 text-right"><DropdownMenu><DropdownMenuTrigger asChild><Button variant="ghost" size="icon" aria-label={`Actions for ${row.title}`}><MoreHorizontal className="h-4 w-4" /></Button></DropdownMenuTrigger><DropdownMenuContent align="end"><DropdownMenuItem onSelect={() => toast.info(`${row.title} details opened`)}>View details</DropdownMenuItem><DropdownMenuItem onSelect={() => toast.info(`${row.title} is ready to edit`)}>Edit</DropdownMenuItem><DropdownMenuSeparator /><DropdownMenuItem onSelect={() => toast.success(`${row.title} marked done`)}>Mark done</DropdownMenuItem></DropdownMenuContent></DropdownMenu></td></tr>)}</tbody></table></div>
      <div className="space-y-3 p-3 md:hidden">{visible.map((row) => <article key={row.id} className="rounded-md border border-border p-3.5"><div className="flex items-start gap-3"><Avatar name={row.title} /><div className="min-w-0 flex-1"><p className="truncate text-sm font-semibold">{row.title}</p><p className="mt-1 truncate text-xs text-muted-foreground">{row.subtitle} · {row.city}</p></div><StatusPill>{row.status}</StatusPill></div><div className="mt-3 grid grid-cols-2 gap-2 border-t border-border pt-3 text-xs"><span className="text-muted-foreground">{row.detail}</span><span className="text-right font-medium">{row.value}</span></div><div className="mt-3 flex items-center justify-between"><span className="text-xs text-muted-foreground">{row.assigned}</span>{row.phone !== "—" && <QuickContact phone={row.phone} name={row.title} compact />}</div></article>)}</div>
      {visible.length === 0 && <EmptyState title="Nothing matches your search" description="Try another term or clear the current filter." action={<Button variant="outline" onClick={() => { setQuery(""); setStatus("All statuses"); }}>Reset</Button>} />}
      <div className="border-t border-border px-4 py-3 text-xs text-muted-foreground">Showing {visible.length} of {records.length} records</div>
    </section>
    <FilterDialog open={filterOpen} onOpenChange={setFilterOpen} status={status} setStatus={setStatus} count={visible.length} />
  </>;
}

function ReportsPage() {
  return <><PageHeader title="Reports" description="Understand conversion, team activity and monthly performance." action={<Button variant="outline" onClick={() => toast.success("Report exported as CSV") }><Download className="h-4 w-4" />Export report</Button>} /><div className="mb-5 flex flex-wrap gap-2"><Button variant="outline"><CalendarDays className="h-4 w-4" />1–31 December 2026 <ChevronDown className="h-3.5 w-3.5" /></Button><Button variant="outline"><Filter className="h-4 w-4" />All teams</Button></div><div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4"><KpiCard label="Lead conversion" value="14.5%" change="2.8%" icon={Activity} tone="teal" /><KpiCard label="New leads" value="186" change="12%" icon={Users} /><KpiCard label="Revenue this month" value="₹2.4 Cr" change="8.3%" icon={CircleDollarSign} tone="gold" /><KpiCard label="Avg. response time" value="26 min" change="6 min faster" icon={Clock3} tone="blue" /></div><div className="mt-5 grid gap-5 xl:grid-cols-2"><section className="rounded-xl border border-border bg-card p-4 sm:p-5"><SectionTitle title="Monthly lead activity" /><div className="h-64"><ResponsiveContainer width="100%" height="100%"><BarChart data={[{ month: "Jul", leads: 84, converted: 12 }, { month: "Aug", leads: 92, converted: 14 }, { month: "Sep", leads: 88, converted: 13 }, { month: "Oct", leads: 118, converted: 17 }, { month: "Nov", leads: 143, converted: 20 }, { month: "Dec", leads: 186, converted: 26 }]}><CartesianGrid stroke="var(--border)" strokeDasharray="4 4" vertical={false} /><XAxis dataKey="month" axisLine={false} tickLine={false} tick={{ fill: "var(--muted-foreground)", fontSize: 11 }} /><YAxis axisLine={false} tickLine={false} tick={{ fill: "var(--muted-foreground)", fontSize: 10 }} /><Tooltip /><Bar dataKey="leads" name="Leads" fill="var(--chart-1)" radius={[4, 4, 0, 0]} /><Bar dataKey="converted" name="Converted" fill="var(--chart-2)" radius={[4, 4, 0, 0]} /></BarChart></ResponsiveContainer></div></section><section className="rounded-xl border border-border bg-card p-4 sm:p-5"><SectionTitle title="Team performance" /><div className="divide-y divide-border">{[{ name: "Priya Patel", closed: "8 deals", revenue: "₹78 L", conversion: "18%" }, { name: "Rahul Mehta", closed: "6 deals", revenue: "₹64 L", conversion: "16%" }, { name: "Amit Shah", closed: "4 deals", revenue: "₹42 L", conversion: "12%" }, { name: "Meera Joshi", closed: "3 deals", revenue: "₹28 L", conversion: "10%" }].map((row, index) => <div key={row.name} className="flex items-center gap-3 py-3"><span className="w-6 text-xs text-muted-foreground">0{index + 1}</span><Avatar name={row.name} size="sm" /><span className="flex-1 text-sm font-medium">{row.name}</span><span className="hidden text-xs text-muted-foreground sm:block">{row.closed}</span><span className="text-sm font-semibold">{row.revenue}</span><span className="w-12 text-right text-xs text-brand-teal">{row.conversion}</span></div>)}</div></section></div></>;
}

function EmptyState({ title, description, action }: { title: string; description: string; action?: ReactNode }) {
  return <div className="flex flex-col items-center justify-center px-6 py-12 text-center"><span className="grid h-12 w-12 place-items-center rounded-full bg-muted text-muted-foreground"><Search className="h-5 w-5" /></span><h3 className="mt-4 text-sm font-semibold">{title}</h3><p className="mt-1 max-w-sm text-xs text-muted-foreground">{description}</p>{action && <div className="mt-4">{action}</div>}</div>;
}

export function TrackDeskPage({ page, title, description }: { page: PageKey; title?: string; description?: string }) {
  if (title) return <ViewContext.Provider value={{ title, ...(description ? { description } : {}) }}><TrackDeskPage page={page} /></ViewContext.Provider>;
  if (page === "dashboard") return <DashboardPage />;
  if (page === "leads") return <LeadsPage />;
  if (page === "properties") return <PropertiesPage />;
  if (page === "follow-ups") return <FollowupsPage />;
  return <GenericListPage page={page} />;
}

export function TrackDeskShell({ children }: { children: ReactNode }) {
  return <WorkspaceProvider><WorkspaceChrome>{children}</WorkspaceChrome></WorkspaceProvider>;
}

export function TrackDeskLogin() {
  const workspace = useWorkspace();
  const navigate = useNavigate();
  const [mobile, setMobile] = useState("");
  const [otp, setOtp] = useState("");
  const [step, setStep] = useState<"mobile" | "otp">("mobile");
  const [seconds, setSeconds] = useState(30);
  const inputRefs = useRef<Array<HTMLInputElement | null>>([]);
  useEffect(() => {
    if (step !== "otp" || seconds <= 0) return;
    const timer = window.setTimeout(() => setSeconds((value) => value - 1), 1000);
    return () => window.clearTimeout(timer);
  }, [seconds, step]);
  const sendOtp = (event: FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    if (!isValidIndianMobile(mobile)) { toast.error("Enter a 10-digit mobile number."); return; }
    setStep("otp");
    setSeconds(30);
    toast.success("Demo OTP sent. Enter any 6 digits to continue.");
  };
  const verify = (event: FormEvent<HTMLFormElement>) => {
    event.preventDefault();
    if (!isValidOtp(otp)) { toast.error("Enter all 6 digits to continue."); return; }
    workspace.setIsAuthenticated(true);
    toast.success("Welcome back, Rahul");
    void navigate({ to: "/" });
  };
  const pasteOtp = (event: React.ClipboardEvent<HTMLInputElement>) => {
    event.preventDefault();
    const digits = event.clipboardData.getData("text").replace(/\D/g, "").slice(0, 6);
    setOtp(digits);
    inputRefs.current[Math.min(digits.length, 5)]?.focus();
  };
  return <div className="flex min-h-dvh items-center justify-center bg-primary px-4 py-10"><div className="grid w-full max-w-5xl overflow-hidden rounded-lg border border-primary-foreground/10 bg-card shadow-2xl md:grid-cols-[0.9fr_1.1fr]"><div className="hidden flex-col justify-between bg-primary p-10 text-primary-foreground md:flex"><div><span className="grid h-12 w-12 place-items-center rounded-md bg-brand-amber text-primary"><Building2 className="h-6 w-6" /></span><h1 className="mt-8 text-3xl font-semibold">TrackDesk</h1><p className="mt-3 max-w-xs text-sm leading-6 text-primary-foreground/70">Your property business, organized.</p></div><div className="rounded-md border border-primary-foreground/15 bg-primary-foreground/5 p-5"><p className="text-sm leading-6">“A clear view of every conversation, project and next step.”</p><p className="mt-4 text-xs text-primary-foreground/55">Property operations for modern teams</p></div></div><div className="flex min-h-[520px] flex-col justify-center p-6 sm:p-10"><div className="mb-8 flex items-center gap-3 md:hidden"><span className="grid h-10 w-10 place-items-center rounded-md bg-primary text-primary-foreground"><Building2 className="h-5 w-5" /></span><div><p className="font-semibold">TrackDesk</p><p className="text-xs text-muted-foreground">Your property business, organized.</p></div></div>{step === "mobile" ? <form onSubmit={sendOtp} className="space-y-5"><div><p className="text-xs font-semibold uppercase tracking-wide text-brand-teal">Welcome back</p><h2 className="mt-2 text-2xl font-semibold">Sign in to TrackDesk</h2><p className="mt-2 text-sm text-muted-foreground">Use your mobile number to continue to your workspace.</p></div><label className="grid gap-1.5 text-sm font-medium">Mobile number <div className="flex"><span className="flex h-10 items-center rounded-l-md border border-r-0 border-input bg-muted px-3 text-sm text-muted-foreground">+91</span><Input className="rounded-l-none" value={mobile} onChange={(event) => setMobile(event.target.value.replace(/\D/g, "").slice(0, 10))} inputMode="numeric" maxLength={10} autoComplete="tel-national" placeholder="98765 43210" required /></div><span className="text-xs font-normal text-muted-foreground">Enter your 10-digit mobile number.</span></label><Button type="submit" className="h-11 w-full">Send OTP <ArrowRight className="h-4 w-4" /></Button><p className="text-center text-xs text-muted-foreground">Demo workspace · No SMS will be sent</p></form> : <form onSubmit={verify} className="space-y-6"><div><p className="text-xs font-semibold uppercase tracking-wide text-brand-teal">Secure sign in</p><h2 className="mt-2 text-2xl font-semibold">Verify your number</h2><p className="mt-2 text-sm text-muted-foreground">Enter the 6-digit OTP for +91 {mobile}</p></div><div className="flex justify-between gap-2">{Array.from({ length: 6 }, (_, index) => <Input key={index} ref={(element) => { inputRefs.current[index] = element; }} aria-label={`OTP digit ${index + 1}`} className="h-12 w-11 rounded-md text-center text-lg font-semibold sm:h-14 sm:w-14" value={otp[index] ?? ""} onChange={(event) => { const digit = event.target.value.replace(/\D/g, "").slice(-1); const next = otp.split(""); next[index] = digit; setOtp(next.join("").slice(0, 6)); if (digit) inputRefs.current[index + 1]?.focus(); }} onKeyDown={(event) => { if (event.key === "Backspace" && !otp[index]) inputRefs.current[index - 1]?.focus(); }} onPaste={index === 0 ? pasteOtp : undefined} inputMode="numeric" maxLength={1} />)}</div><div className="flex items-center justify-between text-xs"><button type="button" className="font-medium text-brand-teal hover:underline" onClick={() => { setStep("mobile"); setOtp(""); }}>Change number</button><button type="button" className="text-muted-foreground disabled:cursor-not-allowed" disabled={seconds > 0} onClick={() => { setSeconds(30); toast.success("A demo OTP is ready."); }}>{seconds > 0 ? `Resend OTP in ${seconds}s` : "Resend OTP"}</button></div><Button type="submit" className="h-11 w-full">Verify & log in <ArrowRight className="h-4 w-4" /></Button></form>}</div></div></div>;
}
export function TrackDeskMore() {
  const chrome = useChrome();
  return <div className="mx-auto max-w-2xl space-y-4">
    <div className="rounded-xl border border-border bg-card p-4 shadow-sm">
      <div className="flex items-center gap-3"><Avatar name="Rahul Mehta" size="lg" /><div className="min-w-0 flex-1"><p className="truncate font-semibold">Rahul Mehta</p><p className="text-xs text-muted-foreground">Sales manager · +91 98765 43210</p></div></div>
      <Button asChild variant="outline" className="mt-4 w-full"><Link to="/profile">View Profile</Link></Button>
    </div>
    {moreSections.map((section) => <section key={section.title} className="overflow-hidden rounded-xl border border-border bg-card shadow-sm">
      <h2 className="border-b border-border px-4 py-2.5 text-xs font-semibold uppercase tracking-wide text-muted-foreground">{section.title}</h2>
      <div className="divide-y divide-border">{section.items.map((item) => <Link key={item.to} to={item.to} className="flex min-h-12 items-center gap-3 px-4 text-sm hover:bg-muted"><span className="grid h-8 w-8 place-items-center rounded-lg bg-primary-soft text-primary"><item.icon className="h-[18px] w-[18px]" strokeWidth={1.75} /></span><span className="flex-1">{item.label}</span>{item.count && <span className="rounded-full bg-muted px-2 py-0.5 text-[11px] font-medium text-muted-foreground">{item.count}</span>}<ChevronRight className="h-4 w-4 text-muted-foreground" /></Link>)}</div>
    </section>)}
    <section className="overflow-hidden rounded-xl border border-border bg-card shadow-sm">
      <h2 className="border-b border-border px-4 py-2.5 text-xs font-semibold uppercase tracking-wide text-muted-foreground">Settings</h2>
      <div className="divide-y divide-border">
        <label className="flex min-h-12 items-center gap-3 px-4 text-sm"><span className="grid h-8 w-8 place-items-center rounded-lg bg-primary-soft text-primary"><Moon className="h-[18px] w-[18px]" strokeWidth={1.75} /></span><span className="flex-1">Dark mode</span><Switch checked={chrome.dark} onCheckedChange={chrome.setDark} aria-label="Dark mode" /></label>
        <button type="button" onClick={chrome.requestLogout} className="flex min-h-12 w-full items-center gap-3 px-4 text-left text-sm text-destructive hover:bg-muted"><span className="grid h-8 w-8 place-items-center rounded-lg bg-destructive/10"><LogOut className="h-[18px] w-[18px]" strokeWidth={1.75} /></span><span className="flex-1">Logout</span></button>
      </div>
    </section>
  </div>;
}

export function TrackDeskProfile() {
  const rows = [["Full name", "Rahul Mehta"], ["Role", "Sales manager"], ["Mobile", "+91 98765 43210"], ["Email", "rahul@trackdesk.in"], ["Branch", "Ahmedabad · South Bopal"], ["Joined", "12 March 2023"]];
  return <><PageHeader title="Profile" description="Your account details in this workspace." />
    <div className="grid gap-4 lg:grid-cols-[320px_minmax(0,1fr)]">
      <div className="rounded-xl border border-border bg-card p-6 text-center shadow-sm"><div className="flex justify-center"><Avatar name="Rahul Mehta" size="lg" /></div><p className="mt-3 font-semibold">Rahul Mehta</p><p className="text-sm text-muted-foreground">Sales manager</p></div>
      <div className="rounded-xl border border-border bg-card shadow-sm"><h2 className="border-b border-border px-5 py-3 text-sm font-semibold">Personal information</h2><dl className="grid gap-x-6 gap-y-4 p-5 sm:grid-cols-2">{rows.map(([label, value]) => <div key={label}><dt className="text-xs text-muted-foreground">{label}</dt><dd className="mt-0.5 text-sm font-medium">{value}</dd></div>)}</dl></div>
    </div>
  </>;
}
