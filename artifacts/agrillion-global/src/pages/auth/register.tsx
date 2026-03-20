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
            <img src={`${import.meta.env.BASE_URL}logo.jpeg`} alt="Agrillion Global" className="h-10 w-auto object-contain" />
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

      <div className="hidden lg:block w-1/2 relative bg-card">
        <img 
          src={`${import.meta.env.BASE_URL}images/auth-bg.png`} 
          alt="Luxury Abstract" 
          className="absolute inset-0 w-full h-full object-cover opacity-60"
        />
        <div className="absolute inset-0 bg-gradient-to-t from-background via-transparent to-transparent" />
      </div>
    </div>
  );
}
