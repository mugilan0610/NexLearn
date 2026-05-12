import React from "react";
import { BrowserRouter as Router, Routes, Route, Navigate, useLocation } from "react-router-dom";
import { Sidebar } from "./components/Sidebar";
import { TopBar } from "./components/TopBar";
import { Dashboard } from "./pages/Dashboard";
import { CoursePlayer } from "./pages/CoursePlayer";
import { LandingPage } from "./pages/LandingPage";
import { Assignments } from "./pages/Assignments";

function DashboardLayout({ children, title }: { children: React.ReactNode, title?: string }) {
  return (
    <div className="flex min-h-screen bg-[#f8f9ff]">
      <Sidebar />
      <div className="flex-1 md:ml-[280px]">
        <TopBar title={title} />
        <main className="p-6 md:p-10 max-w-[1440px] mx-auto">
          {children}
        </main>
      </div>
    </div>
  );
}

function PageTitle() {
  const location = useLocation();
  const path = location.pathname;
  
  if (path === "/dashboard") return <DashboardLayout title="Student Dashboard"><Dashboard /></DashboardLayout>;
  if (path === "/assignments") return <DashboardLayout title="My Assignments"><Assignments /></DashboardLayout>;
  if (path.startsWith("/course/")) return <DashboardLayout title="Course View"><CoursePlayer /></DashboardLayout>;
  
  return <div className="p-20 text-center"><h1 className="text-4xl font-bold">Page Not Found</h1></div>;
}

export default function App() {
  return (
    <Router>
      <Routes>
        <Route path="/" element={<LandingPage />} />
        <Route path="/dashboard" element={<PageTitle />} />
        <Route path="/assignments" element={<PageTitle />} />
        <Route path="/course/:id" element={<PageTitle />} />
        {/* Redirect others to landing or dashboard */}
        <Route path="*" element={<Navigate to="/" />} />
      </Routes>
    </Router>
  );
}
