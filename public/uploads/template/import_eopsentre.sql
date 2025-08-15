--
-- haminassQL database dump
--

-- Dumped from database version 14.18 (Ubuntu 14.18-0ubuntu0.22.04.1)
-- Dumped by pg_dump version 14.18 (Ubuntu 14.18-0ubuntu0.22.04.1)

--SET statement_timeout = 0;
--SET lock_timeout = 0;
--SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
--SET row_security = off;

SET default_tablespace = '';

--SET default_table_access_method = heap;

--
-- Name: activity_log; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.activity_log (
    id bigint NOT NULL,
    log_name character varying(255),
    description text NOT NULL,
    subject_type character varying(255),
    subject_id bigint,
    causer_type character varying(255),
    causer_id bigint,
    properties json,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    event character varying(255),
    batch_uuid uuid
);


ALTER TABLE public.activity_log OWNER TO haminass;

--
-- Name: activity_log_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.activity_log_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.activity_log_id_seq OWNER TO haminass;

--
-- Name: activity_log_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.activity_log_id_seq OWNED BY public.activity_log.id;


--
-- Name: admin_hierarchies; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.admin_hierarchies (
    admin_hierarchy_id character varying(10) NOT NULL,
    uuid uuid NOT NULL,
    admin_hierarchy_name character varying(150) NOT NULL,
    parent_id character varying(10),
    is_working_area boolean DEFAULT false NOT NULL,
    created_by bigint NOT NULL,
    organization_id bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.admin_hierarchies OWNER TO haminass;

--
-- Name: advance_salary_request_comments; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.advance_salary_request_comments (
    adv_sala_requ_comment_id bigint NOT NULL,
    uuid uuid NOT NULL,
    advance_salary_request_id bigint,
    app_comment character varying(255),
    adv_sala_req_path_id bigint,
    sequence integer,
    permision_name character varying(255),
    status character varying(255) NOT NULL,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.advance_salary_request_comments OWNER TO haminass;

--
-- Name: advance_salary_request_comments_adv_sala_requ_comment_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.advance_salary_request_comments_adv_sala_requ_comment_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.advance_salary_request_comments_adv_sala_requ_comment_id_seq OWNER TO haminass;

--
-- Name: advance_salary_request_comments_adv_sala_requ_comment_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.advance_salary_request_comments_adv_sala_requ_comment_id_seq OWNED BY public.advance_salary_request_comments.adv_sala_requ_comment_id;


--
-- Name: advance_salary_request_paths; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.advance_salary_request_paths (
    adv_sala_req_path_id bigint NOT NULL,
    uuid uuid NOT NULL,
    permision_name character varying(255) NOT NULL,
    sequence integer NOT NULL,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.advance_salary_request_paths OWNER TO haminass;

--
-- Name: advance_salary_request_paths_adv_sala_req_path_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.advance_salary_request_paths_adv_sala_req_path_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.advance_salary_request_paths_adv_sala_req_path_id_seq OWNER TO haminass;

--
-- Name: advance_salary_request_paths_adv_sala_req_path_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.advance_salary_request_paths_adv_sala_req_path_id_seq OWNED BY public.advance_salary_request_paths.adv_sala_req_path_id;


--
-- Name: advance_salary_requests; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.advance_salary_requests (
    advance_salary_request_id bigint NOT NULL,
    uuid uuid NOT NULL,
    request_month character varying(255) NOT NULL,
    request_year character varying(255) NOT NULL,
    app_comment character varying(255),
    staff_salary_scale_id bigint NOT NULL,
    user_hierarche_id bigint NOT NULL,
    staff_id bigint NOT NULL,
    request_file character varying(255),
    upload_type_id bigint,
    adv_sala_req_path_id bigint NOT NULL,
    sequence integer,
    permision_name character varying(255),
    status character varying(255) NOT NULL,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.advance_salary_requests OWNER TO haminass;

--
-- Name: advance_salary_requests_advance_salary_request_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.advance_salary_requests_advance_salary_request_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.advance_salary_requests_advance_salary_request_id_seq OWNER TO haminass;

--
-- Name: advance_salary_requests_advance_salary_request_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.advance_salary_requests_advance_salary_request_id_seq OWNED BY public.advance_salary_requests.advance_salary_request_id;


--
-- Name: adver_positions; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.adver_positions (
    advert_position_id bigint NOT NULL,
    uuid uuid NOT NULL,
    position_name character varying(255) NOT NULL,
    advertisement_id bigint,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.adver_positions OWNER TO haminass;

--
-- Name: adver_positions_advert_position_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.adver_positions_advert_position_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.adver_positions_advert_position_id_seq OWNER TO haminass;

--
-- Name: adver_positions_advert_position_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.adver_positions_advert_position_id_seq OWNED BY public.adver_positions.advert_position_id;


--
-- Name: advertisement_programs; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.advertisement_programs (
    advert_program_id bigint NOT NULL,
    uuid uuid NOT NULL,
    programs_id bigint NOT NULL,
    advertisement_id bigint,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.advertisement_programs OWNER TO haminass;

--
-- Name: advertisement_programs_advert_program_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.advertisement_programs_advert_program_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.advertisement_programs_advert_program_id_seq OWNER TO haminass;

--
-- Name: advertisement_programs_advert_program_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.advertisement_programs_advert_program_id_seq OWNED BY public.advertisement_programs.advert_program_id;


--
-- Name: advertisements; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.advertisements (
    advertisement_id bigint NOT NULL,
    uuid uuid NOT NULL,
    advertisement_name character varying(255) NOT NULL,
    description text NOT NULL,
    start_date date NOT NULL,
    expire_date date NOT NULL,
    is_training boolean DEFAULT false NOT NULL,
    is_published boolean DEFAULT false NOT NULL,
    organization_id bigint,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.advertisements OWNER TO haminass;

--
-- Name: advertisements_advertisement_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.advertisements_advertisement_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.advertisements_advertisement_id_seq OWNER TO haminass;

--
-- Name: advertisements_advertisement_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.advertisements_advertisement_id_seq OWNED BY public.advertisements.advertisement_id;


--
-- Name: applicant_advert_attachments; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.applicant_advert_attachments (
    applicant_advert_attach_id bigint NOT NULL,
    uuid uuid NOT NULL,
    applicant_advert_id bigint,
    advertisement_id bigint,
    applicant_id bigint,
    app_file_name character varying(255),
    upload_type_id bigint,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.applicant_advert_attachments OWNER TO haminass;

--
-- Name: applicant_advert_attachments_applicant_advert_attach_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.applicant_advert_attachments_applicant_advert_attach_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.applicant_advert_attachments_applicant_advert_attach_id_seq OWNER TO haminass;

--
-- Name: applicant_advert_attachments_applicant_advert_attach_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.applicant_advert_attachments_applicant_advert_attach_id_seq OWNED BY public.applicant_advert_attachments.applicant_advert_attach_id;


--
-- Name: applicant_advertisements; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.applicant_advertisements (
    applicant_advert_id bigint NOT NULL,
    uuid uuid NOT NULL,
    advertisement_id bigint,
    applicant_id bigint,
    programs_id bigint,
    app_status character varying(255) NOT NULL,
    created_by bigint,
    forward_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.applicant_advertisements OWNER TO haminass;

--
-- Name: applicant_advertisements_applicant_advert_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.applicant_advertisements_applicant_advert_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.applicant_advertisements_applicant_advert_id_seq OWNER TO haminass;

--
-- Name: applicant_advertisements_applicant_advert_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.applicant_advertisements_applicant_advert_id_seq OWNED BY public.applicant_advertisements.applicant_advert_id;


--
-- Name: applicant_exams; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.applicant_exams (
    applicant_exam_id bigint NOT NULL,
    uuid uuid NOT NULL,
    exam_remak integer,
    exam_date date,
    exam_comment character varying(255),
    exam_status character varying(255) NOT NULL,
    applicant_advert_id bigint NOT NULL,
    applicant_id bigint,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.applicant_exams OWNER TO haminass;

--
-- Name: applicant_exams_applicant_exam_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.applicant_exams_applicant_exam_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.applicant_exams_applicant_exam_id_seq OWNER TO haminass;

--
-- Name: applicant_exams_applicant_exam_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.applicant_exams_applicant_exam_id_seq OWNED BY public.applicant_exams.applicant_exam_id;


--
-- Name: applicants; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.applicants (
    applicant_id bigint NOT NULL,
    uuid uuid NOT NULL,
    first_name character varying(255) NOT NULL,
    middle_name character varying(255) NOT NULL,
    last_name character varying(255) NOT NULL,
    address character varying(255),
    gender character varying(255) NOT NULL,
    phone_no character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.applicants OWNER TO haminass;

--
-- Name: applicants_applicant_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.applicants_applicant_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.applicants_applicant_id_seq OWNER TO haminass;

--
-- Name: applicants_applicant_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.applicants_applicant_id_seq OWNED BY public.applicants.applicant_id;


--
-- Name: asset_attachments; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.asset_attachments (
    asset_attachment_id bigint NOT NULL,
    uuid uuid NOT NULL,
    file_name character varying(255) NOT NULL,
    upload_type_id bigint,
    asset_registration_id bigint NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.asset_attachments OWNER TO haminass;

--
-- Name: asset_attachments_asset_attachment_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.asset_attachments_asset_attachment_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.asset_attachments_asset_attachment_id_seq OWNER TO haminass;

--
-- Name: asset_attachments_asset_attachment_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.asset_attachments_asset_attachment_id_seq OWNED BY public.asset_attachments.asset_attachment_id;


--
-- Name: asset_buyers; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.asset_buyers (
    asset_buyer_id bigint NOT NULL,
    uuid uuid NOT NULL,
    first_name character varying(255) NOT NULL,
    middle_name character varying(255) NOT NULL,
    last_name character varying(255) NOT NULL,
    address character varying(255),
    gender character varying(255) NOT NULL,
    phone_no character varying(255) NOT NULL,
    sale_file_name character varying(255),
    upload_type_id bigint,
    asset_registration_id bigint NOT NULL,
    price_cost numeric(10,2),
    sold_date date NOT NULL,
    sale_comment text NOT NULL,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.asset_buyers OWNER TO haminass;

--
-- Name: asset_buyers_asset_buyer_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.asset_buyers_asset_buyer_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.asset_buyers_asset_buyer_id_seq OWNER TO haminass;

--
-- Name: asset_buyers_asset_buyer_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.asset_buyers_asset_buyer_id_seq OWNED BY public.asset_buyers.asset_buyer_id;


--
-- Name: asset_conditions; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.asset_conditions (
    asset_condition_id bigint NOT NULL,
    uuid uuid NOT NULL,
    start_date date DEFAULT CURRENT_DATE NOT NULL,
    condition_id bigint NOT NULL,
    asset_registration_id bigint NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.asset_conditions OWNER TO haminass;

--
-- Name: asset_conditions_asset_condition_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.asset_conditions_asset_condition_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.asset_conditions_asset_condition_id_seq OWNER TO haminass;

--
-- Name: asset_conditions_asset_condition_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.asset_conditions_asset_condition_id_seq OWNED BY public.asset_conditions.asset_condition_id;


--
-- Name: asset_departments; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.asset_departments (
    asset_department_id bigint NOT NULL,
    uuid uuid NOT NULL,
    start_date date DEFAULT CURRENT_DATE NOT NULL,
    asset_registration_id bigint NOT NULL,
    admin_hierarchy_id character varying(10) NOT NULL,
    receive_comment character varying(255) NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.asset_departments OWNER TO haminass;

--
-- Name: asset_departments_asset_department_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.asset_departments_asset_department_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.asset_departments_asset_department_id_seq OWNER TO haminass;

--
-- Name: asset_departments_asset_department_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.asset_departments_asset_department_id_seq OWNED BY public.asset_departments.asset_department_id;


--
-- Name: asset_link_devices; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.asset_link_devices (
    asset_link_device_id bigint NOT NULL,
    uuid uuid NOT NULL,
    link_device bigint NOT NULL,
    asset_registration_id bigint NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.asset_link_devices OWNER TO haminass;

--
-- Name: asset_link_devices_asset_link_device_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.asset_link_devices_asset_link_device_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.asset_link_devices_asset_link_device_id_seq OWNER TO haminass;

--
-- Name: asset_link_devices_asset_link_device_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.asset_link_devices_asset_link_device_id_seq OWNED BY public.asset_link_devices.asset_link_device_id;


--
-- Name: asset_maintenances; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.asset_maintenances (
    asset_maintenance_id bigint NOT NULL,
    uuid uuid NOT NULL,
    maintenance_date date NOT NULL,
    next_maint_date date NOT NULL,
    maintenances_cost numeric(10,2),
    file_name character varying(255),
    maint_class character varying(255),
    upload_type_id bigint,
    condition_id bigint NOT NULL,
    description text NOT NULL,
    replaceable_device character varying(255),
    asset_registration_id bigint NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.asset_maintenances OWNER TO haminass;

--
-- Name: asset_maintenances_asset_maintenance_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.asset_maintenances_asset_maintenance_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.asset_maintenances_asset_maintenance_id_seq OWNER TO haminass;

--
-- Name: asset_maintenances_asset_maintenance_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.asset_maintenances_asset_maintenance_id_seq OWNED BY public.asset_maintenances.asset_maintenance_id;


--
-- Name: asset_registrations; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.asset_registrations (
    asset_registration_id bigint NOT NULL,
    uuid uuid NOT NULL,
    serial_number character varying(255) NOT NULL,
    salvage_value numeric(10,2),
    useful_life integer,
    registration_number character varying(255) NOT NULL,
    purchase_cost numeric(10,2),
    is_external_device boolean DEFAULT false NOT NULL,
    has_external_device boolean DEFAULT false NOT NULL,
    is_rental boolean DEFAULT false NOT NULL,
    unit character varying(255),
    purchase_date date DEFAULT CURRENT_DATE NOT NULL,
    warrant_end_date date,
    return_date date,
    return_office character varying(255) NOT NULL,
    asset_description text,
    asset_type_id bigint NOT NULL,
    fund_source_id bigint NOT NULL,
    vendor_id bigint NOT NULL,
    warrant_document character varying(255),
    upload_type_id bigint,
    depreciation_type_id bigint,
    asset_id bigint NOT NULL,
    project_id bigint NOT NULL,
    organization_id bigint NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.asset_registrations OWNER TO haminass;

--
-- Name: asset_registrations_asset_registration_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.asset_registrations_asset_registration_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.asset_registrations_asset_registration_id_seq OWNER TO haminass;

--
-- Name: asset_registrations_asset_registration_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.asset_registrations_asset_registration_id_seq OWNED BY public.asset_registrations.asset_registration_id;


--
-- Name: asset_specifications; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.asset_specifications (
    asset_specification_id bigint NOT NULL,
    uuid uuid NOT NULL,
    ram_capacity character varying(255) NOT NULL,
    disk_capacity character varying(255) NOT NULL,
    cpu_capacity character varying(255) NOT NULL,
    asset_registration_id bigint NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.asset_specifications OWNER TO haminass;

--
-- Name: asset_specifications_asset_specification_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.asset_specifications_asset_specification_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.asset_specifications_asset_specification_id_seq OWNER TO haminass;

--
-- Name: asset_specifications_asset_specification_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.asset_specifications_asset_specification_id_seq OWNED BY public.asset_specifications.asset_specification_id;


--
-- Name: asset_types; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.asset_types (
    asset_type_id bigint NOT NULL,
    uuid uuid NOT NULL,
    type_name character varying(255) NOT NULL,
    type_code character varying(255) NOT NULL,
    parent_id bigint,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.asset_types OWNER TO haminass;

--
-- Name: asset_types_asset_type_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.asset_types_asset_type_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.asset_types_asset_type_id_seq OWNER TO haminass;

--
-- Name: asset_types_asset_type_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.asset_types_asset_type_id_seq OWNED BY public.asset_types.asset_type_id;


--
-- Name: assets; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.assets (
    asset_id bigint NOT NULL,
    uuid uuid NOT NULL,
    asset_name character varying(255) NOT NULL,
    model_number character varying(255) NOT NULL,
    asset_category character varying(255),
    asset_type_id bigint NOT NULL,
    organization_id bigint,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.assets OWNER TO haminass;

--
-- Name: assets_asset_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.assets_asset_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.assets_asset_id_seq OWNER TO haminass;

--
-- Name: assets_asset_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.assets_asset_id_seq OWNED BY public.assets.asset_id;


--
-- Name: banks; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.banks (
    bank_id bigint NOT NULL,
    uuid uuid NOT NULL,
    bank_name character varying(150) NOT NULL,
    abraviation character varying(30) NOT NULL,
    bank_email character varying(30) NOT NULL,
    bank_phone_no character varying(12) NOT NULL,
    location_id character varying(255),
    bank_logo character varying(255),
    parent_id bigint,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.banks OWNER TO haminass;

--
-- Name: banks_bank_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.banks_bank_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.banks_bank_id_seq OWNER TO haminass;

--
-- Name: banks_bank_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.banks_bank_id_seq OWNED BY public.banks.bank_id;


--
-- Name: conditions; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.conditions (
    condition_id bigint NOT NULL,
    uuid uuid NOT NULL,
    condition_name character varying(255) NOT NULL,
    condition_code character varying(255) NOT NULL,
    for_software boolean DEFAULT false NOT NULL,
    organization_id bigint,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.conditions OWNER TO haminass;

--
-- Name: conditions_condition_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.conditions_condition_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.conditions_condition_id_seq OWNER TO haminass;

--
-- Name: conditions_condition_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.conditions_condition_id_seq OWNED BY public.conditions.condition_id;


--
-- Name: confidential_documents; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.confidential_documents (
    confidential_document_id bigint NOT NULL,
    uuid uuid NOT NULL,
    file_name character varying(255) NOT NULL,
    app_comment character varying(255) NOT NULL,
    status character varying(30) NOT NULL,
    upload_type_id bigint,
    forwaard_to bigint,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.confidential_documents OWNER TO haminass;

--
-- Name: confidential_documents_confidential_document_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.confidential_documents_confidential_document_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.confidential_documents_confidential_document_id_seq OWNER TO haminass;

--
-- Name: confidential_documents_confidential_document_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.confidential_documents_confidential_document_id_seq OWNED BY public.confidential_documents.confidential_document_id;


--
-- Name: depreciation_types; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.depreciation_types (
    depreciation_type_id bigint NOT NULL,
    uuid uuid NOT NULL,
    depreciation_name character varying(255) NOT NULL,
    description character varying(255) NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.depreciation_types OWNER TO haminass;

--
-- Name: depreciation_types_depreciation_type_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.depreciation_types_depreciation_type_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.depreciation_types_depreciation_type_id_seq OWNER TO haminass;

--
-- Name: depreciation_types_depreciation_type_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.depreciation_types_depreciation_type_id_seq OWNED BY public.depreciation_types.depreciation_type_id;


--
-- Name: education_levels; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.education_levels (
    education_level_id bigint NOT NULL,
    uuid uuid NOT NULL,
    education_level_name character varying(30) NOT NULL,
    education_level_code character varying(10) NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.education_levels OWNER TO haminass;

--
-- Name: education_levels_education_level_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.education_levels_education_level_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.education_levels_education_level_id_seq OWNER TO haminass;

--
-- Name: education_levels_education_level_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.education_levels_education_level_id_seq OWNED BY public.education_levels.education_level_id;


--
-- Name: employment_types; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.employment_types (
    employment_type_id bigint NOT NULL,
    uuid uuid NOT NULL,
    employment_type_name character varying(150) NOT NULL,
    employment_type_code character varying(10) NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.employment_types OWNER TO haminass;

--
-- Name: employment_types_employment_type_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.employment_types_employment_type_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.employment_types_employment_type_id_seq OWNER TO haminass;

--
-- Name: employment_types_employment_type_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.employment_types_employment_type_id_seq OWNED BY public.employment_types.employment_type_id;


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection text NOT NULL,
    queue text NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE public.failed_jobs OWNER TO haminass;

--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.failed_jobs_id_seq OWNER TO haminass;

--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: fund_source_types; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.fund_source_types (
    fund_source_type_id bigint NOT NULL,
    uuid uuid NOT NULL,
    type_name character varying(255) NOT NULL,
    type_name_code character varying(255) NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.fund_source_types OWNER TO haminass;

--
-- Name: fund_source_types_fund_source_type_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.fund_source_types_fund_source_type_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.fund_source_types_fund_source_type_id_seq OWNER TO haminass;

--
-- Name: fund_source_types_fund_source_type_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.fund_source_types_fund_source_type_id_seq OWNED BY public.fund_source_types.fund_source_type_id;


--
-- Name: fund_sources; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.fund_sources (
    fund_source_id bigint NOT NULL,
    uuid uuid NOT NULL,
    source_name character varying(255) NOT NULL,
    source_email character varying(255) NOT NULL,
    source_phone_number character varying(255) NOT NULL,
    fund_source_type_id bigint NOT NULL,
    organization_id bigint,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.fund_sources OWNER TO haminass;

--
-- Name: fund_sources_fund_source_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.fund_sources_fund_source_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.fund_sources_fund_source_id_seq OWNER TO haminass;

--
-- Name: fund_sources_fund_source_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.fund_sources_fund_source_id_seq OWNED BY public.fund_sources.fund_source_id;


--
-- Name: geographical_locations; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.geographical_locations (
    location_id character varying(10) NOT NULL,
    location_name character varying(50) NOT NULL,
    parent_id character varying(10),
    lable text NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.geographical_locations OWNER TO haminass;

--
-- Name: health_service_funds; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.health_service_funds (
    hsf_id bigint NOT NULL,
    uuid uuid NOT NULL,
    hsf_name character varying(255) NOT NULL,
    hsf_code character varying(255) NOT NULL,
    organization_id bigint,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.health_service_funds OWNER TO haminass;

--
-- Name: health_service_funds_hsf_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.health_service_funds_hsf_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.health_service_funds_hsf_id_seq OWNER TO haminass;

--
-- Name: health_service_funds_hsf_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.health_service_funds_hsf_id_seq OWNED BY public.health_service_funds.hsf_id;


--
-- Name: items; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.items (
    item_id bigint NOT NULL,
    uuid uuid NOT NULL,
    item_name character varying(255) NOT NULL,
    item_code character varying(255) NOT NULL,
    organization_id bigint,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.items OWNER TO haminass;

--
-- Name: items_item_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.items_item_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.items_item_id_seq OWNER TO haminass;

--
-- Name: items_item_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.items_item_id_seq OWNED BY public.items.item_id;


--
-- Name: leave_comments; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.leave_comments (
    leave_comment_id bigint NOT NULL,
    uuid uuid NOT NULL,
    leave_request_id bigint,
    app_comment character varying(255),
    leave_request_path_id bigint,
    sequence integer,
    permision_name character varying(255),
    status character varying(255) NOT NULL,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.leave_comments OWNER TO haminass;

--
-- Name: leave_comments_leave_comment_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.leave_comments_leave_comment_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.leave_comments_leave_comment_id_seq OWNER TO haminass;

--
-- Name: leave_comments_leave_comment_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.leave_comments_leave_comment_id_seq OWNED BY public.leave_comments.leave_comment_id;


--
-- Name: leave_conditions; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.leave_conditions (
    leave_condition_id bigint NOT NULL,
    uuid uuid NOT NULL,
    condition_name character varying(255),
    leave_allowance numeric(10,2),
    unit character varying(255),
    number_of_day integer NOT NULL,
    leave_type_id bigint NOT NULL,
    organization_id bigint,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.leave_conditions OWNER TO haminass;

--
-- Name: leave_conditions_leave_condition_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.leave_conditions_leave_condition_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.leave_conditions_leave_condition_id_seq OWNER TO haminass;

--
-- Name: leave_conditions_leave_condition_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.leave_conditions_leave_condition_id_seq OWNED BY public.leave_conditions.leave_condition_id;


--
-- Name: leave_request_paths; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.leave_request_paths (
    leave_request_path_id bigint NOT NULL,
    uuid uuid NOT NULL,
    permision_name character varying(255) NOT NULL,
    sequence integer NOT NULL,
    leave_type_id bigint NOT NULL,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.leave_request_paths OWNER TO haminass;

--
-- Name: leave_request_paths_leave_request_path_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.leave_request_paths_leave_request_path_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.leave_request_paths_leave_request_path_id_seq OWNER TO haminass;

--
-- Name: leave_request_paths_leave_request_path_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.leave_request_paths_leave_request_path_id_seq OWNED BY public.leave_request_paths.leave_request_path_id;


--
-- Name: leave_requests; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.leave_requests (
    leave_request_id bigint NOT NULL,
    uuid uuid NOT NULL,
    leave_condition_id bigint NOT NULL,
    leave_type_id bigint NOT NULL,
    proposal_start_date date NOT NULL,
    proposal_end_date date NOT NULL,
    duration_in_day integer NOT NULL,
    contact_on_leave character varying(255) NOT NULL,
    leave_year character varying(255) NOT NULL,
    organization_id bigint,
    leave_request_path_id bigint,
    sequence integer,
    permision_name character varying(255),
    status character varying(255) NOT NULL,
    user_id bigint NOT NULL,
    acting_staff bigint,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.leave_requests OWNER TO haminass;

--
-- Name: leave_requests_leave_request_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.leave_requests_leave_request_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.leave_requests_leave_request_id_seq OWNER TO haminass;

--
-- Name: leave_requests_leave_request_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.leave_requests_leave_request_id_seq OWNED BY public.leave_requests.leave_request_id;


--
-- Name: leave_types; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.leave_types (
    leave_type_id bigint NOT NULL,
    uuid uuid NOT NULL,
    leave_type_name character varying(255) NOT NULL,
    leave_type_code character varying(255) NOT NULL,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.leave_types OWNER TO haminass;

--
-- Name: leave_types_leave_type_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.leave_types_leave_type_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.leave_types_leave_type_id_seq OWNER TO haminass;

--
-- Name: leave_types_leave_type_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.leave_types_leave_type_id_seq OWNED BY public.leave_types.leave_type_id;


--
-- Name: main_activity_items; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.main_activity_items (
    main_activity_item_id bigint NOT NULL,
    uuid uuid NOT NULL,
    item_id bigint NOT NULL,
    proj_stage_activity_id bigint NOT NULL,
    project_id bigint NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.main_activity_items OWNER TO haminass;

--
-- Name: main_activity_items_main_activity_item_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.main_activity_items_main_activity_item_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.main_activity_items_main_activity_item_id_seq OWNER TO haminass;

--
-- Name: main_activity_items_main_activity_item_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.main_activity_items_main_activity_item_id_seq OWNED BY public.main_activity_items.main_activity_item_id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


ALTER TABLE public.migrations OWNER TO haminass;

--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

--CREATE SEQUENCE public.migrations_id_seq
    --AS integer
    --START WITH 1
    --INCREMENT BY 1
    --NO MINVALUE
    --NO MAXVALUE
    --CACHE 1;
    
CREATE SEQUENCE public.migrations_id_seq
    START WITH 1
    INCREMENT BY 1
    MINVALUE 1
    MAXVALUE 2147483647
    CACHE 1;


ALTER TABLE public.migrations_id_seq OWNER TO haminass;

--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: model_has_permissions; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.model_has_permissions (
    permission_id bigint NOT NULL,
    model_type character varying(255) NOT NULL,
    model_id bigint NOT NULL
);


ALTER TABLE public.model_has_permissions OWNER TO haminass;

--
-- Name: model_has_roles; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.model_has_roles (
    role_id bigint NOT NULL,
    model_type character varying(255) NOT NULL,
    deleted_at date,
    model_id bigint NOT NULL
);


ALTER TABLE public.model_has_roles OWNER TO haminass;

--
-- Name: organization_documents; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.organization_documents (
    organization_document_id bigint NOT NULL,
    uuid uuid NOT NULL,
    upload_type_id bigint NOT NULL,
    upload_file character varying(255),
    organization_id bigint,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.organization_documents OWNER TO haminass;

--
-- Name: organization_documents_organization_document_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.organization_documents_organization_document_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.organization_documents_organization_document_id_seq OWNER TO haminass;

--
-- Name: organization_documents_organization_document_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.organization_documents_organization_document_id_seq OWNED BY public.organization_documents.organization_document_id;


--
-- Name: organizations; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.organizations (
    organization_id bigint NOT NULL,
    uuid uuid NOT NULL,
    organization_name character varying(100) NOT NULL,
    abraviation character varying(10) NOT NULL,
    organization_email character varying(30) NOT NULL,
    organization_phone_no character varying(12) NOT NULL,
    org_bank_account character varying(255) NOT NULL,
    location_id character varying(255),
    registration_no character varying(80) NOT NULL,
    website character varying(80) NOT NULL,
    organization_logo character varying(255),
    post_office_box character varying(255),
    ssf_id bigint,
    ssf_percent double precision,
    hsf_id bigint,
    hsf_percent double precision,
    parent_id bigint,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.organizations OWNER TO haminass;

--
-- Name: organizations_organization_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.organizations_organization_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.organizations_organization_id_seq OWNER TO haminass;

--
-- Name: organizations_organization_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.organizations_organization_id_seq OWNED BY public.organizations.organization_id;


--
-- Name: over_time_conditions; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.over_time_conditions (
    over_time_condition_id bigint NOT NULL,
    uuid uuid NOT NULL,
    over_time_code character varying(255) NOT NULL,
    over_time_percentage numeric(5,2),
    over_time_hour integer NOT NULL,
    organization_id bigint,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.over_time_conditions OWNER TO haminass;

--
-- Name: over_time_conditions_over_time_condition_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.over_time_conditions_over_time_condition_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.over_time_conditions_over_time_condition_id_seq OWNER TO haminass;

--
-- Name: over_time_conditions_over_time_condition_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.over_time_conditions_over_time_condition_id_seq OWNED BY public.over_time_conditions.over_time_condition_id;


--
-- Name: password_resets; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.password_resets (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


ALTER TABLE public.password_resets OWNER TO haminass;

--
-- Name: payment_types; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.payment_types (
    payment_type_id bigint NOT NULL,
    uuid uuid NOT NULL,
    payment_type_name character varying(255) NOT NULL,
    payment_type_code character varying(255) NOT NULL,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.payment_types OWNER TO haminass;

--
-- Name: payment_types_payment_type_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.payment_types_payment_type_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.payment_types_payment_type_id_seq OWNER TO haminass;

--
-- Name: payment_types_payment_type_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.payment_types_payment_type_id_seq OWNED BY public.payment_types.payment_type_id;


--
-- Name: permissions; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.permissions (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    guard_name character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.permissions OWNER TO haminass;

--
-- Name: permissions_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.permissions_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.permissions_id_seq OWNER TO haminass;

--
-- Name: permissions_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.permissions_id_seq OWNED BY public.permissions.id;


--
-- Name: personal_access_tokens; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.personal_access_tokens (
    id bigint NOT NULL,
    tokenable_type character varying(255) NOT NULL,
    tokenable_id bigint NOT NULL,
    name character varying(255) NOT NULL,
    token character varying(64) NOT NULL,
    abilities text,
    last_used_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.personal_access_tokens OWNER TO haminass;

--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.personal_access_tokens_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.personal_access_tokens_id_seq OWNER TO haminass;

--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.personal_access_tokens_id_seq OWNED BY public.personal_access_tokens.id;


--
-- Name: programs; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.programs (
    programs_id bigint NOT NULL,
    uuid uuid NOT NULL,
    program_name character varying(255) NOT NULL,
    description text NOT NULL,
    parent_id bigint,
    organization_id bigint,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.programs OWNER TO haminass;

--
-- Name: programs_programs_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.programs_programs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.programs_programs_id_seq OWNER TO haminass;

--
-- Name: programs_programs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.programs_programs_id_seq OWNED BY public.programs.programs_id;


--
-- Name: project_activity_staffs; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.project_activity_staffs (
    proj_act_staff_id bigint NOT NULL,
    uuid uuid NOT NULL,
    user_id bigint NOT NULL,
    project_id bigint NOT NULL,
    proj_stage_activity_id bigint NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.project_activity_staffs OWNER TO haminass;

--
-- Name: project_activity_staffs_proj_act_staff_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.project_activity_staffs_proj_act_staff_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.project_activity_staffs_proj_act_staff_id_seq OWNER TO haminass;

--
-- Name: project_activity_staffs_proj_act_staff_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.project_activity_staffs_proj_act_staff_id_seq OWNED BY public.project_activity_staffs.proj_act_staff_id;


--
-- Name: project_attachments; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.project_attachments (
    project_attachment_id bigint NOT NULL,
    uuid uuid NOT NULL,
    file_name character varying(255) NOT NULL,
    upload_type_id bigint NOT NULL,
    project_id bigint NOT NULL,
    created_by bigint NOT NULL,
    proj_stage_activity_id bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.project_attachments OWNER TO haminass;

--
-- Name: project_attachments_project_attachment_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.project_attachments_project_attachment_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.project_attachments_project_attachment_id_seq OWNER TO haminass;

--
-- Name: project_attachments_project_attachment_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.project_attachments_project_attachment_id_seq OWNED BY public.project_attachments.project_attachment_id;


--
-- Name: project_fund_comments; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.project_fund_comments (
    project_fund_comment_id bigint NOT NULL,
    uuid uuid NOT NULL,
    project_id bigint NOT NULL,
    fund_source_comment character varying(255),
    fund_source_id bigint NOT NULL,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.project_fund_comments OWNER TO haminass;

--
-- Name: project_fund_comments_project_fund_comment_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.project_fund_comments_project_fund_comment_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.project_fund_comments_project_fund_comment_id_seq OWNER TO haminass;

--
-- Name: project_fund_comments_project_fund_comment_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.project_fund_comments_project_fund_comment_id_seq OWNED BY public.project_fund_comments.project_fund_comment_id;


--
-- Name: project_fund_sources; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.project_fund_sources (
    proj_fund_source_id bigint NOT NULL,
    uuid uuid NOT NULL,
    fund_start_date date NOT NULL,
    fund_end_date date,
    project_id bigint NOT NULL,
    fund_source_id bigint NOT NULL,
    fund_source_budget numeric(10,2) NOT NULL,
    unit character varying(255) NOT NULL,
    status character varying(255) NOT NULL,
    fund_contract character varying(255),
    upload_type_id bigint,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.project_fund_sources OWNER TO haminass;

--
-- Name: project_fund_sources_proj_fund_source_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.project_fund_sources_proj_fund_source_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.project_fund_sources_proj_fund_source_id_seq OWNER TO haminass;

--
-- Name: project_fund_sources_proj_fund_source_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.project_fund_sources_proj_fund_source_id_seq OWNED BY public.project_fund_sources.proj_fund_source_id;


--
-- Name: project_request_paths; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.project_request_paths (
    project_request_path_id bigint NOT NULL,
    uuid uuid NOT NULL,
    permision_name character varying(255) NOT NULL,
    sequence integer NOT NULL,
    project_id bigint NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.project_request_paths OWNER TO haminass;

--
-- Name: project_request_paths_project_request_path_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.project_request_paths_project_request_path_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.project_request_paths_project_request_path_id_seq OWNER TO haminass;

--
-- Name: project_request_paths_project_request_path_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.project_request_paths_project_request_path_id_seq OWNED BY public.project_request_paths.project_request_path_id;


--
-- Name: project_stage_activities; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.project_stage_activities (
    proj_stage_activity_id bigint NOT NULL,
    uuid uuid NOT NULL,
    project_id bigint,
    stage_id bigint,
    status_id bigint,
    project_stage_id bigint,
    activity_name character varying(255),
    participant integer,
    number_day integer,
    total_budget numeric(10,2),
    unit_cost numeric(10,2),
    is_activity boolean DEFAULT false NOT NULL,
    activty_report character varying(255),
    upload_type_id bigint,
    parent_id bigint,
    project_request_path_id bigint,
    sequence integer,
    permision_name character varying(255),
    is_published boolean DEFAULT false NOT NULL,
    status character varying(255) NOT NULL,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.project_stage_activities OWNER TO haminass;

--
-- Name: project_stage_activities_proj_stage_activity_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.project_stage_activities_proj_stage_activity_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.project_stage_activities_proj_stage_activity_id_seq OWNER TO haminass;

--
-- Name: project_stage_activities_proj_stage_activity_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.project_stage_activities_proj_stage_activity_id_seq OWNED BY public.project_stage_activities.proj_stage_activity_id;


--
-- Name: project_stages; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.project_stages (
    project_stage_id bigint NOT NULL,
    uuid uuid NOT NULL,
    project_id bigint NOT NULL,
    stage_id bigint NOT NULL,
    status_id bigint NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.project_stages OWNER TO haminass;

--
-- Name: project_stages_project_stage_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.project_stages_project_stage_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.project_stages_project_stage_id_seq OWNER TO haminass;

--
-- Name: project_stages_project_stage_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.project_stages_project_stage_id_seq OWNED BY public.project_stages.project_stage_id;


--
-- Name: project_types; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.project_types (
    proj_type_id bigint NOT NULL,
    uuid uuid NOT NULL,
    proj_type_name character varying(255) NOT NULL,
    proj_type_code character varying(255) NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.project_types OWNER TO haminass;

--
-- Name: project_types_proj_type_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.project_types_proj_type_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.project_types_proj_type_id_seq OWNER TO haminass;

--
-- Name: project_types_proj_type_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.project_types_proj_type_id_seq OWNED BY public.project_types.proj_type_id;


--
-- Name: project_vendors; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.project_vendors (
    project_vendor_id bigint NOT NULL,
    uuid uuid NOT NULL,
    vendor_start_date date NOT NULL,
    vendor_end_date date,
    project_id bigint NOT NULL,
    vendor_id bigint NOT NULL,
    proj_fund_source_id bigint,
    status character varying(255),
    vendor_contract character varying(255),
    upload_type_id bigint,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.project_vendors OWNER TO haminass;

--
-- Name: project_vendors_project_vendor_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.project_vendors_project_vendor_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.project_vendors_project_vendor_id_seq OWNER TO haminass;

--
-- Name: project_vendors_project_vendor_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.project_vendors_project_vendor_id_seq OWNED BY public.project_vendors.project_vendor_id;


--
-- Name: projects; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.projects (
    project_id bigint NOT NULL,
    uuid uuid NOT NULL,
    project_name character varying(250) NOT NULL,
    project_code character varying(150) NOT NULL,
    start_date date NOT NULL,
    end_date date,
    admin_hierarchy_id character varying(10) NOT NULL,
    proj_type_id bigint NOT NULL,
    organization_id bigint,
    status character varying(255) NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.projects OWNER TO haminass;

--
-- Name: projects_project_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.projects_project_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.projects_project_id_seq OWNER TO haminass;

--
-- Name: projects_project_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.projects_project_id_seq OWNED BY public.projects.project_id;


--
-- Name: relationships; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.relationships (
    relation_id bigint NOT NULL,
    uuid uuid NOT NULL,
    relation_name character varying(255) NOT NULL,
    relation_code character varying(255) NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.relationships OWNER TO haminass;

--
-- Name: relationships_relation_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.relationships_relation_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.relationships_relation_id_seq OWNER TO haminass;

--
-- Name: relationships_relation_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.relationships_relation_id_seq OWNED BY public.relationships.relation_id;


--
-- Name: rental_assets; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.rental_assets (
    rental_asset_id bigint NOT NULL,
    uuid uuid NOT NULL,
    rent_period character varying(255) NOT NULL,
    rent_cost numeric(10,2),
    rent_si_unit character varying(255) NOT NULL,
    rent_start_date date DEFAULT CURRENT_DATE NOT NULL,
    rent_end_date date,
    rent_file_name character varying(255),
    upload_type_id bigint,
    asset_registration_id bigint NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.rental_assets OWNER TO haminass;

--
-- Name: rental_assets_rental_asset_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.rental_assets_rental_asset_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.rental_assets_rental_asset_id_seq OWNER TO haminass;

--
-- Name: rental_assets_rental_asset_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.rental_assets_rental_asset_id_seq OWNED BY public.rental_assets.rental_asset_id;


--
-- Name: rental_peoples; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.rental_peoples (
    rental_people_id bigint NOT NULL,
    uuid uuid NOT NULL,
    first_name character varying(255) NOT NULL,
    middle_name character varying(255) NOT NULL,
    last_name character varying(255) NOT NULL,
    address character varying(255),
    gender character varying(255) NOT NULL,
    phone_no character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    identity_file_name character varying(255),
    upload_type_id bigint,
    asset_registration_id bigint NOT NULL,
    rental_asset_id bigint NOT NULL,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.rental_peoples OWNER TO haminass;

--
-- Name: rental_peoples_rental_people_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.rental_peoples_rental_people_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.rental_peoples_rental_people_id_seq OWNER TO haminass;

--
-- Name: rental_peoples_rental_people_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.rental_peoples_rental_people_id_seq OWNED BY public.rental_peoples.rental_people_id;


--
-- Name: role_has_permissions; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.role_has_permissions (
    permission_id bigint NOT NULL,
    role_id bigint NOT NULL
);


ALTER TABLE public.role_has_permissions OWNER TO haminass;

--
-- Name: roles; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.roles (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    guard_name character varying(255) NOT NULL,
    created_by bigint NOT NULL,
    organization_id bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.roles OWNER TO haminass;

--
-- Name: roles_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.roles_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.roles_id_seq OWNER TO haminass;

--
-- Name: roles_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.roles_id_seq OWNED BY public.roles.id;


--
-- Name: salary_scales; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.salary_scales (
    salary_scale_id bigint NOT NULL,
    uuid uuid NOT NULL,
    scale_code character varying(255) NOT NULL,
    salary_amount numeric(10,2) NOT NULL,
    unit character varying(255) NOT NULL,
    stipend_percent numeric(5,2),
    tax_percent numeric(5,2),
    ssf_id bigint,
    ssf_percent numeric(5,2),
    hsf_id bigint,
    hsf_percent numeric(5,2),
    education_level_id bigint,
    organization_id bigint,
    fund_source_id bigint,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.salary_scales OWNER TO haminass;

--
-- Name: salary_scales_salary_scale_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.salary_scales_salary_scale_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.salary_scales_salary_scale_id_seq OWNER TO haminass;

--
-- Name: salary_scales_salary_scale_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.salary_scales_salary_scale_id_seq OWNED BY public.salary_scales.salary_scale_id;


--
-- Name: salary_slips; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.salary_slips (
    salary_slip_id bigint NOT NULL,
    uuid uuid NOT NULL,
    fund_source_id bigint NOT NULL,
    month character varying(255) NOT NULL,
    year character varying(255) NOT NULL,
    status character varying(255) NOT NULL,
    organization_id bigint NOT NULL,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.salary_slips OWNER TO haminass;

--
-- Name: salary_slips_salary_slip_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.salary_slips_salary_slip_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.salary_slips_salary_slip_id_seq OWNER TO haminass;

--
-- Name: salary_slips_salary_slip_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.salary_slips_salary_slip_id_seq OWNED BY public.salary_slips.salary_slip_id;


--
-- Name: social_service_funds; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.social_service_funds (
    ssf_id bigint NOT NULL,
    uuid uuid NOT NULL,
    ssf_name character varying(255) NOT NULL,
    ssf_code character varying(255) NOT NULL,
    organization_id bigint,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.social_service_funds OWNER TO haminass;

--
-- Name: social_service_funds_ssf_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.social_service_funds_ssf_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.social_service_funds_ssf_id_seq OWNER TO haminass;

--
-- Name: social_service_funds_ssf_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.social_service_funds_ssf_id_seq OWNED BY public.social_service_funds.ssf_id;


--
-- Name: software_asset_access_roles; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.software_asset_access_roles (
    soft_asset_access_role_id bigint NOT NULL,
    uuid uuid NOT NULL,
    access_role character varying(255) NOT NULL,
    asset_registration_id bigint NOT NULL,
    software_asset_id bigint NOT NULL,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.software_asset_access_roles OWNER TO haminass;

--
-- Name: software_asset_access_roles_soft_asset_access_role_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.software_asset_access_roles_soft_asset_access_role_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.software_asset_access_roles_soft_asset_access_role_id_seq OWNER TO haminass;

--
-- Name: software_asset_access_roles_soft_asset_access_role_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.software_asset_access_roles_soft_asset_access_role_id_seq OWNED BY public.software_asset_access_roles.soft_asset_access_role_id;


--
-- Name: software_assets; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.software_assets (
    software_asset_id bigint NOT NULL,
    uuid uuid NOT NULL,
    folder_name character varying(255) NOT NULL,
    access_type character varying(255) NOT NULL,
    ownership_type character varying(255) NOT NULL,
    soft_file_name character varying(255),
    asset_registration_id bigint NOT NULL,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.software_assets OWNER TO haminass;

--
-- Name: software_assets_software_asset_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.software_assets_software_asset_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.software_assets_software_asset_id_seq OWNER TO haminass;

--
-- Name: software_assets_software_asset_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.software_assets_software_asset_id_seq OWNED BY public.software_assets.software_asset_id;


--
-- Name: staff_assets; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.staff_assets (
    staff_asset_id bigint NOT NULL,
    uuid uuid NOT NULL,
    start_date date DEFAULT CURRENT_DATE NOT NULL,
    asset_registration_id bigint NOT NULL,
    staff_id bigint NOT NULL,
    user_id bigint NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.staff_assets OWNER TO haminass;

--
-- Name: staff_assets_staff_asset_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.staff_assets_staff_asset_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.staff_assets_staff_asset_id_seq OWNER TO haminass;

--
-- Name: staff_assets_staff_asset_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.staff_assets_staff_asset_id_seq OWNED BY public.staff_assets.staff_asset_id;


--
-- Name: staff_attachments; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.staff_attachments (
    staff_attachment_id bigint NOT NULL,
    uuid uuid NOT NULL,
    upload_type_id bigint NOT NULL,
    upload_file character varying(255),
    staff_id bigint NOT NULL,
    user_id bigint NOT NULL,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.staff_attachments OWNER TO haminass;

--
-- Name: staff_attachments_staff_attachment_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.staff_attachments_staff_attachment_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.staff_attachments_staff_attachment_id_seq OWNER TO haminass;

--
-- Name: staff_attachments_staff_attachment_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.staff_attachments_staff_attachment_id_seq OWNED BY public.staff_attachments.staff_attachment_id;


--
-- Name: staff_attendances; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.staff_attendances (
    id bigint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.staff_attendances OWNER TO haminass;

--
-- Name: staff_attendances_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.staff_attendances_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.staff_attendances_id_seq OWNER TO haminass;

--
-- Name: staff_attendances_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.staff_attendances_id_seq OWNED BY public.staff_attendances.id;


--
-- Name: staff_deductions; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.staff_deductions (
    staff_deduction_id bigint NOT NULL,
    uuid uuid NOT NULL,
    staff_id bigint NOT NULL,
    app_comment character varying(255),
    tax_deduction_id bigint NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.staff_deductions OWNER TO haminass;

--
-- Name: staff_deductions_staff_deduction_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.staff_deductions_staff_deduction_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.staff_deductions_staff_deduction_id_seq OWNER TO haminass;

--
-- Name: staff_deductions_staff_deduction_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.staff_deductions_staff_deduction_id_seq OWNED BY public.staff_deductions.staff_deduction_id;


--
-- Name: staff_educations; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.staff_educations (
    staff_education_id bigint NOT NULL,
    uuid uuid NOT NULL,
    education_level_id bigint NOT NULL,
    staff_id bigint NOT NULL,
    user_id bigint NOT NULL,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.staff_educations OWNER TO haminass;

--
-- Name: staff_educations_staff_education_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.staff_educations_staff_education_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.staff_educations_staff_education_id_seq OWNER TO haminass;

--
-- Name: staff_educations_staff_education_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.staff_educations_staff_education_id_seq OWNED BY public.staff_educations.staff_education_id;


--
-- Name: staff_next_of_kins; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.staff_next_of_kins (
    staff_next_of_kin_id bigint NOT NULL,
    uuid uuid NOT NULL,
    first_name character varying(255) NOT NULL,
    middle_name character varying(255) NOT NULL,
    last_name character varying(255) NOT NULL,
    address character varying(255) NOT NULL,
    gender character varying(255) NOT NULL,
    phone_number character varying(255) NOT NULL,
    relation_id bigint NOT NULL,
    house_no character varying(255) NOT NULL,
    staff_id bigint NOT NULL,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.staff_next_of_kins OWNER TO haminass;

--
-- Name: staff_next_of_kins_staff_next_of_kin_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.staff_next_of_kins_staff_next_of_kin_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.staff_next_of_kins_staff_next_of_kin_id_seq OWNER TO haminass;

--
-- Name: staff_next_of_kins_staff_next_of_kin_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.staff_next_of_kins_staff_next_of_kin_id_seq OWNED BY public.staff_next_of_kins.staff_next_of_kin_id;


--
-- Name: staff_salary_scales; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.staff_salary_scales (
    staff_salary_scale_id bigint NOT NULL,
    uuid uuid NOT NULL,
    staff_id bigint NOT NULL,
    salary_scale_id bigint NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.staff_salary_scales OWNER TO haminass;

--
-- Name: staff_salary_scales_staff_salary_scale_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.staff_salary_scales_staff_salary_scale_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.staff_salary_scales_staff_salary_scale_id_seq OWNER TO haminass;

--
-- Name: staff_salary_scales_staff_salary_scale_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.staff_salary_scales_staff_salary_scale_id_seq OWNED BY public.staff_salary_scales.staff_salary_scale_id;


--
-- Name: staff_salary_slips; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.staff_salary_slips (
    staff_salary_slip_id bigint NOT NULL,
    uuid uuid NOT NULL,
    salary_slip_id bigint NOT NULL,
    staff_id bigint NOT NULL,
    admin_hierarchy_id character varying(10),
    status character varying(255) NOT NULL,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.staff_salary_slips OWNER TO haminass;

--
-- Name: staff_salary_slips_staff_salary_slip_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.staff_salary_slips_staff_salary_slip_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.staff_salary_slips_staff_salary_slip_id_seq OWNER TO haminass;

--
-- Name: staff_salary_slips_staff_salary_slip_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.staff_salary_slips_staff_salary_slip_id_seq OWNED BY public.staff_salary_slips.staff_salary_slip_id;


--
-- Name: staff_stipends; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.staff_stipends (
    staff_stipend_id bigint NOT NULL,
    uuid uuid NOT NULL,
    staff_id bigint NOT NULL,
    project_id bigint NOT NULL,
    app_comment character varying(255),
    allowance_percent numeric(5,2),
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.staff_stipends OWNER TO haminass;

--
-- Name: staff_stipends_staff_stipend_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.staff_stipends_staff_stipend_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.staff_stipends_staff_stipend_id_seq OWNER TO haminass;

--
-- Name: staff_stipends_staff_stipend_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.staff_stipends_staff_stipend_id_seq OWNED BY public.staff_stipends.staff_stipend_id;


--
-- Name: staffs; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.staffs (
    staff_id bigint NOT NULL,
    uuid uuid NOT NULL,
    user_id bigint NOT NULL,
    payroll_no character varying(255) NOT NULL,
    ssf_number character varying(255),
    hsf_number character varying(255),
    tin_number character varying(255),
    bank_id bigint,
    bank_account_no character varying(255),
    employment_status character varying(255),
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.staffs OWNER TO haminass;

--
-- Name: staffs_staff_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.staffs_staff_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.staffs_staff_id_seq OWNER TO haminass;

--
-- Name: staffs_staff_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.staffs_staff_id_seq OWNED BY public.staffs.staff_id;


--
-- Name: stage_statuses; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.stage_statuses (
    stage_status_id bigint NOT NULL,
    uuid uuid NOT NULL,
    stage_id bigint NOT NULL,
    status_id bigint NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.stage_statuses OWNER TO haminass;

--
-- Name: stage_statuses_stage_status_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.stage_statuses_stage_status_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.stage_statuses_stage_status_id_seq OWNER TO haminass;

--
-- Name: stage_statuses_stage_status_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.stage_statuses_stage_status_id_seq OWNED BY public.stage_statuses.stage_status_id;


--
-- Name: stages; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.stages (
    stage_id bigint NOT NULL,
    uuid uuid NOT NULL,
    stage_name character varying(255) NOT NULL,
    stage_code character varying(255) NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.stages OWNER TO haminass;

--
-- Name: stages_stage_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.stages_stage_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.stages_stage_id_seq OWNER TO haminass;

--
-- Name: stages_stage_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.stages_stage_id_seq OWNED BY public.stages.stage_id;


--
-- Name: statuses; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.statuses (
    status_id bigint NOT NULL,
    uuid uuid NOT NULL,
    status_name character varying(255) NOT NULL,
    status_code character varying(255) NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.statuses OWNER TO haminass;

--
-- Name: statuses_status_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.statuses_status_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.statuses_status_id_seq OWNER TO haminass;

--
-- Name: statuses_status_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.statuses_status_id_seq OWNED BY public.statuses.status_id;


--
-- Name: sub_activity_comments; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.sub_activity_comments (
    sub_activity_comment_id bigint NOT NULL,
    uuid uuid NOT NULL,
    project_id bigint,
    status character varying(255) NOT NULL,
    activity_comment character varying(255),
    proj_stage_activity_id bigint,
    approved_by bigint,
    project_request_path_id bigint,
    sequence integer,
    permision_name character varying(255),
    request_file character varying(255),
    upload_type_id bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.sub_activity_comments OWNER TO haminass;

--
-- Name: sub_activity_comments_sub_activity_comment_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.sub_activity_comments_sub_activity_comment_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.sub_activity_comments_sub_activity_comment_id_seq OWNER TO haminass;

--
-- Name: sub_activity_comments_sub_activity_comment_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.sub_activity_comments_sub_activity_comment_id_seq OWNED BY public.sub_activity_comments.sub_activity_comment_id;


--
-- Name: tax_deductions; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.tax_deductions (
    tax_deduction_id bigint NOT NULL,
    uuid uuid NOT NULL,
    tax_deduction_name character varying(255) NOT NULL,
    tax_deduction_code character varying(255) NOT NULL,
    deduction_percent numeric(5,2),
    organization_id bigint,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.tax_deductions OWNER TO haminass;

--
-- Name: tax_deductions_tax_deduction_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.tax_deductions_tax_deduction_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.tax_deductions_tax_deduction_id_seq OWNER TO haminass;

--
-- Name: tax_deductions_tax_deduction_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.tax_deductions_tax_deduction_id_seq OWNED BY public.tax_deductions.tax_deduction_id;


--
-- Name: transfer_types; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.transfer_types (
    transfer_type_id bigint NOT NULL,
    uuid uuid NOT NULL,
    transfer_type_name character varying(255) NOT NULL,
    transfer_type_code character varying(255) NOT NULL,
    organization_id bigint,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.transfer_types OWNER TO haminass;

--
-- Name: transfer_types_transfer_type_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.transfer_types_transfer_type_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.transfer_types_transfer_type_id_seq OWNER TO haminass;

--
-- Name: transfer_types_transfer_type_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.transfer_types_transfer_type_id_seq OWNED BY public.transfer_types.transfer_type_id;


--
-- Name: upload_types; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.upload_types (
    upload_type_id bigint NOT NULL,
    uuid uuid NOT NULL,
    upload_name character varying(100) NOT NULL,
    upload_code character varying(50) NOT NULL,
    organization_id bigint,
    for_all integer NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.upload_types OWNER TO haminass;

--
-- Name: upload_types_upload_type_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.upload_types_upload_type_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.upload_types_upload_type_id_seq OWNER TO haminass;

--
-- Name: upload_types_upload_type_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.upload_types_upload_type_id_seq OWNED BY public.upload_types.upload_type_id;


--
-- Name: used_activity_items; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.used_activity_items (
    used_activity_item_id bigint NOT NULL,
    uuid uuid NOT NULL,
    item_id bigint NOT NULL,
    is_approved boolean DEFAULT false NOT NULL,
    payment_receipt character varying(255),
    upload_type_id bigint,
    payment_type_id bigint,
    item_cost numeric(10,2),
    proj_stage_activity_id bigint NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.used_activity_items OWNER TO haminass;

--
-- Name: used_activity_items_used_activity_item_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.used_activity_items_used_activity_item_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.used_activity_items_used_activity_item_id_seq OWNER TO haminass;

--
-- Name: used_activity_items_used_activity_item_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.used_activity_items_used_activity_item_id_seq OWNED BY public.used_activity_items.used_activity_item_id;


--
-- Name: user_hierarchies; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.user_hierarchies (
    user_hierarche_id bigint NOT NULL,
    uuid uuid NOT NULL,
    employment_date date NOT NULL,
    contract_end_date date,
    title character varying(255) NOT NULL,
    admin_hierarchy_id character varying(10),
    organization_id bigint,
    employment_type_id bigint,
    user_id bigint NOT NULL,
    fund_source_id bigint,
    status character varying(255) NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.user_hierarchies OWNER TO haminass;

--
-- Name: user_hierarchies_user_hierarche_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.user_hierarchies_user_hierarche_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.user_hierarchies_user_hierarche_id_seq OWNER TO haminass;

--
-- Name: user_hierarchies_user_hierarche_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.user_hierarchies_user_hierarche_id_seq OWNED BY public.user_hierarchies.user_hierarche_id;


--
-- Name: user_over_times; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.user_over_times (
    user_status_id bigint NOT NULL,
    uuid uuid NOT NULL,
    over_time_amount numeric(8,2) NOT NULL,
    over_time_condition_id bigint NOT NULL,
    organization_id bigint,
    user_id bigint NOT NULL,
    status character varying(30) NOT NULL,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.user_over_times OWNER TO haminass;

--
-- Name: user_over_times_user_status_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.user_over_times_user_status_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.user_over_times_user_status_id_seq OWNER TO haminass;

--
-- Name: user_over_times_user_status_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.user_over_times_user_status_id_seq OWNED BY public.user_over_times.user_status_id;


--
-- Name: users; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    first_name character varying(255) NOT NULL,
    middle_name character varying(255) NOT NULL,
    last_name character varying(255) NOT NULL,
    address character varying(255),
    gender character varying(255) NOT NULL,
    phone_no character varying(255) NOT NULL,
    date_of_birth date NOT NULL,
    signature character varying(255),
    email character varying(255) NOT NULL,
    login_status integer DEFAULT 0 NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(255) NOT NULL,
    created_by bigint,
    deleted_at timestamp(0) without time zone,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.users OWNER TO haminass;

--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.users_id_seq OWNER TO haminass;

--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: vendors; Type: TABLE; Schema: public; Owner: haminass
--

CREATE TABLE public.vendors (
    vendor_id bigint NOT NULL,
    uuid uuid NOT NULL,
    vendor_name character varying(250) NOT NULL,
    email character varying(255) NOT NULL,
    phone_number character varying(255) NOT NULL,
    location_id character varying(255),
    organization_id bigint,
    created_by bigint NOT NULL,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.vendors OWNER TO haminass;

--
-- Name: vendors_vendor_id_seq; Type: SEQUENCE; Schema: public; Owner: haminass
--

CREATE SEQUENCE public.vendors_vendor_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.vendors_vendor_id_seq OWNER TO haminass;

--
-- Name: vendors_vendor_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: haminass
--

ALTER SEQUENCE public.vendors_vendor_id_seq OWNED BY public.vendors.vendor_id;


--
-- Name: activity_log id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.activity_log ALTER COLUMN id SET DEFAULT nextval('public.activity_log_id_seq'::regclass);


--
-- Name: advance_salary_request_comments adv_sala_requ_comment_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.advance_salary_request_comments ALTER COLUMN adv_sala_requ_comment_id SET DEFAULT nextval('public.advance_salary_request_comments_adv_sala_requ_comment_id_seq'::regclass);


--
-- Name: advance_salary_request_paths adv_sala_req_path_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.advance_salary_request_paths ALTER COLUMN adv_sala_req_path_id SET DEFAULT nextval('public.advance_salary_request_paths_adv_sala_req_path_id_seq'::regclass);


--
-- Name: advance_salary_requests advance_salary_request_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.advance_salary_requests ALTER COLUMN advance_salary_request_id SET DEFAULT nextval('public.advance_salary_requests_advance_salary_request_id_seq'::regclass);


--
-- Name: adver_positions advert_position_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.adver_positions ALTER COLUMN advert_position_id SET DEFAULT nextval('public.adver_positions_advert_position_id_seq'::regclass);


--
-- Name: advertisement_programs advert_program_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.advertisement_programs ALTER COLUMN advert_program_id SET DEFAULT nextval('public.advertisement_programs_advert_program_id_seq'::regclass);


--
-- Name: advertisements advertisement_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.advertisements ALTER COLUMN advertisement_id SET DEFAULT nextval('public.advertisements_advertisement_id_seq'::regclass);


--
-- Name: applicant_advert_attachments applicant_advert_attach_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.applicant_advert_attachments ALTER COLUMN applicant_advert_attach_id SET DEFAULT nextval('public.applicant_advert_attachments_applicant_advert_attach_id_seq'::regclass);


--
-- Name: applicant_advertisements applicant_advert_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.applicant_advertisements ALTER COLUMN applicant_advert_id SET DEFAULT nextval('public.applicant_advertisements_applicant_advert_id_seq'::regclass);


--
-- Name: applicant_exams applicant_exam_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.applicant_exams ALTER COLUMN applicant_exam_id SET DEFAULT nextval('public.applicant_exams_applicant_exam_id_seq'::regclass);


--
-- Name: applicants applicant_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.applicants ALTER COLUMN applicant_id SET DEFAULT nextval('public.applicants_applicant_id_seq'::regclass);


--
-- Name: asset_attachments asset_attachment_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_attachments ALTER COLUMN asset_attachment_id SET DEFAULT nextval('public.asset_attachments_asset_attachment_id_seq'::regclass);


--
-- Name: asset_buyers asset_buyer_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_buyers ALTER COLUMN asset_buyer_id SET DEFAULT nextval('public.asset_buyers_asset_buyer_id_seq'::regclass);


--
-- Name: asset_conditions asset_condition_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_conditions ALTER COLUMN asset_condition_id SET DEFAULT nextval('public.asset_conditions_asset_condition_id_seq'::regclass);


--
-- Name: asset_departments asset_department_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_departments ALTER COLUMN asset_department_id SET DEFAULT nextval('public.asset_departments_asset_department_id_seq'::regclass);


--
-- Name: asset_link_devices asset_link_device_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_link_devices ALTER COLUMN asset_link_device_id SET DEFAULT nextval('public.asset_link_devices_asset_link_device_id_seq'::regclass);


--
-- Name: asset_maintenances asset_maintenance_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_maintenances ALTER COLUMN asset_maintenance_id SET DEFAULT nextval('public.asset_maintenances_asset_maintenance_id_seq'::regclass);


--
-- Name: asset_registrations asset_registration_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_registrations ALTER COLUMN asset_registration_id SET DEFAULT nextval('public.asset_registrations_asset_registration_id_seq'::regclass);


--
-- Name: asset_specifications asset_specification_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_specifications ALTER COLUMN asset_specification_id SET DEFAULT nextval('public.asset_specifications_asset_specification_id_seq'::regclass);


--
-- Name: asset_types asset_type_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_types ALTER COLUMN asset_type_id SET DEFAULT nextval('public.asset_types_asset_type_id_seq'::regclass);


--
-- Name: assets asset_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.assets ALTER COLUMN asset_id SET DEFAULT nextval('public.assets_asset_id_seq'::regclass);


--
-- Name: banks bank_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.banks ALTER COLUMN bank_id SET DEFAULT nextval('public.banks_bank_id_seq'::regclass);


--
-- Name: conditions condition_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.conditions ALTER COLUMN condition_id SET DEFAULT nextval('public.conditions_condition_id_seq'::regclass);


--
-- Name: confidential_documents confidential_document_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.confidential_documents ALTER COLUMN confidential_document_id SET DEFAULT nextval('public.confidential_documents_confidential_document_id_seq'::regclass);


--
-- Name: depreciation_types depreciation_type_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.depreciation_types ALTER COLUMN depreciation_type_id SET DEFAULT nextval('public.depreciation_types_depreciation_type_id_seq'::regclass);


--
-- Name: education_levels education_level_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.education_levels ALTER COLUMN education_level_id SET DEFAULT nextval('public.education_levels_education_level_id_seq'::regclass);


--
-- Name: employment_types employment_type_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.employment_types ALTER COLUMN employment_type_id SET DEFAULT nextval('public.employment_types_employment_type_id_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: fund_source_types fund_source_type_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.fund_source_types ALTER COLUMN fund_source_type_id SET DEFAULT nextval('public.fund_source_types_fund_source_type_id_seq'::regclass);


--
-- Name: fund_sources fund_source_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.fund_sources ALTER COLUMN fund_source_id SET DEFAULT nextval('public.fund_sources_fund_source_id_seq'::regclass);


--
-- Name: health_service_funds hsf_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.health_service_funds ALTER COLUMN hsf_id SET DEFAULT nextval('public.health_service_funds_hsf_id_seq'::regclass);


--
-- Name: items item_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.items ALTER COLUMN item_id SET DEFAULT nextval('public.items_item_id_seq'::regclass);


--
-- Name: leave_comments leave_comment_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.leave_comments ALTER COLUMN leave_comment_id SET DEFAULT nextval('public.leave_comments_leave_comment_id_seq'::regclass);


--
-- Name: leave_conditions leave_condition_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.leave_conditions ALTER COLUMN leave_condition_id SET DEFAULT nextval('public.leave_conditions_leave_condition_id_seq'::regclass);


--
-- Name: leave_request_paths leave_request_path_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.leave_request_paths ALTER COLUMN leave_request_path_id SET DEFAULT nextval('public.leave_request_paths_leave_request_path_id_seq'::regclass);


--
-- Name: leave_requests leave_request_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.leave_requests ALTER COLUMN leave_request_id SET DEFAULT nextval('public.leave_requests_leave_request_id_seq'::regclass);


--
-- Name: leave_types leave_type_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.leave_types ALTER COLUMN leave_type_id SET DEFAULT nextval('public.leave_types_leave_type_id_seq'::regclass);


--
-- Name: main_activity_items main_activity_item_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.main_activity_items ALTER COLUMN main_activity_item_id SET DEFAULT nextval('public.main_activity_items_main_activity_item_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: organization_documents organization_document_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.organization_documents ALTER COLUMN organization_document_id SET DEFAULT nextval('public.organization_documents_organization_document_id_seq'::regclass);


--
-- Name: organizations organization_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.organizations ALTER COLUMN organization_id SET DEFAULT nextval('public.organizations_organization_id_seq'::regclass);


--
-- Name: over_time_conditions over_time_condition_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.over_time_conditions ALTER COLUMN over_time_condition_id SET DEFAULT nextval('public.over_time_conditions_over_time_condition_id_seq'::regclass);


--
-- Name: payment_types payment_type_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.payment_types ALTER COLUMN payment_type_id SET DEFAULT nextval('public.payment_types_payment_type_id_seq'::regclass);


--
-- Name: permissions id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.permissions ALTER COLUMN id SET DEFAULT nextval('public.permissions_id_seq'::regclass);


--
-- Name: personal_access_tokens id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.personal_access_tokens ALTER COLUMN id SET DEFAULT nextval('public.personal_access_tokens_id_seq'::regclass);


--
-- Name: programs programs_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.programs ALTER COLUMN programs_id SET DEFAULT nextval('public.programs_programs_id_seq'::regclass);


--
-- Name: project_activity_staffs proj_act_staff_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_activity_staffs ALTER COLUMN proj_act_staff_id SET DEFAULT nextval('public.project_activity_staffs_proj_act_staff_id_seq'::regclass);


--
-- Name: project_attachments project_attachment_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_attachments ALTER COLUMN project_attachment_id SET DEFAULT nextval('public.project_attachments_project_attachment_id_seq'::regclass);


--
-- Name: project_fund_comments project_fund_comment_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_fund_comments ALTER COLUMN project_fund_comment_id SET DEFAULT nextval('public.project_fund_comments_project_fund_comment_id_seq'::regclass);


--
-- Name: project_fund_sources proj_fund_source_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_fund_sources ALTER COLUMN proj_fund_source_id SET DEFAULT nextval('public.project_fund_sources_proj_fund_source_id_seq'::regclass);


--
-- Name: project_request_paths project_request_path_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_request_paths ALTER COLUMN project_request_path_id SET DEFAULT nextval('public.project_request_paths_project_request_path_id_seq'::regclass);


--
-- Name: project_stage_activities proj_stage_activity_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_stage_activities ALTER COLUMN proj_stage_activity_id SET DEFAULT nextval('public.project_stage_activities_proj_stage_activity_id_seq'::regclass);


--
-- Name: project_stages project_stage_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_stages ALTER COLUMN project_stage_id SET DEFAULT nextval('public.project_stages_project_stage_id_seq'::regclass);


--
-- Name: project_types proj_type_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_types ALTER COLUMN proj_type_id SET DEFAULT nextval('public.project_types_proj_type_id_seq'::regclass);


--
-- Name: project_vendors project_vendor_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_vendors ALTER COLUMN project_vendor_id SET DEFAULT nextval('public.project_vendors_project_vendor_id_seq'::regclass);


--
-- Name: projects project_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.projects ALTER COLUMN project_id SET DEFAULT nextval('public.projects_project_id_seq'::regclass);


--
-- Name: relationships relation_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.relationships ALTER COLUMN relation_id SET DEFAULT nextval('public.relationships_relation_id_seq'::regclass);


--
-- Name: rental_assets rental_asset_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.rental_assets ALTER COLUMN rental_asset_id SET DEFAULT nextval('public.rental_assets_rental_asset_id_seq'::regclass);


--
-- Name: rental_peoples rental_people_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.rental_peoples ALTER COLUMN rental_people_id SET DEFAULT nextval('public.rental_peoples_rental_people_id_seq'::regclass);


--
-- Name: roles id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.roles ALTER COLUMN id SET DEFAULT nextval('public.roles_id_seq'::regclass);


--
-- Name: salary_scales salary_scale_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.salary_scales ALTER COLUMN salary_scale_id SET DEFAULT nextval('public.salary_scales_salary_scale_id_seq'::regclass);


--
-- Name: salary_slips salary_slip_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.salary_slips ALTER COLUMN salary_slip_id SET DEFAULT nextval('public.salary_slips_salary_slip_id_seq'::regclass);


--
-- Name: social_service_funds ssf_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.social_service_funds ALTER COLUMN ssf_id SET DEFAULT nextval('public.social_service_funds_ssf_id_seq'::regclass);


--
-- Name: software_asset_access_roles soft_asset_access_role_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.software_asset_access_roles ALTER COLUMN soft_asset_access_role_id SET DEFAULT nextval('public.software_asset_access_roles_soft_asset_access_role_id_seq'::regclass);


--
-- Name: software_assets software_asset_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.software_assets ALTER COLUMN software_asset_id SET DEFAULT nextval('public.software_assets_software_asset_id_seq'::regclass);


--
-- Name: staff_assets staff_asset_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_assets ALTER COLUMN staff_asset_id SET DEFAULT nextval('public.staff_assets_staff_asset_id_seq'::regclass);


--
-- Name: staff_attachments staff_attachment_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_attachments ALTER COLUMN staff_attachment_id SET DEFAULT nextval('public.staff_attachments_staff_attachment_id_seq'::regclass);


--
-- Name: staff_attendances id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_attendances ALTER COLUMN id SET DEFAULT nextval('public.staff_attendances_id_seq'::regclass);


--
-- Name: staff_deductions staff_deduction_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_deductions ALTER COLUMN staff_deduction_id SET DEFAULT nextval('public.staff_deductions_staff_deduction_id_seq'::regclass);


--
-- Name: staff_educations staff_education_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_educations ALTER COLUMN staff_education_id SET DEFAULT nextval('public.staff_educations_staff_education_id_seq'::regclass);


--
-- Name: staff_next_of_kins staff_next_of_kin_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_next_of_kins ALTER COLUMN staff_next_of_kin_id SET DEFAULT nextval('public.staff_next_of_kins_staff_next_of_kin_id_seq'::regclass);


--
-- Name: staff_salary_scales staff_salary_scale_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_salary_scales ALTER COLUMN staff_salary_scale_id SET DEFAULT nextval('public.staff_salary_scales_staff_salary_scale_id_seq'::regclass);


--
-- Name: staff_salary_slips staff_salary_slip_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_salary_slips ALTER COLUMN staff_salary_slip_id SET DEFAULT nextval('public.staff_salary_slips_staff_salary_slip_id_seq'::regclass);


--
-- Name: staff_stipends staff_stipend_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_stipends ALTER COLUMN staff_stipend_id SET DEFAULT nextval('public.staff_stipends_staff_stipend_id_seq'::regclass);


--
-- Name: staffs staff_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staffs ALTER COLUMN staff_id SET DEFAULT nextval('public.staffs_staff_id_seq'::regclass);


--
-- Name: stage_statuses stage_status_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.stage_statuses ALTER COLUMN stage_status_id SET DEFAULT nextval('public.stage_statuses_stage_status_id_seq'::regclass);


--
-- Name: stages stage_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.stages ALTER COLUMN stage_id SET DEFAULT nextval('public.stages_stage_id_seq'::regclass);


--
-- Name: statuses status_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.statuses ALTER COLUMN status_id SET DEFAULT nextval('public.statuses_status_id_seq'::regclass);


--
-- Name: sub_activity_comments sub_activity_comment_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.sub_activity_comments ALTER COLUMN sub_activity_comment_id SET DEFAULT nextval('public.sub_activity_comments_sub_activity_comment_id_seq'::regclass);


--
-- Name: tax_deductions tax_deduction_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.tax_deductions ALTER COLUMN tax_deduction_id SET DEFAULT nextval('public.tax_deductions_tax_deduction_id_seq'::regclass);


--
-- Name: transfer_types transfer_type_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.transfer_types ALTER COLUMN transfer_type_id SET DEFAULT nextval('public.transfer_types_transfer_type_id_seq'::regclass);


--
-- Name: upload_types upload_type_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.upload_types ALTER COLUMN upload_type_id SET DEFAULT nextval('public.upload_types_upload_type_id_seq'::regclass);


--
-- Name: used_activity_items used_activity_item_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.used_activity_items ALTER COLUMN used_activity_item_id SET DEFAULT nextval('public.used_activity_items_used_activity_item_id_seq'::regclass);


--
-- Name: user_hierarchies user_hierarche_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.user_hierarchies ALTER COLUMN user_hierarche_id SET DEFAULT nextval('public.user_hierarchies_user_hierarche_id_seq'::regclass);


--
-- Name: user_over_times user_status_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.user_over_times ALTER COLUMN user_status_id SET DEFAULT nextval('public.user_over_times_user_status_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Name: vendors vendor_id; Type: DEFAULT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.vendors ALTER COLUMN vendor_id SET DEFAULT nextval('public.vendors_vendor_id_seq'::regclass);


--
-- Data for Name: activity_log; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.activity_log (id, log_name, description, subject_type, subject_id, causer_type, causer_id, properties, created_at, updated_at, event, batch_uuid) FROM stdin;
1	default	created	App\\Models\\User	1	\N	\N	{"attributes":{"id":1,"first_name":"Super","middle_name":"User","last_name":"Administrator","address":"Kikwajuni","gender":"Male","phone_no":"0777555551","date_of_birth":"1990-10-30","signature":null,"email":"info@mohz.go.tz","login_status":0,"email_verified_at":null,"password":"$2y$10$tuVi8xjM6UA5Qqqh8esnzuDIzEO4MxevtP0s0VF570PT.wZ.zhFnu","created_by":null,"deleted_at":null,"remember_token":null,"created_at":"2025-06-09T08:03:27.000000Z","updated_at":"2025-06-09T08:03:27.000000Z"}}	2025-06-09 11:03:27	2025-06-09 11:03:27	created	\N
\.


--
-- Data for Name: admin_hierarchies; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.admin_hierarchies (admin_hierarchy_id, uuid, admin_hierarchy_name, parent_id, is_working_area, created_by, organization_id, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: advance_salary_request_comments; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.advance_salary_request_comments (adv_sala_requ_comment_id, uuid, advance_salary_request_id, app_comment, adv_sala_req_path_id, sequence, permision_name, status, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: advance_salary_request_paths; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.advance_salary_request_paths (adv_sala_req_path_id, uuid, permision_name, sequence, created_by, deleted_at, created_at, updated_at) FROM stdin;
1	b8069b0d-aa4c-4e6a-9316-ac1fdc2603a7	Staff Officer	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
2	66d929f8-cdc7-4062-b685-146d14ba1b67	HR Officer	1	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
3	a629966c-4775-4c4a-bb6f-6f200225ed55	Chief Accountant	2	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
4	bf4b5628-15fc-4a1b-a676-12b5ae1124df	Director	3	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: advance_salary_requests; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.advance_salary_requests (advance_salary_request_id, uuid, request_month, request_year, app_comment, staff_salary_scale_id, user_hierarche_id, staff_id, request_file, upload_type_id, adv_sala_req_path_id, sequence, permision_name, status, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: adver_positions; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.adver_positions (advert_position_id, uuid, position_name, advertisement_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: advertisement_programs; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.advertisement_programs (advert_program_id, uuid, programs_id, advertisement_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: advertisements; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.advertisements (advertisement_id, uuid, advertisement_name, description, start_date, expire_date, is_training, is_published, organization_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: applicant_advert_attachments; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.applicant_advert_attachments (applicant_advert_attach_id, uuid, applicant_advert_id, advertisement_id, applicant_id, app_file_name, upload_type_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: applicant_advertisements; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.applicant_advertisements (applicant_advert_id, uuid, advertisement_id, applicant_id, programs_id, app_status, created_by, forward_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: applicant_exams; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.applicant_exams (applicant_exam_id, uuid, exam_remak, exam_date, exam_comment, exam_status, applicant_advert_id, applicant_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: applicants; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.applicants (applicant_id, uuid, first_name, middle_name, last_name, address, gender, phone_no, email, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: asset_attachments; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.asset_attachments (asset_attachment_id, uuid, file_name, upload_type_id, asset_registration_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: asset_buyers; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.asset_buyers (asset_buyer_id, uuid, first_name, middle_name, last_name, address, gender, phone_no, sale_file_name, upload_type_id, asset_registration_id, price_cost, sold_date, sale_comment, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: asset_conditions; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.asset_conditions (asset_condition_id, uuid, start_date, condition_id, asset_registration_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: asset_departments; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.asset_departments (asset_department_id, uuid, start_date, asset_registration_id, admin_hierarchy_id, receive_comment, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: asset_link_devices; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.asset_link_devices (asset_link_device_id, uuid, link_device, asset_registration_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: asset_maintenances; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.asset_maintenances (asset_maintenance_id, uuid, maintenance_date, next_maint_date, maintenances_cost, file_name, maint_class, upload_type_id, condition_id, description, replaceable_device, asset_registration_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: asset_registrations; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.asset_registrations (asset_registration_id, uuid, serial_number, salvage_value, useful_life, registration_number, purchase_cost, is_external_device, has_external_device, is_rental, unit, purchase_date, warrant_end_date, return_date, return_office, asset_description, asset_type_id, fund_source_id, vendor_id, warrant_document, upload_type_id, depreciation_type_id, asset_id, project_id, organization_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: asset_specifications; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.asset_specifications (asset_specification_id, uuid, ram_capacity, disk_capacity, cpu_capacity, asset_registration_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: asset_types; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.asset_types (asset_type_id, uuid, type_name, type_code, parent_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
1	53b5f17e-db43-4589-ba96-43f136e3ce4d	Physical	PH00001	\N	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
2	0b70d117-8598-4baf-b9e2-d588cdcb1728	Digital	DG00001	\N	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
3	ccc723de-fcdd-476d-a3ca-607c6c0e9da4	Accessories	ACC00004	1	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
4	f1ba31ed-b286-4607-aac9-b144c263c010	Electronic	ELC00001	1	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
5	44095aaa-7b1a-40ab-be83-6cf0ec99e7fb	Furniture	FNT00002	1	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
6	dbe71a06-fe4f-46a0-9441-4638679f4fe5	Vehicles	VHC00003	1	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
7	9f8c2821-0027-4af0-9414-ce60d8800160	Software	SFT00004	2	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: assets; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.assets (asset_id, uuid, asset_name, model_number, asset_category, asset_type_id, organization_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: banks; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.banks (bank_id, uuid, bank_name, abraviation, bank_email, bank_phone_no, location_id, bank_logo, parent_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: conditions; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.conditions (condition_id, uuid, condition_name, condition_code, for_software, organization_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: confidential_documents; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.confidential_documents (confidential_document_id, uuid, file_name, app_comment, status, upload_type_id, forwaard_to, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: depreciation_types; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.depreciation_types (depreciation_type_id, uuid, depreciation_name, description, created_by, deleted_at, created_at, updated_at) FROM stdin;
1	7f6db89d-239b-44d5-b78c-7b39e510b098	Straight-Line	Equal depreciation each year	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
2	4a995daa-7d59-4bff-b004-de39767160e9	Declining Balance	Accelerated depreciation method	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
3	196e910b-8492-4b13-bf78-2f93cf18c1db	Sum-of-the-Years-Digits	Depreciation weighted toward earlier years	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: education_levels; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.education_levels (education_level_id, uuid, education_level_name, education_level_code, created_by, deleted_at, created_at, updated_at) FROM stdin;
1	db2325b9-b0fd-4009-862c-4786982980c3	Phd	PHD001	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
2	13152c6a-257e-4203-8f5e-c9f961fb2049	Master	MST002	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
3	e100c7b5-5bda-4d66-8218-9a8c51c1d64d	Degree	DGR003	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
4	b51a90db-e2d8-45f7-aac1-da0b36c85047	Diploma	DPL004	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
5	26bab59b-1e96-4cfd-97cc-82a4feafe82a	Advanced Diploma	ADP005	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
6	d6f4f329-ffbc-4e07-9f24-372e9c8ae755	Certificate	CTF006	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
7	a1a40b97-39a6-4306-ac8d-6a9d685f5cc4	Form VI	FRM006	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
8	fb24700c-b563-4145-a7f1-70d31bcc6af2	Form IV	FRM004	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
9	d4cc9078-da23-401b-a544-5ed16c618df9	Default	DFD008	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: employment_types; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.employment_types (employment_type_id, uuid, employment_type_name, employment_type_code, created_by, deleted_at, created_at, updated_at) FROM stdin;
1	0a615f95-1bc0-4b69-84de-485f90044ead	Permanent	PRN001	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
2	7221e2a5-3fe2-4a80-9b81-f4306d7b8ab8	Temporary	TMP002	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
3	8e6e4e0a-6e64-46cb-8f50-f06bb91aed2a	Contract	CNT003	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- Data for Name: fund_source_types; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.fund_source_types (fund_source_type_id, uuid, type_name, type_name_code, created_by, deleted_at, created_at, updated_at) FROM stdin;
1	134c7da8-2b20-4213-b041-9682af8c7520	Internal Financial	IF001	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
2	3162f204-8b84-465e-ab5c-e2443b46099c	External Grant	EG002	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
3	bf692d4f-6202-47a7-9d7d-8c018f0441f2	Internal Loan	IL003	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
4	27545da8-9cac-40eb-a4d3-4972063d3854	External Loan	EL004	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
5	19c20ba3-e619-4311-89f4-0ed1b4129c92	Default	DF005	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: fund_sources; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.fund_sources (fund_source_id, uuid, source_name, source_email, source_phone_number, fund_source_type_id, organization_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
1	fc3467b4-7693-46fe-a338-b36ade887d82	Default Source	info@default.com	0799999910	5	\N	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: geographical_locations; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.geographical_locations (location_id, location_name, parent_id, lable, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: health_service_funds; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.health_service_funds (hsf_id, uuid, hsf_name, hsf_code, organization_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
1	b18dd9c3-041c-4b97-aed8-1790e2c05ca2	Zanzibar Health Service Fund	ZHSF	\N	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: items; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.items (item_id, uuid, item_name, item_code, organization_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: leave_comments; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.leave_comments (leave_comment_id, uuid, leave_request_id, app_comment, leave_request_path_id, sequence, permision_name, status, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: leave_conditions; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.leave_conditions (leave_condition_id, uuid, condition_name, leave_allowance, unit, number_of_day, leave_type_id, organization_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
1	c03ef8c2-5030-46d1-8db8-839cd86904df	Annual Leave	150000.00	TZS	30	1	\N	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
2	9cd387cc-0fd7-4884-b4e7-0db64b3d62ec	Maternity Leave	100000.00	TZS	90	2	\N	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
3	31943ae0-8653-40f1-9264-3e89beb93b79	Paternity Leave	100000.00	TZS	7	3	\N	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
4	5dd82b47-269f-451e-be07-8d14b707f09e	Sick Leave	100000.00	TZS	30	4	\N	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
5	a1b9678b-d048-4e74-a374-c520ad8df58c	Study Leave	50000.00	TZS	360	5	\N	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
6	d9ffc1dc-4a41-4009-9e64-3ca23375127c	Emergency Leave	50000.00	TZS	7	6	\N	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
7	8c655c2a-4de5-4c92-8d74-1093bb4690ba	Leave Without Pay	0.00	TZS	360	7	\N	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
8	7e22b458-f82e-403b-98fc-a2cca18ad5a3	Active	0.00	TZS	360	8	\N	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: leave_request_paths; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.leave_request_paths (leave_request_path_id, uuid, permision_name, sequence, leave_type_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
1	8c209b09-40e8-4169-921b-768ac087da99	Staff Officer	0	1	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
2	67b785ea-c8af-4d69-9f59-2e6ca2efe08d	Head of Department	1	1	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
3	2d6961b8-c6fe-471a-829f-d42ecf938589	HR Officer	2	1	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
4	2fe6b0f1-001a-4f03-8ab8-cd4d84defaa3	Director	3	1	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
5	71565d65-bccd-4e1a-bc2e-196e7fa2f120	Staff Officer	0	2	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
6	08fcbaf0-48ea-48e7-8ef3-4c958f742534	Head of Department	1	2	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
7	de51dd54-3a62-4f0d-b86a-7390a4891281	HR Officer	2	2	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
8	4d55b39e-90a3-425e-831d-65206895fec8	Director	3	2	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
9	2636544f-2654-493b-80af-efb90645a4de	Staff Officer	0	3	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
10	4208ef7e-ff95-43f4-9bb5-8891226538b4	Head of Department	1	3	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
11	77ceca56-a6b4-4a58-adb6-53095b6d802c	HR Officer	2	3	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
12	e7532f27-6140-45b6-9b92-ab60536d7b9f	Director	3	3	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
13	6a6c578e-cfb6-4378-add7-84cab0297e21	Staff Officer	0	4	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
14	bf04c6d8-2e70-4c09-ac4f-8f8ea8d710a7	Head of Department	1	4	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
15	5cf2221b-10bb-459c-aafe-3ba96f0fa56b	HR Officer	2	4	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
16	879f5267-f6ea-4715-9d89-eebefdca8c09	Director	3	4	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
17	f5962ee1-e546-466b-9a04-34bfb39c6e65	Staff Officer	0	5	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
18	c6583e14-a140-46f9-a01e-dfd5a6f18de7	Head of Department	1	5	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
19	56e1c84f-551a-475f-a6d2-15302e7a4458	HR Officer	2	5	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
20	d4500aa5-8580-4793-ac4b-54f293a210c9	Director	3	5	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
21	b0ad7dc4-6299-4f66-83cb-2232ef7248e9	Staff Officer	0	6	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
22	88317f8b-99ce-411d-9fa9-7bc47c07aaa6	Head of Department	1	6	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
23	27e3b382-50d7-4329-88a9-2450bce17bf2	HR Officer	2	6	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
24	4d667921-cf57-4e64-818b-bd0dd6442884	Director	3	6	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
25	a138f0b0-f414-468d-83c0-415fb000c96b	Staff Officer	0	7	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
26	64abad71-3a22-4e35-aebc-25468e093536	Head of Department	1	7	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
27	8dd6983e-d357-4414-87d8-4bd060d5449c	HR Officer	2	7	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
28	499a2ab4-3b8a-48ca-ad28-42783d665829	Director	3	7	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: leave_requests; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.leave_requests (leave_request_id, uuid, leave_condition_id, leave_type_id, proposal_start_date, proposal_end_date, duration_in_day, contact_on_leave, leave_year, organization_id, leave_request_path_id, sequence, permision_name, status, user_id, acting_staff, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: leave_types; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.leave_types (leave_type_id, uuid, leave_type_name, leave_type_code, created_by, deleted_at, created_at, updated_at) FROM stdin;
1	9179844c-1d18-4a63-8d03-9aaebda7939d	Annual Leave	ANL001	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
2	64f49e90-aa59-45ca-812b-7b5c83003141	Maternity Leave	MTL002	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
3	deac6324-bdb6-461b-8a0b-12890e0ac0f7	Paternity Leave	PTL003	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
4	74d941e7-f389-48cd-a4d2-9d4da248387f	Sick Leave	SKL004	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
5	6fe07056-40fb-4217-96ed-bbb2c662635b	Study Leave	STL005	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
6	1620c2fe-43c4-4c97-bd2f-e3fc2399208e	Emergency Leave	EML006	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
7	3ccafc25-0e1c-40eb-a92a-6666daeb8e1f	Leave Without Pay	LWP006	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
8	f7c6c7ba-ce63-4c12-87a6-c2e0aafb5410	Active	ACT007	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: main_activity_items; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.main_activity_items (main_activity_item_id, uuid, item_id, proj_stage_activity_id, project_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	2014_10_12_000000_create_users_table	1
2	2014_10_12_100000_create_password_resets_table	1
3	2019_08_19_000000_create_failed_jobs_table	1
4	2019_12_14_000001_create_personal_access_tokens_table	1
5	2023_05_06_065952_create_permission_tables	1
6	2023_05_06_070519_create_activity_log_table	1
7	2023_05_06_070520_add_event_column_to_activity_log_table	1
8	2023_05_06_070521_add_batch_uuid_column_to_activity_log_table	1
9	2023_05_30_021540_create_geographical_locations_table	1
10	2023_11_28_055440_create_fund_source_types_table	1
11	2023_11_28_055441_create_banks_table	1
12	2023_11_28_055442_create_employment_types_table	1
13	2023_11_28_055443_create_organizations_table	1
14	2023_11_28_055444_create_admin_hierarchies_table	1
15	2023_11_28_055445_create_user_hierarchies_table	1
16	2023_11_28_055446_create_upload_types_table	1
17	2023_11_28_055447_create_organization_documents_table	1
18	2023_11_28_055449_create_education_levels_table	1
19	2023_11_28_055450_create_relationships_table	1
20	2023_11_28_055451_create_asset_types_table	1
21	2023_11_28_055452_create_conditions_table	1
22	2023_11_28_055452_create_transfer_types_table	1
23	2023_11_28_055453_create_assets_table	1
24	2023_11_28_055453_create_fund_sources_table	1
25	2023_11_28_055454_create_payment_types_table	1
26	2023_11_28_055455_create_health_service_funds_table	1
27	2023_11_28_055456_create_social_service_funds_table	1
28	2023_11_28_055457_create_tax_deductions_table	1
29	2023_11_28_055458_create_depreciation_types_table	1
30	2024_09_04_155760_create_vendors_table	1
31	2024_09_04_155761_create_salary_scales_table	1
32	2024_09_04_155762_create_advance_salary_request_paths_table	1
33	2024_12_12_030221_create_over_time_conditions_table	1
34	2024_12_23_211132_create_stages_table	1
35	2024_12_23_211133_create_statuses_table	1
36	2024_12_23_211134_create_stage_statuses_table	1
37	2024_12_23_211135_create_project_types_table	1
38	2024_12_23_211136_create_projects_table	1
39	2025_01_08_062359_create_project_fund_sources_table	1
40	2025_01_08_062420_create_project_vendors_table	1
41	2025_01_08_062651_create_project_stages_table	1
42	2025_01_08_062653_create_items_table	1
43	2025_01_08_064522_create_project_stage_activities_table	1
44	2025_01_11_094142_create_project_attachments_table	1
45	2025_02_03_162825_create_project_request_paths_table	1
46	2025_02_03_175101_create_project_activity_staffs_table	1
47	2025_02_05_143559_create_leave_types_table	1
48	2025_02_05_143629_create_leave_conditions_table	1
49	2025_02_05_143719_create_leave_request_paths_table	1
50	2025_02_05_143733_create_leave_requests_table	1
51	2025_02_06_054847_create_staffs_table	1
52	2025_02_06_054848_create_salary_slips_table	1
53	2025_02_06_054849_create_staff_deductions_table	1
54	2025_02_06_054851_create_staff_salary_slips_table	1
55	2025_02_06_054852_create_staff_stipends_table	1
56	2025_02_06_054906_create_staff_educations_table	1
57	2025_02_06_060032_create_staff_attachments_table	1
58	2025_02_06_060034_create_staff_salary_scales_table	1
59	2025_02_06_060034_create_user_over_times_table	1
60	2025_02_06_060035_create_staff_attendances_table	1
61	2025_02_06_060036_create_staff_next_of_kins_table	1
62	2025_03_05_101057_create_main_activity_items_table	1
63	2025_03_05_101441_create_used_activity_items_table	1
64	2025_03_10_141755_create_sub_activity_comments_table	1
65	2025_04_03_090515_create_project_fund_comments_table	1
66	2025_04_06_045222_create_leave_comments_table	1
67	2025_04_28_122717_create_advance_salary_requests_table	1
68	2025_04_29_082041_create_advance_salary_request_comments_table	1
69	2025_05_03_055931_create_confidential_documents_table	1
70	2025_05_03_055932_create_asset_registrations_table	1
71	2025_05_03_055933_create_asset_specifications_table	1
72	2025_05_05_150910_create_asset_conditions_table	1
73	2025_05_05_152508_create_asset_departments_table	1
74	2025_05_06_163330_create_asset_maintenances_table	1
75	2025_05_08_183420_create_staff_assets_table	1
76	2025_05_12_045008_create_asset_link_devices_table	1
77	2025_05_12_102141_create_asset_attachments_table	1
78	2025_05_15_122641_create_asset_buyers_table	1
79	2025_05_23_060423_create_rental_assets_table	1
80	2025_05_23_060441_create_rental_peoples_table	1
81	2025_05_30_041847_create_software_assets_table	1
82	2025_05_30_042416_create_software_asset_access_roles_table	1
83	2025_05_30_083901_create_advertisements_table	1
84	2025_05_30_084049_create_programs_table	1
85	2025_05_30_084119_create_advertisement_programs_table	1
86	2025_05_30_084318_create_adver_positions_table	1
87	2025_05_30_084319_create_applicants_table	1
88	2025_05_30_201415_create_applicant_advertisements_table	1
89	2025_05_30_201416_create_applicant_advert_attachments_table	1
90	2025_05_30_201507_create_applicant_exams_table	1
\.


--
-- Data for Name: model_has_permissions; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.model_has_permissions (permission_id, model_type, model_id) FROM stdin;
\.


--
-- Data for Name: model_has_roles; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.model_has_roles (role_id, model_type, deleted_at, model_id) FROM stdin;
1	App\\Models\\User	\N	1
\.


--
-- Data for Name: organization_documents; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.organization_documents (organization_document_id, uuid, upload_type_id, upload_file, organization_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: organizations; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.organizations (organization_id, uuid, organization_name, abraviation, organization_email, organization_phone_no, org_bank_account, location_id, registration_no, website, organization_logo, post_office_box, ssf_id, ssf_percent, hsf_id, hsf_percent, parent_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: over_time_conditions; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.over_time_conditions (over_time_condition_id, uuid, over_time_code, over_time_percentage, over_time_hour, organization_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: password_resets; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.password_resets (email, token, created_at) FROM stdin;
\.


--
-- Data for Name: payment_types; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.payment_types (payment_type_id, uuid, payment_type_name, payment_type_code, created_by, deleted_at, created_at, updated_at) FROM stdin;
1	9ee6243d-0cc5-4420-b81b-0164c95e3b38	Cash	CS001	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
2	003951bd-d63f-4db4-92b6-c2e6f6ceb9ef	Mobile Network	MN002	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: permissions; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.permissions (id, name, guard_name, created_at, updated_at) FROM stdin;
1	Dashboard	web	2025-06-09 11:03:25	2025-06-09 11:03:25
2	Staff Officer	web	2025-06-09 11:03:25	2025-06-09 11:03:25
3	Project Manager	web	2025-06-09 11:03:25	2025-06-09 11:03:25
4	Head of Department	web	2025-06-09 11:03:25	2025-06-09 11:03:25
5	Accountant Officer	web	2025-06-09 11:03:25	2025-06-09 11:03:25
6	Chief Accountant	web	2025-06-09 11:03:25	2025-06-09 11:03:25
7	M&E Officer	web	2025-06-09 11:03:25	2025-06-09 11:03:25
8	HR Officer	web	2025-06-09 11:03:25	2025-06-09 11:03:25
9	Procurement Officer	web	2025-06-09 11:03:25	2025-06-09 11:03:25
10	Fund Source	web	2025-06-09 11:03:25	2025-06-09 11:03:25
11	Director	web	2025-06-09 11:03:25	2025-06-09 11:03:25
12	User Module	web	2025-06-09 11:03:25	2025-06-09 11:03:25
13	View User	web	2025-06-09 11:03:25	2025-06-09 11:03:25
14	Create User	web	2025-06-09 11:03:25	2025-06-09 11:03:25
15	Update User	web	2025-06-09 11:03:25	2025-06-09 11:03:25
16	Delete User	web	2025-06-09 11:03:25	2025-06-09 11:03:25
17	View Logs	web	2025-06-09 11:03:25	2025-06-09 11:03:25
18	View Role	web	2025-06-09 11:03:25	2025-06-09 11:03:25
19	Create Role	web	2025-06-09 11:03:25	2025-06-09 11:03:25
20	Update Role	web	2025-06-09 11:03:25	2025-06-09 11:03:25
21	Delete Role	web	2025-06-09 11:03:25	2025-06-09 11:03:25
22	View Permission	web	2025-06-09 11:03:25	2025-06-09 11:03:25
23	User Profile	web	2025-06-09 11:03:25	2025-06-09 11:03:25
24	Change Password	web	2025-06-09 11:03:25	2025-06-09 11:03:25
25	Setup Module	web	2025-06-09 11:03:25	2025-06-09 11:03:25
26	View Bank	web	2025-06-09 11:03:25	2025-06-09 11:03:25
27	Create Bank	web	2025-06-09 11:03:25	2025-06-09 11:03:25
28	Update Bank	web	2025-06-09 11:03:25	2025-06-09 11:03:25
29	Delete Bank	web	2025-06-09 11:03:25	2025-06-09 11:03:25
30	View Admin Hierarchy	web	2025-06-09 11:03:25	2025-06-09 11:03:25
31	Create Admin Hierarchy	web	2025-06-09 11:03:25	2025-06-09 11:03:25
32	Update Admin Hierarchy	web	2025-06-09 11:03:25	2025-06-09 11:03:25
33	Delete Admin Hierarchy	web	2025-06-09 11:03:25	2025-06-09 11:03:25
34	View Employment Type	web	2025-06-09 11:03:25	2025-06-09 11:03:25
35	Create Employment Type	web	2025-06-09 11:03:25	2025-06-09 11:03:25
36	Update Employment Type	web	2025-06-09 11:03:25	2025-06-09 11:03:25
37	Delete Employment Type	web	2025-06-09 11:03:25	2025-06-09 11:03:25
38	View Organization	web	2025-06-09 11:03:25	2025-06-09 11:03:25
39	Create Organization	web	2025-06-09 11:03:25	2025-06-09 11:03:25
40	Update Organization	web	2025-06-09 11:03:25	2025-06-09 11:03:25
41	Delete Organization	web	2025-06-09 11:03:25	2025-06-09 11:03:25
42	Change Organization Logo	web	2025-06-09 11:03:25	2025-06-09 11:03:25
43	View Fund Source Type	web	2025-06-09 11:03:25	2025-06-09 11:03:25
44	Create Fund Source Type	web	2025-06-09 11:03:25	2025-06-09 11:03:25
45	Update Fund Source Type	web	2025-06-09 11:03:25	2025-06-09 11:03:25
46	Delete Fund Source Type	web	2025-06-09 11:03:25	2025-06-09 11:03:25
47	View Fund Source	web	2025-06-09 11:03:25	2025-06-09 11:03:25
48	Create Fund Source	web	2025-06-09 11:03:25	2025-06-09 11:03:25
49	Update Fund Source	web	2025-06-09 11:03:25	2025-06-09 11:03:25
50	Delete Fund Source	web	2025-06-09 11:03:25	2025-06-09 11:03:25
51	View Contract Type	web	2025-06-09 11:03:25	2025-06-09 11:03:25
52	Create Contract Type	web	2025-06-09 11:03:25	2025-06-09 11:03:25
53	Update Contract Type	web	2025-06-09 11:03:25	2025-06-09 11:03:25
54	Delete Contract Type	web	2025-06-09 11:03:25	2025-06-09 11:03:25
55	View Location	web	2025-06-09 11:03:25	2025-06-09 11:03:25
56	Create Location	web	2025-06-09 11:03:25	2025-06-09 11:03:25
57	Update Location	web	2025-06-09 11:03:25	2025-06-09 11:03:25
58	Delete Location	web	2025-06-09 11:03:25	2025-06-09 11:03:25
59	View Upload Type	web	2025-06-09 11:03:25	2025-06-09 11:03:25
60	Create Upload Type	web	2025-06-09 11:03:25	2025-06-09 11:03:25
61	Update Upload Type	web	2025-06-09 11:03:25	2025-06-09 11:03:25
62	Delete Upload Type	web	2025-06-09 11:03:25	2025-06-09 11:03:25
63	View Stage	web	2025-06-09 11:03:25	2025-06-09 11:03:25
64	Create Stage	web	2025-06-09 11:03:25	2025-06-09 11:03:25
65	Update Stage	web	2025-06-09 11:03:25	2025-06-09 11:03:25
66	Delete Stage	web	2025-06-09 11:03:25	2025-06-09 11:03:25
67	View Status	web	2025-06-09 11:03:25	2025-06-09 11:03:25
68	Create Status	web	2025-06-09 11:03:25	2025-06-09 11:03:25
69	Update Status	web	2025-06-09 11:03:25	2025-06-09 11:03:25
70	Delete Status	web	2025-06-09 11:03:25	2025-06-09 11:03:25
71	View Vendor	web	2025-06-09 11:03:25	2025-06-09 11:03:25
72	Create Vendor	web	2025-06-09 11:03:25	2025-06-09 11:03:25
73	Update Vendor	web	2025-06-09 11:03:25	2025-06-09 11:03:25
74	Delete Vendor	web	2025-06-09 11:03:25	2025-06-09 11:03:25
75	View Item	web	2025-06-09 11:03:25	2025-06-09 11:03:25
76	Create Item	web	2025-06-09 11:03:25	2025-06-09 11:03:25
77	Update Item	web	2025-06-09 11:03:25	2025-06-09 11:03:25
78	Delete Item	web	2025-06-09 11:03:25	2025-06-09 11:03:25
79	View Education Level	web	2025-06-09 11:03:25	2025-06-09 11:03:25
80	Create Education Level	web	2025-06-09 11:03:25	2025-06-09 11:03:25
81	Update Education Level	web	2025-06-09 11:03:25	2025-06-09 11:03:25
82	Delete Education Level	web	2025-06-09 11:03:25	2025-06-09 11:03:25
83	View Over Time Condition	web	2025-06-09 11:03:25	2025-06-09 11:03:25
84	Create Over Time Condition	web	2025-06-09 11:03:25	2025-06-09 11:03:25
85	Update Over Time Condition	web	2025-06-09 11:03:25	2025-06-09 11:03:25
86	Delete Over Time Condition	web	2025-06-09 11:03:25	2025-06-09 11:03:25
87	View Project Type	web	2025-06-09 11:03:26	2025-06-09 11:03:26
88	Create Project Type	web	2025-06-09 11:03:26	2025-06-09 11:03:26
89	Update Project Type	web	2025-06-09 11:03:26	2025-06-09 11:03:26
90	Delete Project Type	web	2025-06-09 11:03:26	2025-06-09 11:03:26
91	Create Leave Type	web	2025-06-09 11:03:26	2025-06-09 11:03:26
92	Update Leave Type	web	2025-06-09 11:03:26	2025-06-09 11:03:26
93	Delete Leave Type	web	2025-06-09 11:03:26	2025-06-09 11:03:26
94	View Leave Type	web	2025-06-09 11:03:26	2025-06-09 11:03:26
95	Create Leave Condition	web	2025-06-09 11:03:26	2025-06-09 11:03:26
96	Update Leave Condition	web	2025-06-09 11:03:26	2025-06-09 11:03:26
97	Delete Leave Condition	web	2025-06-09 11:03:26	2025-06-09 11:03:26
98	View Leave Condition	web	2025-06-09 11:03:26	2025-06-09 11:03:26
99	Create Payment Type	web	2025-06-09 11:03:26	2025-06-09 11:03:26
100	Update Payment Type	web	2025-06-09 11:03:26	2025-06-09 11:03:26
101	Delete Payment Type	web	2025-06-09 11:03:26	2025-06-09 11:03:26
102	View Payment Type	web	2025-06-09 11:03:26	2025-06-09 11:03:26
103	HR Module	web	2025-06-09 11:03:26	2025-06-09 11:03:26
104	Create Leave Request	web	2025-06-09 11:03:26	2025-06-09 11:03:26
105	Update Leave Request	web	2025-06-09 11:03:26	2025-06-09 11:03:26
106	Delete Leave Request	web	2025-06-09 11:03:26	2025-06-09 11:03:26
107	View Leave Request	web	2025-06-09 11:03:26	2025-06-09 11:03:26
108	Approve Leave Request	web	2025-06-09 11:03:26	2025-06-09 11:03:26
109	Denied Leave Request	web	2025-06-09 11:03:26	2025-06-09 11:03:26
110	Project Module	web	2025-06-09 11:03:26	2025-06-09 11:03:26
111	View Project	web	2025-06-09 11:03:26	2025-06-09 11:03:26
112	Create Project	web	2025-06-09 11:03:26	2025-06-09 11:03:26
113	Update Project	web	2025-06-09 11:03:26	2025-06-09 11:03:26
114	Delete Project	web	2025-06-09 11:03:26	2025-06-09 11:03:26
115	View Project Sub Activity	web	2025-06-09 11:03:26	2025-06-09 11:03:26
116	Create Project Sub Activity	web	2025-06-09 11:03:26	2025-06-09 11:03:26
117	Update Project Sub Activity	web	2025-06-09 11:03:26	2025-06-09 11:03:26
118	Delete Project Sub Activity	web	2025-06-09 11:03:26	2025-06-09 11:03:26
119	View Project Activity	web	2025-06-09 11:03:26	2025-06-09 11:03:26
120	Create Project Activity	web	2025-06-09 11:03:26	2025-06-09 11:03:26
121	Update Project Activity	web	2025-06-09 11:03:26	2025-06-09 11:03:26
122	Delete Project Activity	web	2025-06-09 11:03:26	2025-06-09 11:03:26
123	Approve Project Sub Activity	web	2025-06-09 11:03:26	2025-06-09 11:03:26
124	Denied Project Sub Activity	web	2025-06-09 11:03:26	2025-06-09 11:03:26
125	Approve Project Activity	web	2025-06-09 11:03:26	2025-06-09 11:03:26
126	Denied Project Activity	web	2025-06-09 11:03:26	2025-06-09 11:03:26
127	Complete Project Activity	web	2025-06-09 11:03:26	2025-06-09 11:03:26
128	Assign Vendor	web	2025-06-09 11:03:26	2025-06-09 11:03:26
129	Complete Project Sub Activity	web	2025-06-09 11:03:26	2025-06-09 11:03:26
130	Complete Project Main Activity	web	2025-06-09 11:03:26	2025-06-09 11:03:26
131	Asset Module	web	2025-06-09 11:03:26	2025-06-09 11:03:26
132	View Salary Scale	web	2025-06-09 11:03:26	2025-06-09 11:03:26
133	Create Salary Scale	web	2025-06-09 11:03:26	2025-06-09 11:03:26
134	Update Salary Scale	web	2025-06-09 11:03:26	2025-06-09 11:03:26
135	Delete Salary Scale	web	2025-06-09 11:03:26	2025-06-09 11:03:26
136	View Salary Slip	web	2025-06-09 11:03:26	2025-06-09 11:03:26
137	Create Salary Slip	web	2025-06-09 11:03:26	2025-06-09 11:03:26
138	Update Salary Slip	web	2025-06-09 11:03:26	2025-06-09 11:03:26
139	Delete Salary Slip	web	2025-06-09 11:03:26	2025-06-09 11:03:26
140	View Tax Deduction	web	2025-06-09 11:03:26	2025-06-09 11:03:26
141	Create Tax Deduction	web	2025-06-09 11:03:26	2025-06-09 11:03:26
142	Update Tax Deduction	web	2025-06-09 11:03:26	2025-06-09 11:03:26
143	Delete Tax Deduction	web	2025-06-09 11:03:26	2025-06-09 11:03:26
144	View Social Service Fund	web	2025-06-09 11:03:26	2025-06-09 11:03:26
145	Create Social Service Fund	web	2025-06-09 11:03:26	2025-06-09 11:03:26
146	Update Social Service Fund	web	2025-06-09 11:03:26	2025-06-09 11:03:26
147	Delete Social Service Fund	web	2025-06-09 11:03:26	2025-06-09 11:03:26
148	View Health Service Fund	web	2025-06-09 11:03:26	2025-06-09 11:03:26
149	Create Health Service Fund	web	2025-06-09 11:03:26	2025-06-09 11:03:26
150	Update Health Service Fund	web	2025-06-09 11:03:26	2025-06-09 11:03:26
151	Delete Health Service Fund	web	2025-06-09 11:03:26	2025-06-09 11:03:26
152	View Relation	web	2025-06-09 11:03:26	2025-06-09 11:03:26
153	Create Relation	web	2025-06-09 11:03:26	2025-06-09 11:03:26
154	Update Relation	web	2025-06-09 11:03:26	2025-06-09 11:03:26
155	Delete Relation	web	2025-06-09 11:03:26	2025-06-09 11:03:26
156	View Advance Salary Request	web	2025-06-09 11:03:26	2025-06-09 11:03:26
157	Create Advance Salary Request	web	2025-06-09 11:03:26	2025-06-09 11:03:26
158	Update Advance Salary Request	web	2025-06-09 11:03:26	2025-06-09 11:03:26
159	Delete Advance Salary Request	web	2025-06-09 11:03:26	2025-06-09 11:03:26
160	Approve Advance Salary Request	web	2025-06-09 11:03:26	2025-06-09 11:03:26
161	Denied Advance Salary Request	web	2025-06-09 11:03:26	2025-06-09 11:03:26
162	View Confidential Document	web	2025-06-09 11:03:26	2025-06-09 11:03:26
163	Create Confidential Document	web	2025-06-09 11:03:26	2025-06-09 11:03:26
164	Update Confidential Document	web	2025-06-09 11:03:26	2025-06-09 11:03:26
165	Delete Confidential Document	web	2025-06-09 11:03:26	2025-06-09 11:03:26
166	Recive Confidential Document	web	2025-06-09 11:03:26	2025-06-09 11:03:26
167	View Asset Type	web	2025-06-09 11:03:26	2025-06-09 11:03:26
168	Create Asset Type	web	2025-06-09 11:03:26	2025-06-09 11:03:26
169	Update Asset Type	web	2025-06-09 11:03:26	2025-06-09 11:03:26
170	Delete Asset Type	web	2025-06-09 11:03:26	2025-06-09 11:03:26
171	View Transfer Type	web	2025-06-09 11:03:26	2025-06-09 11:03:26
172	Create Transfer Type	web	2025-06-09 11:03:26	2025-06-09 11:03:26
173	Update Transfer Type	web	2025-06-09 11:03:26	2025-06-09 11:03:26
174	Delete Transfer Type	web	2025-06-09 11:03:26	2025-06-09 11:03:26
175	View Asset	web	2025-06-09 11:03:26	2025-06-09 11:03:26
176	Create Asset	web	2025-06-09 11:03:26	2025-06-09 11:03:26
177	Update Asset	web	2025-06-09 11:03:26	2025-06-09 11:03:26
178	Delete Asset	web	2025-06-09 11:03:26	2025-06-09 11:03:26
179	Transfer Asset	web	2025-06-09 11:03:26	2025-06-09 11:03:26
180	Assign Staff Asset	web	2025-06-09 11:03:26	2025-06-09 11:03:26
181	Remove Staff Asset	web	2025-06-09 11:03:26	2025-06-09 11:03:26
182	Maintenances Asset	web	2025-06-09 11:03:26	2025-06-09 11:03:26
183	View Condition	web	2025-06-09 11:03:26	2025-06-09 11:03:26
184	Create Condition	web	2025-06-09 11:03:27	2025-06-09 11:03:27
185	Update Condition	web	2025-06-09 11:03:27	2025-06-09 11:03:27
186	Delete Condition	web	2025-06-09 11:03:27	2025-06-09 11:03:27
187	View Depreciation Type	web	2025-06-09 11:03:27	2025-06-09 11:03:27
188	Create Depreciation Type	web	2025-06-09 11:03:27	2025-06-09 11:03:27
189	Update Depreciation Type	web	2025-06-09 11:03:27	2025-06-09 11:03:27
190	Delete Depreciation Type	web	2025-06-09 11:03:27	2025-06-09 11:03:27
191	View Advertisement	web	2025-06-09 11:03:27	2025-06-09 11:03:27
192	Create Advertisement	web	2025-06-09 11:03:27	2025-06-09 11:03:27
193	Update Advertisement	web	2025-06-09 11:03:27	2025-06-09 11:03:27
194	Delete Advertisement	web	2025-06-09 11:03:27	2025-06-09 11:03:27
195	View Application	web	2025-06-09 11:03:27	2025-06-09 11:03:27
196	Create Application	web	2025-06-09 11:03:27	2025-06-09 11:03:27
197	Update Application	web	2025-06-09 11:03:27	2025-06-09 11:03:27
198	Delete Application	web	2025-06-09 11:03:27	2025-06-09 11:03:27
199	View Program	web	2025-06-09 11:03:27	2025-06-09 11:03:27
200	Create Program	web	2025-06-09 11:03:27	2025-06-09 11:03:27
201	Update Program	web	2025-06-09 11:03:27	2025-06-09 11:03:27
202	Delete Program	web	2025-06-09 11:03:27	2025-06-09 11:03:27
203	Publish Advertisement	web	2025-06-09 11:03:27	2025-06-09 11:03:27
204	Schedule Exam	web	2025-06-09 11:03:27	2025-06-09 11:03:27
205	create Exam Result	web	2025-06-09 11:03:27	2025-06-09 11:03:27
\.


--
-- Data for Name: personal_access_tokens; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.personal_access_tokens (id, tokenable_type, tokenable_id, name, token, abilities, last_used_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: programs; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.programs (programs_id, uuid, program_name, description, parent_id, organization_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: project_activity_staffs; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.project_activity_staffs (proj_act_staff_id, uuid, user_id, project_id, proj_stage_activity_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: project_attachments; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.project_attachments (project_attachment_id, uuid, file_name, upload_type_id, project_id, created_by, proj_stage_activity_id, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: project_fund_comments; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.project_fund_comments (project_fund_comment_id, uuid, project_id, fund_source_comment, fund_source_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: project_fund_sources; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.project_fund_sources (proj_fund_source_id, uuid, fund_start_date, fund_end_date, project_id, fund_source_id, fund_source_budget, unit, status, fund_contract, upload_type_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: project_request_paths; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.project_request_paths (project_request_path_id, uuid, permision_name, sequence, project_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: project_stage_activities; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.project_stage_activities (proj_stage_activity_id, uuid, project_id, stage_id, status_id, project_stage_id, activity_name, participant, number_day, total_budget, unit_cost, is_activity, activty_report, upload_type_id, parent_id, project_request_path_id, sequence, permision_name, is_published, status, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: project_stages; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.project_stages (project_stage_id, uuid, project_id, stage_id, status_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: project_types; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.project_types (proj_type_id, uuid, proj_type_name, proj_type_code, created_by, deleted_at, created_at, updated_at) FROM stdin;
1	f26bbdc1-910f-4e0b-8169-4dfe032b721d	Software	SOF001	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
2	fe57a283-2c36-4a3c-8869-99c38009519d	Network	NET002	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
3	64f35657-e250-4c5c-a5b6-9b597503b15f	Construction	CONS003	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
4	48bd966c-5d0d-4830-aa30-f09699523783	Purchase	PUR004	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: project_vendors; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.project_vendors (project_vendor_id, uuid, vendor_start_date, vendor_end_date, project_id, vendor_id, proj_fund_source_id, status, vendor_contract, upload_type_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: projects; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.projects (project_id, uuid, project_name, project_code, start_date, end_date, admin_hierarchy_id, proj_type_id, organization_id, status, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: relationships; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.relationships (relation_id, uuid, relation_name, relation_code, created_by, deleted_at, created_at, updated_at) FROM stdin;
1	31e1018a-887d-4204-b2da-b57e4d8e0aea	Spouse	SP001	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
2	e9d3331e-b7b1-44c2-b9dc-a3c2001ae929	Biological Child	BI002	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
3	5e56765a-dac5-442e-a2a1-fe9fa69bca4e	Parent	PR003	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
4	ee54ea34-a63b-4cf3-8d9d-d76cd7f17df6	Adopted Child	AD004	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
5	2049f6da-cec9-4f04-89be-c45ab5582b03	Cared Child	CR005	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: rental_assets; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.rental_assets (rental_asset_id, uuid, rent_period, rent_cost, rent_si_unit, rent_start_date, rent_end_date, rent_file_name, upload_type_id, asset_registration_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: rental_peoples; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.rental_peoples (rental_people_id, uuid, first_name, middle_name, last_name, address, gender, phone_no, email, identity_file_name, upload_type_id, asset_registration_id, rental_asset_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: role_has_permissions; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.role_has_permissions (permission_id, role_id) FROM stdin;
1	1
2	1
3	1
4	1
5	1
6	1
7	1
8	1
9	1
10	1
11	1
12	1
13	1
14	1
15	1
16	1
17	1
18	1
19	1
20	1
21	1
22	1
23	1
24	1
25	1
26	1
27	1
28	1
29	1
30	1
31	1
32	1
33	1
34	1
35	1
36	1
37	1
38	1
39	1
40	1
41	1
42	1
43	1
44	1
45	1
46	1
47	1
48	1
49	1
50	1
51	1
52	1
53	1
54	1
55	1
56	1
57	1
58	1
59	1
60	1
61	1
62	1
63	1
64	1
65	1
66	1
67	1
68	1
69	1
70	1
71	1
72	1
73	1
74	1
75	1
76	1
77	1
78	1
79	1
80	1
81	1
82	1
83	1
84	1
85	1
86	1
87	1
88	1
89	1
90	1
91	1
92	1
93	1
94	1
95	1
96	1
97	1
98	1
99	1
100	1
101	1
102	1
103	1
104	1
105	1
106	1
107	1
108	1
109	1
110	1
111	1
112	1
113	1
114	1
115	1
116	1
117	1
118	1
119	1
120	1
121	1
122	1
123	1
124	1
125	1
126	1
127	1
128	1
129	1
130	1
131	1
132	1
133	1
134	1
135	1
136	1
137	1
138	1
139	1
140	1
141	1
142	1
143	1
144	1
145	1
146	1
147	1
148	1
149	1
150	1
151	1
152	1
153	1
154	1
155	1
156	1
157	1
158	1
159	1
160	1
161	1
162	1
163	1
164	1
165	1
166	1
167	1
168	1
169	1
170	1
171	1
172	1
173	1
174	1
175	1
176	1
177	1
178	1
179	1
180	1
181	1
182	1
183	1
184	1
185	1
186	1
187	1
188	1
189	1
190	1
191	1
192	1
193	1
194	1
195	1
196	1
197	1
198	1
199	1
200	1
201	1
202	1
203	1
204	1
205	1
1	4
12	4
13	4
14	4
15	4
16	4
17	4
18	4
19	4
20	4
21	4
22	4
23	4
24	4
25	4
26	4
27	4
28	4
30	4
33	4
34	4
38	4
42	4
43	4
47	4
48	4
49	4
50	4
51	4
55	4
59	4
60	4
61	4
62	4
63	4
67	4
71	4
72	4
73	4
74	4
75	4
76	4
77	4
78	4
79	4
80	4
81	4
82	4
83	4
84	4
85	4
86	4
87	4
88	4
89	4
90	4
91	4
92	4
93	4
94	4
95	4
96	4
97	4
98	4
102	4
103	4
104	4
105	4
106	4
107	4
110	4
111	4
115	4
119	4
131	4
132	4
133	4
134	4
135	4
136	4
137	4
138	4
139	4
140	4
141	4
142	4
143	4
144	4
145	4
146	4
147	4
148	4
149	4
150	4
151	4
152	4
156	4
157	4
158	4
159	4
162	4
163	4
164	4
165	4
166	4
167	4
168	4
169	4
170	4
171	4
172	4
173	4
174	4
175	4
176	4
177	4
178	4
179	4
180	4
181	4
183	4
184	4
185	4
186	4
187	4
188	4
189	4
190	4
191	4
192	4
193	4
194	4
195	4
196	4
197	4
198	4
199	4
200	4
201	4
202	4
203	4
204	4
205	4
1	10
11	10
12	10
13	10
17	10
23	10
24	10
25	10
26	10
30	10
34	10
38	10
43	10
47	10
51	10
55	10
59	10
63	10
67	10
71	10
75	10
79	10
83	10
87	10
94	10
98	10
102	10
103	10
104	10
105	10
106	10
107	10
108	10
109	10
110	10
111	10
115	10
119	10
123	10
124	10
125	10
126	10
130	10
131	10
132	10
136	10
140	10
144	10
148	10
152	10
156	10
160	10
161	10
162	10
163	10
164	10
165	10
166	10
167	10
168	10
169	10
170	10
171	10
172	10
173	10
174	10
175	10
176	10
177	10
178	10
179	10
180	10
181	10
183	10
187	10
188	10
189	10
190	10
191	10
192	10
193	10
194	10
195	10
196	10
197	10
198	10
199	10
203	10
204	10
205	10
1	9
7	9
23	9
24	9
26	9
30	9
34	9
38	9
43	9
47	9
51	9
55	9
59	9
63	9
67	9
71	9
75	9
83	9
87	9
94	9
98	9
102	9
104	9
105	9
106	9
107	9
110	9
111	9
115	9
119	9
123	9
124	9
125	9
126	9
130	9
132	9
136	9
140	9
144	9
148	9
152	9
156	9
157	9
158	9
159	9
162	9
163	9
164	9
165	9
166	9
167	9
171	9
175	9
183	9
187	9
191	9
195	9
196	9
197	9
198	9
199	9
1	6
5	6
23	6
24	6
26	6
30	6
34	6
38	6
43	6
47	6
51	6
55	6
59	6
63	6
67	6
71	6
75	6
83	6
87	6
94	6
98	6
102	6
104	6
105	6
106	6
107	6
110	6
111	6
115	6
119	6
123	6
124	6
125	6
126	6
132	6
136	6
140	6
144	6
148	6
152	6
156	6
157	6
158	6
159	6
162	6
163	6
164	6
165	6
166	6
167	6
171	6
175	6
183	6
187	6
191	6
196	6
197	6
198	6
1	7
5	7
6	7
23	7
24	7
26	7
30	7
34	7
38	7
43	7
47	7
51	7
55	7
59	7
63	7
67	7
71	7
75	7
83	7
87	7
94	7
98	7
102	7
104	7
105	7
106	7
107	7
110	7
111	7
115	7
119	7
123	7
124	7
125	7
126	7
130	7
132	7
136	7
140	7
144	7
148	7
152	7
156	7
157	7
158	7
159	7
160	7
161	7
162	7
163	7
164	7
165	7
166	7
167	7
171	7
175	7
187	7
191	7
195	7
196	7
197	7
198	7
199	7
1	8
4	8
23	8
24	8
26	8
30	8
38	8
43	8
47	8
51	8
55	8
63	8
67	8
71	8
72	8
73	8
75	8
83	8
87	8
94	8
98	8
102	8
104	8
105	8
106	8
107	8
108	8
109	8
110	8
111	8
115	8
119	8
123	8
124	8
128	8
132	8
136	8
140	8
144	8
148	8
152	8
156	8
157	8
158	8
159	8
162	8
163	8
164	8
165	8
166	8
167	8
171	8
175	8
183	8
187	8
191	8
196	8
197	8
198	8
1	5
3	5
23	5
24	5
26	5
30	5
38	5
43	5
47	5
51	5
55	5
63	5
67	5
71	5
72	5
73	5
75	5
83	5
87	5
94	5
98	5
102	5
104	5
105	5
106	5
107	5
110	5
111	5
112	5
113	5
114	5
115	5
119	5
120	5
121	5
122	5
123	5
124	5
127	5
128	5
130	5
132	5
136	5
140	5
144	5
148	5
152	5
156	5
157	5
158	5
159	5
162	5
163	5
164	5
165	5
166	5
167	5
171	5
175	5
187	5
191	5
195	5
196	5
197	5
198	5
199	5
1	2
2	2
23	2
24	2
26	2
30	2
38	2
43	2
47	2
51	2
55	2
63	2
67	2
71	2
75	2
79	2
83	2
87	2
94	2
98	2
102	2
104	2
105	2
106	2
107	2
110	2
111	2
115	2
116	2
117	2
118	2
119	2
129	2
132	2
136	2
140	2
144	2
148	2
152	2
156	2
157	2
158	2
159	2
162	2
163	2
164	2
165	2
167	2
171	2
175	2
187	2
191	2
195	2
196	2
197	2
198	2
199	2
1	3
8	3
13	3
14	3
15	3
16	3
17	3
23	3
24	3
26	3
30	3
34	3
38	3
43	3
47	3
51	3
55	3
63	3
67	3
71	3
79	3
83	3
87	3
94	3
102	3
103	3
104	3
105	3
106	3
107	3
108	3
109	3
132	3
133	3
134	3
135	3
136	3
137	3
138	3
139	3
140	3
141	3
142	3
143	3
144	3
145	3
146	3
147	3
148	3
149	3
150	3
151	3
152	3
156	3
157	3
158	3
159	3
160	3
161	3
162	3
163	3
164	3
165	3
166	3
167	3
171	3
175	3
187	3
191	3
192	3
193	3
194	3
195	3
196	3
197	3
198	3
199	3
200	3
201	3
202	3
203	3
204	3
205	3
1	11
9	11
23	11
24	11
26	11
30	11
38	11
43	11
47	11
51	11
55	11
63	11
67	11
71	11
75	11
79	11
83	11
87	11
94	11
98	11
102	11
104	11
105	11
106	11
107	11
110	11
111	11
115	11
116	11
117	11
118	11
119	11
129	11
131	11
132	11
136	11
140	11
144	11
148	11
152	11
156	11
157	11
158	11
159	11
162	11
163	11
164	11
165	11
166	11
167	11
171	11
175	11
176	11
177	11
178	11
179	11
180	11
181	11
183	11
187	11
188	11
189	11
190	11
191	11
195	11
196	11
197	11
198	11
199	11
1	12
10	12
23	12
24	12
26	12
30	12
38	12
43	12
47	12
51	12
55	12
63	12
67	12
71	12
75	12
83	12
87	12
102	12
110	12
111	12
115	12
119	12
140	12
144	12
148	12
152	12
162	12
163	12
164	12
165	12
166	12
167	12
171	12
175	12
183	12
187	12
1	14
12	14
13	14
14	14
15	14
16	14
17	14
18	14
19	14
20	14
21	14
22	14
23	14
24	14
25	14
26	14
27	14
28	14
30	14
33	14
34	14
38	14
42	14
43	14
47	14
48	14
49	14
50	14
51	14
55	14
59	14
60	14
61	14
62	14
63	14
67	14
71	14
72	14
73	14
74	14
75	14
76	14
77	14
78	14
79	14
80	14
81	14
82	14
87	14
88	14
89	14
90	14
102	14
110	14
111	14
115	14
119	14
1	15
2	15
23	15
24	15
26	15
30	15
38	15
43	15
47	15
51	15
55	15
63	15
67	15
71	15
75	15
79	15
87	15
102	15
110	15
111	15
115	15
116	15
117	15
118	15
119	15
129	15
144	15
148	15
152	15
162	15
163	15
164	15
165	15
1	16
3	16
23	16
24	16
26	16
30	16
38	16
43	16
47	16
51	16
55	16
63	16
67	16
71	16
72	16
73	16
75	16
87	16
102	16
110	16
111	16
112	16
113	16
114	16
115	16
119	16
120	16
121	16
122	16
123	16
124	16
127	16
128	16
130	16
144	16
148	16
152	16
162	16
163	16
164	16
165	16
166	16
1	17
5	17
23	17
24	17
26	17
30	17
34	17
38	17
43	17
47	17
51	17
55	17
59	17
63	17
67	17
71	17
75	17
87	17
102	17
110	17
111	17
115	17
119	17
123	17
124	17
125	17
126	17
144	17
148	17
152	17
162	17
163	17
164	17
165	17
166	17
1	18
5	18
6	18
23	18
24	18
26	18
30	18
38	18
43	18
47	18
51	18
55	18
59	18
63	18
67	18
71	18
75	18
87	18
102	18
110	18
111	18
115	18
119	18
123	18
124	18
125	18
126	18
130	18
144	18
148	18
152	18
162	18
163	18
164	18
165	18
166	18
1	19
4	19
23	19
24	19
26	19
30	19
38	19
43	19
47	19
51	19
55	19
63	19
67	19
71	19
72	19
73	19
75	19
87	19
102	19
110	19
111	19
115	19
119	19
123	19
124	19
128	19
144	19
148	19
152	19
162	19
163	19
164	19
165	19
166	19
1	20
7	20
23	20
24	20
26	20
30	20
38	20
43	20
47	20
51	20
55	20
59	20
63	20
67	20
71	20
75	20
87	20
94	20
102	20
110	20
111	20
115	20
119	20
123	20
124	20
125	20
126	20
130	20
144	20
148	20
152	20
162	20
163	20
164	20
165	20
166	20
1	21
11	21
12	21
13	21
17	21
23	21
24	21
25	21
26	21
30	21
38	21
43	21
47	21
51	21
55	21
59	21
63	21
67	21
71	21
75	21
79	21
87	21
102	21
115	21
1	22
9	22
23	22
24	22
26	22
30	22
38	22
43	22
47	22
51	22
55	22
63	22
67	22
71	22
75	22
79	22
87	22
102	22
110	22
111	22
115	22
116	22
117	22
118	22
119	22
129	22
144	22
148	22
152	22
162	22
163	22
164	22
165	22
166	22
1	23
10	23
23	23
24	23
26	23
30	23
38	23
43	23
47	23
51	23
55	23
63	23
67	23
71	23
75	23
87	23
102	23
110	23
111	23
115	23
119	23
144	23
148	23
152	23
162	23
163	23
164	23
165	23
166	23
\.


--
-- Data for Name: roles; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.roles (id, name, guard_name, created_by, organization_id, deleted_at, created_at, updated_at) FROM stdin;
1	ROLE ADMIN	web	1	\N	\N	2025-06-09 11:03:27	2025-06-09 11:03:27
2	All Service Staff	web	1	\N	\N	2025-06-09 11:03:27	2025-06-09 11:03:27
3	All Service Human Resource	web	1	\N	\N	2025-06-09 11:03:27	2025-06-09 11:03:27
4	All Service Admin	web	1	\N	\N	2025-06-09 11:03:27	2025-06-09 11:03:27
5	All Service Project Manager	web	1	\N	\N	2025-06-09 11:03:27	2025-06-09 11:03:27
6	All Service Accountant	web	1	\N	\N	2025-06-09 11:03:27	2025-06-09 11:03:27
7	All Service Chief Accountant	web	1	\N	\N	2025-06-09 11:03:27	2025-06-09 11:03:27
8	All Service Head of Department	web	1	\N	\N	2025-06-09 11:03:27	2025-06-09 11:03:27
9	All Service Monitering and Evaluation	web	1	\N	\N	2025-06-09 11:03:27	2025-06-09 11:03:27
10	All Service Director	web	1	\N	\N	2025-06-09 11:03:27	2025-06-09 11:03:27
11	All Service Procurement	web	1	\N	\N	2025-06-09 11:03:27	2025-06-09 11:03:27
12	All Service Fund Source	web	1	\N	\N	2025-06-09 11:03:27	2025-06-09 11:03:27
13	Project Service Admin	web	1	\N	\N	2025-06-09 11:03:27	2025-06-09 11:03:27
14	Project Service - Admin	web	1	\N	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
15	Project Service - Staff	web	1	\N	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
16	Project Service - Project Manager	web	1	\N	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
17	Project Service - Accountant	web	1	\N	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
18	Project Service - Chief Accountant	web	1	\N	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
19	Project Service - Head of Department	web	1	\N	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
20	Project Service - Monitering and Evaluation	web	1	\N	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
21	Project Service - Director	web	1	\N	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
22	Project Service - Procurement	web	1	\N	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
23	Project Service - Fund Source	web	1	\N	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: salary_scales; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.salary_scales (salary_scale_id, uuid, scale_code, salary_amount, unit, stipend_percent, tax_percent, ssf_id, ssf_percent, hsf_id, hsf_percent, education_level_id, organization_id, fund_source_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
1	6c633b24-d840-406c-8288-633167206023	Default Code	0.00	TZS	0.00	0.00	1	3.50	1	3.50	9	\N	1	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: salary_slips; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.salary_slips (salary_slip_id, uuid, fund_source_id, month, year, status, organization_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: social_service_funds; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.social_service_funds (ssf_id, uuid, ssf_name, ssf_code, organization_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
1	e61aea71-a165-470f-982f-30a537a95dc9	Zanzibar Social Service Fund	ZSSF	\N	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: software_asset_access_roles; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.software_asset_access_roles (soft_asset_access_role_id, uuid, access_role, asset_registration_id, software_asset_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: software_assets; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.software_assets (software_asset_id, uuid, folder_name, access_type, ownership_type, soft_file_name, asset_registration_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: staff_assets; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.staff_assets (staff_asset_id, uuid, start_date, asset_registration_id, staff_id, user_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: staff_attachments; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.staff_attachments (staff_attachment_id, uuid, upload_type_id, upload_file, staff_id, user_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: staff_attendances; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.staff_attendances (id, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: staff_deductions; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.staff_deductions (staff_deduction_id, uuid, staff_id, app_comment, tax_deduction_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: staff_educations; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.staff_educations (staff_education_id, uuid, education_level_id, staff_id, user_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: staff_next_of_kins; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.staff_next_of_kins (staff_next_of_kin_id, uuid, first_name, middle_name, last_name, address, gender, phone_number, relation_id, house_no, staff_id, created_by, deleted_at, remember_token, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: staff_salary_scales; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.staff_salary_scales (staff_salary_scale_id, uuid, staff_id, salary_scale_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: staff_salary_slips; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.staff_salary_slips (staff_salary_slip_id, uuid, salary_slip_id, staff_id, admin_hierarchy_id, status, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: staff_stipends; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.staff_stipends (staff_stipend_id, uuid, staff_id, project_id, app_comment, allowance_percent, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: staffs; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.staffs (staff_id, uuid, user_id, payroll_no, ssf_number, hsf_number, tin_number, bank_id, bank_account_no, employment_status, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: stage_statuses; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.stage_statuses (stage_status_id, uuid, stage_id, status_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
1	f382bd2c-47b9-48dc-83c2-dc47bba4ac92	1	1	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
2	5b4646dd-ba84-4e41-a1ef-76a91fefa49a	1	2	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
3	33033dcd-7903-4fa1-ae30-2795ce7bcebb	1	6	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
4	1577411a-f751-44c4-8b38-e3ca57bbf96f	2	3	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
5	91abc2d6-aaba-434f-ae73-1f9c539afe89	2	4	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
6	aa870abf-20fb-455a-bb5e-c8022c5331a1	2	5	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
7	0e2afd4e-9e6e-49b1-9651-c37b0332cad6	2	6	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
8	ddc388be-bd65-436c-8807-607d9b0e4b7b	3	13	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
9	f474bb9f-4339-486c-bbb3-de802a5a56e2	3	6	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
10	710e30d2-e5ff-47dc-a402-e06b2ea7cd7a	4	7	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
11	bfd01736-cc06-473e-9324-05704c2e84f3	4	8	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
12	c1c54eba-5fe7-4934-9039-ae1f117bcb21	4	6	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
13	8f6128c2-af99-4d21-89de-85ddbb0d72d2	5	9	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
14	ebb4408b-eb40-4d24-9087-9c6ea7f42235	5	10	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
15	f334a902-77ce-400a-a25a-88310897a3fd	5	6	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
16	cc9db512-b8ae-44a6-80fe-6aa176c52730	6	11	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
17	9b7b9caf-6b48-4039-bb5a-c084172bd6e3	6	6	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
18	e07f9171-e549-4f9c-a0cc-1cd205985589	7	12	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
19	959e702b-0bc8-46d7-8b03-ae88e7422fec	7	6	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: stages; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.stages (stage_id, uuid, stage_name, stage_code, created_by, deleted_at, created_at, updated_at) FROM stdin;
1	f84ccd1d-97e8-4039-b71a-197e6cb871cd	Initialization	INITIALIZATION	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
2	bf24a983-4b15-4e28-85e5-3480392705a4	Requirement and Design	REQUIREMENT AND DESIGN	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
3	e9635755-6c7d-415b-b962-ec0717d31d34	Implementation	IMPLEMENTATION	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
4	d411b2ee-d9fe-4870-b31f-9c2f19ca4e07	Testing	TESTING	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
5	5c9fadb3-b7c8-428d-9c6e-99fa95dd1a12	Training	TRAINING	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
6	31ac82a1-1535-4fec-aa03-92e8e33741ab	Paylot	PAYLOT	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
7	8227d05d-f87c-4dfb-8958-72a93a20c09c	Lauch	LAUNCH	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: statuses; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.statuses (status_id, uuid, status_name, status_code, created_by, deleted_at, created_at, updated_at) FROM stdin;
1	309c197b-b59c-4141-8c2f-31e8868d187a	Proposal	PROPOSAL	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
2	d938a0a9-0057-4a28-96be-4259d7b2fd43	Term of Reference	TERM OF REFERENCE	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
3	74486d91-c215-4f91-b676-60802a20c268	Assessment or Review	ASSESSMENT OR REVIEW	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
4	05da1bed-7a98-4f56-9375-699bbeb207e0	Requirement	REQUIREMENT	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
5	f87937db-53cd-412b-ab0a-f82dd61b7736	Design	DESIGN	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
6	c7d961a2-28d2-4d49-9209-0b57ad52e55c	Completed	COMPLETED	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
7	dae7d1ab-bf32-4f69-b61f-242c462b5066	User Acceptance Test	USER ACCEPTANCE TEST	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
8	54423029-851e-4e93-abeb-eb611963a319	Bug Fixing	BUG FIXING	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
9	6675626d-3a5d-42fe-963a-d3e50484128e	End User Traininer	END USER TRAINER	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
10	87ec9bcd-a00c-4d33-b4f2-30800d32b0fa	Capacity Building	CAPACITY BUILDING	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
11	6b05761e-4237-4aa8-a4e6-175d747a6ebb	Paylot	PAYLOT	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
12	66391802-6990-4548-8217-11230febe984	Lauch	LAUNCH	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
13	23116a63-2883-4572-a15f-2aac1e279146	Implementation	IMPLEMENTATION	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: sub_activity_comments; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.sub_activity_comments (sub_activity_comment_id, uuid, project_id, status, activity_comment, proj_stage_activity_id, approved_by, project_request_path_id, sequence, permision_name, request_file, upload_type_id, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: tax_deductions; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.tax_deductions (tax_deduction_id, uuid, tax_deduction_name, tax_deduction_code, deduction_percent, organization_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: transfer_types; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.transfer_types (transfer_type_id, uuid, transfer_type_name, transfer_type_code, organization_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: upload_types; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.upload_types (upload_type_id, uuid, upload_name, upload_code, organization_id, for_all, created_by, deleted_at, created_at, updated_at) FROM stdin;
1	ee9ab093-ed3d-489c-a9df-c57c1658ecad	Birth Certificate	10000101	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
2	527f98c8-9ac8-4f45-b272-5b001bb4ede8	Passport Size	10000102	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
3	cbee019d-a154-487b-8d0c-022cbf045317	Certificate File	10000103	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
4	405e9544-d6fb-411f-862e-8118b0c7f076	Transcript File	10000104	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
5	c4c3d180-c2dd-4939-a55e-ee1d8cd0da1f	Identification File	10000105	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
6	58e2b2e2-b4b2-4141-91f9-2601f691ec6b	Job Description Document	10000106	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
7	55b4716a-ab92-4965-a0b8-7967b0beeb3e	Contract Document	10000107	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
8	80a69a10-d448-4322-8acd-75efeae0baa7	Director Activity Report	10000108	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
9	535fc9b8-8800-42e8-bd8c-95ec21500299	Funcd Source Contract	10000109	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
10	0b9f743c-eacd-46c0-b2d3-521b95d5f495	Vendor Contract	10000110	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
11	36f99e07-1493-4296-ab80-1f4adc126370	Sub Activity Financial Report	10000111	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
12	aea0d6f5-2bc4-4d2b-9b23-8cf5f2360126	Main Activity Budget	10000112	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
13	6710bd4f-de22-41f7-b394-987927b45ae0	M&E Activity Report	10000113	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
14	00c51704-df4e-4a63-9af3-2eb0909d8aa7	Project Manager Activity Report	10000114	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
15	76c07113-bc94-4303-a94b-e2d57512f3ad	Chief Accountant Activity Report	10000115	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
16	5d8aeab1-5d43-48ef-b5ba-5bd882228463	Sub Activity Request Document	10000116	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
17	97916a84-5f5e-40d3-94ed-7864c4d7a1fd	Payment Receipt	10000117	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
18	e2b2dcdf-d06f-478c-bfec-905a6d181971	Sub Activity Narrative Report	10000118	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
19	a122d90c-8622-431d-a07c-ebdb5ad90eb8	Quarterly Report	10000119	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
20	fc3eede5-eb35-45d1-842f-a002c7c6f103	Annual Report	10000120	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
21	9ee1db7f-b49a-42fd-9190-b490841519bd	Organization Logo	10000121	\N	1	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
22	24feb734-2e04-4674-9342-de2a6ba1dbd5	Advance Salary Request Document	10000122	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
23	862e3156-c473-4fdc-af74-20545f26ace8	Secretariat Document	10000123	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
24	1de1be40-dec7-4b3a-bfd6-d5096431c19e	Confidential Document	10000124	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
25	4041551c-8965-44bc-9e38-a159dd45e9c4	Asset Image	10000125	\N	2	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
26	b702144f-1423-4f90-889e-4927e3dd0661	Maintenance Document	10000126	\N	2	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
27	fc6e14f7-16da-45a1-9b64-f5962a7397e2	Warrant or Rent Document	10000127	\N	2	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
28	257781cc-ff74-403b-af39-cd06bc999b54	Sale Document	10000128	\N	0	1	\N	2025-06-09 11:03:30	2025-06-09 11:03:30
\.


--
-- Data for Name: used_activity_items; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.used_activity_items (used_activity_item_id, uuid, item_id, is_approved, payment_receipt, upload_type_id, payment_type_id, item_cost, proj_stage_activity_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: user_hierarchies; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.user_hierarchies (user_hierarche_id, uuid, employment_date, contract_end_date, title, admin_hierarchy_id, organization_id, employment_type_id, user_id, fund_source_id, status, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: user_over_times; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.user_over_times (user_status_id, uuid, over_time_amount, over_time_condition_id, organization_id, user_id, status, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.users (id, first_name, middle_name, last_name, address, gender, phone_no, date_of_birth, signature, email, login_status, email_verified_at, password, created_by, deleted_at, remember_token, created_at, updated_at) FROM stdin;
1	Super	User	Administrator	Kikwajuni	Male	0777555551	1990-10-30	\N	info@mohz.go.tz	0	\N	$2y$10$tuVi8xjM6UA5Qqqh8esnzuDIzEO4MxevtP0s0VF570PT.wZ.zhFnu	\N	\N	\N	2025-06-09 11:03:27	2025-06-09 11:03:27
\.


--
-- Data for Name: vendors; Type: TABLE DATA; Schema: public; Owner: haminass
--

COPY public.vendors (vendor_id, uuid, vendor_name, email, phone_number, location_id, organization_id, created_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Name: activity_log_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.activity_log_id_seq', 1, true);


--
-- Name: advance_salary_request_comments_adv_sala_requ_comment_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.advance_salary_request_comments_adv_sala_requ_comment_id_seq', 1, false);


--
-- Name: advance_salary_request_paths_adv_sala_req_path_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.advance_salary_request_paths_adv_sala_req_path_id_seq', 4, true);


--
-- Name: advance_salary_requests_advance_salary_request_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.advance_salary_requests_advance_salary_request_id_seq', 1, false);


--
-- Name: adver_positions_advert_position_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.adver_positions_advert_position_id_seq', 1, false);


--
-- Name: advertisement_programs_advert_program_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.advertisement_programs_advert_program_id_seq', 1, false);


--
-- Name: advertisements_advertisement_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.advertisements_advertisement_id_seq', 1, false);


--
-- Name: applicant_advert_attachments_applicant_advert_attach_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.applicant_advert_attachments_applicant_advert_attach_id_seq', 1, false);


--
-- Name: applicant_advertisements_applicant_advert_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.applicant_advertisements_applicant_advert_id_seq', 1, false);


--
-- Name: applicant_exams_applicant_exam_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.applicant_exams_applicant_exam_id_seq', 1, false);


--
-- Name: applicants_applicant_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.applicants_applicant_id_seq', 1, false);


--
-- Name: asset_attachments_asset_attachment_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.asset_attachments_asset_attachment_id_seq', 1, false);


--
-- Name: asset_buyers_asset_buyer_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.asset_buyers_asset_buyer_id_seq', 1, false);


--
-- Name: asset_conditions_asset_condition_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.asset_conditions_asset_condition_id_seq', 1, false);


--
-- Name: asset_departments_asset_department_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.asset_departments_asset_department_id_seq', 1, false);


--
-- Name: asset_link_devices_asset_link_device_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.asset_link_devices_asset_link_device_id_seq', 1, false);


--
-- Name: asset_maintenances_asset_maintenance_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.asset_maintenances_asset_maintenance_id_seq', 1, false);


--
-- Name: asset_registrations_asset_registration_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.asset_registrations_asset_registration_id_seq', 1, false);


--
-- Name: asset_specifications_asset_specification_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.asset_specifications_asset_specification_id_seq', 1, false);


--
-- Name: asset_types_asset_type_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.asset_types_asset_type_id_seq', 7, true);


--
-- Name: assets_asset_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.assets_asset_id_seq', 1, false);


--
-- Name: banks_bank_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.banks_bank_id_seq', 1, false);


--
-- Name: conditions_condition_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.conditions_condition_id_seq', 1, false);


--
-- Name: confidential_documents_confidential_document_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.confidential_documents_confidential_document_id_seq', 1, false);


--
-- Name: depreciation_types_depreciation_type_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.depreciation_types_depreciation_type_id_seq', 3, true);


--
-- Name: education_levels_education_level_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.education_levels_education_level_id_seq', 9, true);


--
-- Name: employment_types_employment_type_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.employment_types_employment_type_id_seq', 3, true);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: fund_source_types_fund_source_type_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.fund_source_types_fund_source_type_id_seq', 5, true);


--
-- Name: fund_sources_fund_source_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.fund_sources_fund_source_id_seq', 1, true);


--
-- Name: health_service_funds_hsf_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.health_service_funds_hsf_id_seq', 1, true);


--
-- Name: items_item_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.items_item_id_seq', 1, false);


--
-- Name: leave_comments_leave_comment_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.leave_comments_leave_comment_id_seq', 1, false);


--
-- Name: leave_conditions_leave_condition_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.leave_conditions_leave_condition_id_seq', 8, true);


--
-- Name: leave_request_paths_leave_request_path_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.leave_request_paths_leave_request_path_id_seq', 28, true);


--
-- Name: leave_requests_leave_request_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.leave_requests_leave_request_id_seq', 1, false);


--
-- Name: leave_types_leave_type_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.leave_types_leave_type_id_seq', 8, true);


--
-- Name: main_activity_items_main_activity_item_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.main_activity_items_main_activity_item_id_seq', 1, false);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.migrations_id_seq', 90, true);


--
-- Name: organization_documents_organization_document_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.organization_documents_organization_document_id_seq', 1, false);


--
-- Name: organizations_organization_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.organizations_organization_id_seq', 1, false);


--
-- Name: over_time_conditions_over_time_condition_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.over_time_conditions_over_time_condition_id_seq', 1, false);


--
-- Name: payment_types_payment_type_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.payment_types_payment_type_id_seq', 2, true);


--
-- Name: permissions_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.permissions_id_seq', 205, true);


--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.personal_access_tokens_id_seq', 1, false);


--
-- Name: programs_programs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.programs_programs_id_seq', 1, false);


--
-- Name: project_activity_staffs_proj_act_staff_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.project_activity_staffs_proj_act_staff_id_seq', 1, false);


--
-- Name: project_attachments_project_attachment_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.project_attachments_project_attachment_id_seq', 1, false);


--
-- Name: project_fund_comments_project_fund_comment_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.project_fund_comments_project_fund_comment_id_seq', 1, false);


--
-- Name: project_fund_sources_proj_fund_source_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.project_fund_sources_proj_fund_source_id_seq', 1, false);


--
-- Name: project_request_paths_project_request_path_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.project_request_paths_project_request_path_id_seq', 1, false);


--
-- Name: project_stage_activities_proj_stage_activity_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.project_stage_activities_proj_stage_activity_id_seq', 1, false);


--
-- Name: project_stages_project_stage_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.project_stages_project_stage_id_seq', 1, false);


--
-- Name: project_types_proj_type_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.project_types_proj_type_id_seq', 4, true);


--
-- Name: project_vendors_project_vendor_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.project_vendors_project_vendor_id_seq', 1, false);


--
-- Name: projects_project_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.projects_project_id_seq', 1, false);


--
-- Name: relationships_relation_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.relationships_relation_id_seq', 5, true);


--
-- Name: rental_assets_rental_asset_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.rental_assets_rental_asset_id_seq', 1, false);


--
-- Name: rental_peoples_rental_people_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.rental_peoples_rental_people_id_seq', 1, false);


--
-- Name: roles_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.roles_id_seq', 23, true);


--
-- Name: salary_scales_salary_scale_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.salary_scales_salary_scale_id_seq', 1, true);


--
-- Name: salary_slips_salary_slip_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.salary_slips_salary_slip_id_seq', 1, false);


--
-- Name: social_service_funds_ssf_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.social_service_funds_ssf_id_seq', 1, true);


--
-- Name: software_asset_access_roles_soft_asset_access_role_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.software_asset_access_roles_soft_asset_access_role_id_seq', 1, false);


--
-- Name: software_assets_software_asset_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.software_assets_software_asset_id_seq', 1, false);


--
-- Name: staff_assets_staff_asset_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.staff_assets_staff_asset_id_seq', 1, false);


--
-- Name: staff_attachments_staff_attachment_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.staff_attachments_staff_attachment_id_seq', 1, false);


--
-- Name: staff_attendances_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.staff_attendances_id_seq', 1, false);


--
-- Name: staff_deductions_staff_deduction_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.staff_deductions_staff_deduction_id_seq', 1, false);


--
-- Name: staff_educations_staff_education_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.staff_educations_staff_education_id_seq', 1, false);


--
-- Name: staff_next_of_kins_staff_next_of_kin_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.staff_next_of_kins_staff_next_of_kin_id_seq', 1, false);


--
-- Name: staff_salary_scales_staff_salary_scale_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.staff_salary_scales_staff_salary_scale_id_seq', 1, false);


--
-- Name: staff_salary_slips_staff_salary_slip_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.staff_salary_slips_staff_salary_slip_id_seq', 1, false);


--
-- Name: staff_stipends_staff_stipend_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.staff_stipends_staff_stipend_id_seq', 1, false);


--
-- Name: staffs_staff_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.staffs_staff_id_seq', 1, false);


--
-- Name: stage_statuses_stage_status_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.stage_statuses_stage_status_id_seq', 19, true);


--
-- Name: stages_stage_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.stages_stage_id_seq', 7, true);


--
-- Name: statuses_status_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.statuses_status_id_seq', 13, true);


--
-- Name: sub_activity_comments_sub_activity_comment_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.sub_activity_comments_sub_activity_comment_id_seq', 1, false);


--
-- Name: tax_deductions_tax_deduction_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.tax_deductions_tax_deduction_id_seq', 1, false);


--
-- Name: transfer_types_transfer_type_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.transfer_types_transfer_type_id_seq', 1, false);


--
-- Name: upload_types_upload_type_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.upload_types_upload_type_id_seq', 28, true);


--
-- Name: used_activity_items_used_activity_item_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.used_activity_items_used_activity_item_id_seq', 1, false);


--
-- Name: user_hierarchies_user_hierarche_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.user_hierarchies_user_hierarche_id_seq', 1, false);


--
-- Name: user_over_times_user_status_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.user_over_times_user_status_id_seq', 1, false);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.users_id_seq', 2, false);


--
-- Name: vendors_vendor_id_seq; Type: SEQUENCE SET; Schema: public; Owner: haminass
--

SELECT pg_catalog.setval('public.vendors_vendor_id_seq', 1, false);


--
-- Name: activity_log activity_log_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.activity_log
    ADD CONSTRAINT activity_log_pkey PRIMARY KEY (id);


--
-- Name: admin_hierarchies admin_hierarchies_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.admin_hierarchies
    ADD CONSTRAINT admin_hierarchies_pkey PRIMARY KEY (admin_hierarchy_id);


--
-- Name: advance_salary_request_comments advance_salary_request_comments_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.advance_salary_request_comments
    ADD CONSTRAINT advance_salary_request_comments_pkey PRIMARY KEY (adv_sala_requ_comment_id);


--
-- Name: advance_salary_request_paths advance_salary_request_paths_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.advance_salary_request_paths
    ADD CONSTRAINT advance_salary_request_paths_pkey PRIMARY KEY (adv_sala_req_path_id);


--
-- Name: advance_salary_requests advance_salary_requests_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.advance_salary_requests
    ADD CONSTRAINT advance_salary_requests_pkey PRIMARY KEY (advance_salary_request_id);


--
-- Name: adver_positions adver_positions_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.adver_positions
    ADD CONSTRAINT adver_positions_pkey PRIMARY KEY (advert_position_id);


--
-- Name: advertisement_programs advertisement_programs_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.advertisement_programs
    ADD CONSTRAINT advertisement_programs_pkey PRIMARY KEY (advert_program_id);


--
-- Name: advertisements advertisements_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.advertisements
    ADD CONSTRAINT advertisements_pkey PRIMARY KEY (advertisement_id);


--
-- Name: applicant_advert_attachments applicant_advert_attachments_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.applicant_advert_attachments
    ADD CONSTRAINT applicant_advert_attachments_pkey PRIMARY KEY (applicant_advert_attach_id);


--
-- Name: applicant_advertisements applicant_advertisements_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.applicant_advertisements
    ADD CONSTRAINT applicant_advertisements_pkey PRIMARY KEY (applicant_advert_id);


--
-- Name: applicant_exams applicant_exams_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.applicant_exams
    ADD CONSTRAINT applicant_exams_pkey PRIMARY KEY (applicant_exam_id);


--
-- Name: applicants applicants_email_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.applicants
    ADD CONSTRAINT applicants_email_unique UNIQUE (email);


--
-- Name: applicants applicants_phone_no_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.applicants
    ADD CONSTRAINT applicants_phone_no_unique UNIQUE (phone_no);


--
-- Name: applicants applicants_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.applicants
    ADD CONSTRAINT applicants_pkey PRIMARY KEY (applicant_id);


--
-- Name: asset_attachments asset_attachments_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_attachments
    ADD CONSTRAINT asset_attachments_pkey PRIMARY KEY (asset_attachment_id);


--
-- Name: asset_buyers asset_buyers_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_buyers
    ADD CONSTRAINT asset_buyers_pkey PRIMARY KEY (asset_buyer_id);


--
-- Name: asset_conditions asset_conditions_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_conditions
    ADD CONSTRAINT asset_conditions_pkey PRIMARY KEY (asset_condition_id);


--
-- Name: asset_departments asset_departments_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_departments
    ADD CONSTRAINT asset_departments_pkey PRIMARY KEY (asset_department_id);


--
-- Name: asset_link_devices asset_link_devices_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_link_devices
    ADD CONSTRAINT asset_link_devices_pkey PRIMARY KEY (asset_link_device_id);


--
-- Name: asset_maintenances asset_maintenances_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_maintenances
    ADD CONSTRAINT asset_maintenances_pkey PRIMARY KEY (asset_maintenance_id);


--
-- Name: asset_registrations asset_registrations_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_registrations
    ADD CONSTRAINT asset_registrations_pkey PRIMARY KEY (asset_registration_id);


--
-- Name: asset_registrations asset_registrations_registration_number_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_registrations
    ADD CONSTRAINT asset_registrations_registration_number_unique UNIQUE (registration_number);


--
-- Name: asset_registrations asset_registrations_serial_number_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_registrations
    ADD CONSTRAINT asset_registrations_serial_number_unique UNIQUE (serial_number);


--
-- Name: asset_specifications asset_specifications_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_specifications
    ADD CONSTRAINT asset_specifications_pkey PRIMARY KEY (asset_specification_id);


--
-- Name: asset_types asset_types_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_types
    ADD CONSTRAINT asset_types_pkey PRIMARY KEY (asset_type_id);


--
-- Name: asset_types asset_types_type_name_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_types
    ADD CONSTRAINT asset_types_type_name_unique UNIQUE (type_name);


--
-- Name: assets assets_model_number_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.assets
    ADD CONSTRAINT assets_model_number_unique UNIQUE (model_number);


--
-- Name: assets assets_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.assets
    ADD CONSTRAINT assets_pkey PRIMARY KEY (asset_id);


--
-- Name: banks banks_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.banks
    ADD CONSTRAINT banks_pkey PRIMARY KEY (bank_id);


--
-- Name: conditions conditions_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.conditions
    ADD CONSTRAINT conditions_pkey PRIMARY KEY (condition_id);


--
-- Name: confidential_documents confidential_documents_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.confidential_documents
    ADD CONSTRAINT confidential_documents_pkey PRIMARY KEY (confidential_document_id);


--
-- Name: depreciation_types depreciation_types_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.depreciation_types
    ADD CONSTRAINT depreciation_types_pkey PRIMARY KEY (depreciation_type_id);


--
-- Name: education_levels education_levels_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.education_levels
    ADD CONSTRAINT education_levels_pkey PRIMARY KEY (education_level_id);


--
-- Name: employment_types employment_types_employment_type_code_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.employment_types
    ADD CONSTRAINT employment_types_employment_type_code_unique UNIQUE (employment_type_code);


--
-- Name: employment_types employment_types_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.employment_types
    ADD CONSTRAINT employment_types_pkey PRIMARY KEY (employment_type_id);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: fund_source_types fund_source_types_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.fund_source_types
    ADD CONSTRAINT fund_source_types_pkey PRIMARY KEY (fund_source_type_id);


--
-- Name: fund_sources fund_sources_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.fund_sources
    ADD CONSTRAINT fund_sources_pkey PRIMARY KEY (fund_source_id);


--
-- Name: geographical_locations geographical_locations_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.geographical_locations
    ADD CONSTRAINT geographical_locations_pkey PRIMARY KEY (location_id);


--
-- Name: health_service_funds health_service_funds_hsf_name_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.health_service_funds
    ADD CONSTRAINT health_service_funds_hsf_name_unique UNIQUE (hsf_name);


--
-- Name: health_service_funds health_service_funds_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.health_service_funds
    ADD CONSTRAINT health_service_funds_pkey PRIMARY KEY (hsf_id);


--
-- Name: items items_item_name_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.items
    ADD CONSTRAINT items_item_name_unique UNIQUE (item_name);


--
-- Name: items items_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.items
    ADD CONSTRAINT items_pkey PRIMARY KEY (item_id);


--
-- Name: leave_comments leave_comments_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.leave_comments
    ADD CONSTRAINT leave_comments_pkey PRIMARY KEY (leave_comment_id);


--
-- Name: leave_conditions leave_conditions_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.leave_conditions
    ADD CONSTRAINT leave_conditions_pkey PRIMARY KEY (leave_condition_id);


--
-- Name: leave_request_paths leave_request_paths_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.leave_request_paths
    ADD CONSTRAINT leave_request_paths_pkey PRIMARY KEY (leave_request_path_id);


--
-- Name: leave_requests leave_requests_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.leave_requests
    ADD CONSTRAINT leave_requests_pkey PRIMARY KEY (leave_request_id);


--
-- Name: leave_types leave_types_leave_type_name_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.leave_types
    ADD CONSTRAINT leave_types_leave_type_name_unique UNIQUE (leave_type_name);


--
-- Name: leave_types leave_types_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.leave_types
    ADD CONSTRAINT leave_types_pkey PRIMARY KEY (leave_type_id);


--
-- Name: main_activity_items main_activity_items_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.main_activity_items
    ADD CONSTRAINT main_activity_items_pkey PRIMARY KEY (main_activity_item_id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: model_has_permissions model_has_permissions_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.model_has_permissions
    ADD CONSTRAINT model_has_permissions_pkey PRIMARY KEY (permission_id, model_id, model_type);


--
-- Name: organization_documents organization_documents_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.organization_documents
    ADD CONSTRAINT organization_documents_pkey PRIMARY KEY (organization_document_id);


--
-- Name: organizations organizations_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.organizations
    ADD CONSTRAINT organizations_pkey PRIMARY KEY (organization_id);


--
-- Name: over_time_conditions over_time_conditions_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.over_time_conditions
    ADD CONSTRAINT over_time_conditions_pkey PRIMARY KEY (over_time_condition_id);


--
-- Name: payment_types payment_types_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.payment_types
    ADD CONSTRAINT payment_types_pkey PRIMARY KEY (payment_type_id);


--
-- Name: permissions permissions_name_guard_name_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.permissions
    ADD CONSTRAINT permissions_name_guard_name_unique UNIQUE (name, guard_name);


--
-- Name: permissions permissions_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.permissions
    ADD CONSTRAINT permissions_pkey PRIMARY KEY (id);


--
-- Name: personal_access_tokens personal_access_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.personal_access_tokens
    ADD CONSTRAINT personal_access_tokens_pkey PRIMARY KEY (id);


--
-- Name: personal_access_tokens personal_access_tokens_token_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.personal_access_tokens
    ADD CONSTRAINT personal_access_tokens_token_unique UNIQUE (token);


--
-- Name: programs programs_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.programs
    ADD CONSTRAINT programs_pkey PRIMARY KEY (programs_id);


--
-- Name: project_activity_staffs project_activity_staffs_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_activity_staffs
    ADD CONSTRAINT project_activity_staffs_pkey PRIMARY KEY (proj_act_staff_id);


--
-- Name: project_attachments project_attachments_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_attachments
    ADD CONSTRAINT project_attachments_pkey PRIMARY KEY (project_attachment_id);


--
-- Name: project_fund_comments project_fund_comments_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_fund_comments
    ADD CONSTRAINT project_fund_comments_pkey PRIMARY KEY (project_fund_comment_id);


--
-- Name: project_fund_sources project_fund_sources_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_fund_sources
    ADD CONSTRAINT project_fund_sources_pkey PRIMARY KEY (proj_fund_source_id);


--
-- Name: project_request_paths project_request_paths_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_request_paths
    ADD CONSTRAINT project_request_paths_pkey PRIMARY KEY (project_request_path_id);


--
-- Name: project_stage_activities project_stage_activities_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_stage_activities
    ADD CONSTRAINT project_stage_activities_pkey PRIMARY KEY (proj_stage_activity_id);


--
-- Name: project_stages project_stages_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_stages
    ADD CONSTRAINT project_stages_pkey PRIMARY KEY (project_stage_id);


--
-- Name: project_types project_types_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_types
    ADD CONSTRAINT project_types_pkey PRIMARY KEY (proj_type_id);


--
-- Name: project_types project_types_proj_type_name_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_types
    ADD CONSTRAINT project_types_proj_type_name_unique UNIQUE (proj_type_name);


--
-- Name: project_vendors project_vendors_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_vendors
    ADD CONSTRAINT project_vendors_pkey PRIMARY KEY (project_vendor_id);


--
-- Name: projects projects_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.projects
    ADD CONSTRAINT projects_pkey PRIMARY KEY (project_id);


--
-- Name: relationships relationships_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.relationships
    ADD CONSTRAINT relationships_pkey PRIMARY KEY (relation_id);


--
-- Name: rental_assets rental_assets_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.rental_assets
    ADD CONSTRAINT rental_assets_pkey PRIMARY KEY (rental_asset_id);


--
-- Name: rental_peoples rental_peoples_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.rental_peoples
    ADD CONSTRAINT rental_peoples_pkey PRIMARY KEY (rental_people_id);


--
-- Name: role_has_permissions role_has_permissions_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.role_has_permissions
    ADD CONSTRAINT role_has_permissions_pkey PRIMARY KEY (permission_id, role_id);


--
-- Name: roles roles_name_guard_name_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_name_guard_name_unique UNIQUE (name, guard_name);


--
-- Name: roles roles_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_pkey PRIMARY KEY (id);


--
-- Name: salary_scales salary_scales_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.salary_scales
    ADD CONSTRAINT salary_scales_pkey PRIMARY KEY (salary_scale_id);


--
-- Name: salary_slips salary_slips_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.salary_slips
    ADD CONSTRAINT salary_slips_pkey PRIMARY KEY (salary_slip_id);


--
-- Name: social_service_funds social_service_funds_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.social_service_funds
    ADD CONSTRAINT social_service_funds_pkey PRIMARY KEY (ssf_id);


--
-- Name: social_service_funds social_service_funds_ssf_name_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.social_service_funds
    ADD CONSTRAINT social_service_funds_ssf_name_unique UNIQUE (ssf_name);


--
-- Name: software_asset_access_roles software_asset_access_roles_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.software_asset_access_roles
    ADD CONSTRAINT software_asset_access_roles_pkey PRIMARY KEY (soft_asset_access_role_id);


--
-- Name: software_assets software_assets_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.software_assets
    ADD CONSTRAINT software_assets_pkey PRIMARY KEY (software_asset_id);


--
-- Name: staff_assets staff_assets_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_assets
    ADD CONSTRAINT staff_assets_pkey PRIMARY KEY (staff_asset_id);


--
-- Name: staff_attachments staff_attachments_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_attachments
    ADD CONSTRAINT staff_attachments_pkey PRIMARY KEY (staff_attachment_id);


--
-- Name: staff_attendances staff_attendances_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_attendances
    ADD CONSTRAINT staff_attendances_pkey PRIMARY KEY (id);


--
-- Name: staff_deductions staff_deductions_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_deductions
    ADD CONSTRAINT staff_deductions_pkey PRIMARY KEY (staff_deduction_id);


--
-- Name: staff_educations staff_educations_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_educations
    ADD CONSTRAINT staff_educations_pkey PRIMARY KEY (staff_education_id);


--
-- Name: staff_next_of_kins staff_next_of_kins_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_next_of_kins
    ADD CONSTRAINT staff_next_of_kins_pkey PRIMARY KEY (staff_next_of_kin_id);


--
-- Name: staff_salary_scales staff_salary_scales_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_salary_scales
    ADD CONSTRAINT staff_salary_scales_pkey PRIMARY KEY (staff_salary_scale_id);


--
-- Name: staff_salary_slips staff_salary_slips_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_salary_slips
    ADD CONSTRAINT staff_salary_slips_pkey PRIMARY KEY (staff_salary_slip_id);


--
-- Name: staff_stipends staff_stipends_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_stipends
    ADD CONSTRAINT staff_stipends_pkey PRIMARY KEY (staff_stipend_id);


--
-- Name: staffs staffs_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staffs
    ADD CONSTRAINT staffs_pkey PRIMARY KEY (staff_id);


--
-- Name: stage_statuses stage_statuses_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.stage_statuses
    ADD CONSTRAINT stage_statuses_pkey PRIMARY KEY (stage_status_id);


--
-- Name: stages stages_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.stages
    ADD CONSTRAINT stages_pkey PRIMARY KEY (stage_id);


--
-- Name: stages stages_stage_name_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.stages
    ADD CONSTRAINT stages_stage_name_unique UNIQUE (stage_name);


--
-- Name: statuses statuses_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.statuses
    ADD CONSTRAINT statuses_pkey PRIMARY KEY (status_id);


--
-- Name: statuses statuses_status_name_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.statuses
    ADD CONSTRAINT statuses_status_name_unique UNIQUE (status_name);


--
-- Name: sub_activity_comments sub_activity_comments_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.sub_activity_comments
    ADD CONSTRAINT sub_activity_comments_pkey PRIMARY KEY (sub_activity_comment_id);


--
-- Name: tax_deductions tax_deductions_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.tax_deductions
    ADD CONSTRAINT tax_deductions_pkey PRIMARY KEY (tax_deduction_id);


--
-- Name: transfer_types transfer_types_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.transfer_types
    ADD CONSTRAINT transfer_types_pkey PRIMARY KEY (transfer_type_id);


--
-- Name: transfer_types transfer_types_transfer_type_name_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.transfer_types
    ADD CONSTRAINT transfer_types_transfer_type_name_unique UNIQUE (transfer_type_name);


--
-- Name: upload_types upload_types_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.upload_types
    ADD CONSTRAINT upload_types_pkey PRIMARY KEY (upload_type_id);


--
-- Name: upload_types upload_types_upload_code_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.upload_types
    ADD CONSTRAINT upload_types_upload_code_unique UNIQUE (upload_code);


--
-- Name: used_activity_items used_activity_items_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.used_activity_items
    ADD CONSTRAINT used_activity_items_pkey PRIMARY KEY (used_activity_item_id);


--
-- Name: user_hierarchies user_hierarchies_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.user_hierarchies
    ADD CONSTRAINT user_hierarchies_pkey PRIMARY KEY (user_hierarche_id);


--
-- Name: user_over_times user_over_times_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.user_over_times
    ADD CONSTRAINT user_over_times_pkey PRIMARY KEY (user_status_id);


--
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: vendors vendors_pkey; Type: CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.vendors
    ADD CONSTRAINT vendors_pkey PRIMARY KEY (vendor_id);


--
-- Name: activity_log_log_name_index; Type: INDEX; Schema: public; Owner: haminass
--

CREATE INDEX activity_log_log_name_index ON public.activity_log USING btree (log_name);


--
-- Name: causer; Type: INDEX; Schema: public; Owner: haminass
--

CREATE INDEX causer ON public.activity_log USING btree (causer_type, causer_id);


--
-- Name: model_has_permissions_model_id_model_type_index; Type: INDEX; Schema: public; Owner: haminass
--

CREATE INDEX model_has_permissions_model_id_model_type_index ON public.model_has_permissions USING btree (model_id, model_type);


--
-- Name: model_has_roles_model_id_model_type_index; Type: INDEX; Schema: public; Owner: haminass
--

CREATE INDEX model_has_roles_model_id_model_type_index ON public.model_has_roles USING btree (model_id, model_type);


--
-- Name: password_resets_email_index; Type: INDEX; Schema: public; Owner: haminass
--

CREATE INDEX password_resets_email_index ON public.password_resets USING btree (email);


--
-- Name: personal_access_tokens_tokenable_type_tokenable_id_index; Type: INDEX; Schema: public; Owner: haminass
--

CREATE INDEX personal_access_tokens_tokenable_type_tokenable_id_index ON public.personal_access_tokens USING btree (tokenable_type, tokenable_id);


--
-- Name: subject; Type: INDEX; Schema: public; Owner: haminass
--

CREATE INDEX subject ON public.activity_log USING btree (subject_type, subject_id);


--
-- Name: advance_salary_request_comments advance_salary_request_comments_advance_salary_request_id_forei; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.advance_salary_request_comments
    ADD CONSTRAINT advance_salary_request_comments_advance_salary_request_id_forei FOREIGN KEY (advance_salary_request_id) REFERENCES public.advance_salary_requests(advance_salary_request_id);


--
-- Name: advance_salary_requests advance_salary_requests_staff_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.advance_salary_requests
    ADD CONSTRAINT advance_salary_requests_staff_id_foreign FOREIGN KEY (staff_id) REFERENCES public.staffs(staff_id);


--
-- Name: adver_positions adver_positions_advertisement_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.adver_positions
    ADD CONSTRAINT adver_positions_advertisement_id_foreign FOREIGN KEY (advertisement_id) REFERENCES public.advertisements(advertisement_id);


--
-- Name: advertisement_programs advertisement_programs_advertisement_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.advertisement_programs
    ADD CONSTRAINT advertisement_programs_advertisement_id_foreign FOREIGN KEY (advertisement_id) REFERENCES public.advertisements(advertisement_id);


--
-- Name: advertisements advertisements_organization_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.advertisements
    ADD CONSTRAINT advertisements_organization_id_foreign FOREIGN KEY (organization_id) REFERENCES public.organizations(organization_id);


--
-- Name: applicant_advert_attachments applicant_advert_attachments_applicant_advert_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.applicant_advert_attachments
    ADD CONSTRAINT applicant_advert_attachments_applicant_advert_id_foreign FOREIGN KEY (applicant_advert_id) REFERENCES public.applicant_advertisements(applicant_advert_id);


--
-- Name: applicant_advert_attachments applicant_advert_attachments_applicant_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.applicant_advert_attachments
    ADD CONSTRAINT applicant_advert_attachments_applicant_id_foreign FOREIGN KEY (applicant_id) REFERENCES public.applicants(applicant_id);


--
-- Name: applicant_advertisements applicant_advertisements_advertisement_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.applicant_advertisements
    ADD CONSTRAINT applicant_advertisements_advertisement_id_foreign FOREIGN KEY (advertisement_id) REFERENCES public.advertisements(advertisement_id);


--
-- Name: applicant_advertisements applicant_advertisements_applicant_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.applicant_advertisements
    ADD CONSTRAINT applicant_advertisements_applicant_id_foreign FOREIGN KEY (applicant_id) REFERENCES public.applicants(applicant_id);


--
-- Name: applicant_exams applicant_exams_applicant_advert_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.applicant_exams
    ADD CONSTRAINT applicant_exams_applicant_advert_id_foreign FOREIGN KEY (applicant_advert_id) REFERENCES public.applicant_advertisements(applicant_advert_id);


--
-- Name: applicant_exams applicant_exams_applicant_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.applicant_exams
    ADD CONSTRAINT applicant_exams_applicant_id_foreign FOREIGN KEY (applicant_id) REFERENCES public.applicants(applicant_id);


--
-- Name: asset_attachments asset_attachments_asset_registration_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_attachments
    ADD CONSTRAINT asset_attachments_asset_registration_id_foreign FOREIGN KEY (asset_registration_id) REFERENCES public.asset_registrations(asset_registration_id);


--
-- Name: asset_conditions asset_conditions_asset_registration_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_conditions
    ADD CONSTRAINT asset_conditions_asset_registration_id_foreign FOREIGN KEY (asset_registration_id) REFERENCES public.asset_registrations(asset_registration_id);


--
-- Name: asset_conditions asset_conditions_condition_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_conditions
    ADD CONSTRAINT asset_conditions_condition_id_foreign FOREIGN KEY (condition_id) REFERENCES public.conditions(condition_id);


--
-- Name: asset_departments asset_departments_asset_registration_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_departments
    ADD CONSTRAINT asset_departments_asset_registration_id_foreign FOREIGN KEY (asset_registration_id) REFERENCES public.asset_registrations(asset_registration_id);


--
-- Name: asset_link_devices asset_link_devices_asset_registration_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_link_devices
    ADD CONSTRAINT asset_link_devices_asset_registration_id_foreign FOREIGN KEY (asset_registration_id) REFERENCES public.asset_registrations(asset_registration_id);


--
-- Name: asset_maintenances asset_maintenances_asset_registration_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_maintenances
    ADD CONSTRAINT asset_maintenances_asset_registration_id_foreign FOREIGN KEY (asset_registration_id) REFERENCES public.asset_registrations(asset_registration_id);


--
-- Name: asset_maintenances asset_maintenances_condition_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_maintenances
    ADD CONSTRAINT asset_maintenances_condition_id_foreign FOREIGN KEY (condition_id) REFERENCES public.conditions(condition_id);


--
-- Name: asset_registrations asset_registrations_asset_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_registrations
    ADD CONSTRAINT asset_registrations_asset_id_foreign FOREIGN KEY (asset_id) REFERENCES public.assets(asset_id);


--
-- Name: asset_registrations asset_registrations_fund_source_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_registrations
    ADD CONSTRAINT asset_registrations_fund_source_id_foreign FOREIGN KEY (fund_source_id) REFERENCES public.fund_sources(fund_source_id);


--
-- Name: asset_registrations asset_registrations_vendor_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_registrations
    ADD CONSTRAINT asset_registrations_vendor_id_foreign FOREIGN KEY (vendor_id) REFERENCES public.vendors(vendor_id);


--
-- Name: asset_specifications asset_specifications_asset_registration_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.asset_specifications
    ADD CONSTRAINT asset_specifications_asset_registration_id_foreign FOREIGN KEY (asset_registration_id) REFERENCES public.asset_registrations(asset_registration_id);


--
-- Name: assets assets_asset_type_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.assets
    ADD CONSTRAINT assets_asset_type_id_foreign FOREIGN KEY (asset_type_id) REFERENCES public.asset_types(asset_type_id);


--
-- Name: assets assets_organization_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.assets
    ADD CONSTRAINT assets_organization_id_foreign FOREIGN KEY (organization_id) REFERENCES public.organizations(organization_id);


--
-- Name: conditions conditions_organization_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.conditions
    ADD CONSTRAINT conditions_organization_id_foreign FOREIGN KEY (organization_id) REFERENCES public.organizations(organization_id);


--
-- Name: fund_sources fund_sources_fund_source_type_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.fund_sources
    ADD CONSTRAINT fund_sources_fund_source_type_id_foreign FOREIGN KEY (fund_source_type_id) REFERENCES public.fund_source_types(fund_source_type_id);


--
-- Name: leave_comments leave_comments_leave_request_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.leave_comments
    ADD CONSTRAINT leave_comments_leave_request_id_foreign FOREIGN KEY (leave_request_id) REFERENCES public.leave_requests(leave_request_id);


--
-- Name: leave_conditions leave_conditions_leave_type_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.leave_conditions
    ADD CONSTRAINT leave_conditions_leave_type_id_foreign FOREIGN KEY (leave_type_id) REFERENCES public.leave_types(leave_type_id);


--
-- Name: leave_request_paths leave_request_paths_leave_type_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.leave_request_paths
    ADD CONSTRAINT leave_request_paths_leave_type_id_foreign FOREIGN KEY (leave_type_id) REFERENCES public.leave_types(leave_type_id);


--
-- Name: leave_requests leave_requests_leave_type_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.leave_requests
    ADD CONSTRAINT leave_requests_leave_type_id_foreign FOREIGN KEY (leave_type_id) REFERENCES public.leave_types(leave_type_id);


--
-- Name: main_activity_items main_activity_items_item_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.main_activity_items
    ADD CONSTRAINT main_activity_items_item_id_foreign FOREIGN KEY (item_id) REFERENCES public.items(item_id);


--
-- Name: main_activity_items main_activity_items_proj_stage_activity_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.main_activity_items
    ADD CONSTRAINT main_activity_items_proj_stage_activity_id_foreign FOREIGN KEY (proj_stage_activity_id) REFERENCES public.project_stage_activities(proj_stage_activity_id);


--
-- Name: model_has_permissions model_has_permissions_permission_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.model_has_permissions
    ADD CONSTRAINT model_has_permissions_permission_id_foreign FOREIGN KEY (permission_id) REFERENCES public.permissions(id) ON DELETE CASCADE;


--
-- Name: model_has_roles model_has_roles_role_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.model_has_roles
    ADD CONSTRAINT model_has_roles_role_id_foreign FOREIGN KEY (role_id) REFERENCES public.roles(id);


--
-- Name: over_time_conditions over_time_conditions_organization_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.over_time_conditions
    ADD CONSTRAINT over_time_conditions_organization_id_foreign FOREIGN KEY (organization_id) REFERENCES public.organizations(organization_id);


--
-- Name: programs programs_organization_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.programs
    ADD CONSTRAINT programs_organization_id_foreign FOREIGN KEY (organization_id) REFERENCES public.organizations(organization_id);


--
-- Name: project_activity_staffs project_activity_staffs_project_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_activity_staffs
    ADD CONSTRAINT project_activity_staffs_project_id_foreign FOREIGN KEY (project_id) REFERENCES public.projects(project_id);


--
-- Name: project_attachments project_attachments_project_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_attachments
    ADD CONSTRAINT project_attachments_project_id_foreign FOREIGN KEY (project_id) REFERENCES public.projects(project_id);


--
-- Name: project_attachments project_attachments_upload_type_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_attachments
    ADD CONSTRAINT project_attachments_upload_type_id_foreign FOREIGN KEY (upload_type_id) REFERENCES public.upload_types(upload_type_id);


--
-- Name: project_fund_comments project_fund_comments_fund_source_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_fund_comments
    ADD CONSTRAINT project_fund_comments_fund_source_id_foreign FOREIGN KEY (fund_source_id) REFERENCES public.fund_sources(fund_source_id);


--
-- Name: project_fund_comments project_fund_comments_project_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_fund_comments
    ADD CONSTRAINT project_fund_comments_project_id_foreign FOREIGN KEY (project_id) REFERENCES public.projects(project_id);


--
-- Name: project_fund_sources project_fund_sources_fund_source_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_fund_sources
    ADD CONSTRAINT project_fund_sources_fund_source_id_foreign FOREIGN KEY (fund_source_id) REFERENCES public.fund_sources(fund_source_id);


--
-- Name: project_fund_sources project_fund_sources_project_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_fund_sources
    ADD CONSTRAINT project_fund_sources_project_id_foreign FOREIGN KEY (project_id) REFERENCES public.projects(project_id);


--
-- Name: project_request_paths project_request_paths_project_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_request_paths
    ADD CONSTRAINT project_request_paths_project_id_foreign FOREIGN KEY (project_id) REFERENCES public.projects(project_id);


--
-- Name: project_stage_activities project_stage_activities_project_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_stage_activities
    ADD CONSTRAINT project_stage_activities_project_id_foreign FOREIGN KEY (project_id) REFERENCES public.projects(project_id);


--
-- Name: project_stages project_stages_project_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_stages
    ADD CONSTRAINT project_stages_project_id_foreign FOREIGN KEY (project_id) REFERENCES public.projects(project_id);


--
-- Name: project_stages project_stages_stage_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_stages
    ADD CONSTRAINT project_stages_stage_id_foreign FOREIGN KEY (stage_id) REFERENCES public.stages(stage_id);


--
-- Name: project_stages project_stages_status_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_stages
    ADD CONSTRAINT project_stages_status_id_foreign FOREIGN KEY (status_id) REFERENCES public.statuses(status_id);


--
-- Name: project_vendors project_vendors_project_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_vendors
    ADD CONSTRAINT project_vendors_project_id_foreign FOREIGN KEY (project_id) REFERENCES public.projects(project_id);


--
-- Name: project_vendors project_vendors_vendor_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.project_vendors
    ADD CONSTRAINT project_vendors_vendor_id_foreign FOREIGN KEY (vendor_id) REFERENCES public.vendors(vendor_id);


--
-- Name: projects projects_admin_hierarchy_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.projects
    ADD CONSTRAINT projects_admin_hierarchy_id_foreign FOREIGN KEY (admin_hierarchy_id) REFERENCES public.admin_hierarchies(admin_hierarchy_id);


--
-- Name: projects projects_proj_type_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.projects
    ADD CONSTRAINT projects_proj_type_id_foreign FOREIGN KEY (proj_type_id) REFERENCES public.project_types(proj_type_id);


--
-- Name: rental_assets rental_assets_asset_registration_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.rental_assets
    ADD CONSTRAINT rental_assets_asset_registration_id_foreign FOREIGN KEY (asset_registration_id) REFERENCES public.asset_registrations(asset_registration_id);


--
-- Name: rental_peoples rental_peoples_asset_registration_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.rental_peoples
    ADD CONSTRAINT rental_peoples_asset_registration_id_foreign FOREIGN KEY (asset_registration_id) REFERENCES public.asset_registrations(asset_registration_id);


--
-- Name: rental_peoples rental_peoples_rental_asset_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.rental_peoples
    ADD CONSTRAINT rental_peoples_rental_asset_id_foreign FOREIGN KEY (rental_asset_id) REFERENCES public.rental_assets(rental_asset_id);


--
-- Name: role_has_permissions role_has_permissions_permission_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.role_has_permissions
    ADD CONSTRAINT role_has_permissions_permission_id_foreign FOREIGN KEY (permission_id) REFERENCES public.permissions(id) ON DELETE CASCADE;


--
-- Name: role_has_permissions role_has_permissions_role_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.role_has_permissions
    ADD CONSTRAINT role_has_permissions_role_id_foreign FOREIGN KEY (role_id) REFERENCES public.roles(id) ON DELETE CASCADE;


--
-- Name: salary_slips salary_slips_fund_source_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.salary_slips
    ADD CONSTRAINT salary_slips_fund_source_id_foreign FOREIGN KEY (fund_source_id) REFERENCES public.fund_sources(fund_source_id);


--
-- Name: software_asset_access_roles software_asset_access_roles_asset_registration_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.software_asset_access_roles
    ADD CONSTRAINT software_asset_access_roles_asset_registration_id_foreign FOREIGN KEY (asset_registration_id) REFERENCES public.asset_registrations(asset_registration_id);


--
-- Name: software_asset_access_roles software_asset_access_roles_software_asset_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.software_asset_access_roles
    ADD CONSTRAINT software_asset_access_roles_software_asset_id_foreign FOREIGN KEY (software_asset_id) REFERENCES public.software_assets(software_asset_id);


--
-- Name: software_assets software_assets_asset_registration_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.software_assets
    ADD CONSTRAINT software_assets_asset_registration_id_foreign FOREIGN KEY (asset_registration_id) REFERENCES public.asset_registrations(asset_registration_id);


--
-- Name: staff_assets staff_assets_asset_registration_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_assets
    ADD CONSTRAINT staff_assets_asset_registration_id_foreign FOREIGN KEY (asset_registration_id) REFERENCES public.asset_registrations(asset_registration_id);


--
-- Name: staff_attachments staff_attachments_staff_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_attachments
    ADD CONSTRAINT staff_attachments_staff_id_foreign FOREIGN KEY (staff_id) REFERENCES public.staffs(staff_id);


--
-- Name: staff_attachments staff_attachments_upload_type_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_attachments
    ADD CONSTRAINT staff_attachments_upload_type_id_foreign FOREIGN KEY (upload_type_id) REFERENCES public.upload_types(upload_type_id);


--
-- Name: staff_attachments staff_attachments_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_attachments
    ADD CONSTRAINT staff_attachments_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: staff_educations staff_educations_education_level_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_educations
    ADD CONSTRAINT staff_educations_education_level_id_foreign FOREIGN KEY (education_level_id) REFERENCES public.education_levels(education_level_id);


--
-- Name: staff_educations staff_educations_staff_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_educations
    ADD CONSTRAINT staff_educations_staff_id_foreign FOREIGN KEY (staff_id) REFERENCES public.staffs(staff_id);


--
-- Name: staff_educations staff_educations_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_educations
    ADD CONSTRAINT staff_educations_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: staff_salary_slips staff_salary_slips_salary_slip_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_salary_slips
    ADD CONSTRAINT staff_salary_slips_salary_slip_id_foreign FOREIGN KEY (salary_slip_id) REFERENCES public.salary_slips(salary_slip_id);


--
-- Name: staff_salary_slips staff_salary_slips_staff_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staff_salary_slips
    ADD CONSTRAINT staff_salary_slips_staff_id_foreign FOREIGN KEY (staff_id) REFERENCES public.staffs(staff_id);


--
-- Name: staffs staffs_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.staffs
    ADD CONSTRAINT staffs_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- Name: stage_statuses stage_statuses_stage_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.stage_statuses
    ADD CONSTRAINT stage_statuses_stage_id_foreign FOREIGN KEY (stage_id) REFERENCES public.stages(stage_id);


--
-- Name: stage_statuses stage_statuses_status_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.stage_statuses
    ADD CONSTRAINT stage_statuses_status_id_foreign FOREIGN KEY (status_id) REFERENCES public.statuses(status_id);


--
-- Name: sub_activity_comments sub_activity_comments_proj_stage_activity_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.sub_activity_comments
    ADD CONSTRAINT sub_activity_comments_proj_stage_activity_id_foreign FOREIGN KEY (proj_stage_activity_id) REFERENCES public.project_stage_activities(proj_stage_activity_id);


--
-- Name: transfer_types transfer_types_organization_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.transfer_types
    ADD CONSTRAINT transfer_types_organization_id_foreign FOREIGN KEY (organization_id) REFERENCES public.organizations(organization_id);


--
-- Name: used_activity_items used_activity_items_item_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.used_activity_items
    ADD CONSTRAINT used_activity_items_item_id_foreign FOREIGN KEY (item_id) REFERENCES public.items(item_id);


--
-- Name: used_activity_items used_activity_items_proj_stage_activity_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.used_activity_items
    ADD CONSTRAINT used_activity_items_proj_stage_activity_id_foreign FOREIGN KEY (proj_stage_activity_id) REFERENCES public.project_stage_activities(proj_stage_activity_id);


--
-- Name: user_hierarchies user_hierarchies_employment_type_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.user_hierarchies
    ADD CONSTRAINT user_hierarchies_employment_type_id_foreign FOREIGN KEY (employment_type_id) REFERENCES public.employment_types(employment_type_id);


--
-- Name: user_hierarchies user_hierarchies_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: haminass
--

ALTER TABLE ONLY public.user_hierarchies
    ADD CONSTRAINT user_hierarchies_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id);


--
-- haminassQL database dump complete
--

