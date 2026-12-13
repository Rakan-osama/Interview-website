import { useMutation, useQueryClient } from "@tanstack/react-query";
import { Bookmark, ChevronDown, Database, FileCode, History, Network, Timer, BookOpen, Boxes, ClipboardList, CodeXml, MessagesSquare, CalendarDays, FolderKanban, Gauge, Layers3, Library, LogOut, Menu, NotebookPen, Route, TrendingUp, X } from "lucide-react";
import { useEffect, useRef, useState } from "react";
import { Link, NavLink, Outlet, useLocation, useNavigate } from "react-router-dom";
import { apiRequest, ensureCsrfCookie } from "../../shared/api/client";
import { useOnlineStatus } from "../../shared/hooks/useOnlineStatus";
import { useCurrentUser } from "../auth/useCurrentUser";

const primaryLinks = [
  ["/dashboard", "Training dashboard", Gauge], ["/tracks", "Learning tracks", BookOpen],
  ["/competencies", "Competency paths", Route],
  ["/concepts", "Concept library", Library],
] as const;
const practiceLinks = [
  ["/interview-studio", "Interview Studio", MessagesSquare],
  ["/questions", "Question bank", ClipboardList],
  ["/interview-studio?mode=sealed", "Mock interviews", Timer],
  ["/questions?retry=1", "Mistakes review", History],
] as const;
const labLinks = [
  ["/labs", "Engineering labs", Layers3],
  ["/tracks/php-fundamentals-0/lessons/strict-typing-0#exercise", "PHP playground", CodeXml],
  ["/labs#sql", "SQL engineering", Database],
  ["/labs#review", "Code review", FileCode],
  ["/labs#design", "System design", Network],
  ["/guides", "Feature guides", BookOpen],
  ["/projects", "Applied projects", FolderKanban],
] as const;
const personalLinks = [
  ["/progress", "My progress", TrendingUp],
  ["/notes", "Notes", NotebookPen],
  ["/questions?saved=1", "Saved questions", Bookmark],
  ["/planner", "Study planner", CalendarDays],
  ["/resources", "Books and references", Boxes],
] as const;

