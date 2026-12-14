-- 001_create_schema.sql
-- Начальная схема учебного магазина v01.
-- Применяется одной транзакцией (PostgreSQL поддерживает транзакционный DDL).

-- ---------------------------------------------------------------------------
-- users
-- ---------------------------------------------------------------------------
CREATE TABLE users (
    id            SERIAL PRIMARY KEY,
    email         VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    name          VARCHAR(255) NOT NULL,
    role          VARCHAR(20)  NOT NULL DEFAULT 'customer',
    is_verified   BOOLEAN      NOT NULL DEFAULT FALSE,
    created_at    TIMESTAMPTZ  NOT NULL DEFAULT now(),
    CONSTRAINT users_role_check CHECK (role IN ('customer', 'employee'))
);

-- ---------------------------------------------------------------------------
-- products
-- ---------------------------------------------------------------------------
CREATE TABLE products (
    id          SERIAL PRIMARY KEY,
    name        VARCHAR(255)  NOT NULL,
    description TEXT          NOT NULL DEFAULT '',
    price       NUMERIC(10,2) NOT NULL CHECK (price >= 0),
    stock       INTEGER       NOT NULL DEFAULT 0 CHECK (stock >= 0),
    created_at  TIMESTAMPTZ   NOT NULL DEFAULT now(),
    updated_at  TIMESTAMPTZ   NOT NULL DEFAULT now()
);

-- ---------------------------------------------------------------------------
-- cart_items
-- ---------------------------------------------------------------------------
CREATE TABLE cart_items (
    id         SERIAL PRIMARY KEY,
    user_id    INTEGER NOT NULL REFERENCES users(id)    ON DELETE CASCADE,
    product_id INTEGER NOT NULL REFERENCES products(id) ON DELETE CASCADE,
    quantity   INTEGER NOT NULL CHECK (quantity > 0),
    UNIQUE (user_id, product_id)
);

-- ---------------------------------------------------------------------------
-- orders
-- user_id NOT NULL: в v01 оформление заказа требует логина.
-- Гостевой чекаут — материал для будущей версии.
-- ---------------------------------------------------------------------------
CREATE TABLE orders (
    id              SERIAL PRIMARY KEY,
    user_id         INTEGER       NOT NULL REFERENCES users(id) ON DELETE RESTRICT,
    customer_name   VARCHAR(255)  NOT NULL,
    phone           VARCHAR(50)   NOT NULL,
    address         TEXT          NOT NULL,
    delivery_method VARCHAR(20)   NOT NULL,
    payment_method  VARCHAR(20)   NOT NULL,
    total           NUMERIC(12,2) NOT NULL CHECK (total >= 0),
    status          VARCHAR(20)   NOT NULL DEFAULT 'created',
    created_at      TIMESTAMPTZ   NOT NULL DEFAULT now(),
    CONSTRAINT orders_delivery_check CHECK (delivery_method IN ('courier', 'pickup')),
    CONSTRAINT orders_payment_check  CHECK (payment_method  IN ('card', 'cash'))
);

CREATE INDEX idx_orders_user_id ON orders (user_id);

-- ---------------------------------------------------------------------------
-- order_items
-- price — цена на момент покупки, не ссылка на текущую цену товара.
-- ---------------------------------------------------------------------------
CREATE TABLE order_items (
    id         SERIAL PRIMARY KEY,
    order_id   INTEGER       NOT NULL REFERENCES orders(id)   ON DELETE CASCADE,
    product_id INTEGER       NOT NULL REFERENCES products(id) ON DELETE RESTRICT,
    quantity   INTEGER       NOT NULL CHECK (quantity > 0),
    price      NUMERIC(10,2) NOT NULL CHECK (price >= 0)
);

CREATE INDEX idx_order_items_order_id ON order_items (order_id);

-- ---------------------------------------------------------------------------
-- verification_codes
-- purpose в v01: 'registration'.
-- ---------------------------------------------------------------------------
CREATE TABLE verification_codes (
    id         SERIAL PRIMARY KEY,
    email      VARCHAR(255) NOT NULL,
    code       VARCHAR(10)  NOT NULL,
    purpose    VARCHAR(30)  NOT NULL,
    expires_at TIMESTAMPTZ  NOT NULL,
    used_at    TIMESTAMPTZ,
    created_at TIMESTAMPTZ  NOT NULL DEFAULT now()
);

CREATE INDEX idx_verification_codes_email_created
    ON verification_codes (email, created_at DESC);