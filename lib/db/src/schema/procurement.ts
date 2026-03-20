import { pgTable, serial, text, timestamp, integer } from "drizzle-orm/pg-core";
import { createInsertSchema } from "drizzle-zod";
import { z } from "zod/v4";
import { usersTable } from "./users";

export const procurementTable = pgTable("procurement_requests", {
  id: serial("id").primaryKey(),
  userId: integer("user_id").notNull().references(() => usersTable.id),
  product: text("product").notNull(),
  specifications: text("specifications").notNull(),
  budget: text("budget").notNull(),
  deliveryCountry: text("delivery_country").notNull(),
  status: text("status", { enum: ["pending", "reviewed", "approved", "rejected"] }).notNull().default("pending"),
  createdAt: timestamp("created_at").notNull().defaultNow(),
});

export const insertProcurementSchema = createInsertSchema(procurementTable).omit({ id: true, createdAt: true });
export type InsertProcurement = z.infer<typeof insertProcurementSchema>;
export type Procurement = typeof procurementTable.$inferSelect;
