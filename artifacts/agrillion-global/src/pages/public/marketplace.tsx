import { PublicLayout } from "@/components/layout/public-layout";
import { Button, Card, CardContent, Badge, Dialog, DialogHeader, DialogTitle, Input, Label } from "@/components/ui/core";
import { useListCommodities, useCreateRfq } from "@workspace/api-client-react";
import { MapPin, DollarSign, Package } from "lucide-react";
import { useAuth } from "@/contexts/auth-context";
import { useLocation } from "wouter";
import { useState } from "react";
import { useToast } from "@/hooks/use-toast";

// Stock images mapped by commodity name hints
const stockImages: Record<string, string> = {
  'cocoa': 'https://images.unsplash.com/photo-1614082242765-7c98ca0f3df3?auto=format&fit=crop&q=80',
  'cashew': 'https://images.unsplash.com/photo-1598215682855-46747201c137?auto=format&fit=crop&q=80',
  'sesame': 'https://images.unsplash.com/photo-1606757523956-62b87e2213e4?auto=format&fit=crop&q=80',
  'ginger': 'https://images.unsplash.com/photo-1599940778173-e28ac29b79b8?auto=format&fit=crop&q=80',
  'palm': 'https://images.unsplash.com/photo-1620706857370-e1b9770e8bb1?auto=format&fit=crop&q=80',
  'black pepper': 'https://images.unsplash.com/photo-1599909631544-1ea58a9e0c76?auto=format&fit=crop&q=80',
  'pepper': 'https://images.unsplash.com/photo-1599909631544-1ea58a9e0c76?auto=format&fit=crop&q=80',
  'chili': 'https://images.unsplash.com/photo-1601648764658-cf37e8c89b70?auto=format&fit=crop&q=80',
  'red pepper': 'https://images.unsplash.com/photo-1601648764658-cf37e8c89b70?auto=format&fit=crop&q=80',
  'turmeric': 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&q=80',
  'cinnamon': 'https://images.unsplash.com/photo-1543218024-57a70143c369?auto=format&fit=crop&q=80',
  'cassia': 'https://images.unsplash.com/photo-1543218024-57a70143c369?auto=format&fit=crop&q=80',
  'cardamom': 'https://images.unsplash.com/photo-1638440163297-a1e10e80e2c3?auto=format&fit=crop&q=80',
  'cumin': 'https://images.unsplash.com/photo-1585412730-4bda7d9b0e41?auto=format&fit=crop&q=80',
  'saffron': 'https://images.unsplash.com/photo-1593640408182-31c228b007a3?auto=format&fit=crop&q=80',
  'vanilla': 'https://images.unsplash.com/photo-1578622850278-e2da9e3c90b6?auto=format&fit=crop&q=80',
  'default': 'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&q=80'
};

function getImageUrl(name: string, overrideUrl?: string) {
  if (overrideUrl && overrideUrl.length > 5) return overrideUrl;
  const key = Object.keys(stockImages).find(k => name.toLowerCase().includes(k));
  return stockImages[key || 'default'];
}

