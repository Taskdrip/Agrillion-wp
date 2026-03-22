import { Switch, Route, Router as WouterRouter } from "wouter";
import { QueryClient, QueryClientProvider } from "@tanstack/react-query";
import { Toaster } from "@/components/ui/toaster";
import { TooltipProvider } from "@/components/ui/tooltip";
import { AuthProvider } from "@/contexts/auth-context";

// Import interceptor for API calls
import "@/lib/fetch-interceptor";

import Home from "@/pages/public/home";
import Marketplace from "@/pages/public/marketplace";
import PrivacyPolicy from "@/pages/public/privacy-policy";
import TermsAndConditions from "@/pages/public/terms-and-conditions";
import Blog from "@/pages/public/blog";
import BlogArticle from "@/pages/public/blog-article";
import ServicesPage from "@/pages/public/services";
import Disclaimer from "@/pages/public/disclaimer";
import Login from "@/pages/auth/login";
import Register from "@/pages/auth/register";
import DashboardIndex from "@/pages/dashboard/index";
import AdminDashboard from "@/pages/dashboard/admin";
import BuyerDashboard from "@/pages/dashboard/buyer";
import SupplierDashboard from "@/pages/dashboard/supplier";
import NotFound from "@/pages/not-found";

const queryClient = new QueryClient({
  defaultOptions: {
    queries: {
      retry: 1,
      refetchOnWindowFocus: false,
    },
  },
});

function Router() {
  return (
    <Switch>
      <Route path="/" component={Home} />
      <Route path="/marketplace" component={Marketplace} />
      <Route path="/privacy-policy" component={PrivacyPolicy} />
      <Route path="/terms-and-conditions" component={TermsAndConditions} />
      <Route path="/blog" component={Blog} />
      <Route path="/blog/:slug" component={BlogArticle} />
      <Route path="/services" component={ServicesPage} />
      <Route path="/disclaimer" component={Disclaimer} />
      <Route path="/login" component={Login} />
      <Route path="/register" component={Register} />
      
      <Route path="/dashboard" component={DashboardIndex} />
      {/* For simplicity in routing, we map specific dashboard paths directly. 
          In a real app, we'd add role guards here too. */}
      <Route path="/dashboard/admin" component={AdminDashboard} />
      <Route path="/dashboard/buyer" component={BuyerDashboard} />
      <Route path="/dashboard/supplier" component={SupplierDashboard} />
      
      <Route component={NotFound} />
    </Switch>
  );
}

function App() {
  return (
    <QueryClientProvider client={queryClient}>
      <TooltipProvider>
        <WouterRouter base={import.meta.env.BASE_URL.replace(/\/$/, "")}>
          <AuthProvider>
            <Router />
          </AuthProvider>
        </WouterRouter>
        <Toaster />
      </TooltipProvider>
    </QueryClientProvider>
  );
}

export default App;
