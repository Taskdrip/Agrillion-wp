import { PublicLayout } from "@/components/layout/public-layout";
import { Link, useParams } from "wouter";
import { useState } from "react";
import { Clock, ArrowLeft, Tag, ThumbsUp, Share2, MessageCircle, Send, Twitter, Linkedin, Link2, Check } from "lucide-react";
import { getBlogPost, blogPosts, categoryColors } from "@/data/blog-posts";
import { Button } from "@/components/ui/core";

interface Comment {
  id: number;
  name: string;
  date: string;
  text: string;
  likes: number;
}

const seedComments: Comment[] = [
  { id: 1, name: "James O.", date: "March 19, 2025", text: "Incredibly well-written. The comparison to oil is spot on — agriculture is where the smart money is heading. We've been building our cashew supply chain in West Africa for two years and the demand from Asian buyers is extraordinary.", likes: 14 },
  { id: 2, name: "Fatima A.", date: "March 20, 2025", text: "This article captures the transformation happening right now in African agribusiness. The value addition opportunity is real — the problem is access to finance and market connections. Companies like Agrillion are bridging that gap.", likes: 9 },
  { id: 3, name: "David K.", date: "March 21, 2025", text: "The saffron and vanilla pricing comparison is striking. We often overlook how much value is captured downstream. Great read from Agrillion Global.", likes: 7 },
];

