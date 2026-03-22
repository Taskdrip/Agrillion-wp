import { PublicLayout } from "@/components/layout/public-layout";
import { Button, Card, CardContent, Input, Textarea, Label } from "@/components/ui/core";
import { Link } from "wouter";
import { ArrowRight, Globe, ShieldCheck, Sprout, TrendingUp, Anchor } from "lucide-react";
import { motion } from "framer-motion";
import { useCreateContact } from "@workspace/api-client-react";
import { useState } from "react";
import { useToast } from "@/hooks/use-toast";

export default function Home() {
  const { mutate: submitContact, isPending } = useCreateContact();
  const { toast } = useToast();
  
  const [formData, setFormData] = useState({
    name: '', email: '', company: '', subject: '', message: ''
  });

  const handleContactSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    submitContact({ data: formData }, {
      onSuccess: () => {
        toast({ title: "Message sent", description: "We will get back to you shortly." });
        setFormData({ name: '', email: '', company: '', subject: '', message: '' });
      },
      onError: () => {
        toast({ title: "Error", description: "Failed to send message.", variant: "destructive" });
      }
    });
  };

  return (
    <PublicLayout>
      {/* HERO SECTION */}
      <section className="relative pt-32 pb-40 lg:pt-48 lg:pb-56 overflow-hidden">
        <div className="absolute inset-0 z-0">
          <img 
            src="https://images.unsplash.com/photo-1625246333195-78d9c38ad449?auto=format&fit=crop&w=1800&q=80"
            alt="Global Agricultural Trade"
            className="w-full h-full object-cover opacity-30"
          />
          <div className="absolute inset-0 bg-gradient-to-b from-background/50 via-background/75 to-background" />
        </div>
        
        <div className="container mx-auto px-4 relative z-10">
          <motion.div 
            initial={{ opacity: 0, y: 20 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.8 }}
            className="max-w-4xl mx-auto text-center"
          >
            <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-accent/10 border border-accent/20 text-accent text-sm font-medium mb-8">
              <Globe className="w-4 h-4" /> Global Agricultural Trade
            </div>
            <h1 className="text-5xl md:text-7xl font-display font-bold leading-tight mb-6">
              Connecting the World's <br />
              <span className="gold-gradient-text">Finest Commodities</span>
            </h1>
            <p className="text-lg md:text-xl text-gray-300 mb-10 max-w-2xl mx-auto leading-relaxed">
              Agrillion Global connects premium suppliers with international buyers. 
              We specialize in sourcing, trading, and importing high-quality agricultural products.
            </p>
            <div className="flex flex-col sm:flex-row items-center justify-center gap-4">
              <Link href="/marketplace">
                <Button size="lg" className="w-full sm:w-auto text-base h-14">
                  Explore Marketplace <ArrowRight className="ml-2 w-5 h-5" />
                </Button>
              </Link>
              <Link href="/register">
                <Button size="lg" variant="outline" className="w-full sm:w-auto text-base h-14">
                  Become a Partner
                </Button>
              </Link>
            </div>
          </motion.div>
        </div>
      </section>

      {/* ABOUT SECTION */}
      <section id="about" className="py-24 bg-card/30 border-y border-white/5 relative">
        <div className="container mx-auto px-4">
          <div className="grid lg:grid-cols-2 gap-16 items-center">
            <div>
              <h2 className="text-3xl md:text-4xl font-display font-bold mb-6">Who We Are</h2>
              <div className="w-20 h-1 bg-accent mb-8" />
              <p className="text-gray-300 text-lg leading-relaxed mb-6">
                Agrillion Global LLC is a premier agribusiness and commodity trading firm. 
                We bridge the gap between rich agricultural origins and the global market, ensuring 
                quality, transparency, and sustainable practices at every step.
              </p>
              <ul className="space-y-4">
                {[
                  "Extensive network of verified global suppliers",
                  "Rigorous quality control and assurance",
                  "End-to-end logistics and supply chain management",
                  "Market intelligence and strategic consultancy",
                  "Smart Agritech solutions for modern, precision and mechanized farming"
                ].map((item, i) => (
                  <li key={i} className="flex items-center gap-3 text-gray-200">
                    <ShieldCheck className="w-5 h-5 text-primary flex-shrink-0" />
                    <span>{item}</span>
                  </li>
                ))}
              </ul>
            </div>
            <div className="relative">
              <div className="absolute inset-0 bg-gradient-to-tr from-primary/20 to-accent/20 rounded-2xl blur-3xl" />
              {/* landscape agriculture field */}
              <img 
                src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&q=80" 
                alt="Agriculture Field" 
                className="w-full h-[500px] object-cover rounded-2xl relative z-10 border border-white/10 shadow-2xl"
              />
            </div>
          </div>
        </div>
      </section>

      {/* SERVICES */}
      <section id="services" className="py-24">
        <div className="container mx-auto px-4">
          <div className="text-center mb-16">
            <h2 className="text-3xl md:text-4xl font-display font-bold mb-4">Our Expertise</h2>
            <p className="text-muted-foreground max-w-2xl mx-auto">Comprehensive solutions for the global agricultural supply chain.</p>
          </div>
          
          <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            {[
              { icon: Sprout, title: "Commodity Trading", desc: "Sourcing and supplying premium cocoa, cashew, sesame, and more." },
              { icon: Anchor, title: "Import & Export", desc: "Seamless cross-border logistics, customs clearance, and freight forwarding." },
              { icon: TrendingUp, title: "Procurement", desc: "Custom sourcing solutions tailored to specific buyer requirements and budgets." },
              { icon: Globe, title: "Consultancy", desc: "Strategic insights, market analysis, and agribusiness advisory services." }
            ].map((service, i) => (
              <Card key={i} className="bg-card/50 hover:bg-card hover:-translate-y-2 transition-all duration-300">
                <CardContent className="p-8">
                  <div className="w-14 h-14 rounded-xl bg-primary/10 flex items-center justify-center mb-6">
                    <service.icon className="w-7 h-7 text-primary" />
                  </div>
                  <h3 className="text-xl font-semibold mb-3">{service.title}</h3>
                  <p className="text-muted-foreground text-sm leading-relaxed">{service.desc}</p>
                </CardContent>
              </Card>
            ))}
          </div>
        </div>
      </section>

      {/* CONTACT */}
      <section id="contact" className="py-24 bg-card/30 border-t border-white/5">
        <div className="container mx-auto px-4 max-w-5xl">
          <div className="grid md:grid-cols-2 gap-12 bg-background/50 border border-white/10 rounded-3xl overflow-hidden shadow-2xl">
            <div className="p-10 lg:p-12 green-gradient-bg relative overflow-hidden">
              <div className="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 rounded-full bg-white/10 blur-3xl" />
              <h3 className="text-3xl font-display font-bold text-white mb-4">Partner With Us</h3>
              <p className="text-emerald-100 mb-8">
                Ready to source premium commodities or expand your global reach? Reach out to our team of experts today.
              </p>
              <div className="space-y-6 text-emerald-50">
                <div>
                  <strong className="block text-white mb-1">Headquarters</strong>
                  312 W 2nd St, Casper,<br/>Wyoming 82601, USA
                </div>
                <div>
                  <strong className="block text-white mb-1">Phone</strong>
                  +1 (307) 243-4047
                </div>
                <div>
                  <strong className="block text-white mb-1">Email</strong>
                  info@agrillionglobal.com<br/>support@agrillionglobal.com
                </div>
              </div>
            </div>
            <div className="p-10 lg:p-12">
              <form onSubmit={handleContactSubmit} className="space-y-4">
                <div className="grid grid-cols-2 gap-4">
                  <div>
                    <Label>Name</Label>
                    <Input required value={formData.name} onChange={e => setFormData({...formData, name: e.target.value})} placeholder="John Doe" />
                  </div>
                  <div>
                    <Label>Company</Label>
                    <Input value={formData.company} onChange={e => setFormData({...formData, company: e.target.value})} placeholder="Company Ltd" />
                  </div>
                </div>
                <div>
                  <Label>Email</Label>
                  <Input required type="email" value={formData.email} onChange={e => setFormData({...formData, email: e.target.value})} placeholder="john@example.com" />
                </div>
                <div>
                  <Label>Subject</Label>
                  <Input value={formData.subject} onChange={e => setFormData({...formData, subject: e.target.value})} placeholder="Inquiry about Cocoa Beans" />
                </div>
                <div>
                  <Label>Message</Label>
                  <Textarea required value={formData.message} onChange={e => setFormData({...formData, message: e.target.value})} placeholder="How can we help you?" />
                </div>
                <Button type="submit" className="w-full mt-2" isLoading={isPending}>Send Message</Button>
              </form>
            </div>
          </div>
        </div>
      </section>
    </PublicLayout>
  );
}
