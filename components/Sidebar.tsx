import React from "react";
import { 
  LayoutDashboard, 
  GraduationCap, 
  ClipboardList, 
  LineChart, 
  Users, 
  Settings, 
  HelpCircle, 
  LogOut,
  ChevronRight
} from "lucide-react";
import { cn } from "@/src/lib/utils";
import { Link, useLocation } from "react-router-dom";

const navItems = [
  { icon: LayoutDashboard, label: "Dashboard", href: "/dashboard" },
  { icon: GraduationCap, label: "My Courses", href: "/courses" },
  { icon: ClipboardList, label: "Assignments", href: "/assignments" },
  { icon: LineChart, label: "Analytics", href: "/analytics" },
  { icon: Users, label: "Community", href: "/community" },
  { icon: Settings, label: "Settings", href: "/settings" },
];

export function Sidebar() {
  const location = useLocation();

  return (
    <aside className="fixed left-0 top-0 h-full w-[280px] glass-dark z-50 hidden md:flex flex-col py-8">
      <div className="px-8 mb-12">
        <h1 className="text-2xl text-white font-bold tracking-tight">EduGlass Pro</h1>
        <p className="text-white/60 text-sm">Learning Portal</p>
      </div>

      <nav className="flex-1 space-y-1">
        {navItems.map((item) => {
          const isActive = location.pathname === item.href;
          return (
            <Link
              key={item.label}
              to={item.href}
              className={cn(
                "flex items-center gap-4 px-8 py-4 transition-all duration-200 border-l-4",
                isActive 
                  ? "bg-blue-600/20 text-white border-blue-500" 
                  : "text-white/70 border-transparent hover:bg-white/5 hover:text-white"
              )}
            >
              <item.icon size={20} />
              <span className="font-medium">{item.label}</span>
            </Link>
          );
        })}
      </nav>

      <div className="px-8 mt-8 space-y-8">
        <button className="w-full bg-[#0058be] text-white py-3 px-4 rounded-xl font-semibold shadow-lg shadow-blue-500/20 hover:scale-105 active:scale-95 transition-transform">
          Upgrade to Pro
        </button>

        <div className="pt-8 border-t border-white/10 space-y-2">
          <button className="flex items-center gap-4 w-full px-4 py-2 text-white/70 hover:text-white transition-colors">
            <HelpCircle size={20} />
            <span className="font-medium">Help Center</span>
          </button>
          <button className="flex items-center gap-4 w-full px-4 py-2 text-white/70 hover:text-white transition-colors">
            <LogOut size={20} />
            <span className="font-medium">Logout</span>
          </button>
        </div>
      </div>
    </aside>
  );
}
