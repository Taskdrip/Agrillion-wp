import { PublicLayout } from "@/components/layout/public-layout";
import { Link } from "wouter";
import { ArrowRight, Sprout, Anchor, TrendingUp, Globe, Factory, FlaskConical, CheckCircle, Phone, Mail, ChevronRight } from "lucide-react";
import { Button } from "@/components/ui/core";

const services = [
  {
    id: "commodity-trading",
    icon: Sprout,
    color: "from-emerald-500/20 to-emerald-700/5",
    iconBg: "bg-emerald-500/10",
    iconColor: "text-emerald-400",
    badgeColor: "bg-emerald-500/10 text-emerald-400 border-emerald-500/20",
    title: "Commodity Trading & Sourcing",
    tagline: "Premium agricultural commodities from verified global suppliers.",
    image: "https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=900&q=80",
    intro: "Agrillion Global operates a comprehensive commodity trading desk covering 13+ premium agricultural products sourced from prime growing regions across Africa, South Asia, Southeast Asia, and Latin America. We connect buyers with verified, quality-assured suppliers through a transparent, relationship-driven trading model.",
    features: [
      "13+ commodities: cocoa, cashew, sesame, ginger, palm oil, pepper, turmeric, cardamom, cumin, saffron, vanilla, cinnamon & chili",
      "Verified supplier network with documented origin, quality grades, and capacity data",
      "Spot contracts for immediate delivery and forward contracts for supply planning",
      "Real-time commodity pricing intelligence across major global exchanges",
      "Dedicated commodity managers for each product category",
      "Minimum order quantities from container load (20MT) to bulk shipments (1,000+ MT)",
    ],
  },
  {
    id: "import-export",
    icon: Anchor,
    color: "from-blue-500/20 to-blue-700/5",
    iconBg: "bg-blue-500/10",
    iconColor: "text-blue-400",
    badgeColor: "bg-blue-500/10 text-blue-400 border-blue-500/20",
    title: "Import & Export Operations",
    tagline: "Seamless cross-border trade from first mile to final delivery.",
    image: "https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=900&q=80",
    intro: "Our trade operations team manages the full complexity of international agricultural trade — from origin loading supervision through customs clearance, freight coordination, and final delivery. We handle all documentation requirements across 40+ countries, allowing buyers and sellers to focus on their core business.",
    features: [
      "Full-service export documentation: Bill of Lading, Certificate of Origin, Phytosanitary Certificates",
      "Multi-modal freight coordination: ocean freight (FCL/LCL), air freight, and overland transport",
      "Customs clearance management in origin and destination countries",
      "Incoterms expertise across all standard trade terms: FOB, CIF, DAP, DDP, EXW, FCA",
      "Port-to-door logistics coordination across Europe, Middle East, Asia, and the Americas",
      "Real-time shipment tracking and proactive exception management",
    ],
  },
  {
    id: "procurement",
    icon: TrendingUp,
    color: "from-purple-500/20 to-purple-700/5",
    iconBg: "bg-purple-500/10",
    iconColor: "text-purple-400",
    badgeColor: "bg-purple-500/10 text-purple-400 border-purple-500/20",
    title: "Global Procurement & Supply Chain",
    tagline: "Strategic sourcing built around your business requirements.",
    image: "https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=900&q=80",
    intro: "We design and manage end-to-end procurement strategies for food manufacturers, processors, retailers, and distributors who need reliable, cost-competitive agricultural commodity supply chains. Our procurement solutions are tailored to your specific quality, volume, timing, and budget requirements — with full supply chain transparency.",
    features: [
      "Custom procurement strategy development aligned with your supply chain objectives",
      "Supplier identification, qualification, auditing, and ongoing performance monitoring",
      "Price benchmarking and competitive tender management across multiple suppliers",
      "Inventory management support and just-in-time delivery coordination",
      "Multi-origin sourcing to de-risk supply chain concentration and seasonal variation",
      "Long-term supply agreements with guaranteed volumes and pricing stability",
    ],
  },
  {
    id: "consultancy",
    icon: Globe,
    color: "from-amber-500/20 to-amber-700/5",
    iconBg: "bg-amber-500/10",
    iconColor: "text-amber-400",
    badgeColor: "bg-amber-500/10 text-amber-400 border-amber-500/20",
    title: "Agribusiness Consultancy",
    tagline: "Expert advisory for agribusiness strategy, market entry & trade.",
    image: "https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=900&q=80",
    intro: "Our consultancy practice brings together deep commodity market expertise, international trade experience, and agribusiness strategy knowledge to help clients navigate complex markets, expand into new territories, and optimize their agricultural supply chain performance. We work with producers, traders, processors, and investors across the agribusiness value chain.",
    features: [
      "Market entry strategy for new commodity and geographic markets",
      "Agricultural commodity pricing models and risk management frameworks",
      "Trade finance advisory: letters of credit, documentary collections, supply chain financing",
      "Regulatory compliance advisory: EU Deforestation Regulation, food safety standards, certification",
      "Investment feasibility studies for agricultural projects and processing facilities",
      "Supplier and buyer due diligence reports for transaction support",
    ],
  },
  {
    id: "agriprocessing",
    icon: Factory,
    color: "from-orange-500/20 to-orange-700/5",
    iconBg: "bg-orange-500/10",
    iconColor: "text-orange-400",
    badgeColor: "bg-orange-500/10 text-orange-400 border-orange-500/20",
    title: "Agriprocessing & Value Addition",
    tagline: "Transform raw commodities into premium market-ready products.",
    image: "https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=900&q=80",
    intro: "Value addition at origin is one of the most compelling opportunities in modern agribusiness — converting raw commodities into processed ingredients, specialty oils, spice blends, and consumer-ready products that command significantly higher prices in international markets. We help clients access, develop, and optimise agriprocessing supply chains that deliver premium product value.",
    features: [
      "Origin processor identification, qualification, and ongoing quality oversight",
      "Value-added product sourcing: cold-pressed oils, ground spices, extracts, and dried products",
      "Packaging specification development for export market compliance",
      "HACCP, ISO 22000, BRC, and organic certification support and coordination",
      "Origin branding, traceability system design, and premium market positioning",
      "Agriprocessing investment advisory and feasibility analysis",
    ],
  },
  {
    id: "quality-assurance",
    icon: FlaskConical,
    color: "from-rose-500/20 to-rose-700/5",
    iconBg: "bg-rose-500/10",
    iconColor: "text-rose-400",
    badgeColor: "bg-rose-500/10 text-rose-400 border-rose-500/20",
    title: "Quality Assurance & Inspection",
    tagline: "Rigorous quality verification from field to shipment.",
    image: "https://images.unsplash.com/photo-1518843875459-f738682238a6?auto=format&fit=crop&w=900&q=80",
    intro: "Quality is the foundation of every Agrillion Global transaction. Our quality assurance programme combines origin-level inspection, certified laboratory analysis, and pre-shipment verification to ensure that every commodity shipment meets the agreed specifications before it leaves the origin country — protecting both buyers and sellers from costly quality disputes.",
    features: [
      "Origin inspection: visual grading, moisture content, foreign matter, and infestation checks",
      "Independent laboratory analysis: mycotoxin, pesticide residue, heavy metals, and microbiological testing",
      "Grade and specification verification against buyer purchase order requirements",
      "Third-party inspection certificate coordination (SGS, Bureau Veritas, Intertek)",
      "Container loading supervision and pre-shipment sealing documentation",
      "Quality dispute resolution and insurance claims management support",
    ],
  },
];

