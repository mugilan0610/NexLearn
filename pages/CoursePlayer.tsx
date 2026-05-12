import React, { useEffect, useState } from "react";
import { useParams, Link } from "react-router-dom";
import { 
  ChevronLeft, 
  Play, 
  CheckCircle2, 
  Lock, 
  Share2, 
  Download, 
  MoreHorizontal,
  Star,
  MessageSquare,
  FileText
} from "lucide-react";
import { cn } from "@/src/lib/utils";
import { motion } from "motion/react";

export function CoursePlayer() {
  const { id } = useParams();
  const [course, setCourse] = useState(null);

  useEffect(() => {
    fetch(`/api/course/${id}`).then(res => res.json()).then(setCourse);
  }, [id]);

  if (!course) return null;

  return (
    <div className="flex flex-col xl:flex-row gap-8 h-full max-w-[1440px] mx-auto px-6 py-8 animate-in slide-in-from-bottom-4 duration-700">
      {/* Video Side */}
      <div className="flex-1 space-y-6">
        <Link to="/courses" className="inline-flex items-center gap-2 text-gray-500 hover:text-blue-600 font-medium transition-colors">
          <ChevronLeft size={20} />
          Back to Courses
        </Link>
        
        <div className="relative aspect-video glass-dark rounded-3xl overflow-hidden group">
          <img 
            src="https://images.unsplash.com/photo-1593720213428-28a5b9e94613?q=80&w=1200&auto=format&fit=crop" 
            alt="Video placeholder"
            className="w-full h-full object-cover opacity-60"
          />
          <div className="absolute inset-0 flex flex-col items-center justify-center p-12 text-center pointer-events-none">
            <div className="w-20 h-20 bg-[#0058be] text-white rounded-full flex items-center justify-center shadow-2xl scale-100 group-hover:scale-110 transition-transform pointer-events-auto cursor-pointer">
              <Play fill="currentColor" size={32} />
            </div>
            <div className="mt-8">
              <h3 className="text-2xl font-bold text-white mb-2">{course.lessons.find((l: any) => l.active)?.title}</h3>
              <p className="text-white/60">Module 2 • Backend Architecture</p>
            </div>
          </div>
          
          {/* Mock Video UI */}
          <div className="absolute bottom-0 left-0 w-full p-8 bg-gradient-to-t from-black/80 to-transparent">
            <div className="flex items-center gap-4 text-white">
              <div className="h-1.5 flex-1 bg-white/20 rounded-full relative">
                <div className="absolute left-0 top-0 h-full bg-blue-500 w-1/3 rounded-full" />
                <div className="absolute left-1/3 top-1/2 -translate-y-1/2 w-4 h-4 bg-white rounded-full shadow-lg" />
              </div>
              <span className="text-xs font-bold font-mono">12:45 / 32:10</span>
            </div>
          </div>
        </div>

        <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
          <div>
            <h1 className="text-2xl font-bold text-gray-900">{course.title}</h1>
            <p className="text-gray-500 mt-1">{course.module}</p>
          </div>
          <div className="flex items-center gap-2">
            <button className="p-3 bg-white border border-gray-100 rounded-xl hover:bg-gray-50 transition-colors shadow-sm">
              <Share2 size={20} />
            </button>
            <button className="p-3 bg-white border border-gray-100 rounded-xl hover:bg-gray-50 transition-colors shadow-sm">
              <Download size={20} />
            </button>
            <button className="p-3 bg-white border border-gray-100 rounded-xl hover:bg-gray-50 transition-colors shadow-sm">
              <MoreHorizontal size={20} />
            </button>
          </div>
        </div>

        <div className="glass-card rounded-2xl p-8">
          <div className="flex gap-12 border-b border-gray-100 mb-8">
            <button className="pb-4 border-b-2 border-blue-600 text-blue-600 font-bold">About Course</button>
            <button className="pb-4 border-b-2 border-transparent text-gray-400 font-bold hover:text-gray-600 transition-colors">Resources</button>
            <button className="pb-4 border-b-2 border-transparent text-gray-400 font-bold hover:text-gray-600 transition-colors">Discussion</button>
            <button className="pb-4 border-b-2 border-transparent text-gray-400 font-bold hover:text-gray-600 transition-colors">Reviews</button>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div className="md:col-span-2 space-y-6">
              <p className="text-gray-600 leading-relaxed">
                In this module, we dive deep into the architectural patterns of modern PHP 8.x web applications. 
                We'll explore Domain Driven Design (DDD), service layers, and how to scale your PHP applications to millions of users. 
                This covers the "EduGlass" system's core engine.
              </p>
              <div className="flex gap-4">
                <div className="flex-1 bg-blue-50/50 p-4 rounded-xl border border-blue-100 flex items-center gap-4">
                  <div className="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600">
                    <FileText size={20} />
                  </div>
                  <div>
                    <h6 className="font-bold text-sm">Course Material.pdf</h6>
                    <p className="text-[10px] text-gray-400 uppercase font-bold tracking-wider">12.5 MB • PDF</p>
                  </div>
                </div>
                <div className="flex-1 bg-indigo-50/50 p-4 rounded-xl border border-indigo-100 flex items-center gap-4">
                  <div className="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600">
                    <Download size={20} />
                  </div>
                  <div>
                    <h6 className="font-bold text-sm">Source Codes.zip</h6>
                    <p className="text-[10px] text-gray-400 uppercase font-bold tracking-wider">5.2 MB • ZIP</p>
                  </div>
                </div>
              </div>
            </div>
            
            <div className="space-y-6">
              <h6 className="font-bold">Mentor</h6>
              <div className="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl">
                <img src={course.mentor.image} alt={course.mentor.name} className="w-12 h-12 rounded-full object-cover border-2 border-white shadow-sm" />
                <div>
                  <h6 className="font-bold text-sm">{course.mentor.name}</h6>
                  <p className="text-xs text-gray-400">{course.mentor.role}</p>
                </div>
              </div>
              <div className="bg-[#091426] p-6 rounded-2xl text-white">
                <h6 className="font-bold mb-2">Need Help?</h6>
                <p className="text-gray-400 text-xs leading-relaxed mb-4">Our mentors are available 24/7 for premium students.</p>
                <button className="w-full bg-blue-600 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-blue-500/20 active:scale-95 transition-transform">
                  Contact Mentor
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* Playlist Side */}
      <div className="w-full xl:w-[400px] glass-card rounded-3xl p-6 flex flex-col max-h-[850px]">
        <div className="mb-6">
          <h5 className="font-bold text-lg mb-2">Course Playlist</h5>
          <div className="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
            <div className="w-1/3 h-full bg-blue-600 rounded-full" />
          </div>
          <p className="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-2">{course.lessons.filter((l:any) => l.completed).length} / {course.lessons.length} Completed</p>
        </div>

        <div className="flex-1 overflow-y-auto custom-scrollbar pr-2 space-y-3">
          {course.lessons.map((lesson: any, i: number) => (
            <LessonItem 
              key={lesson.id} 
              lesson={lesson} 
              active={lesson.active} 
            />
          ))}
          {/* Repeat some items for scroll demo */}
          {[5, 6, 7, 8, 9, 10].map(i => (
            <div key={i} className="group p-4 bg-gray-50/50 rounded-2xl flex items-center gap-4 opacity-50 grayscale pointer-events-none">
              <div className="w-8 h-8 rounded-full bg-white flex items-center justify-center text-xs font-bold text-gray-400 border border-gray-100">
                <Lock size={14} />
              </div>
              <div className="flex-1">
                <h6 className="font-bold text-sm text-gray-400">Lesson {i} - Implementation Details</h6>
                <p className="text-[10px] font-bold text-gray-400 uppercase">Locked</p>
              </div>
            </div>
          ))}
        </div>
      </div>
    </div>
  );
}

function LessonItem({ lesson, active }: { lesson: any, active: boolean }) {
  return (
    <div className={cn(
      "group p-4 rounded-2xl border transition-all cursor-pointer",
      active 
        ? "bg-blue-600 text-white border-blue-500 shadow-lg shadow-blue-500/20" 
        : "bg-white border-gray-100 hover:bg-gray-50 text-gray-900"
    )}>
      <div className="flex items-center gap-4">
        <div className={cn(
          "w-10 h-10 rounded-full flex items-center justify-center",
          active ? "bg-white/20" : "bg-blue-50 text-blue-600"
        )}>
          {lesson.completed ? <CheckCircle2 size={20} /> : <Play size={18} fill={active ? "white" : "currentColor"} />}
        </div>
        <div className="flex-1">
          <h6 className="font-bold text-sm leading-tight">{lesson.title}</h6>
          <div className="flex items-center gap-2 mt-1">
            <span className={cn(
              "text-[10px] font-bold uppercase tracking-widest",
              active ? "text-white/60" : "text-gray-400"
            )}>{lesson.duration}</span>
          </div>
        </div>
      </div>
    </div>
  );
}
