import { DashboardLayout } from "@/components/layout/dashboard-layout";
import { Card, CardContent, CardTitle, Badge, Button, Table, TableHeader, TableRow, TableHead, TableBody, TableCell } from "@/components/ui/core";
import { useListUsers, useDeleteUser, useListRfqs, useUpdateRfqStatus, useListCommodities, useUpdateCommodity, useListContacts } from "@workspace/api-client-react";
import { Users, FileText, Sprout, MessageSquare, Trash2, CheckCircle, XCircle } from "lucide-react";
import { formatDate } from "@/lib/utils";
import { useQueryClient } from "@tanstack/react-query";
import { useToast } from "@/hooks/use-toast";

export default function AdminDashboard() {
  const qc = useQueryClient();
  const { toast } = useToast();
  
  const { data: users } = useListUsers();
  const { data: rfqs } = useListRfqs();
  const { data: commodities } = useListCommodities();
  const { data: contacts } = useListContacts();

  const { mutate: delUser } = useDeleteUser();
  const { mutate: updateRfq } = useUpdateRfqStatus();
  const { mutate: updateCommodity } = useUpdateCommodity();

  const handleDeleteUser = (id: number) => {
    if(confirm("Delete this user?")) {
      delUser({ id }, {
        onSuccess: () => {
          qc.invalidateQueries({ queryKey: ["/api/users"] });
          toast({ title: "User deleted" });
        }
      });
    }
  };

  const handleRfqStatus = (id: number, status: any) => {
    updateRfq({ id, data: { status } }, {
      onSuccess: () => qc.invalidateQueries({ queryKey: ["/api/rfqs"] })
    });
  };

  const handleCommodityStatus = (id: number, status: any) => {
    updateCommodity({ id, data: { status } }, {
      onSuccess: () => qc.invalidateQueries({ queryKey: ["/api/commodities"] })
    });
  };

  const pendingRfqs = rfqs?.filter(r => r.status === 'pending').length || 0;
  const pendingComms = commodities?.filter(c => c.status === 'pending').length || 0;

  return (
    <DashboardLayout>
      <div className="mb-8">
        <h1 className="text-3xl font-display font-bold">Admin Overview</h1>
        <p className="text-muted-foreground">Manage platform activity and users.</p>
      </div>

      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <Card>
          <CardContent className="p-6 flex items-center gap-4">
            <div className="p-3 bg-primary/10 rounded-lg text-primary"><Users className="w-6 h-6" /></div>
            <div><p className="text-sm text-muted-foreground">Total Users</p><p className="text-2xl font-bold">{users?.length || 0}</p></div>
          </CardContent>
        </Card>
        <Card>
          <CardContent className="p-6 flex items-center gap-4">
            <div className="p-3 bg-accent/10 rounded-lg text-accent"><FileText className="w-6 h-6" /></div>
            <div><p className="text-sm text-muted-foreground">Pending RFQs</p><p className="text-2xl font-bold">{pendingRfqs}</p></div>
          </CardContent>
        </Card>
        <Card>
          <CardContent className="p-6 flex items-center gap-4">
            <div className="p-3 bg-blue-500/10 rounded-lg text-blue-500"><Sprout className="w-6 h-6" /></div>
            <div><p className="text-sm text-muted-foreground">Pending Listings</p><p className="text-2xl font-bold">{pendingComms}</p></div>
          </CardContent>
        </Card>
        <Card>
          <CardContent className="p-6 flex items-center gap-4">
            <div className="p-3 bg-purple-500/10 rounded-lg text-purple-500"><MessageSquare className="w-6 h-6" /></div>
            <div><p className="text-sm text-muted-foreground">Contact Leads</p><p className="text-2xl font-bold">{contacts?.length || 0}</p></div>
          </CardContent>
        </Card>
      </div>

      <div className="grid lg:grid-cols-2 gap-8 mb-8">
        {/* RFQs Section */}
        <Card>
          <div className="p-6 border-b border-white/5"><CardTitle>Recent RFQs</CardTitle></div>
          <Table>
            <TableHeader><TableRow><TableHead>Product</TableHead><TableHead>Buyer</TableHead><TableHead>Status</TableHead><TableHead>Action</TableHead></TableRow></TableHeader>
            <TableBody>
              {rfqs?.slice(0,5).map(rfq => (
                <TableRow key={rfq.id}>
                  <TableCell className="font-medium">{rfq.product}</TableCell>
                  <TableCell>{rfq.userName}</TableCell>
                  <TableCell><Badge variant={rfq.status === 'pending' ? 'warning' : rfq.status === 'approved' ? 'success' : 'default'}>{rfq.status}</Badge></TableCell>
                  <TableCell>
                    {rfq.status === 'pending' && (
                      <div className="flex gap-2">
                        <Button size="icon" variant="ghost" className="h-8 w-8 text-green-500" onClick={() => handleRfqStatus(rfq.id, 'approved')}><CheckCircle className="w-4 h-4"/></Button>
                        <Button size="icon" variant="ghost" className="h-8 w-8 text-red-500" onClick={() => handleRfqStatus(rfq.id, 'rejected')}><XCircle className="w-4 h-4"/></Button>
                      </div>
                    )}
                  </TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </Card>

        {/* Commodities Section */}
        <Card>
          <div className="p-6 border-b border-white/5"><CardTitle>Commodity Approvals</CardTitle></div>
          <Table>
            <TableHeader><TableRow><TableHead>Item</TableHead><TableHead>Supplier</TableHead><TableHead>Status</TableHead><TableHead>Action</TableHead></TableRow></TableHeader>
            <TableBody>
              {commodities?.slice(0,5).map(item => (
                <TableRow key={item.id}>
                  <TableCell className="font-medium">{item.name}</TableCell>
                  <TableCell>{item.supplierName}</TableCell>
                  <TableCell><Badge variant={item.status === 'active' ? 'success' : 'warning'}>{item.status}</Badge></TableCell>
                  <TableCell>
                    {item.status === 'pending' && (
                      <div className="flex gap-2">
                         <Button size="icon" variant="ghost" className="h-8 w-8 text-green-500" onClick={() => handleCommodityStatus(item.id, 'active')}><CheckCircle className="w-4 h-4"/></Button>
                      </div>
                    )}
                  </TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </Card>
      </div>

      {/* Users Section */}
      <Card>
        <div className="p-6 border-b border-white/5"><CardTitle>User Management</CardTitle></div>
        <Table>
          <TableHeader><TableRow><TableHead>Name</TableHead><TableHead>Email</TableHead><TableHead>Role</TableHead><TableHead>Joined</TableHead><TableHead></TableHead></TableRow></TableHeader>
          <TableBody>
            {users?.map(u => (
              <TableRow key={u.id}>
                <TableCell className="font-medium">{u.name}</TableCell>
                <TableCell>{u.email}</TableCell>
                <TableCell><Badge variant="outline">{u.role}</Badge></TableCell>
                <TableCell>{formatDate(u.createdAt)}</TableCell>
                <TableCell className="text-right">
                  {u.role !== 'admin' && (
                    <Button size="icon" variant="ghost" className="text-red-400 hover:text-red-300" onClick={() => handleDeleteUser(u.id)}>
                      <Trash2 className="w-4 h-4"/>
                    </Button>
                  )}
                </TableCell>
              </TableRow>
            ))}
          </TableBody>
        </Table>
      </Card>
    </DashboardLayout>
  );
}
