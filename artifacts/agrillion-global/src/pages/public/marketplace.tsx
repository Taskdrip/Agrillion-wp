import { PublicLayout } from "@/components/layout/public-layout";
import { Button, Card, CardContent, Badge, Dialog, DialogHeader, DialogTitle, Input, Label } from "@/components/ui/core";
import { useListCommodities, useCreateRfq } from "@workspace/api-client-react";
import { MapPin, DollarSign, Package } from "lucide-react";
import { useAuth } from "@/contexts/auth-context";
import { useLocation } from "wouter";
import { useState } from "react";
import { useToast } from "@/hooks/use-toast";

function getImageUrl(name: string, overrideUrl?: string) {
  if (overrideUrl && overrideUrl.length > 5) return overrideUrl;
  const base = import.meta.env.BASE_URL;
  const n = name.toLowerCase();
  if (n.includes('cocoa'))      return `${base}commodities/cocoa.jpg`;
  if (n.includes('cashew'))     return `${base}commodities/cashew.jpeg`;
  if (n.includes('sesame'))     return `${base}commodities/sesame.jpg`;
  if (n.includes('ginger'))     return `${base}commodities/ginger.jpeg`;
  if (n.includes('palm'))       return `${base}commodities/palm.jpeg`;
  if (n.includes('black pepper') || (n.includes('pepper') && !n.includes('chili') && !n.includes('red'))) return `${base}commodities/blackpepper.jpeg`;
  if (n.includes('chili') || n.includes('red pepper')) return `${base}commodities/chili.jpeg`;
  if (n.includes('turmeric'))   return `${base}commodities/turmeric.jpeg`;
  if (n.includes('cinnamon') || n.includes('cassia')) return 'https://images.unsplash.com/photo-1543218024-57a70143c369?auto=format&fit=crop&q=80';
  if (n.includes('cardamom'))   return `${base}commodities/cardamom.jpg`;
  if (n.includes('cumin'))      return `${base}commodities/cumin.jpeg`;
  if (n.includes('saffron'))    return `${base}commodities/saffron.jpeg`;
  if (n.includes('vanilla'))    return `${base}commodities/vanilla.jpeg`;
  return 'https://images.unsplash.com/photo-1586201375761-83865001e31c?auto=format&fit=crop&q=80';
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