export default function Services() {
  return (
    <PublicLayout>
      {/* HERO */}
      <section className="relative pt-28 pb-20 overflow-hidden">
        <div className="absolute inset-0">
          <img
            src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1600&q=80"
            alt="Agricultural Services"
            className="w-full h-full object-cover opacity-20"
          />
          <div className="absolute inset-0 bg-gradient-to-b from-background via-background/80 to-background" />
        </div>
        <div className="container mx-auto px-4 relative z-10">
          <div className="flex items-center gap-2 text-sm text-muted-foreground mb-6">
            <Link href="/" className="hover:text-accent transition-colors">Home</Link>
            <ChevronRight className="w-3 h-3" />
            <span className="text-accent">Services</span>
          </div>
          <div className="max-w-3xl">
            <p className="text-accent text-sm font-semibold uppercase tracking-widest mb-3">What We Do</p>
            <h1 className="text-4xl md:text-6xl font-display font-bold text-white mb-6 leading-tight">
              Comprehensive Agribusiness Services
            </h1>
            <p className="text-gray-300 text-xl leading-relaxed mb-8">
              From origin sourcing to final delivery, Agrillion Global provides end-to-end solutions across the full agricultural value chain — built on deep market expertise, verified supplier relationships, and an unwavering commitment to quality.
            </p>
            <div className="flex flex-wrap gap-4">
              <Link href="#contact-cta">
                <Button className="group px-8 h-12 text-base">
                  Talk to Our Team <ArrowRight className="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" />
                </Button>
              </Link>
              <Link href="/marketplace">
                <Button variant="outline" className="px-8 h-12 text-base border-white/20 hover:border-white/40">
                  View Commodities
                </Button>
              </Link>
            </div>
          </div>
        </div>
      </section>

      {/* SERVICES */}
      <section className="pb-20">
        <div className="container mx-auto px-4">
          <div className="space-y-24">
            {services.map((service, i) => {
              const Icon = service.icon;
              const isEven = i % 2 === 0;
              return (
                <div
                  key={service.id}
                  id={service.id}
                  className={`grid md:grid-cols-2 gap-12 items-center ${isEven ? "" : "md:[&>div:first-child]:order-2"}`}
                >
                  {/* Text */}
                  <div>
                    <div className={`inline-flex items-center gap-2 text-xs font-semibold px-3 py-1.5 rounded-full border mb-5 ${service.badgeColor}`}>
                      <Icon className="w-3.5 h-3.5" /> {service.title}
                    </div>
                    <h2 className="text-3xl md:text-4xl font-display font-bold text-white mb-3 leading-tight">{service.tagline}</h2>
                    <p className="text-muted-foreground leading-relaxed mb-6 text-base">{service.intro}</p>
                    <ul className="space-y-3 mb-8">
                      {service.features.map((f, j) => (
                        <li key={j} className="flex items-start gap-3 text-sm text-gray-300">
                          <CheckCircle className="w-4 h-4 text-primary mt-0.5 flex-shrink-0" />
                          {f}
                        </li>
                      ))}
                    </ul>
                    <Link href="/#contact">
                      <Button variant="outline" className={`border-white/20 hover:border-primary group`}>
                        Enquire About This Service <ArrowRight className="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" />
                      </Button>
                    </Link>
                  </div>

                  {/* Image */}
                  <div className={`relative rounded-3xl overflow-hidden h-80 md:h-[480px] border border-white/10 ${isEven ? "" : "md:order-1"}`}>
                    <img src={service.image} alt={service.title} className="w-full h-full object-cover" />
                    <div className={`absolute inset-0 bg-gradient-to-br ${service.color}`} />
                    <div className="absolute bottom-6 left-6">
                      <div className={`w-12 h-12 rounded-xl ${service.iconBg} backdrop-blur-sm flex items-center justify-center border border-white/10`}>
                        <Icon className={`w-6 h-6 ${service.iconColor}`} />
                      </div>
                    </div>
                  </div>
                </div>
              );
            })}
          </div>
        </div>
      </section>

      {/* WHY CHOOSE US */}
      <section className="py-20 bg-card/30 border-y border-white/5">
        <div className="container mx-auto px-4">
          <div className="text-center mb-14">
            <p className="text-accent text-sm font-semibold uppercase tracking-widest mb-3">Why Agrillion Global</p>
            <h2 className="text-3xl md:text-4xl font-display font-bold text-white mb-4">Built on Trust. Driven by Quality.</h2>
            <p className="text-muted-foreground max-w-2xl mx-auto">Everything we do is grounded in a commitment to transparency, verified quality, and lasting partnerships.</p>
          </div>
          <div className="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {[
              { num: "40+", label: "Countries Served", sub: "Global trade network spanning Africa, Asia, Middle East & the Americas" },
              { num: "13+", label: "Premium Commodities", sub: "Cocoa, cashew, spices, sesame and more — sourced from prime growing regions" },
              { num: "500+", label: "Verified Partners", sub: "Pre-qualified suppliers and buyers with documented track records" },
              { num: "100%", label: "Quality Verified", sub: "Every shipment inspected and lab-certified before loading" },
            ].map(stat => (
              <div key={stat.label} className="bg-card border border-white/10 rounded-2xl p-6 text-center hover:border-white/20 hover:-translate-y-1 transition-all">
                <div className="text-4xl font-display font-bold text-primary mb-1">{stat.num}</div>
                <div className="font-semibold text-white mb-2">{stat.label}</div>
                <div className="text-xs text-muted-foreground leading-relaxed">{stat.sub}</div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* CONTACT CTA */}
      <section id="contact-cta" className="py-24">
        <div className="container mx-auto px-4 max-w-4xl">
          <div className="relative rounded-3xl overflow-hidden">
            <img
              src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=1200&q=80"
              alt="Contact Agrillion"
              className="absolute inset-0 w-full h-full object-cover opacity-25"
            />
            <div className="absolute inset-0 green-gradient-bg opacity-90" />
            <div className="relative z-10 p-12 md:p-16 text-center">
              <h2 className="text-3xl md:text-5xl font-display font-bold text-white mb-4">Ready to Work Together?</h2>
              <p className="text-emerald-100 text-lg max-w-xl mx-auto mb-8">
                Whether you're looking to source premium commodities, expand your export reach, or need expert agribusiness advisory — our team is ready to help you succeed.
              </p>
              <div className="flex flex-col sm:flex-row gap-4 justify-center mb-8">
                <Link href="/#contact">
                  <Button className="bg-white text-background hover:bg-gray-100 font-bold h-12 px-8 text-base group">
                    Contact Our Team <ArrowRight className="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" />
                  </Button>
                </Link>
                <Link href="/register">
                  <Button variant="outline" className="border-white/40 text-white hover:bg-white/10 h-12 px-8 text-base">
                    Create a Free Account
                  </Button>
                </Link>
              </div>
              <div className="flex flex-col sm:flex-row gap-6 justify-center text-sm text-emerald-100">
                <a href="tel:+13072434047" className="flex items-center gap-2 hover:text-white transition-colors">
                  <Phone className="w-4 h-4" /> +1 (307) 243-4047
                </a>
                <a href="mailto:info@agrillionglobal.com" className="flex items-center gap-2 hover:text-white transition-colors">
                  <Mail className="w-4 h-4" /> info@agrillionglobal.com
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>
    </PublicLayout>
  );
}
