-- AETHER Inventory: PostgreSQL schema for Supabase
-- Generated from the Laravel migrations (database/migrations) with Laravel's PostgreSQL grammar.
-- Run once on an empty database, for example in the Supabase SQL editor.
-- Tables: users, categories, items, assets, incidents, stock_transactions, actions (+ Laravel framework tables).

-- 0001_01_01_000000_create_users_table
create table "users" ("id" bigserial not null primary key, "name" varchar(255) not null, "email" varchar(255) not null, "email_verified_at" timestamp(0) without time zone null, "password" varchar(255) not null, "remember_token" varchar(100) null, "created_at" timestamp(0) without time zone null, "updated_at" timestamp(0) without time zone null);
alter table "users" add constraint "users_email_unique" unique ("email");
create table "password_reset_tokens" ("email" varchar(255) not null, "token" varchar(255) not null, "created_at" timestamp(0) without time zone null);
alter table "password_reset_tokens" add primary key ("email");
create table "sessions" ("id" varchar(255) not null, "user_id" bigint null, "ip_address" varchar(45) null, "user_agent" text null, "payload" text not null, "last_activity" integer not null);
alter table "sessions" add primary key ("id");
create index "sessions_user_id_index" on "sessions" ("user_id");
create index "sessions_last_activity_index" on "sessions" ("last_activity");

-- 0001_01_01_000001_create_cache_table
create table "cache" ("key" varchar(255) not null, "value" text not null, "expiration" bigint not null);
alter table "cache" add primary key ("key");
create index "cache_expiration_index" on "cache" ("expiration");
create table "cache_locks" ("key" varchar(255) not null, "owner" varchar(255) not null, "expiration" bigint not null);
alter table "cache_locks" add primary key ("key");
create index "cache_locks_expiration_index" on "cache_locks" ("expiration");

-- 0001_01_01_000002_create_jobs_table
create table "jobs" ("id" bigserial not null primary key, "queue" varchar(255) not null, "payload" text not null, "attempts" smallint not null, "reserved_at" integer null, "available_at" integer not null, "created_at" integer not null);
create index "jobs_queue_index" on "jobs" ("queue");
create table "job_batches" ("id" varchar(255) not null, "name" varchar(255) not null, "total_jobs" integer not null, "pending_jobs" integer not null, "failed_jobs" integer not null, "failed_job_ids" text not null, "options" text null, "cancelled_at" integer null, "created_at" integer not null, "finished_at" integer null);
alter table "job_batches" add primary key ("id");
create table "failed_jobs" ("id" bigserial not null primary key, "uuid" varchar(255) not null, "connection" varchar(255) not null, "queue" varchar(255) not null, "payload" text not null, "exception" text not null, "failed_at" timestamp(0) without time zone not null default CURRENT_TIMESTAMP);
create index "failed_jobs_connection_queue_failed_at_index" on "failed_jobs" ("connection", "queue", "failed_at");
alter table "failed_jobs" add constraint "failed_jobs_uuid_unique" unique ("uuid");

-- 2026_12_15_000001_add_role_to_users_table
alter table "users" add column "role" varchar(20) not null default 'viewer';

