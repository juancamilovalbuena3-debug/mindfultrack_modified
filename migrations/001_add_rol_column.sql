-- 001_add_rol_column.sql
ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS rol VARCHAR(50) DEFAULT 'user';

-- create admin user (replace password hash if needed)
INSERT INTO usuarios (correo, contrasena, rol)
SELECT 'admin@example.com', '{HASH_REPLACE}', 'admin'
WHERE NOT EXISTS (SELECT 1 FROM usuarios WHERE correo='admin@example.com');
