import React, { useEffect, useState } from "react";
import { 
  Flame, 
  TrendingUp, 
  Clock, 
  CheckCircle2, 
  Play
} from "lucide-react";
import { 
  BarChart, 
  Bar, 
  XAxis, 
  YAxis, 
  ResponsiveContainer, 
  Cell,
  LineChart,
  Line,
  Tooltip
} from "recharts";
import { motion } from "motion/react";
import { Link } from "react-router-dom";
import { cn } from "../lib/utils";

const studyData = [
  { day: "Mon", hours: 4.2 },
  { day: "Tue", hours: 5.1 },
  { day: "Wed", hours: 6.2 },
  { day: "Thu", hours: 3.8 },
  { day: "Fri", hours: 4.5 },
  { day: "Sat", hours: 5.8 },
  { day: "Sun", hours: 2.5 },
];

const consistencyData = Array.from({ length: 30 }, (_, i) => ({
  day: `Day ${i + 1}`,
  current: Math.sin(i / 2) * 20 + 50 + (Math.random() * 10),
  previous: Math.sin(i / 2.2) * 15 + 40 + (Math.random() * 8),
}));

export function Dashboard() {
  const [courses, setCourses] = useState([]);
  const [stats, setStats] = useState(null);

  useEffect(() => {
    fetch("/api/stats").then(res => res.json()).then(setStats);
    fetch("/api/courses").then(res => res.json()).then(setCourses);
  }, []);

  if (!stats) return null;

  return (
    <div className="space-y-8 animate-in fade-in duration-700">
      <section>
        <h3 className="text-3xl font-bold text-gray-900 mb-2">Welcome back, Alex!</h3>
        <p className="text-gray-500 text-lg">You've completed {stats.weeklyProgress}% of your weekly goals. Keep the momentum going!</p>
      </section>

      {/* Stats Grid */}
      <section className="grid grid-cols-1 md:grid-cols-4 gap-6">
        <StatCard 
          icon={<Flame className="text-emerald-600" />} 
          bg="bg-emerald-50" 
          label="Daily Streak" 
          value={`${stats.streak} Days`} 
          sub="+2 days" 
        />
        <StatCard 
          icon={<TrendingUp className="text-blue-600" />} 
          bg="bg-blue-50" 
          label="Performance Score" 
          value={`${stats.performance}/100`} 
          sub="Top 5%" 
        />
        <StatCard 
          icon={<Clock className="text-slate-600" />} 
          bg="bg-slate-50" 
          label="Total Study Hours" 
          value={`${stats.studyHours}h`} 
          sub="This week" 
        />
        <StatCard 
          icon={<CheckCircle2 className="text-indigo-600" />} 
          bg="bg-indigo-50" 
          label="Courses Finished" 
          value={stats.coursesFinished} 
          sub="Overall" 
        />
      </section>

      {/* Charts Section */}
      <section className="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div className="lg:col-span-2 glass-card p-6 rounded-2xl">
          <div className="flex justify-between items-center mb-6">
            <h5 className="text-lg font-bold">Study Hours Analysis</h5>
            <select className="bg-gray-100 border-none text-sm font-semibold rounded-lg px-3 py-1.5 outline-none">
              <option>Last 7 Days</option>
              <option>Last 30 Days</option>
            </select>
          </div>
          <div className="h-64">
            <ResponsiveContainer width="100%" height="100%">
              <BarChart data={studyData}>
                <XAxis 
                  dataKey="day" 
                  axisLine={false} 
                  tickLine={false} 
                  tick={{ fontSize: 12, fill: '#6b7280' }}
                  dy={10}
                />
                <Bar dataKey="hours" radius={[8, 8, 8, 8]}>
                  {studyData.map((entry, index) => (
                    <Cell key={`cell-${index}`} fill={entry.day === 'Wed' ? '#0058be' : '#e5eeff'} />
                  ))}
                </Bar>
                <Tooltip 
                  cursor={{ fill: 'transparent' }}
                  content={({ active, payload }) => {
                    if (active && payload && payload.length) {
                      return (
                        <div className="bg-white p-2 shadow-lg rounded-lg border border-gray-100 text-xs font-bold text-blue-600">
                          {payload[0].value}h
                        </div>
                      );
                    }
                    return null;
                  }}
                />
              </BarChart>
            </ResponsiveContainer>
          </div>
        </div>

        <div className="glass-card p-6 rounded-2xl flex flex-col">
          <h5 className="text-lg font-bold mb-6">Course Progress</h5>
          <div className="flex-1 flex items-center justify-center relative">
            <div className="relative w-48 h-48">
              <svg className="w-full h-full transform -rotate-90">
                <circle
                  cx="96"
                  cy="96"
                  r="80"
                  stroke="currentColor"
                  strokeWidth="16"
                  fill="transparent"
                  className="text-gray-100"
                />
                <circle
                  cx="96"
                  cy="96"
                  r="80"
                  stroke="currentColor"
                  strokeWidth="16"
                  fill="transparent"
                  strokeDasharray={2 * Math.PI * 80}
                  strokeDashoffset={2 * Math.PI * 80 * (1 - 0.75)}
                  className="text-emerald-400 Transition-all duration-1000"
                  strokeLinecap="round"
                />
              </svg>
              <div className="absolute inset-0 flex flex-col items-center justify-center text-center">
                <span className="text-4xl font-bold">75%</span>
                <span className="text-xs text-gray-500 font-medium tracking-wide">Avg. Progress</span>
              </div>
            </div>
          </div>
          <div className="mt-6 space-y-3">
            <div className="flex justify-between items-center text-sm">
              <span className="flex items-center gap-2"><div className="w-3 h-3 rounded-full bg-emerald-400" /> Completed</span>
              <span className="font-bold">24 Units</span>
            </div>
            <div className="flex justify-between items-center text-sm">
              <span className="flex items-center gap-2"><div className="w-3 h-3 rounded-full bg-gray-100" /> Remaining</span>
              <span className="font-bold">8 Units</span>
            </div>
          </div>
        </div>
      </section>

      {/* Consistency Chart */}
      <section className="glass-card p-6 rounded-2xl">
        <div className="flex justify-between items-center mb-6">
          <div>
            <h5 className="text-lg font-bold">Learning Consistency</h5>
            <p className="text-sm text-gray-500">Daily activity over the last 30 days</p>
          </div>
          <div className="flex items-center gap-6">
            <div className="flex items-center gap-2 text-sm text-gray-500">
              <div className="w-4 h-0.5 bg-blue-500 rounded-full" />
              <span>Current Month</span>
            </div>
            <div className="flex items-center gap-2 text-sm text-gray-400 opacity-50">
              <div className="w-4 h-0.5 bg-gray-300 rounded-full" />
              <span>Previous Month</span>
            </div>
          </div>
        </div>
        <div className="h-48 pt-4">
          <ResponsiveContainer width="100%" height="100%">
            <LineChart data={consistencyData}>
              <XAxis 
                dataKey="day" 
                hide 
              />
              <Tooltip 
                content={({ active, payload }) => {
                  if (active && payload && payload.length) {
                    return (
                      <div className="bg-white p-3 shadow-xl rounded-xl border border-gray-100 text-xs flex flex-col gap-1">
                        <p className="text-blue-600 font-bold">{payload[0].value.toFixed(1)} activity</p>
                        <p className="text-gray-400">{payload[0].payload.day}</p>
                      </div>
                    );
                  }
                  return null;
                }}
              />
              <Line 
                type="monotone" 
                dataKey="current" 
                stroke="#3b82f6" 
                strokeWidth={3} 
                dot={false} 
                activeDot={{ r: 6, fill: '#3b82f6' }}
              />
              <Line 
                type="monotone" 
                dataKey="previous" 
                stroke="#e5e7eb" 
                strokeWidth={2} 
                dot={false} 
              />
            </LineChart>
          </ResponsiveContainer>
          <div className="flex justify-between mt-2 text-[10px] uppercase font-bold tracking-widest text-gray-400 px-2">
            <span>Day 1</span>
            <span>Day 10</span>
            <span>Day 20</span>
            <span>Day 30</span>
          </div>
        </div>
      </section>

      {/* Continue Watching */}
      <section className="space-y-6">
        <div className="flex justify-between items-end">
          <h5 className="text-xl font-bold">Continue Watching</h5>
          <Link to="/courses" className="text-blue-600 font-semibold text-sm hover:underline">View All Courses</Link>
        </div>
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          {courses.map((course) => (
            <CourseCard key={course.id} course={course} />
          ))}
        </div>
      </section>
    </div>
  );
}