export default function Marketplace() {
  const { data: commodities, isLoading } = useListCommodities();
  const { user } = useAuth();
  const [_, setLocation] = useLocation();
  const { toast } = useToast();
  
  const [selectedProduct, setSelectedProduct] = useState<string>('');
  const [rfqModalOpen, setRfqModalOpen] = useState(false);
  const [rfqForm, setRfqForm] = useState({ quantity: '', destination: '', budget: '' });

  const { mutate: submitRfq, isPending } = useCreateRfq();

  const handleRequestQuote = (productName: string) => {
    if (!user) {
      setLocation('/login');
      return;
    }
    if (user.role !== 'buyer' && user.role !== 'admin') {
      toast({ title: "Access Denied", description: "Only buyers can request quotes.", variant: "destructive" });
      return;
    }
    setSelectedProduct(productName);
    setRfqModalOpen(true);
  };

  const handleRfqSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    submitRfq({ data: { product: selectedProduct, ...rfqForm } }, {
      onSuccess: () => {
        toast({ title: "RFQ Submitted", description: "We will review your request shortly." });
        setRfqModalOpen(false);
        setRfqForm({ quantity: '', destination: '', budget: '' });
      }
    });
  };

  const activeCommodities = commodities?.filter(c => c.status === 'active') || [];

  return (
    <PublicLayout>
      <div className="bg-card border-b border-white/5 pt-32 pb-16">
        <div className="container mx-auto px-4 text-center">
          <h1 className="text-4xl md:text-5xl font-display font-bold mb-4">Global <span className="text-accent">Marketplace</span></h1>
          <p className="text-muted-foreground max-w-2xl mx-auto text-lg">
            Browse our curated selection of premium agricultural commodities sourced directly from verified suppliers.
          </p>
        </div>
      </div>

      <div className="container mx-auto px-4 py-16">
        {isLoading ? (
          <div className="flex justify-center py-20"><div className="animate-spin w-8 h-8 border-4 border-primary border-t-transparent rounded-full"></div></div>
        ) : activeCommodities.length === 0 ? (
          <div className="text-center py-20 text-muted-foreground">
            <Package className="w-16 h-16 mx-auto mb-4 opacity-20" />
            <p>No commodities currently available.</p>
          </div>
        ) : (
          <div className="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            {activeCommodities.map((item) => (
              <Card key={item.id} className="group hover:-translate-y-1 transition-all duration-300">
                <div className="relative h-48 overflow-hidden bg-muted">
                  <img 
                    src={getImageUrl(item.name, item.imageUrl)} 
                    alt={item.name}
                    className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                  />
                  <div className="absolute top-3 right-3">
                    <Badge variant="success">Verified</Badge>
                  </div>
                </div>
                <CardContent className="p-5">
                  <h3 className="text-lg font-bold mb-1 truncate">{item.name}</h3>
                  <p className="text-sm text-muted-foreground line-clamp-2 mb-4 h-10">
                    {item.description}
                  </p>
                  
                  <div className="space-y-2 mb-6">
                    <div className="flex items-center text-sm text-gray-300">
                      <DollarSign className="w-4 h-4 mr-2 text-accent" />
                      <span className="font-medium text-white">{item.pricePerTon}</span> / MT
                    </div>
                    <div className="flex items-center text-sm text-gray-300">
                      <Package className="w-4 h-4 mr-2 text-primary" />
                      {item.quantity} Available
                    </div>
                    <div className="flex items-center text-sm text-gray-300">
                      <MapPin className="w-4 h-4 mr-2 text-muted-foreground" />
                      <span className="truncate">{item.location}</span>
                    </div>
                  </div>

                  <Button 
                    className="w-full" 
                    variant="outline"
                    onClick={() => handleRequestQuote(item.name)}
                  >
                    Request Quote
                  </Button>
                </CardContent>
              </Card>
            ))}
          </div>
        )}
      </div>

      <Dialog open={rfqModalOpen} onOpenChange={setRfqModalOpen}>
        <DialogHeader>
          <DialogTitle>Request Quote: {selectedProduct}</DialogTitle>
        </DialogHeader>
        <form onSubmit={handleRfqSubmit} className="space-y-4">
          <div>
            <Label>Required Quantity (Metric Tons)</Label>
            <Input required value={rfqForm.quantity} onChange={e => setRfqForm({...rfqForm, quantity: e.target.value})} placeholder="e.g. 500 MT" />
          </div>
          <div>
            <Label>Destination Country/Port</Label>
            <Input required value={rfqForm.destination} onChange={e => setRfqForm({...rfqForm, destination: e.target.value})} placeholder="e.g. Port of Rotterdam, NL" />
          </div>
          <div>
            <Label>Target Budget (Total or Per MT)</Label>
            <Input required value={rfqForm.budget} onChange={e => setRfqForm({...rfqForm, budget: e.target.value})} placeholder="e.g. $2,500 / MT" />
          </div>
          <div className="flex justify-end pt-4">
            <Button type="submit" isLoading={isPending}>Submit RFQ</Button>
          </div>
        </form>
      </Dialog>

    </PublicLayout>
  );
}
