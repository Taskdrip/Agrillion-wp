import { useState } from "react";
import { Link, useLocation } from "wouter";
import { useRegister } from "@workspace/api-client-react";
import { useAuth } from "@/contexts/auth-context";
import { Button, Input, Label } from "@/components/ui/core";
import { Leaf } from "lucide-react";
import { useToast } from "@/hooks/use-toast";
import { RegisterRequestRole } from "@workspace/api-client-react";

export default function Register() {
  const [formData, setFormData] = useState({
    name: "", email: "", password: "", role: RegisterRequestRole.buyer
  });
  const { login } = useAuth();
  const [_, setLocation] = useLocation();
  const { toast } = useToast();
  
  const { mutate, isPending } = useRegister();

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    mutate({ data: formData }, {
      onSuccess: (data) => {
        login(data.token, data.user);
        setLocation(`/dashboard/${data.user.role}`);
        toast({ title: "Welcome!", description: "Your account has been created." });
      },
      onError: (err: any) => {
        toast({
          title: "Registration Failed",
          description: err.message || "Email might already exist.",
          variant: "destructive"
        });
      }
    });
  };

  return (
    <div className="min-h-screen flex">
      <div className="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 bg-background">
        <div className="w-full max-w-md">
          <Link href="/" className="inline-flex items-center gap-2 mb-12 group">
            <img src={`${import.meta.env.BASE_URL}logo.png`} alt="Agrillion Global" className="h-12 w-auto object-contain" />
          </Link>

          <h1 className="text-3xl font-display font-bold mb-2">Partner Application</h1>
          <p className="text-muted-foreground mb-8">Join our network of verified global traders.</p>

          <form onSubmit={handleSubmit} className="space-y-4">
            <div>
              <Label>Full Name / Company Name</Label>
              <Input 
                required 
                value={formData.name} 
                onChange={(e) => setFormData({...formData, name: e.target.value})} 
              />
            </div>
            <div>
              <Label>Email Address</Label>
              <Input 
                type="email" 
                required 
                value={formData.email} 
                onChange={(e) => setFormData({...formData, email: e.target.value})} 
              />
            </div>
            <div>
              <Label>Password</Label>
              <Input 
                type="password" 
                required 
                minLength={6}
                value={formData.password} 
                onChange={(e) => setFormData({...formData, password: e.target.value})} 
              />
            </div>
            <div>
              <Label>Account Type</Label>
              <div className="grid grid-cols-2 gap-4 mt-1">
                <button
                  type="button"
                  onClick={() => setFormData({...formData, role: RegisterRequestRole.buyer})}
                  className={`p-3 rounded-lg border text-sm font-medium transition-all ${formData.role === 'buyer' ? 'border-primary bg-primary/10 text-primary' : 'border-white/10 hover:border-white/30 text-gray-400'}`}
                >
                  Buyer / Importer
                </button>
                <button
                  type="button"
                  onClick={() => setFormData({...formData, role: RegisterRequestRole.supplier})}
                  className={`p-3 rounded-lg border text-sm font-medium transition-all ${formData.role === 'supplier' ? 'border-primary bg-primary/10 text-primary' : 'border-white/10 hover:border-white/30 text-gray-400'}`}
                >
                  Supplier / Exporter
                </button>
              </div>
            </div>
            
            <Button type="submit" className="w-full h-12 text-base mt-6" isLoading={isPending}>
              Create Account
            </Button>
          </form>

          <p className="text-center text-sm text-muted-foreground mt-8">
            Already have an account? <Link href="/login" className="text-accent hover:underline">Sign in</Link>
          </p>
        </div>
      </div>

      <div className="hidden lg:flex w-1/2 relative bg-card flex-col items-center justify-center overflow-hidden">
        <img
          src="https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1200&q=80"
          alt="Premium Agricultural Trade"
          className="absolute inset-0 w-full h-full object-cover"
        />
        <div className="absolute inset-0 bg-gradient-to-br from-background/80 via-background/40 to-primary/20" />
        <div className="relative z-10 text-center px-10 max-w-md">
          <div className="mb-6">
            <img src={`${import.meta.env.BASE_URL}logo.png`} alt="Agrillion Global" className="h-16 w-auto object-contain mx-auto mb-6" />
          </div>
          <h2 className="text-3xl font-display font-bold text-white mb-4 leading-tight">Join the World's Premier Agribusiness Network</h2>
          <p className="text-gray-200 text-base leading-relaxed mb-8">Connect with verified suppliers and buyers across 40+ countries. Access real-time commodity data and grow your agricultural business globally.</p>
          <div className="grid grid-cols-3 gap-4 text-center">
            {[{ num: "40+", label: "Countries" }, { num: "500+", label: "Partners" }, { num: "13", label: "Commodities" }].map(stat => (
              <div key={stat.label} className="bg-white/10 backdrop-blur-sm rounded-xl p-3 border border-white/20">
                <div className="text-xl font-display font-bold text-accent">{stat.num}</div>
                <div className="text-xs text-gray-300 mt-0.5">{stat.label}</div>
              </div>
            ))}
          </div>
        </div>
      </div>
    </div>
  );
}
