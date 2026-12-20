-- Database SIPKA (Sistem Informasi Pencatatan Kerusakan Aset)
-- Cara pakai: buat database kosong bernama sipka di pgAdmin,
-- klik kanan database sipka, pilih Query Tool, buka file ini, lalu tekan F5 (Execute).
-- Akun Super Admin: username superadmin, kata sandi superadmin123
-- Akun Admin: username admin, kata sandi admin123

--
-- PostgreSQL database dump
--


-- Dumped from database version 16.15 (Ubuntu 16.15-0ubuntu0.24.04.1)
-- Dumped by pg_dump version 16.15 (Ubuntu 16.15-0ubuntu0.24.04.1)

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
-- Name: aset; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.aset (
    id_aset integer NOT NULL,
    kode_aset character varying(30) NOT NULL,
    nama_aset character varying(100) NOT NULL,
    kategori character varying(50) NOT NULL,
    lokasi character varying(100) NOT NULL,
    kondisi character varying(20) DEFAULT 'Baik'::character varying NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone
);


--
-- Name: aset_id_aset_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.aset_id_aset_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: aset_id_aset_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.aset_id_aset_seq OWNED BY public.aset.id_aset;


--
-- Name: foto_kerusakan; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.foto_kerusakan (
    id_foto integer NOT NULL,
    id_kerusakan integer NOT NULL,
    nama_file character varying(255) NOT NULL,
    created_at timestamp without time zone
);


--
-- Name: foto_kerusakan_id_foto_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.foto_kerusakan_id_foto_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: foto_kerusakan_id_foto_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.foto_kerusakan_id_foto_seq OWNED BY public.foto_kerusakan.id_foto;


--
-- Name: kerusakan_aset; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.kerusakan_aset (
    id_kerusakan integer NOT NULL,
    id_aset integer NOT NULL,
    id_user integer NOT NULL,
    jenis_kerusakan character varying(50) NOT NULL,
    deskripsi text NOT NULL,
    tanggal_kerusakan date NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone
);


--
-- Name: kerusakan_aset_id_kerusakan_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.kerusakan_aset_id_kerusakan_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: kerusakan_aset_id_kerusakan_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.kerusakan_aset_id_kerusakan_seq OWNED BY public.kerusakan_aset.id_kerusakan;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.migrations (
    id bigint NOT NULL,
    version character varying(255) NOT NULL,
    class character varying(255) NOT NULL,
    "group" character varying(255) NOT NULL,
    namespace character varying(255) NOT NULL,
    "time" integer NOT NULL,
    batch integer NOT NULL
);


--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.migrations_id_seq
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
-- Name: users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.users (
    id_user integer NOT NULL,
    nama character varying(100) NOT NULL,
    username character varying(50) NOT NULL,
    password character varying(255) NOT NULL,
    created_at timestamp without time zone,
    updated_at timestamp without time zone,
    role character varying(20) DEFAULT 'admin'::character varying NOT NULL
);


--
-- Name: users_id_user_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.users_id_user_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: users_id_user_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.users_id_user_seq OWNED BY public.users.id_user;


--
-- Name: aset id_aset; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.aset ALTER COLUMN id_aset SET DEFAULT nextval('public.aset_id_aset_seq'::regclass);


--
-- Name: foto_kerusakan id_foto; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.foto_kerusakan ALTER COLUMN id_foto SET DEFAULT nextval('public.foto_kerusakan_id_foto_seq'::regclass);


