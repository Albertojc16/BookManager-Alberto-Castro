INSERT INTO publicadores (nombre_pub)
SELECT 'Editorial Caribe'
WHERE NOT EXISTS (
    SELECT 1
    FROM publicadores
    WHERE nombre_pub = 'Editorial Caribe'
);