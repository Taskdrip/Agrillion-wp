import { useAuth } from "@/contexts/auth-context";
import { Redirect } from "wouter";

export default function DashboardIndex() {
  const { user, isLoading } = useAuth();

  if (isLoading) {
    return <div className="min-h-screen flex items-center justify-center bg-background"><div className="animate-spin w-8 h-8 border-4 border-primary border-t-transparent rounded-full"></div></div>;
  }

  if (!user) {
    return <Redirect to="/login" />;
  }

  // Redirect based on role
  if (user.role === 'admin') return <Redirect to="/dashboard/admin" />;
  if (user.role === 'buyer') return <Redirect to="/dashboard/buyer" />;
  if (user.role === 'supplier') return <Redirect to="/dashboard/supplier" />;

  return <Redirect to="/" />;
}
