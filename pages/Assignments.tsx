import React from "react";
import { ClipboardList, Clock, AlertCircle, CheckCircle2 } from "lucide-react";

const assignments = [
  {
    id: "A1",
    title: "Backend Architecture Diagram",
    course: "Advanced PHP Systems",
    dueDate: "Tomorrow, 23:59",
    status: "pending",
    priority: "high",
  },
  {
    id: "A2",
    title: "Database Indexing Research",
    course: "Data Visualization",
    dueDate: "Oct 24, 2024",
    status: "submitted",
    priority: "medium",
  },
  {
    id: "A3",
    title: "UI Component Library Task",
    course: "UI/UX Principles",
    dueDate: "Oct 28, 2024",
    status: "graded",
    priority: "low",
    grade: "98/100",
  },
];

export function Assignments() {
  return (
    <div className="space-y-8 animate-in fade-in duration-700">
      <section>
        <h3 className="text-3xl font-bold text-gray-900 mb-2">Assignments</h3>
        <p className="text-gray-500">Track your tasks and deadlines across all enrolled courses.</p>
      </section>

      <div className="grid grid-cols-1 gap-4">
        {assignments.map((item) => (
          <div key={item.id} className="glass-card p-6 rounded-2xl flex flex-col md:flex-row items-start md:items-center justify-between gap-6 hover:border-blue-200 transition-colors">
            <div className="flex items-center gap-6">
              <div className={`p-4 rounded-2xl ${
                item.status === 'submitted' ? 'bg-blue-50 text-blue-600' :
                item.status === 'graded' ? 'bg-emerald-50 text-emerald-600' :
                'bg-orange-50 text-orange-600'
              }`}>
                <ClipboardList size={28} />
              </div>
              <div>
                <h5 className="text-lg font-bold text-gray-900">{item.title}</h5>
                <p className="text-gray-500 text-sm font-medium">{item.course}</p>
              </div>
            </div>

            <div className="flex flex-wrap items-center gap-8 w-full md:w-auto">
              <div>
                <p className="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Due Date</p>
                <div className="flex items-center gap-2 text-sm font-bold text-slate-700">
                  <Clock size={14} className="text-gray-400" />
                  {item.dueDate}
                </div>
              </div>

              <div>
                <p className="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Status</p>
                <div className={`text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider ${
                  item.status === 'pending' ? 'bg-orange-100 text-orange-600' :
                  item.status === 'submitted' ? 'bg-blue-100 text-blue-600' :
                  'bg-emerald-100 text-emerald-600'
                }`}>
                  {item.status}
                </div>
              </div>

              <div className="md:w-32">
                {item.status === 'graded' ? (
                  <div className="text-center">
                    <p className="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Grade</p>
                    <p className="text-emerald-600 font-black text-xl">{item.grade}</p>
                  </div>
                ) : (
                  <button className="w-full btn-primary text-sm py-2">
                    Submit Task
                  </button>
                )}
              </div>
            </div>
          </div>
        ))}
      </div>

      <div className="bg-[#091426] p-10 rounded-[40px] text-white flex flex-col md:flex-row items-center justify-between gap-10">
        <div className="space-y-4 text-center md:text-left">
          <h4 className="text-3xl font-bold">Stay ahead of <br /> your deadlines</h4>
          <p className="text-white/50 max-w-sm">Connect your calendar to sync all course assignments and never miss a submission.</p>
          <button className="btn-primary mt-4">Connect Google Calendar</button>
        </div>
        <div className="relative w-48 h-48 flex items-center justify-center">
            <div className="absolute inset-0 bg-blue-500/20 rounded-full blur-3xl animate-pulse" />
            <div className="z-10 bg-white/10 backdrop-blur-xl border border-white/20 p-8 rounded-3xl">
              <AlertCircle size={64} className="text-blue-400" />
            </div>
        </div>
      </div>
    </div>
  );
}
