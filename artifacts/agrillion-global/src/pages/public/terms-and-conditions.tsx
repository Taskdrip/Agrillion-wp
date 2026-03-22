import { PublicLayout } from "@/components/layout/public-layout";
import { Link } from "wouter";

export default function TermsAndConditions() {
  return (
    <PublicLayout>
      <div className="container mx-auto px-4 py-24 max-w-4xl">
        <div className="mb-12">
          <p className="text-accent text-sm font-semibold uppercase tracking-widest mb-3">Legal</p>
          <h1 className="text-4xl md:text-5xl font-display font-bold mb-4">Terms &amp; Conditions</h1>
          <p className="text-muted-foreground">Last updated: March 22, 2025</p>
          <div className="w-20 h-1 bg-accent mt-6" />
        </div>

        <div className="prose prose-invert max-w-none space-y-10 text-gray-300 leading-relaxed">

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">1. Agreement to Terms</h2>
            <p>
              These Terms and Conditions ("Terms") constitute a legally binding agreement between you ("User," "Buyer,"
              "Supplier," or "Partner") and Agrillion Global LLC ("Company," "we," "us," or "our"), a limited liability
              company registered under the laws of the State of Wyoming, United States of America.
            </p>
            <p className="mt-3">
              By accessing our website, registering an account, submitting a Request for Quotation (RFQ), listing a
              commodity, or engaging in any transaction through our platform, you acknowledge that you have read,
              understood, and agreed to be bound by these Terms. If you do not agree, do not use our services.
            </p>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">2. Company Details</h2>
            <div className="pl-5 border-l-2 border-accent/40 text-gray-200">
              <p className="font-semibold">Agrillion Global LLC</p>
              <p>312 W 2nd St, Casper, Wyoming 82601</p>
              <p>United States of America</p>
              <p className="mt-2">Email: <a href="mailto:info@agrillionglobal.com" className="text-accent hover:underline">info@agrillionglobal.com</a></p>
              <p>Support: <a href="mailto:support@agrillionglobal.com" className="text-accent hover:underline">support@agrillionglobal.com</a></p>
              <p>Phone: +1 (307) 243-4047</p>
            </div>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">3. Services</h2>
            <p>Agrillion Global LLC provides the following services through its platform and direct operations:</p>
            <ul className="mt-3 space-y-2 list-none pl-0">
              {[
                "Agricultural Commodity Trading — facilitation of trade in cocoa, cashew, sesame, ginger, palm oil, spices, and other agricultural products.",
                "Import & Export Services — cross-border procurement, logistics coordination, customs documentation, and freight forwarding support.",
                "Procurement & Sourcing — customized sourcing solutions connecting international buyers with verified global suppliers.",
                "Agribusiness Consultancy — market intelligence, trade strategy, investment advisory, and supply chain optimization.",
                "Agritech Solutions — smart technology tools for precision farming, mechanized agriculture, and agribusiness operations.",
              ].map((item, i) => (
                <li key={i} className="flex gap-3">
                  <span className="text-primary mt-1 flex-shrink-0">•</span>
                  <span>{item}</span>
                </li>
              ))}
            </ul>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">4. User Accounts and Eligibility</h2>
            <p>
              To access the full features of our platform, you must register an account. By registering, you represent
              and warrant that:
            </p>
            <ul className="mt-3 space-y-2 list-none pl-0">
              {[
                "You are at least 18 years of age or the age of legal majority in your jurisdiction.",
                "You have the legal authority to enter into binding agreements on behalf of yourself or your organization.",
                "All information you provide during registration is accurate, current, and complete.",
                "You will maintain the security of your account credentials and promptly notify us of any unauthorized access.",
                "You are not listed on any government sanctions list or prohibited from engaging in international trade.",
              ].map((item, i) => (
                <li key={i} className="flex gap-3">
                  <span className="text-primary mt-1 flex-shrink-0">•</span>
                  <span>{item}</span>
                </li>
              ))}
            </ul>
            <p className="mt-4">
              We reserve the right to suspend or terminate any account that violates these requirements or our platform
              rules without notice.
            </p>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">5. Commodity Listings and Transactions</h2>
            <h3 className="text-lg font-semibold text-white mb-3">5.1 Supplier Obligations</h3>
            <p>Suppliers listing commodities on our platform agree to:</p>
            <ul className="mt-2 space-y-2 list-none pl-0">
              {[
                "Provide accurate, truthful, and complete product descriptions, quality grades, origins, and pricing.",
                "Hold valid licenses, permits, and export certifications required in their country of origin.",
                "Comply with all applicable food safety, phytosanitary, and agricultural export standards.",
                "Honor confirmed orders and pricing agreements entered through the platform.",
                "Disclose any material defects, contamination risks, or regulatory issues affecting their products.",
              ].map((item, i) => (
                <li key={i} className="flex gap-3">
                  <span className="text-primary mt-1 flex-shrink-0">•</span>
                  <span>{item}</span>
                </li>
              ))}
            </ul>
            <h3 className="text-lg font-semibold text-white mb-3 mt-6">5.2 Buyer Obligations</h3>
            <p>Buyers using the platform agree to:</p>
            <ul className="mt-2 space-y-2 list-none pl-0">
              {[
                "Provide accurate destination, regulatory, and import documentation requirements when submitting RFQs.",
                "Honor purchase commitments made through accepted RFQs and signed contracts.",
                "Comply with all applicable import regulations, duties, and trade compliance requirements in their country.",
                "Make payments in accordance with agreed payment terms and schedules.",
              ].map((item, i) => (
                <li key={i} className="flex gap-3">
                  <span className="text-primary mt-1 flex-shrink-0">•</span>
                  <span>{item}</span>
                </li>
              ))}
            </ul>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">6. Pricing, Payments, and Fees</h2>
            <ul className="mt-3 space-y-3 list-none pl-0">
              {[
                { title: "Pricing", desc: "All commodity prices displayed are indicative and subject to change based on market conditions, quantity, and quality specifications agreed at the time of contract." },
                { title: "Payment Terms", desc: "Payment terms are established in individual trade contracts. Standard terms may include Letter of Credit (LC), Telegraphic Transfer (TT), or other mutually agreed instruments." },
                { title: "Currency", desc: "Transactions are primarily conducted in US Dollars (USD) unless otherwise agreed in writing." },
                { title: "Service Fees", desc: "Agrillion Global LLC may charge brokerage, facilitation, or consultancy fees as disclosed prior to service engagement. All fees are non-refundable unless otherwise stated in writing." },
                { title: "Taxes", desc: "Users are responsible for all applicable taxes, duties, levies, and withholdings arising from transactions in their jurisdiction." },
              ].map((item) => (
                <li key={item.title} className="flex gap-3">
                  <span className="text-accent mt-1 flex-shrink-0">▸</span>
                  <span><strong className="text-white">{item.title}:</strong> {item.desc}</span>
                </li>
              ))}
            </ul>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">7. Quality Standards and Inspections</h2>
            <p>
              All commodities traded through Agrillion Global LLC are subject to quality standards agreed upon in the
              trade contract. We strongly recommend that buyers engage independent third-party inspection agencies (such
              as SGS, Bureau Veritas, or Intertek) to inspect goods prior to shipment. Agrillion Global LLC does not
              warrant the quality of goods unless we are the direct supplier in a given transaction.
            </p>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">8. Intellectual Property</h2>
            <p>
              All content on the Agrillion Global LLC platform, including but not limited to text, graphics, logos,
              trademarks, software, market data, and design elements, is the exclusive property of Agrillion Global LLC
              or its licensors and is protected under applicable intellectual property laws. You may not reproduce,
              distribute, modify, or create derivative works without our express written permission.
            </p>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">9. Prohibited Conduct</h2>
            <p>Users of our platform are strictly prohibited from:</p>
            <ul className="mt-3 space-y-2 list-none pl-0">
              {[
                "Listing or trading in sanctioned, embargoed, or illegal commodities.",
                "Misrepresenting the quality, origin, certifications, or ownership of goods.",
                "Engaging in fraudulent, deceptive, or manipulative trading practices.",
                "Circumventing the platform to conduct transactions directly with counterparties introduced through us.",
                "Uploading malware, engaging in cyberattacks, or attempting to breach platform security.",
                "Violating any applicable law, including anti-money laundering (AML) and counter-terrorism financing (CTF) regulations.",
                "Using our platform to launder proceeds of criminal activity.",
              ].map((item, i) => (
                <li key={i} className="flex gap-3">
                  <span className="text-red-400 mt-1 flex-shrink-0">✕</span>
                  <span>{item}</span>
                </li>
              ))}
            </ul>
            <p className="mt-4">Violation of these prohibitions may result in immediate account termination and legal action.</p>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">10. Limitation of Liability</h2>
            <p>
              To the fullest extent permitted by applicable law, Agrillion Global LLC shall not be liable for any
              indirect, incidental, special, consequential, or punitive damages arising from your use of the platform
              or any transaction facilitated through it, including but not limited to loss of profits, loss of data,
              supply chain disruptions, or business interruption.
            </p>
            <p className="mt-3">
              Our aggregate liability for any claim arising under these Terms shall not exceed the total fees paid by
              you to Agrillion Global LLC in the three (3) months preceding the event giving rise to the claim.
            </p>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">11. Indemnification</h2>
            <p>
              You agree to indemnify, defend, and hold harmless Agrillion Global LLC and its officers, directors,
              employees, agents, and partners from and against any claims, damages, losses, liabilities, costs, and
              expenses (including reasonable attorneys' fees) arising out of or related to: (a) your use of the
              platform; (b) your breach of these Terms; (c) your violation of any applicable law or regulation; or
              (d) any dispute between you and another platform user.
            </p>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">12. Dispute Resolution</h2>
            <p>
              Any dispute, controversy, or claim arising out of or relating to these Terms or the breach, termination,
              or invalidity thereof shall first be attempted to be resolved through good-faith negotiation. If
              unresolved within 30 days, disputes shall be submitted to binding arbitration in accordance with the
              rules of the American Arbitration Association (AAA), conducted in Casper, Wyoming, USA. The arbitration
              shall be conducted in English. The decision of the arbitrator shall be final and binding.
            </p>
            <p className="mt-3">
              Nothing in this clause prevents either party from seeking emergency injunctive relief from a court of
              competent jurisdiction.
            </p>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">13. Governing Law</h2>
            <p>
              These Terms shall be governed by and construed in accordance with the laws of the State of Wyoming,
              United States of America, without regard to its conflict of law provisions. Subject to the arbitration
              clause above, you submit to the exclusive jurisdiction of the state and federal courts located in
              Natrona County, Wyoming.
            </p>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">14. Force Majeure</h2>
            <p>
              Agrillion Global LLC shall not be liable for any failure or delay in performance resulting from
              circumstances beyond our reasonable control, including but not limited to acts of God, natural disasters,
              pandemics, war, civil unrest, government regulations, port closures, or supply chain disruptions.
            </p>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">15. Amendments</h2>
            <p>
              We reserve the right to modify these Terms at any time. Amended Terms will be posted on this page with
              an updated revision date. Continued use of our platform following the posting of changes constitutes
              your acceptance of the revised Terms.
            </p>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">16. Contact</h2>
            <p>For any questions regarding these Terms and Conditions, contact us at:</p>
            <div className="mt-4 pl-5 border-l-2 border-accent/40 text-gray-200">
              <p className="font-semibold">Agrillion Global LLC — Legal Department</p>
              <p>312 W 2nd St, Casper, Wyoming 82601, USA</p>
              <p>Email: <a href="mailto:info@agrillionglobal.com" className="text-accent hover:underline">info@agrillionglobal.com</a></p>
              <p>Phone: +1 (307) 243-4047</p>
            </div>
          </section>

          <div className="border-t border-white/10 pt-8 flex flex-wrap gap-4 items-center justify-between text-sm text-muted-foreground">
            <p>&copy; 2025 Agrillion Global LLC. All rights reserved.</p>
            <div className="flex gap-4">
              <Link href="/privacy-policy" className="text-accent hover:underline">Privacy Policy</Link>
              <Link href="/" className="hover:text-white transition-colors">Return to Home</Link>
            </div>
          </div>
        </div>
      </div>
    </PublicLayout>
  );
}
