#!/usr/bin/env bash
set -euo pipefail
BASE="${API_BASE:-http://localhost:8000}/api/v2"
TMP="$(mktemp -d)"
trap 'if [[ -n "${CREATED_ID:-}" ]]; then curl -sS -X DELETE "$BASE/commandes/$CREATED_ID" >/dev/null || true; fi; rm -rf "$TMP"' EXIT

curl -fsS "$BASE/commandes?page=1&limite=5" -o "$TMP/liste.json"
curl -fsS "$BASE/commandes/1" -o "$TMP/une.json"
curl -sS "$BASE/commandes/999999" -o "$TMP/404.json" -w '%{http_code}' > "$TMP/status"
[[ "$(cat "$TMP/status")" == 404 ]]
curl -sS "$BASE/commandes?statut=invalide" -o "$TMP/filtre.json" -w '%{http_code}' > "$TMP/status"
[[ "$(cat "$TMP/status")" == 400 ]]
curl -sS -X POST "$BASE/commandes" -H 'Content-Type: application/json' -d '{"client":"","montant":-1,"date_cmd":"bad"}' -o "$TMP/validation.json" -w '%{http_code}' > "$TMP/status"
[[ "$(cat "$TMP/status")" == 400 ]]
curl -fsS -X POST "$BASE/commandes" -H 'Content-Type: application/json' -d '{"client":"Test API v2","montant":200,"statut":"en_attente","date_cmd":"2026-12-15"}' -o "$TMP/created.json"
CREATED_ID="$(php -r '$d=json_decode(file_get_contents($argv[1]), true); echo (int)($d["data"]["id"] ?? 0);' "$TMP/created.json")"
[[ "$CREATED_ID" -gt 0 ]]
curl -fsS -X PUT "$BASE/commandes/$CREATED_ID" -H 'Content-Type: application/json' -d '{"client":"Test API v2 modifié","montant":225,"statut":"payee","date_cmd":"2026-12-16"}' -o "$TMP/updated.json"
curl -sS -X DELETE "$BASE/commandes/$CREATED_ID" -o "$TMP/deleted.json" -w '%{http_code}' > "$TMP/status"
[[ "$(cat "$TMP/status")" == 204 ]]
CREATED_ID=''
printf 'v2 OK\n'
