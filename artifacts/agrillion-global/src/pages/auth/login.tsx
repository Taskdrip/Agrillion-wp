import { useState } from "react";
import { Link, useLocation } from "wouter";
import { useLogin } from "@workspace/api-client-react";
import { useAuth } from "@/contexts/auth-context";
import { Button, Input, Label, Card, CardContent } from "@/components/ui/core";
import { Leaf } from "lucide-react";
import { useToast } from "@/hooks/use-toast";

export default function Login() {
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const { login } = useAuth();
  const [_, setLocation] = useLocation();
  const { toast } = useToast();
  
  const { mutate, isPending } = useLogin();

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    mutate({ data: { email, password } }, {
      onSuccess: (data) => {
        login(data.token, data.user);
        setLocation(`/dashboard/${data.user.role}`);
      },
      onError: (err: any) => {
        toast({
          title: "Login Failed",
          description: err.message || "Invalid credentials",
          variant: "destructive"
        });
      }
    });
  };

  return (
    <div className="min-h-screen flex">
      {/* Left side form */}
      <div className="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 bg-background">
        <div className="w-full max-w-md">
          <Link href="/" className="inline-flex items-center gap-2 mb-12 group">
            <img src={`${import.meta.env.BASE_URL}logo.jpeg`} alt="Agrillion Global" className="h-10 w-auto object-contain" />
          </Link>

          <h1 className="text-3xl font-display font-bold mb-2">Welcome back</h1>
          <p className="text-muted-foreground mb-8">Enter your credentials to access your portal.</p>

          <form onSubmit={handleSubmit} className="space-y-5">
            <div>
              <Label>Email Address</Label>
              <Input 
                type="email" 
                required 
                value={email} 
                onChange={(e) => setEmail(e.target.value)} 
                placeholder="you@company.com" 
              />
            </div>
            <div>
              <Label>Password</Label>
              <Input 
                type="password" 
                required 
                value={password} 
                onChange={(e) => setPassword(e.target.value)} 
                placeholder="••••••••" 
              />
            </div>
            
            <Button type="submit" className="w-full h-12 text-base mt-4" isLoading={isPending}>
              Sign In
            </Button>
          </form>

          <p className="text-center text-sm text-muted-foreground mt-8">
            Don't have an account? <Link href="/register" className="text-accent hover:underline">Apply here</Link>
          </p>
        </div>
      </div>

      {/* Right side image */}
      <div className="hidden lg:block w-1/2 relative bg-card">
        <img 
          src={`${import.meta.env.BASE_URL}images/auth-bg.png`} 
          alt="Luxury Abstract" 
          className="absolute inset-0 w-full h-full object-cover opacity-60"
        />
        <div className="absolute inset-0 bg-gradient-to-t from-background via-transparent to-transparent" />
        <div className="absolute bottom-12 left-12 right-12 p-8 glass-panel rounded-2xl">
          <h3 className="text-2xl font-display text-white mb-2">Global Trading Excellence</h3>
          <p className="text-gray-300">Access real-time commodity data, manage procurement requests, and connect with verified partners worldwide.</p>
        </div>
      </div>
    </div>
  );
}
