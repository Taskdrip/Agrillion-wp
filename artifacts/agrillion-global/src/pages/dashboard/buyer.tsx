import { DashboardLayout } from "@/components/layout/dashboard-layout";
import { Card, CardContent, CardTitle, Badge, Button, Table, TableHeader, TableRow, TableHead, TableBody, TableCell, Dialog, DialogHeader, DialogTitle, Input, Label, Textarea } from "@/components/ui/core";
import { useListRfqs, useListProcurement, useCreateProcurement } from "@workspace/api-client-react";
import { FileText, Package, Clock, Plus } from "lucide-react";
import { formatDate } from "@/lib/utils";
import { useState } from "react";
import { useQueryClient } from "@tanstack/react-query";
import { useToast } from "@/hooks/use-toast";
import { Link } from "wouter";

export default function BuyerDashboard() {
  const qc = useQueryClient();
  const { toast } = useToast();
  
  const { data: rfqs } = useListRfqs();
  const { data: procurements } = useListProcurement();
  const { mutate: createProcurement, isPending } = useCreateProcurement();

  const [procModal, setProcModal] = useState(false);
  const [form, setForm] = useState({ product: '', specifications: '', budget: '', deliveryCountry: '' });

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    createProcurement({ data: form }, {
      onSuccess: () => {
        qc.invalidateQueries({ queryKey: ["/api/procurement"] });
        setProcModal(false);
        setForm({ product: '', specifications: '', budget: '', deliveryCountry: '' });
        toast({ title: "Request submitted" });
      }
    });
  };

  return (
    <DashboardLayout>
      <div className="flex justify-between items-end mb-8">
        <div>
          <h1 className="text-3xl font-display font-bold">Buyer Dashboard</h1>
          <p className="text-muted-foreground">Track your quotes and sourcing requests.</p>
        </div>
        <div className="flex gap-3">
          <Link href="/marketplace">
            <Button variant="outline">Browse Market</Button>
          </Link>
          <Button onClick={() => setProcModal(true)}>
            <Plus className="w-4 h-4 mr-2" /> Custom Request
          </Button>
        </div>
      </div>

      <div className="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <Card>
          <CardContent className="p-6 flex items-center gap-4">
            <div className="p-3 bg-primary/10 rounded-lg text-primary"><FileText className="w-6 h-6" /></div>
            <div><p className="text-sm text-muted-foreground">Total RFQs</p><p className="text-2xl font-bold">{rfqs?.length || 0}</p></div>
          </CardContent>
        </Card>
        <Card>
          <CardContent className="p-6 flex items-center gap-4">
            <div className="p-3 bg-accent/10 rounded-lg text-accent"><Clock className="w-6 h-6" /></div>
            <div><p className="text-sm text-muted-foreground">Pending</p><p className="text-2xl font-bold">{rfqs?.filter(r=>r.status==='pending').length || 0}</p></div>
          </CardContent>
        </Card>
        <Card>
          <CardContent className="p-6 flex items-center gap-4">
            <div className="p-3 bg-blue-500/10 rounded-lg text-blue-500"><Package className="w-6 h-6" /></div>
            <div><p className="text-sm text-muted-foreground">Custom Requests</p><p className="text-2xl font-bold">{procurements?.length || 0}</p></div>
          </CardContent>
        </Card>
      </div>

      <div className="space-y-8">
        <Card>
          <div className="p-6 border-b border-white/5"><CardTitle>My RFQs (Marketplace)</CardTitle></div>
          <Table>
            <TableHeader><TableRow><TableHead>Product</TableHead><TableHead>Quantity</TableHead><TableHead>Budget</TableHead><TableHead>Status</TableHead><TableHead>Date</TableHead></TableRow></TableHeader>
            <TableBody>
              {rfqs?.length === 0 && <TableRow><TableCell colSpan={5} className="text-center py-8 text-muted-foreground">No RFQs submitted yet.</TableCell></TableRow>}
              {rfqs?.map(rfq => (
                <TableRow key={rfq.id}>
                  <TableCell className="font-medium">{rfq.product}</TableCell>
                  <TableCell>{rfq.quantity}</TableCell>
                  <TableCell>{rfq.budget}</TableCell>
                  <TableCell><Badge variant={rfq.status === 'pending' ? 'warning' : rfq.status === 'approved' ? 'success' : 'default'}>{rfq.status}</Badge></TableCell>
                  <TableCell className="text-muted-foreground">{formatDate(rfq.createdAt)}</TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </Card>

        <Card>
          <div className="p-6 border-b border-white/5"><CardTitle>Custom Procurement Requests</CardTitle></div>
          <Table>
            <TableHeader><TableRow><TableHead>Product</TableHead><TableHead>Destination</TableHead><TableHead>Budget</TableHead><TableHead>Status</TableHead><TableHead>Date</TableHead></TableRow></TableHeader>
            <TableBody>
               {procurements?.length === 0 && <TableRow><TableCell colSpan={5} className="text-center py-8 text-muted-foreground">No custom requests yet.</TableCell></TableRow>}
              {procurements?.map(p => (
                <TableRow key={p.id}>
                  <TableCell className="font-medium">{p.product}</TableCell>
                  <TableCell>{p.deliveryCountry}</TableCell>
                  <TableCell>{p.budget}</TableCell>
                  <TableCell><Badge variant={p.status === 'pending' ? 'warning' : p.status === 'approved' ? 'success' : 'default'}>{p.status}</Badge></TableCell>
                  <TableCell className="text-muted-foreground">{formatDate(p.createdAt)}</TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </Card>
      </div>

      <Dialog open={procModal} onOpenChange={setProcModal}>
        <DialogHeader><DialogTitle>New Procurement Request</DialogTitle></DialogHeader>
        <form onSubmit={handleSubmit} className="space-y-4">
          <div><Label>Product Name</Label><Input required value={form.product} onChange={e=>setForm({...form, product: e.target.value})} placeholder="e.g. Organic Soybeans"/></div>
          <div><Label>Specifications / Quality</Label><Textarea required value={form.specifications} onChange={e=>setForm({...form, specifications: e.target.value})} placeholder="Moisture < 8%, Purity 99%..."/></div>
          <div><Label>Target Budget</Label><Input required value={form.budget} onChange={e=>setForm({...form, budget: e.target.value})} placeholder="$1,200 / MT"/></div>
          <div><Label>Delivery Country</Label><Input required value={form.deliveryCountry} onChange={e=>setForm({...form, deliveryCountry: e.target.value})} placeholder="United Arab Emirates"/></div>
          <div className="pt-4 flex justify-end"><Button type="submit" isLoading={isPending}>Submit Request</Button></div>
        </form>
      </Dialog>
    </DashboardLayout>
  );
}
