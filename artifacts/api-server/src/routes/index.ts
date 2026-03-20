import { Router, type IRouter } from "express";
import healthRouter from "./health.js";
import authRouter from "./auth.js";
import usersRouter from "./users.js";
import commoditiesRouter from "./commodities.js";
import rfqsRouter from "./rfqs.js";
import procurementRouter from "./procurement.js";
import contactsRouter from "./contacts.js";

const router: IRouter = Router();

router.use(healthRouter);
router.use("/auth", authRouter);
router.use("/users", usersRouter);
router.use("/commodities", commoditiesRouter);
router.use("/rfqs", rfqsRouter);
router.use("/procurement", procurementRouter);
router.use("/contacts", contactsRouter);

export default router;
