import React from "react";
import { Link } from "react-router-dom";
import { ArrowRight, Play, Star, Users, CheckCircle } from "lucide-react";
import { motion } from "motion/react";

export function LandingPage() {
  return (
    <div className="min-h-screen bg-white overflow-hidden">
      {/* Nav */}
      <nav className="flex justify-between items-center px-10 py-6 max-w-7xl mx-auto">
        <div className="flex items-center gap-2">
          <div className="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-blue-500/20">E</div>
          <span className="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-[#091426] to-blue-600">EduGlass</span>
        </div>
        <div className="hidden md:flex items-center gap-10 text-gray-500 font-medium">
          <a href="#" className="hover:text-blue-600 transition-colors">Courses</a>
          <a href="#" className="hover:text-blue-600 transition-colors">Mentors</a>
          <a href="#" className="hover:text-blue-600 transition-colors">For Enterprise</a>
          <a href="#" className="hover:text-blue-600 transition-colors">Community</a>
        </div>
        <div className="flex items-center gap-4">
          <Link to="/login" className="px-6 py-2.5 font-bold text-[#091426] hover:text-blue-600 transition-colors">Sign In</Link>
          <Link to="/dashboard" className="btn-primary">Join for Free</Link>
        </div>
      </nav>

      {/* Hero */}
      <section className="relative px-10 pt-20 pb-32 max-w-7xl mx-auto flex flex-col lg:flex-row items-center gap-20">
        <div className="flex-1 space-y-10 z-10 text-center lg:text-left">
          <div className="inline-flex items-center gap-2 bg-blue-50 text-blue-600 px-4 py-2 rounded-full text-sm font-bold animate-bounce">
            <span className="flex h-2 w-2 rounded-full bg-blue-600" />
            New: Advance PHP Architecture Course 
          </div>
          <h1 className="text-6xl lg:text-8xl font-black text-[#091426] leading-[0.9] tracking-tighter">
            MASTER YOUR <br />
            <span className="text-blue-600">FUTURE</span> WITH <br />
            CLARITY.
          </h1>
          <p className="text-xl text-gray-500 max-w-xl mx-auto lg:mx-0 leading-relaxed">
            The ultimate learning platform designed for modern professionals. 
            Immersive experiences, expert mentorship, and data-driven progress tracking.
          </p>
          <div className="flex flex-col sm:flex-row items-center gap-6 justify-center lg:justify-start">
            <Link to="/dashboard" className="btn-primary py-4 px-10 text-lg flex items-center gap-3">
              Explore Courses <ArrowRight size={20} />
            </Link>
            <button className="flex items-center gap-4 text-[#091426] font-bold group">
              <div className="w-14 h-14 bg-white border border-gray-100 rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                <Play fill="currentColor" className="text-blue-600 ml-1" />
              </div>
              How it Works
            </button>
          </div>
          
          <div className="flex items-center gap-8 pt-8">
            <div className="flex -space-x-3">
              {[1, 2, 3, 4].map(i => (
                <img 
                  key={i}
                  src={`https://images.unsplash.com/photo-${1500000000000 + i * 1000}?w=100&auto=format&fit=crop`} 
                  className="w-12 h-12 rounded-full border-4 border-white object-cover"
                />
              ))}
              <div className="w-12 h-12 rounded-full border-4 border-white bg-blue-600 text-white flex items-center justify-center text-xs font-bold font-mono">
                +12k
              </div>
            </div>
            <div>
              <div className="flex text-amber-400 gap-0.5 mb-1">
                {[1, 2, 3, 4, 5].map(i => <Star key={i} size={14} fill="currentColor" />)}
              </div>
              <p className="text-xs font-bold text-gray-400 uppercase tracking-widest">4.9/5 Average Rating</p>
            </div>
          </div>
        </div>

        <div className="flex-1 relative">
          <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[140%] h-[140%] bg-blue-600/5 rounded-full blur-3xl pointer-events-none" />
          <motion.div 
            animate={{ 
              y: [0, -20, 0],
            }}
            transition={{
              duration: 6,
              repeat: Infinity,
              ease: "easeInOut"
            }}
            className="relative z-10 glass-card p-4 rounded-[40px] shadow-2xl border-white/40"
          >
             <div className="relative rounded-[32px] overflow-hidden aspect-[4/5]">
               <img 
                src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=800&auto=format&fit=crop" 
                alt="Student"
                className="w-full h-full object-cover"
               />
               <div className="absolute inset-0 bg-gradient-to-t from-blue-900/40 to-transparent" />
               
               {/* Floating Badges */}
               <div className="absolute top-12 -left-8 glass-card p-4 rounded-2xl flex items-center gap-3 animate-pulse">
                  <div className="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center">
                    <CheckCircle size={20} />
                  </div>
                  <div>
                    <h6 className="font-bold text-sm text-[#091426]">Course Completed</h6>
                    <p className="text-[10px] text-gray-400 font-bold uppercase">PHP Architecture</p>
                  </div>
               </div>

               <div className="absolute bottom-12 -right-8 glass-card p-4 rounded-2xl flex items-center gap-3">
                  <div className="w-10 h-10 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center">
                    <Users size={20} />
                  </div>
                  <div>
                    <h6 className="font-bold text-sm text-[#091426]">+540 Students</h6>
                    <p className="text-[10px] text-gray-400 font-bold uppercase">Learning Now</p>
                  </div>
               </div>
             </div>
          </motion.div>
        </div>
      </section>

      {/* Social Proof */}
      <section className="bg-gray-50/50 py-24 border-y border-gray-100">
        <div className="max-w-7xl mx-auto px-10 text-center">
          <p className="text-gray-400 font-bold uppercase tracking-widest text-xs mb-12">Trusted by teams at</p>
          <div className="flex flex-wrap justify-center gap-16 md:gap-24 opacity-40 grayscale contrast-125">
            <span className="text-3xl font-black italic tracking-tighter">SENSITIVE.</span>
            <span className="text-3xl font-black tracking-tighter">DATAWARE</span>
            <span className="text-3xl font-black tracking-tighter uppercase">Cloudbase</span>
            <span className="text-3xl font-black tracking-tighter uppercase">Vertex</span>
            <span className="text-3xl font-black tracking-tighter italic">NEURAL.</span>
          </div>
        </div>
      </section>
    </div>
  );
}
