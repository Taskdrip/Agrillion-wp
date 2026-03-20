import { pgTable, serial, text, timestamp, integer } from "drizzle-orm/pg-core";
import { createInsertSchema } from "drizzle-zod";
import { z } from "zod/v4";
import { usersTable } from "./users";

export const commoditiesTable = pgTable("commodities", {
  id: serial("id").primaryKey(),
  name: text("name").notNull(),
  description: text("description").notNull(),
  pricePerTon: text("price_per_ton").notNull(),
  quantity: text("quantity").notNull(),
  location: text("location").notNull(),
  imageUrl: text("image_url"),
  status: text("status", { enum: ["active", "inactive", "pending"] }).notNull().default("pending"),
  supplierId: integer("supplier_id").references(() => usersTable.id),
  createdAt: timestamp("created_at").notNull().defaultNow(),
});

export const insertCommoditySchema = createInsertSchema(commoditiesTable).omit({ id: true, createdAt: true });
export type InsertCommodity = z.infer<typeof insertCommoditySchema>;
export type Commodity = typeof commoditiesTable.$inferSelect;
