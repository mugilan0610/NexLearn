import React from "react";
import { Search, Bell, Moon, Plus } from "lucide-react";

export function TopBar({ title = "EduGlass" }: { title?: string }) {
  return (
    <header className="sticky top-0 w-full z-40 bg-white/80 backdrop-blur-md border-b border-gray-100 shadow-sm">
      <div className="flex justify-between items-center px-6 py-3 max-w-[1440px] mx-auto">
        <div className="flex items-center gap-8">
          <h2 className="text-xl font-bold text-[#091426] tracking-tight">{title}</h2>
          <div className="relative max-w-md hidden lg:block">
            <Search className="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" size={18} />
            <input 
              type="text" 
              placeholder="Search courses..." 
              className="pl-10 pr-4 py-2 bg-gray-50 border-none rounded-full w-64 text-sm focus:ring-2 focus:ring-blue-500/20 transition-all outline-none"
            />
          </div>
        </div>

        <div className="flex items-center gap-4">
          <button className="bg-[#0058be] text-white px-5 py-2 rounded-full text-sm font-semibold hover:opacity-80 transition-opacity flex items-center gap-2">
            <Plus size={16} />
            Create New
          </button>
          
          <div className="flex items-center gap-2 px-2">
            <button className="p-2 text-gray-500 hover:text-blue-600 transition-colors">
              <Bell size={20} />
            </button>
            <button className="p-2 text-gray-500 hover:text-blue-600 transition-colors">
              <Moon size={20} />
            </button>
          </div>

          <div className="ml-2 border-2 border-blue-100 rounded-full p-0.5">
            <img 
              src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=100&auto=format&fit=crop" 
              alt="Avatar" 
              className="w-8 h-8 rounded-full object-cover"
            />
          </div>
        </div>
      </div>
    </header>
  );
}
