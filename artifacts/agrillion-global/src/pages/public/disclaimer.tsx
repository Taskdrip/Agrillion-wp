import { PublicLayout } from "@/components/layout/public-layout";
import { Link } from "wouter";
import { AlertTriangle, ChevronRight } from "lucide-react";

const sections = [
  {
    title: "General Information Only",
    body: "The information provided on this website and through Agrillion Global LLC's communications, including commodity pricing, market data, trade statistics, product specifications, and industry analysis, is for general informational purposes only. While we make every reasonable effort to ensure accuracy, Agrillion Global LLC makes no warranties, express or implied, as to the accuracy, completeness, currency, or fitness for any particular purpose of this information. Reliance on any information provided by Agrillion Global LLC is solely at your own risk.",
  },
  {
    title: "No Trading or Financial Guarantee",
    body: "Commodity prices, availability, and market conditions are subject to continuous change due to global supply and demand dynamics, weather events, geopolitical factors, currency movements, and other variables beyond our control. All prices shown on this platform are indicative only and subject to confirmation at the time of each transaction. Past performance of any commodity, trade route, or market trend does not guarantee, predict, or imply future results. Agrillion Global LLC is not a licensed commodity broker, financial advisor, or investment manager.",
  },
  {
    title: "No Investment Advice",
    body: "Nothing on this website constitutes financial, investment, legal, or tax advice. Agribusiness and commodity trading involve inherent financial risks, including but not limited to price volatility, currency exchange risk, credit risk, weather-related supply disruptions, regulatory changes, and geopolitical factors. You should consult with qualified financial, legal, and tax professionals before making any investment or trading decisions. Agrillion Global LLC expressly disclaims any liability for investment decisions made based on information provided on this platform.",
  },
  {
    title: "Quality and Delivery Disclaimer",
    body: "While Agrillion Global LLC maintains rigorous supplier qualification and pre-shipment inspection processes, all commodity transactions are subject to the specific terms and conditions agreed between the parties in the applicable signed sales contract or purchase order. Quality guarantees, grade specifications, and delivery obligations are limited exclusively to those expressly stated in such signed agreements. Agrillion Global LLC's liability for quality or delivery disputes is limited as set forth in our Terms and Conditions.",
  },
  {
    title: "Regulatory and Legal Compliance",
    body: "Import and export activities are subject to the laws, regulations, customs requirements, sanitary and phytosanitary standards, and trade control regimes of the relevant jurisdictions. Buyers and sellers are independently responsible for understanding and fully complying with all applicable regulations in their respective countries, including but not limited to import permits, export licenses, customs duties, food safety certifications, and phytosanitary requirements. Agrillion Global LLC provides general trade facilitation support but cannot be held responsible for regulatory non-compliance by any party.",
  },
  {
    title: "Third-Party Information",
    body: "This website may contain links to third-party websites, market data providers, industry publications, or other external resources. Agrillion Global LLC does not control, endorse, or accept responsibility for the content, accuracy, or practices of any third-party websites or services. Links are provided for convenience only and do not constitute endorsement of any product, service, or organization.",
  },
  {
    title: "Market Data and Pricing",
    body: "Any commodity prices, market indices, trade volume data, or economic statistics referenced on this platform are sourced from industry databases, public sources, or proprietary market intelligence and are provided for informational purposes only. Such data may be delayed, estimated, or subject to revision. Agrillion Global LLC does not warrant the accuracy of any third-party market data and accepts no liability for trading decisions made based on such information.",
  },
  {
    title: "Force Majeure",
    body: "Agrillion Global LLC shall not be liable for any failure or delay in performance of its obligations arising from causes beyond its reasonable control, including but not limited to acts of God, natural disasters, epidemics or pandemics, wars, civil unrest, government actions, port strikes, extreme weather conditions, crop failures, or other events of force majeure. In such circumstances, parties shall be notified as promptly as practicable.",
  },
  {
    title: "Limitation of Liability",
    body: "To the maximum extent permitted by applicable law, Agrillion Global LLC, its officers, directors, employees, agents, and affiliates shall not be liable for any indirect, incidental, special, consequential, or punitive damages arising from or related to your use of this website or our services, even if we have been advised of the possibility of such damages. Our total aggregate liability for any claim shall not exceed the value of the specific transaction to which the claim relates.",
  },
  {
    title: "Acknowledgement",
    body: "By accessing this website or engaging with Agrillion Global LLC's services, you acknowledge that you have read, understood, and agree to be bound by this Disclaimer. You further acknowledge that you are acting on the basis of your own independent judgment and that of your professional advisors, and not in reliance on any representation, warranty, or assurance by Agrillion Global LLC beyond those expressly set out in a signed agreement.",
  },
];

