-- Shared orders table for web pages and API v1/v2.
CREATE TABLE IF NOT EXISTS commandes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    client TEXT NOT NULL,
    montant INTEGER NOT NULL CHECK (montant >= 0),
    statut TEXT NOT NULL DEFAULT 'en_attente',
    date_cmd TEXT NOT NULL
);

INSERT INTO commandes (client, montant, statut, date_cmd)
SELECT 'Rakoto', 15000, 'en_attente', '2026-12-15'
WHERE NOT EXISTS (SELECT 1 FROM commandes);
