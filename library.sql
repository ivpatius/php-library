BEGIN IMMEDIATE;

CREATE TABLE IF NOT EXISTS readers (
    id INTEGER PRIMARY KEY,
    first_name TEXT NOT NULL,
    last_name TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS books (
    id INTEGER PRIMARY KEY,
    title TEXT NOT NULL,
    year INTEGER NOT NULL,
    reader_id INTEGER REFERENCES readers(id),
    borrowed_at TEXT,
    CHECK ((reader_id IS NULL) = (borrowed_at IS NULL))
);

-- Читатели — персонажи «Ревизора». Даты выдачи учебные.
INSERT INTO readers (id, first_name, last_name) VALUES
    (1, 'Иван', 'Хлестаков'),
    (2, 'Пётр', 'Бобчинский'),
    (3, 'Лука', 'Хлопов'),
    (4, 'Артемий', 'Земляника'),
    (5, 'Пётр', 'Добчинский')
ON CONFLICT(id) DO NOTHING;

INSERT INTO books (id, title, year, reader_id, borrowed_at) VALUES
    (1, 'Руслан и Людмила', 1820, 3, '2026-12-08'),
    (2, 'Капитанская дочка', 1836, NULL, NULL),
    (3, 'Мёртвые души', 1842, 1, '2026-12-10'),
    (4, 'Ревизор', 1836, NULL, NULL),
    (5, 'Миргород', 1835, 5, '2026-12-15'),
    (6, 'Тарас Бульба', 1835, NULL, NULL)
ON CONFLICT(id) DO NOTHING;

COMMIT;
