-- database/init.sql
-- Se ejecuta la primera vez que arranca Postgres en Docker

-- 1. Crea la BD solo si no existe
SELECT 'CREATE DATABASE tienda'
WHERE NOT EXISTS (SELECT FROM pg_database WHERE datname = 'tienda');

-- 2. Limpia por si existe algo de antes
DROP TABLE IF EXISTS "productos";
DROP SEQUENCE IF EXISTS productos_id_seq;
DROP TABLE IF EXISTS "user_roles";
DROP TABLE IF EXISTS "usuarios";
DROP SEQUENCE IF EXISTS usuarios_id_seq;
DROP TABLE IF EXISTS "categorias";

-- =========================
-- CATEGORÍAS (INSTRUMENTOS)
-- =========================
-- Se usa UUIDs
-- (puedes cambiarlos si quieres, pero así ya valen)

CREATE TABLE "public"."categorias"
(
    "is_deleted" boolean   DEFAULT false,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP NOT NULL,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP NOT NULL,
    "id"         uuid                                NOT NULL,
    "nombre"     character varying(255)              NOT NULL,
    CONSTRAINT "categorias_nombre_key" UNIQUE ("nombre"),
    CONSTRAINT "categorias_pkey" PRIMARY KEY ("id")
);

-- categorías típicas de una tienda de música
INSERT INTO "categorias" (is_deleted, created_at, updated_at, id, nombre) VALUES
(false, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, '11111111-1111-1111-1111-111111111111', 'GUITARRAS'),
(false, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, '22222222-2222-2222-2222-222222222222', 'BAJOS'),
(false, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, '33333333-3333-3333-3333-333333333333', 'BATERÍAS'),
(false, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, '44444444-4444-4444-4444-444444444444', 'TECLADOS'),
(false, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, '55555555-5555-5555-5555-555555555555', 'VIENTO'),
(false, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, '66666666-6666-6666-6666-666666666666', 'ACCESORIOS'),
(false, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, '77777777-7777-7777-7777-777777777777', 'SONIDO / PA');

-- =========================
-- PRODUCTOS
-- =========================

-- secuencia para id autoincremental
CREATE SEQUENCE productos_id_seq
    INCREMENT 1
    MINVALUE 1
    MAXVALUE 9223372036854775807
    START 8   -- porque vamos a meter 7 productos abajo
    CACHE 1;

CREATE TABLE "public"."productos"
(
    "is_deleted"   boolean          DEFAULT false,
    "precio"       double precision DEFAULT '0.0',
    "stock"        integer          DEFAULT '0',
    "created_at"   timestamp        DEFAULT CURRENT_TIMESTAMP           NOT NULL,
    "id"           bigint           DEFAULT nextval('productos_id_seq') NOT NULL,
    "updated_at"   timestamp        DEFAULT CURRENT_TIMESTAMP           NOT NULL,
    "categoria_id" uuid,
    "uuid"         uuid                                                 NOT NULL,
    "descripcion"  character varying(255),
    "imagen"       text             DEFAULT 'https://via.placeholder.com/150',
    "marca"        character varying(255),
    "modelo"       character varying(255),
    CONSTRAINT "productos_pkey" PRIMARY KEY ("id"),
    CONSTRAINT "productos_uuid_key" UNIQUE ("uuid")
);

-- productos de ejemplo (instrumentos)
INSERT INTO "productos" (is_deleted, precio, stock, created_at, id, updated_at, categoria_id, uuid,
                         descripcion, imagen, marca, modelo)
VALUES
(false, 699.00, 5,  CURRENT_TIMESTAMP, 1, CURRENT_TIMESTAMP,
 '11111111-1111-1111-1111-111111111111', 'a1a1a1a1-a1a1-a1a1-a1a1-a1a1a1a1a1a1',
 'Guitarra eléctrica de cuerpo sólido, 22 trastes, ideal rock.', 'https://via.placeholder.com/150',
 'Fender', 'Player Stratocaster'),
(false, 499.00, 3,  CURRENT_TIMESTAMP, 2, CURRENT_TIMESTAMP,
 '22222222-2222-2222-2222-222222222222', 'b2b2b2b2-b2b2-b2b2-b2b2-b2b2b2b2b2b2',
 'Bajo eléctrico 4 cuerdas, sonido versátil.', 'https://via.placeholder.com/150',
 'Yamaha', 'TRBX174'),
(false, 899.00, 2,  CURRENT_TIMESTAMP, 3, CURRENT_TIMESTAMP,
 '33333333-3333-3333-3333-333333333333', 'c3c3c3c3-c3c3-c3c3-c3c3-c3c3c3c3c3c3',
 'Batería acústica 5 piezas, ideal para estudio.', 'https://via.placeholder.com/150',
 'Pearl', 'Roadshow'),