-- 2026_12_15_000002_create_aether_inventory_tables
create table "categories" ("id" bigserial not null primary key, "name" varchar(100) not null, "description" text null, "created_at" timestamp(0) without time zone null, "updated_at" timestamp(0) without time zone null);
alter table "categories" add constraint "categories_name_unique" unique ("name");
create table "items" ("id" bigserial not null primary key, "sku" varchar(40) not null, "name" varchar(150) not null, "category_id" bigint not null, "unit" varchar(20) not null default 'pcs', "stock" integer not null default '0', "min_stock" integer not null default '0', "unit_price" decimal(14, 2) not null default '0', "location" varchar(100) null, "description" text null, "created_at" timestamp(0) without time zone null, "updated_at" timestamp(0) without time zone null);
alter table "items" add constraint "items_category_id_foreign" foreign key ("category_id") references "categories" ("id") on delete restrict;
alter table "items" add constraint "items_sku_unique" unique ("sku");
create table "assets" ("id" bigserial not null primary key, "tag" varchar(40) not null, "name" varchar(150) not null, "type" varchar(80) null, "plant_unit" varchar(100) null, "criticality" varchar(20) null, "created_at" timestamp(0) without time zone null, "updated_at" timestamp(0) without time zone null);
alter table "assets" add constraint "assets_tag_unique" unique ("tag");
create table "incidents" ("id" bigserial not null primary key, "source_serial_no" integer null, "mto_no" varchar(40) null, "plant" varchar(20) not null, "tag_number" varchar(40) not null, "asset_id" bigint null, "title" varchar(255) not null, "component" varchar(100) null, "failure_mechanism" varchar(100) null, "status" varchar(30) not null default 'NEW REGISTERED', "occurred_on" date null, "downtime_hours" decimal(10, 2) null, "actual_loss_kusd" decimal(14, 2) null, "pre_risk" varchar(10) null, "description" text null, "user_id" bigint null, "created_at" timestamp(0) without time zone null, "updated_at" timestamp(0) without time zone null);
alter table "incidents" add constraint "incidents_asset_id_foreign" foreign key ("asset_id") references "assets" ("id") on delete set null;
alter table "incidents" add constraint "incidents_user_id_foreign" foreign key ("user_id") references "users" ("id") on delete set null;
create index "incidents_status_index" on "incidents" ("status");
create index "incidents_plant_index" on "incidents" ("plant");
create index "incidents_occurred_on_index" on "incidents" ("occurred_on");
alter table "incidents" add constraint "incidents_source_serial_no_unique" unique ("source_serial_no");
create table "stock_transactions" ("id" bigserial not null primary key, "item_id" bigint not null, "incident_id" bigint null, "user_id" bigint null, "type" varchar(3) not null, "quantity" integer not null, "trans_date" date not null, "note" varchar(255) null, "created_at" timestamp(0) without time zone null, "updated_at" timestamp(0) without time zone null);
alter table "stock_transactions" add constraint "stock_transactions_item_id_foreign" foreign key ("item_id") references "items" ("id") on delete restrict;
alter table "stock_transactions" add constraint "stock_transactions_incident_id_foreign" foreign key ("incident_id") references "incidents" ("id") on delete set null;
alter table "stock_transactions" add constraint "stock_transactions_user_id_foreign" foreign key ("user_id") references "users" ("id") on delete set null;
create index "stock_transactions_trans_date_index" on "stock_transactions" ("trans_date");
create table "actions" ("id" bigserial not null primary key, "incident_id" bigint not null, "description" varchar(500) not null, "owner" varchar(100) not null, "target_date" date null, "status" varchar(20) not null default 'Open', "created_at" timestamp(0) without time zone null, "updated_at" timestamp(0) without time zone null);
alter table "actions" add constraint "actions_incident_id_foreign" foreign key ("incident_id") references "incidents" ("id") on delete cascade;
create index "actions_status_index" on "actions" ("status");

-- Integrity rules that the application also validates (defence in depth)
alter table "users" add constraint "users_role_check" check ("role" in ('admin','staff','viewer'));
alter table "items" add constraint "items_stock_nonneg" check ("stock" >= 0 and "min_stock" >= 0 and "unit_price" >= 0);
alter table "incidents" add constraint "incidents_status_check" check ("status" in ('NEW REGISTERED','RCA PROCESS','CA/PA EXECUTION','MONITORING RESULT','RISK CLOSED','RISK CANCELED'));
alter table "incidents" add constraint "incidents_values_nonneg" check (("downtime_hours" is null or "downtime_hours" >= 0) and ("actual_loss_kusd" is null or "actual_loss_kusd" >= 0));
alter table "stock_transactions" add constraint "stock_transactions_type_check" check ("type" in ('in','out'));
alter table "stock_transactions" add constraint "stock_transactions_qty_check" check ("quantity" > 0);
alter table "actions" add constraint "actions_status_check" check ("status" in ('Open','In Progress','Closed'));

-- Supabase exposes the public schema through its REST API. Row level security without policies
-- blocks that API for the anon and authenticated roles. The Laravel app connects with the
-- database owner role, which is not affected.
alter table "users" enable row level security;
alter table "categories" enable row level security;
alter table "items" enable row level security;
alter table "assets" enable row level security;
alter table "incidents" enable row level security;
alter table "stock_transactions" enable row level security;
alter table "actions" enable row level security;
alter table "password_reset_tokens" enable row level security;
alter table "sessions" enable row level security;
alter table "cache" enable row level security;
alter table "cache_locks" enable row level security;
alter table "jobs" enable row level security;
alter table "job_batches" enable row level security;
alter table "failed_jobs" enable row level security;

-- Laravel migration bookkeeping, so "php artisan migrate" later sees these as already applied
create table if not exists "migrations" ("id" serial primary key, "migration" varchar(255) not null, "batch" integer not null);
alter table "migrations" enable row level security;
insert into "migrations" ("migration","batch") values
 ('0001_01_01_000000_create_users_table',1),('0001_01_01_000001_create_cache_table',1),('0001_01_01_000002_create_jobs_table',1),
 ('2026_12_15_000001_add_role_to_users_table',1),('2026_12_15_000002_create_aether_inventory_tables',1);
