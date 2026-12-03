--
-- PostgreSQL database dump
--

-- Dumped from database version 14.5
-- Dumped by pg_dump version 14.5

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: activity_logs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.activity_logs (
    id bigint NOT NULL,
    user_id bigint,
    action character varying(100) NOT NULL,
    subject_type character varying(100),
    subject_id bigint,
    description text NOT NULL,
    properties json,
    ip_address character varying(45),
    created_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: activity_logs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.activity_logs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: activity_logs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.activity_logs_id_seq OWNED BY public.activity_logs.id;


--
-- Name: bank_accounts; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.bank_accounts (
    id bigint NOT NULL,
    bank_name character varying(150) NOT NULL,
    account_number character varying(100) NOT NULL,
    account_holder character varying(150) NOT NULL,
    swift_code character varying(50),
    branch character varying(150),
    currency character varying(3) DEFAULT 'USD'::character varying NOT NULL,
    instructions text,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: bank_accounts_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.bank_accounts_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: bank_accounts_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.bank_accounts_id_seq OWNED BY public.bank_accounts.id;


--
-- Name: businesses; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.businesses (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    business_name character varying(255) NOT NULL,
    slug character varying(255) NOT NULL,
    address text NOT NULL,
    country character varying(100) DEFAULT 'Indonesia'::character varying NOT NULL,
    business_type character varying(100) DEFAULT 'Palm Oil Exporter'::character varying NOT NULL,
    legal_number character varying(120),
    business_email character varying(255),
    business_phone character varying(50),
    website character varying(255),
    description text,
    logo character varying(255),
    verification_status character varying(30) DEFAULT 'pending'::character varying NOT NULL,
    rejection_reason text,
    verified_by bigint,
    verified_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT businesses_verification_status_check CHECK (((verification_status)::text = ANY ((ARRAY['pending'::character varying, 'approved'::character varying, 'rejected'::character varying, 'suspended'::character varying])::text[])))
);


--
-- Name: businesses_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.businesses_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: businesses_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.businesses_id_seq OWNED BY public.businesses.id;


--
-- Name: cache; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration bigint NOT NULL
);


--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration bigint NOT NULL
);


--
-- Name: categories; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.categories (
    id bigint NOT NULL,
    name character varying(120) NOT NULL,
    slug character varying(140) NOT NULL,
    description text,
    is_active boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: categories_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.categories_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: categories_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.categories_id_seq OWNED BY public.categories.id;


--
-- Name: contact_messages; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.contact_messages (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    company_name character varying(255),
    country character varying(100),
    subject character varying(255),
    message text NOT NULL,
    status character varying(30) DEFAULT 'new'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: contact_messages_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.contact_messages_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: contact_messages_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.contact_messages_id_seq OWNED BY public.contact_messages.id;


--
-- Name: documents; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.documents (
    id bigint NOT NULL,
    business_id bigint,
    product_id bigint,
    uploaded_by bigint NOT NULL,
    verified_by bigint,
    title character varying(255) NOT NULL,
    document_type character varying(100) NOT NULL,
    file_path character varying(255) NOT NULL,
    file_size bigint,
    notes text,
    is_public boolean DEFAULT false NOT NULL,
    verification_status character varying(30) DEFAULT 'pending'::character varying NOT NULL,
    rejection_reason text,
    verified_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT documents_owner_check CHECK (((business_id IS NOT NULL) OR (product_id IS NOT NULL))),
    CONSTRAINT documents_verification_status_check CHECK (((verification_status)::text = ANY ((ARRAY['pending'::character varying, 'approved'::character varying, 'rejected'::character varying])::text[])))
);


--
-- Name: documents_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.documents_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: documents_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.documents_id_seq OWNED BY public.documents.id;


--
-- Name: export_trackings; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.export_trackings (
    id bigint NOT NULL,
    order_id bigint NOT NULL,
    updated_by bigint NOT NULL,
    status character varying(40) NOT NULL,
    location character varying(255) NOT NULL,
    carrier character varying(255),
    tracking_reference character varying(255),
    estimated_arrival date,
    description text NOT NULL,
    tracking_date timestamp(0) without time zone NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT export_trackings_status_check CHECK (((status)::text = ANY ((ARRAY['processing'::character varying, 'customs_clearance'::character varying, 'ready_to_ship'::character varying, 'shipped'::character varying, 'in_transit'::character varying, 'arrived'::character varying, 'completed'::character varying])::text[])))
);


--
-- Name: export_trackings_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.export_trackings_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: export_trackings_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.export_trackings_id_seq OWNED BY public.export_trackings.id;


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection character varying(255) NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: inquiries; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.inquiries (
    id bigint NOT NULL,
    inquiry_number character varying(50) NOT NULL,
    buyer_id bigint NOT NULL,
    exporter_id bigint NOT NULL,
    product_id bigint NOT NULL,
    quantity numeric(15,2) NOT NULL,
    unit character varying(30) DEFAULT 'MT'::character varying NOT NULL,
    destination_country character varying(100) NOT NULL,
    destination_port character varying(255),
    message text,
    status character varying(30) DEFAULT 'pending'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT inquiries_quantity_positive_check CHECK ((quantity > (0)::numeric)),
    CONSTRAINT inquiries_status_check CHECK (((status)::text = ANY ((ARRAY['pending'::character varying, 'responded'::character varying, 'negotiating'::character varying, 'accepted'::character varying, 'rejected'::character varying, 'closed'::character varying])::text[])))
);


--
-- Name: inquiries_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.inquiries_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: inquiries_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.inquiries_id_seq OWNED BY public.inquiries.id;


--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);


--
-- Name: jobs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: negotiations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.negotiations (
    id bigint NOT NULL,
    inquiry_id bigint NOT NULL,
    sender_id bigint NOT NULL,
    sender_role character varying(20) NOT NULL,
    version integer DEFAULT 1 NOT NULL,
    message text,
    proposed_price numeric(15,2) NOT NULL,
    proposed_quantity numeric(15,2) NOT NULL,
    total_amount numeric(15,2) NOT NULL,
    currency character varying(3) DEFAULT 'USD'::character varying NOT NULL,
    trade_terms character varying(50),
    payment_terms character varying(255),
    valid_until date,
    status character varying(30) DEFAULT 'sent'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT negotiations_price_positive_check CHECK ((proposed_price > (0)::numeric)),
    CONSTRAINT negotiations_quantity_positive_check CHECK ((proposed_quantity > (0)::numeric)),
    CONSTRAINT negotiations_sender_role_check CHECK (((sender_role)::text = ANY ((ARRAY['exporter'::character varying, 'buyer'::character varying])::text[]))),
    CONSTRAINT negotiations_status_check CHECK (((status)::text = ANY ((ARRAY['sent'::character varying, 'countered'::character varying, 'accepted'::character varying, 'rejected'::character varying, 'superseded'::character varying, 'expired'::character varying])::text[])))
);


--
-- Name: negotiations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.negotiations_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: negotiations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.negotiations_id_seq OWNED BY public.negotiations.id;


--
-- Name: order_documents; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.order_documents (
    id bigint NOT NULL,
    order_id bigint NOT NULL,
    uploaded_by bigint NOT NULL,
    verified_by bigint,
    title character varying(255) NOT NULL,
    document_type character varying(100) NOT NULL,
    file_path character varying(255) NOT NULL,
    file_size bigint,
    status character varying(30) DEFAULT 'uploaded'::character varying NOT NULL,
    notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT order_documents_status_check CHECK (((status)::text = ANY ((ARRAY['uploaded'::character varying, 'verified'::character varying, 'rejected'::character varying])::text[])))
);


--
-- Name: order_documents_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.order_documents_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: order_documents_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.order_documents_id_seq OWNED BY public.order_documents.id;


--
-- Name: orders; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.orders (
    id bigint NOT NULL,
    order_number character varying(50) NOT NULL,
    invoice_number character varying(50) NOT NULL,
    inquiry_id bigint NOT NULL,
    negotiation_id bigint,
    buyer_id bigint NOT NULL,
    exporter_id bigint NOT NULL,
    product_id bigint NOT NULL,
    quantity numeric(15,2) NOT NULL,
    unit character varying(30) DEFAULT 'MT'::character varying NOT NULL,
    agreed_price numeric(15,2) NOT NULL,
    total_price numeric(15,2) NOT NULL,
    currency character varying(3) DEFAULT 'USD'::character varying NOT NULL,
    trade_terms character varying(50),
    payment_terms character varying(255),
    destination_country character varying(100) NOT NULL,
    destination_port character varying(255),
    status character varying(30) DEFAULT 'pending_payment'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT orders_quantity_positive_check CHECK ((quantity > (0)::numeric)),
    CONSTRAINT orders_status_check CHECK (((status)::text = ANY ((ARRAY['pending_payment'::character varying, 'payment_review'::character varying, 'processing'::character varying, 'shipped'::character varying, 'completed'::character varying, 'cancelled'::character varying])::text[]))),
    CONSTRAINT orders_total_positive_check CHECK ((total_price > (0)::numeric))
);


--
-- Name: orders_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.orders_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: orders_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.orders_id_seq OWNED BY public.orders.id;


--
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


--
-- Name: payments; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.payments (
    id bigint NOT NULL,
    order_id bigint NOT NULL,
    buyer_id bigint NOT NULL,
    bank_account_id bigint,
    payment_number character varying(50) NOT NULL,
    payment_method character varying(80) DEFAULT 'Manual Bank Transfer'::character varying NOT NULL,
    bank_name character varying(150) NOT NULL,
    account_name character varying(150) NOT NULL,
    reference_number character varying(150),
    amount numeric(15,2) NOT NULL,
    currency character varying(3) DEFAULT 'USD'::character varying NOT NULL,
    payment_date date NOT NULL,
    payment_proof character varying(255) NOT NULL,
    notes text,
    payment_status character varying(30) DEFAULT 'waiting_verification'::character varying NOT NULL,
    verified_by bigint,
    verified_at timestamp(0) without time zone,
    rejection_reason text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    CONSTRAINT payments_amount_positive_check CHECK ((amount > (0)::numeric)),
    CONSTRAINT payments_status_check CHECK (((payment_status)::text = ANY ((ARRAY['pending'::character varying, 'waiting_verification'::character varying, 'verified'::character varying, 'rejected'::character varying])::text[])))
);


--
-- Name: payments_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.payments_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: payments_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.payments_id_seq OWNED BY public.payments.id;


--
-- Name: products; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.products (
    id bigint NOT NULL,
    exporter_id bigint NOT NULL,
    category_id bigint NOT NULL,
    name character varying(255) NOT NULL,
    slug character varying(255) NOT NULL,
    sku character varying(100) NOT NULL,
    description text NOT NULL,
    specifications json,
    image character varying(255),
    origin_country character varying(100) DEFAULT 'Indonesia'::character varying NOT NULL,
    price numeric(15,2) NOT NULL,
    currency character varying(3) DEFAULT 'USD'::character varying NOT NULL,
    price_unit character varying(30) DEFAULT 'MT'::character varying NOT NULL,
    moq numeric(15,2) NOT NULL,
    production_capacity numeric(15,2),
    packaging character varying(255),
    target_countries text,
    verification_status character varying(30) DEFAULT 'pending'::character varying NOT NULL,
    rejection_reason text,
    verified_by bigint,
    verified_at timestamp(0) without time zone,
    status character varying(30) DEFAULT 'pending'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT products_moq_positive_check CHECK ((moq > (0)::numeric)),
    CONSTRAINT products_price_positive_check CHECK ((price > (0)::numeric)),
    CONSTRAINT products_status_check CHECK (((status)::text = ANY ((ARRAY['pending'::character varying, 'approved'::character varying, 'rejected'::character varying, 'inactive'::character varying])::text[]))),
    CONSTRAINT products_verification_status_check CHECK (((verification_status)::text = ANY ((ARRAY['pending'::character varying, 'approved'::character varying, 'rejected'::character varying])::text[])))
);


--
-- Name: products_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.products_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: products_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.products_id_seq OWNED BY public.products.id;


--
-- Name: sessions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id bigint,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);