export default function Disclaimer() {
  return (
    <PublicLayout>
      {/* HERO */}
      <section className="relative pt-28 pb-16 overflow-hidden">
        <div className="absolute inset-0 bg-gradient-to-br from-amber-500/5 via-transparent to-transparent" />
        <div className="container mx-auto px-4 max-w-4xl relative z-10">
          <div className="flex items-center gap-2 text-sm text-muted-foreground mb-6">
            <Link href="/" className="hover:text-accent transition-colors">Home</Link>
            <ChevronRight className="w-3 h-3" />
            <span className="text-amber-400">Disclaimer</span>
          </div>
          <div className="flex items-center gap-4 mb-5">
            <div className="w-14 h-14 rounded-2xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center flex-shrink-0">
              <AlertTriangle className="w-7 h-7 text-amber-400" />
            </div>
            <div>
              <h1 className="text-4xl md:text-5xl font-display font-bold text-white">Disclaimer</h1>
            </div>
          </div>
          <p className="text-muted-foreground text-lg leading-relaxed max-w-3xl">
            Please read this Disclaimer carefully before using the Agrillion Global LLC website or engaging with our services. This Disclaimer governs your access to and use of all information and services provided by Agrillion Global LLC.
          </p>
          <div className="mt-5 inline-flex items-center gap-2 text-xs text-amber-400/70 bg-amber-500/5 border border-amber-500/15 rounded-full px-4 py-2">
            <AlertTriangle className="w-3.5 h-3.5" /> Last updated: March 2025 — Agrillion Global LLC, 312 W 2nd St, Casper, Wyoming 82601, USA
          </div>
        </div>
      </section>

      {/* CONTENT */}
      <section className="pb-24">
        <div className="container mx-auto px-4 max-w-4xl">
          <div className="space-y-8">
            {sections.map((section, i) => (
              <div key={i} className="bg-card border border-white/8 rounded-2xl p-8 hover:border-white/15 transition-colors">
                <div className="flex items-start gap-4">
                  <span className="flex-shrink-0 w-8 h-8 rounded-lg bg-amber-500/10 border border-amber-500/20 text-amber-400 text-xs font-bold flex items-center justify-center">
                    {String(i + 1).padStart(2, "0")}
                  </span>
                  <div>
                    <h2 className="text-xl font-display font-bold text-white mb-3">{section.title}</h2>
                    <p className="text-muted-foreground leading-relaxed">{section.body}</p>
                  </div>
                </div>
              </div>
            ))}
          </div>

          {/* Contact */}
          <div className="mt-12 bg-gradient-to-br from-amber-500/10 to-amber-600/5 border border-amber-500/20 rounded-2xl p-8 text-center">
            <AlertTriangle className="w-8 h-8 text-amber-400 mx-auto mb-3" />
            <h3 className="text-xl font-display font-bold text-white mb-2">Questions About This Disclaimer?</h3>
            <p className="text-muted-foreground mb-5 max-w-xl mx-auto">
              If you have questions or concerns regarding this Disclaimer or Agrillion Global LLC's legal obligations, please contact our legal and compliance team directly.
            </p>
            <div className="flex flex-col sm:flex-row gap-4 justify-center text-sm">
              <a href="mailto:info@agrillionglobal.com" className="text-amber-400 hover:text-amber-300 transition-colors font-medium">
                info@agrillionglobal.com
              </a>
              <span className="text-muted-foreground hidden sm:block">|</span>
              <a href="tel:+13072434047" className="text-amber-400 hover:text-amber-300 transition-colors font-medium">
                +1 (307) 243-4047
              </a>
            </div>
          </div>

          {/* Related */}
          <div className="mt-8 flex flex-wrap gap-4 text-sm text-muted-foreground justify-center">
            Also see:&nbsp;
            <Link href="/privacy-policy" className="text-accent hover:underline">Privacy Policy</Link>
            <span>•</span>
            <Link href="/terms-and-conditions" className="text-accent hover:underline">Terms &amp; Conditions</Link>
          </div>
        </div>
      </section>
    </PublicLayout>
  );
}