function StatCard({ icon, bg, label, value, sub }: { icon: React.ReactNode, bg: string, label: string, value: string | number, sub: string }) {
  return (
    <div className="glass-card p-6 rounded-2xl hover:-translate-y-1 transition-all duration-300 group">
      <div className="flex justify-between items-start">
        <div className={cn("p-3 rounded-xl", bg)}>
          {React.cloneElement(icon as React.ReactElement, { size: 24 })}
        </div>
        <span className="text-blue-600 font-bold text-xs bg-blue-50 px-2 py-1 rounded-lg">{sub}</span>
      </div>
      <div className="mt-6">
        <p className="text-gray-500 font-medium text-sm">{label}</p>
        <h4 className="text-2xl font-bold mt-1 text-slate-800">{value}</h4>
      </div>
    </div>
  );
}

function CourseCard({ course }: { course: any }) {
  return (
    <Link 
      to={`/course/${course.id}`}
      className="glass-card rounded-2xl overflow-hidden group hover:shadow-xl hover:shadow-blue-500/5 block"
    >
      <div className="relative h-48 overflow-hidden">
        <img 
          src={course.image} 
          alt={course.title} 
          className="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" 
        />
        <div className="absolute inset-0 bg-[#091426]/20 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
          <div className="w-12 h-12 bg-white/90 text-blue-600 rounded-full flex items-center justify-center shadow-lg transform scale-90 group-hover:scale-100 transition-transform">
            <Play fill="currentColor" size={20} />
          </div>
        </div>
        <div className="absolute bottom-3 right-3 bg-black/60 text-white px-2 py-1 rounded-md text-[10px] font-bold backdrop-blur-md">
          {course.duration}
        </div>
      </div>
      <div className="p-6 space-y-4">
        <div className="flex justify-between items-start">
          <span className="bg-blue-50 text-blue-600 px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider">
            {course.category}
          </span>
          <span className="text-gray-400 font-medium text-xs">{course.lesson}</span>
        </div>
        <h6 className="font-bold text-slate-800 group-hover:text-blue-600 transition-colors line-clamp-1">
          {course.title}
        </h6>
        <div className="space-y-2">
          <div className="flex justify-between text-[10px] font-bold text-gray-500 uppercase tracking-wide">
            <span>Progress</span>
            <span>{course.progress}%</span>
          </div>
          <div className="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden">
            <motion.div 
              initial={{ width: 0 }}
              animate={{ width: `${course.progress}%` }}
              transition={{ duration: 1.5, ease: "easeOut" }}
              className="h-full bg-blue-600"
            />
          </div>
        </div>
      </div>
    </Link>
  );
}