--
-- Name: users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(255) NOT NULL,
    role character varying(30) DEFAULT 'buyer'::character varying NOT NULL,
    country character varying(100),
    phone character varying(50),
    company_name character varying(255),
    business_address text,
    status character varying(30) DEFAULT 'approved'::character varying NOT NULL,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    preferred_locale character varying(5) DEFAULT 'id'::character varying NOT NULL,
    CONSTRAINT users_role_check CHECK (((role)::text = ANY ((ARRAY['admin'::character varying, 'exporter'::character varying, 'buyer'::character varying])::text[]))),
    CONSTRAINT users_status_check CHECK (((status)::text = ANY ((ARRAY['pending'::character varying, 'approved'::character varying, 'rejected'::character varying, 'suspended'::character varying])::text[])))
);


--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: activity_logs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.activity_logs ALTER COLUMN id SET DEFAULT nextval('public.activity_logs_id_seq'::regclass);


--
-- Name: bank_accounts id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bank_accounts ALTER COLUMN id SET DEFAULT nextval('public.bank_accounts_id_seq'::regclass);


--
-- Name: businesses id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.businesses ALTER COLUMN id SET DEFAULT nextval('public.businesses_id_seq'::regclass);


--
-- Name: categories id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.categories ALTER COLUMN id SET DEFAULT nextval('public.categories_id_seq'::regclass);


--
-- Name: contact_messages id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.contact_messages ALTER COLUMN id SET DEFAULT nextval('public.contact_messages_id_seq'::regclass);


--
-- Name: documents id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.documents ALTER COLUMN id SET DEFAULT nextval('public.documents_id_seq'::regclass);


