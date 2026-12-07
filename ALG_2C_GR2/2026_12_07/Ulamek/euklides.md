```mermaid
flowchart TD
    A[Rozpocznij: a, b] --> B{a = 0 lub b = 0?}
    B -- Tak --> C[Zakończ: wynik to nie-zero liczba]
    B -- Nie --> D[Oblicz resztę r = a mod b]
    D --> E[a = b]
    E --> F[b = r]
    F --> B
```