export default function BlogArticle() {
  const params = useParams<{ slug: string }>();
  const post = getBlogPost(params.slug);

  const [likes, setLikes] = useState(47);
  const [liked, setLiked] = useState(false);
  const [comments, setComments] = useState<Comment[]>(post?.hasInteractions ? seedComments : []);
  const [commentForm, setCommentForm] = useState({ name: "", email: "", text: "" });
  const [copied, setCopied] = useState(false);
  const [shareOpen, setShareOpen] = useState(false);

  if (!post) {
    return (
      <PublicLayout>
        <div className="container mx-auto px-4 py-32 text-center">
          <h1 className="text-3xl font-display font-bold mb-4">Article Not Found</h1>
          <Link href="/blog"><Button>Back to Blog</Button></Link>
        </div>
      </PublicLayout>
    );
  }

  const handleLike = () => {
    setLiked(!liked);
    setLikes(l => liked ? l - 1 : l + 1);
  };

  const handleCopyLink = () => {
    navigator.clipboard.writeText(window.location.href);
    setCopied(true);
    setTimeout(() => setCopied(false), 2000);
  };

  const handleCommentSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!commentForm.name.trim() || !commentForm.text.trim()) return;
    const newComment: Comment = {
      id: Date.now(),
      name: commentForm.name,
      date: new Date().toLocaleDateString("en-US", { month: "long", day: "numeric", year: "numeric" }),
      text: commentForm.text,
      likes: 0,
    };
    setComments(prev => [newComment, ...prev]);
    setCommentForm({ name: "", email: "", text: "" });
  };

  const related = blogPosts.filter(p => p.slug !== post.slug).slice(0, 3);

  return (
    <PublicLayout>
      {/* HERO */}
      <section className="relative pt-24 pb-0 overflow-hidden">
        <div className="relative h-[400px] md:h-[520px] w-full">
          <img src={post.image} alt={post.title} className="w-full h-full object-cover" />
          <div className="absolute inset-0 bg-gradient-to-t from-background via-background/50 to-transparent" />
        </div>
      </section>

      {/* CONTENT */}
      <div className="container mx-auto px-4 max-w-4xl -mt-24 relative z-10 pb-20">
        {/* Back */}
        <Link href="/blog" className="inline-flex items-center gap-2 text-muted-foreground hover:text-white transition-colors text-sm mb-8">
          <ArrowLeft className="w-4 h-4" /> Back to Blog
        </Link>

        {/* Meta */}
        <div className="flex flex-wrap items-center gap-3 mb-6">
          <span className={`text-xs font-semibold px-3 py-1 rounded-full border ${categoryColors[post.category]}`}>
            {post.category}
          </span>
          <span className="text-xs text-muted-foreground flex items-center gap-1">
            <Clock className="w-3 h-3" /> {post.readTime}
          </span>
          <span className="text-xs text-muted-foreground">{post.date}</span>
        </div>

        {/* Title */}
        <h1 className="text-3xl md:text-5xl font-display font-bold text-white mb-6 leading-tight">{post.title}</h1>

        {/* Author */}
        <div className="flex items-center gap-4 mb-8 pb-8 border-b border-white/10">
          <div className="w-11 h-11 rounded-full bg-gradient-to-br from-primary to-accent flex items-center justify-center text-background font-bold text-base flex-shrink-0">
            AG
          </div>
          <div>
            <p className="font-semibold text-white text-sm">{post.author}</p>
            <p className="text-muted-foreground text-xs">{post.authorRole}</p>
          </div>
        </div>

        {/* Article body */}
        <div
          className="prose-article text-gray-300 leading-relaxed space-y-5 text-base"
          dangerouslySetInnerHTML={{ __html: post.content
            .replace(/<h2>/g, '<h2 class="text-2xl font-display font-bold text-white mt-10 mb-4">')
            .replace(/<ul>/g, '<ul class="space-y-3 my-4 list-none pl-0">')
            .replace(/<li>/g, '<li class="flex gap-3 text-gray-300"><span class="text-primary mt-1 flex-shrink-0">•</span><span>')
            .replace(/<\/li>/g, '</span></li>')
            .replace(/<strong>/g, '<strong class="text-white font-semibold">')
            .replace(/<em>/g, '<em class="text-muted-foreground italic">')
            .replace(/<p>/g, '<p class="text-gray-300 leading-relaxed">')
          }}
        />

        {/* Tags */}
        <div className="flex flex-wrap gap-2 mt-10 mb-8">
          {post.tags.map(tag => (
            <span key={tag} className="flex items-center gap-1 text-xs text-muted-foreground border border-white/10 rounded-full px-3 py-1">
              <Tag className="w-2.5 h-2.5" /> {tag}
            </span>
          ))}
        </div>

        {/* LIKE / SHARE BAR */}
        <div className="flex items-center justify-between py-6 border-y border-white/10 mb-12">
          <button
            onClick={handleLike}
            className={`flex items-center gap-2 px-5 py-2.5 rounded-full border font-semibold text-sm transition-all ${liked ? "border-primary bg-primary/10 text-primary" : "border-white/20 text-muted-foreground hover:border-white/40 hover:text-white"}`}
          >
            <ThumbsUp className={`w-4 h-4 ${liked ? "fill-primary" : ""}`} />
            {likes} {likes === 1 ? "Like" : "Likes"}
          </button>

          <div className="relative flex items-center gap-2">
            <button
              onClick={() => setShareOpen(!shareOpen)}
              className="flex items-center gap-2 px-5 py-2.5 rounded-full border border-white/20 text-muted-foreground hover:border-white/40 hover:text-white font-semibold text-sm transition-all"
            >
              <Share2 className="w-4 h-4" /> Share
            </button>

            {shareOpen && (
              <div className="absolute right-0 top-12 bg-card border border-white/15 rounded-xl p-3 shadow-2xl z-50 flex flex-col gap-1 min-w-[200px]">
                <a
                  href={`https://twitter.com/intent/tweet?text=${encodeURIComponent(post.title)}&url=${encodeURIComponent(window.location.href)}`}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/5 text-sm text-gray-300 hover:text-white transition-colors"
                >
                  <Twitter className="w-4 h-4 text-sky-400" /> Share on X / Twitter
                </a>
                <a
                  href={`https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(window.location.href)}`}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/5 text-sm text-gray-300 hover:text-white transition-colors"
                >
                  <Linkedin className="w-4 h-4 text-blue-400" /> Share on LinkedIn
                </a>
                <button
                  onClick={handleCopyLink}
                  className="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-white/5 text-sm text-gray-300 hover:text-white transition-colors w-full text-left"
                >
                  {copied ? <Check className="w-4 h-4 text-primary" /> : <Link2 className="w-4 h-4" />}
                  {copied ? "Link Copied!" : "Copy Link"}
                </button>
              </div>
            )}
          </div>
        </div>

        {/* COMMENTS */}
        <div className="mb-16">
          <h2 className="text-2xl font-display font-bold text-white mb-8 flex items-center gap-2">
            <MessageCircle className="w-6 h-6 text-primary" />
            Comments <span className="text-muted-foreground font-normal text-lg ml-1">({comments.length})</span>
          </h2>

          {/* Comment form */}
          <form onSubmit={handleCommentSubmit} className="bg-card border border-white/10 rounded-2xl p-6 mb-8">
            <h3 className="font-semibold text-white mb-4">Leave a Comment</h3>
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
              <div>
                <label className="text-xs text-muted-foreground font-medium block mb-1.5">Your Name *</label>
                <input
                  type="text"
                  required
                  value={commentForm.name}
                  onChange={e => setCommentForm({ ...commentForm, name: e.target.value })}
                  placeholder="John Doe"
                  className="w-full bg-background border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder:text-gray-600 focus:border-primary outline-none transition-colors"
                />
              </div>
              <div>
                <label className="text-xs text-muted-foreground font-medium block mb-1.5">Email (optional)</label>
                <input
                  type="email"
                  value={commentForm.email}
                  onChange={e => setCommentForm({ ...commentForm, email: e.target.value })}
                  placeholder="you@example.com"
                  className="w-full bg-background border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder:text-gray-600 focus:border-primary outline-none transition-colors"
                />
              </div>
            </div>
            <div className="mb-4">
              <label className="text-xs text-muted-foreground font-medium block mb-1.5">Your Comment *</label>
              <textarea
                required
                rows={4}
                value={commentForm.text}
                onChange={e => setCommentForm({ ...commentForm, text: e.target.value })}
                placeholder="Share your thoughts on this article..."
                className="w-full bg-background border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder:text-gray-600 focus:border-primary outline-none transition-colors resize-none"
              />
            </div>
            <Button type="submit" className="flex items-center gap-2">
              <Send className="w-4 h-4" /> Post Comment
            </Button>
          </form>

          {/* Comment list */}
          <div className="space-y-5">
            {comments.length === 0 && (
              <p className="text-muted-foreground text-center py-8">Be the first to comment on this article.</p>
            )}
            {comments.map(comment => (
              <CommentCard key={comment.id} comment={comment} />
            ))}
          </div>
        </div>

        {/* RELATED ARTICLES */}
        <div className="border-t border-white/10 pt-12">
          <h2 className="text-2xl font-display font-bold text-white mb-6">More From Agrillion Global</h2>
          <div className="grid sm:grid-cols-3 gap-6">
            {related.map(p => (
              <Link key={p.slug} href={`/blog/${p.slug}`}>
                <div className="group cursor-pointer">
                  <div className="h-36 rounded-xl overflow-hidden mb-3">
                    <img src={p.image} alt={p.title} className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                  </div>
                  <span className={`text-xs font-semibold px-2 py-0.5 rounded-full border ${categoryColors[p.category]}`}>{p.category}</span>
                  <h3 className="text-sm font-semibold text-white mt-2 leading-snug group-hover:text-primary transition-colors line-clamp-2">{p.title}</h3>
                </div>
              </Link>
            ))}
          </div>
        </div>
      </div>
    </PublicLayout>
  );
}

