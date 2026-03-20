import { Router } from "express";
import { db } from "@workspace/db";
import { rfqsTable, usersTable } from "@workspace/db/schema";
import { eq } from "drizzle-orm";
import { requireAuth, requireAdmin, type AuthRequest } from "../lib/auth.js";

const router = Router();

router.get("/", requireAuth, async (req: AuthRequest, res) => {
  try {
    const rows = await db
      .select({
        id: rfqsTable.id,
        userId: rfqsTable.userId,
        userName: usersTable.name,
        product: rfqsTable.product,
        quantity: rfqsTable.quantity,
        destination: rfqsTable.destination,
        budget: rfqsTable.budget,
        status: rfqsTable.status,
        notes: rfqsTable.notes,
        createdAt: rfqsTable.createdAt,
      })
      .from(rfqsTable)
      .leftJoin(usersTable, eq(rfqsTable.userId, usersTable.id));

    const filtered = req.user!.role === "admin" ? rows : rows.filter(r => r.userId === req.user!.id);
    res.json(filtered);
  } catch (err) {
    req.log.error(err, "List RFQs error");
    res.status(500).json({ error: "Internal server error" });
  }
});

router.post("/", requireAuth, async (req: AuthRequest, res) => {
  try {
    const { product, quantity, destination, budget } = req.body;
    if (!product || !quantity || !destination || !budget) {
      res.status(400).json({ error: "All fields required" });
      return;
    }
    const [rfq] = await db.insert(rfqsTable).values({
      userId: req.user!.id,
      product, quantity, destination, budget,
    }).returning();
    res.status(201).json({ ...rfq, userName: null });
  } catch (err) {
    req.log.error(err, "Create RFQ error");
    res.status(500).json({ error: "Internal server error" });
  }
});

router.put("/:id/status", requireAdmin, async (req, res) => {
  try {
    const id = parseInt(req.params.id);
    const { status, notes } = req.body;
    if (!status) {
      res.status(400).json({ error: "Status required" });
      return;
    }
    const updates: Record<string, unknown> = { status };
    if (notes !== undefined) updates.notes = notes;
    const [updated] = await db.update(rfqsTable).set(updates).where(eq(rfqsTable.id, id)).returning();
    if (!updated) {
      res.status(404).json({ error: "RFQ not found" });
      return;
    }
    res.json({ ...updated, userName: null });
  } catch (err) {
    req.log.error(err, "Update RFQ status error");
    res.status(500).json({ error: "Internal server error" });
  }
});

export default router;
