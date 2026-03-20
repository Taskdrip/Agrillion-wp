import { Router } from "express";
import { db } from "@workspace/db";
import { commoditiesTable, usersTable } from "@workspace/db/schema";
import { eq, asc } from "drizzle-orm";
import { requireAuth, requireAdmin, type AuthRequest } from "../lib/auth.js";

const router = Router();

router.get("/", async (req, res) => {
  try {
    const commodities = await db
      .select({
        id: commoditiesTable.id,
        name: commoditiesTable.name,
        description: commoditiesTable.description,
        pricePerTon: commoditiesTable.pricePerTon,
        quantity: commoditiesTable.quantity,
        location: commoditiesTable.location,
        imageUrl: commoditiesTable.imageUrl,
        status: commoditiesTable.status,
        supplierId: commoditiesTable.supplierId,
        supplierName: usersTable.name,
        createdAt: commoditiesTable.createdAt,
      })
      .from(commoditiesTable)
      .leftJoin(usersTable, eq(commoditiesTable.supplierId, usersTable.id))
      .orderBy(asc(commoditiesTable.name));
    res.json(commodities);
  } catch (err) {
    req.log.error(err, "List commodities error");
    res.status(500).json({ error: "Internal server error" });
  }
});

router.post("/", requireAuth, async (req: AuthRequest, res) => {
  try {
    const { name, description, pricePerTon, quantity, location, imageUrl } = req.body;
    if (!name || !description || !pricePerTon || !quantity || !location) {
      res.status(400).json({ error: "Required fields missing" });
      return;
    }
    const status = req.user!.role === "admin" ? "active" : "pending";
    const [commodity] = await db.insert(commoditiesTable).values({
      name, description, pricePerTon, quantity, location,
      imageUrl: imageUrl || null,
      supplierId: req.user!.id,
      status,
    }).returning();
    res.status(201).json({ ...commodity, supplierName: null });
  } catch (err) {
    req.log.error(err, "Create commodity error");
    res.status(500).json({ error: "Internal server error" });
  }
});

router.put("/:id", requireAuth, async (req: AuthRequest, res) => {
  try {
    const id = parseInt(req.params.id);
    const { name, description, pricePerTon, quantity, location, imageUrl, status } = req.body;
    const [existing] = await db.select().from(commoditiesTable).where(eq(commoditiesTable.id, id)).limit(1);
    if (!existing) {
      res.status(404).json({ error: "Commodity not found" });
      return;
    }
    if (req.user!.role !== "admin" && existing.supplierId !== req.user!.id) {
      res.status(403).json({ error: "Forbidden" });
      return;
    }
    const updates: Record<string, unknown> = {};
    if (name) updates.name = name;
    if (description) updates.description = description;
    if (pricePerTon) updates.pricePerTon = pricePerTon;
    if (quantity) updates.quantity = quantity;
    if (location) updates.location = location;
    if (imageUrl !== undefined) updates.imageUrl = imageUrl;
    if (status && req.user!.role === "admin") updates.status = status;
    const [updated] = await db.update(commoditiesTable).set(updates).where(eq(commoditiesTable.id, id)).returning();
    res.json({ ...updated, supplierName: null });
  } catch (err) {
    req.log.error(err, "Update commodity error");
    res.status(500).json({ error: "Internal server error" });
  }
});

router.delete("/:id", requireAdmin, async (req, res) => {
  try {
    const id = parseInt(req.params.id);
    await db.delete(commoditiesTable).where(eq(commoditiesTable.id, id));
    res.json({ success: true, message: "Commodity deleted" });
  } catch (err) {
    req.log.error(err, "Delete commodity error");
    res.status(500).json({ error: "Internal server error" });
  }
});

export default router;
