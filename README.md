# Rokezzz-task

Prosty REST API do zarządzania notatkami w formacie CSV.
To jest zadanie testowe dla firmy Rokezzz.

## Endpointy

- `GET /notes` - Pobrać wszystkie notatki
- `POST /notes` - Utworzyć notatkę z `{"text": "..."}`
- `DELETE /note/{id}` - Usunąć notatkę po ID

## Przykłady odpowiedzi

**GET /notes**
```json
[{"id": 1, "text": "Kup mleko", "date": "2026-04-03 14:00:00"}]
```

**POST /notes** (Status 201)
```json
{"id": 1, "text": "Kup mleko", "date": "2026-04-03 14:00:00"}
```

**Błędy**
- 400: Pusty tekst
- 404: Notatka nie znaleziona

## Testowanie

Użyj Postman lub ręcznie:
```bash
curl http://localhost:8000/notes
```

## Uruchomienie

```bash
php -S localhost:8000
```

## Pliki

- `index.php` - Serwer API
- `notes.csv` - Automatycznie generowany plik danych
- `.gitignore` - Ignoruje pliki tymczasowe
