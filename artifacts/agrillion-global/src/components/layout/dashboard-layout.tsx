import { Link, useLocation } from "wouter";
import { useAuth } from "@/contexts/auth-context";
import { 
  LayoutDashboard, 
  Package, 
  FileText, 
  Users, 
  LogOut, 
  MessageSquare,
  Sprout,
  Menu,
  X
} from "lucide-react";
import { useState } from "react";
import { Button } from "@/components/ui/core";

export function DashboardLayout({ children }: { children: React.ReactNode }) {
  const { user, logout } = useAuth();
  const [location] = useLocation();
  const [sidebarOpen, setSidebarOpen] = useState(false);

  if (!user) return null;

  const links = {
    admin: [
      { name: "Overview", path: "/dashboard/admin", icon: LayoutDashboard },
      { name: "Users", path: "/dashboard/admin/users", icon: Users },
      { name: "Commodities", path: "/dashboard/admin/commodities", icon: Sprout },
      { name: "RFQs", path: "/dashboard/admin/rfqs", icon: FileText },
      { name: "Procurement", path: "/dashboard/admin/procurement", icon: Package },
      { name: "Contacts", path: "/dashboard/admin/contacts", icon: MessageSquare },
    ],
    buyer: [
      { name: "Overview", path: "/dashboard/buyer", icon: LayoutDashboard },
      { name: "Marketplace", path: "/marketplace", icon: Sprout },
      { name: "My RFQs", path: "/dashboard/buyer/rfqs", icon: FileText },
      { name: "Procurement Requests", path: "/dashboard/buyer/procurement", icon: Package },
    ],
    supplier: [
      { name: "Overview", path: "/dashboard/supplier", icon: LayoutDashboard },
      { name: "My Listings", path: "/dashboard/supplier/listings", icon: Sprout },
    ]
  };

  const navLinks = links[user.role as keyof typeof links] || [];

  return (
    <div className="min-h-screen bg-background flex flex-col md:flex-row">
      {/* Mobile Header */}
      <div className="md:hidden flex items-center justify-between p-4 border-b border-white/10 bg-card">
        <span className="font-display font-bold text-xl text-accent">Agrillion</span>
        <button onClick={() => setSidebarOpen(!sidebarOpen)} className="text-white">
          {sidebarOpen ? <X /> : <Menu />}
        </button>
      </div>

      {/* Sidebar */}
      <aside className={`
        ${sidebarOpen ? 'translate-x-0' : '-translate-x-full'} 
        md:translate-x-0 fixed md:sticky top-0 left-0 z-40 w-64 h-screen bg-card border-r border-white/10 flex flex-col transition-transform duration-300
      `}>
        <div className="p-6">
          <Link href="/" className="flex items-center gap-2 group cursor-pointer">
             <div className="w-8 h-8 rounded bg-gradient-to-br from-primary to-accent flex items-center justify-center">
              <Sprout className="w-5 h-5 text-white" />
            </div>
            <span className="font-display font-bold text-lg tracking-wide text-white">
              Agrillion <span className="text-accent">Portal</span>
            </span>
          </Link>
        </div>

        <div className="px-6 py-4 border-y border-white/5 mb-4">
          <p className="text-sm font-medium text-white">{user.name}</p>
          <p className="text-xs text-muted-foreground capitalize">{user.role}</p>
        </div>

        <nav className="flex-1 px-4 space-y-1 overflow-y-auto">
          {navLinks.map((link) => {
            const Icon = link.icon;
            const isActive = location === link.path;
            return (
              <Link 
                key={link.path} 
                href={link.path}
                onClick={() => setSidebarOpen(false)}
                className={`flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all ${
                  isActive 
                    ? 'bg-primary/10 text-primary border border-primary/20' 
                    : 'text-gray-400 hover:text-white hover:bg-white/5'
                }`}
              >
                <Icon className={`w-4 h-4 ${isActive ? 'text-primary' : ''}`} />
                {link.name}
              </Link>
            );
          })}
        </nav>

        <div className="p-4 mt-auto border-t border-white/10">
          <Button 
            variant="ghost" 
            className="w-full justify-start text-red-400 hover:text-red-300 hover:bg-red-400/10"
            onClick={logout}
          >
            <LogOut className="w-4 h-4 mr-2" />
            Sign Out
          </Button>
        </div>
      </aside>

      {/* Main Content */}
      <main className="flex-1 overflow-x-hidden">
        <div className="p-4 md:p-8 max-w-7xl mx-auto">
          {children}
        </div>
      </main>
      
      {/* Mobile overlay */}
      {sidebarOpen && (
        <div 
          className="fixed inset-0 bg-black/50 z-30 md:hidden backdrop-blur-sm"
          onClick={() => setSidebarOpen(false)}
        />
      )}
    </div>
  );
}