(false, 649.00, 4,  CURRENT_TIMESTAMP, 4, CURRENT_TIMESTAMP,
 '44444444-4444-4444-4444-444444444444', 'd4d4d4d4-d4d4-d4d4-d4d4-d4d4d4d4d4d4',
 'Teclado digital 88 teclas contrapesadas.', 'https://via.placeholder.com/150',
 'Roland', 'FP-10'),
(false, 299.00, 10, CURRENT_TIMESTAMP, 5, CURRENT_TIMESTAMP,
 '55555555-5555-5555-5555-555555555555', 'e5e5e5e5-e5e5-e5e5-e5e5-e5e5e5e5e5e5',
 'Saxofón alto de estudiante con boquilla y estuche.', 'https://via.placeholder.com/150',
 'Yamaha', 'YAS-280'),
(false, 39.00, 30,  CURRENT_TIMESTAMP, 6, CURRENT_TIMESTAMP,
 '66666666-6666-6666-6666-666666666666', 'f6f6f6f6-f6f6-f6f6-f6f6-f6f6f6f6f6f6',
 'Juego de cuerdas para guitarra eléctrica 0.10-0.46.', 'https://via.placeholder.com/150',
 'Ernie Ball', 'Regular Slinky'),
(false, 429.00, 6,  CURRENT_TIMESTAMP, 7, CURRENT_TIMESTAMP,
 '77777777-7777-7777-7777-777777777777', 'g7g7g7g7-g7g7-g7g7-g7g7-g7g7g7g7g7g7',
 'Altavoz activo 12" para directo, 1000W.', 'https://via.placeholder.com/150',
 'JBL', 'EON 612');

-- relación producto -> categoría
ALTER TABLE ONLY "public"."productos"
    ADD CONSTRAINT "productos_categoria_fk" FOREIGN KEY (categoria_id)
        REFERENCES "public"."categorias" (id) NOT DEFERRABLE;


-- =========================
-- USUARIOS
-- =========================

CREATE SEQUENCE usuarios_id_seq
    INCREMENT 1
    MINVALUE 1
    MAXVALUE 9223372036854775807
    START 5
    CACHE 1;

CREATE TABLE "public"."usuarios"
(
    "is_deleted" boolean   DEFAULT false,
    "created_at" timestamp DEFAULT CURRENT_TIMESTAMP          NOT NULL,
    "id"         bigint    DEFAULT nextval('usuarios_id_seq') NOT NULL,
    "updated_at" timestamp DEFAULT CURRENT_TIMESTAMP          NOT NULL,
    "apellidos"  character varying(255)                       NOT NULL,
    "email"      character varying(255)                       NOT NULL,
    "nombre"     character varying(255)                       NOT NULL,
    "password"   character varying(255)                       NOT NULL,
    "username"   character varying(255)                       NOT NULL,
    CONSTRAINT "usuarios_email_key" UNIQUE ("email"),
    CONSTRAINT "usuarios_pkey" PRIMARY KEY ("id"),
    CONSTRAINT "usuarios_username_key" UNIQUE ("username")
);

-- admin / Admin1
-- user / User1
-- test / test1234

INSERT INTO "usuarios" (is_deleted, created_at, id, updated_at, apellidos, email, nombre, password, username)
VALUES
(false, CURRENT_TIMESTAMP, 1, CURRENT_TIMESTAMP, 'Admin Admin', 'admin@tienda-musica.net', 'Admin',
 '$2a$10$vPaqZvZkz6jhb7U7k/V/v.5vprfNdOnh4sxi/qpPRkYTzPmFlI9p2', 'admin'),
(false, CURRENT_TIMESTAMP, 2, CURRENT_TIMESTAMP, 'User User', 'user@tienda-musica.net', 'User',
 '$2a$12$RUq2ScW1Kiizu5K4gKoK4OTz80.DWaruhdyfi2lZCB.KeuXTBh0S.', 'user'),
(false, CURRENT_TIMESTAMP, 3, CURRENT_TIMESTAMP, 'Test Test', 'test@tienda-musica.net', 'Test',
 '$2a$10$Pd1yyq2NowcsDf4Cpf/ZXObYFkcycswqHAqBndE1wWJvYwRxlb.Pu', 'test'),
(false, CURRENT_TIMESTAMP, 4, CURRENT_TIMESTAMP, 'Cliente Música', 'cliente@tienda-musica.net', 'Cliente',
 '$2a$12$3Q4.UZbvBMBEvIwwjGEjae/zrIr6S50NusUlBcCNmBd2382eyU0bS', 'cliente');

-- =========================
-- ROLES
-- =========================

CREATE TABLE "public"."user_roles"
(
    "user_id" bigint NOT NULL,
    "roles"   character varying(255)
);

INSERT INTO "user_roles" (user_id, roles) VALUES
(1, 'ADMIN'),
(1, 'USER'),
(2, 'USER'),
(3, 'USER'),
(4, 'USER');

ALTER TABLE ONLY "public"."user_roles"
    ADD CONSTRAINT "user_roles_user_fk" FOREIGN KEY (user_id)
        REFERENCES "public"."usuarios" (id) NOT DEFERRABLE;
