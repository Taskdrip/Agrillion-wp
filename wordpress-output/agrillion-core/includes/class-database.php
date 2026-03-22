<?php
/**
 * Database setup — creates all Agrillion custom tables
 */
if ( ! defined( 'ABSPATH' ) ) exit;

class Agrillion_Database {

    public static function create_tables() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        // ── PRODUCTS / MARKETPLACE ──────────────────────────────
        $sql_products = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}agrillion_products (
            id            BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            user_id       BIGINT(20) UNSIGNED NOT NULL,
            name          VARCHAR(255) NOT NULL,
            category      VARCHAR(100) NOT NULL DEFAULT '',
            description   TEXT DEFAULT NULL,
            price         DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            currency      VARCHAR(10) NOT NULL DEFAULT 'USD',
            unit          VARCHAR(50) NOT NULL DEFAULT 'MT',
            quantity      DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            origin        VARCHAR(100) NOT NULL DEFAULT '',
            grade         VARCHAR(100) NOT NULL DEFAULT '',
            image_url     VARCHAR(500) DEFAULT NULL,
            status        ENUM('active','pending','rejected','inactive') NOT NULL DEFAULT 'pending',
            featured      TINYINT(1) NOT NULL DEFAULT 0,
            created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY user_id (user_id),
            KEY status (status),
            KEY category (category)
        ) $charset_collate;";
        dbDelta( $sql_products );

        // ── RFQ ─────────────────────────────────────────────────
        $sql_rfqs = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}agrillion_rfqs (
            id              BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            user_id         BIGINT(20) UNSIGNED DEFAULT NULL,
            product_name    VARCHAR(255) NOT NULL,
            quantity        VARCHAR(100) NOT NULL,
            unit            VARCHAR(50) NOT NULL DEFAULT 'MT',
            destination     VARCHAR(255) NOT NULL,
            budget          VARCHAR(100) DEFAULT NULL,
            currency        VARCHAR(10) NOT NULL DEFAULT 'USD',
            incoterm        VARCHAR(20) DEFAULT 'CIF',
            required_date   DATE DEFAULT NULL,
            notes           TEXT DEFAULT NULL,
            name            VARCHAR(255) NOT NULL,
            email           VARCHAR(255) NOT NULL,
            phone           VARCHAR(50) DEFAULT NULL,
            company         VARCHAR(255) DEFAULT NULL,
            country         VARCHAR(100) DEFAULT NULL,
            status          ENUM('new','reviewing','quoted','accepted','rejected','closed') NOT NULL DEFAULT 'new',
            admin_notes     TEXT DEFAULT NULL,
            created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY user_id (user_id),
            KEY status (status),
            KEY created_at (created_at)
        ) $charset_collate;";
        dbDelta( $sql_rfqs );

        // ── PROCUREMENT ─────────────────────────────────────────
        $sql_procurement = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}agrillion_procurement (
            id              BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            user_id         BIGINT(20) UNSIGNED DEFAULT NULL,
            title           VARCHAR(255) NOT NULL,
            commodity       VARCHAR(255) NOT NULL,
            quantity        VARCHAR(100) NOT NULL,
            unit            VARCHAR(50) NOT NULL DEFAULT 'MT',
            frequency       ENUM('one-time','monthly','quarterly','annual') NOT NULL DEFAULT 'one-time',
            budget_range    VARCHAR(100) DEFAULT NULL,
            specifications  TEXT DEFAULT NULL,
            delivery_port   VARCHAR(255) DEFAULT NULL,
            target_date     DATE DEFAULT NULL,
            name            VARCHAR(255) NOT NULL,
            email           VARCHAR(255) NOT NULL,
            phone           VARCHAR(50) DEFAULT NULL,
            company         VARCHAR(255) DEFAULT NULL,
            country         VARCHAR(100) DEFAULT NULL,
            status          ENUM('new','reviewing','shortlisted','awarded','closed') NOT NULL DEFAULT 'new',
            admin_notes     TEXT DEFAULT NULL,
            created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY user_id (user_id),
            KEY status (status)
        ) $charset_collate;";
        dbDelta( $sql_procurement );

        // ── CONTACTS ────────────────────────────────────────────
        $sql_contacts = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}agrillion_contacts (
            id          BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            name        VARCHAR(255) NOT NULL,
            email       VARCHAR(255) NOT NULL,
            phone       VARCHAR(50) DEFAULT NULL,
            company     VARCHAR(255) DEFAULT NULL,
            subject     VARCHAR(255) NOT NULL DEFAULT '',
            message     TEXT NOT NULL,
            source      VARCHAR(100) DEFAULT 'contact-form',
            status      ENUM('new','read','replied','archived') NOT NULL DEFAULT 'new',
            created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY status (status),
            KEY email (email)
        ) $charset_collate;";
        dbDelta( $sql_contacts );

        update_option( 'agrillion_db_version', AGRILLION_DB_VERSION );
    }
}
