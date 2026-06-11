# AGENTS.md — Assistant Dépenses

## Objectif du projet
Application permettant à un épicier de transformer le texte brut
d'un reçu fournisseur en données structurées grâce à l'IA.

## Stack technique
- Framework : Laravel 13
- Auth : Laravel Breeze (API)
- IA : laravel/ai + Groq (Structured Output)
- Queue : Laravel Jobs (ExtraireDepensesDuRecu)
- Tests : Pest PHP
- Debug : Laravel Debugbar

## Principes de développement
- Planifier avant coder (OpenSpec)
- Validation obligatoire avant toute logique (Form Requests)
- Traitement IA asynchrone obligatoire (Jobs + Queues)
- Structured Output strict (contrat JSON)
- Zéro N+1 (Eager Loading obligatoire)
- Tests sans appel réseau réel (Fake IA)

## Contrat JSON strict (Structured Output)
```json
{
  "articles": [
    {
      "libellé": "string",
      "quantité": "integer",
      "prix_unitaire": "number",
      "catégorie": "enum: alimentaire | boissons | hygiène | entretien | autre"
    }
  ],
  "total_estimé": "number",
  "devise": "string (ex: MAD)"
}