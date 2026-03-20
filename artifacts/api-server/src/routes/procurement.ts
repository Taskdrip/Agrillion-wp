import { Router } from "express";
import { db } from "@workspace/db";
import { procurementTable, usersTable } from "@workspace/db/schema";
import { eq } from "drizzle-orm";
import { requireAuth, requireAdmin, type AuthRequest } from "../lib/auth.js";

const router = Router();

router.get("/", requireAuth, async (req: AuthRequest, res) => {
  try {
    const rows = await db
      .select({
        id: procurementTable.id,
        userId: procurementTable.userId,
        userName: usersTable.name,
        product: procurementTable.product,
        specifications: procurementTable.specifications,
        budget: procurementTable.budget,
        deliveryCountry: procurementTable.deliveryCountry,
        status: procurementTable.status,
        createdAt: procurementTable.createdAt,
      })
      .from(procurementTable)
      .leftJoin(usersTable, eq(procurementTable.userId, usersTable.id));

    const filtered = req.user!.role === "admin" ? rows : rows.filter(r => r.userId === req.user!.id);
    res.json(filtered);
  } catch (err) {
    req.log.error(err, "List procurement error");
    res.status(500).json({ error: "Internal server error" });
  }
});

router.post("/", requireAuth, async (req: AuthRequest, res) => {
  try {
    const { product, specifications, budget, deliveryCountry } = req.body;
    if (!product || !specifications || !budget || !deliveryCountry) {
      res.status(400).json({ error: "All fields required" });
      return;
    }
    const [proc] = await db.insert(procurementTable).values({
      userId: req.user!.id,
      product, specifications, budget, deliveryCountry,
    }).returning();
    res.status(201).json({ ...proc, userName: null });
  } catch (err) {
    req.log.error(err, "Create procurement error");
    res.status(500).json({ error: "Internal server error" });
  }
});

router.put("/:id/status", requireAdmin, async (req, res) => {
  try {
    const id = parseInt(req.params.id);
    const { status } = req.body;
    if (!status) {
      res.status(400).json({ error: "Status required" });
      return;
    }
    const [updated] = await db.update(procurementTable).set({ status }).where(eq(procurementTable.id, id)).returning();
    if (!updated) {
      res.status(404).json({ error: "Procurement request not found" });
      return;
    }
    res.json({ ...updated, userName: null });
  } catch (err) {
    req.log.error(err, "Update procurement status error");
    res.status(500).json({ error: "Internal server error" });
  }
});

export default router;
