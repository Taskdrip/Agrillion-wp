import { DashboardLayout } from "@/components/layout/dashboard-layout";
import { Card, CardContent, CardTitle, Badge, Button, Table, TableHeader, TableRow, TableHead, TableBody, TableCell, Dialog, DialogHeader, DialogTitle, Input, Label, Textarea } from "@/components/ui/core";
import { useListCommodities, useCreateCommodity, useDeleteCommodity } from "@workspace/api-client-react";
import { Sprout, Clock, Plus, Trash2 } from "lucide-react";
import { formatDate } from "@/lib/utils";
import { useState } from "react";
import { useQueryClient } from "@tanstack/react-query";
import { useToast } from "@/hooks/use-toast";
import { useAuth } from "@/contexts/auth-context";

export default function SupplierDashboard() {
  const qc = useQueryClient();
  const { toast } = useToast();
  const { user } = useAuth();
  
  const { data: allCommodities } = useListCommodities();
  // Filter client side since backend API doesn't have a specific "my commodities" param based on the spec
  const myCommodities = allCommodities?.filter(c => c.supplierId === user?.id) || [];

  const { mutate: createListing, isPending } = useCreateCommodity();
  const { mutate: deleteListing } = useDeleteCommodity();

  const [modal, setModal] = useState(false);
  const [form, setForm] = useState({ name: '', description: '', pricePerTon: '', quantity: '', location: '' });

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    createListing({ data: form }, {
      onSuccess: () => {
        qc.invalidateQueries({ queryKey: ["/api/commodities"] });
        setModal(false);
        setForm({ name: '', description: '', pricePerTon: '', quantity: '', location: '' });
        toast({ title: "Listing created", description: "Waiting for admin approval." });
      }
    });
  };

  const handleDelete = (id: number) => {
    if(confirm("Delete this listing?")) {
      deleteListing({ id }, {
        onSuccess: () => qc.invalidateQueries({ queryKey: ["/api/commodities"] })
      });
    }
  };

  return (
    <DashboardLayout>
      <div className="flex justify-between items-end mb-8">
        <div>
          <h1 className="text-3xl font-display font-bold">Supplier Dashboard</h1>
          <p className="text-muted-foreground">Manage your product offerings.</p>
        </div>
        <Button onClick={() => setModal(true)}>
          <Plus className="w-4 h-4 mr-2" /> Add Listing
        </Button>
      </div>

      <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
        <Card>
          <CardContent className="p-6 flex items-center gap-4">
            <div className="p-3 bg-primary/10 rounded-lg text-primary"><Sprout className="w-6 h-6" /></div>
            <div><p className="text-sm text-muted-foreground">Active Listings</p><p className="text-2xl font-bold">{myCommodities.filter(c=>c.status==='active').length}</p></div>
          </CardContent>
        </Card>
        <Card>
          <CardContent className="p-6 flex items-center gap-4">
            <div className="p-3 bg-accent/10 rounded-lg text-accent"><Clock className="w-6 h-6" /></div>
            <div><p className="text-sm text-muted-foreground">Pending Approval</p><p className="text-2xl font-bold">{myCommodities.filter(c=>c.status==='pending').length}</p></div>
          </CardContent>
        </Card>
      </div>

      <Card>
        <div className="p-6 border-b border-white/5"><CardTitle>My Commodities</CardTitle></div>
        <Table>
          <TableHeader><TableRow><TableHead>Product</TableHead><TableHead>Price / MT</TableHead><TableHead>Quantity</TableHead><TableHead>Location</TableHead><TableHead>Status</TableHead><TableHead>Actions</TableHead></TableRow></TableHeader>
          <TableBody>
            {myCommodities.length === 0 && <TableRow><TableCell colSpan={6} className="text-center py-8 text-muted-foreground">No listings yet.</TableCell></TableRow>}
            {myCommodities.map(c => (
              <TableRow key={c.id}>
                <TableCell className="font-medium">{c.name}</TableCell>
                <TableCell>{c.pricePerTon}</TableCell>
                <TableCell>{c.quantity}</TableCell>
                <TableCell>{c.location}</TableCell>
                <TableCell><Badge variant={c.status === 'pending' ? 'warning' : c.status === 'active' ? 'success' : 'danger'}>{c.status}</Badge></TableCell>
                <TableCell>
                  <Button size="icon" variant="ghost" className="text-red-400 hover:text-red-300" onClick={() => handleDelete(c.id)}>
                    <Trash2 className="w-4 h-4"/>
                  </Button>
                </TableCell>
              </TableRow>
            ))}
          </TableBody>
        </Table>
      </Card>

      <Dialog open={modal} onOpenChange={setModal}>
        <DialogHeader><DialogTitle>Create New Listing</DialogTitle></DialogHeader>
        <form onSubmit={handleSubmit} className="space-y-4">
          <div><Label>Commodity Name</Label><Input required value={form.name} onChange={e=>setForm({...form, name: e.target.value})} placeholder="e.g. Raw Cashew Nuts"/></div>
          <div><Label>Description</Label><Textarea required value={form.description} onChange={e=>setForm({...form, description: e.target.value})} placeholder="Details about origin, quality, moisture..."/></div>
          <div className="grid grid-cols-2 gap-4">
            <div><Label>Price (Per MT)</Label><Input required value={form.pricePerTon} onChange={e=>setForm({...form, pricePerTon: e.target.value})} placeholder="$1,500"/></div>
            <div><Label>Available Quantity</Label><Input required value={form.quantity} onChange={e=>setForm({...form, quantity: e.target.value})} placeholder="200 MT"/></div>
          </div>
          <div><Label>Location / Origin</Label><Input required value={form.location} onChange={e=>setForm({...form, location: e.target.value})} placeholder="Lagos, Nigeria"/></div>
          <div className="pt-4 flex justify-end"><Button type="submit" isLoading={isPending}>Submit Listing</Button></div>
        </form>
      </Dialog>
    </DashboardLayout>
  );
}