export function AppShell() {
  const [updateAvailable, setUpdateAvailable] = useState(false);
  useEffect(() => {
    if (!import.meta.env.PROD || updateAvailable) return;
    const entry = document.querySelector<HTMLScriptElement>('script[type="module"][src]')?.getAttribute("src");
    if (!entry) return;
    const controller = new AbortController();
    const checkVersion = async () => {
      if (!navigator.onLine || document.hidden) return;
      try {
        const response = await fetch("/spa/index.html", {cache:"no-store", signal:controller.signal});
        if (!response.ok) return;
        const html = await response.text();
        const latest = new DOMParser().parseFromString(html, "text/html")
          .querySelector('script[type="module"][src]')?.getAttribute("src");
        if (latest && latest !== entry) setUpdateAvailable(true);
      } catch {
        // A failed background check should never interrupt local study or unsaved work.
      }
    };
    document.addEventListener("visibilitychange", checkVersion);
    window.addEventListener("online", checkVersion);
    return () => {
      controller.abort();
      document.removeEventListener("visibilitychange", checkVersion);
      window.removeEventListener("online", checkVersion);
    };
  }, [updateAvailable]);
  const [mobileOpen, setMobileOpen] = useState(false);
  const trigger = useRef<HTMLButtonElement>(null);
  const closeButton = useRef<HTMLButtonElement>(null);
  useEffect(() => {
    if (!mobileOpen) return;
    const menuButton = trigger.current;
    const desktop = window.matchMedia("(min-width: 901px)");
    const close = () => setMobileOpen(false);
    const onKey = (event: KeyboardEvent) => {
      if (event.key === "Escape") close();
    };
    closeButton.current?.focus();
    desktop.addEventListener("change", close);
    document.addEventListener("keydown", onKey);
    return () => {
      desktop.removeEventListener("change", close);
      document.removeEventListener("keydown", onKey);
      menuButton?.focus({ preventScroll: true });
    };
  }, [mobileOpen]);
  const online = useOnlineStatus();
  const user = useCurrentUser();
  const queryClient = useQueryClient();
  const navigate = useNavigate();
  const logout = useMutation({
    mutationFn: async () => { await ensureCsrfCookie(); return apiRequest("/auth/logout", { method: "POST" }); },
    onSuccess: () => { queryClient.clear(); navigate("/login", { replace: true }); },
  });
  const links = user.data?.role === "admin" ? [...personalLinks, ["/admin", "Content management", Layers3] as const] : personalLinks;

  return <div className="workspace" dir="ltr">
    <button ref={trigger} aria-expanded={mobileOpen} aria-controls="workspace-navigation" className="mobile-menu" onClick={() => setMobileOpen(true)} aria-label="Open navigation"><Menu /></button>
    <aside id="workspace-navigation" aria-label="Workspace navigation" className={`sidebar ${mobileOpen ? "open" : ""}`}>
      <div className="sidebar-brand"><NavLink to="/dashboard" onClick={() => setMobileOpen(false)}><span>BL</span><div><strong>Backend Lab</strong><small>Software Engineering</small></div></NavLink><button ref={closeButton} onClick={() => setMobileOpen(false)} aria-label="Close navigation"><X /></button></div>
      <div className="sidebar-scroll">
        <SidebarNav title="Workspace" links={primaryLinks} close={() => setMobileOpen(false)} />
        <SidebarNav title="Interview preparation" links={practiceLinks} close={() => setMobileOpen(false)} />
        <SidebarNav title="Engineering" links={labLinks} close={() => setMobileOpen(false)} />
        <SidebarNav title="Personal" links={links} close={() => setMobileOpen(false)} />
      </div>
      <div className="sidebar-account"><div className="avatar">{user.data?.name.slice(0, 1).toUpperCase()}</div><div><strong dir="auto">{user.data?.name}</strong><small>{user.data?.email}</small></div><button aria-label="Sign out" title="Sign out" onClick={() => logout.mutate()}><LogOut size={18} /></button></div>
    </aside>
    {mobileOpen && <button tabIndex={-1} className="sidebar-backdrop" onClick={() => setMobileOpen(false)} aria-label="Close navigation" />}
    <div className="workspace-main" inert={mobileOpen}><header className="workspace-header"><span>Learning workspace</span><span className={`connection ${online ? "online" : ""}`}>{online ? "Online — synchronization enabled" : "Offline — changes saved locally"}</span></header>
      {updateAvailable && <div className="workspace-update" role="status">
        <span>A new version is available. Save your work before reloading.</span>
        <button className="button secondary" onClick={() => window.location.reload()}>Reload website</button>
      </div>}
      <main><Outlet /></main></div>
  </div>;
}

type NavTuple = readonly [string, string, typeof Gauge];
function SidebarNav({ title, links, close }: { title: string; links: readonly NavTuple[]; close: () => void }) {
  const { pathname, search, hash } = useLocation();
  const filters = new URLSearchParams(search);
  const [collapsed, setCollapsed] = useState(false);
  const active = pathname === "/questions" && filters.has("retry") ? "/questions?retry=1"
    : pathname === "/questions" && filters.has("saved") ? "/questions?saved=1"
    : pathname === "/interview-studio" && filters.get("mode") === "sealed" ? "/interview-studio?mode=sealed"
    : pathname === "/labs" && ["#review","#sql","#design"].includes(hash) ? pathname+hash
    : pathname.endsWith("/strict-typing-0") && hash === "#exercise" ? pathname+hash
    : "/"+pathname.split("/")[1];
  return <nav className="sidebar-nav" aria-label={title}>
    <button type="button" aria-expanded={!collapsed} onClick={()=>setCollapsed(!collapsed)}>
      {title}<ChevronDown size={15} aria-hidden="true"/>
    </button>
    {!collapsed && links.map(([href,label,Icon]) =>
      <Link key={href} className={active===href?"active":undefined} aria-current={active===href?"page":undefined} to={href} onClick={close}>
        <Icon size={18} aria-hidden="true"/><span>{label}</span>
      </Link>)}
  </nav>;
}