--
-- Name: kerusakan_aset id_kerusakan; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.kerusakan_aset ALTER COLUMN id_kerusakan SET DEFAULT nextval('public.kerusakan_aset_id_kerusakan_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: users id_user; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users ALTER COLUMN id_user SET DEFAULT nextval('public.users_id_user_seq'::regclass);


--
-- Data for Name: aset; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (1, 'AST-001', 'Laptop Lenovo ThinkPad E14', 'Elektronik', 'Ruang Backend', 'Rusak Ringan', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (2, 'AST-002', 'Laptop ASUS VivoBook 14', 'Elektronik', 'Ruang Backend', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (3, 'AST-003', 'PC Rakitan Core i5', 'Elektronik', 'Ruang Frontend', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (4, 'AST-004', 'Monitor LG 24 inci', 'Elektronik', 'Ruang Frontend', 'Rusak Ringan', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (5, 'AST-005', 'Printer Epson L3210', 'Elektronik', 'Ruang Administrasi', 'Rusak Berat', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (6, 'AST-006', 'Router TP-Link Archer C6', 'Jaringan', 'Ruang Server', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (7, 'AST-007', 'AC Panasonic 1 PK', 'Elektronik', 'Ruang Rapat', 'Dalam Perbaikan', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (8, 'AST-008', 'Kursi Kerja Ergonomis', 'Furnitur', 'Ruang Backend', 'Rusak Ringan', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (9, 'AST-009', 'Meja Kerja Kayu', 'Furnitur', 'Ruang Frontend', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (10, 'AST-010', 'Proyektor Epson EB-X51', 'Elektronik', 'Ruang Rapat', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (11, 'AST-011', 'Laptop Lenovo IdeaPad Slim 3', 'Elektronik', 'Ruang Backend', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (12, 'AST-012', 'Laptop Acer Aspire 5', 'Elektronik', 'Ruang Frontend', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (13, 'AST-013', 'Laptop HP 14s', 'Elektronik', 'Ruang Frontend', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (14, 'AST-014', 'Monitor Samsung 22 inci', 'Elektronik', 'Ruang Backend', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (15, 'AST-015', 'Monitor Samsung 22 inci', 'Elektronik', 'Ruang Backend', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (16, 'AST-016', 'Monitor LG 24 inci', 'Elektronik', 'Ruang Backend', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (17, 'AST-017', 'Keyboard Logitech K120', 'Peralatan Kantor', 'Ruang Backend', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (18, 'AST-018', 'Mouse Logitech M90', 'Peralatan Kantor', 'Ruang Backend', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (19, 'AST-019', 'Keyboard Logitech K120', 'Peralatan Kantor', 'Ruang Frontend', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (20, 'AST-020', 'Mouse Logitech M90', 'Peralatan Kantor', 'Ruang Frontend', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (21, 'AST-021', 'Switch TP-Link 8 Port', 'Jaringan', 'Ruang Server', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (22, 'AST-022', 'Access Point Ubiquiti UniFi', 'Jaringan', 'Ruang Rapat', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (23, 'AST-023', 'Access Point Ubiquiti UniFi', 'Jaringan', 'Ruang Backend', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (24, 'AST-024', 'UPS APC 1200VA', 'Elektronik', 'Ruang Server', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (25, 'AST-025', 'UPS APC 650VA', 'Elektronik', 'Ruang Administrasi', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (26, 'AST-026', 'Printer Canon PIXMA G2020', 'Elektronik', 'Ruang Administrasi', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (27, 'AST-027', 'Scanner Epson DS-410', 'Elektronik', 'Ruang Administrasi', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (28, 'AST-028', 'Dispenser Air Miyako', 'Elektronik', 'Pantri', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (29, 'AST-029', 'Kulkas Sharp 1 Pintu', 'Elektronik', 'Pantri', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (30, 'AST-030', 'AC Daikin 1 PK', 'Elektronik', 'Ruang Backend', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (31, 'AST-031', 'AC Daikin 1 PK', 'Elektronik', 'Ruang Frontend', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (32, 'AST-032', 'Kursi Kerja Ergonomis', 'Furnitur', 'Ruang Frontend', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (33, 'AST-033', 'Kursi Kerja Ergonomis', 'Furnitur', 'Ruang Frontend', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (34, 'AST-034', 'Kursi Rapat', 'Furnitur', 'Ruang Rapat', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (35, 'AST-035', 'Kursi Rapat', 'Furnitur', 'Ruang Rapat', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (36, 'AST-036', 'Meja Rapat Panjang', 'Furnitur', 'Ruang Rapat', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (37, 'AST-037', 'Meja Kerja Kayu', 'Furnitur', 'Ruang Backend', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (38, 'AST-038', 'Meja Kerja Kayu', 'Furnitur', 'Ruang Administrasi', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (39, 'AST-039', 'Lemari Arsip Besi', 'Furnitur', 'Ruang Administrasi', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (40, 'AST-040', 'Papan Tulis Kaca', 'Peralatan Kantor', 'Ruang Rapat', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (41, 'AST-041', 'Layar Proyektor 70 inci', 'Peralatan Kantor', 'Ruang Rapat', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (42, 'AST-042', 'Kamera Web Logitech C270', 'Elektronik', 'Ruang Rapat', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (43, 'AST-043', 'Speaker Rapat Jabra', 'Elektronik', 'Ruang Rapat', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (44, 'AST-044', 'Server Rakitan Xeon', 'Elektronik', 'Ruang Server', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (45, 'AST-045', 'Rak Server 12U', 'Jaringan', 'Ruang Server', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (46, 'AST-046', 'Modem ISP', 'Jaringan', 'Ruang Server', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (47, 'AST-047', 'Stopkontak Tower', 'Peralatan Kantor', 'Ruang Backend', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');
INSERT INTO public.aset (id_aset, kode_aset, nama_aset, kategori, lokasi, kondisi, created_at, updated_at) VALUES (48, 'AST-048', 'Dispenser Sabun Otomatis', 'Peralatan Kantor', 'Toilet', 'Baik', '2026-12-19 12:05:57', '2026-12-19 12:05:57');


--
-- Data for Name: foto_kerusakan; Type: TABLE DATA; Schema: public; Owner: -
--



--
-- Data for Name: kerusakan_aset; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.kerusakan_aset (id_kerusakan, id_aset, id_user, jenis_kerusakan, deskripsi, tanggal_kerusakan, created_at, updated_at) VALUES (1, 5, 2, 'Perangkat Keras', 'Tinta tidak keluar pada warna hitam', '2026-07-08', '2026-07-08 10:00:00', '2026-07-08 10:00:00');
INSERT INTO public.kerusakan_aset (id_kerusakan, id_aset, id_user, jenis_kerusakan, deskripsi, tanggal_kerusakan, created_at, updated_at) VALUES (2, 6, 2, 'Jaringan', 'Koneksi internet sering terputus', '2026-07-15', '2026-07-15 10:00:00', '2026-07-15 10:00:00');
INSERT INTO public.kerusakan_aset (id_kerusakan, id_aset, id_user, jenis_kerusakan, deskripsi, tanggal_kerusakan, created_at, updated_at) VALUES (3, 1, 2, 'Perangkat Lunak', 'Sistem operasi gagal memuat setelah pembaruan', '2026-07-22', '2026-07-22 10:00:00', '2026-07-22 10:00:00');
INSERT INTO public.kerusakan_aset (id_kerusakan, id_aset, id_user, jenis_kerusakan, deskripsi, tanggal_kerusakan, created_at, updated_at) VALUES (4, 4, 2, 'Perangkat Keras', 'Layar berkedip saat dinyalakan', '2026-07-30', '2026-07-30 10:00:00', '2026-07-30 10:00:00');
INSERT INTO public.kerusakan_aset (id_kerusakan, id_aset, id_user, jenis_kerusakan, deskripsi, tanggal_kerusakan, created_at, updated_at) VALUES (5, 8, 2, 'Fisik', 'Roda kursi patah satu buah', '2026-08-07', '2026-08-07 10:00:00', '2026-08-07 10:00:00');
INSERT INTO public.kerusakan_aset (id_kerusakan, id_aset, id_user, jenis_kerusakan, deskripsi, tanggal_kerusakan, created_at, updated_at) VALUES (6, 1, 2, 'Perangkat Keras', 'Beberapa tombol keyboard tidak berfungsi', '2026-08-14', '2026-08-14 10:00:00', '2026-08-14 10:00:00');
INSERT INTO public.kerusakan_aset (id_kerusakan, id_aset, id_user, jenis_kerusakan, deskripsi, tanggal_kerusakan, created_at, updated_at) VALUES (7, 7, 2, 'Kelistrikan', 'AC tidak dingin dan mengeluarkan bunyi berisik', '2026-08-21', '2026-08-21 10:00:00', '2026-08-21 10:00:00');
INSERT INTO public.kerusakan_aset (id_kerusakan, id_aset, id_user, jenis_kerusakan, deskripsi, tanggal_kerusakan, created_at, updated_at) VALUES (8, 5, 2, 'Perangkat Keras', 'Kertas sering macet dan hasil cetak bergaris', '2026-08-28', '2026-08-28 10:00:00', '2026-08-28 10:00:00');


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.migrations (id, version, class, "group", namespace, "time", batch) VALUES (16, '2026-07-01-000001', 'App\Database\Migrations\CreateUsers', 'default', 'App', 1797656757, 1);
INSERT INTO public.migrations (id, version, class, "group", namespace, "time", batch) VALUES (17, '2026-07-01-000002', 'App\Database\Migrations\CreateAset', 'default', 'App', 1797656757, 1);
INSERT INTO public.migrations (id, version, class, "group", namespace, "time", batch) VALUES (18, '2026-07-01-000003', 'App\Database\Migrations\CreateKerusakanAset', 'default', 'App', 1797656757, 1);
INSERT INTO public.migrations (id, version, class, "group", namespace, "time", batch) VALUES (19, '2026-07-01-000004', 'App\Database\Migrations\CreateFotoKerusakan', 'default', 'App', 1797656757, 1);
INSERT INTO public.migrations (id, version, class, "group", namespace, "time", batch) VALUES (20, '2026-07-01-000005', 'App\Database\Migrations\AddRoleToUsers', 'default', 'App', 1797656757, 1);


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: -
--

INSERT INTO public.users (id_user, nama, username, password, created_at, updated_at, role) VALUES (1, 'Super Admin', 'superadmin', '$2y$10$BGLYJBl8oNtHd0qQM4sEYuRbO7KCNJShdbDK6rs4nKMRpPkgW7YHm', '2026-12-19 12:05:57', '2026-12-19 12:05:57', 'superadmin');
INSERT INTO public.users (id_user, nama, username, password, created_at, updated_at, role) VALUES (2, 'Administrator', 'admin', '$2y$10$eLJBE/AKAXsYzQhPlsyb9eUBfQaRV0aWUmzLZjz4cDC72hi.WpkqK', '2026-12-19 12:05:57', '2026-12-19 12:05:57', 'admin');


--
-- Name: aset_id_aset_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.aset_id_aset_seq', 48, true);


--
-- Name: foto_kerusakan_id_foto_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.foto_kerusakan_id_foto_seq', 1, false);


--
-- Name: kerusakan_aset_id_kerusakan_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.kerusakan_aset_id_kerusakan_seq', 8, true);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.migrations_id_seq', 20, true);


--
-- Name: users_id_user_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.users_id_user_seq', 2, true);


--
-- Name: aset aset_kode_aset; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.aset
    ADD CONSTRAINT aset_kode_aset UNIQUE (kode_aset);


--
-- Name: aset pk_aset; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.aset
    ADD CONSTRAINT pk_aset PRIMARY KEY (id_aset);


--
-- Name: foto_kerusakan pk_foto_kerusakan; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.foto_kerusakan
    ADD CONSTRAINT pk_foto_kerusakan PRIMARY KEY (id_foto);


--
-- Name: kerusakan_aset pk_kerusakan_aset; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.kerusakan_aset
    ADD CONSTRAINT pk_kerusakan_aset PRIMARY KEY (id_kerusakan);


--
-- Name: migrations pk_migrations; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT pk_migrations PRIMARY KEY (id);


--
-- Name: users pk_users; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT pk_users PRIMARY KEY (id_user);


--
-- Name: users users_username; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_username UNIQUE (username);


--
-- Name: foto_kerusakan_id_kerusakan; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX foto_kerusakan_id_kerusakan ON public.foto_kerusakan USING btree (id_kerusakan);


--
-- Name: kerusakan_aset_id_aset; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX kerusakan_aset_id_aset ON public.kerusakan_aset USING btree (id_aset);


--
-- Name: foto_kerusakan foto_kerusakan_id_kerusakan_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.foto_kerusakan
    ADD CONSTRAINT foto_kerusakan_id_kerusakan_foreign FOREIGN KEY (id_kerusakan) REFERENCES public.kerusakan_aset(id_kerusakan) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- Name: kerusakan_aset kerusakan_aset_id_aset_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.kerusakan_aset
    ADD CONSTRAINT kerusakan_aset_id_aset_foreign FOREIGN KEY (id_aset) REFERENCES public.aset(id_aset) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: kerusakan_aset kerusakan_aset_id_user_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.kerusakan_aset
    ADD CONSTRAINT kerusakan_aset_id_user_foreign FOREIGN KEY (id_user) REFERENCES public.users(id_user) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- PostgreSQL database dump complete
--


-- Supabase: kunci tabel dari Data API publik (anon key).
-- Aplikasi SIPKA terhubung sebagai user postgres (pemilik tabel), jadi tetap bisa membaca dan menulis.
ALTER TABLE public.users ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.aset ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.kerusakan_aset ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.foto_kerusakan ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.migrations ENABLE ROW LEVEL SECURITY;