function CommentCard({ comment }: { comment: Comment }) {
  const [likes, setLikes] = useState(comment.likes);
  const [liked, setLiked] = useState(false);
  return (
    <div className="bg-card border border-white/8 rounded-xl p-5">
      <div className="flex items-start gap-4">
        <div className="w-10 h-10 rounded-full bg-gradient-to-br from-primary/40 to-accent/40 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
          {comment.name.charAt(0).toUpperCase()}
        </div>
        <div className="flex-1 min-w-0">
          <div className="flex items-center gap-2 mb-2 flex-wrap">
            <span className="font-semibold text-white text-sm">{comment.name}</span>
            <span className="text-xs text-muted-foreground">{comment.date}</span>
          </div>
          <p className="text-gray-300 text-sm leading-relaxed">{comment.text}</p>
          <button
            onClick={() => { setLiked(!liked); setLikes(l => liked ? l - 1 : l + 1); }}
            className={`mt-3 flex items-center gap-1.5 text-xs font-medium transition-colors ${liked ? "text-primary" : "text-muted-foreground hover:text-white"}`}
          >
            <ThumbsUp className={`w-3.5 h-3.5 ${liked ? "fill-primary" : ""}`} /> {likes}
          </button>
        </div>
      </div>
    </div>
  );
}
