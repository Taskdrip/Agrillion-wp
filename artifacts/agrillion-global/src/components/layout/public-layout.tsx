import { Link, useLocation } from "wouter";
import { Leaf, Menu, X, ChevronRight } from "lucide-react";
import { useState } from "react";
import { Button } from "@/components/ui/core";
import { useAuth } from "@/contexts/auth-context";

export function PublicLayout({ children }: { children: React.ReactNode }) {
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
  const [location] = useLocation();
  const { user, logout } = useAuth();

  const navLinks = [
    { name: "Home", path: "/" },
    { name: "Marketplace", path: "/marketplace" },
    { name: "About", path: "/#about" },
    { name: "Services", path: "/services" },
    { name: "Blog", path: "/blog" },
    { name: "Contact", path: "/#contact" },
  ];

  return (
    <div className="min-h-screen flex flex-col bg-background selection:bg-primary/30">
      <header className="sticky top-0 z-50 w-full border-b border-white/10 bg-background/80 backdrop-blur-xl supports-[backdrop-filter]:bg-background/60">
        <div className="container mx-auto px-4 h-20 flex items-center justify-between">
          <Link href="/" className="flex items-center gap-3 group">
            <img src={`${import.meta.env.BASE_URL}logo.png`} alt="Agrillion Global" className="h-12 w-auto object-contain" />
            <span className="font-display font-bold text-xl tracking-wide hidden sm:block">
              <span className="text-primary">Agrillion</span> <span className="text-accent">Global</span>
            </span>
          </Link>

          <nav className="hidden md:flex items-center gap-8">
            {navLinks.map((link) => (
              <Link 
                key={link.name} 
                href={link.path}
                className={`text-sm font-medium transition-colors hover:text-accent ${location === link.path ? 'text-accent' : 'text-gray-300'}`}
              >
                {link.name}
              </Link>
            ))}
          </nav>

          <div className="hidden md:flex items-center gap-4">
            {user ? (
              <>
                <Link href={`/dashboard/${user.role}`}>
                  <Button variant="outline" className="border-primary/50 text-primary hover:bg-primary hover:text-white">
                    Dashboard
                  </Button>
                </Link>
                <Button variant="ghost" onClick={logout}>Logout</Button>
              </>
            ) : (
              <>
                <Link href="/login">
                  <Button variant="ghost">Sign In</Button>
                </Link>
                <Link href="/register">
                  <Button variant="accent">Get Started</Button>
                </Link>
              </>
            )}
          </div>

          <button className="md:hidden text-gray-300" onClick={() => setIsMobileMenuOpen(!isMobileMenuOpen)}>
            {isMobileMenuOpen ? <X /> : <Menu />}
          </button>
        </div>

        {/* Mobile Menu */}
        {isMobileMenuOpen && (
          <div className="md:hidden border-t border-white/10 bg-card p-4 flex flex-col gap-4 animate-in slide-in-from-top-2">
            {navLinks.map((link) => (
              <Link 
                key={link.name} 
                href={link.path}
                onClick={() => setIsMobileMenuOpen(false)}
                className="text-base font-medium p-2 rounded-md hover:bg-white/5 text-gray-300"
              >
                {link.name}
              </Link>
            ))}
            <div className="h-px bg-white/10 my-2" />
            {user ? (
              <>
                <Link href={`/dashboard/${user.role}`} onClick={() => setIsMobileMenuOpen(false)}>
                  <Button className="w-full justify-between" variant="outline">
                    Dashboard <ChevronRight className="w-4 h-4" />
                  </Button>
                </Link>
                <Button variant="ghost" className="w-full" onClick={() => { logout(); setIsMobileMenuOpen(false); }}>Logout</Button>
              </>
            ) : (
              <div className="flex flex-col gap-2">
                <Link href="/login" onClick={() => setIsMobileMenuOpen(false)}>
                  <Button variant="outline" className="w-full">Sign In</Button>
                </Link>
                <Link href="/register" onClick={() => setIsMobileMenuOpen(false)}>
                  <Button variant="accent" className="w-full">Get Started</Button>
                </Link>
              </div>
            )}
          </div>
        )}
      </header>

      <main className="flex-1">
        {children}
      </main>

      <footer className="border-t border-white/10 bg-card py-12 mt-20">
        <div className="container mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-8">
          <div className="col-span-1 md:col-span-2">
            <div className="flex items-center gap-2 mb-4">
              <Leaf className="w-6 h-6 text-primary" />
              <span className="font-display font-bold text-xl">Agrillion Global</span>
            </div>
            <p className="text-muted-foreground max-w-md">
              Connecting global markets through premium agricultural commodities, sustainable procurement, and expert consultancy.
            </p>
          </div>
          <div>
            <h4 className="font-semibold mb-4 text-white">Quick Links</h4>
            <ul className="space-y-2 text-sm text-muted-foreground">
              <li><Link href="/" className="hover:text-accent transition-colors">Home</Link></li>
              <li><Link href="/marketplace" className="hover:text-accent transition-colors">Marketplace</Link></li>
              <li><Link href="/services" className="hover:text-accent transition-colors">Services</Link></li>
              <li><Link href="/blog" className="hover:text-accent transition-colors">Blog</Link></li>
            </ul>
          </div>
          <div>
            <h4 className="font-semibold mb-4 text-white">Contact</h4>
            <ul className="space-y-2 text-sm text-muted-foreground">
              <li>312 W 2nd St, Casper, WY 82601</li>
              <li><a href="tel:+13072434047" className="hover:text-accent transition-colors">+1 (307) 243-4047</a></li>
              <li><a href="mailto:info@agrillionglobal.com" className="hover:text-accent transition-colors">info@agrillionglobal.com</a></li>
            </ul>
          </div>
        </div>
        <div className="container mx-auto px-4 mt-8 pt-8 border-t border-white/10 flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-muted-foreground">
          <span>© {new Date().getFullYear()} Agrillion Global LLC. All rights reserved.</span>
          <div className="flex flex-wrap gap-6">
            <Link href="/privacy-policy" className="hover:text-accent transition-colors">Privacy Policy</Link>
            <Link href="/terms-and-conditions" className="hover:text-accent transition-colors">Terms &amp; Conditions</Link>
            <Link href="/disclaimer" className="hover:text-accent transition-colors">Disclaimer</Link>
          </div>
        </div>
      </footer>
    </div>
  );
}
