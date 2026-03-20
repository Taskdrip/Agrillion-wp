import { Router } from "express";
import { db } from "@workspace/db";
import { contactsTable } from "@workspace/db/schema";
import { requireAdmin } from "../lib/auth.js";

const router = Router();

router.get("/", requireAdmin, async (req, res) => {
  try {
    const contacts = await db.select().from(contactsTable).orderBy(contactsTable.createdAt);
    res.json(contacts);
  } catch (err) {
    req.log.error(err, "List contacts error");
    res.status(500).json({ error: "Internal server error" });
  }
});

router.post("/", async (req, res) => {
  try {
    const { name, email, company, subject, message } = req.body;
    if (!name || !email || !message) {
      res.status(400).json({ error: "Name, email, and message are required" });
      return;
    }
    const [contact] = await db.insert(contactsTable).values({
      name, email,
      company: company || null,
      subject: subject || null,
      message,
    }).returning();
    res.status(201).json(contact);
  } catch (err) {
    req.log.error(err, "Create contact error");
    res.status(500).json({ error: "Internal server error" });
  }
});

export default router;