--
-- Name: export_trackings id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.export_trackings ALTER COLUMN id SET DEFAULT nextval('public.export_trackings_id_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: inquiries id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inquiries ALTER COLUMN id SET DEFAULT nextval('public.inquiries_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: negotiations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.negotiations ALTER COLUMN id SET DEFAULT nextval('public.negotiations_id_seq'::regclass);


--
-- Name: order_documents id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.order_documents ALTER COLUMN id SET DEFAULT nextval('public.order_documents_id_seq'::regclass);


--
-- Name: orders id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orders ALTER COLUMN id SET DEFAULT nextval('public.orders_id_seq'::regclass);


--
-- Name: payments id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments ALTER COLUMN id SET DEFAULT nextval('public.payments_id_seq'::regclass);


--
-- Name: products id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products ALTER COLUMN id SET DEFAULT nextval('public.products_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Data for Name: activity_logs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.activity_logs (id, user_id, action, subject_type, subject_id, description, properties, ip_address, created_at) FROM stdin;
1	1	system.seeded	App\\Models\\User	1	PalmTrade Multi-Exporter database seeded successfully.	\N	127.0.0.1	2026-12-01 13:11:33
2	1	auth.login	App\\Models\\User	1	PalmTrade Platform Admin (admin) logged in.	\N	127.0.0.1	2026-12-01 13:43:48
3	3	auth.login	App\\Models\\User	3	Hendra Wijaya (exporter) logged in.	\N	127.0.0.1	2026-12-01 18:18:45
4	1	auth.login	App\\Models\\User	1	PalmTrade Platform Admin (admin) logged in.	\N	127.0.0.1	2026-12-01 18:28:46
5	1	admin.user_status_updated	App\\Models\\User	4	Admin changed user ivomas@palmtrade.id status to suspended.	\N	127.0.0.1	2026-12-01 18:34:16
6	1	auth.login	App\\Models\\User	1	PalmTrade Platform Admin (admin) logged in.	\N	127.0.0.1	2026-12-01 18:35:01
7	1	admin.user_status_updated	App\\Models\\User	4	Admin changed user ivomas@palmtrade.id status to rejected.	\N	127.0.0.1	2026-12-01 18:36:00
8	4	auth.login	App\\Models\\User	4	Rina Kusuma (exporter) logged in.	\N	127.0.0.1	2026-12-01 18:36:13
9	1	auth.login	App\\Models\\User	1	PalmTrade Platform Admin (admin) logged in.	\N	127.0.0.1	2026-12-01 18:38:33
10	1	admin.user_status_updated	App\\Models\\User	4	Admin changed user ivomas@palmtrade.id status to approved.	\N	127.0.0.1	2026-12-01 18:39:01
11	1	admin.document_approved	App\\Models\\Document	10	Admin approved document 'NIB PT Sawit Borneo Jaya'.	\N	127.0.0.1	2026-12-01 18:40:19
12	1	admin.exporter_approved	App\\Models\\Business	4	Admin approved exporter PT Sawit Borneo Jaya.	\N	127.0.0.1	2026-12-01 18:40:23
13	1	admin.user_status_updated	App\\Models\\User	6	Admin changed user pending.exporter@palmtrade.id status to pending.	\N	127.0.0.1	2026-12-01 18:41:23
14	1	admin.user_status_updated	App\\Models\\User	5	Admin changed user bumimadu@palmtrade.id status to pending.	\N	127.0.0.1	2026-12-01 18:41:28
15	1	admin.user_status_updated	App\\Models\\User	6	Admin changed user pending.exporter@palmtrade.id status to pending.	\N	127.0.0.1	2026-12-01 18:41:50
16	7	auth.register_exporter	App\\Models\\Business	5	New exporter registered (pending verification): PT Unila.	\N	127.0.0.1	2026-12-01 18:53:27
17	1	auth.login	App\\Models\\User	1	PalmTrade Platform Admin (admin) logged in.	\N	127.0.0.1	2026-12-01 18:55:59
18	1	admin.user_status_updated	App\\Models\\User	7	Admin changed user aal@palmtrade.id status to suspended.	\N	127.0.0.1	2026-12-01 18:56:29
19	1	admin.user_status_updated	App\\Models\\User	4	Admin changed user ivomas@palmtrade.id status to approved.	\N	127.0.0.1	2026-12-01 18:56:53
20	1	admin.user_status_updated	App\\Models\\User	7	Admin changed user aal@palmtrade.id status to rejected.	\N	127.0.0.1	2026-12-01 18:58:03
21	1	admin.exporter_rejected	App\\Models\\Business	5	Admin rejected exporter PT Unila.	{"reason":"data"}	127.0.0.1	2026-12-01 19:03:49
22	1	admin.user_status_updated	App\\Models\\User	7	Admin changed user aal@palmtrade.id status to approved.	\N	127.0.0.1	2026-12-01 19:04:08
23	1	admin.user_status_updated	App\\Models\\User	7	Admin changed user aal@palmtrade.id status to rejected.	\N	127.0.0.1	2026-12-01 19:05:45
24	1	admin.exporter_approved	App\\Models\\Business	5	Admin approved exporter PT Unila.	\N	127.0.0.1	2026-12-01 19:06:18
25	1	admin.document_approved	App\\Models\\Document	11	Admin approved document 'NIB & Izin Usaha Eksportir'.	\N	127.0.0.1	2026-12-01 19:06:21
26	1	admin.exporter_rejected	App\\Models\\Business	5	Admin rejected exporter PT Unila.	{"reason":"dataa"}	127.0.0.1	2026-12-01 19:06:43
27	1	admin.user_status_updated	App\\Models\\User	7	Admin changed user aal@palmtrade.id status to approved.	\N	127.0.0.1	2026-12-01 19:08:06
28	1	admin.user_status_updated	App\\Models\\User	2	Admin changed user buyer@palmtrade.id status to rejected.	\N	127.0.0.1	2026-12-01 19:10:11
29	1	admin.user_status_updated	App\\Models\\User	5	Admin changed user bumimadu@palmtrade.id status to approved.	\N	127.0.0.1	2026-12-01 19:14:53
30	1	admin.user_status_updated	App\\Models\\User	6	Admin changed user pending.exporter@palmtrade.id status to approved.	\N	127.0.0.1	2026-12-01 19:14:56
31	1	admin.exporter_rejected	App\\Models\\Business	2	Admin rejected exporter PT Salim Ivomas Tbk.	{"reason":"konyol"}	127.0.0.1	2026-12-01 19:16:08
32	1	admin.product_rejected	App\\Models\\Product	5	Admin rejected product Bumi Madu RBD Palm Olein CP8 (BM-RPO-002).	{"reason":"konyol"}	127.0.0.1	2026-12-01 19:17:33
33	1	admin.user_status_updated	App\\Models\\User	7	Admin changed user aal@palmtrade.id status to rejected.	\N	127.0.0.1	2026-12-01 20:36:48
34	1	admin.user_status_updated	App\\Models\\User	7	Admin changed user aal@palmtrade.id status to approved.	\N	127.0.0.1	2026-12-01 20:37:01
35	1	admin.product_approved	App\\Models\\Product	5	Admin approved product Bumi Madu RBD Palm Olein CP8 (BM-RPO-002).	\N	127.0.0.1	2026-12-01 20:37:50
36	1	admin.product_rejected	App\\Models\\Product	5	Admin rejected product Bumi Madu RBD Palm Olein CP8 (BM-RPO-002).	{"reason":"konyol"}	127.0.0.1	2026-12-01 20:38:06
37	1	admin.user_status_updated	App\\Models\\User	2	Admin changed user buyer@palmtrade.id status to approved.	\N	127.0.0.1	2026-12-01 20:38:34
38	1	admin.product_rejected	App\\Models\\Product	3	Admin rejected product Refined Bleached Deodorized (RBD) Palm Oil (SIMP-RPO-001).	{"reason":"sa"}	127.0.0.1	2026-12-01 20:44:52
39	1	admin.exporter_approved	App\\Models\\Business	2	Admin approved exporter PT Salim Ivomas Tbk.	\N	127.0.0.1	2026-12-01 20:45:08
40	1	admin.product_deleted	App\\Models\\Product	3	Admin deleted product Refined Bleached Deodorized (RBD) Palm Oil (SIMP-RPO-001) from PT Salim Ivomas Tbk.	\N	127.0.0.1	2026-12-01 20:46:06
41	1	auth.login	App\\Models\\User	1	PalmTrade Platform Admin (admin) logged in.	\N	127.0.0.1	2026-12-03 10:23:05
42	3	auth.login	App\\Models\\User	3	Hendra Wijaya (exporter) logged in.	\N	127.0.0.1	2026-12-03 10:23:33
43	2	auth.login	App\\Models\\User	2	Marcus Tan (buyer) logged in.	\N	127.0.0.1	2026-12-03 10:24:08
44	1	auth.login	App\\Models\\User	1	PalmTrade Platform Admin (admin) logged in.	\N	127.0.0.1	2026-12-03 10:32:18
45	2	auth.login	App\\Models\\User	2	Marcus Tan (buyer) logged in.	\N	127.0.0.1	2026-12-03 10:36:47
46	2	inquiry.created	App\\Models\\Inquiry	1	Buyer Global Oils Pte Ltd sent Inquiry INQ-20261203-C5089 to PT Bumi Madu for Sumatra Crude Palm Oil (CPO) Bulk Export.	\N	127.0.0.1	2026-12-03 10:38:49
47	5	auth.login	App\\Models\\User	5	Ahmad Fauzi (exporter) logged in.	\N	127.0.0.1	2026-12-03 10:39:20
48	5	product.updated	App\\Models\\Product	5	Exporter updated product Bumi Madu RBD Palm Olein CP8 (BM-RPO-002).	\N	127.0.0.1	2026-12-03 10:40:25
49	5	quotation.sent	App\\Models\\Negotiation	1	Exporter sent quotation v1 for Inquiry INQ-20261203-C5089.	\N	127.0.0.1	2026-12-03 10:41:32
50	2	auth.login	App\\Models\\User	2	Marcus Tan (buyer) logged in.	\N	127.0.0.1	2026-12-03 10:41:55
51	2	order.created	App\\Models\\Order	1	Order ORD-20261203-41920 & Invoice INV-20261203-41920 created from Inquiry INQ-20261203-C5089.	{"agreed_price":875,"quantity":150,"total_price":131250,"currency":"IDR"}	127.0.0.1	2026-12-03 10:42:42
52	2	payment.submitted	App\\Models\\Payment	1	Buyer submitted payment proof PAY-20261203-72DE9 for Order ORD-20261203-41920.	\N	127.0.0.1	2026-12-03 10:43:53
53	1	auth.login	App\\Models\\User	1	PalmTrade Platform Admin (admin) logged in.	\N	127.0.0.1	2026-12-03 10:44:43
54	1	admin.product_approved	App\\Models\\Product	5	Admin approved product Bumi Madu RBD Palm Olein CP8 (BM-RPO-002).	\N	127.0.0.1	2026-12-03 10:44:54
55	5	auth.login	App\\Models\\User	5	Ahmad Fauzi (exporter) logged in.	\N	127.0.0.1	2026-12-03 10:45:43
56	1	auth.login	App\\Models\\User	1	PalmTrade Platform Admin (admin) logged in.	\N	127.0.0.1	2026-12-03 10:47:57
57	1	payment.verified	App\\Models\\Payment	1	Payment PAY-20261203-72DE9 verified by Admin. Order ORD-20261203-41920 moved to processing.	{"order_id":1,"amount":"2.61"}	127.0.0.1	2026-12-03 10:48:04
58	5	auth.login	App\\Models\\User	5	Ahmad Fauzi (exporter) logged in.	\N	127.0.0.1	2026-12-03 10:48:15
59	2	auth.login	App\\Models\\User	2	Marcus Tan (buyer) logged in.	\N	127.0.0.1	2026-12-03 11:20:18
60	5	auth.login	App\\Models\\User	5	Ahmad Fauzi (exporter) logged in.	\N	127.0.0.1	2026-12-03 11:24:55
61	5	product.updated	App\\Models\\Product	5	Exporter updated product Bumi Madu RBD Palm Olein CP8 (BM-RPO-002).	\N	127.0.0.1	2026-12-03 11:25:30
62	5	tracking.updated	App\\Models\\ExportTracking	1	Exporter updated tracking for Order ORD-20261203-41920: processing at belawan.	\N	127.0.0.1	2026-12-03 11:30:28
63	5	order_document.uploaded	App\\Models\\OrderDocument	1	Exporter uploaded export document 'MHAEJ134' for Order ORD-20261203-41920.	\N	127.0.0.1	2026-12-03 11:30:58
64	2	auth.login	App\\Models\\User	2	Marcus Tan (buyer) logged in.	\N	127.0.0.1	2026-12-03 11:31:20
65	1	auth.login	App\\Models\\User	1	PalmTrade Platform Admin (admin) logged in.	\N	127.0.0.1	2026-12-03 11:31:38
66	5	auth.login	App\\Models\\User	5	Ahmad Fauzi (exporter) logged in.	\N	127.0.0.1	2026-12-03 11:32:12
67	5	tracking.updated	App\\Models\\ExportTracking	2	Exporter updated tracking for Order ORD-20261203-41920: completed at belawan.	\N	127.0.0.1	2026-12-03 11:32:52
68	2	auth.login	App\\Models\\User	2	Marcus Tan (buyer) logged in.	\N	127.0.0.1	2026-12-03 11:33:05
69	1	auth.login	App\\Models\\User	1	PalmTrade Platform Admin (admin) logged in.	\N	127.0.0.1	2026-12-03 13:03:31
70	1	auth.login	App\\Models\\User	1	PalmTrade Platform Admin (admin) logged in.	\N	127.0.0.1	2026-12-03 13:36:15
71	5	auth.login	App\\Models\\User	5	Ahmad Fauzi (exporter) logged in.	\N	127.0.0.1	2026-12-03 13:37:50
72	5	auth.login	App\\Models\\User	5	Ahmad Fauzi (exporter) logged in.	\N	127.0.0.1	2026-12-03 13:39:21
73	5	auth.login	App\\Models\\User	5	Ahmad Fauzi (exporter) logged in.	\N	127.0.0.1	2026-12-03 13:40:49
74	5	product.updated	App\\Models\\Product	5	Exporter updated product Bumi Madu RBD Palm Olein CP8 (BM-RPO-002).	\N	127.0.0.1	2026-12-03 13:41:54
75	5	product.updated	App\\Models\\Product	5	Exporter updated product Bumi Madu RBD Palm Olein CP8 (BM-RPO-002).	\N	127.0.0.1	2026-12-03 13:42:20
76	1	auth.login	App\\Models\\User	1	PalmTrade Platform Admin (admin) logged in.	\N	127.0.0.1	2026-12-03 13:43:55
77	1	auth.login	App\\Models\\User	1	PalmTrade Platform Admin (admin) logged in.	\N	127.0.0.1	2026-12-03 13:45:10
\.


--
-- Data for Name: bank_accounts; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.bank_accounts (id, bank_name, account_number, account_holder, swift_code, branch, currency, instructions, is_active, created_at, updated_at) FROM stdin;
1	Bank Mandiri (Persero) Tbk	123-00-9988776-5	PT PalmTrade Escrow Indonesia	BMRIIDJA	Jakarta Sudirman Corporate	USD	Cantumkan nomor Invoice pada berita transfer T/T SWIFT MT103.	t	2026-12-01 13:11:29	2026-12-01 13:11:29
2	Bank Central Asia (BCA)	0098-4455-2211	PT PalmTrade Escrow Indonesia	CENAIDJA	KCU Thamrin Jakarta	USD	Gunakan kode referensi Order pada slip transfer bank.	t	2026-12-01 13:11:29	2026-12-01 13:11:29
\.


--
-- Data for Name: businesses; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.businesses (id, user_id, business_name, slug, address, country, business_type, legal_number, business_email, business_phone, website, description, logo, verification_status, rejection_reason, verified_by, verified_at, created_at, updated_at, deleted_at) FROM stdin;
1	3	PT Palm Lampung	pt-palm-lampung	Jl. Soekarno Hatta Km. 11, Panjang, Bandar Lampung	Indonesia	Producer & Exporter	NIB-9120001882911	export@palmlampung.co.id	+62 721 555 101	\N	Produsen dan eksportir terkemuka Crude Palm Oil dan Palm Kernel dari Sumatera bagian selatan dengan akses langsung Pelabuhan Panjang.	\N	approved	\N	1	2026-12-01 13:11:31	2026-12-01 13:11:31	2026-12-01 13:11:31	\N
3	5	PT Bumi Madu	pt-bumi-madu	Jl. Pelabuhan Belawan No. 45, Medan, Sumatera Utara	Indonesia	Producer & Exporter	NIB-7120998811223	sales@bumimadu.co.id	+62 61 452 7700	\N	Eksportir komoditas terintegrasi di Belawan yang menyediakan Crude Palm Oil, Refined Palm Oil, dan Palm Kernel dengan inspeksi SGS/Sucofindo.	\N	approved	\N	1	2026-12-01 13:11:32	2026-12-01 13:11:32	2026-12-01 13:11:32	\N
4	6	PT Sawit Borneo Jaya	pt-sawit-borneo-jaya	Jl. Yos Sudarso No. 18, Balikpapan, Kalimantan Timur	Indonesia	Palm Oil Exporter	NIB-5544332211009	info@sawitborneo.co.id	+62 541 778 900	\N	Perusahaan eksportir sawit Kalimantan Timur yang sedang dalam proses verifikasi legalitas.	\N	approved	\N	1	2026-12-01 18:40:23	2026-12-01 13:11:33	2026-12-01 18:40:23	\N
5	7	PT Unila	pt-unila	jl. sewu3 no4 rt 013/004 ARENJAYA, BEKASI TIMUR	Indonesia	Palm Oil Exporter	NIB- 0312312423	aal@palmtrade.id	+6281519204077	https://unila.com	\N	\N	approved	\N	1	2026-12-01 20:37:01	2026-12-01 18:53:27	2026-12-01 20:37:01	\N
2	4	PT Salim Ivomas Tbk	pt-salim-ivomas-tbk	Sudirman Plaza Indofood Tower, Jakarta Selatan & Pelabuhan Tanjung Priok	Indonesia	Refinery & Exporter	NIB-8120112233445	trade@salimivomas.co.id	+62 21 5795 8822	\N	Perusahaan agribisnis dan refinery terpadu yang mengekspor Refined Palm Oil berkualitas tinggi bersertifikat RSPO & Halal ke pasar global.	\N	approved	\N	1	2026-12-01 20:45:08	2026-12-01 13:11:32	2026-12-01 20:45:08	\N
\.


--
-- Data for Name: cache; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.cache (key, value, expiration) FROM stdin;
\.


--
-- Data for Name: cache_locks; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.cache_locks (key, owner, expiration) FROM stdin;
\.


--
-- Data for Name: categories; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.categories (id, name, slug, description, is_active, created_at, updated_at) FROM stdin;
1	Crude Palm Oil	crude-palm-oil	Unrefined crude palm oil extracted from fresh oil palm fruit bunches.	t	2026-12-01 13:11:29	2026-12-01 13:11:29
2	Refined Palm Oil	refined-palm-oil	RBD Palm Oil and RBD Palm Olein for food manufacturing and industrial applications.	t	2026-12-01 13:11:29	2026-12-01 13:11:29
3	Palm Kernel	palm-kernel	High-yield palm kernel and crushed kernel derivatives for oleochemicals.	t	2026-12-01 13:11:29	2026-12-01 13:11:29
4	Crude Palm Kernel Oil	crude-palm-kernel-oil	CPKO extracted from palm kernels with rich lauric acid profile.	t	2026-12-01 13:11:29	2026-12-01 13:11:29
\.


--
-- Data for Name: contact_messages; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.contact_messages (id, name, email, company_name, country, subject, message, status, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: documents; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.documents (id, business_id, product_id, uploaded_by, verified_by, title, document_type, file_path, file_size, notes, is_public, verification_status, rejection_reason, verified_at, created_at, updated_at) FROM stdin;
1	1	\N	3	1	NIB & Export License — PT Palm Lampung	NIB	documents/seeded/sample-certificate.pdf	1024	\N	t	approved	\N	2026-12-01 13:11:31	2026-12-01 13:11:31	2026-12-01 13:11:31
2	\N	1	3	1	COA & Quality Sheet — PLM-CPO-001	COA	documents/seeded/sample-certificate.pdf	1024	\N	t	approved	\N	2026-12-01 13:11:31	2026-12-01 13:11:31	2026-12-01 13:11:31
3	\N	2	3	1	COA & Quality Sheet — PLM-PK-002	COA	documents/seeded/sample-certificate.pdf	1024	\N	t	approved	\N	2026-12-01 13:11:31	2026-12-01 13:11:31	2026-12-01 13:11:31
4	2	\N	4	1	NIB & Export License — PT Salim Ivomas Tbk	NIB	documents/seeded/sample-certificate.pdf	1024	\N	t	approved	\N	2026-12-01 13:11:32	2026-12-01 13:11:32	2026-12-01 13:11:32
6	3	\N	5	1	NIB & Export License — PT Bumi Madu	NIB	documents/seeded/sample-certificate.pdf	1024	\N	t	approved	\N	2026-12-01 13:11:32	2026-12-01 13:11:32	2026-12-01 13:11:32
7	\N	4	5	1	COA & Quality Sheet — BM-CPO-001	COA	documents/seeded/sample-certificate.pdf	1024	\N	t	approved	\N	2026-12-01 13:11:32	2026-12-01 13:11:32	2026-12-01 13:11:32
8	\N	5	5	1	COA & Quality Sheet — BM-RPO-002	COA	documents/seeded/sample-certificate.pdf	1024	\N	t	approved	\N	2026-12-01 13:11:32	2026-12-01 13:11:32	2026-12-01 13:11:32
10	4	\N	6	1	NIB PT Sawit Borneo Jaya	NIB	documents/seeded/sample-certificate.pdf	1024	\N	t	approved	\N	2026-12-01 18:40:19	2026-12-01 13:11:33	2026-12-01 18:40:19
11	5	\N	7	1	NIB & Izin Usaha Eksportir	NIB	documents/legality/z1tMlu0ozbvhAeWl2xxjMjhFTy0lUtPxmrJmxkvP.jpg	1331765	\N	t	approved	\N	2026-12-01 19:06:21	2026-12-01 18:53:27	2026-12-01 19:06:21
\.


--
-- Data for Name: export_trackings; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.export_trackings (id, order_id, updated_by, status, location, carrier, tracking_reference, estimated_arrival, description, tracking_date, created_at, updated_at) FROM stdin;
1	1	5	processing	belawan	\N	\N	\N	masuk kapal	2026-12-03 11:30:00	2026-12-03 11:30:28	2026-12-03 11:30:28
2	1	5	completed	belawan	ferry	MKSHS1234	2026-12-03	telah selesai	2026-12-03 11:32:00	2026-12-03 11:32:52	2026-12-03 11:32:52
\.


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- Data for Name: inquiries; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.inquiries (id, inquiry_number, buyer_id, exporter_id, product_id, quantity, unit, destination_country, destination_port, message, status, created_at, updated_at) FROM stdin;
1	INQ-20261203-C5089	2	3	4	150.00	MT	Singapore	MERAK	JNGAN LAMA	accepted	2026-12-03 10:38:49	2026-12-03 10:42:42
\.


--
-- Data for Name: job_batches; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.job_batches (id, name, total_jobs, pending_jobs, failed_jobs, failed_job_ids, options, cancelled_at, created_at, finished_at) FROM stdin;
\.


--
-- Data for Name: jobs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.jobs (id, queue, payload, attempts, reserved_at, available_at, created_at) FROM stdin;
\.


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	0001_01_01_000000_create_users_table	1
2	0001_01_01_000001_create_cache_table	1
3	0001_01_01_000002_create_jobs_table	1
4	2026_01_01_000001_create_businesses_table	1
5	2026_01_01_000002_create_categories_table	1
6	2026_01_01_000003_create_products_table	1
7	2026_01_01_000004_create_documents_table	1
8	2026_01_01_000005_create_inquiries_table	1
9	2026_01_01_000006_create_negotiations_table	1
10	2026_01_01_000007_create_orders_table	1
11	2026_01_01_000008_create_order_documents_table	1
12	2026_01_01_000009_create_export_trackings_table	1
13	2026_01_01_000010_create_bank_accounts_table	1
14	2026_01_01_000011_create_payments_table	1
15	2026_01_01_000012_create_activity_logs_and_contact_messages_tables	1
16	2026_12_03_000001_add_preferred_locale_to_users_table	2
\.


--
-- Data for Name: negotiations; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.negotiations (id, inquiry_id, sender_id, sender_role, version, message, proposed_price, proposed_quantity, total_amount, currency, trade_terms, payment_terms, valid_until, status, created_at, updated_at) FROM stdin;
1	1	5	exporter	1	pelabuhan	875.00	150.00	131250.00	IDR	FOB Belawan / Dumai	Manual Bank Transfer (T/T 100%)	2026-12-17	accepted	2026-12-03 10:41:32	2026-12-03 10:42:42
\.


--
-- Data for Name: order_documents; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.order_documents (id, order_id, uploaded_by, verified_by, title, document_type, file_path, file_size, status, notes, created_at, updated_at) FROM stdin;
1	1	5	\N	MHAEJ134	Bill of Lading	documents/orders/UhwZNUa64u2Py25CNIrMybmjpV0G7nPR2RgySe2R.pdf	973556	uploaded	\N	2026-12-03 11:30:58	2026-12-03 11:30:58
\.


--
-- Data for Name: orders; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.orders (id, order_number, invoice_number, inquiry_id, negotiation_id, buyer_id, exporter_id, product_id, quantity, unit, agreed_price, total_price, currency, trade_terms, payment_terms, destination_country, destination_port, status, created_at, updated_at) FROM stdin;
1	ORD-20261203-41920	INV-20261203-41920	1	1	2	3	4	150.00	MT	875.00	131250.00	IDR	FOB Belawan / Dumai	Manual Bank Transfer (T/T 100%)	Singapore	MERAK	completed	2026-12-03 10:42:42	2026-12-03 11:32:52
\.


--
-- Data for Name: password_reset_tokens; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.password_reset_tokens (email, token, created_at) FROM stdin;
\.


--
-- Data for Name: payments; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.payments (id, order_id, buyer_id, bank_account_id, payment_number, payment_method, bank_name, account_name, reference_number, amount, currency, payment_date, payment_proof, notes, payment_status, verified_by, verified_at, rejection_reason, created_at, updated_at) FROM stdin;
1	1	2	2	PAY-20261203-72DE9	Manual Bank Transfer	BNI	Global	\N	2.61	IDR	2026-12-03	payments/z5fR7GmU1hGNR7VvsWcXoLWmlB8CsZIH3bYtP8iE.jpg	\N	verified	1	2026-12-03 10:48:04	\N	2026-12-03 10:43:53	2026-12-03 10:48:04
\.


--
-- Data for Name: products; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.products (id, exporter_id, category_id, name, slug, sku, description, specifications, image, origin_country, price, currency, price_unit, moq, production_capacity, packaging, target_countries, verification_status, rejection_reason, verified_by, verified_at, status, created_at, updated_at, deleted_at) FROM stdin;
1	1	1	Crude Palm Oil (CPO) Lampung Grade A	crude-palm-oil-cpo-lampung-grade-a	PLM-CPO-001	Crude Palm Oil mutu ekspor dari pabrik kelapa sawit terintegrasi di Lampung. Cocok untuk refinery minyak goreng dan industri oleokimia.	{"FFA":"Max 4.5%","Moisture & Impurities":"Max 0.25%","DOBI":"Min 2.3","Iodine Value":"50 - 55"}	images/products/crude-palm-oil.jpg	Indonesia	885.00	USD	MT	100.00	8500.00	Bulk Vessel / Flexibag 22 MT	India, China, Malaysia, Pakistan	approved	\N	1	2026-12-01 13:11:31	approved	2026-12-01 13:11:31	2026-12-01 13:11:31	\N
2	1	3	Indonesian Palm Kernel (PK) Premium	indonesian-palm-kernel-pk-premium	PLM-PK-002	Inti sawit kering berkualitas tinggi dengan kadar minyak optimal untuk pengolahan Crude Palm Kernel Oil.	{"Oil Content":"Min 47%","Moisture":"Max 7%","Shell & Dirt":"Max 6%"}	images/products/palm-kernel.jpg	Indonesia	540.00	USD	MT	50.00	3000.00	Bulk / PP Jumbo Bag 1 MT	Malaysia, Singapore, China, Vietnam	approved	\N	1	2026-12-01 13:11:31	approved	2026-12-01 13:11:31	2026-12-01 13:11:31	\N
4	3	1	Sumatra Crude Palm Oil (CPO) Bulk Export	sumatra-crude-palm-oil-cpo-bulk-export	BM-CPO-001	Pasokan CPO reguler dari Sumatera Utara melalui terminal curah Pelabuhan Belawan dengan jadwal pengapalan bulanan.	{"FFA":"Max 5.0%","Moisture & Impurities":"Max 0.25%","Origin":"Sumatera Utara"}	images/products/crude-palm-oil.jpg	Indonesia	875.00	USD	MT	150.00	10000.00	Bulk Vessel / ISO Tank	India, Pakistan, Bangladesh, China	approved	\N	1	2026-12-01 13:11:32	approved	2026-12-01 13:11:32	2026-12-01 13:11:32	\N
6	3	3	Bumi Madu Crushed Palm Kernel	bumi-madu-crushed-palm-kernel	BM-PK-003	Palm Kernel terklasifikasi untuk kebutuhan industri minyak inti sawit dan pakan ternak ekspor.	{"Oil Content":"Min 46%","Moisture":"Max 7.5%"}	images/products/palm-kernel.jpg	Indonesia	530.00	USD	MT	50.00	4500.00	Bulk / Jumbo Bag	China, Malaysia, South Korea	approved	\N	1	2026-12-01 13:11:32	approved	2026-12-01 13:11:32	2026-12-01 13:11:32	\N
3	2	2	Refined Bleached Deodorized (RBD) Palm Oil	refined-bleached-deodorized-rbd-palm-oil	SIMP-RPO-001	Refined Palm Oil murni hasil fraksinasi modern dengan warna cerah dan kestabilan oksidatif tinggi untuk industri makanan internasional.	{"FFA (as Palmitic)":"Max 0.1%","Moisture & Impurities":"Max 0.1%","Colour (5.25\\" Lovibond)":"Max 3.0 Red","Cloud Point":"Max 10\\u00b0C"}	images/products/refined-palm-oil.jpg	Indonesia	945.00	USD	MT	100.00	12000.00	Flexibag / Jerrycan / Steel Drum 190 kg	Netherlands, Germany, Singapore, UAE, USA	rejected	sa	1	2026-12-01 20:44:52	inactive	2026-12-01 13:11:32	2026-12-01 20:46:06	2026-12-01 20:46:06
5	3	2	Bumi Madu RBD Palm Olein CP8	bumi-madu-rbd-palm-olein-cp8	BM-RPO-002	RBD Palm Olein mutu ekspor dengan kestabilan tinggi, siap kirim dalam flexibag atau drum.	{"FFA":"Max 0.1%","Iodine Value":"Min 56","Cloud Point":"Max 8\\u00b0C"}	products/mouUPKDk0zAolil3rqudamXJpFomKpqUI2J8U3L2.jpg	Indonesia	935.00	USD	MT	80.00	6000.00	Flexibag 21 MT / Drum	Singapore, Kenya, Egypt, Philippines	approved	\N	1	2026-12-03 10:44:54	inactive	2026-12-01 13:11:32	2026-12-03 13:42:35	\N
\.


--
-- Data for Name: sessions; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.sessions (id, user_id, ip_address, user_agent, payload, last_activity) FROM stdin;
vy0yWmIlCjsQHJGghFHyp2IBvfUmAx0gQIHJb77J	\N	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0	eyJfdG9rZW4iOiJVNmg3dzVOS3NGQXdXcE5XRkp4d0R0V0xmcmdsdXJZT2JDeWxUTWJIIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2NhbGUiOiJpZCIsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMCIsInJvdXRlIjoiaG9tZSJ9fQ==	1796312518
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.users (id, name, email, email_verified_at, password, role, country, phone, company_name, business_address, status, remember_token, created_at, updated_at, preferred_locale) FROM stdin;
3	Hendra Wijaya	lampung@palmtrade.id	2026-12-01 13:11:30	$2y$12$txxQqaQk3tp1SvYCxW15puw8LskUndeoPjNOYf26UVNYqj1tvzkpm	exporter	Indonesia	+62 721 555 101	PT Palm Lampung	Jl. Soekarno Hatta Km. 11, Panjang, Bandar Lampung	approved	\N	2026-12-01 13:11:31	2026-12-01 13:11:31	id
5	Ahmad Fauzi	bumimadu@palmtrade.id	2026-12-01 13:11:32	$2y$12$k2nHQfviUI.kPpCcoyCoxO7URCsz1liqDI0.PxE/7qVXc/em9wJMK	exporter	Indonesia	+62 61 452 7700	PT Bumi Madu	Jl. Pelabuhan Belawan No. 45, Medan, Sumatera Utara	approved	\N	2026-12-01 13:11:32	2026-12-01 19:14:53	id
6	Darmawan Putra	pending.exporter@palmtrade.id	2026-12-01 13:11:32	$2y$12$qyx9WeiRqCUYn2fQPRroEenOwociIDJcizuPvAZU/1krasxEIb3aK	exporter	Indonesia	+62 541 778 900	PT Sawit Borneo Jaya	Jl. Yos Sudarso No. 18, Balikpapan, Kalimantan Timur	approved	\N	2026-12-01 13:11:33	2026-12-01 19:14:56	id
7	althaf zabran ismail	aal@palmtrade.id	2026-12-01 18:53:27	$2y$12$UYrVwdOdkPz6XJPz8dwOVuOuIphesosUXAq6eZL/S21sUxCED7aT6	exporter	Indonesia	089542924007	PT Unila	jl. sewu3 no4 rt 013/004 ARENJAYA, BEKASI TIMUR	approved	\N	2026-12-01 18:53:27	2026-12-01 20:37:01	id
2	Marcus Tan	buyer@palmtrade.id	2026-12-01 13:11:29	$2y$12$EBRItaIxisnzB1zedUhFSuOeMgkA2OwGkjX166F.6U9OcuT1.Tqna	buyer	Singapore	+65 6812 9000	Global Oils Pte Ltd	10 Marina Boulevard, Marina Bay Financial Centre, Singapore	approved	\N	2026-12-01 13:11:29	2026-12-01 20:38:34	id
4	Rina Kusuma	ivomas@palmtrade.id	2026-12-01 13:11:31	$2y$12$JAxBQ//De./s6H3X99c59uZVzant2aoebA/qSl/g5b3pyZzb8sJAG	exporter	Indonesia	+62 21 5795 8822	PT Salim Ivomas Tbk	Sudirman Plaza Indofood Tower, Jakarta Selatan & Pelabuhan Tanjung Priok	approved	\N	2026-12-01 13:11:32	2026-12-01 20:45:08	id
1	PalmTrade Platform Admin	admin@palmtrade.id	2026-12-01 13:11:28	$2y$12$Wu54hfLC511BV5DMm.er6uA3/hxD5DYvKWvmdmDS2fMkPuf/6VFgC	admin	Indonesia	+62 21 5098 4410	PalmTrade Indonesia	Menara Palma Lt. 12, Jakarta Selatan, Indonesia	approved	\N	2026-12-01 13:11:29	2026-12-03 13:36:56	id
\.


--
-- Name: activity_logs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.activity_logs_id_seq', 77, true);


--
-- Name: bank_accounts_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.bank_accounts_id_seq', 2, true);


--
-- Name: businesses_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.businesses_id_seq', 5, true);


--
-- Name: categories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.categories_id_seq', 4, true);


--
-- Name: contact_messages_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.contact_messages_id_seq', 1, false);


--
-- Name: documents_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.documents_id_seq', 11, true);


--
-- Name: export_trackings_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.export_trackings_id_seq', 2, true);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: inquiries_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.inquiries_id_seq', 1, true);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.migrations_id_seq', 16, true);


--
-- Name: negotiations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.negotiations_id_seq', 1, true);


--
-- Name: order_documents_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.order_documents_id_seq', 1, true);


--
-- Name: orders_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.orders_id_seq', 1, true);


--
-- Name: payments_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.payments_id_seq', 1, true);


--
-- Name: products_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.products_id_seq', 6, true);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.users_id_seq', 7, true);


--
-- Name: activity_logs activity_logs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.activity_logs
    ADD CONSTRAINT activity_logs_pkey PRIMARY KEY (id);


--
-- Name: bank_accounts bank_accounts_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.bank_accounts
    ADD CONSTRAINT bank_accounts_pkey PRIMARY KEY (id);


--
-- Name: businesses businesses_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.businesses
    ADD CONSTRAINT businesses_pkey PRIMARY KEY (id);


--
-- Name: businesses businesses_slug_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.businesses
    ADD CONSTRAINT businesses_slug_unique UNIQUE (slug);


--
-- Name: businesses businesses_user_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.businesses
    ADD CONSTRAINT businesses_user_id_unique UNIQUE (user_id);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: categories categories_name_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.categories
    ADD CONSTRAINT categories_name_unique UNIQUE (name);


--
-- Name: categories categories_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.categories
    ADD CONSTRAINT categories_pkey PRIMARY KEY (id);


--
-- Name: categories categories_slug_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.categories
    ADD CONSTRAINT categories_slug_unique UNIQUE (slug);


--
-- Name: contact_messages contact_messages_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.contact_messages
    ADD CONSTRAINT contact_messages_pkey PRIMARY KEY (id);


--
-- Name: documents documents_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.documents
    ADD CONSTRAINT documents_pkey PRIMARY KEY (id);


--
-- Name: export_trackings export_trackings_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.export_trackings
    ADD CONSTRAINT export_trackings_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: inquiries inquiries_inquiry_number_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inquiries
    ADD CONSTRAINT inquiries_inquiry_number_unique UNIQUE (inquiry_number);


--
-- Name: inquiries inquiries_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inquiries
    ADD CONSTRAINT inquiries_pkey PRIMARY KEY (id);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: negotiations negotiations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.negotiations
    ADD CONSTRAINT negotiations_pkey PRIMARY KEY (id);


--
-- Name: order_documents order_documents_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.order_documents
    ADD CONSTRAINT order_documents_pkey PRIMARY KEY (id);


--
-- Name: orders orders_inquiry_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_inquiry_id_unique UNIQUE (inquiry_id);


--
-- Name: orders orders_invoice_number_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_invoice_number_unique UNIQUE (invoice_number);


--
-- Name: orders orders_negotiation_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_negotiation_id_unique UNIQUE (negotiation_id);


--
-- Name: orders orders_order_number_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_order_number_unique UNIQUE (order_number);


--
-- Name: orders orders_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_pkey PRIMARY KEY (id);


--
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- Name: payments payments_payment_number_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_payment_number_unique UNIQUE (payment_number);


--
-- Name: payments payments_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_pkey PRIMARY KEY (id);


--
-- Name: products products_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_pkey PRIMARY KEY (id);


--
-- Name: products products_sku_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_sku_unique UNIQUE (sku);


--
-- Name: products products_slug_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_slug_unique UNIQUE (slug);


--
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: activity_logs_action_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX activity_logs_action_index ON public.activity_logs USING btree (action);


--
-- Name: activity_logs_created_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX activity_logs_created_at_index ON public.activity_logs USING btree (created_at);


--
-- Name: activity_logs_subject_type_subject_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX activity_logs_subject_type_subject_id_index ON public.activity_logs USING btree (subject_type, subject_id);


--
-- Name: bank_accounts_is_active_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX bank_accounts_is_active_index ON public.bank_accounts USING btree (is_active);


--
-- Name: businesses_country_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX businesses_country_index ON public.businesses USING btree (country);


--
-- Name: businesses_verification_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX businesses_verification_status_index ON public.businesses USING btree (verification_status);


--
-- Name: cache_expiration_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cache_expiration_index ON public.cache USING btree (expiration);


--
-- Name: cache_locks_expiration_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX cache_locks_expiration_index ON public.cache_locks USING btree (expiration);


--
-- Name: categories_is_active_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX categories_is_active_index ON public.categories USING btree (is_active);


--
-- Name: contact_messages_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX contact_messages_status_index ON public.contact_messages USING btree (status);


--
-- Name: documents_business_id_verification_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX documents_business_id_verification_status_index ON public.documents USING btree (business_id, verification_status);


--
-- Name: documents_is_public_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX documents_is_public_index ON public.documents USING btree (is_public);


--
-- Name: documents_product_id_verification_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX documents_product_id_verification_status_index ON public.documents USING btree (product_id, verification_status);


--
-- Name: documents_verification_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX documents_verification_status_index ON public.documents USING btree (verification_status);


--
-- Name: export_trackings_order_id_tracking_date_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX export_trackings_order_id_tracking_date_index ON public.export_trackings USING btree (order_id, tracking_date);


--
-- Name: export_trackings_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX export_trackings_status_index ON public.export_trackings USING btree (status);


--
-- Name: export_trackings_tracking_date_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX export_trackings_tracking_date_index ON public.export_trackings USING btree (tracking_date);


--
-- Name: failed_jobs_connection_queue_failed_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX failed_jobs_connection_queue_failed_at_index ON public.failed_jobs USING btree (connection, queue, failed_at);


--
-- Name: inquiries_buyer_id_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX inquiries_buyer_id_status_index ON public.inquiries USING btree (buyer_id, status);


--
-- Name: inquiries_destination_country_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX inquiries_destination_country_index ON public.inquiries USING btree (destination_country);


--
-- Name: inquiries_exporter_id_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX inquiries_exporter_id_status_index ON public.inquiries USING btree (exporter_id, status);


--
-- Name: inquiries_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX inquiries_status_index ON public.inquiries USING btree (status);


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: negotiations_inquiry_id_version_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX negotiations_inquiry_id_version_index ON public.negotiations USING btree (inquiry_id, version);


--
-- Name: negotiations_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX negotiations_status_index ON public.negotiations USING btree (status);


--
-- Name: order_documents_order_id_document_type_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX order_documents_order_id_document_type_index ON public.order_documents USING btree (order_id, document_type);


--
-- Name: orders_buyer_id_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX orders_buyer_id_status_index ON public.orders USING btree (buyer_id, status);


--
-- Name: orders_exporter_id_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX orders_exporter_id_status_index ON public.orders USING btree (exporter_id, status);


--
-- Name: orders_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX orders_status_index ON public.orders USING btree (status);


--
-- Name: payments_one_verified_per_order; Type: INDEX; Schema: public; Owner: -
--

CREATE UNIQUE INDEX payments_one_verified_per_order ON public.payments USING btree (order_id) WHERE ((payment_status)::text = 'verified'::text);


--
-- Name: payments_order_id_payment_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX payments_order_id_payment_status_index ON public.payments USING btree (order_id, payment_status);


--
-- Name: payments_payment_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX payments_payment_status_index ON public.payments USING btree (payment_status);


--
-- Name: products_category_id_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX products_category_id_status_index ON public.products USING btree (category_id, status);


--
-- Name: products_exporter_id_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX products_exporter_id_status_index ON public.products USING btree (exporter_id, status);


--
-- Name: products_origin_country_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX products_origin_country_index ON public.products USING btree (origin_country);


--
-- Name: products_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX products_status_index ON public.products USING btree (status);


--
-- Name: products_verification_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX products_verification_status_index ON public.products USING btree (verification_status);


--
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- Name: users_country_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX users_country_index ON public.users USING btree (country);


--
-- Name: users_role_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX users_role_index ON public.users USING btree (role);


--
-- Name: users_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX users_status_index ON public.users USING btree (status);


--
-- Name: activity_logs activity_logs_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.activity_logs
    ADD CONSTRAINT activity_logs_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: businesses businesses_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.businesses
    ADD CONSTRAINT businesses_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: businesses businesses_verified_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.businesses
    ADD CONSTRAINT businesses_verified_by_foreign FOREIGN KEY (verified_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: documents documents_business_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.documents
    ADD CONSTRAINT documents_business_id_foreign FOREIGN KEY (business_id) REFERENCES public.businesses(id) ON DELETE CASCADE;


--
-- Name: documents documents_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.documents
    ADD CONSTRAINT documents_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE CASCADE;


--
-- Name: documents documents_uploaded_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.documents
    ADD CONSTRAINT documents_uploaded_by_foreign FOREIGN KEY (uploaded_by) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: documents documents_verified_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.documents
    ADD CONSTRAINT documents_verified_by_foreign FOREIGN KEY (verified_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: export_trackings export_trackings_order_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.export_trackings
    ADD CONSTRAINT export_trackings_order_id_foreign FOREIGN KEY (order_id) REFERENCES public.orders(id) ON DELETE CASCADE;


--
-- Name: export_trackings export_trackings_updated_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.export_trackings
    ADD CONSTRAINT export_trackings_updated_by_foreign FOREIGN KEY (updated_by) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: inquiries inquiries_buyer_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inquiries
    ADD CONSTRAINT inquiries_buyer_id_foreign FOREIGN KEY (buyer_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: inquiries inquiries_exporter_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inquiries
    ADD CONSTRAINT inquiries_exporter_id_foreign FOREIGN KEY (exporter_id) REFERENCES public.businesses(id) ON DELETE CASCADE;


--
-- Name: inquiries inquiries_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.inquiries
    ADD CONSTRAINT inquiries_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE CASCADE;


--
-- Name: negotiations negotiations_inquiry_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.negotiations
    ADD CONSTRAINT negotiations_inquiry_id_foreign FOREIGN KEY (inquiry_id) REFERENCES public.inquiries(id) ON DELETE CASCADE;


--
-- Name: negotiations negotiations_sender_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.negotiations
    ADD CONSTRAINT negotiations_sender_id_foreign FOREIGN KEY (sender_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: order_documents order_documents_order_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.order_documents
    ADD CONSTRAINT order_documents_order_id_foreign FOREIGN KEY (order_id) REFERENCES public.orders(id) ON DELETE CASCADE;


--
-- Name: order_documents order_documents_uploaded_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.order_documents
    ADD CONSTRAINT order_documents_uploaded_by_foreign FOREIGN KEY (uploaded_by) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: order_documents order_documents_verified_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.order_documents
    ADD CONSTRAINT order_documents_verified_by_foreign FOREIGN KEY (verified_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: orders orders_buyer_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_buyer_id_foreign FOREIGN KEY (buyer_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: orders orders_exporter_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_exporter_id_foreign FOREIGN KEY (exporter_id) REFERENCES public.businesses(id) ON DELETE CASCADE;


--
-- Name: orders orders_inquiry_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_inquiry_id_foreign FOREIGN KEY (inquiry_id) REFERENCES public.inquiries(id) ON DELETE CASCADE;


--
-- Name: orders orders_negotiation_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_negotiation_id_foreign FOREIGN KEY (negotiation_id) REFERENCES public.negotiations(id) ON DELETE SET NULL;


--
-- Name: orders orders_product_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.orders
    ADD CONSTRAINT orders_product_id_foreign FOREIGN KEY (product_id) REFERENCES public.products(id) ON DELETE CASCADE;


--
-- Name: payments payments_bank_account_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_bank_account_id_foreign FOREIGN KEY (bank_account_id) REFERENCES public.bank_accounts(id) ON DELETE SET NULL;


--
-- Name: payments payments_buyer_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_buyer_id_foreign FOREIGN KEY (buyer_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: payments payments_order_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_order_id_foreign FOREIGN KEY (order_id) REFERENCES public.orders(id) ON DELETE CASCADE;


--
-- Name: payments payments_verified_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.payments
    ADD CONSTRAINT payments_verified_by_foreign FOREIGN KEY (verified_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: products products_category_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_category_id_foreign FOREIGN KEY (category_id) REFERENCES public.categories(id) ON DELETE RESTRICT;


--
-- Name: products products_exporter_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_exporter_id_foreign FOREIGN KEY (exporter_id) REFERENCES public.businesses(id) ON DELETE CASCADE;


--
-- Name: products products_verified_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.products
    ADD CONSTRAINT products_verified_by_foreign FOREIGN KEY (verified_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- PostgreSQL database dump complete
--

