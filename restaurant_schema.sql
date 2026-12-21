-- =====================================================================
-- Restaurant Order System (QR Menu + Kitchen Display)
-- MySQL 8 schema  |  Engine: InnoDB  |  Charset: utf8mb4
-- Money columns: DECIMAL(12,2)
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- 1. TENANT
-- ---------------------------------------------------------------------
CREATE TABLE restaurants (
  id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name          VARCHAR(150) NOT NULL,
  logo_path     VARCHAR(255) NULL,
  currency      CHAR(3) NOT NULL DEFAULT 'BDT',
  is_active     TINYINT(1) NOT NULL DEFAULT 1,
  created_at    TIMESTAMP NULL,
  updated_at    TIMESTAMP NULL,
  deleted_at    TIMESTAMP NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE branches (
  id                       BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  restaurant_id            BIGINT UNSIGNED NOT NULL,
  name                     VARCHAR(150) NOT NULL,
  address                  VARCHAR(255) NULL,
  phone                    VARCHAR(30) NULL,
  vat_percent              DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  service_charge_percent   DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  is_active                TINYINT(1) NOT NULL DEFAULT 1,
  created_at               TIMESTAMP NULL,
  updated_at               TIMESTAMP NULL,
  deleted_at               TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY idx_branches_restaurant (restaurant_id),
  CONSTRAINT fk_branches_restaurant FOREIGN KEY (restaurant_id) REFERENCES restaurants (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 2. USERS
-- ---------------------------------------------------------------------
CREATE TABLE users (
  id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  restaurant_id   BIGINT UNSIGNED NOT NULL,
  branch_id       BIGINT UNSIGNED NULL COMMENT 'NULL for owner (all branches)',
  name            VARCHAR(120) NOT NULL,
  email           VARCHAR(190) NOT NULL,
  phone           VARCHAR(30) NULL,
  password        VARCHAR(255) NOT NULL,
  role            ENUM('owner','manager','waiter','kitchen','cashier') NOT NULL,
  is_active       TINYINT(1) NOT NULL DEFAULT 1,
  remember_token  VARCHAR(100) NULL,
  created_at      TIMESTAMP NULL,
  updated_at      TIMESTAMP NULL,
  deleted_at      TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email),
  KEY idx_users_branch_role (branch_id, role),
  CONSTRAINT fk_users_restaurant FOREIGN KEY (restaurant_id) REFERENCES restaurants (id),
  CONSTRAINT fk_users_branch FOREIGN KEY (branch_id) REFERENCES branches (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE customers (
  id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name            VARCHAR(120) NOT NULL,
  email           VARCHAR(190) NOT NULL,
  phone           VARCHAR(30) NULL,
  password        VARCHAR(255) NOT NULL,
  is_active       TINYINT(1) NOT NULL DEFAULT 1,
  remember_token  VARCHAR(100) NULL,
  created_at      TIMESTAMP NULL,
  updated_at      TIMESTAMP NULL,
  deleted_at      TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_customers_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE personal_access_tokens (
  id             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  tokenable_type VARCHAR(255) NOT NULL,
  tokenable_id   BIGINT UNSIGNED NOT NULL,
  name           VARCHAR(255) NOT NULL,
  token          VARCHAR(64) NOT NULL,
  abilities      TEXT NULL,
  last_used_at   TIMESTAMP NULL,
  expires_at     TIMESTAMP NULL,
  created_at     TIMESTAMP NULL,
  updated_at     TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_pat_token (token),
  KEY idx_pat_tokenable (tokenable_type, tokenable_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 3. KITCHEN STATIONS
-- ---------------------------------------------------------------------
CREATE TABLE stations (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  branch_id  BIGINT UNSIGNED NOT NULL,
  name       VARCHAR(80) NOT NULL COMMENT 'Grill, Drinks, Dessert ...',
  is_active  TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_stations_branch_name (branch_id, name),
  CONSTRAINT fk_stations_branch FOREIGN KEY (branch_id) REFERENCES branches (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4. TABLES AND SESSIONS
-- ---------------------------------------------------------------------
CREATE TABLE dining_tables (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  branch_id  BIGINT UNSIGNED NOT NULL,
  name       VARCHAR(50) NOT NULL,
  capacity   SMALLINT UNSIGNED NOT NULL DEFAULT 4,
  qr_token   CHAR(40) NOT NULL COMMENT 'Random token printed in the QR',
  status     ENUM('available','occupied','bill_requested','reserved') NOT NULL DEFAULT 'available',
  is_active  TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  deleted_at TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_tables_qr (qr_token),
  UNIQUE KEY uq_tables_branch_name (branch_id, name),
  CONSTRAINT fk_tables_branch FOREIGN KEY (branch_id) REFERENCES branches (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE table_sessions (
  id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  branch_id       BIGINT UNSIGNED NOT NULL,
  dining_table_id BIGINT UNSIGNED NOT NULL,
  session_token   CHAR(40) NOT NULL COMMENT 'Identifies guests at the table (no login)',
  guest_count     SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  status          ENUM('open','closed') NOT NULL DEFAULT 'open',
  opened_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  closed_at       TIMESTAMP NULL,
  created_at      TIMESTAMP NULL,
  updated_at      TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sessions_token (session_token),
  KEY idx_sessions_table_status (dining_table_id, status),
  KEY idx_sessions_branch_status (branch_id, status),
  CONSTRAINT fk_sessions_branch FOREIGN KEY (branch_id) REFERENCES branches (id),
  CONSTRAINT fk_sessions_table FOREIGN KEY (dining_table_id) REFERENCES dining_tables (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 5. MENU (restaurant-level; price/availability are branch-level)
-- ---------------------------------------------------------------------
CREATE TABLE categories (
  id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  restaurant_id BIGINT UNSIGNED NOT NULL,
  name_en       VARCHAR(120) NOT NULL,
  name_bn       VARCHAR(120) NULL,
  sort_order    INT NOT NULL DEFAULT 0,
  is_active     TINYINT(1) NOT NULL DEFAULT 1,
  created_at    TIMESTAMP NULL,
  updated_at    TIMESTAMP NULL,
  deleted_at    TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY idx_categories_restaurant (restaurant_id, sort_order),
  CONSTRAINT fk_categories_restaurant FOREIGN KEY (restaurant_id) REFERENCES restaurants (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE menu_items (
  id             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  restaurant_id  BIGINT UNSIGNED NOT NULL,
  category_id    BIGINT UNSIGNED NOT NULL,
  name_en        VARCHAR(150) NOT NULL,
  name_bn        VARCHAR(150) NULL,
  description_en TEXT NULL,
  description_bn TEXT NULL,
  image_path     VARCHAR(255) NULL,
  base_price     DECIMAL(12,2) NOT NULL,
  sort_order     INT NOT NULL DEFAULT 0,
  is_active      TINYINT(1) NOT NULL DEFAULT 1,
  created_at     TIMESTAMP NULL,
  updated_at     TIMESTAMP NULL,
  deleted_at     TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY idx_items_category (category_id, sort_order),
  KEY idx_items_restaurant (restaurant_id),
  FULLTEXT KEY ft_items_name (name_en, name_bn),
  CONSTRAINT fk_items_restaurant FOREIGN KEY (restaurant_id) REFERENCES restaurants (id),
  CONSTRAINT fk_items_category FOREIGN KEY (category_id) REFERENCES categories (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE item_variants (
  id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  menu_item_id BIGINT UNSIGNED NOT NULL,
  name         VARCHAR(80) NOT NULL COMMENT 'Small / Medium / Large',
  price        DECIMAL(12,2) NOT NULL,
  sort_order   INT NOT NULL DEFAULT 0,
  is_active    TINYINT(1) NOT NULL DEFAULT 1,
  created_at   TIMESTAMP NULL,
  updated_at   TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY idx_variants_item (menu_item_id),
  CONSTRAINT fk_variants_item FOREIGN KEY (menu_item_id) REFERENCES menu_items (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE addon_groups (
  id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  restaurant_id BIGINT UNSIGNED NOT NULL,
  name          VARCHAR(120) NOT NULL COMMENT 'e.g. Extras, Sauces',
  min_select    SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  max_select    SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  created_at    TIMESTAMP NULL,
  updated_at    TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY idx_addon_groups_restaurant (restaurant_id),
  CONSTRAINT fk_addon_groups_restaurant FOREIGN KEY (restaurant_id) REFERENCES restaurants (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE addons (
  id             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  addon_group_id BIGINT UNSIGNED NOT NULL,
  name           VARCHAR(120) NOT NULL,
  price          DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  is_active      TINYINT(1) NOT NULL DEFAULT 1,
  created_at     TIMESTAMP NULL,
  updated_at     TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY idx_addons_group (addon_group_id),
  CONSTRAINT fk_addons_group FOREIGN KEY (addon_group_id) REFERENCES addon_groups (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE menu_item_addon_groups (
  menu_item_id   BIGINT UNSIGNED NOT NULL,
  addon_group_id BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (menu_item_id, addon_group_id),
  CONSTRAINT fk_miag_item FOREIGN KEY (menu_item_id) REFERENCES menu_items (id) ON DELETE CASCADE,
  CONSTRAINT fk_miag_group FOREIGN KEY (addon_group_id) REFERENCES addon_groups (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE branch_menu_items (
  id             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  branch_id      BIGINT UNSIGNED NOT NULL,
  menu_item_id   BIGINT UNSIGNED NOT NULL,
  station_id     BIGINT UNSIGNED NULL COMMENT 'Which kitchen station cooks this item in this branch',
  price_override DECIMAL(12,2) NULL,
  is_available   TINYINT(1) NOT NULL DEFAULT 1,
  created_at     TIMESTAMP NULL,
  updated_at     TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_bmi_branch_item (branch_id, menu_item_id),
  KEY idx_bmi_station (station_id),
  CONSTRAINT fk_bmi_branch FOREIGN KEY (branch_id) REFERENCES branches (id),
  CONSTRAINT fk_bmi_item FOREIGN KEY (menu_item_id) REFERENCES menu_items (id),
  CONSTRAINT fk_bmi_station FOREIGN KEY (station_id) REFERENCES stations (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 6. COUPONS (needed by bills)
-- ---------------------------------------------------------------------
CREATE TABLE coupons (
  id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  restaurant_id BIGINT UNSIGNED NOT NULL,
  code          VARCHAR(40) NOT NULL,
  type          ENUM('percent','fixed') NOT NULL,
  value         DECIMAL(12,2) NOT NULL,
  min_amount    DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  max_discount  DECIMAL(12,2) NULL,
  starts_at     TIMESTAMP NULL,
  expires_at    TIMESTAMP NULL,
  usage_limit   INT UNSIGNED NULL,
  used_count    INT UNSIGNED NOT NULL DEFAULT 0,
  is_active     TINYINT(1) NOT NULL DEFAULT 1,
  created_at    TIMESTAMP NULL,
  updated_at    TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_coupons_code (restaurant_id, code),
  CONSTRAINT fk_coupons_restaurant FOREIGN KEY (restaurant_id) REFERENCES restaurants (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 7. ORDERS
-- ---------------------------------------------------------------------
CREATE TABLE orders (
  id               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  customer_id      BIGINT UNSIGNED NULL,
  guest_name       VARCHAR(120) NULL,
  guest_email      VARCHAR(190) NULL,
  guest_phone      VARCHAR(30) NULL,
  branch_id        BIGINT UNSIGNED NOT NULL,
  table_session_id BIGINT UNSIGNED NOT NULL,
  dining_table_id  BIGINT UNSIGNED NOT NULL,
  order_no         VARCHAR(30) NOT NULL COMMENT 'Human friendly, e.g. B1-20261209-0042',
  tracking_token   CHAR(40) NOT NULL COMMENT 'Customer channel: order.{token}',
  idempotency_key  CHAR(36) NOT NULL COMMENT 'UUID from frontend',
  source           ENUM('qr','waiter','cashier') NOT NULL DEFAULT 'qr',
  placed_by        BIGINT UNSIGNED NULL COMMENT 'Staff user for manual orders',
  status           ENUM('pending','accepted','preparing','ready','served','completed','cancelled')
                   NOT NULL DEFAULT 'pending',
  note             VARCHAR(500) NULL,
  subtotal         DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  cancel_reason    VARCHAR(255) NULL,
  cancelled_by     BIGINT UNSIGNED NULL,
  placed_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  accepted_at      TIMESTAMP NULL,
  preparing_at     TIMESTAMP NULL,
  ready_at         TIMESTAMP NULL,
  served_at        TIMESTAMP NULL,
  completed_at     TIMESTAMP NULL,
  cancelled_at     TIMESTAMP NULL,
  created_at       TIMESTAMP NULL,
  updated_at       TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_orders_order_no (branch_id, order_no),
  UNIQUE KEY uq_orders_tracking (tracking_token),
  UNIQUE KEY uq_orders_idempotency (table_session_id, idempotency_key),
  KEY idx_orders_kitchen (branch_id, status, placed_at),
  KEY idx_orders_report (branch_id, placed_at),
  KEY idx_orders_session (table_session_id),
  CONSTRAINT fk_orders_branch FOREIGN KEY (branch_id) REFERENCES branches (id),
  CONSTRAINT fk_orders_customer FOREIGN KEY (customer_id) REFERENCES customers (id) ON DELETE SET NULL,
  CONSTRAINT fk_orders_session FOREIGN KEY (table_session_id) REFERENCES table_sessions (id),
  CONSTRAINT fk_orders_table FOREIGN KEY (dining_table_id) REFERENCES dining_tables (id),
  CONSTRAINT fk_orders_placed_by FOREIGN KEY (placed_by) REFERENCES users (id) ON DELETE SET NULL,
  CONSTRAINT fk_orders_cancelled_by FOREIGN KEY (cancelled_by) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE order_items (
  id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id        BIGINT UNSIGNED NOT NULL,
  menu_item_id    BIGINT UNSIGNED NOT NULL,
  item_variant_id BIGINT UNSIGNED NULL,
  station_id      BIGINT UNSIGNED NULL,
  -- snapshot columns: later menu changes never alter old orders
  item_name       VARCHAR(150) NOT NULL,
  variant_name    VARCHAR(80) NULL,
  unit_price      DECIMAL(12,2) NOT NULL,
  qty             SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  addons_total    DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  line_total      DECIMAL(12,2) NOT NULL,
  note            VARCHAR(255) NULL,
  status          ENUM('pending','preparing','ready','served','cancelled') NOT NULL DEFAULT 'pending',
  created_at      TIMESTAMP NULL,
  updated_at      TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY idx_oi_order (order_id),
  KEY idx_oi_station_status (station_id, status),
  KEY idx_oi_menu_item (menu_item_id),
  CONSTRAINT fk_oi_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
  CONSTRAINT fk_oi_menu_item FOREIGN KEY (menu_item_id) REFERENCES menu_items (id),
  CONSTRAINT fk_oi_variant FOREIGN KEY (item_variant_id) REFERENCES item_variants (id) ON DELETE SET NULL,
  CONSTRAINT fk_oi_station FOREIGN KEY (station_id) REFERENCES stations (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE order_item_addons (
  id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_item_id BIGINT UNSIGNED NOT NULL,
  addon_id      BIGINT UNSIGNED NULL,
  addon_name    VARCHAR(120) NOT NULL,
  price         DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (id),
  KEY idx_oia_item (order_item_id),
  CONSTRAINT fk_oia_item FOREIGN KEY (order_item_id) REFERENCES order_items (id) ON DELETE CASCADE,
  CONSTRAINT fk_oia_addon FOREIGN KEY (addon_id) REFERENCES addons (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE order_status_logs (
  id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  order_id      BIGINT UNSIGNED NOT NULL,
  order_item_id BIGINT UNSIGNED NULL COMMENT 'NULL = order-level change',
  from_status   VARCHAR(20) NULL,
  to_status     VARCHAR(20) NOT NULL,
  changed_by    BIGINT UNSIGNED NULL COMMENT 'NULL = customer/system',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_osl_order (order_id, created_at),
  CONSTRAINT fk_osl_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
  CONSTRAINT fk_osl_item FOREIGN KEY (order_item_id) REFERENCES order_items (id) ON DELETE CASCADE,
  CONSTRAINT fk_osl_user FOREIGN KEY (changed_by) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 8. SERVICE REQUESTS
-- ---------------------------------------------------------------------
CREATE TABLE service_requests (
  id               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  branch_id        BIGINT UNSIGNED NOT NULL,
  table_session_id BIGINT UNSIGNED NOT NULL,
  dining_table_id  BIGINT UNSIGNED NOT NULL,
  type             ENUM('waiter','water','bill') NOT NULL,
  status           ENUM('pending','acknowledged','done') NOT NULL DEFAULT 'pending',
  handled_by       BIGINT UNSIGNED NULL,
  handled_at       TIMESTAMP NULL,
  created_at       TIMESTAMP NULL,
  updated_at       TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY idx_sr_branch_status (branch_id, status, created_at),
  CONSTRAINT fk_sr_branch FOREIGN KEY (branch_id) REFERENCES branches (id),
  CONSTRAINT fk_sr_session FOREIGN KEY (table_session_id) REFERENCES table_sessions (id),
  CONSTRAINT fk_sr_table FOREIGN KEY (dining_table_id) REFERENCES dining_tables (id),
  CONSTRAINT fk_sr_user FOREIGN KEY (handled_by) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 9. BILLING
-- ---------------------------------------------------------------------
CREATE TABLE bills (
  id                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  branch_id         BIGINT UNSIGNED NOT NULL,
  table_session_id  BIGINT UNSIGNED NOT NULL,
  bill_no           VARCHAR(30) NOT NULL,
  subtotal          DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  coupon_id         BIGINT UNSIGNED NULL,
  discount_amount   DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  vat_percent       DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  vat_amount        DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  service_percent   DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  service_amount    DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  grand_total       DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  paid_amount       DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  status            ENUM('unpaid','partially_paid','paid','void') NOT NULL DEFAULT 'unpaid',
  generated_by      BIGINT UNSIGNED NULL,
  paid_at           TIMESTAMP NULL,
  created_at        TIMESTAMP NULL,
  updated_at        TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_bills_no (branch_id, bill_no),
  KEY idx_bills_session (table_session_id),
  KEY idx_bills_branch_status (branch_id, status, created_at),
  CONSTRAINT fk_bills_branch FOREIGN KEY (branch_id) REFERENCES branches (id),
  CONSTRAINT fk_bills_session FOREIGN KEY (table_session_id) REFERENCES table_sessions (id),
  CONSTRAINT fk_bills_coupon FOREIGN KEY (coupon_id) REFERENCES coupons (id) ON DELETE SET NULL,
  CONSTRAINT fk_bills_user FOREIGN KEY (generated_by) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE bill_orders (
  bill_id  BIGINT UNSIGNED NOT NULL,
  order_id BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (bill_id, order_id),
  UNIQUE KEY uq_bill_orders_order (order_id),
  CONSTRAINT fk_bo_bill FOREIGN KEY (bill_id) REFERENCES bills (id) ON DELETE CASCADE,
  CONSTRAINT fk_bo_order FOREIGN KEY (order_id) REFERENCES orders (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE bill_splits (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  bill_id    BIGINT UNSIGNED NOT NULL,
  label      VARCHAR(60) NOT NULL COMMENT 'Person 1, Person 2 ...',
  split_type ENUM('equal','item') NOT NULL,
  amount     DECIMAL(12,2) NOT NULL,
  status     ENUM('unpaid','paid') NOT NULL DEFAULT 'unpaid',
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY idx_splits_bill (bill_id),
  CONSTRAINT fk_splits_bill FOREIGN KEY (bill_id) REFERENCES bills (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE bill_split_items (
  id             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  bill_split_id  BIGINT UNSIGNED NOT NULL,
  order_item_id  BIGINT UNSIGNED NOT NULL,
  amount         DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_bsi_item (order_item_id),
  KEY idx_bsi_split (bill_split_id),
  CONSTRAINT fk_bsi_split FOREIGN KEY (bill_split_id) REFERENCES bill_splits (id) ON DELETE CASCADE,
  CONSTRAINT fk_bsi_item FOREIGN KEY (order_item_id) REFERENCES order_items (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE payments (
  id             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  bill_id        BIGINT UNSIGNED NOT NULL,
  bill_split_id  BIGINT UNSIGNED NULL,
  method         ENUM('cash','card','bkash','nagad') NOT NULL,
  amount         DECIMAL(12,2) NOT NULL,
  transaction_ref VARCHAR(100) NULL,
  received_by    BIGINT UNSIGNED NULL,
  paid_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  created_at     TIMESTAMP NULL,
  updated_at     TIMESTAMP NULL,
  PRIMARY KEY (id),
  KEY idx_payments_bill (bill_id),
  KEY idx_payments_method_date (method, paid_at),
  CONSTRAINT fk_payments_bill FOREIGN KEY (bill_id) REFERENCES bills (id),
  CONSTRAINT fk_payments_split FOREIGN KEY (bill_split_id) REFERENCES bill_splits (id) ON DELETE SET NULL,
  CONSTRAINT fk_payments_user FOREIGN KEY (received_by) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 10. INVENTORY (Phase 2)
-- ---------------------------------------------------------------------
CREATE TABLE ingredients (
  id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  restaurant_id BIGINT UNSIGNED NOT NULL,
  name          VARCHAR(120) NOT NULL,
  unit          ENUM('g','kg','ml','l','pcs') NOT NULL DEFAULT 'g',
  is_active     TINYINT(1) NOT NULL DEFAULT 1,
  created_at    TIMESTAMP NULL,
  updated_at    TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_ingredients_name (restaurant_id, name),
  CONSTRAINT fk_ingredients_restaurant FOREIGN KEY (restaurant_id) REFERENCES restaurants (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE recipes (
  id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  menu_item_id    BIGINT UNSIGNED NOT NULL,
  item_variant_id BIGINT UNSIGNED NULL,
  ingredient_id   BIGINT UNSIGNED NOT NULL,
  quantity        DECIMAL(12,3) NOT NULL COMMENT 'Amount used per 1 qty sold',
  PRIMARY KEY (id),
  KEY idx_recipes_item (menu_item_id, item_variant_id),
  KEY idx_recipes_ingredient (ingredient_id),
  CONSTRAINT fk_recipes_item FOREIGN KEY (menu_item_id) REFERENCES menu_items (id) ON DELETE CASCADE,
  CONSTRAINT fk_recipes_variant FOREIGN KEY (item_variant_id) REFERENCES item_variants (id) ON DELETE CASCADE,
  CONSTRAINT fk_recipes_ingredient FOREIGN KEY (ingredient_id) REFERENCES ingredients (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE branch_stocks (
  id                  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  branch_id           BIGINT UNSIGNED NOT NULL,
  ingredient_id       BIGINT UNSIGNED NOT NULL,
  quantity            DECIMAL(14,3) NOT NULL DEFAULT 0.000,
  low_stock_threshold DECIMAL(14,3) NOT NULL DEFAULT 0.000,
  updated_at          TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_stock_branch_ingredient (branch_id, ingredient_id),
  CONSTRAINT fk_stock_branch FOREIGN KEY (branch_id) REFERENCES branches (id),
  CONSTRAINT fk_stock_ingredient FOREIGN KEY (ingredient_id) REFERENCES ingredients (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE stock_movements (
  id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  branch_id     BIGINT UNSIGNED NOT NULL,
  ingredient_id BIGINT UNSIGNED NOT NULL,
  type          ENUM('purchase','sale','wastage','adjustment') NOT NULL,
  quantity      DECIMAL(14,3) NOT NULL COMMENT 'Signed: negative = stock out',
  order_item_id BIGINT UNSIGNED NULL,
  user_id       BIGINT UNSIGNED NULL,
  note          VARCHAR(255) NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_sm_branch_ing (branch_id, ingredient_id, created_at),
  CONSTRAINT fk_sm_branch FOREIGN KEY (branch_id) REFERENCES branches (id),
  CONSTRAINT fk_sm_ingredient FOREIGN KEY (ingredient_id) REFERENCES ingredients (id),
  CONSTRAINT fk_sm_order_item FOREIGN KEY (order_item_id) REFERENCES order_items (id) ON DELETE SET NULL,
  CONSTRAINT fk_sm_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 11. SYSTEM
-- ---------------------------------------------------------------------
CREATE TABLE audit_logs (
  id             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  branch_id      BIGINT UNSIGNED NULL,
  user_id        BIGINT UNSIGNED NULL,
  action         VARCHAR(60) NOT NULL COMMENT 'price_changed, order_cancelled, discount_applied ...',
  auditable_type VARCHAR(120) NOT NULL,
  auditable_id   BIGINT UNSIGNED NOT NULL,
  old_values     JSON NULL,
  new_values     JSON NULL,
  ip_address     VARCHAR(45) NULL,
  created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_audit_target (auditable_type, auditable_id),
  KEY idx_audit_branch_date (branch_id, created_at),
  KEY idx_audit_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE daily_sales_summaries (
  id               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  branch_id        BIGINT UNSIGNED NOT NULL,
  summary_date     DATE NOT NULL,
  total_orders     INT UNSIGNED NOT NULL DEFAULT 0,
  cancelled_orders INT UNSIGNED NOT NULL DEFAULT 0,
  gross_sales      DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  discount_total   DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  vat_total        DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  service_total    DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  net_sales        DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  avg_prep_seconds INT UNSIGNED NULL,
  created_at       TIMESTAMP NULL,
  updated_at       TIMESTAMP NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_dss_branch_date (branch_id, summary_date),
  CONSTRAINT fk_dss_branch FOREIGN KEY (branch_id) REFERENCES branches (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
