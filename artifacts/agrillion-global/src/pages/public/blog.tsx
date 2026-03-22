import { PublicLayout } from "@/components/layout/public-layout";
import { Link } from "wouter";
import { Clock, ArrowRight, Tag } from "lucide-react";
import { blogPosts, categoryColors } from "@/data/blog-posts";

export default function Blog() {
  const [featured, ...rest] = blogPosts;

  return (
    <PublicLayout>
      {/* HERO */}
      <section className="relative pt-28 pb-20 overflow-hidden">
        <div className="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-accent/5" />
        <div className="container mx-auto px-4 relative z-10 text-center">
          <p className="text-accent text-sm font-semibold uppercase tracking-widest mb-3">Insights & Analysis</p>
          <h1 className="text-4xl md:text-6xl font-display font-bold mb-5">
            Agrillion Global <span className="text-primary">Blog</span>
          </h1>
          <p className="text-muted-foreground text-lg max-w-2xl mx-auto">
            Expert analysis on global commodity markets, agritech innovation, trade intelligence, and the future of agribusiness.
          </p>
        </div>
      </section>

      {/* FEATURED ARTICLE */}
      <section className="container mx-auto px-4 pb-16">
        <Link href={`/blog/${featured.slug}`}>
          <div className="group relative rounded-3xl overflow-hidden border border-white/10 cursor-pointer hover:border-white/20 transition-all duration-300 hover:shadow-2xl">
            <div className="relative h-[420px] md:h-[500px]">
              <img
                src={featured.image}
                alt={featured.title}
                className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
              />
              <div className="absolute inset-0 bg-gradient-to-t from-background via-background/60 to-transparent" />
            </div>
            <div className="absolute bottom-0 left-0 right-0 p-8 md:p-12">
              <div className="flex flex-wrap items-center gap-3 mb-4">
                <span className={`text-xs font-semibold px-3 py-1 rounded-full border ${categoryColors[featured.category]}`}>
                  {featured.category}
                </span>
                <span className="text-xs text-muted-foreground flex items-center gap-1">
                  <Clock className="w-3 h-3" /> {featured.readTime}
                </span>
                <span className="text-xs text-muted-foreground">{featured.date}</span>
                {featured.hasInteractions && (
                  <span className="text-xs font-semibold px-3 py-1 rounded-full bg-accent/10 border border-accent/30 text-accent">Featured</span>
                )}
              </div>
              <h2 className="text-2xl md:text-4xl font-display font-bold text-white mb-3 max-w-3xl leading-tight group-hover:text-primary transition-colors">
                {featured.title}
              </h2>
              <p className="text-gray-300 max-w-2xl text-base leading-relaxed hidden md:block">{featured.excerpt}</p>
              <div className="mt-5 inline-flex items-center gap-2 text-primary font-semibold text-sm group-hover:gap-3 transition-all">
                Read Full Article <ArrowRight className="w-4 h-4" />
              </div>
            </div>
          </div>
        </Link>
      </section>

      {/* ARTICLE GRID */}
      <section className="container mx-auto px-4 pb-24">
        <h2 className="text-2xl font-display font-bold mb-8 text-white">More Articles</h2>
        <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          {rest.map((post) => (
            <Link key={post.slug} href={`/blog/${post.slug}`}>
              <article className="group bg-card border border-white/8 rounded-2xl overflow-hidden hover:border-white/20 hover:-translate-y-2 transition-all duration-300 cursor-pointer h-full flex flex-col">
                <div className="relative h-52 overflow-hidden">
                  <img
                    src={post.image}
                    alt={post.title}
                    className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  />
                  <div className="absolute top-4 left-4">
                    <span className={`text-xs font-semibold px-3 py-1 rounded-full border ${categoryColors[post.category]}`}>
                      {post.category}
                    </span>
                  </div>
                </div>
                <div className="p-6 flex flex-col flex-1">
                  <div className="flex items-center gap-3 text-xs text-muted-foreground mb-3">
                    <span className="flex items-center gap-1"><Clock className="w-3 h-3" />{post.readTime}</span>
                    <span>•</span>
                    <span>{post.date}</span>
                  </div>
                  <h3 className="text-lg font-display font-bold text-white mb-3 leading-snug group-hover:text-primary transition-colors line-clamp-2">
                    {post.title}
                  </h3>
                  <p className="text-muted-foreground text-sm leading-relaxed line-clamp-3 flex-1">{post.excerpt}</p>
                  <div className="mt-4 flex flex-wrap gap-2">
                    {post.tags.slice(0, 2).map(tag => (
                      <span key={tag} className="text-xs text-muted-foreground flex items-center gap-1">
                        <Tag className="w-2.5 h-2.5" />{tag}
                      </span>
                    ))}
                  </div>
                  <div className="mt-5 pt-4 border-t border-white/8 flex items-center justify-between">
                    <span className="text-xs text-muted-foreground">{post.author}</span>
                    <span className="text-primary text-xs font-semibold flex items-center gap-1 group-hover:gap-2 transition-all">
                      Read <ArrowRight className="w-3 h-3" />
                    </span>
                  </div>
                </div>
              </article>
            </Link>
          ))}
        </div>
      </section>
    </PublicLayout>
  );
}
