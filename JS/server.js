import express from "express";
import db from "./db.js";
import path from "path";
import { fileURLToPath } from "url";

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const app = express();
const PORT = 3000;

// Servim fișierele statice (HTML, JS, imagini)
app.use(express.static(path.join(__dirname, "public")));

// Endpoint: toate rețetele
app.get("/api/retete", (req, res) => {
  db.query("SELECT * FROM retete", (err, results) => {
    if (err) throw err;
    res.json(results);
  });
});

// Endpoint: o rețetă după ID
app.get("/api/retete/:id", (req, res) => {
  db.query("SELECT * FROM retete WHERE id = ?", [req.params.id], (err, results) => {
    if (err) throw err;
    res.json(results[0]);
  });
});

app.listen(PORT, () => console.log(`🚀 Server pornit pe http://localhost:${PORT}`));
