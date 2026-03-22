import { PublicLayout } from "@/components/layout/public-layout";
import { Link } from "wouter";

export default function PrivacyPolicy() {
  return (
    <PublicLayout>
      <div className="container mx-auto px-4 py-24 max-w-4xl">
        <div className="mb-12">
          <p className="text-accent text-sm font-semibold uppercase tracking-widest mb-3">Legal</p>
          <h1 className="text-4xl md:text-5xl font-display font-bold mb-4">Privacy Policy</h1>
          <p className="text-muted-foreground">Last updated: March 22, 2025</p>
          <div className="w-20 h-1 bg-accent mt-6" />
        </div>

        <div className="prose prose-invert max-w-none space-y-10 text-gray-300 leading-relaxed">

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">1. Introduction</h2>
            <p>
              Agrillion Global LLC ("Company," "we," "us," or "our") is committed to protecting the privacy and security
              of your personal information. This Privacy Policy describes how we collect, use, disclose, and safeguard
              your information when you visit our website or use our services, including our commodity trading platform,
              procurement portal, and consultancy services.
            </p>
            <p className="mt-3">
              By accessing or using our services, you agree to the terms of this Privacy Policy. If you do not agree,
              please discontinue use of our platform immediately.
            </p>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">2. Company Information</h2>
            <p>
              Agrillion Global LLC is a registered agribusiness and commodity trading company headquartered in the
              United States. Our registered address is:
            </p>
            <div className="mt-4 pl-5 border-l-2 border-accent/40 text-gray-200">
              <p className="font-semibold">Agrillion Global LLC</p>
              <p>312 W 2nd St</p>
              <p>Casper, Wyoming 82601</p>
              <p>United States of America</p>
              <p className="mt-2">Email: <a href="mailto:info@agrillionglobal.com" className="text-accent hover:underline">info@agrillionglobal.com</a></p>
              <p>Phone: +1 (307) 243-4047</p>
            </div>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">3. Information We Collect</h2>
            <p>We may collect the following categories of personal information:</p>
            <ul className="mt-4 space-y-3 list-none pl-0">
              {[
                { title: "Identity Information", desc: "Full name, company name, job title, and government-issued identification where required by law." },
                { title: "Contact Information", desc: "Email address, telephone number, mailing address, and business address." },
                { title: "Account Information", desc: "Username, password (encrypted), user role (buyer, supplier, or administrator), and account preferences." },
                { title: "Transaction Data", desc: "Details of commodity purchases, procurement requests, RFQ submissions, contracts, and pricing agreements." },
                { title: "Communication Data", desc: "Messages, inquiries, and correspondence you send to us through the platform or by email." },
                { title: "Technical Data", desc: "IP address, browser type, device identifiers, operating system, pages visited, and session duration." },
                { title: "Marketing Preferences", desc: "Your preferences for receiving communications and updates from us." },
              ].map((item) => (
                <li key={item.title} className="flex gap-3">
                  <span className="text-accent mt-1 flex-shrink-0">▸</span>
                  <span><strong className="text-white">{item.title}:</strong> {item.desc}</span>
                </li>
              ))}
            </ul>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">4. How We Collect Information</h2>
            <p>We collect information through:</p>
            <ul className="mt-3 space-y-2 list-none pl-0">
              {[
                "Direct interactions — when you register, submit forms, create listings, or contact us.",
                "Automated technologies — cookies, server logs, and analytics tools that track platform usage.",
                "Third-party sources — business partners, logistics providers, and public commercial registries for supplier verification.",
                "Know Your Customer (KYC) processes — as required for commodity trading and international trade compliance.",
              ].map((item, i) => (
                <li key={i} className="flex gap-3">
                  <span className="text-primary mt-1 flex-shrink-0">•</span>
                  <span>{item}</span>
                </li>
              ))}
            </ul>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">5. How We Use Your Information</h2>
            <p>We use your personal information for the following purposes:</p>
            <ul className="mt-3 space-y-2 list-none pl-0">
              {[
                "To create and manage your account on our trading platform.",
                "To facilitate commodity trading, procurement, and RFQ processes between buyers and suppliers.",
                "To process payments, invoices, and financial transactions in accordance with trade agreements.",
                "To verify your identity and business credentials for compliance and security.",
                "To communicate with you about orders, listings, platform updates, and market intelligence.",
                "To improve our services, platform functionality, and user experience.",
                "To comply with applicable laws, regulations, and export control requirements.",
                "To detect, prevent, and investigate fraud, money laundering, or other illegal activities.",
                "To send marketing communications where you have provided consent.",
              ].map((item, i) => (
                <li key={i} className="flex gap-3">
                  <span className="text-primary mt-1 flex-shrink-0">•</span>
                  <span>{item}</span>
                </li>
              ))}
            </ul>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">6. Disclosure of Your Information</h2>
            <p>We may share your personal information with:</p>
            <ul className="mt-3 space-y-3 list-none pl-0">
              {[
                { title: "Trading Counterparties", desc: "Buyers and suppliers on our platform, to the extent necessary to complete transactions." },
                { title: "Service Providers", desc: "Third-party logistics, freight forwarding, payment processing, and IT service providers who support our operations." },
                { title: "Legal Authorities", desc: "Government agencies, regulators, or courts when required by law, court order, or regulatory obligation." },
                { title: "Business Transfers", desc: "In connection with a merger, acquisition, or sale of assets, where your data may be transferred to a successor entity." },
                { title: "Professional Advisors", desc: "Lawyers, accountants, auditors, and insurers in the ordinary course of business." },
              ].map((item) => (
                <li key={item.title} className="flex gap-3">
                  <span className="text-accent mt-1 flex-shrink-0">▸</span>
                  <span><strong className="text-white">{item.title}:</strong> {item.desc}</span>
                </li>
              ))}
            </ul>
            <p className="mt-4">We do not sell your personal information to third parties for marketing purposes.</p>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">7. International Data Transfers</h2>
            <p>
              As a global agribusiness trading company, we operate across multiple jurisdictions including Africa, Asia,
              Europe, and the Americas. Your information may be transferred to, stored in, and processed in countries
              outside of your country of residence. We take appropriate safeguards — including contractual protections
              and data transfer agreements — to ensure your information remains protected in accordance with applicable
              data protection laws.
            </p>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">8. Data Retention</h2>
            <p>
              We retain your personal information for as long as necessary to fulfill the purposes described in this
              policy, comply with legal obligations, resolve disputes, and enforce our agreements. Typically:
            </p>
            <ul className="mt-3 space-y-2 list-none pl-0">
              {[
                "Account data is retained for the duration of your account plus 7 years after closure.",
                "Transaction and contract records are retained for a minimum of 7 years in accordance with financial regulations.",
                "Marketing data is retained until you withdraw consent or request deletion.",
              ].map((item, i) => (
                <li key={i} className="flex gap-3">
                  <span className="text-primary mt-1 flex-shrink-0">•</span>
                  <span>{item}</span>
                </li>
              ))}
            </ul>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">9. Your Rights</h2>
            <p>Depending on your jurisdiction, you may have the following rights:</p>
            <ul className="mt-3 space-y-2 list-none pl-0">
              {[
                "Right of Access — to obtain a copy of your personal information we hold.",
                "Right to Rectification — to correct inaccurate or incomplete data.",
                "Right to Erasure — to request deletion of your data in certain circumstances.",
                "Right to Restrict Processing — to limit how we use your data.",
                "Right to Data Portability — to receive your data in a structured, machine-readable format.",
                "Right to Object — to object to processing based on legitimate interests or for direct marketing.",
                "Right to Withdraw Consent — at any time where processing is based on consent.",
              ].map((item, i) => (
                <li key={i} className="flex gap-3">
                  <span className="text-primary mt-1 flex-shrink-0">•</span>
                  <span>{item}</span>
                </li>
              ))}
            </ul>
            <p className="mt-4">
              To exercise any of these rights, contact us at{" "}
              <a href="mailto:info@agrillionglobal.com" className="text-accent hover:underline">info@agrillionglobal.com</a>.
            </p>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">10. Cookies and Tracking</h2>
            <p>
              Our platform uses cookies and similar tracking technologies to enhance user experience, maintain sessions,
              and analyze platform usage. You may control cookie settings through your browser preferences. Please note
              that disabling certain cookies may affect platform functionality.
            </p>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">11. Security</h2>
            <p>
              We implement industry-standard technical and organizational security measures to protect your personal
              information against unauthorized access, alteration, disclosure, or destruction. These include encrypted
              password storage, secure HTTPS connections, access controls, and regular security reviews. However, no
              method of transmission over the internet is entirely secure, and we cannot guarantee absolute security.
            </p>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">12. Changes to This Policy</h2>
            <p>
              We may update this Privacy Policy from time to time. When we do, we will revise the "Last updated" date
              at the top of this page and notify registered users by email where required. We encourage you to review
              this policy periodically.
            </p>
          </section>

          <section>
            <h2 className="text-2xl font-display font-bold text-white mb-4">13. Contact Us</h2>
            <p>If you have questions or concerns about this Privacy Policy, please contact us:</p>
            <div className="mt-4 pl-5 border-l-2 border-accent/40 text-gray-200">
              <p className="font-semibold">Agrillion Global LLC — Privacy Office</p>
              <p>312 W 2nd St, Casper, Wyoming 82601, USA</p>
              <p>Email: <a href="mailto:info@agrillionglobal.com" className="text-accent hover:underline">info@agrillionglobal.com</a></p>
              <p>Phone: +1 (307) 243-4047</p>
            </div>
          </section>

          <div className="border-t border-white/10 pt-8 flex flex-wrap gap-4 items-center justify-between text-sm text-muted-foreground">
            <p>&copy; 2025 Agrillion Global LLC. All rights reserved.</p>
            <div className="flex gap-4">
              <Link href="/terms-and-conditions" className="text-accent hover:underline">Terms &amp; Conditions</Link>
              <Link href="/" className="hover:text-white transition-colors">Return to Home</Link>
            </div>
          </div>
        </div>
      </div>
    </PublicLayout>
  );
}
