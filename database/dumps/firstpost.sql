--
-- PostgreSQL database dump
--

\restrict yjks6ngwbmnYG4hlfd8WQxRX8WrHMrvYV1ThoZnGXDvNPmmxv6Ia5IlcZiPmbp4

-- Dumped from database version 16.16
-- Dumped by pg_dump version 16.16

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

ALTER TABLE IF EXISTS ONLY public.workspaces DROP CONSTRAINT IF EXISTS workspaces_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.workspaces DROP CONSTRAINT IF EXISTS workspaces_account_id_foreign;
ALTER TABLE IF EXISTS ONLY public.workspace_signatures DROP CONSTRAINT IF EXISTS workspace_signatures_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.workspace_labels DROP CONSTRAINT IF EXISTS workspace_labels_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.webhooks DROP CONSTRAINT IF EXISTS webhooks_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.webhook_logs DROP CONSTRAINT IF EXISTS webhook_logs_webhook_id_foreign;
ALTER TABLE IF EXISTS ONLY public.users DROP CONSTRAINT IF EXISTS users_account_id_foreign;
ALTER TABLE IF EXISTS ONLY public.user_workspace DROP CONSTRAINT IF EXISTS user_workspace_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.user_workspace DROP CONSTRAINT IF EXISTS user_workspace_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.tracked_links DROP CONSTRAINT IF EXISTS tracked_links_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.tracked_links DROP CONSTRAINT IF EXISTS tracked_links_social_account_id_foreign;
ALTER TABLE IF EXISTS ONLY public.tracked_links DROP CONSTRAINT IF EXISTS tracked_links_post_id_foreign;
ALTER TABLE IF EXISTS ONLY public.tracked_link_clicks DROP CONSTRAINT IF EXISTS tracked_link_clicks_tracked_link_id_foreign;
ALTER TABLE IF EXISTS ONLY public.telescope_entries_tags DROP CONSTRAINT IF EXISTS telescope_entries_tags_entry_uuid_foreign;
ALTER TABLE IF EXISTS ONLY public.subscriptions DROP CONSTRAINT IF EXISTS subscriptions_account_id_foreign;
ALTER TABLE IF EXISTS ONLY public.subscription_items DROP CONSTRAINT IF EXISTS subscription_items_subscription_id_foreign;
ALTER TABLE IF EXISTS ONLY public.social_accounts DROP CONSTRAINT IF EXISTS social_accounts_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rss_feeds DROP CONSTRAINT IF EXISTS rss_feeds_rss_feed_collection_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rss_feed_items DROP CONSTRAINT IF EXISTS rss_feed_items_rss_feed_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rss_feed_collections DROP CONSTRAINT IF EXISTS rss_feed_collections_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.rss_feeds DROP CONSTRAINT IF EXISTS rss_feed_cascade_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.repurposes DROP CONSTRAINT IF EXISTS repurposes_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.repurposes DROP CONSTRAINT IF EXISTS repurposes_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.repurposes DROP CONSTRAINT IF EXISTS repurposes_source_social_account_id_foreign;
ALTER TABLE IF EXISTS ONLY public.repurpose_items DROP CONSTRAINT IF EXISTS repurpose_items_repurpose_id_foreign;
ALTER TABLE IF EXISTS ONLY public.posts DROP CONSTRAINT IF EXISTS posts_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.posts DROP CONSTRAINT IF EXISTS posts_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.posts DROP CONSTRAINT IF EXISTS posts_social_account_id_foreign;
ALTER TABLE IF EXISTS ONLY public.posts DROP CONSTRAINT IF EXISTS posts_repurpose_item_id_foreign;
ALTER TABLE IF EXISTS ONLY public.posts DROP CONSTRAINT IF EXISTS posts_approved_by_foreign;
ALTER TABLE IF EXISTS ONLY public.posts DROP CONSTRAINT IF EXISTS posts_approval_requested_by_foreign;
ALTER TABLE IF EXISTS ONLY public.post_workspace_label DROP CONSTRAINT IF EXISTS post_workspace_label_workspace_label_id_foreign;
ALTER TABLE IF EXISTS ONLY public.post_workspace_label DROP CONSTRAINT IF EXISTS post_workspace_label_post_id_foreign;
ALTER TABLE IF EXISTS ONLY public.post_templates DROP CONSTRAINT IF EXISTS post_templates_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.post_templates DROP CONSTRAINT IF EXISTS post_templates_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.post_note_reactions DROP CONSTRAINT IF EXISTS post_note_reactions_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.post_note_reactions DROP CONSTRAINT IF EXISTS post_note_reactions_post_note_id_foreign;
ALTER TABLE IF EXISTS ONLY public.post_note_mentions DROP CONSTRAINT IF EXISTS post_note_mentions_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.post_note_mentions DROP CONSTRAINT IF EXISTS post_note_mentions_post_note_id_foreign;
ALTER TABLE IF EXISTS ONLY public.post_notes DROP CONSTRAINT IF EXISTS post_comments_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.post_notes DROP CONSTRAINT IF EXISTS post_comments_post_id_foreign;
ALTER TABLE IF EXISTS ONLY public.content_plan_sources DROP CONSTRAINT IF EXISTS plan_source_cascade_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.oauth_auth_codes DROP CONSTRAINT IF EXISTS oauth_auth_codes_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.oauth_access_tokens DROP CONSTRAINT IF EXISTS oauth_access_tokens_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.notification_preferences DROP CONSTRAINT IF EXISTS notification_preferences_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.medias DROP CONSTRAINT IF EXISTS medias_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.medias DROP CONSTRAINT IF EXISTS medias_rss_feed_item_id_foreign;
ALTER TABLE IF EXISTS ONLY public.medias DROP CONSTRAINT IF EXISTS medias_post_id_foreign;
ALTER TABLE IF EXISTS ONLY public.medias DROP CONSTRAINT IF EXISTS medias_idea_id_foreign;
ALTER TABLE IF EXISTS ONLY public.media_source_connections DROP CONSTRAINT IF EXISTS media_source_connections_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.invites DROP CONSTRAINT IF EXISTS invites_invited_by_foreign;
ALTER TABLE IF EXISTS ONLY public.invites DROP CONSTRAINT IF EXISTS invites_account_id_foreign;
ALTER TABLE IF EXISTS ONLY public.ideas DROP CONSTRAINT IF EXISTS ideas_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.ideas DROP CONSTRAINT IF EXISTS ideas_idea_stage_id_foreign;
ALTER TABLE IF EXISTS ONLY public.ideas DROP CONSTRAINT IF EXISTS ideas_content_plan_source_id_foreign;
ALTER TABLE IF EXISTS ONLY public.ideas DROP CONSTRAINT IF EXISTS ideas_approval_requested_by_foreign;
ALTER TABLE IF EXISTS ONLY public.idea_workspace_label DROP CONSTRAINT IF EXISTS idea_workspace_label_workspace_label_id_foreign;
ALTER TABLE IF EXISTS ONLY public.idea_workspace_label DROP CONSTRAINT IF EXISTS idea_workspace_label_idea_id_foreign;
ALTER TABLE IF EXISTS ONLY public.idea_stages DROP CONSTRAINT IF EXISTS idea_stages_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.ideas DROP CONSTRAINT IF EXISTS idea_cascade_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.content_plans DROP CONSTRAINT IF EXISTS content_plans_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.content_plans DROP CONSTRAINT IF EXISTS content_plans_brand_profile_id_foreign;
ALTER TABLE IF EXISTS ONLY public.content_plan_weeks DROP CONSTRAINT IF EXISTS content_plan_weeks_content_plan_id_foreign;
ALTER TABLE IF EXISTS ONLY public.content_plan_sources DROP CONSTRAINT IF EXISTS content_plan_sources_social_account_id_foreign;
ALTER TABLE IF EXISTS ONLY public.content_plan_reviews DROP CONSTRAINT IF EXISTS content_plan_reviews_sent_by_foreign;
ALTER TABLE IF EXISTS ONLY public.content_plan_reviews DROP CONSTRAINT IF EXISTS content_plan_reviews_content_plan_id_foreign;
ALTER TABLE IF EXISTS ONLY public.content_plan_items DROP CONSTRAINT IF EXISTS content_plan_items_scheduled_by_foreign;
ALTER TABLE IF EXISTS ONLY public.content_plan_items DROP CONSTRAINT IF EXISTS content_plan_items_post_id_foreign;
ALTER TABLE IF EXISTS ONLY public.content_plan_items DROP CONSTRAINT IF EXISTS content_plan_items_content_plan_week_id_foreign;
ALTER TABLE IF EXISTS ONLY public.content_plan_items DROP CONSTRAINT IF EXISTS content_plan_items_content_plan_id_foreign;
ALTER TABLE IF EXISTS ONLY public.content_plan_images DROP CONSTRAINT IF EXISTS content_plan_images_content_plan_item_id_foreign;
ALTER TABLE IF EXISTS ONLY public.content_plan_images DROP CONSTRAINT IF EXISTS content_plan_images_content_plan_id_foreign;
ALTER TABLE IF EXISTS ONLY public.content_plan_captions DROP CONSTRAINT IF EXISTS content_plan_captions_created_by_foreign;
ALTER TABLE IF EXISTS ONLY public.content_plan_captions DROP CONSTRAINT IF EXISTS content_plan_captions_content_plan_item_id_foreign;
ALTER TABLE IF EXISTS ONLY public.changelog_entry_views DROP CONSTRAINT IF EXISTS changelog_entry_views_user_id_foreign;
ALTER TABLE IF EXISTS ONLY public.changelog_entry_views DROP CONSTRAINT IF EXISTS changelog_entry_views_changelog_entry_id_foreign;
ALTER TABLE IF EXISTS ONLY public.brand_profiles DROP CONSTRAINT IF EXISTS brand_profiles_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.brand_profiles DROP CONSTRAINT IF EXISTS brand_profiles_social_account_id_foreign;
ALTER TABLE IF EXISTS ONLY public.analytics_sync_states DROP CONSTRAINT IF EXISTS analytics_sync_states_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.analytics_sync_states DROP CONSTRAINT IF EXISTS analytics_sync_states_social_account_id_foreign;
ALTER TABLE IF EXISTS ONLY public.analytics_publications DROP CONSTRAINT IF EXISTS analytics_publications_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.analytics_publications DROP CONSTRAINT IF EXISTS analytics_publications_social_account_id_foreign;
ALTER TABLE IF EXISTS ONLY public.analytics_publications DROP CONSTRAINT IF EXISTS analytics_publications_post_id_foreign;
ALTER TABLE IF EXISTS ONLY public.analytics_publication_daily_snapshots DROP CONSTRAINT IF EXISTS analytics_publication_daily_snapshots_publication_id_foreign;
ALTER TABLE IF EXISTS ONLY public.analytics_page_daily_insights DROP CONSTRAINT IF EXISTS analytics_page_daily_insights_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.analytics_page_daily_insights DROP CONSTRAINT IF EXISTS analytics_page_daily_insights_social_account_id_foreign;
ALTER TABLE IF EXISTS ONLY public.analytics_account_daily_snapshots DROP CONSTRAINT IF EXISTS analytics_account_daily_snapshots_workspace_id_foreign;
ALTER TABLE IF EXISTS ONLY public.analytics_account_daily_snapshots DROP CONSTRAINT IF EXISTS analytics_account_daily_snapshots_social_account_id_foreign;
ALTER TABLE IF EXISTS ONLY public.accounts DROP CONSTRAINT IF EXISTS accounts_plan_id_foreign;
ALTER TABLE IF EXISTS ONLY public.accounts DROP CONSTRAINT IF EXISTS accounts_owner_id_foreign;
ALTER TABLE IF EXISTS ONLY public.account_offer DROP CONSTRAINT IF EXISTS account_offer_offer_id_foreign;
ALTER TABLE IF EXISTS ONLY public.account_offer DROP CONSTRAINT IF EXISTS account_offer_account_id_foreign;
DROP INDEX IF EXISTS public.workspaces_account_id_id_index;
DROP INDEX IF EXISTS public.webhooks_workspace_id_status_index;
DROP INDEX IF EXISTS public.webhook_logs_webhook_id_index;
DROP INDEX IF EXISTS public.tracked_links_workspace_id_social_account_id_index;
DROP INDEX IF EXISTS public.tracked_links_post_id_index;
DROP INDEX IF EXISTS public.tracked_link_clicks_tracked_link_id_clicked_at_index;
DROP INDEX IF EXISTS public.telescope_entries_type_should_display_on_index_index;
DROP INDEX IF EXISTS public.telescope_entries_tags_tag_index;
DROP INDEX IF EXISTS public.telescope_entries_family_hash_index;
DROP INDEX IF EXISTS public.telescope_entries_created_at_index;
DROP INDEX IF EXISTS public.telescope_entries_batch_id_index;
DROP INDEX IF EXISTS public.subscriptions_account_id_stripe_status_index;
DROP INDEX IF EXISTS public.subscription_items_subscription_id_stripe_price_index;
DROP INDEX IF EXISTS public.social_accounts_workspace_id_position_index;
DROP INDEX IF EXISTS public.sessions_user_id_index;
DROP INDEX IF EXISTS public.sessions_last_activity_index;
DROP INDEX IF EXISTS public.rss_feeds_workspace_id_rss_feed_collection_id_index;
DROP INDEX IF EXISTS public.rss_feeds_rss_feed_collection_id_index;
DROP INDEX IF EXISTS public.rss_feeds_next_fetch_at_index;
DROP INDEX IF EXISTS public.rss_feed_items_rss_feed_id_published_at_index;
DROP INDEX IF EXISTS public.rss_feed_collections_workspace_id_position_index;
DROP INDEX IF EXISTS public.repurposes_status_next_poll_at_index;
DROP INDEX IF EXISTS public.repurpose_items_repurpose_id_status_index;
DROP INDEX IF EXISTS public.posts_workspace_id_status_scheduled_at_index;
DROP INDEX IF EXISTS public.posts_workspace_id_publish_status_published_at_index;
DROP INDEX IF EXISTS public.posts_workspace_id_origin_index;
DROP INDEX IF EXISTS public.posts_status_scheduled_at_index;
DROP INDEX IF EXISTS public.posts_status_published_at_index;
DROP INDEX IF EXISTS public.posts_social_account_id_status_scheduled_at_index;
DROP INDEX IF EXISTS public.posts_social_account_id_publish_status_published_at_index;
DROP INDEX IF EXISTS public.posts_social_account_id_platform_post_id_index;
DROP INDEX IF EXISTS public.posts_schedule_mode_status_scheduled_at_index;
DROP INDEX IF EXISTS public.posts_publish_status_retry_at_index;
DROP INDEX IF EXISTS public.posts_publish_status_last_reconciled_at_index;
DROP INDEX IF EXISTS public.posts_post_group_id_index;
DROP INDEX IF EXISTS public.posts_platform_post_id_index;
DROP INDEX IF EXISTS public.post_templates_workspace_id_visibility_created_at_index;
DROP INDEX IF EXISTS public.post_templates_workspace_id_user_id_index;
DROP INDEX IF EXISTS public.post_comments_post_id_created_at_index;
DROP INDEX IF EXISTS public.oauth_refresh_tokens_access_token_id_index;
DROP INDEX IF EXISTS public.oauth_device_codes_user_id_index;
DROP INDEX IF EXISTS public.oauth_device_codes_client_id_index;
DROP INDEX IF EXISTS public.oauth_clients_owner_type_owner_id_index;
DROP INDEX IF EXISTS public.oauth_auth_codes_user_id_index;
DROP INDEX IF EXISTS public.oauth_access_tokens_workspace_id_index;
DROP INDEX IF EXISTS public.oauth_access_tokens_user_id_index;
DROP INDEX IF EXISTS public.medias_workspace_id_index;
DROP INDEX IF EXISTS public.medias_rss_feed_item_id_index;
DROP INDEX IF EXISTS public.medias_post_id_index;
DROP INDEX IF EXISTS public.medias_path_index;
DROP INDEX IF EXISTS public.medias_mediable_type_mediable_id_index;
DROP INDEX IF EXISTS public.medias_mediable_type_mediable_id_collection_index;
DROP INDEX IF EXISTS public.medias_idea_id_index;
DROP INDEX IF EXISTS public.medias_group_id_index;
DROP INDEX IF EXISTS public.medias_collection_created_at_index;
DROP INDEX IF EXISTS public.jobs_queue_index;
DROP INDEX IF EXISTS public.ideas_workspace_id_idea_stage_id_position_index;
DROP INDEX IF EXISTS public.ideas_workspace_id_created_at_index;
DROP INDEX IF EXISTS public.ideas_generation_status_index;
DROP INDEX IF EXISTS public.ideas_approval_status_index;
DROP INDEX IF EXISTS public.idea_stages_workspace_id_position_index;
DROP INDEX IF EXISTS public.content_plan_items_status_publish_at_index;
DROP INDEX IF EXISTS public.content_plan_items_status_index;
DROP INDEX IF EXISTS public.content_plan_items_post_group_id_index;
DROP INDEX IF EXISTS public.content_plan_images_content_plan_item_id_position_index;
DROP INDEX IF EXISTS public.changelog_entries_published_on_index;
DROP INDEX IF EXISTS public.analytics_sync_states_collector_status_index;
DROP INDEX IF EXISTS public.analytics_publications_workspace_id_provider_published_at_index;
DROP INDEX IF EXISTS public.analytics_publications_workspace_id_platform_user_id_index;
DROP INDEX IF EXISTS public.analytics_publications_account_published_index;
DROP INDEX IF EXISTS public.analytics_page_daily_insights_workspace_id_date_index;
DROP INDEX IF EXISTS public.analytics_account_snapshots_identity_index;
DROP INDEX IF EXISTS public.analytics_account_daily_snapshots_workspace_id_date_index;
DROP INDEX IF EXISTS public.accounts_stripe_id_index;
DROP INDEX IF EXISTS public.account_offer_offer_id_redeemed_at_index;
ALTER TABLE IF EXISTS ONLY public.workspaces DROP CONSTRAINT IF EXISTS workspaces_pkey;
ALTER TABLE IF EXISTS ONLY public.workspace_signatures DROP CONSTRAINT IF EXISTS workspace_signatures_pkey;
ALTER TABLE IF EXISTS ONLY public.workspace_labels DROP CONSTRAINT IF EXISTS workspace_labels_pkey;
ALTER TABLE IF EXISTS ONLY public.webhooks DROP CONSTRAINT IF EXISTS webhooks_pkey;
ALTER TABLE IF EXISTS ONLY public.webhook_logs DROP CONSTRAINT IF EXISTS webhook_logs_pkey;
ALTER TABLE IF EXISTS ONLY public.users DROP CONSTRAINT IF EXISTS users_pkey;
ALTER TABLE IF EXISTS ONLY public.users DROP CONSTRAINT IF EXISTS users_google_id_unique;
ALTER TABLE IF EXISTS ONLY public.users DROP CONSTRAINT IF EXISTS users_github_id_unique;
ALTER TABLE IF EXISTS ONLY public.users DROP CONSTRAINT IF EXISTS users_email_unique;
ALTER TABLE IF EXISTS ONLY public.user_workspace DROP CONSTRAINT IF EXISTS user_workspace_pkey;
ALTER TABLE IF EXISTS ONLY public.tracked_links DROP CONSTRAINT IF EXISTS tracked_links_pkey;
ALTER TABLE IF EXISTS ONLY public.tracked_links DROP CONSTRAINT IF EXISTS tracked_links_code_unique;
ALTER TABLE IF EXISTS ONLY public.tracked_link_clicks DROP CONSTRAINT IF EXISTS tracked_link_clicks_pkey;
ALTER TABLE IF EXISTS ONLY public.telescope_monitoring DROP CONSTRAINT IF EXISTS telescope_monitoring_pkey;
ALTER TABLE IF EXISTS ONLY public.telescope_entries DROP CONSTRAINT IF EXISTS telescope_entries_uuid_unique;
ALTER TABLE IF EXISTS ONLY public.telescope_entries_tags DROP CONSTRAINT IF EXISTS telescope_entries_tags_pkey;
ALTER TABLE IF EXISTS ONLY public.telescope_entries DROP CONSTRAINT IF EXISTS telescope_entries_pkey;
ALTER TABLE IF EXISTS ONLY public.subscriptions DROP CONSTRAINT IF EXISTS subscriptions_stripe_id_unique;
ALTER TABLE IF EXISTS ONLY public.subscriptions DROP CONSTRAINT IF EXISTS subscriptions_pkey;
ALTER TABLE IF EXISTS ONLY public.subscription_items DROP CONSTRAINT IF EXISTS subscription_items_stripe_id_unique;
ALTER TABLE IF EXISTS ONLY public.subscription_items DROP CONSTRAINT IF EXISTS subscription_items_pkey;
ALTER TABLE IF EXISTS ONLY public.social_accounts DROP CONSTRAINT IF EXISTS social_accounts_workspace_platform_identity_unique;
ALTER TABLE IF EXISTS ONLY public.social_accounts DROP CONSTRAINT IF EXISTS social_accounts_pkey;
ALTER TABLE IF EXISTS ONLY public.sessions DROP CONSTRAINT IF EXISTS sessions_pkey;
ALTER TABLE IF EXISTS ONLY public.rss_feeds DROP CONSTRAINT IF EXISTS rss_feeds_workspace_id_url_hash_unique;
ALTER TABLE IF EXISTS ONLY public.rss_feeds DROP CONSTRAINT IF EXISTS rss_feeds_pkey;
ALTER TABLE IF EXISTS ONLY public.rss_feed_items DROP CONSTRAINT IF EXISTS rss_feed_items_rss_feed_id_guid_hash_unique;
ALTER TABLE IF EXISTS ONLY public.rss_feed_items DROP CONSTRAINT IF EXISTS rss_feed_items_pkey;
ALTER TABLE IF EXISTS ONLY public.rss_feed_collections DROP CONSTRAINT IF EXISTS rss_feed_collections_pkey;
ALTER TABLE IF EXISTS ONLY public.repurposes DROP CONSTRAINT IF EXISTS repurposes_source_format_unique;
ALTER TABLE IF EXISTS ONLY public.repurposes DROP CONSTRAINT IF EXISTS repurposes_pkey;
ALTER TABLE IF EXISTS ONLY public.repurpose_items DROP CONSTRAINT IF EXISTS repurpose_items_repurpose_id_source_media_id_unique;
ALTER TABLE IF EXISTS ONLY public.repurpose_items DROP CONSTRAINT IF EXISTS repurpose_items_pkey;
ALTER TABLE IF EXISTS ONLY public.posts DROP CONSTRAINT IF EXISTS posts_pkey;
ALTER TABLE IF EXISTS ONLY public.post_workspace_label DROP CONSTRAINT IF EXISTS post_workspace_label_pkey;
ALTER TABLE IF EXISTS ONLY public.post_templates DROP CONSTRAINT IF EXISTS post_templates_pkey;
ALTER TABLE IF EXISTS ONLY public.post_note_reactions DROP CONSTRAINT IF EXISTS post_note_reactions_post_note_id_user_id_emoji_unique;
ALTER TABLE IF EXISTS ONLY public.post_note_reactions DROP CONSTRAINT IF EXISTS post_note_reactions_pkey;
ALTER TABLE IF EXISTS ONLY public.post_note_mentions DROP CONSTRAINT IF EXISTS post_note_mentions_pkey;
ALTER TABLE IF EXISTS ONLY public.post_notes DROP CONSTRAINT IF EXISTS post_comments_pkey;
ALTER TABLE IF EXISTS ONLY public.plans DROP CONSTRAINT IF EXISTS plans_slug_unique;
ALTER TABLE IF EXISTS ONLY public.plans DROP CONSTRAINT IF EXISTS plans_pkey;
ALTER TABLE IF EXISTS ONLY public.password_reset_tokens DROP CONSTRAINT IF EXISTS password_reset_tokens_pkey;
ALTER TABLE IF EXISTS ONLY public.offers DROP CONSTRAINT IF EXISTS offers_slug_unique;
ALTER TABLE IF EXISTS ONLY public.offers DROP CONSTRAINT IF EXISTS offers_pkey;
ALTER TABLE IF EXISTS ONLY public.oauth_refresh_tokens DROP CONSTRAINT IF EXISTS oauth_refresh_tokens_pkey;
ALTER TABLE IF EXISTS ONLY public.oauth_device_codes DROP CONSTRAINT IF EXISTS oauth_device_codes_user_code_unique;
ALTER TABLE IF EXISTS ONLY public.oauth_device_codes DROP CONSTRAINT IF EXISTS oauth_device_codes_pkey;
ALTER TABLE IF EXISTS ONLY public.oauth_clients DROP CONSTRAINT IF EXISTS oauth_clients_pkey;
ALTER TABLE IF EXISTS ONLY public.oauth_auth_codes DROP CONSTRAINT IF EXISTS oauth_auth_codes_pkey;
ALTER TABLE IF EXISTS ONLY public.oauth_access_tokens DROP CONSTRAINT IF EXISTS oauth_access_tokens_pkey;
ALTER TABLE IF EXISTS ONLY public.notification_preferences DROP CONSTRAINT IF EXISTS notification_preferences_user_id_unique;
ALTER TABLE IF EXISTS ONLY public.notification_preferences DROP CONSTRAINT IF EXISTS notification_preferences_pkey;
ALTER TABLE IF EXISTS ONLY public.migrations DROP CONSTRAINT IF EXISTS migrations_pkey;
ALTER TABLE IF EXISTS ONLY public.medias DROP CONSTRAINT IF EXISTS medias_upload_token_unique;
ALTER TABLE IF EXISTS ONLY public.medias DROP CONSTRAINT IF EXISTS medias_pkey;
ALTER TABLE IF EXISTS ONLY public.media_source_connections DROP CONSTRAINT IF EXISTS media_source_connections_user_id_source_unique;
ALTER TABLE IF EXISTS ONLY public.media_source_connections DROP CONSTRAINT IF EXISTS media_source_connections_pkey;
ALTER TABLE IF EXISTS ONLY public.jobs DROP CONSTRAINT IF EXISTS jobs_pkey;
ALTER TABLE IF EXISTS ONLY public.job_batches DROP CONSTRAINT IF EXISTS job_batches_pkey;
ALTER TABLE IF EXISTS ONLY public.invites DROP CONSTRAINT IF EXISTS invites_pkey;
ALTER TABLE IF EXISTS ONLY public.invites DROP CONSTRAINT IF EXISTS invites_email_account_id_unique;
ALTER TABLE IF EXISTS ONLY public.ideas DROP CONSTRAINT IF EXISTS ideas_pkey;
ALTER TABLE IF EXISTS ONLY public.ideas DROP CONSTRAINT IF EXISTS ideas_content_plan_source_id_source_row_key_unique;
ALTER TABLE IF EXISTS ONLY public.idea_workspace_label DROP CONSTRAINT IF EXISTS idea_workspace_label_pkey;
ALTER TABLE IF EXISTS ONLY public.idea_stages DROP CONSTRAINT IF EXISTS idea_stages_pkey;
ALTER TABLE IF EXISTS ONLY public.failed_jobs DROP CONSTRAINT IF EXISTS failed_jobs_uuid_unique;
ALTER TABLE IF EXISTS ONLY public.failed_jobs DROP CONSTRAINT IF EXISTS failed_jobs_pkey;
ALTER TABLE IF EXISTS ONLY public.content_plans DROP CONSTRAINT IF EXISTS content_plans_pkey;
ALTER TABLE IF EXISTS ONLY public.content_plans DROP CONSTRAINT IF EXISTS content_plans_brand_profile_id_month_unique;
ALTER TABLE IF EXISTS ONLY public.content_plan_weeks DROP CONSTRAINT IF EXISTS content_plan_weeks_pkey;
ALTER TABLE IF EXISTS ONLY public.content_plan_sources DROP CONSTRAINT IF EXISTS content_plan_sources_workspace_id_sheet_id_gid_unique;
ALTER TABLE IF EXISTS ONLY public.content_plan_sources DROP CONSTRAINT IF EXISTS content_plan_sources_pkey;
ALTER TABLE IF EXISTS ONLY public.content_plan_reviews DROP CONSTRAINT IF EXISTS content_plan_reviews_pkey;
ALTER TABLE IF EXISTS ONLY public.content_plan_reviews DROP CONSTRAINT IF EXISTS content_plan_reviews_content_plan_id_round_unique;
ALTER TABLE IF EXISTS ONLY public.content_plan_items DROP CONSTRAINT IF EXISTS content_plan_items_pkey;
ALTER TABLE IF EXISTS ONLY public.content_plan_items DROP CONSTRAINT IF EXISTS content_plan_items_content_plan_id_code_unique;
ALTER TABLE IF EXISTS ONLY public.content_plan_images DROP CONSTRAINT IF EXISTS content_plan_images_pkey;
ALTER TABLE IF EXISTS ONLY public.content_plan_captions DROP CONSTRAINT IF EXISTS content_plan_captions_pkey;
ALTER TABLE IF EXISTS ONLY public.content_plan_captions DROP CONSTRAINT IF EXISTS content_plan_captions_content_plan_item_id_version_unique;
ALTER TABLE IF EXISTS ONLY public.changelog_entry_views DROP CONSTRAINT IF EXISTS changelog_entry_views_pkey;
ALTER TABLE IF EXISTS ONLY public.changelog_entry_views DROP CONSTRAINT IF EXISTS changelog_entry_views_changelog_entry_id_user_id_unique;
ALTER TABLE IF EXISTS ONLY public.changelog_entries DROP CONSTRAINT IF EXISTS changelog_entries_slug_unique;
ALTER TABLE IF EXISTS ONLY public.changelog_entries DROP CONSTRAINT IF EXISTS changelog_entries_pkey;
ALTER TABLE IF EXISTS ONLY public.cache DROP CONSTRAINT IF EXISTS cache_pkey;
ALTER TABLE IF EXISTS ONLY public.cache_locks DROP CONSTRAINT IF EXISTS cache_locks_pkey;
ALTER TABLE IF EXISTS ONLY public.brand_profiles DROP CONSTRAINT IF EXISTS brand_profiles_pkey;
ALTER TABLE IF EXISTS ONLY public.analytics_sync_states DROP CONSTRAINT IF EXISTS analytics_sync_states_social_account_id_collector_unique;
ALTER TABLE IF EXISTS ONLY public.analytics_sync_states DROP CONSTRAINT IF EXISTS analytics_sync_states_pkey;
ALTER TABLE IF EXISTS ONLY public.analytics_sync_states DROP CONSTRAINT IF EXISTS analytics_sync_states_identity_key_collector_unique;
ALTER TABLE IF EXISTS ONLY public.analytics_publications DROP CONSTRAINT IF EXISTS analytics_publications_social_account_key_remote_id_unique;
ALTER TABLE IF EXISTS ONLY public.analytics_publications DROP CONSTRAINT IF EXISTS analytics_publications_post_id_unique;
ALTER TABLE IF EXISTS ONLY public.analytics_publications DROP CONSTRAINT IF EXISTS analytics_publications_pkey;
ALTER TABLE IF EXISTS ONLY public.analytics_publication_daily_snapshots DROP CONSTRAINT IF EXISTS analytics_publication_daily_snapshots_publication_id_date_uniqu;
ALTER TABLE IF EXISTS ONLY public.analytics_publication_daily_snapshots DROP CONSTRAINT IF EXISTS analytics_publication_daily_snapshots_pkey;
ALTER TABLE IF EXISTS ONLY public.analytics_page_daily_insights DROP CONSTRAINT IF EXISTS analytics_page_daily_insights_social_account_id_date_unique;
ALTER TABLE IF EXISTS ONLY public.analytics_page_daily_insights DROP CONSTRAINT IF EXISTS analytics_page_daily_insights_pkey;
ALTER TABLE IF EXISTS ONLY public.analytics_account_daily_snapshots DROP CONSTRAINT IF EXISTS analytics_account_daily_snapshots_social_account_key_date_uniqu;
ALTER TABLE IF EXISTS ONLY public.analytics_account_daily_snapshots DROP CONSTRAINT IF EXISTS analytics_account_daily_snapshots_pkey;
ALTER TABLE IF EXISTS ONLY public.accounts DROP CONSTRAINT IF EXISTS accounts_pkey;
ALTER TABLE IF EXISTS ONLY public.account_offer DROP CONSTRAINT IF EXISTS account_offer_pkey;
ALTER TABLE IF EXISTS public.telescope_entries ALTER COLUMN sequence DROP DEFAULT;
ALTER TABLE IF EXISTS public.migrations ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.jobs ALTER COLUMN id DROP DEFAULT;
ALTER TABLE IF EXISTS public.failed_jobs ALTER COLUMN id DROP DEFAULT;
DROP TABLE IF EXISTS public.workspaces;
DROP TABLE IF EXISTS public.workspace_signatures;
DROP TABLE IF EXISTS public.workspace_labels;
DROP TABLE IF EXISTS public.webhooks;
DROP TABLE IF EXISTS public.webhook_logs;
DROP TABLE IF EXISTS public.users;
DROP TABLE IF EXISTS public.user_workspace;
DROP TABLE IF EXISTS public.tracked_links;
DROP TABLE IF EXISTS public.tracked_link_clicks;
DROP TABLE IF EXISTS public.telescope_monitoring;
DROP TABLE IF EXISTS public.telescope_entries_tags;
DROP SEQUENCE IF EXISTS public.telescope_entries_sequence_seq;
DROP TABLE IF EXISTS public.telescope_entries;
DROP TABLE IF EXISTS public.subscriptions;
DROP TABLE IF EXISTS public.subscription_items;
DROP TABLE IF EXISTS public.social_accounts;
DROP TABLE IF EXISTS public.sessions;
DROP TABLE IF EXISTS public.rss_feeds;
DROP TABLE IF EXISTS public.rss_feed_items;
DROP TABLE IF EXISTS public.rss_feed_collections;
DROP TABLE IF EXISTS public.repurposes;
DROP TABLE IF EXISTS public.repurpose_items;
DROP TABLE IF EXISTS public.posts;
DROP TABLE IF EXISTS public.post_workspace_label;
DROP TABLE IF EXISTS public.post_templates;
DROP TABLE IF EXISTS public.post_notes;
DROP TABLE IF EXISTS public.post_note_reactions;
DROP TABLE IF EXISTS public.post_note_mentions;
DROP TABLE IF EXISTS public.plans;
DROP TABLE IF EXISTS public.password_reset_tokens;
DROP TABLE IF EXISTS public.offers;
DROP TABLE IF EXISTS public.oauth_refresh_tokens;
DROP TABLE IF EXISTS public.oauth_device_codes;
DROP TABLE IF EXISTS public.oauth_clients;
DROP TABLE IF EXISTS public.oauth_auth_codes;
DROP TABLE IF EXISTS public.oauth_access_tokens;
DROP TABLE IF EXISTS public.notification_preferences;
DROP SEQUENCE IF EXISTS public.migrations_id_seq;
DROP TABLE IF EXISTS public.migrations;
DROP TABLE IF EXISTS public.medias;
DROP TABLE IF EXISTS public.media_source_connections;
DROP SEQUENCE IF EXISTS public.jobs_id_seq;
DROP TABLE IF EXISTS public.jobs;
DROP TABLE IF EXISTS public.job_batches;
DROP TABLE IF EXISTS public.invites;
DROP TABLE IF EXISTS public.ideas;
DROP TABLE IF EXISTS public.idea_workspace_label;
DROP TABLE IF EXISTS public.idea_stages;
DROP SEQUENCE IF EXISTS public.failed_jobs_id_seq;
DROP TABLE IF EXISTS public.failed_jobs;
DROP TABLE IF EXISTS public.content_plans;
DROP TABLE IF EXISTS public.content_plan_weeks;
DROP TABLE IF EXISTS public.content_plan_sources;
DROP TABLE IF EXISTS public.content_plan_reviews;
DROP TABLE IF EXISTS public.content_plan_items;
DROP TABLE IF EXISTS public.content_plan_images;
DROP TABLE IF EXISTS public.content_plan_captions;
DROP TABLE IF EXISTS public.changelog_entry_views;
DROP TABLE IF EXISTS public.changelog_entries;
DROP TABLE IF EXISTS public.cache_locks;
DROP TABLE IF EXISTS public.cache;
DROP TABLE IF EXISTS public.brand_profiles;
DROP TABLE IF EXISTS public.analytics_sync_states;
DROP TABLE IF EXISTS public.analytics_publications;
DROP TABLE IF EXISTS public.analytics_publication_daily_snapshots;
DROP TABLE IF EXISTS public.analytics_page_daily_insights;
DROP TABLE IF EXISTS public.analytics_account_daily_snapshots;
DROP TABLE IF EXISTS public.accounts;
DROP TABLE IF EXISTS public.account_offer;
SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: account_offer; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.account_offer (
    account_id uuid NOT NULL,
    offer_id uuid NOT NULL,
    claimed_at timestamp(0) without time zone NOT NULL,
    redeemed_at timestamp(0) without time zone
);


--
-- Name: accounts; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.accounts (
    id uuid NOT NULL,
    owner_id uuid,
    name character varying(255) NOT NULL,
    plan_id uuid,
    stripe_id character varying(255),
    pm_type character varying(255),
    pm_last_four character varying(255),
    trial_ends_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    onboarding_completed_at timestamp(0) without time zone,
    onboarding_dismissed_at timestamp(0) without time zone,
    onboarding_skipped_steps json,
    lifecycle_stage character varying(255),
    lifecycle_stage_changed_at timestamp(0) without time zone,
    activated_at timestamp(0) without time zone,
    first_paid_at timestamp(0) without time zone
);


--
-- Name: analytics_account_daily_snapshots; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.analytics_account_daily_snapshots (
    id uuid NOT NULL,
    workspace_id uuid NOT NULL,
    social_account_id uuid,
    social_account_key uuid NOT NULL,
    network character varying(32) NOT NULL,
    platform_user_id character varying(191) NOT NULL,
    platform character varying(32) NOT NULL,
    account_display_name character varying(255),
    account_username character varying(255),
    account_avatar_url text,
    date date NOT NULL,
    followers_count bigint,
    metrics json,
    provenance character varying(32) NOT NULL,
    "precision" character varying(32) NOT NULL,
    provider_observed_at timestamp(0) without time zone,
    collected_at timestamp(0) without time zone NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: analytics_page_daily_insights; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.analytics_page_daily_insights (
    id uuid NOT NULL,
    workspace_id uuid NOT NULL,
    social_account_id uuid NOT NULL,
    date date NOT NULL,
    metrics json NOT NULL,
    collected_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: analytics_publication_daily_snapshots; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.analytics_publication_daily_snapshots (
    id uuid NOT NULL,
    publication_id uuid NOT NULL,
    date date NOT NULL,
    collected_at timestamp(0) without time zone NOT NULL,
    provider_observed_at timestamp(0) without time zone,
    metrics json,
    reactions_count bigint,
    comments_count bigint,
    shares_count bigint,
    saves_count bigint,
    views_count bigint,
    impressions_count bigint,
    reach_count bigint,
    engagement_count bigint,
    exposure_count bigint,
    exposure_kind character varying(32),
    watch_time_milliseconds bigint,
    average_watch_time_milliseconds bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: analytics_publications; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.analytics_publications (
    id uuid NOT NULL,
    workspace_id uuid NOT NULL,
    social_account_id uuid,
    social_account_key uuid NOT NULL,
    network character varying(32) NOT NULL,
    platform_user_id character varying(191) NOT NULL,
    platform character varying(32) NOT NULL,
    remote_id character varying(191) NOT NULL,
    provider_published_at timestamp(0) without time zone NOT NULL,
    origin character varying(32) NOT NULL,
    content_type character varying(32) NOT NULL,
    availability character varying(32) NOT NULL,
    provider_content_type character varying(64),
    permalink text,
    excerpt text,
    preview_metadata json,
    account_display_name character varying(255),
    account_username character varying(255),
    account_avatar_url text,
    first_seen_at timestamp(0) without time zone NOT NULL,
    last_seen_at timestamp(0) without time zone NOT NULL,
    provider_synced_at timestamp(0) without time zone,
    provider_metadata json,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    post_dismissed_at timestamp(0) without time zone,
    metric_failures smallint DEFAULT '0'::smallint NOT NULL,
    post_id uuid
);


--
-- Name: analytics_sync_states; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.analytics_sync_states (
    id uuid NOT NULL,
    social_account_id uuid,
    workspace_id uuid,
    network character varying(32),
    platform_user_id character varying(191),
    identity_key character varying(64) NOT NULL,
    collector character varying(32) NOT NULL,
    status character varying(32) NOT NULL,
    checkpoint json,
    target_since timestamp(0) without time zone,
    oldest_reached_at timestamp(0) without time zone,
    high_watermark_at timestamp(0) without time zone,
    last_success_at timestamp(0) without time zone,
    last_error_category character varying(64),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: brand_profiles; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.brand_profiles (
    id uuid NOT NULL,
    workspace_id uuid NOT NULL,
    social_account_id uuid,
    name character varying(255) NOT NULL,
    description text,
    services text,
    audience text,
    pillars json,
    tone text,
    taboos text,
    hotline character varying(255),
    hashtags text,
    default_schedule json,
    approver_email character varying(255),
    sheet_url character varying(1000),
    timezone character varying(255) DEFAULT 'Asia/Ho_Chi_Minh'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    website character varying(1000),
    contact_email character varying(255),
    address character varying(500),
    signature_style character varying(10) DEFAULT 'vi'::character varying NOT NULL
);


--
-- Name: cache; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration integer NOT NULL
);


--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration integer NOT NULL
);


--
-- Name: changelog_entries; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.changelog_entries (
    id uuid NOT NULL,
    slug character varying(255) NOT NULL,
    title character varying(255) NOT NULL,
    tags json,
    body text NOT NULL,
    published_on date NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: changelog_entry_views; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.changelog_entry_views (
    id uuid NOT NULL,
    changelog_entry_id uuid NOT NULL,
    user_id uuid NOT NULL,
    reaction character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: content_plan_captions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.content_plan_captions (
    id uuid NOT NULL,
    content_plan_item_id uuid NOT NULL,
    version integer NOT NULL,
    caption text NOT NULL,
    hashtags text,
    source character varying(16) NOT NULL,
    guidance text,
    created_by uuid,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: content_plan_images; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.content_plan_images (
    id uuid NOT NULL,
    content_plan_id uuid NOT NULL,
    content_plan_item_id uuid,
    "position" integer DEFAULT 0 NOT NULL,
    disk character varying(32) NOT NULL,
    path character varying(255) NOT NULL,
    original_name character varying(255) NOT NULL,
    relative_path character varying(1000),
    mime_type character varying(64) NOT NULL,
    size bigint NOT NULL,
    width integer,
    height integer,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: content_plan_items; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.content_plan_items (
    id uuid NOT NULL,
    content_plan_id uuid NOT NULL,
    content_plan_week_id uuid,
    "position" integer DEFAULT 0 NOT NULL,
    code character varying(20) NOT NULL,
    publish_at timestamp(0) without time zone,
    pillar character varying(20),
    status character varying(30) DEFAULT 'planned'::character varying NOT NULL,
    angle text,
    hook text,
    image_text text,
    caption_points text,
    cta text,
    why_now text,
    notes text,
    post_url character varying(1000),
    boss_approved boolean DEFAULT false NOT NULL,
    boss_feedback text,
    caption text,
    hashtags text,
    media json,
    post_group_id uuid,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    scheduled_by uuid,
    publish_attempts smallint DEFAULT '0'::smallint NOT NULL,
    next_attempt_at timestamp(0) without time zone,
    publishing_at timestamp(0) without time zone,
    published_at timestamp(0) without time zone,
    publish_error text,
    post_id uuid,
    keep_off_calendar boolean DEFAULT false NOT NULL
);


--
-- Name: content_plan_reviews; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.content_plan_reviews (
    id uuid NOT NULL,
    content_plan_id uuid NOT NULL,
    round integer NOT NULL,
    approver_email character varying(255) NOT NULL,
    sent_by uuid,
    sent_at timestamp(0) without time zone NOT NULL,
    expires_at timestamp(0) without time zone NOT NULL,
    submitted_at timestamp(0) without time zone,
    items json NOT NULL,
    results json,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: content_plan_sources; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.content_plan_sources (
    id uuid NOT NULL,
    workspace_id uuid NOT NULL,
    social_account_id uuid NOT NULL,
    sheet_id character varying(255) NOT NULL,
    gid character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    last_synced_at timestamp(0) without time zone,
    last_error text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    brand_context text
);


--
-- Name: content_plan_weeks; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.content_plan_weeks (
    id uuid NOT NULL,
    content_plan_id uuid NOT NULL,
    "position" integer DEFAULT 0 NOT NULL,
    label character varying(500) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: content_plans; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.content_plans (
    id uuid NOT NULL,
    workspace_id uuid NOT NULL,
    brand_profile_id uuid NOT NULL,
    month date NOT NULL,
    title character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    ai_status character varying(255),
    ai_error text,
    ai_requested_at timestamp(0) without time zone,
    reminded_at timestamp(0) without time zone,
    writing_status character varying(255),
    writing_error text,
    writing_requested_at timestamp(0) without time zone
);


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: -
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
-- Name: idea_stages; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.idea_stages (
    id uuid NOT NULL,
    workspace_id uuid NOT NULL,
    name character varying(60) NOT NULL,
    "position" integer DEFAULT 0 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: idea_workspace_label; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.idea_workspace_label (
    idea_id uuid NOT NULL,
    workspace_label_id uuid NOT NULL
);


--
-- Name: ideas; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.ideas (
    id uuid NOT NULL,
    workspace_id uuid NOT NULL,
    user_id uuid,
    idea_stage_id uuid,
    title character varying(255),
    body text,
    media json,
    "position" integer DEFAULT 0 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    approval_status character varying(255),
    approval_channel_ids json,
    approval_requested_by uuid,
    approval_requested_at timestamp(0) without time zone,
    approval_decided_at timestamp(0) without time zone,
    approval_post_group_id uuid,
    approval_feedback text,
    approval_edited boolean DEFAULT false NOT NULL,
    content_plan_source_id uuid,
    source_row_key character varying(255),
    planned_publish_at timestamp(0) without time zone,
    source_brief json,
    generation_status character varying(255),
    regeneration_count smallint DEFAULT '0'::smallint NOT NULL,
    generation_error text
);


--
-- Name: invites; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.invites (
    id uuid NOT NULL,
    account_id uuid NOT NULL,
    invited_by uuid,
    email character varying(255) NOT NULL,
    workspaces json NOT NULL,
    accepted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    is_admin boolean DEFAULT false NOT NULL,
    requires_approval boolean DEFAULT false NOT NULL
);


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
-- Name: media_source_connections; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.media_source_connections (
    id uuid NOT NULL,
    user_id uuid NOT NULL,
    source character varying(255) NOT NULL,
    external_user_id character varying(255),
    external_team_id character varying(255),
    access_token text NOT NULL,
    refresh_token text NOT NULL,
    expires_at timestamp(0) without time zone NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: medias; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.medias (
    id uuid NOT NULL,
    group_id uuid,
    mediable_type character varying(255),
    mediable_id uuid,
    collection character varying(255) DEFAULT 'default'::character varying NOT NULL,
    type character varying(255) NOT NULL,
    path character varying(255) NOT NULL,
    original_filename character varying(255) NOT NULL,
    mime_type character varying(255) NOT NULL,
    size bigint NOT NULL,
    "order" integer DEFAULT 0 NOT NULL,
    meta json,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    upload_token uuid,
    workspace_id uuid,
    post_id uuid,
    idea_id uuid,
    rss_feed_item_id uuid
);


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
-- Name: notification_preferences; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.notification_preferences (
    id uuid NOT NULL,
    user_id uuid NOT NULL,
    post_published boolean DEFAULT true NOT NULL,
    post_failed boolean DEFAULT true NOT NULL,
    account_disconnected boolean DEFAULT true NOT NULL,
    post_note_added boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    collaboration boolean DEFAULT true NOT NULL
);


--
-- Name: oauth_access_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.oauth_access_tokens (
    id character(80) NOT NULL,
    user_id uuid,
    client_id uuid NOT NULL,
    workspace_id uuid,
    name character varying(255),
    scopes text,
    revoked boolean NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    expires_at timestamp(0) without time zone,
    last_used_at timestamp(0) without time zone
);


--
-- Name: oauth_auth_codes; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.oauth_auth_codes (
    id character(80) NOT NULL,
    user_id uuid NOT NULL,
    client_id uuid NOT NULL,
    scopes text,
    revoked boolean NOT NULL,
    expires_at timestamp(0) without time zone,
    workspace_id uuid
);


--
-- Name: oauth_clients; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.oauth_clients (
    id uuid NOT NULL,
    owner_type character varying(255),
    owner_id bigint,
    name character varying(255) NOT NULL,
    secret character varying(255),
    provider character varying(255),
    redirect_uris text NOT NULL,
    grant_types text NOT NULL,
    revoked boolean NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: oauth_device_codes; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.oauth_device_codes (
    id character(80) NOT NULL,
    user_id uuid,
    client_id uuid NOT NULL,
    user_code character(8) NOT NULL,
    scopes text NOT NULL,
    revoked boolean NOT NULL,
    user_approved_at timestamp(0) without time zone,
    last_polled_at timestamp(0) without time zone,
    expires_at timestamp(0) without time zone
);


--
-- Name: oauth_refresh_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.oauth_refresh_tokens (
    id character(80) NOT NULL,
    access_token_id character(80) NOT NULL,
    revoked boolean NOT NULL,
    expires_at timestamp(0) without time zone
);


--
-- Name: offers; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.offers (
    id uuid NOT NULL,
    slug character varying(255) NOT NULL,
    stripe_coupon_id character varying(255),
    trial_days smallint,
    allow_promotion_codes boolean DEFAULT false NOT NULL,
    requires_card boolean DEFAULT true NOT NULL,
    starts_at timestamp(0) without time zone NOT NULL,
    ends_at timestamp(0) without time zone,
    max_redemptions integer,
    first_subscription_only boolean DEFAULT false NOT NULL,
    show_banner boolean DEFAULT false NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


--
-- Name: plans; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.plans (
    id uuid NOT NULL,
    slug character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    stripe_monthly_price_id character varying(255),
    stripe_yearly_price_id character varying(255),
    sort integer DEFAULT 0 NOT NULL,
    is_archived boolean DEFAULT false NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    workspace_limit integer DEFAULT 1
);


--
-- Name: post_note_mentions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.post_note_mentions (
    post_note_id uuid NOT NULL,
    user_id uuid NOT NULL
);


--
-- Name: post_note_reactions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.post_note_reactions (
    id uuid NOT NULL,
    post_note_id uuid NOT NULL,
    user_id uuid NOT NULL,
    emoji character varying(64) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: post_notes; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.post_notes (
    id uuid NOT NULL,
    post_id uuid NOT NULL,
    user_id uuid,
    body text NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: post_templates; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.post_templates (
    id uuid NOT NULL,
    workspace_id uuid NOT NULL,
    user_id uuid,
    visibility character varying(16) NOT NULL,
    emoji character varying(16),
    title character varying(120) NOT NULL,
    description character varying(255),
    body text NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: post_workspace_label; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.post_workspace_label (
    post_id uuid NOT NULL,
    workspace_label_id uuid NOT NULL
);


--
-- Name: posts; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.posts (
    id uuid NOT NULL,
    workspace_id uuid NOT NULL,
    user_id uuid,
    content text,
    media json,
    status character varying(255) DEFAULT 'draft'::character varying NOT NULL,
    scheduled_at timestamp(0) without time zone,
    published_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    created_via character varying(255),
    repurpose_item_id uuid,
    schedule_mode character varying(255),
    post_group_id uuid,
    recurrence_interval smallint,
    recurrence_frequency character varying(255),
    recurrence_remaining integer,
    recurrence_anchor_at timestamp(0) without time zone,
    recurrence_origin_at timestamp(0) without time zone,
    origin character varying(16) DEFAULT 'trypost'::character varying NOT NULL,
    approval_requested_at timestamp(0) without time zone,
    approved_by uuid,
    approved_at timestamp(0) without time zone,
    approval_queue_position character varying(255),
    approval_requested_by uuid,
    social_account_id uuid,
    publish_status character varying(255) DEFAULT 'pending'::character varying NOT NULL,
    platform character varying(255),
    content_type character varying(255),
    platform_name character varying(255),
    platform_username character varying(255),
    platform_avatar text,
    meta json,
    platform_post_id character varying(255),
    platform_url text,
    error_message text,
    error_context json,
    thread_reply_ids json,
    submitted_at timestamp(0) without time zone,
    last_reconciled_at timestamp(0) without time zone,
    connection_warning_sent_at timestamp(0) without time zone,
    retry_at timestamp(0) without time zone,
    publication_updated_at timestamp(0) without time zone,
    scheduled_before_media_checks boolean DEFAULT false NOT NULL,
    approved_by_email character varying(255),
    approval_feedback text
);


--
-- Name: repurpose_items; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.repurpose_items (
    id uuid NOT NULL,
    repurpose_id uuid NOT NULL,
    source_media_id character varying(255) NOT NULL,
    source_permalink text,
    source_created_at timestamp(0) without time zone,
    status character varying(255) NOT NULL,
    reason character varying(255),
    error text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: repurposes; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.repurposes (
    id uuid NOT NULL,
    workspace_id uuid NOT NULL,
    user_id uuid,
    source_social_account_id uuid,
    source_format character varying(255) DEFAULT 'reel'::character varying NOT NULL,
    publish_mode character varying(255) DEFAULT 'publish'::character varying NOT NULL,
    destinations json NOT NULL,
    status character varying(255) NOT NULL,
    paused_reason character varying(255),
    activated_at timestamp(0) without time zone,
    last_polled_at timestamp(0) without time zone,
    next_poll_at timestamp(0) without time zone,
    last_error text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: rss_feed_collections; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.rss_feed_collections (
    id uuid NOT NULL,
    workspace_id uuid NOT NULL,
    name character varying(60) NOT NULL,
    "position" integer DEFAULT 0 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: rss_feed_items; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.rss_feed_items (
    id uuid NOT NULL,
    rss_feed_id uuid NOT NULL,
    guid_hash character(64) NOT NULL,
    title character varying(255) NOT NULL,
    url character varying(2048),
    excerpt text,
    image_url character varying(2048),
    image_checked_at timestamp(0) without time zone,
    author character varying(255),
    published_at timestamp(0) without time zone NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: rss_feeds; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.rss_feeds (
    id uuid NOT NULL,
    workspace_id uuid NOT NULL,
    rss_feed_collection_id uuid,
    url character varying(2048) NOT NULL,
    url_hash character(64) NOT NULL,
    format character varying(16) NOT NULL,
    title character varying(255) NOT NULL,
    custom_title character varying(255),
    site_url character varying(2048),
    icon_url character varying(2048),
    last_fetched_at timestamp(0) without time zone,
    last_succeeded_at timestamp(0) without time zone,
    next_fetch_at timestamp(0) without time zone,
    refresh_requested_at timestamp(0) without time zone,
    consecutive_failures smallint DEFAULT '0'::smallint NOT NULL,
    last_error character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: sessions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id uuid,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);


--
-- Name: social_accounts; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.social_accounts (
    id uuid NOT NULL,
    workspace_id uuid NOT NULL,
    platform character varying(255) NOT NULL,
    platform_user_id character varying(255) NOT NULL,
    username character varying(255),
    display_name character varying(255),
    avatar_url text,
    access_token text NOT NULL,
    refresh_token text,
    token_expires_at timestamp(0) without time zone,
    scopes json,
    meta json,
    status character varying(255) NOT NULL,
    error_message text,
    disconnected_at timestamp(0) without time zone,
    last_used_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    last_verified_at timestamp(0) without time zone,
    timezone character varying(255) DEFAULT 'UTC'::character varying NOT NULL,
    posting_goal smallint,
    posting_schedule json,
    "position" integer DEFAULT 0 NOT NULL
);


--
-- Name: subscription_items; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.subscription_items (
    id uuid NOT NULL,
    subscription_id uuid NOT NULL,
    stripe_id character varying(255) NOT NULL,
    meter_id character varying(255),
    stripe_product character varying(255) NOT NULL,
    stripe_price character varying(255) NOT NULL,
    quantity integer,
    meter_event_name character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: subscriptions; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.subscriptions (
    id uuid NOT NULL,
    account_id uuid NOT NULL,
    type character varying(255) NOT NULL,
    stripe_id character varying(255) NOT NULL,
    stripe_status character varying(255) NOT NULL,
    stripe_price character varying(255),
    quantity integer,
    trial_ends_at timestamp(0) without time zone,
    ends_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: telescope_entries; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.telescope_entries (
    sequence bigint NOT NULL,
    uuid uuid NOT NULL,
    batch_id uuid NOT NULL,
    family_hash character varying(255),
    should_display_on_index boolean DEFAULT true NOT NULL,
    type character varying(20) NOT NULL,
    content text NOT NULL,
    created_at timestamp(0) without time zone
);


--
-- Name: telescope_entries_sequence_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.telescope_entries_sequence_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: telescope_entries_sequence_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.telescope_entries_sequence_seq OWNED BY public.telescope_entries.sequence;


--
-- Name: telescope_entries_tags; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.telescope_entries_tags (
    entry_uuid uuid NOT NULL,
    tag character varying(255) NOT NULL
);


--
-- Name: telescope_monitoring; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.telescope_monitoring (
    tag character varying(255) NOT NULL
);


--
-- Name: tracked_link_clicks; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.tracked_link_clicks (
    id uuid NOT NULL,
    tracked_link_id uuid NOT NULL,
    source character varying(32) NOT NULL,
    referrer_host character varying(191),
    clicked_at timestamp(0) without time zone NOT NULL
);


--
-- Name: tracked_links; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.tracked_links (
    id uuid NOT NULL,
    workspace_id uuid NOT NULL,
    social_account_id uuid,
    post_id uuid,
    code character varying(16) NOT NULL,
    destination_url text NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: user_workspace; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.user_workspace (
    user_id uuid NOT NULL,
    workspace_id uuid NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    is_admin boolean DEFAULT false NOT NULL,
    requires_approval boolean DEFAULT false NOT NULL
);


--
-- Name: users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.users (
    id uuid NOT NULL,
    name character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    email_verified_at timestamp(0) without time zone,
    password character varying(255),
    google_id character varying(255),
    two_factor_secret text,
    two_factor_recovery_codes text,
    two_factor_confirmed_at timestamp(0) without time zone,
    remember_token character varying(100),
    account_id uuid,
    current_workspace_id uuid,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    utm_source character varying(255),
    utm_medium character varying(255),
    utm_campaign character varying(255),
    utm_term character varying(255),
    utm_content character varying(255),
    github_id character varying(255),
    registration_ip inet,
    persona character varying(255),
    goals json,
    referral_source character varying(255),
    gclid text,
    fbclid text,
    li_fat_id text,
    ttclid text,
    rdt_cid text,
    epik text,
    locale character varying(10) DEFAULT 'en'::character varying NOT NULL,
    timezone character varying(255) DEFAULT 'UTC'::character varying NOT NULL,
    theme character varying(16) DEFAULT 'system'::character varying NOT NULL,
    time_format character varying(8) DEFAULT '12h'::character varying NOT NULL,
    week_starts_on character varying(16) DEFAULT 'monday'::character varying NOT NULL,
    default_post_action character varying(16) DEFAULT 'next'::character varying NOT NULL,
    previous_software character varying(255)
);


--
-- Name: webhook_logs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.webhook_logs (
    id uuid NOT NULL,
    webhook_id uuid NOT NULL,
    event_type character varying(255) NOT NULL,
    payload json,
    response_status smallint,
    response_body text,
    delivered_at timestamp(0) without time zone,
    failed_at timestamp(0) without time zone,
    attempts smallint DEFAULT '0'::smallint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: webhooks; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.webhooks (
    id uuid NOT NULL,
    workspace_id uuid NOT NULL,
    endpoint character varying(255) NOT NULL,
    events json NOT NULL,
    status character varying(255) NOT NULL,
    signing_secret text NOT NULL,
    consecutive_failures integer DEFAULT 0 NOT NULL,
    paused_at timestamp(0) without time zone,
    last_sent_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


--
-- Name: workspace_labels; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.workspace_labels (
    id uuid NOT NULL,
    workspace_id uuid NOT NULL,
    name character varying(255) NOT NULL,
    color character varying(7) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    pillar_code character varying(16),
    pillar_target numeric(5,2)
);


--
-- Name: workspace_signatures; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.workspace_signatures (
    id uuid NOT NULL,
    workspace_id uuid NOT NULL,
    name character varying(255) NOT NULL,
    content text NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


--
-- Name: workspaces; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.workspaces (
    id uuid NOT NULL,
    account_id uuid NOT NULL,
    user_id uuid,
    name character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    idea_approver_email character varying(255),
    writing_guide text,
    performance_targets json,
    require_boss_approval boolean DEFAULT true NOT NULL
);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: telescope_entries sequence; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.telescope_entries ALTER COLUMN sequence SET DEFAULT nextval('public.telescope_entries_sequence_seq'::regclass);


--
-- Data for Name: account_offer; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.account_offer (account_id, offer_id, claimed_at, redeemed_at) FROM stdin;
\.


--
-- Data for Name: accounts; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.accounts (id, owner_id, name, plan_id, stripe_id, pm_type, pm_last_four, trial_ends_at, created_at, updated_at, onboarding_completed_at, onboarding_dismissed_at, onboarding_skipped_steps, lifecycle_stage, lifecycle_stage_changed_at, activated_at, first_paid_at) FROM stdin;
01a22d11-2e8c-73a9-93e9-991bafd66333	01a22d11-2f34-7342-85c4-dd5602c20078	Admin's Account	\N	\N	\N	\N	\N	2026-11-30 15:27:10	2026-11-30 15:27:10	\N	\N	\N	\N	\N	\N	\N
\.


--
-- Data for Name: analytics_account_daily_snapshots; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.analytics_account_daily_snapshots (id, workspace_id, social_account_id, social_account_key, network, platform_user_id, platform, account_display_name, account_username, account_avatar_url, date, followers_count, metrics, provenance, "precision", provider_observed_at, collected_at, created_at, updated_at) FROM stdin;
01a22d21-f8ab-73f2-a159-cd76a4e742c7	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-11-30	6	\N	actual	exact	2026-11-30 15:45:30	2026-11-30 15:45:30	2026-11-30 15:45:30	2026-11-30 15:45:30
01a253b3-a542-730c-b3e5-88d407195e5e	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	01a23f49-d250-7350-9f67-d7142ad03f4e	facebook	1456009244268953	facebook	Luxe Hotel	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	2026-12-08	1	\N	actual	exact	2026-12-08 12:32:33	2026-12-08 12:32:33	2026-12-08 03:30:11	2026-12-08 12:32:33
01a23496-681d-734b-b2a5-e66ee2dddbfe	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-12-02	10	\N	actual	exact	2026-12-02 15:15:02	2026-12-02 15:15:02	2026-12-02 02:30:02	2026-12-02 15:15:02
01a231fd-fe88-7366-8fa2-1249c3fb7689	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-12-01	10	\N	actual	exact	2026-12-01 21:45:03	2026-12-01 21:45:03	2026-12-01 14:24:19	2026-12-01 21:45:03
01a23993-9b10-726a-8d37-529bc0424770	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-12-03	10	\N	actual	exact	2026-12-03 16:00:05	2026-12-03 16:00:05	2026-12-03 01:45:04	2026-12-03 16:00:05
01a24e7f-701b-7067-a8e9-e5f924bea457	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-12-07	10	\N	actual	exact	2026-12-07 21:00:14	2026-12-07 21:00:14	2026-12-07 03:15:04	2026-12-07 21:00:14
01a23f43-4347-71f2-b3d9-daf336192c9d	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-12-04	10	\N	actual	exact	2026-12-04 15:30:02	2026-12-04 15:30:02	2026-12-04 04:15:02	2026-12-04 15:30:02
01a23f49-dc8f-7160-8cbb-d708d63b367e	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	01a23f49-d250-7350-9f67-d7142ad03f4e	facebook	1456009244268953	facebook	Luxe Hotel	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	2026-12-04	1	\N	actual	exact	2026-12-04 15:30:17	2026-12-04 15:30:17	2026-12-04 04:22:14	2026-12-04 15:30:17
01a24959-1319-7071-b36b-06860b3774d9	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-12-06	10	\N	actual	exact	2026-12-06 21:45:03	2026-12-06 21:45:03	2026-12-06 03:15:04	2026-12-06 21:45:03
01a24424-f926-70e8-a417-e9e9115c657b	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-12-05	10	\N	actual	exact	2026-12-05 16:00:05	2026-12-05 16:00:05	2026-12-05 03:00:03	2026-12-05 16:00:05
01a24425-2bf5-7168-ba8a-397601f1f86d	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	01a23f49-d250-7350-9f67-d7142ad03f4e	facebook	1456009244268953	facebook	Luxe Hotel	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	2026-12-05	1	\N	actual	exact	2026-12-05 16:00:17	2026-12-05 16:00:17	2026-12-05 03:00:16	2026-12-05 16:00:17
01a25de4-e92e-7068-9b57-34e08b85c0ab	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	01a23f49-d250-7350-9f67-d7142ad03f4e	facebook	1456009244268953	facebook	Luxe Hotel	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	2026-12-10	1	\N	actual	exact	2026-12-10 04:30:13	2026-12-10 04:30:13	2026-12-10 03:00:12	2026-12-10 04:30:13
01a2497a-75bb-72fe-924f-ec0c78dd23a4	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	01a23f49-d250-7350-9f67-d7142ad03f4e	facebook	1456009244268953	facebook	Luxe Hotel	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	2026-12-06	1	\N	actual	exact	2026-12-06 23:06:55	2026-12-06 23:06:55	2026-12-06 03:51:32	2026-12-06 23:06:55
01a24e7f-785e-72f9-b88f-52ba7a690d52	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	01a23f49-d250-7350-9f67-d7142ad03f4e	facebook	1456009244268953	facebook	Luxe Hotel	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	2026-12-07	1	\N	actual	exact	2026-12-07 21:00:22	2026-12-07 21:00:22	2026-12-07 03:15:06	2026-12-07 21:00:22
01a25b36-1eb9-7305-8fce-e198f6c2f7a0	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-12-09	10	\N	actual	exact	2026-12-09 16:00:03	2026-12-09 16:00:03	2026-12-09 14:30:03	2026-12-09 16:00:03
01a253b3-8694-717f-adb0-0de1dbd7b72d	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-12-08	10	\N	actual	exact	2026-12-08 12:32:20	2026-12-08 12:32:20	2026-12-08 03:30:04	2026-12-08 12:32:20
01a25b36-43e7-71ed-8401-8eaee5f199cf	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	01a23f49-d250-7350-9f67-d7142ad03f4e	facebook	1456009244268953	facebook	Luxe Hotel	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	2026-12-09	1	\N	actual	exact	2026-12-09 16:00:14	2026-12-09 16:00:14	2026-12-09 14:30:12	2026-12-09 16:00:14
01a25de4-c34d-739e-8cdd-5d6fc059e77a	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-12-10	10	\N	actual	exact	2026-12-10 04:30:03	2026-12-10 04:30:03	2026-12-10 03:00:03	2026-12-10 04:30:03
01a26318-ebd8-70f4-afd9-150f9ba694c5	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	01a23f49-d250-7350-9f67-d7142ad03f4e	facebook	1456009244268953	facebook	Luxe Hotel	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	2026-12-11	3	\N	actual	exact	2026-12-11 15:45:12	2026-12-11 15:45:12	2026-12-11 03:15:07	2026-12-11 15:45:12
01a26318-d8c5-71d8-a6a0-885e96e3790d	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-12-11	10	\N	actual	exact	2026-12-11 15:45:04	2026-12-11 15:45:04	2026-12-11 03:15:02	2026-12-11 15:45:04
01a26816-3aa2-73d9-b70c-fd989c759502	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	01a23f49-d250-7350-9f67-d7142ad03f4e	facebook	1456009244268953	facebook	Luxe Hotel	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	2026-12-12	3	\N	actual	exact	2026-12-12 06:45:11	2026-12-12 06:45:11	2026-12-12 02:30:16	2026-12-12 06:45:11
01a26db7-f85b-722e-a656-b658df5fd7a9	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-12-13	10	\N	actual	exact	2026-12-13 15:45:04	2026-12-13 15:45:04	2026-12-13 04:45:02	2026-12-13 15:45:04
01a26db8-127c-703f-b4aa-a345eb498a3c	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	01a23f49-d250-7350-9f67-d7142ad03f4e	facebook	1456009244268953	facebook	Luxe Hotel	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	2026-12-13	3	\N	actual	exact	2026-12-13 15:45:09	2026-12-13 15:45:09	2026-12-13 04:45:09	2026-12-13 15:45:09
01a26816-0923-739a-838c-547e8f3e07bd	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-12-12	10	\N	actual	exact	2026-12-12 06:45:03	2026-12-12 06:45:03	2026-12-12 02:30:04	2026-12-12 06:45:03
\.


--
-- Data for Name: analytics_page_daily_insights; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.analytics_page_daily_insights (id, workspace_id, social_account_id, date, metrics, collected_at, created_at, updated_at) FROM stdin;
01a230ec-6e60-73e9-a49a-dad11d0745df	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-02	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e68-703d-92d3-541a70b21319	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-03	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e6a-70b2-8699-f9a9eb466881	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-04	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e6b-7126-8a6c-ddc9d1c0a2a3	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-05	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e6c-7114-b28a-63c64eb42bc2	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-06	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e6d-71a2-80f1-ff6cf05e33b1	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-07	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e6f-72af-ae7b-a97f623d3663	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-08	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e70-7095-adef-e6c9fb4a4839	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-09	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e71-7245-a464-38651a14a97b	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-10	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e72-73ea-b12d-dfc23408d370	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-11	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e73-73d8-9f72-c533d3876173	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-12	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e74-73e3-9f1b-912692b4c64a	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-13	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e75-7392-a323-b1d7f509fb8a	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-14	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e76-739a-bae6-51384c5960c2	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-15	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e77-7084-9593-2531e3d3b9d2	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-16	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e78-7048-878a-ca000f9be55f	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-17	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e79-727c-9c89-260c8010a1ab	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-18	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e7a-71de-97b5-b6795cb5b9d1	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-19	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e7b-73e2-ac95-0b54f483ed5c	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-20	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e7c-7186-a937-85db014055e1	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-21	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e7d-70eb-b5bd-b119997f9a61	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-22	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e7e-7205-8aee-f4df341e2012	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-23	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e7e-7205-8aee-f4df350cb4fb	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-24	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e80-7399-9726-f675415d9ddd	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-25	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e81-73c2-9d77-9bd37b2c262e	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-26	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e82-70bb-9577-e42ba0a13195	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-27	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e83-728f-8712-ea6510b1e5e4	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-28	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e83-728f-8712-ea65110b91da	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-29	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e84-7195-9825-28f1219204f6	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-09-30	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e85-731e-883d-f00a423dbdcc	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-01	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e85-731e-883d-f00a424cfd9c	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-02	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e86-7172-bdce-1cf921574758	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-03	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e87-7202-969a-06c424393195	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-04	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e88-73e4-91bc-5c76fbba3d53	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-05	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e89-709e-9520-d369895ef30d	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-06	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e89-709e-9520-d3698a4840aa	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-07	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e8a-704b-aa3c-948213804872	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-08	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e8b-7382-b3e0-c939562db560	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-09	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e8b-7382-b3e0-c9395660bca6	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-10	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e8c-7287-8e60-75d9fadab58d	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-11	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e8d-7353-aef7-b7cd005e3836	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-12	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e8d-7353-aef7-b7cd00677290	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-13	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e8e-7034-bcc3-9ad8c7eaef11	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-14	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e8f-70db-aafd-bbb26150030b	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-15	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e8f-70db-aafd-bbb2618913f0	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-16	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e91-7252-9149-f486a90af08b	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-17	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e91-7252-9149-f486a91e34a1	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-18	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e92-7097-b031-c3791a204e51	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-19	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e92-7097-b031-c3791a73e212	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-20	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e93-7387-852a-55be8a1ebcf5	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-21	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e93-7387-852a-55be8ac34839	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-22	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e94-731f-a491-5504302935cd	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-23	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e94-731f-a491-550430fb944b	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-24	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e95-72de-a79a-b7ffeff7fc57	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-25	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e95-72de-a79a-b7fff0e1fdf7	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-26	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e96-7221-83ce-64e660fbf373	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-27	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e96-7221-83ce-64e661a2a098	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-28	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e97-71c2-a289-39a845028c10	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-29	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e97-71c2-a289-39a84556ef2c	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-30	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e98-70da-871a-d5b83bbf3b4b	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-10-31	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e98-70da-871a-d5b83bce1c5d	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-01	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e98-70da-871a-d5b83bf879c0	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-02	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e99-7272-894d-6dd9265674b9	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-03	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e99-7272-894d-6dd9272dd414	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-04	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e9a-72d1-abbb-d2ed2bc6bdaf	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-05	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e9a-72d1-abbb-d2ed2bebcb0c	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-06	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e9b-706f-ac83-545d4bdd85da	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-07	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e9b-706f-ac83-545d4beb0a17	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-08	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e9c-72e8-a575-3d3060b71cfa	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-09	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e9c-72e8-a575-3d3060c183ac	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-10	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e9d-72ef-8efc-00726c20503f	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-11	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e9d-72ef-8efc-00726c742a05	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-12	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e9e-7251-af66-daf8f52d9864	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-13	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e9e-7251-af66-daf8f61faf10	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-14	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e9f-7020-948f-b4744605b9fb	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-15	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6e9f-7020-948f-b4744617fa2c	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-16	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6ea0-7095-9646-3dec3d771c14	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-17	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6ea0-7095-9646-3dec3db03e98	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-18	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6ea1-7026-83e4-255dd97ca7ba	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-19	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6ea1-7026-83e4-255dd9d12c59	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-20	{"views":4,"views_from_followers":0,"views_from_non_followers":4,"viewers":1,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":1,"viewers_28d":1}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6ea2-7086-ab89-33bcf7652afd	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-21	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":1,"viewers_28d":1}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6ea2-7086-ab89-33bcf78922b4	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-22	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":1,"viewers_28d":1}	2026-12-01 09:25:30	2026-12-01 09:25:30	2026-12-01 09:25:30
01a230ec-6ea4-7282-ade2-674e2ac74761	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-27	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":1}	2026-12-05 16:00:16	2026-12-01 09:25:30	2026-12-05 16:00:16
01a230ec-6ea4-7282-ade2-674e2a870ac5	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-26	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":1,"viewers_28d":1}	2026-12-04 15:30:16	2026-12-01 09:25:30	2026-12-04 15:30:16
01a230ec-6ea3-7048-b20e-bdfd3c019ebd	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-25	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":1,"viewers_28d":1}	2026-12-03 16:00:17	2026-12-01 09:25:30	2026-12-03 16:00:17
01a230ec-6ea5-7342-a1e3-02c0cc16d795	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-28	{"views":83,"views_from_followers":35,"views_from_non_followers":48,"viewers":6,"page_visits":52,"follows":3,"unfollows":0,"followers":4,"engagements":5,"reactions":1,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":6,"viewers_28d":6}	2026-12-06 15:30:15	2026-12-01 09:25:30	2026-12-06 15:30:15
01a230ec-6ea3-7048-b20e-bdfd3b6d1537	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-24	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":1,"viewers_28d":1}	2026-12-02 15:00:54	2026-12-01 09:25:30	2026-12-02 15:00:54
01a239bc-f5d6-7255-8eae-2b23650a0965	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-12-02	{"views":11,"views_from_followers":0,"views_from_non_followers":11,"viewers":1,"page_visits":0,"follows":0,"unfollows":0,"followers":10,"engagements":1,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":10,"viewers_28d":10}	2026-12-10 04:30:13	2026-12-03 02:30:14	2026-12-10 04:30:13
01a230ec-6ea6-706f-bc7a-e388df20f4cd	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-30	{"views":58,"views_from_followers":44,"views_from_non_followers":14,"viewers":4,"page_visits":18,"follows":2,"unfollows":0,"followers":6,"engagements":6,"reactions":5,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":8,"viewers_28d":8}	2026-12-08 12:32:33	2026-12-01 09:25:30	2026-12-08 12:32:33
01a23f51-317c-7267-b0eb-a841a1a40885	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-12-03	{"views":10,"views_from_followers":1,"views_from_non_followers":9,"viewers":3,"page_visits":2,"follows":0,"unfollows":0,"followers":10,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":11,"viewers_28d":11}	2026-12-11 15:30:15	2026-12-04 04:30:15	2026-12-11 15:30:15
01a23f51-57d9-703b-872e-8ee5f8d95b56	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-04	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57dc-700e-a35b-ea50d2c031df	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-05	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57dd-730f-b321-d1bf0a1f7a09	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-06	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57df-7329-87a6-d252eec73383	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-07	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57e0-733e-8d82-7ff00a67e170	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-08	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57e1-727b-94e7-d4fabd61a93f	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-09	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a230ec-6ea2-7086-ab89-33bcf84ccac7	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-23	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":1,"viewers_28d":1}	2026-12-01 15:00:19	2026-12-01 09:25:30	2026-12-01 15:00:19
01a230ec-6ea5-7342-a1e3-02c0cd138cbf	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-11-29	{"views":29,"views_from_followers":26,"views_from_non_followers":3,"viewers":2,"page_visits":11,"follows":0,"unfollows":0,"followers":4,"engagements":6,"reactions":1,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":6,"viewers_28d":6}	2026-12-07 21:00:21	2026-12-01 09:25:30	2026-12-07 21:00:21
01a23496-b49e-7242-933b-1f56ecd88184	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-12-01	{"views":89,"views_from_followers":61,"views_from_non_followers":28,"viewers":6,"page_visits":38,"follows":4,"unfollows":0,"followers":10,"engagements":4,"reactions":1,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":10,"viewers_28d":10}	2026-12-09 16:00:14	2026-12-02 02:30:21	2026-12-09 16:00:14
01a23f51-57e3-7143-96d8-bae48243cce2	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-10	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57e3-7143-96d8-bae4831f224b	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-11	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57e6-70d6-8c7a-29cb20a2fe42	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-12	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57e8-7139-8f90-f65e9edf5e8b	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-13	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57e9-72f5-93b1-dbf3d784dbdf	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-14	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57ea-7355-932b-7b1b54befa93	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-15	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57ec-701b-98d7-d304af9e6ef5	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-16	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57ee-71d1-b33b-25d7974a6675	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-17	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57ef-7381-9c18-c16ec9186c12	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-18	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57f0-70fe-939c-3702cb66063c	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-19	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57f1-72a6-9877-81f7e8776ccb	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-20	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57f2-715f-abc3-66a0f547482f	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-21	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57f3-70f6-ae84-807cb6a6c9cf	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-22	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57f4-716c-8506-7acbebf676e8	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-23	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57f5-7138-9246-af5f5cf0d224	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-24	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57f6-7079-9346-59df683c08a3	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-25	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57f7-715f-9e36-59a5d03461bd	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-26	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57f8-7129-b982-7c803fceed4e	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-27	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57f9-7179-a57f-fedfbc02dabc	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-28	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57fa-701c-8cdb-9fcb9aa9309b	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-29	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57fa-701c-8cdb-9fcb9b028f36	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-09-30	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57fb-704a-bb2a-cad5d9218d18	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-01	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57fc-716f-8450-9eeba936f4e2	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-02	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57fd-7289-8441-4b61719baea5	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-03	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57fe-7276-ad97-ea1ee9f15d19	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-04	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57fe-7276-ad97-ea1eeab2d3ac	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-05	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-57ff-733d-959d-6c735e26e8a8	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-06	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5800-728e-beb4-87e439acf628	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-07	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5801-7399-8513-49c0b9360e09	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-08	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5801-7399-8513-49c0ba254b47	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-09	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5802-7091-a745-cba354b6ca27	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-10	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5803-731e-adbf-45b3dcad1a4c	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-11	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5803-731e-adbf-45b3dd566454	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-12	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5804-73cd-b1f8-699a9a63f7c6	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-13	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5805-7253-8258-0c3903873c23	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-14	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5806-706c-a44e-4ead5e756456	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-15	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5806-706c-a44e-4ead5ef7c526	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-16	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5807-7166-9ce6-cf5f34baf2a9	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-17	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5808-7327-b4e9-f6cf0131b50b	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-18	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5808-7327-b4e9-f6cf016ebd2d	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-19	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5809-7135-a239-860d84248698	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-20	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-580a-700a-8a1b-2d02bb6e48bd	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-21	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-580a-700a-8a1b-2d02bbbdf3a7	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-22	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-580b-70bc-bc5a-4fff62207b8b	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-23	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-580c-70ce-a3c7-6e2bc661239a	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-24	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-580c-70ce-a3c7-6e2bc673ba92	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-25	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-580d-72f9-91e5-8c7b1e37a21d	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-26	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-580e-73cb-a012-c0154048278d	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-27	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-580e-73cb-a012-c0154124af72	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-28	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-580f-70ad-b651-0de2417cdd2c	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-29	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5810-715a-8925-e5d63aeea71c	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-30	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5810-715a-8925-e5d63b746c10	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-10-31	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5811-71b8-b1b9-437875a10c4c	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-01	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5811-71b8-b1b9-437875e2b92e	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-02	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5812-7039-b3fe-64d10c64bad7	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-03	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5813-7304-9dd2-31c798c9dca3	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-04	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5813-7304-9dd2-31c798feb37c	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-05	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5814-702c-bc4a-77419b84594f	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-06	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5814-702c-bc4a-77419c18520f	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-07	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5815-7230-b427-03d05312b9ad	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-08	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5816-7305-957f-84b76b5a7c8e	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-09	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5816-7305-957f-84b76bd58a80	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-10	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5817-73da-91ae-3b0f0f47991a	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-11	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5817-73da-91ae-3b0f0fb72af5	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-12	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5818-712e-a05f-dfbe5c250d72	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-13	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5819-718b-992a-6ce5315be717	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-14	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-5819-718b-992a-6ce53201f3ce	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-15	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-581a-7245-939b-8408b0e8241e	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-16	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-581a-7245-939b-8408b186ee1a	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-17	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-581b-7183-9560-10d2f8961232	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-18	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-581b-7183-9560-10d2f91511df	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-19	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-581c-71d8-ae0e-36309a74c2d9	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-20	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-581c-71d8-ae0e-36309aba76a4	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-21	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-581d-7147-aa2c-5d6a4d81dcfa	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-22	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-581d-7147-aa2c-5d6a4dd33742	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-23	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-581e-72b5-a18b-cbc057a5f2ff	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-24	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a23f51-581e-72b5-a18b-cbc0589e71b3	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-25	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 04:30:25	2026-12-04 04:30:25	2026-12-04 04:30:25
01a24425-2a10-719f-8218-9c1be737348b	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-12-04	{"views":10,"views_from_followers":6,"views_from_non_followers":4,"viewers":2,"page_visits":0,"follows":0,"unfollows":0,"followers":10,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":11,"viewers_28d":11}	2026-12-12 06:30:14	2026-12-05 03:00:16	2026-12-12 06:30:14
01a253b3-a3f8-72e5-a129-81ea17cbbda4	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-12-07	{"views":8,"views_from_followers":0,"views_from_non_followers":8,"viewers":5,"page_visits":0,"follows":0,"unfollows":0,"followers":10,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":13,"viewers_28d":16}	2026-12-13 05:00:18	2026-12-08 03:30:11	2026-12-13 05:00:18
01a24982-7699-7268-a5d3-6acd572224cf	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-12-05	{"views":23,"views_from_followers":17,"views_from_non_followers":6,"viewers":5,"page_visits":0,"follows":0,"unfollows":0,"followers":10,"engagements":2,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":8,"viewers_28d":11}	2026-12-13 05:00:18	2026-12-06 04:00:16	2026-12-13 05:00:18
01a23f51-581f-72fe-8d91-28e90dcaf93f	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-26	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":1,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-04 15:30:25	2026-12-04 04:30:25	2026-12-04 15:30:25
01a24e8d-4ac3-7216-ad53-aac3972eb027	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-12-06	{"views":8,"views_from_followers":1,"views_from_non_followers":7,"viewers":3,"page_visits":0,"follows":0,"unfollows":0,"followers":10,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":8,"viewers_28d":11}	2026-12-13 05:00:18	2026-12-07 03:30:12	2026-12-13 05:00:18
01a23f51-5820-71eb-a6ba-5a237d613887	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-28	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-06 15:30:25	2026-12-04 04:30:25	2026-12-06 15:30:25
01a23f51-581f-72fe-8d91-28e90ded012b	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-27	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-05 16:00:26	2026-12-04 04:30:25	2026-12-05 16:00:26
01a23f51-5820-71eb-a6ba-5a237dcd4d02	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-29	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-07 04:30:19	2026-12-04 04:30:25	2026-12-07 04:30:19
01a23f51-5820-71eb-a6ba-5a237e3fa753	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-11-30	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-08 12:32:46	2026-12-04 04:30:25	2026-12-08 12:32:46
01a24425-52c0-720d-8e36-144c3e120340	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-12-04	{"views":29,"views_from_followers":3,"views_from_non_followers":26,"viewers":9,"page_visits":9,"follows":1,"unfollows":0,"followers":1,"engagements":2,"reactions":1,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":10,"viewers_28d":10}	2026-12-12 06:30:30	2026-12-05 03:00:26	2026-12-12 06:30:30
01a23f51-5822-7075-b622-d188c718810f	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-12-03	{"views":11,"views_from_followers":0,"views_from_non_followers":11,"viewers":4,"page_visits":3,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":4,"viewers_28d":4}	2026-12-11 15:30:32	2026-12-04 04:30:25	2026-12-11 15:30:32
01a25b36-4273-7184-afb9-e3bc95537a4e	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-12-08	{"views":18,"views_from_followers":8,"views_from_non_followers":10,"viewers":7,"page_visits":3,"follows":0,"unfollows":0,"followers":10,"engagements":2,"reactions":1,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":16,"viewers_28d":19}	2026-12-13 05:00:18	2026-12-09 14:30:12	2026-12-13 05:00:18
01a23f51-5821-73e3-911c-b70911f989d3	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-12-01	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-09 16:00:28	2026-12-04 04:30:25	2026-12-09 16:00:28
01a25de4-e74c-705b-b450-07f196f9ea0d	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-12-09	{"views":3,"views_from_followers":0,"views_from_non_followers":3,"viewers":3,"page_visits":0,"follows":0,"unfollows":0,"followers":10,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":18,"viewers_28d":21}	2026-12-13 05:00:18	2026-12-10 03:00:12	2026-12-13 05:00:18
01a23f51-5821-73e3-911c-b70912610f37	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-12-02	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":0,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":0,"viewers_28d":0}	2026-12-10 04:30:27	2026-12-04 04:30:25	2026-12-10 04:30:27
01a26326-d2fc-7224-a9f3-6e6f11154a55	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-12-10	{"views":14,"views_from_followers":11,"views_from_non_followers":3,"viewers":3,"page_visits":0,"follows":0,"unfollows":0,"followers":10,"engagements":3,"reactions":1,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":18,"viewers_28d":22}	2026-12-13 05:00:18	2026-12-11 03:30:18	2026-12-13 05:00:18
01a26816-3900-73fd-9b2e-39382d0d353b	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-12-11	{"views":20,"views_from_followers":20,"views_from_non_followers":0,"viewers":1,"page_visits":0,"follows":0,"unfollows":0,"followers":10,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":18,"viewers_28d":22}	2026-12-13 05:00:18	2026-12-12 02:30:16	2026-12-13 05:00:18
01a24982-a098-737b-9b1a-6a4683c61b0d	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-12-05	{"views":10,"views_from_followers":0,"views_from_non_followers":10,"viewers":2,"page_visits":0,"follows":0,"unfollows":0,"followers":1,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":11,"viewers_28d":11}	2026-12-13 05:00:34	2026-12-06 04:00:27	2026-12-13 05:00:34
01a25de5-24e1-73ea-9011-710c383aa3a2	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-12-09	{"views":2,"views_from_followers":1,"views_from_non_followers":1,"viewers":2,"page_visits":3,"follows":0,"unfollows":0,"followers":1,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":13,"viewers_28d":13}	2026-12-13 05:00:34	2026-12-10 03:00:28	2026-12-13 05:00:34
01a26327-1095-70cb-85c6-014c1575a503	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-12-10	{"views":18,"views_from_followers":17,"views_from_non_followers":1,"viewers":3,"page_visits":6,"follows":2,"unfollows":0,"followers":3,"engagements":2,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":14,"viewers_28d":15}	2026-12-13 05:00:34	2026-12-11 03:30:34	2026-12-13 05:00:34
01a26816-7174-7189-95ea-e4582f5c745b	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-12-11	{"views":9,"views_from_followers":9,"views_from_non_followers":0,"viewers":2,"page_visits":0,"follows":0,"unfollows":0,"followers":3,"engagements":2,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":8,"viewers_28d":15}	2026-12-13 05:00:34	2026-12-12 02:30:31	2026-12-13 05:00:34
01a26dc6-2feb-72a8-91ed-4e321b315638	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-12-12	{"views":0,"views_from_followers":0,"views_from_non_followers":0,"viewers":0,"page_visits":0,"follows":0,"unfollows":0,"followers":3,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":7,"viewers_28d":15}	2026-12-13 05:00:34	2026-12-13 05:00:34	2026-12-13 05:00:34
01a26dc5-f285-7247-bba6-f9274a27a334	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	2026-12-12	{"views":8,"views_from_followers":8,"views_from_non_followers":0,"viewers":1,"page_visits":0,"follows":0,"unfollows":0,"followers":10,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":18,"viewers_28d":22}	2026-12-13 05:00:18	2026-12-13 05:00:18	2026-12-13 05:00:18
01a24e8d-6f49-7010-9e80-48ade661be2e	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-12-06	{"views":3,"views_from_followers":0,"views_from_non_followers":3,"viewers":1,"page_visits":0,"follows":0,"unfollows":0,"followers":1,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":11,"viewers_28d":11}	2026-12-13 05:00:34	2026-12-07 03:30:21	2026-12-13 05:00:34
01a253b3-cba7-71f7-bc6e-72e41b3707ba	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-12-07	{"views":3,"views_from_followers":0,"views_from_non_followers":3,"viewers":1,"page_visits":0,"follows":0,"unfollows":0,"followers":1,"engagements":0,"reactions":0,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":11,"viewers_28d":11}	2026-12-13 05:00:34	2026-12-08 03:30:21	2026-12-13 05:00:34
01a25b36-7510-7310-88a2-b111af3bfafe	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	2026-12-08	{"views":32,"views_from_followers":18,"views_from_non_followers":14,"viewers":3,"page_visits":3,"follows":0,"unfollows":0,"followers":1,"engagements":3,"reactions":1,"video_views":0,"video_view_time_ms":0,"new_conversations":0,"viewers_7d":12,"viewers_28d":12}	2026-12-13 05:00:34	2026-12-09 14:30:25	2026-12-13 05:00:34
\.


--
-- Data for Name: analytics_publication_daily_snapshots; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.analytics_publication_daily_snapshots (id, publication_id, date, collected_at, provider_observed_at, metrics, reactions_count, comments_count, shares_count, saves_count, views_count, impressions_count, reach_count, engagement_count, exposure_count, exposure_kind, watch_time_milliseconds, average_watch_time_milliseconds, created_at, updated_at) FROM stdin;
01a22d22-03f1-715e-b786-27ac383ffd37	01a22d21-fcac-71b9-b96c-a809000614e5	2026-11-30	2026-11-30 15:45:33	\N	{"impressions":{"value":15,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	\N	\N	\N	\N	15	2	3	2	reach	\N	\N	2026-11-30 15:45:33	2026-11-30 15:45:33
01a22d22-0967-739c-9b92-948256622757	01a22d21-fcae-70ad-b862-0e421fb0aabc	2026-11-30	2026-11-30 15:45:35	\N	{"impressions":{"value":54,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	\N	\N	\N	\N	54	7	0	7	reach	\N	\N	2026-11-30 15:45:35	2026-11-30 15:45:35
01a22d22-0f39-731f-909e-9fc4f3f97b57	01a22d21-fca8-734c-a63f-65cd972e3338	2026-11-30	2026-11-30 15:45:36	\N	{"impressions":{"value":26,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"clicks":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	\N	\N	\N	\N	26	4	4	4	reach	\N	\N	2026-11-30 15:45:36	2026-11-30 15:45:36
01a22d22-1576-7305-97c3-383bf55a9a7a	01a22d21-fcb3-7286-bd3e-21aab942da57	2026-11-30	2026-11-30 15:45:38	\N	{"impressions":{"value":38,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":6,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	\N	\N	\N	\N	38	6	1	6	reach	\N	\N	2026-11-30 15:45:38	2026-11-30 15:45:38
01a231fe-0ba6-726d-98b5-005d55341ae3	01a22d21-fcac-71b9-b96c-a809000614e5	2026-12-01	2026-12-01 14:24:22	\N	{"impressions":{"value":26,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	\N	\N	\N	\N	26	4	3	4	reach	\N	\N	2026-12-01 14:24:22	2026-12-01 14:24:22
01a231fe-071c-71e7-a350-446b51ca9dd1	01a22d21-fca8-734c-a63f-65cd972e3338	2026-12-01	2026-12-01 21:45:06	\N	{"impressions":{"value":54,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":6,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"clicks":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null},"comments":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null}}	2	1	0	\N	\N	54	6	7	6	reach	\N	\N	2026-12-01 14:24:21	2026-12-01 21:45:06
01a231fe-1676-7083-8f7d-a51d8bc6a5f9	01a22d21-fcb3-7286-bd3e-21aab942da57	2026-12-01	2026-12-01 21:45:11	\N	{"impressions":{"value":55,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null}}	2	0	0	\N	\N	55	7	4	7	reach	\N	\N	2026-12-01 14:24:25	2026-12-01 21:45:11
01a231fe-1199-7047-8e20-e0345ec6f5b2	01a22d21-fcae-70ad-b862-0e421fb0aabc	2026-12-01	2026-12-01 23:08:36	\N	{"impressions":{"value":70,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":8,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null}}	0	0	0	\N	\N	70	8	0	8	reach	\N	\N	2026-12-01 14:24:23	2026-12-01 23:08:36
01a230e7-904a-7245-b26b-41a53a6e531a	01a230b0-be21-7153-b3f5-d65bea0d071c	2026-12-01	2026-12-01 23:08:37	\N	{"impressions":{"value":27,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":6,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null}}	1	0	0	\N	\N	27	6	3	6	reach	\N	\N	2026-12-01 09:20:11	2026-12-01 23:08:37
01a23496-8638-70b4-a274-868328674e7e	01a22d21-fcb3-7286-bd3e-21aab942da57	2026-12-02	2026-12-02 15:15:11	\N	{"impressions":{"value":56,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	2	0	0	\N	\N	56	7	4	7	reach	\N	\N	2026-12-02 02:30:09	2026-12-02 15:15:11
01a23496-7c80-71ac-8c17-0f2a4c25b6c8	01a22d21-fcae-70ad-b862-0e421fb0aabc	2026-12-02	2026-12-02 18:33:04	\N	{"impressions":{"value":71,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":8,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	71	8	0	8	reach	\N	\N	2026-12-02 02:30:07	2026-12-02 18:33:04
01a23496-6ee6-702a-ae6a-95d6705eabde	01a22d21-fca8-734c-a63f-65cd972e3338	2026-12-02	2026-12-02 15:15:07	\N	{"impressions":{"value":55,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":6,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	2	1	0	\N	\N	55	6	7	6	reach	\N	\N	2026-12-02 02:30:03	2026-12-02 15:15:07
01a23496-8c82-72cc-952a-6c2abd808c81	01a230b0-be21-7153-b3f5-d65bea0d071c	2026-12-02	2026-12-02 15:15:13	\N	{"impressions":{"value":28,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":6,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	28	6	3	6	reach	\N	\N	2026-12-02 02:30:11	2026-12-02 15:15:13
01a23993-a7c9-727d-a59a-15220505e3ef	01a22d21-fcae-70ad-b862-0e421fb0aabc	2026-12-03	2026-12-03 16:00:08	\N	{"impressions":{"value":73,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":8,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	73	8	0	8	reach	\N	\N	2026-12-03 01:45:07	2026-12-03 16:00:08
01a23993-ac2a-706f-b296-0b3c21a877fc	01a22d21-fcb3-7286-bd3e-21aab942da57	2026-12-03	2026-12-03 16:00:10	\N	{"impressions":{"value":58,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	2	0	0	\N	\N	58	7	4	7	reach	\N	\N	2026-12-03 01:45:08	2026-12-03 16:00:10
01a23993-a2b4-728c-b308-a2ca5c9aca1c	01a22d21-fca8-734c-a63f-65cd972e3338	2026-12-03	2026-12-03 16:00:07	\N	{"impressions":{"value":58,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":6,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	2	1	0	\N	\N	58	6	7	6	reach	\N	\N	2026-12-03 01:45:06	2026-12-03 16:00:07
01a23993-b00e-716d-8620-0ec0f1552c86	01a230b0-be21-7153-b3f5-d65bea0d071c	2026-12-03	2026-12-03 16:00:11	\N	{"impressions":{"value":36,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":6,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	36	6	4	6	reach	\N	\N	2026-12-03 01:45:09	2026-12-03 16:00:11
01a23f43-4ed7-7259-8256-cff26d00c3a4	01a22d21-fcae-70ad-b862-0e421fb0aabc	2026-12-04	2026-12-04 15:30:05	\N	{"impressions":{"value":74,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":8,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	74	8	0	8	reach	\N	\N	2026-12-04 04:15:05	2026-12-04 15:30:05
01a23f43-5387-73fb-aa9d-c38ecdded23f	01a22d21-fcb3-7286-bd3e-21aab942da57	2026-12-04	2026-12-04 15:30:07	\N	{"impressions":{"value":58,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	2	0	0	\N	\N	58	7	4	7	reach	\N	\N	2026-12-04 04:15:06	2026-12-04 15:30:07
01a23f49-e488-7184-96e1-79823c54f038	01a23f49-df58-7132-bf9d-6218d31c5b39	2026-12-04	2026-12-04 15:30:19	\N	{"impressions":{"value":14,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":6,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	14	6	0	6	reach	\N	\N	2026-12-04 04:22:16	2026-12-04 15:30:19
01a241d5-c9bd-73d7-a430-c37be4951823	01a24191-b8fc-71b0-8c84-60ec2fb94bad	2026-12-04	2026-12-04 16:14:19	\N	{"impressions":{"value":12,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":5,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	12	5	2	5	reach	\N	\N	2026-12-04 16:14:19	2026-12-04 16:14:19
01a23f43-4a44-729f-9d18-87da495505ee	01a22d21-fca8-734c-a63f-65cd972e3338	2026-12-04	2026-12-04 15:30:04	\N	{"impressions":{"value":60,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":6,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	2	1	0	\N	\N	60	6	7	6	reach	\N	\N	2026-12-04 04:15:04	2026-12-04 15:30:04
01a23f43-57e8-712d-a401-0b4f0f992e15	01a230b0-be21-7153-b3f5-d65bea0d071c	2026-12-04	2026-12-04 15:30:08	\N	{"impressions":{"value":43,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	43	7	4	7	reach	\N	\N	2026-12-04 04:15:07	2026-12-04 15:30:08
01a24425-0c22-71e9-84eb-6b858825e5da	01a22d21-fcb3-7286-bd3e-21aab942da57	2026-12-05	2026-12-05 16:00:09	\N	{"impressions":{"value":60,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":8,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	2	0	0	\N	\N	60	8	4	8	reach	\N	\N	2026-12-05 03:00:08	2026-12-05 16:00:09
01a24425-1143-726d-ad61-1a289c8ba039	01a230b0-be21-7153-b3f5-d65bea0d071c	2026-12-05	2026-12-05 16:00:10	\N	{"impressions":{"value":53,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	53	7	4	7	reach	\N	\N	2026-12-05 03:00:09	2026-12-05 16:00:10
01a24425-336b-7140-b2bf-8997a1f2caa2	01a23f49-df58-7132-bf9d-6218d31c5b39	2026-12-05	2026-12-05 16:00:19	\N	{"impressions":{"value":24,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":6,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	24	6	0	6	reach	\N	\N	2026-12-05 03:00:18	2026-12-05 16:00:19
01a24425-381c-7209-a3be-d66e6de18b13	01a24191-b8fc-71b0-8c84-60ec2fb94bad	2026-12-05	2026-12-05 16:00:20	\N	{"impressions":{"value":19,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":9,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	19	9	2	9	reach	\N	\N	2026-12-05 03:00:19	2026-12-05 16:00:20
01a24425-06d9-731b-88d0-cfda349ba55d	01a22d21-fcae-70ad-b862-0e421fb0aabc	2026-12-05	2026-12-05 16:00:08	\N	{"impressions":{"value":75,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":8,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	75	8	0	8	reach	\N	\N	2026-12-05 03:00:07	2026-12-05 16:00:08
01a24425-0223-70f6-9d47-e4833b130074	01a22d21-fca8-734c-a63f-65cd972e3338	2026-12-05	2026-12-05 16:00:07	\N	{"impressions":{"value":62,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":6,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	2	1	0	\N	\N	62	6	7	6	reach	\N	\N	2026-12-05 03:00:05	2026-12-05 16:00:07
01a24756-53ef-724c-8f96-dd4070d250ef	01a246c5-e3b5-703f-895b-972979f24d4c	2026-12-05	2026-12-05 17:52:49	\N	{"impressions":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	4	2	0	2	reach	\N	\N	2026-12-05 17:52:49	2026-12-05 17:52:49
01a24959-2098-7273-b3f4-938d7a549b00	01a22d21-fcae-70ad-b862-0e421fb0aabc	2026-12-06	2026-12-06 23:06:52	\N	{"impressions":{"value":75,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":8,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	75	8	0	8	reach	\N	\N	2026-12-06 03:15:07	2026-12-06 23:06:52
01a2497a-6f43-71b4-985d-bec5a74789ae	01a230b0-be21-7153-b3f5-d65bea0d071c	2026-12-06	2026-12-06 23:06:55	\N	{"impressions":{"value":57,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	57	7	4	7	reach	\N	\N	2026-12-06 03:51:30	2026-12-06 23:06:55
01a2497a-82e6-7298-8752-17e2a83c246b	01a24191-b8fc-71b0-8c84-60ec2fb94bad	2026-12-06	2026-12-06 23:06:58	\N	{"impressions":{"value":26,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":9,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	26	9	2	9	reach	\N	\N	2026-12-06 03:51:35	2026-12-06 23:06:58
01a2497a-7442-72e3-9cc5-b7469772cf67	01a246c5-e3b5-703f-895b-972979f24d4c	2026-12-06	2026-12-06 13:00:10	\N	{"impressions":{"value":14,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":5,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	14	5	2	5	reach	\N	\N	2026-12-06 03:51:31	2026-12-06 13:00:10
01a2497a-7dd3-7021-8094-ece6f996f11d	01a23f49-df58-7132-bf9d-6218d31c5b39	2026-12-06	2026-12-06 23:06:57	\N	{"impressions":{"value":25,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":6,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	25	6	0	6	reach	\N	\N	2026-12-06 03:51:34	2026-12-06 23:06:57
01a24959-2579-7368-bffa-490ad6e5b177	01a22d21-fcb3-7286-bd3e-21aab942da57	2026-12-06	2026-12-06 23:06:54	\N	{"impressions":{"value":60,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":8,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	2	0	0	\N	\N	60	8	4	8	reach	\N	\N	2026-12-06 03:15:08	2026-12-06 23:06:54
01a24959-1bdb-7394-be89-445a9dc41c60	01a22d21-fca8-734c-a63f-65cd972e3338	2026-12-06	2026-12-06 23:06:51	\N	{"impressions":{"value":63,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":6,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	2	1	0	\N	\N	63	6	7	6	reach	\N	\N	2026-12-06 03:15:06	2026-12-06 23:06:51
01a24e7f-81cf-7399-ae4a-02a81c3a9f72	01a23f49-df58-7132-bf9d-6218d31c5b39	2026-12-07	2026-12-07 22:05:24	\N	{"impressions":{"value":25,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":6,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	25	6	0	6	reach	\N	\N	2026-12-07 03:15:08	2026-12-07 22:05:24
01a24e7f-8693-73fa-876b-648040b26acb	01a24191-b8fc-71b0-8c84-60ec2fb94bad	2026-12-07	2026-12-07 21:00:27	\N	{"impressions":{"value":26,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":9,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	26	9	2	9	reach	\N	\N	2026-12-07 03:15:10	2026-12-07 21:00:27
01a24e7f-7711-711e-abad-18dbe66ee36f	01a230b0-be21-7153-b3f5-d65bea0d071c	2026-12-07	2026-12-07 21:00:16	\N	{"impressions":{"value":57,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	57	7	4	7	reach	\N	\N	2026-12-07 03:15:06	2026-12-07 21:00:16
01a253b3-ad34-70cb-b8f0-beb6927cef08	01a23f49-df58-7132-bf9d-6218d31c5b39	2026-12-08	2026-12-08 12:32:35	\N	{"impressions":{"value":32,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":6,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	32	6	0	6	reach	\N	\N	2026-12-08 03:30:13	2026-12-08 12:32:35
01a253b3-b240-729d-b721-ae642d068879	01a24191-b8fc-71b0-8c84-60ec2fb94bad	2026-12-08	2026-12-08 12:32:36	\N	{"impressions":{"value":35,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":9,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	35	9	2	9	reach	\N	\N	2026-12-08 03:30:15	2026-12-08 12:32:36
01a253b3-8d8d-73b8-b080-87e5ca354f73	01a230b0-be21-7153-b3f5-d65bea0d071c	2026-12-08	2026-12-08 12:32:23	\N	{"impressions":{"value":62,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":11,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	62	11	4	11	reach	\N	\N	2026-12-08 03:30:05	2026-12-08 12:32:23
01a2554f-9a5d-70e8-b9ba-b3de1eefe891	01a254ef-66de-7037-9332-d9dd1d382ca2	2026-12-08	2026-12-08 12:32:26	\N	{"impressions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	0	0	0	0	reach	\N	\N	2026-12-08 11:00:09	2026-12-08 12:32:26
01a25546-8159-70ac-a6f0-059fd2484bc8	01a254fd-3e7a-72be-a7f4-ec93a8f74877	2026-12-08	2026-12-08 12:32:39	\N	{"impressions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	0	0	0	0	reach	\N	\N	2026-12-08 10:50:13	2026-12-08 12:32:39
01a254e6-a847-7263-bf6e-c7c179045846	01a254af-d602-7137-a8b6-8db2f699e4cb	2026-12-08	2026-12-08 12:32:24	\N	{"impressions":{"value":9,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	9	4	2	4	reach	\N	\N	2026-12-08 09:05:32	2026-12-08 12:32:24
01a254e6-c471-7397-8c86-6b4faa781fdf	01a254af-ed94-7347-b75b-add604e473e8	2026-12-08	2026-12-08 12:32:38	\N	{"impressions":{"value":15,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	15	3	3	3	reach	\N	\N	2026-12-08 09:05:39	2026-12-08 12:32:38
01a25b36-26b7-721c-882f-0bb6b8ae4aef	01a254af-d602-7137-a8b6-8db2f699e4cb	2026-12-09	2026-12-09 16:00:05	\N	{"impressions":{"value":12,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":6,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	12	6	2	6	reach	\N	\N	2026-12-09 14:30:05	2026-12-09 16:00:05
01a25b17-8107-733e-adb5-2569400f2185	01a254ef-66de-7037-9332-d9dd1d382ca2	2026-12-09	2026-12-09 16:00:06	\N	{"impressions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	2	2	0	2	reach	\N	\N	2026-12-09 13:56:36	2026-12-09 16:00:06
01a25b17-86b6-716a-9780-a59f10b9ebdb	01a23f49-df58-7132-bf9d-6218d31c5b39	2026-12-09	2026-12-09 16:00:16	\N	{"impressions":{"value":32,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":6,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	32	6	0	6	reach	\N	\N	2026-12-09 13:56:38	2026-12-09 16:00:16
01a25b17-8c0f-7169-91b6-0ccc3d55c00d	01a24191-b8fc-71b0-8c84-60ec2fb94bad	2026-12-09	2026-12-09 16:00:17	\N	{"impressions":{"value":35,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":9,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	35	9	2	9	reach	\N	\N	2026-12-09 13:56:39	2026-12-09 16:00:17
01a25b36-7a41-7092-b5c0-82f407650062	01a25b36-465c-7284-b31e-484fac2f5d5a	2026-12-09	2026-12-09 16:00:21	\N	{"impressions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	0	0	0	0	reach	\N	\N	2026-12-09 14:30:26	2026-12-09 16:00:21
01a25b36-54b1-710c-a368-0a9c25c16f7e	01a254af-ed94-7347-b75b-add604e473e8	2026-12-09	2026-12-09 16:00:18	\N	{"impressions":{"value":15,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	15	3	3	3	reach	\N	\N	2026-12-09 14:30:17	2026-12-09 16:00:18
01a25b36-5a1b-739c-81fa-b9bac9ebc3b5	01a254fd-3e7a-72be-a7f4-ec93a8f74877	2026-12-09	2026-12-09 16:00:19	\N	{"impressions":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	4	1	0	1	reach	\N	\N	2026-12-09 14:30:18	2026-12-09 16:00:19
01a25b50-8122-70c1-87ab-b9281edea039	01a25b19-bcbc-7122-b6cb-442a33af4989	2026-12-09	2026-12-09 16:00:20	\N	{"impressions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	1	1	0	1	reach	\N	\N	2026-12-09 14:58:52	2026-12-09 16:00:20
01a25b3b-a5c9-7080-89a8-db8d3072c5cc	01a25b36-21a0-7276-9b25-1302ad8404da	2026-12-09	2026-12-09 16:00:08	\N	{"impressions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	0	0	0	0	reach	\N	\N	2026-12-09 14:36:05	2026-12-09 16:00:08
01a25de4-d330-71a6-8cd6-f0c496424b8a	01a25b36-21a0-7276-9b25-1302ad8404da	2026-12-10	2026-12-10 04:30:07	\N	{"impressions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	0	0	0	0	reach	\N	\N	2026-12-10 03:00:07	2026-12-10 04:30:07
01a25de4-f969-737e-a027-24ad8768c963	01a23f49-df58-7132-bf9d-6218d31c5b39	2026-12-10	2026-12-10 04:30:15	\N	{"impressions":{"value":32,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":6,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	32	6	0	6	reach	\N	\N	2026-12-10 03:00:16	2026-12-10 04:30:15
01a25de4-ceec-7228-9615-d057e99a03d8	01a254ef-66de-7037-9332-d9dd1d382ca2	2026-12-10	2026-12-10 04:30:06	\N	{"impressions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	2	2	0	2	reach	\N	\N	2026-12-10 03:00:05	2026-12-10 04:30:06
01a25de5-02ae-713b-b39f-c31c0738655e	01a254af-ed94-7347-b75b-add604e473e8	2026-12-10	2026-12-10 04:30:17	\N	{"impressions":{"value":15,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	15	3	3	3	reach	\N	\N	2026-12-10 03:00:19	2026-12-10 04:30:17
01a25de5-0735-71ae-937f-1b5a40851954	01a254fd-3e7a-72be-a7f4-ec93a8f74877	2026-12-10	2026-12-10 04:30:18	\N	{"impressions":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	4	1	0	1	reach	\N	\N	2026-12-10 03:00:20	2026-12-10 04:30:18
01a25de5-0b46-7033-8657-41bdb9aa73d0	01a25b19-bcbc-7122-b6cb-442a33af4989	2026-12-10	2026-12-10 04:30:19	\N	{"impressions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	1	1	0	1	reach	\N	\N	2026-12-10 03:00:21	2026-12-10 04:30:19
01a25de5-0f25-729a-8690-9e0bfd89d2fb	01a25b36-465c-7284-b31e-484fac2f5d5a	2026-12-10	2026-12-10 04:30:21	\N	{"impressions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	0	0	0	0	reach	\N	\N	2026-12-10 03:00:22	2026-12-10 04:30:21
01a25de5-3199-7009-8ccf-ea2fe5d318ca	01a22d21-fca8-734c-a63f-65cd972e3338	2026-12-10	2026-12-10 03:00:31	\N	{"impressions":{"value":68,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":10,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	2	1	0	\N	\N	68	10	7	10	reach	\N	\N	2026-12-10 03:00:31	2026-12-10 03:00:31
01a25de5-364f-70f9-ad64-baa70d30dc90	01a22d21-fcae-70ad-b862-0e421fb0aabc	2026-12-10	2026-12-10 03:00:32	\N	{"impressions":{"value":75,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":8,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	75	8	0	8	reach	\N	\N	2026-12-10 03:00:32	2026-12-10 03:00:32
01a25de5-3b25-7305-bed0-de99089cb68b	01a22d21-fcb3-7286-bd3e-21aab942da57	2026-12-10	2026-12-10 03:00:33	\N	{"impressions":{"value":60,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":8,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	2	0	0	\N	\N	60	8	4	8	reach	\N	\N	2026-12-10 03:00:33	2026-12-10 03:00:33
01a25de5-3f20-7061-bbc2-e8822b71e481	01a230b0-be21-7153-b3f5-d65bea0d071c	2026-12-10	2026-12-10 03:00:34	\N	{"impressions":{"value":62,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":11,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	62	11	4	11	reach	\N	\N	2026-12-10 03:00:34	2026-12-10 03:00:34
01a25de4-caa7-7308-9dcb-8006e33404a6	01a254af-d602-7137-a8b6-8db2f699e4cb	2026-12-10	2026-12-10 04:30:05	\N	{"impressions":{"value":12,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":6,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	12	6	2	6	reach	\N	\N	2026-12-10 03:00:04	2026-12-10 04:30:05
01a25de4-fe02-72d4-bdc7-ca456edf4413	01a24191-b8fc-71b0-8c84-60ec2fb94bad	2026-12-10	2026-12-10 04:30:16	\N	{"impressions":{"value":35,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":9,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	35	9	2	9	reach	\N	\N	2026-12-10 03:00:18	2026-12-10 04:30:16
01a26318-e581-70b7-9dea-19351c4cc1d4	01a254ef-66de-7037-9332-d9dd1d382ca2	2026-12-11	2026-12-11 15:45:08	\N	{"impressions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	2	2	0	2	reach	\N	\N	2026-12-11 03:15:05	2026-12-11 15:45:08
01a26318-ea34-73b4-8906-93d394161f67	01a25b36-21a0-7276-9b25-1302ad8404da	2026-12-11	2026-12-11 15:45:10	\N	{"impressions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	1	1	0	1	reach	\N	\N	2026-12-11 03:15:06	2026-12-11 15:45:10
01a26318-fc8a-73b8-a23a-eb919a9ae414	01a254fd-3e7a-72be-a7f4-ec93a8f74877	2026-12-11	2026-12-11 15:45:17	\N	{"impressions":{"value":6,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	6	2	0	2	reach	\N	\N	2026-12-11 03:15:11	2026-12-11 15:45:17
01a26319-016b-73f2-993f-765aaa73908c	01a25b19-bcbc-7122-b6cb-442a33af4989	2026-12-11	2026-12-11 15:45:18	\N	{"impressions":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	3	3	0	3	reach	\N	\N	2026-12-11 03:15:12	2026-12-11 15:45:18
01a26319-0627-70ef-92a7-5d4563c7de5f	01a25b36-465c-7284-b31e-484fac2f5d5a	2026-12-11	2026-12-11 15:45:20	\N	{"impressions":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	1	0	\N	\N	4	1	2	1	reach	\N	\N	2026-12-11 03:15:14	2026-12-11 15:45:20
01a26318-f7db-738d-9faf-ca7a80e6b098	01a254af-ed94-7347-b75b-add604e473e8	2026-12-11	2026-12-11 15:45:16	\N	{"impressions":{"value":16,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	16	4	3	4	reach	\N	\N	2026-12-11 03:15:10	2026-12-11 15:45:16
01a26319-0fe6-73f6-aff3-f1d02d8013b2	01a26318-eeab-72ed-bea7-a93029ca0d5b	2026-12-11	2026-12-11 15:45:21	\N	{"impressions":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	7	2	0	2	reach	\N	\N	2026-12-11 03:15:16	2026-12-11 15:45:21
01a2632c-6892-721b-9ded-7de6e0c20bed	01a22d21-fca8-734c-a63f-65cd972e3338	2026-12-11	2026-12-11 03:36:24	\N	{"impressions":{"value":69,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":11,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	2	1	0	\N	\N	69	11	7	11	reach	\N	\N	2026-12-11 03:36:24	2026-12-11 03:36:24
01a26319-0b2f-73e2-9fd4-c8391d265b1d	01a26318-dbe5-7399-8395-4ce65a9c1b9c	2026-12-11	2026-12-11 15:45:11	\N	{"impressions":{"value":10,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	10	3	3	3	reach	\N	\N	2026-12-11 03:15:15	2026-12-11 15:45:11
01a26318-f347-71c7-9e30-a93739945ca7	01a24191-b8fc-71b0-8c84-60ec2fb94bad	2026-12-11	2026-12-11 15:45:14	\N	{"impressions":{"value":36,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":10,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	36	10	2	10	reach	\N	\N	2026-12-11 03:15:09	2026-12-11 15:45:14
01a2632c-6d89-71fd-850d-a15ed0aa2568	01a22d21-fcae-70ad-b862-0e421fb0aabc	2026-12-11	2026-12-11 03:36:25	\N	{"impressions":{"value":75,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":8,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	75	8	0	8	reach	\N	\N	2026-12-11 03:36:25	2026-12-11 03:36:25
01a2632c-723e-70ec-967b-99e4d6a65015	01a22d21-fcb3-7286-bd3e-21aab942da57	2026-12-11	2026-12-11 03:36:26	\N	{"impressions":{"value":60,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":8,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	2	0	0	\N	\N	60	8	4	8	reach	\N	\N	2026-12-11 03:36:26	2026-12-11 03:36:26
01a2632c-76d7-7095-8911-71da9b1698cf	01a230b0-be21-7153-b3f5-d65bea0d071c	2026-12-11	2026-12-11 03:36:28	\N	{"impressions":{"value":62,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":11,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	62	11	4	11	reach	\N	\N	2026-12-11 03:36:28	2026-12-11 03:36:28
01a2632c-7be6-730c-8673-1246c8a7c267	01a23f49-df58-7132-bf9d-6218d31c5b39	2026-12-11	2026-12-11 03:36:29	\N	{"impressions":{"value":33,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	33	7	0	7	reach	\N	\N	2026-12-11 03:36:29	2026-12-11 03:36:29
01a26318-e0e5-70f5-b01c-186d0ecc0ead	01a254af-d602-7137-a8b6-8db2f699e4cb	2026-12-11	2026-12-11 15:45:07	\N	{"impressions":{"value":16,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":8,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	16	8	2	8	reach	\N	\N	2026-12-11 03:15:04	2026-12-11 15:45:07
01a26831-fdce-7369-b746-da945b969eea	01a22d21-fca8-734c-a63f-65cd972e3338	2026-12-12	2026-12-12 03:00:36	\N	{"impressions":{"value":69,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":11,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	2	1	0	\N	\N	69	11	7	11	reach	\N	\N	2026-12-12 03:00:36	2026-12-12 03:00:36
01a26832-048b-72cb-8fd0-a0237689a4b3	01a22d21-fcae-70ad-b862-0e421fb0aabc	2026-12-12	2026-12-12 03:00:38	\N	{"impressions":{"value":75,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":8,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	75	8	0	8	reach	\N	\N	2026-12-12 03:00:38	2026-12-12 03:00:38
01a26832-0b94-7138-8242-39d82f558354	01a22d21-fcb3-7286-bd3e-21aab942da57	2026-12-12	2026-12-12 03:00:39	\N	{"impressions":{"value":60,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":8,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	2	0	0	\N	\N	60	8	4	8	reach	\N	\N	2026-12-12 03:00:39	2026-12-12 03:00:39
01a26832-1157-7130-99bc-b0b179448723	01a230b0-be21-7153-b3f5-d65bea0d071c	2026-12-12	2026-12-12 03:00:41	\N	{"impressions":{"value":62,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":11,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	62	11	4	11	reach	\N	\N	2026-12-12 03:00:41	2026-12-12 03:00:41
01a26832-16ed-7271-abd9-af739783ce6b	01a23f49-df58-7132-bf9d-6218d31c5b39	2026-12-12	2026-12-12 03:00:42	\N	{"impressions":{"value":34,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":8,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	34	8	0	8	reach	\N	\N	2026-12-12 03:00:42	2026-12-12 03:00:42
01a26832-1cf0-722c-973c-c0db6549f2ea	01a24191-b8fc-71b0-8c84-60ec2fb94bad	2026-12-12	2026-12-12 03:00:44	\N	{"impressions":{"value":36,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":10,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	36	10	2	10	reach	\N	\N	2026-12-12 03:00:44	2026-12-12 03:00:44
01a26816-163a-7235-9d27-a42a98111bec	01a254ef-66de-7037-9332-d9dd1d382ca2	2026-12-12	2026-12-12 06:45:07	\N	{"impressions":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	4	3	0	3	reach	\N	\N	2026-12-12 02:30:07	2026-12-12 06:45:07
01a26816-42a0-70f7-ad28-ce25279fbc59	01a254af-ed94-7347-b75b-add604e473e8	2026-12-12	2026-12-12 06:45:15	\N	{"impressions":{"value":17,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":5,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	17	5	3	5	reach	\N	\N	2026-12-12 02:30:19	2026-12-12 06:45:15
01a26816-5707-72cb-baa8-229b2c872808	01a26318-eeab-72ed-bea7-a93029ca0d5b	2026-12-12	2026-12-12 06:45:22	\N	{"impressions":{"value":10,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	10	3	2	3	reach	\N	\N	2026-12-12 02:30:24	2026-12-12 06:45:22
01a26816-513b-731e-9685-64e5d0cd684a	01a25b36-465c-7284-b31e-484fac2f5d5a	2026-12-12	2026-12-12 06:45:20	\N	{"impressions":{"value":5,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	1	0	\N	\N	5	2	2	2	reach	\N	\N	2026-12-12 02:30:22	2026-12-12 06:45:20
01a26816-1107-739b-b960-ed358a5d7e97	01a254af-d602-7137-a8b6-8db2f699e4cb	2026-12-12	2026-12-12 06:45:05	\N	{"impressions":{"value":18,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":8,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	18	8	2	8	reach	\N	\N	2026-12-12 02:30:06	2026-12-12 06:45:05
01a26816-4ca1-70dc-a452-83783a99b1ca	01a25b19-bcbc-7122-b6cb-442a33af4989	2026-12-12	2026-12-12 06:45:18	\N	{"impressions":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	4	4	0	4	reach	\N	\N	2026-12-12 02:30:21	2026-12-12 06:45:18
01a26816-1b5a-70a4-bb8f-dd3478ef46c9	01a25b36-21a0-7276-9b25-1302ad8404da	2026-12-12	2026-12-12 06:45:09	\N	{"impressions":{"value":5,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	5	2	0	2	reach	\N	\N	2026-12-12 02:30:08	2026-12-12 06:45:09
01a26816-203a-714f-88f9-9acef24d4f83	01a26318-dbe5-7399-8395-4ce65a9c1b9c	2026-12-12	2026-12-12 06:45:11	\N	{"impressions":{"value":15,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	15	3	3	3	reach	\N	\N	2026-12-12 02:30:10	2026-12-12 06:45:11
01a26816-476e-708e-8207-fd9a40b6d397	01a254fd-3e7a-72be-a7f4-ec93a8f74877	2026-12-12	2026-12-12 06:45:17	\N	{"impressions":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	7	3	0	3	reach	\N	\N	2026-12-12 02:30:20	2026-12-12 06:45:17
01a26db8-06fa-72a3-b13a-8f310212ee48	01a254ef-66de-7037-9332-d9dd1d382ca2	2026-12-13	2026-12-13 15:45:07	\N	{"impressions":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	4	3	0	3	reach	\N	\N	2026-12-13 04:45:06	2026-12-13 15:45:07
01a26db8-1a91-72d7-b19b-3741d3085063	01a254af-ed94-7347-b75b-add604e473e8	2026-12-13	2026-12-13 15:45:11	\N	{"impressions":{"value":17,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":5,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	17	5	3	5	reach	\N	\N	2026-12-13 04:45:11	2026-12-13 15:45:11
01a26db8-1fd4-70a5-8b62-de6572190927	01a254fd-3e7a-72be-a7f4-ec93a8f74877	2026-12-13	2026-12-13 15:45:13	\N	{"impressions":{"value":7,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	7	3	0	3	reach	\N	\N	2026-12-13 04:45:13	2026-12-13 15:45:13
01a26db8-2601-72a8-9ffd-509f8f70f21d	01a25b19-bcbc-7122-b6cb-442a33af4989	2026-12-13	2026-12-13 15:45:14	\N	{"impressions":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	4	4	0	4	reach	\N	\N	2026-12-13 04:45:14	2026-12-13 15:45:14
01a26db8-10e8-7031-aae3-70432172c8c5	01a26318-dbe5-7399-8395-4ce65a9c1b9c	2026-12-13	2026-12-13 15:45:09	\N	{"impressions":{"value":21,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":4,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	21	4	3	4	reach	\N	\N	2026-12-13 04:45:09	2026-12-13 15:45:09
01a26db8-3099-73a6-98bc-9c6f1b2c2129	01a26318-eeab-72ed-bea7-a93029ca0d5b	2026-12-13	2026-12-13 15:45:17	\N	{"impressions":{"value":10,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":3,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	10	3	2	3	reach	\N	\N	2026-12-13 04:45:17	2026-12-13 15:45:17
01a26db8-0171-7344-b5e8-5c9a50c2e603	01a254af-d602-7137-a8b6-8db2f699e4cb	2026-12-13	2026-12-13 15:45:06	\N	{"impressions":{"value":18,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":8,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_by_type_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	1	0	0	\N	\N	18	8	2	8	reach	\N	\N	2026-12-13 04:45:05	2026-12-13 15:45:06
01a26db8-0c3d-716e-8a19-400e731091ef	01a25b36-21a0-7276-9b25-1302ad8404da	2026-12-13	2026-12-13 15:45:08	\N	{"impressions":{"value":8,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	0	0	\N	\N	8	2	0	2	reach	\N	\N	2026-12-13 04:45:08	2026-12-13 15:45:08
01a26db8-2b64-7173-bc5a-c9a4a917d17c	01a25b36-465c-7284-b31e-484fac2f5d5a	2026-12-13	2026-12-13 15:45:15	\N	{"impressions":{"value":5,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_media_view","period_start":null,"period_end":null},"reach":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_total_media_view_unique","period_start":null,"period_end":null},"reactions":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_reactions_like_total","period_start":null,"period_end":null},"comments":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_comment","period_start":null,"period_end":null},"shares":{"value":0,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"activity_share","period_start":null,"period_end":null},"clicks":{"value":1,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"post_clicks","period_start":null,"period_end":null},"engagements":{"value":2,"unit":"count","time_basis":"lifetime","precision":"exact","availability":"available","provider_metric":"derived_interactions","period_start":null,"period_end":null}}	0	1	0	\N	\N	5	2	2	2	reach	\N	\N	2026-12-13 04:45:16	2026-12-13 15:45:15
\.


--
-- Data for Name: analytics_publications; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.analytics_publications (id, workspace_id, social_account_id, social_account_key, network, platform_user_id, platform, remote_id, provider_published_at, origin, content_type, availability, provider_content_type, permalink, excerpt, preview_metadata, account_display_name, account_username, account_avatar_url, first_seen_at, last_seen_at, provider_synced_at, provider_metadata, created_at, updated_at, post_dismissed_at, metric_failures, post_id) FROM stdin;
01a22d21-fcb3-7286-bd3e-21aab942da57	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	832361666616116_122172598491016169	2026-11-29 05:12:14	external	image	available	profile_media	https://www.facebook.com/122171283351016169/posts/122172598491016169?substory_index=1529098232610283	\N	{"thumbnail_url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/analytics-thumbnails\\/01a22d21-fcb3-7286-bd3e-21aab942da57.jpg","cached":true}	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-11-30 15:45:31	2026-12-01 09:00:04	2026-12-01 09:00:04	{"photo_id":"29234768886217578"}	2026-11-30 15:45:31	2026-12-12 05:56:00	\N	0	01a22d21-fcd7-73f1-b6b8-fc68a9793896
01a230b0-be21-7153-b3f5-d65bea0d071c	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	832361666616116_122172963669016169	2026-12-01 08:20:10	trypost	image	available	photo	https://www.facebook.com/122171283351016169/posts/122172963669016169	🚀 FIRST POST LÀ AI VÀ ĐỒNG HÀNH CÙNG BẠN Ở ĐÂU❓ \n\nLàm việc với nhiều bên, mỗi kênh lại nói một thông điệp khác nhau? Đăng bài đều đặn nhưng khách vẫn không nhớ đến thương hiệu? Có sự kiện quan trọng mà chưa biết truyền thông thế nào cho đúng?\n\nVấn đề thường không nằm ở từng kênh, mà ở việc thiếu một chiến lược xuyên suốt.\n\nFirst Post Marketing & Media đồng hành cùng doanh nghiệp ở 4 mảng: \n🔸 Branding & Strategy: định vị rõ ràng, thông điệp nhất quán \n🔸 Digital: fanpage, quảng cáo, SEO, website \n🔸 PR: đưa câu chuyện thương hiệu đến gần công chúng hơn \n🔸 Event: lễ ký kết, ra mắt, hội nghị, tiệc cuối năm\n\nMột đầu mối, một chiến lược cho cả hành trình phát triển thương hiệu. \n📩 Inbox First Post để nhận hồ sơ năng lực.\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	{"thumbnail_url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/analytics-thumbnails\\/01a230b0-be21-7153-b3f5-d65bea0d071c.jpg","cached":true}	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-12-01 08:20:19	2026-12-05 15:15:03	2026-12-05 15:15:03	{"photo_id":"122172963645016169"}	2026-12-01 08:20:19	2026-12-12 05:56:01	\N	0	01a23006-eb17-700e-b05c-c9d5b372afa5
01a22d21-fca8-734c-a63f-65cd972e3338	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	832361666616116_122172604665016169	2026-11-29 06:39:55	external	image	available	photo	https://www.facebook.com/122171283351016169/posts/122172604665016169	🔥 ĐỐT TIỀN QUẢNG CÁO MÀ KHÔNG RA ĐƠN? VẤN ĐỀ KHÔNG NẰM Ở NGÂN SÁCH! \nChạy quảng cáo đều đặn mà đơn vẫn lèo tèo?\nĐăng bài mỗi ngày mà tương tác vẫn "đứng hình"?\nTiền đổ vào marketing nhưng không biết hiệu quả nằm ở đâu?\n\nNếu bạn đang gặp một trong những điều trên, vấn đề thường không nằm ở ngân sách hay kênh chạy. Vấn đề nằm ở bước đầu tiên: chưa thật sự hiểu khách hàng và bài toán của chính mình.\n\nChiến lược đúng bắt đầu từ sự thấu hiểu. Tại First Post Marketing & Media, chúng tôi:\n🔸 Phân tích đúng vấn đề trước khi đưa ra giải pháp\n🔸 Hiểu khách hàng của bạn đang cần gì và dừng lại ở đâu\n🔸 Xây dựng chiến lược rõ ràng, tập trung vào kênh tạo ra kết quả\n🔸 Đồng hành triển khai từ nội dung, quảng cáo đến đo lường hiệu quả\n\nKhông còn thử sai tốn kém. Không còn đốt tiền mà không thấy kết quả. Chỉ cần một chiến lược đúng ngay từ đầu.\n\nInbox First Post ngay hôm nay để được lắng nghe và tìm hướng đi phù hợp cho doanh nghiệp bạn!\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	{"thumbnail_url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/analytics-thumbnails\\/01a22d21-fca8-734c-a63f-65cd972e3338.jpg","cached":true}	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-11-30 15:45:31	2026-12-01 09:00:04	2026-12-01 09:00:04	{"photo_id":"122172604281016169"}	2026-11-30 15:45:31	2026-12-12 05:55:58	\N	0	01a22d21-fcce-72de-91f3-af39ab74409a
01a22d21-fcae-70ad-b862-0e421fb0aabc	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	832361666616116_1138193015789526	2026-11-29 05:24:20	external	image	available	cover_photo	https://www.facebook.com/122171283351016169/posts/1138193015789526?substory_index=1138193015789526	\N	{"thumbnail_url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/analytics-thumbnails\\/01a22d21-fcae-70ad-b862-0e421fb0aabc.png","cached":true}	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-11-30 15:45:31	2026-12-01 09:00:04	2026-12-01 09:00:04	{"photo_id":"29234768886217578"}	2026-11-30 15:45:31	2026-12-12 05:56:00	\N	0	01a22d21-fcd4-73fa-a473-bdf927c1f6de
01a22d21-fcac-71b9-b96c-a809000614e5	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	832361666616116_122172600357016169	2026-11-29 05:42:31	external	text	deleted	mobile_status_update	https://www.facebook.com/122171283351016169/posts/122172600357016169	Hãy thử hình dung một ngày bình thường nếu mạng Internet ngừng hoạt động. Buổi sáng, bạn không thể xem tin tức hay kiểm tra lịch làm việc trên điện thoại. Khi đi mua sắm, thẻ hay ví điện tử có thể không dùng được, nên bạn phải nghĩ đến tiền mặt hoặc một phương thức thanh toán khác. Muốn liên lạc với gia đình, bạn có thể không gọi video hay nhắn tin được như thường lệ, và phải tìm cách khác để báo tin mình vẫn ổn.\n\nGóc nhìn này cho thấy công nghệ thông tin không chỉ dành cho dân kỹ thuật. Nó đã len vào mọi thói quen nhỏ của người bình thường, từ việc trả tiền cà phê, xem bản đồ, đặt xe đến nhắn tin hỏi thăm người thân mỗi ngày.\n\nMột vài mẹo đơn giản có thể giúp bạn chuẩn bị cho tình huống mất kết nối:\n- Lưu sẵn số điện thoại của người thân, bạn bè và các số liên lạc quan trọng ra giấy hoặc trong một sổ ghi chép.\n- Chuẩn bị một khoản tiền mặt nhỏ để dùng khi thẻ hoặc ứng dụng thanh toán không hoạt động.\n- Ghi lại hoặc in ra những thông tin quan trọng như số tài khoản, mã đăng nhập dự phòng và địa chỉ cần thiết.\n- Tải sẵn bản đồ ngoại tuyến nếu bạn thường di chuyển đến nơi lạ.\n- Thỏa thuận trước với gia đình về cách liên lạc khi mạng yếu, chẳng hạn hẹn một địa điểm hoặc thời gian cụ thể.\n\nKhi đọc đến đây, người xem sẽ thấy gần gũi vì họ tự nhận ra mình phụ thuộc vào công nghệ đến mức nào.	\N	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-11-30 15:45:31	2026-12-01 09:00:04	2026-12-01 09:00:04	\N	2026-11-30 15:45:31	2026-12-01 14:30:09	\N	0	01a22d21-fcd1-708d-a152-70e5a6aa742a
01a254af-ed94-7347-b75b-add604e473e8	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	01a23f49-d250-7350-9f67-d7142ad03f4e	facebook	1456009244268953	facebook	1456009244268953_122109355509563497	2026-12-08 08:05:37	trypost	image	available	photo	https://www.facebook.com/122105561043563497/posts/122109355509563497	Luxe Hotel nằm ở đâu trên đảo Phú Quốc? 📍\n\nCâu trả lời ngắn gọn: Nam đảo – An Thới, số 88 Đường Hoàng Hôn. Vị trí này giúp lịch trình của bạn nhẹ nhàng hơn rất nhiều:\n\n🌅 Gần Thị trấn Hoàng Hôn – ngắm hoàng hôn, dạo phố biển về đêm\n🚡 Gần cáp treo Hòn Thơm – chuyến cáp treo vượt biển dài bậc nhất thế giới\n🏖 Gần Bãi Kem – bãi cát trắng mịn, nước trong, hợp cho một buổi chiều thong thả\n\nNam đảo còn yên hơn trung tâm, nên bạn có thể vừa khám phá, vừa có một nơi chậm lại ngay khi trở về khách sạn.\n\nLưu bài này lại cho chuyến đi Phú Quốc sắp tới của bạn nhé. 💙\n\n------------------------\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	{"thumbnail_url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/analytics-thumbnails\\/01a254af-ed94-7347-b75b-add604e473e8.jpg","cached":true}	Luxe Hotel	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	2026-12-08 08:05:45	2026-12-09 14:30:13	2026-12-09 14:30:13	{"photo_id":"122109355485563497"}	2026-12-08 08:05:45	2026-12-12 05:56:03	\N	0	01a246e9-4d9d-7023-9e98-b76e4638c2d3
01a246c5-e3b5-703f-895b-972979f24d4c	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	832361666616116_122173629681016169	2026-12-05 15:15:49	external	text	deleted	mobile_status_update	https://www.facebook.com/122171283351016169/posts/122173629681016169	Bài đăng thử nghiệm từ FirstPost qua MCP. ✅	\N	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-12-05 15:15:03	2026-12-06 13:00:04	2026-12-06 13:00:04	\N	2026-12-05 15:15:03	2026-12-06 13:15:14	\N	0	01a246c5-e3d5-72c5-82b1-285fa6bf7fed
01a246de-ad7d-72c7-9198-f4a08a6b352c	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	01a23f49-d250-7350-9f67-d7142ad03f4e	facebook	1456009244268953	facebook	1456009244268953_122107078515563497	2026-12-05 15:42:07	trypost	text	deleted	facebook_post	https://www.facebook.com/1456009244268953_122107078515563497	✨ Chào mừng bạn đến với Luxe Hotel ✨\n\nNơi sự sang trọng gặp gỡ sự thoải mái: phòng nghỉ tinh tế, dịch vụ tận tâm và những khoảnh khắc thư giãn đáng nhớ dành cho bạn và người thân.\n\n🛎️ Đặt phòng ngay hôm nay để nhận ưu đãi dành riêng cho khách đặt sớm!\n\n📍 Liên hệ để được tư vấn chi tiết.\n\n#LuxeHotel #LuxuryStay #KhachSan #NghiDuong	\N	Luxe Hotel	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	2026-12-05 15:42:08	2026-12-05 15:42:08	\N	\N	2026-12-05 15:42:08	2026-12-06 03:51:39	\N	0	01a246d6-9690-70af-9495-21c4fab10f0d
01a23f49-df58-7132-bf9d-6218d31c5b39	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	01a23f49-d250-7350-9f67-d7142ad03f4e	facebook	1456009244268953	facebook	1456009244268953_122105069541563497	2026-12-03 15:53:27	external	image	available	profile_media	https://www.facebook.com/122105561043563497/posts/122105069541563497?substory_index=1922985715527268	\N	{"thumbnail_url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/analytics-thumbnails\\/01a23f49-df58-7132-bf9d-6218d31c5b39.jpg","cached":true}	Luxe Hotel	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	2026-12-04 04:22:15	2026-12-04 15:00:19	2026-12-04 15:00:19	{"photo_id":"29237587189255853"}	2026-12-04 04:22:15	2026-12-12 05:56:02	\N	0	01a23f49-df84-70cb-9594-28ce4fdb3ccf
01a24191-b8fc-71b0-8c84-60ec2fb94bad	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	01a23f49-d250-7350-9f67-d7142ad03f4e	facebook	1456009244268953	facebook	1456009244268953_122106087243563497	2026-12-04 14:59:50	trypost	image	available	photo	https://www.facebook.com/122105561043563497/posts/122106087243563497	CÓ MỘT GÓC BIỂN AN THỚI DÀNH RIÊNG CHO NHỮNG NGÀY BẠN MUỐN CHẬM LẠI 🌊\n\nCó những ngày, bạn chẳng cần một lịch trình dày đặc. Chỉ cần tiếng sóng vỗ, chút nắng sớm dịu dàng và không phải vội đi đâu cả.\n\nNằm yên bình ở An Thới, phía Nam đảo Phú Quốc, LUXE Hotel là nơi để bạn làm đúng điều đó:\n✨ Stay: nghỉ ngơi trong căn phòng như một chốn riêng của mình\n🌿 Relax: để gió biển quyết định nhịp ngày của bạn\n🥂 Indulge: khép lại mỗi chiều bằng một hoàng hôn đáng để chờ đợi\n\nKhông vội vàng. Không ồn ào. Chỉ có bạn, biển và khoảng thời gian thật sự là của mình.\n\n💬 Nếu có một ngày thật chậm bên biển, bạn sẽ làm gì đầu tiên? Bình luận để LUXE biết nhé!\n\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	{"thumbnail_url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/analytics-thumbnails\\/01a24191-b8fc-71b0-8c84-60ec2fb94bad.jpg","cached":true}	Luxe Hotel	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	2026-12-04 14:59:58	2026-12-08 08:15:04	2026-12-08 08:15:04	{"photo_id":"122106087177563497"}	2026-12-04 14:59:58	2026-12-12 05:56:02	\N	0	01a24190-eccc-72bc-b5f6-83a8867256c2
01a254af-d602-7137-a8b6-8db2f699e4cb	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	832361666616116_122174118969016169	2026-12-08 08:05:31	trypost	image	available	photo	https://www.facebook.com/122171283351016169/posts/122174118969016169	🚀 FIRST POST LÀ AI VÀ ĐỒNG HÀNH CÙNG BẠN Ở ĐÂU❓\n\nLàm việc với nhiều bên, mỗi kênh lại nói một thông điệp khác nhau? Đăng bài đều đặn nhưng khách vẫn không nhớ đến thương hiệu? Có sự kiện quan trọng mà chưa biết truyền thông thế nào cho đúng?\n\nVấn đề thường không nằm ở từng kênh, mà ở việc thiếu một chiến lược xuyên suốt.\n\nFirst Post Marketing & Media đồng hành cùng doanh nghiệp ở 4 mảng:\n🔸 Branding & Strategy: định vị rõ ràng, thông điệp nhất quán\n🔸 Digital: fanpage, quảng cáo, SEO, website\n🔸 PR: đưa câu chuyện thương hiệu đến gần công chúng hơn\n🔸 Event: lễ ký kết, ra mắt, hội nghị, tiệc cuối năm\n\nMột đầu mối, một chiến lược cho cả hành trình phát triển thương hiệu.\n📩 Inbox First Post để nhận hồ sơ năng lực.\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	{"thumbnail_url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/analytics-thumbnails\\/01a254af-d602-7137-a8b6-8db2f699e4cb.jpg","cached":true}	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-12-08 08:05:39	2026-12-09 14:30:03	2026-12-09 14:30:03	{"photo_id":"122174118945016169"}	2026-12-08 08:05:39	2026-12-12 05:56:03	\N	0	01a246e9-4c8d-7307-be28-6d3eb71e1e71
01a254fd-3e7a-72be-a7f4-ec93a8f74877	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	01a23f49-d250-7350-9f67-d7142ad03f4e	facebook	1456009244268953	facebook	1456009244268953_122109388467563497	2026-12-08 09:23:05	external	link	available	share	https://www.facebook.com/122105561043563497/posts/122109388467563497	BÌNH MINH TRÊN BIỂN AN THỚI, MỘT NGÀY MỚI BẮT ĐẦU THẬT NHẸ NHÀNG 🌅\n\nThức dậy cùng tiếng sóng, ly cà phê nóng trên tay và nắng sớm trải dài trên mặt biển. Có những buổi sáng đẹp đến mức bạn chẳng muốn đặt báo thức nữa.\n\nLUXE Hotel Phu Quoc dành cho bạn:\n✨ Stay: căn phòng yên tĩnh, ấm áp\n🌿 Relax: gió biển và nhịp sống chậm\n🥂 Indulge: bữa sáng thong thả, hoàng hôn đáng nhớ\n\n💬 Bạn thích đón bình minh hay ngắm hoàng hôn hơn? Chia sẻ để LUXE biết nhé!\n\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #LuxeExperience #PhuQuocGetaway	{"thumbnail_url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/analytics-thumbnails\\/01a254fd-3e7a-72be-a7f4-ec93a8f74877.png","cached":true}	Luxe Hotel	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	2026-12-08 09:30:12	2026-12-09 14:30:13	2026-12-09 14:30:13	\N	2026-12-08 09:30:12	2026-12-12 05:56:05	\N	0	01a254fd-3e93-7135-bf11-738e1d1e80b3
01a25b19-bcbc-7122-b6cb-442a33af4989	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	01a23f49-d250-7350-9f67-d7142ad03f4e	facebook	1456009244268953	facebook	1456009244268953_122110089585563497	2026-12-09 13:58:49	trypost	image	available	photo	https://www.facebook.com/122105561043563497/posts/122110089585563497	Có một góc biển An Thới dành riêng cho những ngày bạn muốn chậm lại. 🌊\n\nLuxe Hotel là khách sạn boutique ven biển ở Nam đảo Phú Quốc – nơi mỗi buổi sáng bắt đầu bằng tiếng sóng, và mỗi buổi chiều khép lại bằng một hoàng hôn thật đẹp.\n\nBa điều Luxe muốn dành cho bạn:\n✦ Stay – chỗ nghỉ thoải mái, gọn gàng, đúng nhịp của một kỳ nghỉ\n✦ Relax – thời gian thư giãn bên hồ bơi và bãi biển\n✦ Indulge – những khoảnh khắc tận hưởng nhỏ nhưng đáng nhớ\n\nTheo dõi trang Luxe Hotel để không bỏ lỡ các ưu đãi ra mắt sắp tới nhé. 💙\n\n------------------------\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	{"thumbnail_url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/analytics-thumbnails\\/01a25b19-bcbc-7122-b6cb-442a33af4989.jpg","cached":true}	Luxe Hotel	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	2026-12-09 13:59:03	2026-12-11 03:15:08	2026-12-11 03:15:08	{"photo_id":"122110089561563497"}	2026-12-09 13:59:03	2026-12-12 05:56:05	\N	0	01a246e9-4d63-720b-94db-24039af90717
01a25b36-21a0-7276-9b25-1302ad8404da	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	832361666616116_122174369571016169	2026-12-09 13:36:03	external	text	available	mobile_status_update	https://www.facebook.com/122171283351016169/posts/122174369571016169	🎯 THƯƠNG HIỆU CỦA BẠN ĐANG NÓI GÌ VỚI KHÁCH HÀNG?\n\nMột logo đẹp chưa đủ để khách nhớ đến bạn. Khách nhớ bạn khi thông điệp rõ ràng, hình ảnh nhất quán và câu chuyện đủ chân thật.\n\nTrước khi chạy quảng cáo, hãy tự hỏi:\n❓ Khách hàng mục tiêu của mình là ai?\n❓ Mình khác đối thủ ở điểm nào?\n❓ Một câu nói nào khiến khách nhớ đến mình?\n\nChưa trả lời được cả ba câu? Đó là lúc cần một chiến lược thương hiệu.\n\n📩 Inbox First Post để cùng bạn xác định hướng đi rõ ràng cho thương hiệu.\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	\N	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-12-09 14:30:03	2026-12-11 03:15:03	2026-12-11 03:15:03	\N	2026-12-09 14:30:03	2026-12-11 03:15:03	\N	0	01a25b36-21ba-7286-9dbc-39b4ce50aed8
01a254ef-66de-7037-9332-d9dd1d382ca2	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	832361666616116_122174145273016169	2026-12-08 09:10:04	external	text	available	mobile_status_update	https://www.facebook.com/122171283351016169/posts/122174145273016169	📌 FANPAGE ĐĂNG ĐỀU MÀ KHÔNG CÓ KHÁCH? CÓ THỂ BẠN ĐANG THIẾU MỘT KẾ HOẠCH NỘI DUNG!\n\nĐăng bài theo cảm hứng, hôm nay chạy khuyến mãi, mai kể chuyện thương hiệu, mốt lại im lặng. Khách hàng không biết bạn là ai và nên tin điều gì.\n\nMột kế hoạch nội dung tốt giúp bạn:\n🔸 Biết đăng gì, đăng khi nào, đăng cho ai\n🔸 Giữ thông điệp nhất quán trên mọi kênh\n🔸 Đo được bài nào thật sự mang lại tin nhắn và đơn hàng\n\nFirst Post Marketing & Media đồng hành từ lên kế hoạch, sản xuất nội dung đến đo lường hiệu quả.\n\n📩 Inbox First Post để được tư vấn kế hoạch nội dung phù hợp với doanh nghiệp của bạn!\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	\N	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-12-08 09:15:05	2026-12-09 14:30:03	2026-12-09 14:30:03	\N	2026-12-08 09:15:05	2026-12-09 14:30:03	\N	0	01a254ef-66f6-72e2-96bb-48527c2f4145
01a25b36-465c-7284-b31e-484fac2f5d5a	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	01a23f49-d250-7350-9f67-d7142ad03f4e	facebook	1456009244268953	facebook	1456009244268953_122110078605563497	2026-12-09 13:26:04	external	link	available	share	https://www.facebook.com/122105561043563497/posts/122110078605563497	KỲ NGHỈ CUỐI NĂM BÊN NGƯỜI THƯƠNG, ĐƠN GIẢN LÀ Ở BÊN NHAU 🤍\n\nCuối năm là lúc nhìn lại một năm đã đi qua, và dành thời gian cho những người quan trọng nhất. Không cần lịch trình dày đặc, chỉ cần một nơi đủ yên để cả nhà cùng thở chậm lại.\n\nTại LUXE Hotel Phu Quoc, bạn có biển, gió và những khoảnh khắc thật sự dành cho nhau.\n\n📅 Đặt phòng sớm để chọn được thời gian phù hợp cho kỳ nghỉ cuối năm của bạn.\n\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n\n#LuxeHotel #LuxePhuQuoc #DesignedForTogetherness #LuxuryStay #PhuQuocGetaway	{"thumbnail_url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/analytics-thumbnails\\/01a25b36-465c-7284-b31e-484fac2f5d5a.png","cached":true}	Luxe Hotel	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	2026-12-09 14:30:13	2026-12-11 03:15:08	2026-12-11 03:15:08	\N	2026-12-09 14:30:13	2026-12-12 05:56:07	\N	0	01a25b36-466a-71d7-984b-3a53fcef09f1
01a26318-dbe5-7399-8395-4ce65a9c1b9c	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	01a22d21-f20c-72ee-81fe-00209be66141	facebook	832361666616116	facebook	832361666616116_122174513889016169	2026-12-10 11:57:04	external	text	available	mobile_status_update	https://www.facebook.com/122171283351016169/posts/122174513889016169	🎉 TỔ CHỨC SỰ KIỆN CUỐI NĂM: ĐỪNG ĐỂ ĐẾN PHÚT CUỐI MỚI LO!\n\nTiệc tất niên, lễ ký kết, hội nghị khách hàng... Sự kiện thành công bắt đầu từ việc chuẩn bị sớm và có người điều phối xuyên suốt.\n\nFirst Post lo giúp bạn:\n🔸 Ý tưởng và kịch bản chương trình\n🔸 Thiết kế nhận diện, truyền thông trước và sau sự kiện\n🔸 Điều phối nhân sự, âm thanh, ánh sáng, hình ảnh\n\nBạn chỉ cần tập trung đón khách. Phần còn lại để First Post lo.\n\n📩 Inbox First Post để nhận tư vấn và báo giá sự kiện cuối năm.\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	\N	First Post Marketing & Media	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	2026-12-11 03:15:03	2026-12-13 15:45:04	2026-12-13 15:45:04	\N	2026-12-11 03:15:03	2026-12-13 15:45:04	\N	0	01a26318-dbf6-738d-8d33-96d87e89933b
01a26318-eeab-72ed-bea7-a93029ca0d5b	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	01a23f49-d250-7350-9f67-d7142ad03f4e	facebook	1456009244268953	facebook	1456009244268953_122110514487563497	2026-12-10 11:47:02	external	link	available	share	https://www.facebook.com/122105561043563497/posts/122110514487563497	HOÀNG HÔN Ở PHÚ QUỐC: KHOẢNH KHẮC ĐÁNG ĐỂ CHỜ ĐỢI MỖI NGÀY 🌇\n\nKhi bầu trời chuyển dần sang màu cam và tiếng sóng nhỏ lại, mọi bộn bề như lùi ra phía sau. Đó là lúc bạn nhận ra mình thật sự đang nghỉ ngơi.\n\nGhé LUXE Hotel Phu Quoc, nơi mỗi buổi chiều được khép lại thật trọn vẹn.\n\n💬 Bạn sẽ làm gì trong buổi chiều đầu tiên ở đây? Bình luận để LUXE biết nhé!\n\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxeExperience #PhuQuocGetaway	{"thumbnail_url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/analytics-thumbnails\\/01a26318-eeab-72ed-bea7-a93029ca0d5b.png","cached":true}	Luxe Hotel	\N	https://firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com/social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	2026-12-11 03:15:08	2026-12-13 15:45:10	2026-12-13 15:45:10	\N	2026-12-11 03:15:08	2026-12-13 15:45:10	\N	0	01a26318-eeb6-7220-9eb2-31af4db6bca2
\.


--
-- Data for Name: analytics_sync_states; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.analytics_sync_states (id, social_account_id, workspace_id, network, platform_user_id, identity_key, collector, status, checkpoint, target_since, oldest_reached_at, high_watermark_at, last_success_at, last_error_category, created_at, updated_at) FROM stdin;
01a22d21-f8b9-737b-b6b8-2f02998267e8	01a22d21-f20c-72ee-81fe-00209be66141	01a22d11-2f39-7091-a783-9587e3ca2dba	facebook	832361666616116	74289c33019596498a1ebc4b7c28cd3d8cd1a4fafa4ca6158c46c739af636608	publication_backfill	complete	{"cursor":null,"revision":1}	2025-11-30 15:45:30	2026-11-29 05:12:14	2026-11-29 06:39:55	2026-11-30 15:45:31	\N	2026-11-30 15:45:30	2026-11-30 15:45:31
01a22d21-f8bb-7084-8a95-8b551f42a799	01a22d21-f20c-72ee-81fe-00209be66141	01a22d11-2f39-7091-a783-9587e3ca2dba	facebook	832361666616116	74289c33019596498a1ebc4b7c28cd3d8cd1a4fafa4ca6158c46c739af636608	publication_discovery	complete	{"cursor":null,"revision":257}	\N	2026-11-29 05:12:14	2026-12-10 11:57:04	2026-12-13 15:45:04	\N	2026-11-30 15:45:30	2026-12-13 15:45:04
01a23f49-dcac-72ce-bc11-a8f2560821a4	01a23f49-d250-7350-9f67-d7142ad03f4e	01a22d11-2f39-7091-a783-9587e3ca2dba	facebook	1456009244268953	f114e34a9839e9033e1944e83f6b03fda3e43cebffddf3afb9e060dd5503f216	publication_discovery	complete	{"cursor":null,"revision":172}	\N	2026-12-03 15:53:27	2026-12-10 11:47:02	2026-12-13 15:45:10	\N	2026-12-04 04:22:14	2026-12-13 15:45:10
01a23f49-dcaa-709c-b6aa-37aec8dbbed3	01a23f49-d250-7350-9f67-d7142ad03f4e	01a22d11-2f39-7091-a783-9587e3ca2dba	facebook	1456009244268953	f114e34a9839e9033e1944e83f6b03fda3e43cebffddf3afb9e060dd5503f216	publication_backfill	complete	{"cursor":null,"revision":1}	2025-12-04 04:22:14	2026-12-03 15:53:27	2026-12-03 15:53:27	2026-12-04 04:22:15	\N	2026-12-04 04:22:14	2026-12-04 04:22:15
\.


--
-- Data for Name: brand_profiles; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.brand_profiles (id, workspace_id, social_account_id, name, description, services, audience, pillars, tone, taboos, hotline, hashtags, default_schedule, approver_email, sheet_url, timezone, created_at, updated_at, website, contact_email, address, signature_style) FROM stdin;
01a254a8-ccab-7358-9652-b9f4e4420cb3	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-d250-7350-9f67-d7142ad03f4e	Luxe Hotel	Boutique Beach Hotel tại An Thới, Nam đảo Phú Quốc. Tinh thần: Stay • Relax • Indulge.	Lưu trú khách sạn boutique ven biển (xác nhận số phòng, hạng phòng, tiện ích trước khi nêu).	Cặp đôi, gia đình nhỏ, nhóm bạn tìm kỳ nghỉ chậm rãi ở Phú Quốc.	[{"code":"C1","name":"Tr\\u1ea3i nghi\\u1ec7m & kh\\u00f4ng gian","color":"#DBEAFE","share":20},{"code":"C2","name":"C\\u1ea3m x\\u00fac & lifestyle","color":"#EDE9FE","share":20},{"code":"C3","name":"C\\u1ea9m nang Ph\\u00fa Qu\\u1ed1c & m\\u00f9a v\\u1ee5","color":"#DCFCE7","share":20},{"code":"C4","name":"T\\u01b0\\u01a1ng t\\u00e1c & UGC","color":"#FFEDD5","share":20},{"code":"C5","name":"\\u01afu \\u0111\\u00e3i & \\u0111\\u1eb7t ph\\u00f2ng","color":"#FEE2E2","share":20}]	Nhẹ nhàng, giàu cảm xúc, gợi trải nghiệm nghỉ dưỡng.	Không nêu giá, ưu đãi, tiện ích chưa xác nhận; dùng ảnh thật của khách sạn.	\N	#LuxeHotel #PhuQuoc #AnThoi	[{"day":3,"time":"19:00"},{"day":0,"time":"10:00"}]	\N	\N	Asia/Ho_Chi_Minh	2026-12-08 07:57:58	2026-12-08 07:57:59	\N	\N	\N	vi
01a254a8-c7e9-7297-ab67-505e02683816	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-f20c-72ee-81fe-00209be66141	First Post	Agency marketing đồng hành cùng doanh nghiệp: Branding & Strategy, Digital, PR, Event — một đầu mối cho cả chiến lược xuyên suốt.	Branding & Strategy\nDigital marketing\nPR\nEvent (tất niên, YEP trọn gói)	Chủ doanh nghiệp nhỏ và vừa, trưởng phòng marketing/nhân sự cần đối tác làm thương hiệu, truyền thông, sự kiện.	[{"code":"C1","name":"Chuy\\u00ean m\\u00f4n & insight","color":"#DBEAFE","share":20},{"code":"C2","name":"N\\u0103ng l\\u1ef1c, chuy\\u00ean gia","color":"#EDE9FE","share":20},{"code":"C3","name":"M\\u00f9a v\\u1ee5 & c\\u01a1 h\\u1ed9i (Noel, T\\u1ebft)","color":"#DCFCE7","share":20},{"code":"C4","name":"Ebook","color":"#FFEDD5","share":20},{"code":"C5","name":"L\\u1eddi m\\u1eddi & \\u01b0u \\u0111\\u00e3i","color":"#FEE2E2","share":20}]	Chuyên nghiệp, gần gũi, đưa insight cụ thể; không phô trương.	Không bịa số liệu, giá, khách hàng; không nêu tên thương hiệu khác; chỉ nêu dịch vụ có thật.	\N	#FirstPost #MarketingAgency	[{"day":2,"time":"20:00"},{"day":6,"time":"08:00"}]	\N	\N	Asia/Ho_Chi_Minh	2026-12-08 07:57:57	2026-12-12 05:24:33	https://firstpost.vn	\N	\N	vi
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
-- Data for Name: changelog_entries; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.changelog_entries (id, slug, title, tags, body, published_on, created_at, updated_at) FROM stdin;
01a22d10-925c-725e-bc70-e4271fa1bda2	2026-09-21-google-business-profile	Google Business Profile is now on TryPost	["new"]	Post to your Google Business Profile from the same place you plan the rest of your week. Connect each business location as its own channel and schedule for it like any other network.\n\n- **What's New:** share news and updates, with a photo and a button like Book, Order online or Call now.\n- **Events:** add a title and dates so people see what's coming up.\n- **Offers:** promote a sale with a coupon code, a link to redeem it and your terms.	2026-09-21	2026-11-30 15:26:30	2026-11-30 15:26:30
01a22d10-925d-729d-be9d-5e9707e1d242	2026-10-14-trypost-2-0	TryPost 2.0 is here	["new","improved"]	This update is big enough that we're calling it TryPost 2.0. Here's what changed.\n\n- **Each channel gets its own post:** every channel keeps its own text, media, settings and schedule. Write once, use **Customize for each network** to adjust, then edit or reschedule the LinkedIn version without touching the others.\n- **Workspace insights:** see every channel together, with follower counts recorded daily and this month next to last month.\n- **Image editor:** crop for each network, add alt text, and adjust filters, brightness, contrast, saturation and warmth without leaving the composer.	2026-10-14	2026-11-30 15:26:30	2026-11-30 15:26:30
01a22d10-925d-729d-be9d-5e970804fc1e	2026-10-15-instagram-music-collaborators-trial-reels	Music, collaborators and trial reels for Instagram	["new"]	Your Instagram reels and feed posts can now have music, co-authors and a test run with non-followers, all set from TryPost.\n\n- **Music:** search Instagram's audio library, preview a track and set the music and video volume. Music is available on accounts connected through Facebook. If yours uses Instagram Login, **Save & link** reconnects the same channel through Facebook and keeps its posts.\n- **Collaborators:** invite up to three Instagram accounts as co-authors on a feed post, carousel or reel.\n- **Trial reels:** share a reel with non-followers first, then let Instagram graduate it automatically or do it yourself.	2026-10-15	2026-11-30 15:26:30	2026-11-30 15:26:30
01a22d10-925d-729d-be9d-5e970815df6f	2026-10-30-drag-to-reschedule-on-the-calendar	Drag posts on the calendar to reschedule them	["new"]	Moving a post to another day or time now takes one drag on the calendar.\n\n- **Every calendar view:** drop a post on an hour to move it there, or on a day to keep its time. Drafts stay drafts, and a recurring series follows the post you move.\n- **Posting times:** drop a scheduled post on one of its channel's posting times and it joins the queue there. Anywhere else, it gets a custom time, and you confirm first if it was in the queue.\n- **No Date:** drag a post in to take it off the schedule and keep it as a draft, or drag a draft out onto the calendar to give it a date.\n- **Status at a glance:** every post on the calendar shows an icon for its status, with its name when you hover it.\n- **On your phone:** press and hold a post, then drag it to another day or time.	2026-10-30	2026-11-30 15:26:30	2026-11-30 15:26:30
01a22d10-925d-729d-be9d-5e9708e3ae60	2026-11-04-polls-on-x	Polls for X are here 🎉	["new"]	You can now create X polls right from TryPost and find out what your followers think.\n\n- **On a post or in a thread:** ask a question, give a few choices and schedule the poll like any other post, on its own or as part of a thread.\n- **Results that come to you:** each poll in Sent shows how the votes are splitting and when voting ends.\n- **Synced from X:** polls you post directly on X show up here automatically, results included, so every poll you run lives in one place.	2026-11-04	2026-11-30 15:26:30	2026-11-30 15:26:30
01a22d10-925d-729d-be9d-5e970991f78b	2026-11-12-mentions-and-reactions-in-notes	Better notes for collaborating on posts	["improved"]	Talking a post through with your team is now easier, right where the post lives.\n\n- **Mentions:** type @ in a note to bring a teammate in, or @all for everyone.\n- **Reactions:** answer a note with any emoji.\n- **Live:** new notes and reactions show up for everyone the moment they're added.\n- **Get notified:** you get an email when someone mentions you or adds a note to a post you're part of.\n- **Works anywhere:** web, MCP and API.	2026-11-12	2026-11-30 15:26:30	2026-11-30 15:26:30
\.


--
-- Data for Name: changelog_entry_views; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.changelog_entry_views (id, changelog_entry_id, user_id, reaction, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: content_plan_captions; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.content_plan_captions (id, content_plan_item_id, version, caption, hashtags, source, guidance, created_by, created_at, updated_at) FROM stdin;
01a2683b-d9c9-7279-8a12-88176615191f	01a254a8-cc82-7291-ac3b-838b4f5bd735	1	Noel còn 2 tuần: thương hiệu nhỏ làm gì để không lọt thỏm giữa mùa sale?\n\nKhông cần ngân sách lớn hay chiến dịch phức tạp. Từ 12/12 đến Noel 25/12 còn 13 ngày, vẫn đủ thời gian làm vài ý tưởng nhỏ mà khách vẫn nhận ra bạn:\n\n1. Đổi ảnh bìa và ảnh đại diện theo mùa lễ, nhưng giữ nguyên logo để khách nhận ra thương hiệu ngay.\n\n2. Chạy chuỗi bài đếm ngược đến Noel, mỗi ngày một nội dung ngắn để giữ nhịp tương tác.\n\n3. Làm combo hoặc quà tặng nhỏ cho khách quen, đơn giản và dễ hiểu.\n\n4. Tạo góc check-in Noel tại cửa hàng hoặc văn phòng, khách chụp ảnh là tự lan tỏa.\n\n5. Gửi thiệp cảm ơn khách hàng. Một lời nhắn tử tế đôi khi được nhớ lâu hơn cả một đợt giảm giá.\n\nBạn đã chọn ý tưởng nào? Comment số thứ tự để chúng mình cùng bàn thêm nhé 👇	#FirstPost #MarketingAgency #Noel #MarketingNoel #DoanhNghiepNho	ai	\N	01a246dc-b0d6-727f-b204-739e3416ec25	2026-12-12 03:11:22	2026-12-12 03:11:22
01a2683d-5a32-725d-971d-5668904f8f05	01a254a8-cc84-72aa-9715-8b8799853c99	1	Tiệc cuối năm: chốt ngày, địa điểm, concept sớm sẽ đỡ rối hơn.\n\nTất niên thường diễn ra từ giữa đến cuối tháng 1, và Tết Đinh Mùi năm nay là 06/02/2027. Nhiều doanh nghiệp bắt đầu chốt từ giữa tháng 12, nên nếu muốn có thời gian chuẩn bị kỹ, bạn nên bắt đầu sớm.\n\nFirst Post đồng hành cùng doanh nghiệp trong mảng Event: lễ ký kết, ra mắt, hội nghị và tiệc cuối năm. Gói Tất niên · YEP trọn gói gồm concept, hậu cần, MC và truyền thông, được triển khai theo đúng quy trình:\n\n1. Brief: hiểu mục tiêu, quy mô và ngân sách của bạn\n2. Đề xuất: concept, kịch bản và phương án triển khai\n3. Triển khai: sản xuất, điều phối và truyền thông trước – trong – sau sự kiện\n\nĐặt sớm giúp bạn có thời gian so sánh địa điểm, chốt concept không gấp, tránh tình trạng làm vội vào phút cuối.\n\nInbox để nhận concept & báo giá theo nhu cầu của doanh nghiệp bạn.	#FirstPost #MarketingAgency #TiecCuoiNam #TatNien #SuKien #EventMarketing	ai	\N	01a246dc-b0d6-727f-b204-739e3416ec25	2026-12-12 03:13:00	2026-12-12 03:13:00
01a2683d-a9fc-7094-a51a-072fa34c6922	01a254a8-cc88-7209-9bf8-c180a3c3dc98	1	Còn 2 ngày đến Noel: 5 việc nên xong trước 24/12\n\nRà lại lần cuối trước kỳ nghỉ lễ để thương hiệu của bạn vẫn hoạt động ổn định suốt mùa Noel:\n\n1️⃣ Lịch đăng bài Noel đã lên\n2️⃣ Ảnh bìa và ảnh đại diện mùa lễ đã đổi\n3️⃣ Kịch bản trả lời tin nhắn tăng đột biến\n4️⃣ Thông báo giờ làm việc dịp lễ đã sẵn sàng\n5️⃣ Lời cảm ơn gửi khách hàng đã viết xong\n\nLưu lại bài này để dùng dần trong tuần nhé. 📌\n\nBạn còn thiếu việc nào trong danh sách? Chia sẻ bên dưới cho chúng mình biết.\n\nGiáng sinh an lành, chúc bạn và đội ngũ một mùa lễ thật ấm áp! 🎄	#FirstPost #MarketingAgency #Noel #ChecklistNoel #MarketingNoel #DoanhNghiepNhoVaVua	ai	\N	01a246dc-b0d6-727f-b204-739e3416ec25	2026-12-12 03:13:21	2026-12-12 03:13:21
01a26862-5b74-725d-8d83-d4886de9111d	01a254a8-cc86-7328-b5b7-dbb9f81c2fe0	1	Mùa Noel thương hiệu nào cũng đỏ, xanh, lấp lánh. Làm sao để khách vẫn nhận ra bạn?\n\nCòn 6 ngày nữa là Noel, nhiều doanh nghiệp đang hoàn thiện ấn phẩm mùa lễ. Trang trí theo mùa là cần thiết, nhưng đừng để thương hiệu của bạn chìm giữa những họa tiết giống nhau.\n\nNguyên tắc đơn giản: GIỮ những gì khách đã quen (logo, màu chủ đạo, giọng điệu) và THÊM yếu tố mùa lễ (họa tiết Noel, thông điệp mùa lễ).\n\nBạn có thể chọn một trong 3 mức:\n\n🎄 Nhẹ: giữ nguyên bố cục và màu chính, chỉ thêm một chi tiết Noel nhỏ như dải họa tiết ở góc hoặc icon chuông, sao. Phù hợp ảnh đại diện.\n\n🎁 Vừa: logo và màu chủ đạo vẫn nổi bật, thêm họa tiết Noel ở nền hoặc viền, kèm một câu thông điệp mùa lễ ngắn. Phù hợp ảnh bìa.\n\n🎅 Đậm: làm cả chiến dịch theo chủ đề Noel, nhưng logo và giọng điệu được giữ nguyên để khách nhận ra ngay. Phù hợp các bài đăng dịp đặc biệt.\n\nFirst Post cũng làm bộ ảnh Noel của chính mình theo đúng nguyên tắc này, bạn có thể xem như một ví dụ.\n\nThương hiệu của bạn đã có bộ hình ảnh Noel chưa? Chia sẻ cho chúng mình nhé 👇	#FirstPost #MarketingAgency #Noel #MarketingMuaLe #BrandingMuaLe	ai	\N	01a246dc-b0d6-727f-b204-739e3416ec25	2026-12-12 03:53:26	2026-12-12 03:53:26
01a268a9-7cb5-73eb-abd3-0e4173f84afc	01a254a8-cc89-7137-b95c-7f28a204d6df	1	Fanpage của bạn có sẵn sàng để tạo ra khách hàng?\n\nCuối năm là dịp tốt để rà lại fanpage trước khi bước vào mùa Tết. Khách hàng thường đánh giá doanh nghiệp rất nhanh chỉ qua vài điểm đầu tiên họ nhìn thấy:\n\n1. Ảnh bìa & giới thiệu\nẢnh bìa đã nói rõ bạn làm gì, phục vụ ai chưa? Phần giới thiệu nên ngắn gọn và đúng thông điệp bạn muốn truyền đi.\n\n2. Thông tin liên hệ\nSố điện thoại, địa chỉ, giờ làm việc, nút liên hệ còn đúng và dùng được không? Thiếu một thông tin, khách có thể rời đi ngay.\n\n3. Nội dung & tần suất\nBài đăng gần nhất là khi nào? Trang im ắng quá lâu khiến khách nghĩ doanh nghiệp đã ngừng hoạt động.\n\n4. Phản hồi tin nhắn\nTin nhắn có được trả lời trong ngày không? Khách hỏi mà chờ lâu thường sẽ tìm đến nơi khác.\n\n5. Nhận diện thương hiệu\nLogo, màu sắc, giọng văn có nhất quán giữa các bài đăng không? Sự nhất quán giúp khách nhớ bạn lâu hơn.\n\nTự kiểm tra trong 5 phút:\nMở fanpage trên điện thoại, đi lần lượt qua 5 điểm trên. Mỗi điểm, chấm đạt hoặc chưa đạt. Điểm nào chưa đạt, ghi lại để sửa trước Tết.\n\nMuốn biết fanpage của bạn đang ở đâu? Inbox First Post để được xem “sức khỏe” fanpage [cần xác nhận: có miễn phí xem fanpage không] 💬	#FirstPost #MarketingAgency #FanpageFacebook #MarketingDoanhNghiep	ai	\N	01a22d11-2f34-7342-85c4-dd5602c20078	2026-12-12 05:11:07	2026-12-12 05:11:07
01a268a9-e77b-7060-b9f7-4c33ad821e5b	01a254a8-cc8f-717c-a8eb-13a26568ad67	1	Đừng vội đổ lỗi cho ngân sách nếu chạy quảng cáo không ra khách!\n\nNhiều doanh nghiệp nghĩ chỉ cần chi thêm tiền là khách sẽ tự đến. Thực tế, một chiến dịch quảng cáo hiệu quả thường đi qua 3 mắt xích:\n\n- Tiếp cận: đúng người có đang nhìn thấy thông điệp của bạn không?\n- Thuyết phục: khi đã thấy, họ có đủ lý do để tin và quan tâm không?\n- Chuyển đổi: từ quan tâm đến hành động (nhắn tin, đặt lịch, mua hàng) có suôn sẻ không?\n\nChỉ cần một mắt xích đứt, tiền chi thêm cũng chỉ đổ vào đúng chỗ rò rỉ đó.\n\nVì vậy, trước khi tăng ngân sách, hãy xác định điểm nghẽn nằm ở đâu. Tìm đúng điểm nghẽn, mỗi đồng chi ra sẽ có mục tiêu rõ ràng hơn.\n\nCuối năm là lúc nhiều doanh nghiệp rà lại ngân sách quảng cáo cho năm 2027. Đây là thời điểm tốt để nhìn lại chiến dịch hiện tại trước khi quyết định rót thêm tiền.\n\nBạn đang vướng ở khâu nào trong quảng cáo? Inbox để First Post cùng bạn nhận tư vấn điểm nghẽn quảng cáo nhé 💬	#FirstPost #MarketingAgency #QuangCaoFacebook #MarketingDoanhNghiep #ChienLuocMarketing #Digital	ai	\N	01a22d11-2f34-7342-85c4-dd5602c20078	2026-12-12 05:11:35	2026-12-12 05:11:35
01a268af-d809-72e6-87c2-b66f61d90b3f	01a254a8-d0ee-71cb-8df6-e72b2d57dbe8	1	Có một góc biển An Thới dành riêng cho những ngày bạn muốn chậm lại 🌊\n\nLuxe Hotel là khách sạn boutique ven biển tại An Thới, Nam đảo Phú Quốc, nơi mỗi chuyến đi được kể bằng nhịp sóng và gió biển.\n\nChúng tôi sống theo ba tinh thần:\n\nStay: ở thoải mái, để mọi khoảnh khắc nghỉ ngơi đều nhẹ nhàng.\nRelax: thư giãn trọn vẹn, buông bớt bộn bề.\nIndulge: tận hưởng từng chi tiết, từ sáng sớm đến khi hoàng hôn buông xuống.\n\nDù bạn đi cùng người thương, gia đình nhỏ hay nhóm bạn, Luxe luôn có một khoảng lặng dành cho bạn.\n\nTheo dõi trang để không bỏ lỡ ưu đãi ra mắt nhé ✨	#LuxeHotel #PhuQuoc #AnThoi #BoutiqueHotel #NamPhuQuoc	ai	\N	01a22d11-2f34-7342-85c4-dd5602c20078	2026-12-12 05:18:04	2026-12-12 05:18:04
01a268b2-dd52-738c-ad90-d5d7ba99f8dc	01a254a8-d0ef-7257-81a1-0dca98ef8d13	1	📍 LUXE HOTEL NẰM Ở ĐÂU TRÊN ĐẢO PHÚ QUỐC? CÂU TRẢ LỜI GIÚP BẠN LÊN LỊCH TRÌNH DỄ HƠN\n\nKhi lên kế hoạch đi Phú Quốc, câu hỏi khó nhất thường không phải "đi đâu", mà là "ở đâu để đi cho tiện".\n\nLuxe Hotel nằm ở Nam đảo, khu An Thới, số 88 Đường Hoàng Hôn. Đây là khu vực tập trung nhiều điểm đến nổi bật nhất của đảo, nên bạn sẽ di chuyển ít hơn và có thêm thời gian để tận hưởng.\n\n🗺 Gợi ý một ngày thong thả từ Luxe:\n☀️ Buổi sáng: đi cáp treo Hòn Thơm, chuyến cáp treo vượt biển dài bậc nhất thế giới, ngắm từ trên cao những hòn đảo nhỏ phía Nam\n🏖 Buổi chiều: ghé Bãi Kem, bãi cát trắng mịn, nước trong, hợp để tắm biển và nghỉ ngơi\n🌅 Buổi tối: dạo Thị trấn Hoàng Hôn, ngắm mặt trời lặn rồi ăn tối bên phố biển\n\nĐi chơi xong, bạn trở về một góc yên tĩnh của Nam đảo, tránh xa sự đông đúc của khu trung tâm, để ngày nghỉ thật sự là ngày nghỉ.\n\n💾 Lưu bài này lại cho chuyến Phú Quốc sắp tới, và tag người bạn muốn rủ đi cùng nhé! 💙\n\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	\N	manual	\N	01a22d11-2f34-7342-85c4-dd5602c20078	2026-12-12 05:21:22	2026-12-12 05:21:22
01a268c4-9cf9-716f-8007-dc762d0fb60a	01a254a8-d0f2-73d7-9c78-19facff56e9e	1	🎄 KỲ NGHỈ CUỐI NĂM BÊN BIỂN, ĐẶT NGAY KẺO LỠ\n\nCuối năm đến gần, bạn đang lên kế hoạch cho một chuyến đi cùng người thương hay gia đình nhỏ nhưng vẫn chưa chọn được nơi nào thật sự yên tĩnh?\n\nLuxe Hotel đang có ưu đãi Giáng sinh & Năm mới tại An Thới, Nam đảo Phú Quốc, áp dụng [cần xác nhận: thời gian áp dụng]. Chốt kế hoạch từ bây giờ giúp bạn giữ được chỗ nghỉ ưng ý đúng dịp lễ.\n\n🗓 Ưu đãi Giáng sinh & Năm mới bao gồm:\n🎁 Quyền lợi kèm theo: [cần xác nhận: quyền lợi kèm theo]\n📅 Thời gian áp dụng: [cần xác nhận: thời gian áp dụng]\n📞 Cách đặt phòng: nhắn tin inbox fanpage hoặc gọi hotline 0297 3998 866\n\nCùng Luxe Hotel đón một mùa lễ chậm rãi bên biển, nơi mỗi buổi sáng bắt đầu bằng sự thư thái và mỗi buổi tối là khoảng lặng dành riêng cho bạn.\n\n💬 Inbox fanpage hoặc gọi 0297 3998 866 để đặt phòng sớm, rồi lưu bài viết và gắn tag người bạn muốn cùng đi nhé! 🌊\n\n------------------------\nLuxe Hotel	#LuxeHotel #PhuQuoc #AnThoi #NghiDuongPhuQuoc #GiangSinh #NamMoi #KyNghiBienPhuQuoc	ai	\N	01a22d11-2f34-7342-85c4-dd5602c20078	2026-12-12 05:40:45	2026-12-12 05:40:45
01a268c5-cfb0-7345-b9c1-718890071528	01a254a8-cc8c-73ee-8a9f-7a7b9fce2393	1	📍 MỤC TIÊU MARKETING 2027 CỦA BẠN LÀ GÌ? Chọn một đáp án để First Post chọn chủ đề sát nhu cầu của bạn hơn cho tuần sau\n\nCuối năm nhìn lại, nhiều doanh nghiệp vừa muốn khách biết đến mình nhiều hơn, vừa lo ngân sách không tăng thêm.\n\nTrong tháng đầu tiên có kênh này, First Post muốn cảm ơn những người đã theo dõi và đồng hành cùng chúng mình. Chúc bạn một năm mới thuận lợi và nhiều thành công! Mỗi lựa chọn dưới đây cho thấy một ưu tiên khác nhau, và đó là điều chúng mình muốn lắng nghe.\n\n🗺 Bạn đang ưu tiên điều nào:\n📣 A. Tăng nhận diện: Để thương hiệu được nhiều người biết đến hơn.\n🤝 B. Thêm khách mới: Tìm kiếm khách hàng tiềm năng cho doanh nghiệp.\n✨ C. Làm mới thương hiệu: Cập nhật hình ảnh và thông điệp cho phù hợp giai đoạn mới.\n🎯 D. Tất cả, nhưng ngân sách như năm ngoái: Muốn làm nhiều hơn trong khi nguồn lực vẫn giữ nguyên.\n\nMỗi lựa chọn là một câu chuyện thương hiệu khác nhau, và chúng mình sẽ trả lời từng comment trong ngày để hiểu bạn hơn.\n\n💬 Comment A, B, C hoặc D ngay bên dưới để chọn mục tiêu của bạn cho năm 2027 nhé! 🙏\n\n------------------------\nFirst Post\nWebsite: https://firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM	#FirstPost #MarketingAgency #MucTieuMarketing2027 #ChienLuocMarketing #BrandingStrategy #NamMoi2027	ai	\N	01a22d11-2f34-7342-85c4-dd5602c20078	2026-12-12 05:42:03	2026-12-12 05:42:03
01a268d5-88c6-71bf-92be-6f1bca38ca79	01a254a8-d0f7-73f4-b485-b5d687f3c9cd	1	🎄 CHECKLIST CHO ĐÊM GIÁNG SINH TRỌN VẸN TẠI LUXE\n\nGiáng sinh năm nay, thay vì chen chúc giữa phố đông, bạn có thể chọn một đêm ấm áp bên biển Nam đảo Phú Quốc. Để kỳ nghỉ không thiếu điều gì, Luxe gửi bạn một checklist nhỏ, lưu lại và tick dần nhé:\n\n✅ Đặt phòng sớm: dịp lễ là mùa cao điểm của đảo, đặt sớm sẽ có nhiều lựa chọn phòng và ngày ở hơn\n✅ Chuẩn bị một bộ đồ thật đẹp: tông đỏ, trắng hoặc xanh lá để lên ảnh "đúng mood" Noel\n✅ Ngắm hoàng hôn ngày 24/12: hoàng hôn Nam đảo là lời mở đầu đẹp nhất cho đêm Giáng sinh\n✅ Một bữa tối ấm cúng: bên người thương, gia đình hoặc nhóm bạn thân\n✅ Chụp ảnh bên cây thông và góc trang trí Noel tại Luxe\n✅ Một món quà nhỏ: không cần đắt tiền, chỉ cần đúng người, đúng lúc\n✅ Ngủ thật ngon, và thức dậy đón sáng 25/12 bằng tiếng sóng biển\n\nBạn đã tick được mấy mục rồi? Comment số mục để Luxe biết bạn đã sẵn sàng cho Giáng sinh chưa nhé! 🎅💙\n\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	\N	manual	\N	01a22d11-2f34-7342-85c4-dd5602c20078	2026-12-12 05:59:14	2026-12-12 05:59:14
01a268d6-3e23-72d4-be6b-c872359bfe4b	01a254a8-d0f9-7397-98b6-06f30e8d4c1d	1	⏳ NĂM 2026, BẠN ĐÃ VỘI VÀNG BAO NHIÊU LẦN?\n\nVội ăn sáng cho kịp giờ làm.\nVội trả lời tin nhắn khi còn đang họp.\nVội về nhà, rồi lại vội ngủ để mai còn dậy sớm.\nVội đến mức có những ngày, mình chẳng nhớ nổi lần cuối ngồi yên ngắm một buổi hoàng hôn là khi nào.\n\nMột năm sắp khép lại. Có lẽ điều bạn cần không phải thêm một kế hoạch, mà là vài ngày được sống chậm thật sự:\n\n🌊 Thức dậy không cần báo thức, chỉ có tiếng sóng biển\n☕ Một ly cà phê sáng uống trọn vẹn, không nhìn điện thoại\n🌴 Một buổi chiều nằm dài bên hồ bơi, không phải đi đâu cả\n🌅 Một hoàng hôn Nam đảo để nói lời tạm biệt năm cũ thật nhẹ nhàng\n\nỞ Luxe, thời gian không được đo bằng lịch hẹn, mà bằng những khoảnh khắc bạn thật sự có mặt.\n\n💬 Năm 2026, khoảnh khắc nào khiến bạn muốn chậm lại nhất? Kể cho Luxe nghe dưới phần bình luận nhé. 💙\n\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	\N	manual	\N	01a22d11-2f34-7342-85c4-dd5602c20078	2026-12-12 06:00:00	2026-12-12 06:00:00
01a268d7-1435-7094-9301-26b58511fa68	01a254a8-d0f4-7273-9ba8-a0fd87957868	1	👉 VUỐT SANG PHẢI: MỘT NGÀY NGHỈ DƯỠNG TRỌN VẸN TẠI LUXE HOTEL\n\nMột ngày ở Luxe không cần lịch trình dày đặc. Chỉ cần đúng nhịp: sáng thong thả, trưa thư giãn, chiều ngắm hoàng hôn, tối thật ấm cúng.\n\nVuốt qua từng ảnh để xem một ngày "đúng chất nghỉ dưỡng" ở Nam đảo Phú Quốc trông như thế nào nhé. 🌊\n\n🌅 06:30 Đón bình minh bên biển\n☕ 08:00 Bữa sáng thong thả\n🏊 10:00 Thư giãn bên hồ bơi\n🏖 15:00 Dạo biển, tắm nắng chiều\n🌇 17:30 Ngắm hoàng hôn Nam đảo\n🍷 19:30 Bữa tối ấm cúng\n🌙 22:00 Ngủ ngon trong tiếng sóng\n\nBạn thích khung giờ nào nhất trong ngày? Comment để Luxe biết nhé! 💙\n\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	\N	manual	\N	01a22d11-2f34-7342-85c4-dd5602c20078	2026-12-12 06:00:55	2026-12-12 06:00:55
01a268d7-4e1e-73ff-a060-04f3dc6c2ea2	01a254a8-d0f7-73f4-b485-b5d688705a03	1	👉 VUỐT SANG PHẢI: MỘT NGÀY NGHỈ DƯỠNG TRỌN VẸN TẠI LUXE HOTEL\n\nMột ngày ở Luxe không cần lịch trình dày đặc. Chỉ cần đúng nhịp: sáng thong thả, trưa thư giãn, chiều ngắm hoàng hôn, tối thật ấm cúng.\n\nVuốt qua từng ảnh để xem một ngày "đúng chất nghỉ dưỡng" ở Nam đảo Phú Quốc trông như thế nào nhé. 🌊\n\n🌅 06:30 Đón bình minh bên biển\n☕ 08:00 Bữa sáng thong thả\n🏊 10:00 Thư giãn bên hồ bơi\n🏖 15:00 Dạo biển, tắm nắng chiều\n🌇 17:30 Ngắm hoàng hôn Nam đảo\n🍷 19:30 Bữa tối ấm cúng\n🌙 22:00 Ngủ ngon trong tiếng sóng\n\nBạn thích khung giờ nào nhất trong ngày? Comment để Luxe biết nhé! 💙\n\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	\N	manual	\N	01a22d11-2f34-7342-85c4-dd5602c20078	2026-12-12 06:01:10	2026-12-12 06:01:10
01a268d7-86bb-7097-963e-8e3bfb3ef322	01a254a8-d0f4-7273-9ba8-a0fd87957868	2	🌴 VÌ SAO THÁNG 12 LÀ LÚC NÊN RA PHÚ QUỐC NHẤT?\n\nNếu bạn còn phân vân chọn thời điểm cho chuyến đi biển, thì tháng 12 chính là câu trả lời. Đây là lý do:\n\n☀️ Mùa khô bắt đầu: Phú Quốc bước vào mùa khô, trời nắng nhiều, ít mưa, nên lịch trình ít bị gián đoạn\n🌊 Biển đẹp, nước trong: thời điểm lý tưởng để tắm biển, đi cáp treo Hòn Thơm hay khám phá các đảo nhỏ phía Nam\n🌡 Thời tiết dễ chịu: nắng ấm nhưng không gắt như những tháng hè, rất hợp để dạo biển và ngắm hoàng hôn\n🎄 Mùa lễ hội: Giáng sinh và đón năm mới bên biển là trải nghiệm khác hẳn so với ở thành phố\n✨ Khép lại một năm thật đẹp: còn gì tuyệt hơn tạm biệt năm cũ bằng một hoàng hôn Nam đảo\n\n💡 Mẹo nhỏ: tháng 12 cũng là mùa cao điểm du lịch của đảo, nên đặt phòng và vé máy bay sớm để có lựa chọn tốt hơn.\n\nỞ Nam đảo An Thới, Luxe Hotel luôn sẵn sàng là "chốn về" cho chuyến đi cuối năm của bạn. 💙\n\n💬 Bạn đã có kế hoạch cho chuyến đi cuối năm chưa? Tag người bạn muốn rủ ra Phú Quốc tháng này nhé!\n\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	\N	manual	\N	01a22d11-2f34-7342-85c4-dd5602c20078	2026-12-12 06:01:24	2026-12-12 06:01:24
01a268d8-c479-738a-be4b-1ec991b6d3b1	01a254a8-cc82-7291-ac3b-838b4f5bd735	2	🎄 NOEL CÒN 2 TUẦN: THƯƠNG HIỆU NHỎ LÀM GÌ ĐỂ KHÔNG LỌT THỎM GIỮA MÙA SALE?\n\nMùa lễ cuối năm, ai cũng giảm giá, ai cũng chạy quảng cáo. Ngân sách ít, đội ngũ mỏng, thương hiệu nhỏ rất dễ bị "chìm" giữa hàng trăm chương trình sale ồn ào.\n\nNhưng để khách nhớ đến bạn, không phải lúc nào cũng cần giảm giá sâu nhất. Bạn chỉ cần khác biệt và đủ tinh tế. 5 việc vẫn kịp làm trong 2 tuần tới:\n\n1️⃣ Khoác áo Noel cho fanpage: đổi ảnh bìa, ảnh đại diện theo mùa lễ nhưng vẫn giữ logo và màu thương hiệu để khách nhận ra bạn\n2️⃣ Chuỗi bài đếm ngược: mỗi ngày một nội dung nhỏ (mẹo, quà, câu chuyện) để khách có lý do quay lại trang\n3️⃣ Combo quà tặng thay vì chỉ giảm giá: đóng gói sản phẩm thành set quà, vừa tăng giá trị đơn hàng vừa giữ được giá bán\n4️⃣ Góc check-in Noel tại cửa hàng: khách chụp ảnh, chia sẻ, và bạn có thêm truyền thông miễn phí\n5️⃣ Thiệp cảm ơn khách hàng cũ: một lời chúc chân thành đôi khi còn giữ chân khách tốt hơn một mã giảm giá\n\nMùa sale không phải cuộc đua xem ai giảm nhiều nhất, mà là ai được khách nhớ đến lâu nhất. ✨\n\nBạn chọn ý tưởng số mấy? Comment bên dưới để First Post gợi ý cách triển khai phù hợp với ngân sách của bạn nhé! 👇\n\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	#FirstPost #MarketingAgency #Noel #MarketingNoel #DoanhNghiepNho	manual	\N	01a22d11-2f34-7342-85c4-dd5602c20078	2026-12-12 06:02:46	2026-12-12 06:02:46
\.


--
-- Data for Name: content_plan_images; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.content_plan_images (id, content_plan_id, content_plan_item_id, "position", disk, path, original_name, relative_path, mime_type, size, width, height, created_at, updated_at) FROM stdin;
01a26318-b9e6-7017-9691-6f32bc641af6	01a254a8-cc6f-71f9-8e66-10f5548b3f12	01a254a8-cc80-73d0-99da-2dd8dd641de6	1	s3	medias/content-plans/01a254a8-cc6f-71f9-8e66-10f5548b3f12/31ae8ad3-3ee2-4ccf-9154-c5387458c5ab.png	FP-P01_T3-08-12_20h.png	P01/FP-P01_T3-08-12_20h.png	image/png	513897	1200	1200	2026-12-11 03:14:54	2026-12-11 03:14:54
01a26318-bb84-73aa-9470-18f1092fe424	01a254a8-cc6f-71f9-8e66-10f5548b3f12	01a254a8-cc82-7291-ac3b-838b4f5bd735	1	s3	medias/content-plans/01a254a8-cc6f-71f9-8e66-10f5548b3f12/f13721f4-9cef-4d14-ad68-646d2f22c53a.png	FP-P02_T7-12-12_08h.png	P02/FP-P02_T7-12-12_08h.png	image/png	531289	1200	1200	2026-12-11 03:14:54	2026-12-11 03:14:54
01a26318-bc4b-7141-96f4-70a39339468b	01a254a8-cc6f-71f9-8e66-10f5548b3f12	01a254a8-cc84-72aa-9715-8b8799853c99	1	s3	medias/content-plans/01a254a8-cc6f-71f9-8e66-10f5548b3f12/605b7103-e2b0-43ad-9334-3f2be3c5b3a3.png	FP-P03_T3-15-12_20h.png	P03/FP-P03_T3-15-12_20h.png	image/png	514141	1200	1200	2026-12-11 03:14:55	2026-12-11 03:14:55
01a26318-bced-730e-9305-2ff6a9768bbd	01a254a8-cc6f-71f9-8e66-10f5548b3f12	01a254a8-cc86-7328-b5b7-dbb9f81c2fe0	1	s3	medias/content-plans/01a254a8-cc6f-71f9-8e66-10f5548b3f12/f7c438bb-8c35-435e-9ac9-d7c7827416ed.png	FP-P04_T7-19-12_08h.png	P04/FP-P04_T7-19-12_08h.png	image/png	467718	1200	1200	2026-12-11 03:14:55	2026-12-11 03:14:55
01a26318-bda1-7398-9a3e-84e78988cfdd	01a254a8-cc6f-71f9-8e66-10f5548b3f12	01a254a8-cc88-7209-9bf8-c180a3c3dc98	1	s3	medias/content-plans/01a254a8-cc6f-71f9-8e66-10f5548b3f12/69dadd0d-d70a-448a-8e5b-db3d69306085.png	FP-P05_T3-22-12_20h.png	P05/FP-P05_T3-22-12_20h.png	image/png	456988	1200	1200	2026-12-11 03:14:55	2026-12-11 03:14:55
01a26318-be3e-721c-8fc3-778bd6cc0c4d	01a254a8-cc6f-71f9-8e66-10f5548b3f12	01a254a8-cc89-7137-b95c-7f28a204d6df	1	s3	medias/content-plans/01a254a8-cc6f-71f9-8e66-10f5548b3f12/afd1d34a-a5c3-44bd-a40f-848533acd3c6.png	FP-P06_T7-26-12_08h.png	P06/FP-P06_T7-26-12_08h.png	image/png	469607	1200	1200	2026-12-11 03:14:55	2026-12-11 03:14:55
01a26318-bf01-705c-bb5b-09e3b35e92a7	01a254a8-cc6f-71f9-8e66-10f5548b3f12	01a254a8-cc8c-73ee-8a9f-7a7b9fce2393	1	s3	medias/content-plans/01a254a8-cc6f-71f9-8e66-10f5548b3f12/875ec68b-8469-4579-bd37-6e0485873970.png	FP-P07_T3-29-12_20h.png	P07/FP-P07_T3-29-12_20h.png	image/png	469754	1200	1200	2026-12-11 03:14:55	2026-12-11 03:14:55
01a26318-c0a5-705c-928d-239366493267	01a254a8-d0eb-7345-97aa-546da0d5a3e5	01a254a8-d0ee-71cb-8df6-e72b2d57dbe8	1	s3	medias/content-plans/01a254a8-d0eb-7345-97aa-546da0d5a3e5/6aad843f-302e-4130-b200-0011b0eb98a6.png	LX-P01_T4-09-12_19h.png	P01/LX-P01_T4-09-12_19h.png	image/png	2074669	1200	1200	2026-12-11 03:14:56	2026-12-11 03:14:56
01a26318-c284-73a4-9b20-1ad15e599ac0	01a254a8-d0eb-7345-97aa-546da0d5a3e5	01a254a8-d0ef-7257-81a1-0dca98ef8d13	1	s3	medias/content-plans/01a254a8-d0eb-7345-97aa-546da0d5a3e5/f5d88f86-71e6-4cbe-9dd3-bee697e10a45.png	LX-P02_CN-13-12_10h.png	P02/LX-P02_CN-13-12_10h.png	image/png	2233399	1200	1200	2026-12-11 03:14:56	2026-12-11 03:14:56
01a26318-c356-726e-aae9-428535205f55	01a254a8-d0eb-7345-97aa-546da0d5a3e5	01a254a8-d0f2-73d7-9c78-19facff56e9e	1	s3	medias/content-plans/01a254a8-d0eb-7345-97aa-546da0d5a3e5/e4e6ecc4-0fcd-450a-a9d4-c889c14b11e3.png	LX-P03_T4-16-12_19h.png	P03/LX-P03_T4-16-12_19h.png	image/png	953467	1200	1200	2026-12-11 03:14:56	2026-12-11 03:14:56
01a26318-c523-71b2-a8cc-ee28e70af017	01a254a8-d0eb-7345-97aa-546da0d5a3e5	01a254a8-d0f4-7273-9ba8-a0fd87957868	1	s3	medias/content-plans/01a254a8-d0eb-7345-97aa-546da0d5a3e5/63f8a539-125e-49c8-808d-a1ab06cb3f7e.png	LX-P04_CN-20-12_10h.png	P04/LX-P04_CN-20-12_10h.png	image/png	2262571	1200	1200	2026-12-11 03:14:57	2026-12-11 03:14:57
01a26318-c68c-73af-86f4-fb56168f16b3	01a254a8-d0eb-7345-97aa-546da0d5a3e5	01a254a8-d0f7-73f4-b485-b5d687f3c9cd	1	s3	medias/content-plans/01a254a8-d0eb-7345-97aa-546da0d5a3e5/5a706ebd-ca70-428f-8eeb-39fecbd32565.png	LX-P05_T4-23-12_19h.png	P05/LX-P05_T4-23-12_19h.png	image/png	1603185	1200	1200	2026-12-11 03:14:57	2026-12-11 03:14:57
01a26318-c73b-7333-af21-198cf84d227f	01a254a8-d0eb-7345-97aa-546da0d5a3e5	01a254a8-d0f7-73f4-b485-b5d688705a03	1	s3	medias/content-plans/01a254a8-d0eb-7345-97aa-546da0d5a3e5/3361b6bc-3921-45ef-b630-1b28623c6e95.png	LX-P06_CN-27-12_10h_slide-1.png	P06/LX-P06_CN-27-12_10h_slide-1.png	image/png	593867	1200	1200	2026-12-11 03:14:57	2026-12-11 03:14:57
01a26318-c88a-7370-b0d6-055924ca5f50	01a254a8-d0eb-7345-97aa-546da0d5a3e5	01a254a8-d0f7-73f4-b485-b5d688705a03	2	s3	medias/content-plans/01a254a8-d0eb-7345-97aa-546da0d5a3e5/4369ee9c-eb72-41a5-b9c7-8c42280c2b26.png	LX-P06_CN-27-12_10h_slide-2.png	P06/LX-P06_CN-27-12_10h_slide-2.png	image/png	1366922	1200	1200	2026-12-11 03:14:58	2026-12-11 03:14:58
01a26318-c9d7-7338-896e-e88f5b8ef146	01a254a8-d0eb-7345-97aa-546da0d5a3e5	01a254a8-d0f7-73f4-b485-b5d688705a03	3	s3	medias/content-plans/01a254a8-d0eb-7345-97aa-546da0d5a3e5/48548ac3-8715-418a-8e74-e51ad73ace36.png	LX-P06_CN-27-12_10h_slide-3.png	P06/LX-P06_CN-27-12_10h_slide-3.png	image/png	1525316	1200	1200	2026-12-11 03:14:58	2026-12-11 03:14:58
01a26318-cb37-714b-825a-626e7bf0a6b5	01a254a8-d0eb-7345-97aa-546da0d5a3e5	01a254a8-d0f7-73f4-b485-b5d688705a03	4	s3	medias/content-plans/01a254a8-d0eb-7345-97aa-546da0d5a3e5/9e7b5adf-abed-4988-92a7-e20c92b3751b.png	LX-P06_CN-27-12_10h_slide-4.png	P06/LX-P06_CN-27-12_10h_slide-4.png	image/png	1761428	1200	1200	2026-12-11 03:14:58	2026-12-11 03:14:58
01a26318-cc7e-7198-8a50-cc639e793ba5	01a254a8-d0eb-7345-97aa-546da0d5a3e5	01a254a8-d0f7-73f4-b485-b5d688705a03	5	s3	medias/content-plans/01a254a8-d0eb-7345-97aa-546da0d5a3e5/f652b0e3-df49-4384-87f6-f841ccb2637b.png	LX-P06_CN-27-12_10h_slide-5.png	P06/LX-P06_CN-27-12_10h_slide-5.png	image/png	1486021	1200	1200	2026-12-11 03:14:59	2026-12-11 03:14:59
01a26318-ce05-709e-bb5b-964b9a5078c3	01a254a8-d0eb-7345-97aa-546da0d5a3e5	01a254a8-d0f7-73f4-b485-b5d688705a03	6	s3	medias/content-plans/01a254a8-d0eb-7345-97aa-546da0d5a3e5/16038760-f7bc-4d0d-affb-934b5b14054f.png	LX-P06_CN-27-12_10h_slide-6.png	P06/LX-P06_CN-27-12_10h_slide-6.png	image/png	1604355	1200	1200	2026-12-11 03:14:59	2026-12-11 03:14:59
01a26318-cf4f-71d5-b875-5f85ea0c4b4c	01a254a8-d0eb-7345-97aa-546da0d5a3e5	01a254a8-d0f9-7397-98b6-06f30e8d4c1d	1	s3	medias/content-plans/01a254a8-d0eb-7345-97aa-546da0d5a3e5/d8c5b296-ac36-4227-b00d-1996ea4ddf85.png	LX-P07_T4-30-12_19h.png	P07/LX-P07_T4-30-12_19h.png	image/png	1366197	1200	1200	2026-12-11 03:15:00	2026-12-11 03:15:00
01a268aa-1259-71bf-8246-4cf0b2629dd6	01a254a8-cc8d-708c-baca-d3eb728e5fd0	01a254a8-cc8f-717c-a8eb-13a26568ad67	1	s3	medias/content-plans/01a254a8-cc8d-708c-baca-d3eb728e5fd0/2f15a8f3-9384-42c8-8b84-2ae90073e32e.png	c89d6c54-5985-453b-be3f-295c57e18a78.png	\N	image/png	2668584	1254	1254	2026-12-12 05:11:46	2026-12-12 05:11:46
\.


--
-- Data for Name: content_plan_items; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.content_plan_items (id, content_plan_id, content_plan_week_id, "position", code, publish_at, pillar, status, angle, hook, image_text, caption_points, cta, why_now, notes, post_url, boss_approved, boss_feedback, caption, hashtags, media, post_group_id, created_at, updated_at, scheduled_by, publish_attempts, next_attempt_at, publishing_at, published_at, publish_error, post_id, keep_off_calendar) FROM stdin;
01a254a8-cc91-72a1-a3fe-238c7f890fa4	01a254a8-cc8d-708c-baca-d3eb728e5fd0	01a254a8-cc90-72ee-a5d2-61b603a137f6	1	P09	2027-01-05 13:00:00	C1	planned	Branding · Logo không phải là thương hiệu	Đổi logo mới có giúp thương hiệu mạnh hơn?	Logo là phần nhìn thấy / Thương hiệu là: định vị · thông điệp · nhận diện · trải nghiệm khách hàng	Phân biệt logo, hệ thống nhận diện và thương hiệu; khi nào nên làm mới nhận diện	Thương hiệu của bạn mạnh nhất ở yếu tố nào?	Doanh nghiệp tính chuyện làm mới thương hiệu cho năm 2027	\N	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:58	2026-12-08 07:57:58	\N	0	\N	\N	\N	\N	\N	f
01a254a8-cc92-706b-b3b6-29a635b85872	01a254a8-cc8d-708c-baca-d3eb728e5fd0	01a254a8-cc90-72ee-a5d2-61b603a137f6	2	P10	2027-01-09 01:00:00	C3	planned	Đếm ngược Tết: còn 28 ngày	Còn 28 ngày nữa là Tết Đinh Mùi. Kế hoạch marketing mùa Tết của bạn đến đâu rồi?	Còn 28 ngày đến Tết Đinh Mùi · Lịch 4 tuần cuối	Lộ trình tham khảo 4 tuần cuối: chốt thông điệp và ấn phẩm · lên lịch nội dung · chuẩn bị ưu đãi · thông báo lịch nghỉ	Inbox xây dựng kế hoạch mùa Tết	09/01/2027 cách mùng 1 Tết (06/02/2027) đúng 28 ngày	Lộ trình chung; chỉnh theo ngành của người xem	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:58	2026-12-08 07:57:58	\N	0	\N	\N	\N	\N	\N	f
01a254a8-cca9-73f1-a8fc-77c8e29b081f	01a254a8-cc9d-7344-83a8-31b67dda9f8d	01a254a8-cca8-7397-b45a-717a5392aa44	6	P23	2027-02-23 13:00:00	C2	planned	Gặp gỡ đội ngũ First Post	Những người đứng sau First Post	GẶP GỠ ĐỘI NGŨ · Branding · Digital · PR · Event	Giới thiệu từng vị trí hoặc mảng phụ trách, một câu về cách làm việc	Comment chào đội ngũ	Kênh sang tháng thứ ba, khách cần thấy con người phía sau thương hiệu	Xin phép từng thành viên trước khi đăng ảnh và tên	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:58	2026-12-08 07:57:58	\N	0	\N	\N	\N	\N	\N	f
01a254a8-cc94-7197-9641-52ecbc476adc	01a254a8-cc8d-708c-baca-d3eb728e5fd0	01a254a8-cc94-7197-9641-52ecbbd19ac9	3	P11	2027-01-12 13:00:00	C3	planned	Tất niên · 5 concept dễ làm cho doanh nghiệp nhỏ	Tất niên không cần hoành tráng: 5 concept dễ làm mà vẫn có dấu ấn	5 CONCEPT TẤT NIÊN · gọn · dễ làm · có dấu ấn	5 concept ngắn kèm gợi ý hạng mục: bữa tiệc ấm cúng · tổng kết bằng video · gala nhỏ · trải nghiệm ngoài trời · tất niên kết hợp tri ân khách hàng	Bạn thích concept nào? Comment số thứ tự	Còn hơn 3 tuần đến Tết, nhiều doanh nghiệp vẫn đang chọn concept	Ý tưởng chung, không nêu tên khách; liên kết với bài YEP trọn gói (P03)	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:58	2026-12-08 07:57:58	\N	0	\N	\N	\N	\N	\N	f
01a254a8-cc95-7185-8d61-b07d3f47a5d5	01a254a8-cc8d-708c-baca-d3eb728e5fd0	01a254a8-cc94-7197-9641-52ecbbd19ac9	4	P12	2027-01-16 01:00:00	C1	planned	Data · Like nhiều chưa chắc bán được: chỉ số nào cần theo dõi?	Bài đăng nhiều like, sao tin nhắn vẫn ít?	Chỉ số bề nổi: lượt thích · lượt theo dõi / Chỉ số nên theo dõi: tin nhắn · khách tiềm năng · chi phí trên mỗi khách tiềm năng · tỷ lệ chuyển đổi	Phân biệt chỉ số bề nổi và chỉ số gắn với mục tiêu kinh doanh; gợi ý dùng link UTM để biết khách đến từ kênh nào	Doanh nghiệp bạn đang theo dõi chỉ số nào mỗi tuần?	Đầu năm doanh nghiệp thiết lập lại cách đo hiệu quả	Giải thích khái niệm, không đưa số liệu chuẩn	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:58	2026-12-08 07:57:58	\N	0	\N	\N	\N	\N	\N	f
01a254a8-cc97-7388-9888-7dda67ed1a87	01a254a8-cc8d-708c-baca-d3eb728e5fd0	01a254a8-cc96-70e3-978b-309c7ae2f939	5	P13	2027-01-19 13:00:00	C1	planned	Xây quảng cáo hay xây nội dung trước?	Chạy quảng cáo trước hay xây nội dung trước? Tùy giai đoạn của thương hiệu	QUẢNG CÁO ↔ NỘI DUNG · Ưu tiên cái nào trước?	3 giai đoạn: thương hiệu mới (nội dung & nhận diện trước) · đã có nền tảng (thêm quảng cáo) · tăng trưởng (tối ưu cả hai)	Thương hiệu của bạn đang ở giai đoạn nào?	Đầu năm doanh nghiệp phân bổ ngân sách	\N	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:58	2026-12-08 07:57:58	\N	0	\N	\N	\N	\N	\N	f
01a254a8-cc98-73dd-bf18-521896b7d493	01a254a8-cc8d-708c-baca-d3eb728e5fd0	01a254a8-cc96-70e3-978b-309c7ae2f939	6	P14	2027-01-23 01:00:00	C1	planned	In-house hay thuê agency	In-house hay agency: doanh nghiệp chọn sao cho đúng?	In-house? Agency? Kết hợp? → Tùy bài toán của bạn	3 mô hình in-house / agency / kết hợp; 3 yếu tố cân nhắc: năng lực hiện tại, nhu cầu thực tế, mục tiêu dài hạn	Inbox để được đánh giá hoạt động marketing của doanh nghiệp	Cuối năm doanh nghiệp cân nhắc kế hoạch 2027; insight trung thực tạo thiện cảm cho kênh mới	Giữ giọng trung lập, không chê mô hình nào	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:58	2026-12-08 07:57:58	\N	0	\N	\N	\N	\N	\N	f
01a254a8-cc9f-71fe-a839-0771cf417c9f	01a254a8-cc9d-7344-83a8-31b67dda9f8d	01a254a8-cc9e-700a-bfd7-9387d27660cc	0	P17	2027-02-02 13:00:00	C2	planned	Nhìn lại những bước đầu tiên của First Post + lịch nghỉ Tết	Những bước đầu tiên của First Post, và lịch nghỉ Tết	NHÌN LẠI · Những bài đầu tiên · Lịch nghỉ Tết	Cảm ơn người theo dõi từ cuối tháng 11/2026, nhìn lại các chủ đề đã chia sẻ (Noel, branding, quảng cáo, tất niên); thông báo lịch nghỉ Tết	Chúc bạn một cái Tết đủ đầy · Inbox nếu cần hỗ trợ trước Tết	Còn 4 ngày đến Tết; thông báo lịch làm việc để khách không chờ phản hồi	Chủ kênh xác nhận ngày nghỉ và ngày làm việc lại	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:58	2026-12-08 07:57:58	\N	0	\N	\N	\N	\N	\N	f
01a254a8-cca0-7173-991e-4b6670afbfac	01a254a8-cc9d-7344-83a8-31b67dda9f8d	01a254a8-cc9e-700a-bfd7-9387d27660cc	1	P18	2027-02-06 01:00:00	C3	planned	Chúc mừng năm mới Đinh Mùi (mùng 1)	Chúc mừng năm mới Đinh Mùi 2027!	XUÂN ĐINH MÙI 2027 · Từ bài đăng đầu tiên đến những thành công tiếp theo	Lời chúc đầu năm gắn với thông điệp “từ bài đăng đầu tiên”	Chúc bạn và đội ngũ một năm mới thuận lợi · Comment lời chúc	Đúng mùng 1 Tết (06/02/2027)	Ảnh thiết kế riêng, đăng buổi sáng; trả lời comment chúc Tết	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:58	2026-12-08 07:57:58	\N	0	\N	\N	\N	\N	\N	f
01a254a8-cca2-720a-8bf5-a41f9e598b06	01a254a8-cc9d-7344-83a8-31b67dda9f8d	01a254a8-cca2-720a-8bf5-a41f9d6939ea	2	P19	2027-02-09 13:00:00	C5	planned	First Post mở cửa trở lại: tư vấn kế hoạch quý 1	Đầu năm, kế hoạch marketing quý 1 của bạn đã rõ chưa?	TƯ VẤN 30 PHÚT · Kế hoạch marketing quý 1/2027	Thông báo mở lại làm việc; ai phù hợp, nội dung buổi tư vấn, đặt lịch	Inbox để đặt lịch	Mùng 4 Tết (09/02), thời điểm doanh nghiệp lên kế hoạch cho cả năm	Chủ kênh xác nhận ngày làm việc lại và hình thức tư vấn	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:58	2026-12-08 07:57:58	\N	0	\N	\N	\N	\N	\N	f
01a254a8-cca3-7172-9ee1-707738ac89f9	01a254a8-cc9d-7344-83a8-31b67dda9f8d	01a254a8-cca2-720a-8bf5-a41f9d6939ea	3	P20	2027-02-13 01:00:00	C3	planned	Valentine · 3 ý tưởng cho thương hiệu nhỏ	Valentine 14/02 trùng mùng 9 Tết: làm gì để không bị “chìm” giữa mùa Tết?	VALENTINE x TẾT · 3 ý tưởng gọn	3 ý tưởng: lời chúc riêng cho khách thân thiết · combo hoặc quà tặng nhỏ · nội dung “gửi người thương” dễ chia sẻ	Bạn chọn ý tưởng nào?	Valentine 14/02/2027 là Chủ nhật, mùng 9 Tết	Ý tưởng chung, không nêu tên thương hiệu khác	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:58	2026-12-08 07:57:58	\N	0	\N	\N	\N	\N	\N	f
01a254a8-cca6-7240-a016-d9ceaebc595a	01a254a8-cc9d-7344-83a8-31b67dda9f8d	01a254a8-cca5-722c-9369-d4c41bceaf3d	4	P21	2027-02-16 13:00:00	C1	planned	Mở hàng đầu năm: thương hiệu nhỏ cần gì ngoài may mắn?	Sau vía Thần Tài: mở hàng xong, khách có nhớ đến bạn?	MỞ HÀNG ĐẦU NĂM · May mắn + Nhận diện + Trải nghiệm + Chăm sóc sau bán	Ba yếu tố giữ khách sau ngày mở hàng; nối với bài logo và brand guideline	Bạn mở hàng năm nay thế nào?	16/02/2027 là mùng 11 Tết, ngay sau vía Thần Tài (mùng 10, 15/02)	Giữ giọng nhẹ nhàng, không cam kết doanh số	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:58	2026-12-08 07:57:58	\N	0	\N	\N	\N	\N	\N	f
01a254a8-cca7-710f-8ea2-04d0e9388b28	01a254a8-cc9d-7344-83a8-31b67dda9f8d	01a254a8-cca5-722c-9369-d4c41bceaf3d	5	P22	2027-02-20 01:00:00	C3	planned	Rằm tháng Giêng · Poll: việc nào đang chờ bạn trong quý 1?	Rằm tháng Giêng: Tết đã khép lại, việc nào đang chờ bạn?	RẰM THÁNG GIÊNG · A. Kế hoạch nội dung · B. Quảng cáo · C. Làm mới thương hiệu · D. Sự kiện quý 1	Lời chúc Rằm + poll để chọn chủ đề cho tháng 3	Comment A / B / C / D	Rằm tháng Giêng 20/02/2027, kết thúc mùa Tết	Dùng kết quả poll để chọn chủ đề tháng 3	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:58	2026-12-08 07:57:58	\N	0	\N	\N	\N	\N	\N	f
01a254a8-cc9a-7309-9f18-f2e38b3f5d91	01a254a8-cc8d-708c-baca-d3eb728e5fd0	\N	7	P15	2027-01-26 13:00:00	C3	planned	Branding x Tết · Giữ bản sắc thương hiệu giữa mùa Tết	Mùa Tết thương hiệu nào cũng đỏ vàng, làm sao để khách vẫn nhận ra bạn?	GIỮ: logo · màu chủ đạo · giọng điệu / THÊM: họa tiết · thông điệp & hình ảnh Tết	Cách đưa yếu tố Tết vào ấn phẩm mà vẫn giữ nhận diện; nối với bài Noel P04	Thương hiệu của bạn đã có bộ hình ảnh Tết chưa?	Còn 11 ngày đến Tết, các thương hiệu đang đăng ấn phẩm Tết	Không nhắc hay chê thương hiệu khác	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:58	2026-12-08 07:57:58	\N	0	\N	\N	\N	\N	\N	f
01a254a8-cca9-73f1-a8fc-77c8e3577439	01a254a8-cc9d-7344-83a8-31b67dda9f8d	01a254a8-cca8-7397-b45a-717a5392aa44	7	P24	2027-02-27 01:00:00	C5	planned	Tư vấn 30 phút: kế hoạch quý 2	Quý 2 sắp đến: kế hoạch marketing của bạn đã sẵn sàng?	TƯ VẤN 30 PHÚT · Kế hoạch marketing quý 2	Ai phù hợp, nội dung buổi tư vấn, đặt lịch trong tháng 3	Inbox để đặt lịch	Cuối tháng 2, trước quý 2	Chủ kênh xác nhận hình thức và số suất	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:58	2026-12-08 07:57:58	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d0f9-7397-98b6-06f30e8d4c1d	01a254a8-d0eb-7345-97aa-546da0d5a3e5	01a254a8-d0f8-729d-88a8-165a87e7d060	6	P07	2026-12-30 12:00:00	C2	planned	Sau một năm vội vàng	Năm 2026 bạn đã vội vàng bao nhiêu lần?	After a year of rushing, your escape awaits	Bài cảm xúc: tự thưởng một kỳ nghỉ chậm cho năm mới	Bình luận một điều bạn muốn làm chậm lại năm 2027	Tuần cuối năm, tâm lý tổng kết	Lời chúc năm mới 2027 gộp vào cuối bài (01/01 không có khung đăng)	\N	f	\N	⏳ NĂM 2026, BẠN ĐÃ VỘI VÀNG BAO NHIÊU LẦN?\n\nVội ăn sáng cho kịp giờ làm.\nVội trả lời tin nhắn khi còn đang họp.\nVội về nhà, rồi lại vội ngủ để mai còn dậy sớm.\nVội đến mức có những ngày, mình chẳng nhớ nổi lần cuối ngồi yên ngắm một buổi hoàng hôn là khi nào.\n\nMột năm sắp khép lại. Có lẽ điều bạn cần không phải thêm một kế hoạch, mà là vài ngày được sống chậm thật sự:\n\n🌊 Thức dậy không cần báo thức, chỉ có tiếng sóng biển\n☕ Một ly cà phê sáng uống trọn vẹn, không nhìn điện thoại\n🌴 Một buổi chiều nằm dài bên hồ bơi, không phải đi đâu cả\n🌅 Một hoàng hôn Nam đảo để nói lời tạm biệt năm cũ thật nhẹ nhàng\n\nỞ Luxe, thời gian không được đo bằng lịch hẹn, mà bằng những khoảnh khắc bạn thật sự có mặt.\n\n💬 Năm 2026, khoảnh khắc nào khiến bạn muốn chậm lại nhất? Kể cho Luxe nghe dưới phần bình luận nhé. 💙\n\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	\N	\N	\N	2026-12-08 07:57:59	2026-12-12 06:00:00	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d0fc-73b7-b179-2705ee5a7129	01a254a8-d0fa-7109-bfc8-af2d55f9c149	01a254a8-d0fb-723a-8b99-e9decfb8ba21	0	P08	2027-01-03 03:00:00	C2	planned	POV: 2 ngày ‘sạc pin’ bên biển (Reels)	POV: Bạn cho mình 2 ngày ở biển sau một năm chạy deadline	POV: chữa lành ở Nam đảo	Reels ngắn: tiếng sóng, ban công, hồ bơi, hoàng hôn; caption nhẹ nhàng	Bạn cần bao nhiêu ngày để ‘sạc pin’?	Cuối năm, nhu cầu nghỉ ngơi cao	Quay cảnh thật tại khách sạn, nhạc có bản quyền trong thư viện Meta	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:59	2026-12-08 07:57:59	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d0fd-70e6-9395-e69f13ce4c6e	01a254a8-d0fa-7109-bfc8-af2d55f9c149	01a254a8-d0fd-70e6-9395-e69f13602420	1	P09	2027-01-06 12:00:00	C3	planned	5 trải nghiệm quanh Luxe ở Nam đảo	Ở Luxe, chỉ cần vài phút là tới 5 trải nghiệm này	Cáp treo Hòn Thơm · Thị trấn Hoàng Hôn · Bãi Kem · Bãi Sao · Lặn ngắm san hô	Giới thiệu ngắn từng điểm, thời điểm đẹp nhất để đi	Lưu lại để dùng khi tới Phú Quốc	Nội dung cẩm nang dễ lưu, dễ chia sẻ	Xác nhận khoảng cách, giờ mở cửa; không dùng logo/hình ảnh của đơn vị khác khi chưa được phép	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:59	2026-12-08 07:57:59	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d0fe-71bc-83b9-f4a7c499343f	01a254a8-d0fa-7109-bfc8-af2d55f9c149	01a254a8-d0fd-70e6-9395-e69f13602420	2	P10	2027-01-10 03:00:00	C5	planned	Đặt sớm phòng Tết	Tết Đinh Mùi bên biển: đặt sớm để chọn được phòng ưng ý	ĐẶT SỚM TẾT · Ưu đãi early bird	Thời gian đặt sớm, quyền lợi, chính sách hủy/đổi	Inbox nhận báo giá phòng Tết	Còn gần 4 tuần đến Tết (06/02/2027)	Duyệt giá Tết & chính sách hủy	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:59	2026-12-08 07:57:59	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d100-7051-8a8f-388583552016	01a254a8-d0fa-7109-bfc8-af2d55f9c149	01a254a8-d0ff-712f-97bc-9386bb6a6b44	3	P11	2027-01-13 12:00:00	C1	planned	Bữa sáng nhìn ra biển	Một bữa sáng ngon bắt đầu bằng tiếng sóng	Breakfast with a view	Thực đơn sáng, món đặc sản địa phương, không gian ăn sáng	Bạn là team phở hay team bánh mì buổi sáng?	Ẩm thực là yếu tố khách hay hỏi	Chụp món thật, xác nhận thực đơn	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:59	2026-12-08 07:57:59	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d101-7317-8ef6-13e430b99291	01a254a8-d0fa-7109-bfc8-af2d55f9c149	01a254a8-d0ff-712f-97bc-9386bb6a6b44	4	P12	2027-01-17 03:00:00	C1	planned	Giới thiệu hạng phòng	Mỗi hạng phòng, một cách tận hưởng biển	Tên hạng phòng · Diện tích · View · Phù hợp cho ai	Carousel các hạng phòng; phòng nào cho cặp đôi, gia đình, nhóm bạn	Inbox để được tư vấn chọn phòng	Khách bắt đầu tìm phòng cho Tết	Dùng đúng tên, diện tích, view thật của từng hạng phòng	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:59	2026-12-08 07:57:59	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d102-70c6-b0df-a6bb2d468b1d	01a254a8-d0fa-7109-bfc8-af2d55f9c149	01a254a8-d102-70c6-b0df-a6bb2cd937f9	5	P13	2027-01-20 12:00:00	C3	planned	3 nỗi lo của bố mẹ khi đi biển cùng con	Đi biển với con nhỏ, bố mẹ thường lo 3 điều này	Nắng gắt · Con buồn chán · Bố mẹ không được nghỉ	Mẹo xử lý từng nỗi lo + cách Luxe hỗ trợ (nếu có)	Lưu lại & gửi cho người cùng đi	Tết là mùa du lịch gia đình	Chỉ nêu dịch vụ trẻ em mà khách sạn thực sự có	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:59	2026-12-08 07:57:59	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d103-7286-bf6e-83178d49b831	01a254a8-d0fa-7109-bfc8-af2d55f9c149	01a254a8-d102-70c6-b0df-a6bb2cd937f9	6	P14	2027-01-24 03:00:00	C5	planned	Combo Tết sum vầy	Combo Tết sum vầy: nghỉ dưỡng trọn gói cho cả nhà	COMBO TẾT · Phòng + Ăn sáng + Quà Tết	Quyền lợi combo, thời gian áp dụng, điều kiện	Inbox nhận báo giá combo	Đợt chốt booking Tết	Duyệt nội dung combo & giá	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:59	2026-12-08 07:57:59	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d105-70d6-9bfa-034685bf1438	01a254a8-d0fa-7109-bfc8-af2d55f9c149	01a254a8-d104-71ee-a672-e0bbe1fa06c7	7	P15	2027-01-27 12:00:00	C3	planned	Checklist đi Phú Quốc dịp Tết	Đi Phú Quốc dịp Tết, nhớ chuẩn bị 6 điều này	Vé máy bay · Phòng · Kem chống nắng · Đặt bàn sớm · Tiền lẻ lì xì · Lịch trình	Checklist thực tế cho chuyến đi cao điểm	Lưu lại kẻo quên	Còn ~10 ngày đến Tết	\N	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:59	2026-12-08 07:57:59	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d105-70d6-9bfa-03468645832b	01a254a8-d0fa-7109-bfc8-af2d55f9c149	01a254a8-d104-71ee-a672-e0bbe1fa06c7	8	P16	2027-01-31 03:00:00	C2	planned	Hậu trường: Luxe trang hoàng đón Tết	Hậu trường: đội ngũ Luxe chuẩn bị đón Tết thế nào?	Behind the scenes · Đón Tết cùng Luxe	Ảnh/video đội ngũ trang trí, chuẩn bị; nhấn mạnh sự chu đáo	Gửi lời chúc đến đội ngũ trực Tết	Tạo sự gần gũi, con người	Xin phép nhân viên trước khi đăng hình	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:59	2026-12-08 07:57:59	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d108-704c-b078-8287355f0204	01a254a8-d106-705d-804a-9c616607d71b	01a254a8-d107-7061-8e40-d202b355feb7	0	P17	2027-02-03 12:00:00	C2	planned	Tết này về đâu?	Tết là để ở bên nhau, ở đâu cũng được, miễn là cùng nhau	Tết bên biển · Sum vầy	Bài cảm xúc về Tết sum họp, nghỉ ngơi sau một năm	Tag người bạn muốn đón Tết cùng	Tuần Tết	\N	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:59	2026-12-08 07:57:59	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d108-704c-b078-828735ddd937	01a254a8-d106-705d-804a-9c616607d71b	01a254a8-d107-7061-8e40-d202b355feb7	1	P18	2027-02-07 03:00:00	C2	planned	Chúc mừng năm mới Đinh Mùi	Luxe Hotel chúc bạn năm mới Đinh Mùi an khang, vạn sự như ý	Chúc Mừng Năm Mới · Xuân Đinh Mùi 2027	Lời chúc Tết ngắn	Gửi lời chúc đầu năm	Mùng 2 Tết (07/02/2027); mùng 1 (thứ 7) không có khung đăng	\N	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:59	2026-12-08 07:57:59	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d10a-72e0-85ba-bc9efa7e8968	01a254a8-d106-705d-804a-9c616607d71b	01a254a8-d10a-72e0-85ba-bc9ef9fa1a23	2	P19	2027-02-10 12:00:00	C5	planned	Valentine bên biển	Valentine năm nay, tặng nhau một kỳ nghỉ thay vì một món quà	VALENTINE · Gói nghỉ dưỡng cho cặp đôi	Quyền lợi gói (trang trí phòng, bữa tối…), thời gian áp dụng	Inbox đặt gói Valentine	4 ngày trước Valentine (14/02)	Duyệt quyền lợi & giá	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:59	2026-12-08 07:57:59	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d10b-7217-ab1c-b2c28fd60e84	01a254a8-d106-705d-804a-9c616607d71b	01a254a8-d10a-72e0-85ba-bc9ef9fa1a23	3	P20	2027-02-14 03:00:00	C2	planned	Hạnh phúc từ những điều nhỏ	Điều khiến bạn hạnh phúc có lẽ chỉ là một hoàng hôn cùng người thương	Happy Valentine's Day	Bài cảm xúc ngắn, ảnh cặp đôi ngắm hoàng hôn	Tag người bạn muốn cùng ngắm hoàng hôn	Đúng ngày Valentine	Ảnh người mẫu phải có sự đồng ý	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:59	2026-12-08 07:57:59	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d10c-72a1-9999-216c0a3deceb	01a254a8-d106-705d-804a-9c616607d71b	01a254a8-d10c-72a1-9999-216c09b097c2	4	P21	2027-02-17 12:00:00	C3	planned	Rằm tháng Giêng bên biển	Rằm tháng Giêng: ngắm trăng tròn trên biển Nam đảo	Rằm tháng Giêng · Trăng biển	Ý nghĩa Rằm tháng Giêng; gợi ý ngắm trăng, cầu an đầu năm	Chia sẻ điều ước đầu năm của bạn	3 ngày trước Rằm tháng Giêng (20/02/2027)	\N	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:59	2026-12-08 07:57:59	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d10d-70c0-939d-ca339130b47d	01a254a8-d106-705d-804a-9c616607d71b	01a254a8-d10c-72a1-9999-216c09b097c2	5	P22	2027-02-21 03:00:00	C1	planned	Khách hàng nói gì	Những khách đầu tiên nói gì về Luxe Hotel?	Trích đánh giá thật của khách	Tổng hợp 2–3 đánh giá thật sau mùa Tết	Bạn đã ở Luxe? Để lại đánh giá cho trang nhé	Sau Tết có review của khách lưu trú	Chỉ dùng đánh giá thật, xin phép trước khi nêu tên	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:59	2026-12-08 07:57:59	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d10f-717b-a78b-b2e9bf5d6ece	01a254a8-d106-705d-804a-9c616607d71b	01a254a8-d10e-707a-abf2-cb010f45fab3	6	P23	2027-02-24 12:00:00	C5	planned	Ưu đãi sau Tết / giữa tuần	Hết Tết rồi, đi biển thôi: kỳ nghỉ giữa tuần nhẹ nhàng hơn bạn nghĩ	ƯU ĐÃI GIỮA TUẦN · Sau Tết	Ưu đãi lưu trú ngày thường; lợi ích đi sau cao điểm	Inbox nhận ưu đãi	Sau Tết là thấp điểm ngắn, cần kích cầu	Duyệt ưu đãi	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:59	2026-12-08 07:57:59	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d10f-717b-a78b-b2e9bf7d316a	01a254a8-d106-705d-804a-9c616607d71b	01a254a8-d10e-707a-abf2-cb010f45fab3	7	P24	2027-02-28 03:00:00	C4	planned	Poll: Team hồ bơi hay team biển?	Hồ bơi xanh mát hay bãi biển êm đềm: bạn chọn bên nào?	Hồ bơi 💙 hay Biển 🌊? Thả cảm xúc để bình chọn	Hai ảnh đối lập; mời bình chọn bằng cảm xúc/bình luận	Thả 💙 nếu chọn hồ bơi, 😍 nếu chọn biển	Bài nhẹ tăng tương tác giữa chuỗi giới thiệu	Dùng ảnh hồ bơi/biển thật của khách sạn	\N	f	\N	\N	\N	\N	\N	2026-12-08 07:57:59	2026-12-08 07:57:59	\N	0	\N	\N	\N	\N	\N	f
01a254ee-de6d-7234-82a0-23aae5aea691	01a254ee-2100-721b-81e7-9f1a132c713e	01a254ee-de6a-7067-b9b7-99d531413ad0	1	P01	2027-03-02 13:00:00	C1	ai_draft	Kiểm tra giữa quý 1: đo bằng chỉ số nào, kênh nào đang tạo cuộc trò chuyện thật	Giữa quý 1, bạn đang đo kế hoạch marketing bằng gì?	Giữa quý 1: đo đúng việc, đúng lúc	Nhiều doanh nghiệp đến giữa quý vẫn chỉ nhìn lượt tiếp cận và lượt thích, nên khó biết kế hoạch đang đi đúng hướng hay không. Thử đặt ba câu hỏi: mục tiêu quý này có con số cụ thể chưa, kênh nào đã mang về khách thật hoặc cuộc hội thoại, và đầu việc nào đang trễ so với lịch. Trả lời được ba câu này, bạn đã có đủ cơ sở để điều chỉnh trong 4 tuần còn lại.	Comment ba đầu việc quý 1 của bạn đang trễ nhất, đội First Post sẽ gợi ý hướng xử lý	Đầu tháng 3 là lúc quý 1 đã đi được gần một phần ba, đủ dữ liệu để rà soát mà vẫn kịp điều chỉnh trước khi chốt kế hoạch Q2.	Tránh nêu con số hiệu quả cụ thể nếu không có dữ liệu thật của khách hàng.	\N	f	\N	\N	\N	\N	\N	2026-12-08 09:14:30	2026-12-08 09:14:30	\N	0	\N	\N	\N	\N	\N	f
01a254a8-cc80-73d0-99da-2dd8dd641de6	01a254a8-cc6f-71f9-8e66-10f5548b3f12	01a254a8-cc78-72d5-980b-042135d93261	0	P01	2026-12-08 13:00:00	C2	approved	Giới thiệu First Post	First Post là ai và đồng hành cùng bạn ở đâu?	4 mảng · 1 đầu mối: Branding & Strategy · Digital · PR · Event	Vấn đề thường nằm ở thiếu chiến lược xuyên suốt; giới thiệu 4 mảng đồng hành (dùng caption mẫu ở tab Content mẫu)	Inbox First Post để nhận hồ sơ năng lực	Bài content đầu tiên của kênh mới, đăng sau khi cập nhật ảnh bìa và ảnh đại diện ngày 29/11	Chuẩn bị sẵn hồ sơ năng lực để gửi khi có inbox; chỉ nêu dịch vụ có thật	\N	t	\N	\N	\N	\N	\N	2026-12-08 07:57:58	2026-12-12 05:10:02	\N	0	\N	\N	\N	\N	01a268a8-7cee-73a8-9419-52c2ef2ca886	f
01a254ee-de6f-73d6-8f67-bcb5403c89db	01a254ee-2100-721b-81e7-9f1a132c713e	01a254ee-de6a-7067-b9b7-99d531413ad0	2	P02	2027-03-06 01:00:00	C3	ai_draft	8/3 và cách thương hiệu nói chuyện với khách nữ mà không sáo rỗng	8/3 sắp đến: thương hiệu nói gì với khách nữ mà không sáo rỗng?	8/3: tử tế hơn là ồn ào	Mỗi năm đến 8/3, feed nhiều thương hiệu đầy hoa hồng và lời chúc giống nhau, khách lướt qua mà không nhớ tên ai. Điều khách nhớ thường là thương hiệu hiểu họ đang cần gì trong đời sống thật: một món quà có ý nghĩa, một nội dung hữu ích, hay một trải nghiệm không làm họ phải nhọc. Chọn một thông điệp đúng với sản phẩm của bạn thì khác biệt hơn hẳn việc làm to.	Chia sẻ bạn đã từng thấy chiến dịch 8/3 nào khiến mình nhớ, và vì sao	Bài đăng ra trước 8/3 vài ngày để doanh nghiệp kịp nghĩ về kế hoạch nội dung và quà tặng, thay vì phải làm gấp ngay ngày lễ.	Không nêu ưu đãi hay quà tặng cụ thể của khách hàng nào. Không đặt tên thương hiệu khác làm ví dụ.	\N	f	\N	\N	\N	\N	\N	2026-12-08 09:14:30	2026-12-08 09:14:30	\N	0	\N	\N	\N	\N	\N	f
01a254ee-de70-7374-97ba-049646e431d1	01a254ee-2100-721b-81e7-9f1a132c713e	01a254ee-de70-7374-97ba-0496462bc215	1	P03	2027-03-09 13:00:00	C4	ai_draft	Giới thiệu ebook như một khung tự kiểm tra thay vì làm theo cảm tính	Làm marketing theo cảm tính, hay theo một khung rõ ràng?	Tải ebook: khung làm marketing rõ ràng	Nhiều doanh nghiệp nhỏ làm marketing theo việc gấp trước mắt: đăng gì hôm nay, chạy gì tuần này, rồi không biết vì sao kết quả lúc được lúc mất. Ebook của First Post giúp bạn đi qua các câu hỏi nền tảng theo đúng thứ tự, để mỗi quyết định nội dung hay ngân sách đều có lý do. Đọc xong, bạn có thể dùng ngay cho kế hoạch của chính mình.	Nhận ebook qua link ghim ở bình luận đầu tiên	Sau mùa Tết và 8/3, nhiều doanh nghiệp đang rà lại cách làm việc, đây là lúc một khung tư duy có ích nhất.	Cần xác nhận tên chính thức, chủ đề và link tải ebook. Không nêu số trang hay số nội dung nếu chưa có thông tin thật.	\N	f	\N	\N	\N	\N	\N	2026-12-08 09:14:30	2026-12-08 09:14:30	\N	0	\N	\N	\N	\N	\N	f
01a254ee-de71-7272-ad83-4e8ac503f5a8	01a254ee-2100-721b-81e7-9f1a132c713e	01a254ee-de70-7374-97ba-0496462bc215	2	P04	2027-03-13 01:00:00	C2	ai_draft	Vì sao một đầu mối xuyên suốt tốt hơn nhiều nhà cung cấp rời rạc	Năm nhà cung cấp, năm câu chuyện khác nhau: thương hiệu của bạn đang kể gì?	Một đầu mối, một câu chuyện thương hiệu	Khi thiết kế, nội dung, chạy quảng cáo và sự kiện do những đơn vị khác nhau đảm nhận, thông điệp dễ bị lệch nhau, và không ai chịu trách nhiệm cho bức tranh tổng thể. First Post đồng hành theo hướng ngược lại: Branding & Strategy, Digital, PR và Event cùng đi theo một chiến lược xuyên suốt. Nhờ đó doanh nghiệp chỉ cần trao đổi với một đầu mối và giữ được sự nhất quán ở mọi điểm chạm.	Nhắn First Post nếu bạn đang phải điều phối nhiều nhà cung cấp cùng lúc	Giữa tháng 3, khi nhiều doanh nghiệp bắt đầu chuẩn bị cho chiến dịch quý 2, đây là lúc đáng cân nhắc cách tổ chức đầu mối làm việc.	Không nêu chi phí, thời gian triển khai hay số lượng khách hàng đã phục vụ.	\N	f	\N	\N	\N	\N	\N	2026-12-08 09:14:30	2026-12-08 09:14:30	\N	0	\N	\N	\N	\N	\N	f
01a254ee-de72-73ff-8dfa-a801c51fe5ab	01a254ee-2100-721b-81e7-9f1a132c713e	01a254ee-de71-7272-ad83-4e8ac5ce51f5	1	P05	2027-03-16 13:00:00	C1	ai_draft	Ngày Quyền của người tiêu dùng 15/3: phản hồi khiếu nại công khai là cơ hội lấy lại niềm tin	Khách phàn nàn công khai trên fanpage, bạn trả lời thế nào?	Phản hồi khiếu nại: cơ hội lấy lại niềm tin	Ngày 15/3 là Ngày Quyền của người tiêu dùng, khi nhiều khách hàng quan tâm đến minh bạch và cách doanh nghiệp xử lý phản hồi. Một bình luận phàn nàn trên fanpage được cả người theo dõi đọc, nên cách trả lời quan trọng không kém nội dung chính. Phản hồi nhanh, nhận lỗi đúng chỗ và đưa hướng xử lý rõ ràng thường tạo niềm tin hơn việc xóa bình luận hay im lặng.	Comment một tình huống phản hồi khó bạn từng gặp, chúng tôi sẽ cùng phân tích cách xử lý	Bài đăng ra ngay sau ngày 15/3 để gắn với dịp này một cách tự nhiên, khi khách hàng đang nhạy cảm hơn với cách doanh nghiệp đối xử.	Đây là chủ đề về ứng xử truyền thông, không nêu luật hay mức bồi thường cụ thể nếu chưa kiểm tra lại.	\N	f	\N	\N	\N	\N	\N	2026-12-08 09:14:30	2026-12-08 09:14:30	\N	0	\N	\N	\N	\N	\N	f
01a254ee-de73-7355-9613-64d9d109d322	01a254ee-2100-721b-81e7-9f1a132c713e	01a254ee-de71-7272-ad83-4e8ac5ce51f5	2	P06	2027-03-20 01:00:00	C5	ai_draft	Mời doanh nghiệp gửi kế hoạch quý 2 để First Post cùng rà soát	Quý 2 sắp đến, gửi kế hoạch của bạn cho First Post rà soát nhé?	Gửi kế hoạch quý 2, cùng rà soát	Cuối quý 1 là thời điểm tốt để nhìn lại những gì đã làm và chốt hướng đi cho quý 2. First Post mời doanh nghiệp gửi kế hoạch hiện tại hoặc chỉ một câu hỏi đang vướng, để cùng xem đâu là điểm cần chỉnh về thông điệp, kênh và mục tiêu. Đây là trao đổi để bạn có góc nhìn rõ hơn, không đi kèm cam kết nào.	Nhắn First Post để đặt lịch trao đổi về kế hoạch quý 2	Giữa tuần cuối tháng 3, doanh nghiệp còn đủ thời gian để điều chỉnh trước khi quý 2 bắt đầu.	Cần xác nhận hình thức trao đổi (trực tiếp hay online), thời lượng, có tính phí hay không và kênh tiếp nhận đăng ký. Không ghi ưu đãi nếu chưa có thông tin chính thức.	\N	f	\N	\N	\N	\N	\N	2026-12-08 09:14:30	2026-12-08 09:14:30	\N	0	\N	\N	\N	\N	\N	f
01a254ee-de74-711b-8551-76a1af8b184e	01a254ee-2100-721b-81e7-9f1a132c713e	01a254ee-de73-7355-9613-64d9d16504c4	1	P07	2027-03-23 13:00:00	C2	ai_draft	Hỏi đáp với chuyên gia PR về cách chuẩn bị trước khi có sự cố truyền thông	Hỏi chuyên gia PR: trước khi có khủng hoảng, doanh nghiệp cần chuẩn bị gì?	Hỏi chuyên gia PR: chuẩn bị trước khi có sự cố	Khủng hoảng truyền thông hiếm khi báo trước, nhưng phản ứng đầu tiên thường quyết định nó lớn đến đâu. Chuyên gia PR của First Post chia sẻ ba việc nên làm sớm: xác định người phát ngôn, chuẩn bị bộ thông điệp cốt lõi và thống nhất quy trình phản hồi trên các kênh. Những việc này nghe đơn giản nhưng nhiều doanh nghiệp chỉ nghĩ đến khi sự việc đã xảy ra.	Gửi câu hỏi về PR cho First Post, chuyên gia sẽ chọn câu tiêu biểu để trả lời ở bài sau	Sau bài về phản hồi khiếu nại ngày 16/3, bài hỏi đáp này đi sâu hơn vào phần chuẩn bị, giúp người theo dõi có thêm một lớp kiến thức.	Cần xác nhận tên và chức danh của chuyên gia PR trước khi đăng. Không nêu kinh nghiệm hay số dự án nếu chưa có thông tin thật.	\N	f	\N	\N	\N	\N	\N	2026-12-08 09:14:30	2026-12-08 09:14:30	\N	0	\N	\N	\N	\N	\N	f
01a254ee-de74-711b-8551-76a1b0830e3e	01a254ee-2100-721b-81e7-9f1a132c713e	01a254ee-de73-7355-9613-64d9d16504c4	2	P08	2027-03-27 01:00:00	C3	ai_draft	Cuối quý 1, mùa hè đang đến gần: lên lịch nội dung và sự kiện sớm	Hè đang đến gần, thương hiệu của bạn đã có lịch nội dung chưa?	Mùa hè đến gần: lên lịch từ bây giờ	Mùa hè là giai đoạn nhiều ngành tăng tốc chiến dịch, từ du lịch, giáo dục đến tiêu dùng, nên ngân sách và nhân sự dễ bị dồn vào giai đoạn cao điểm. Lên lịch nội dung và sự kiện từ cuối tháng 3 giúp doanh nghiệp có thời gian chuẩn bị nội dung, thử thông điệp và tránh chạy gấp. Đây cũng là lúc tốt để xác định dịp nào trong hè thực sự phù hợp với thương hiệu bạn.	Comment mùa cao điểm của ngành bạn là khi nào, để cùng bàn cách chuẩn bị	Cuối quý 1 là lúc doanh nghiệp chốt kế hoạch quý 2 và bắt đầu nhìn sang các mùa tiếp theo.	Tránh nêu thời điểm cụ thể của kỳ nghỉ hay chương trình khuyến mại nếu chưa kiểm tra lại thông tin.	\N	f	\N	\N	\N	\N	\N	2026-12-08 09:14:30	2026-12-08 09:14:30	\N	0	\N	\N	\N	\N	\N	f
01a254ee-de75-722e-9372-0e4155219e4c	01a254ee-2100-721b-81e7-9f1a132c713e	01a254ee-de75-722e-9372-0e415512b728	1	P09	2027-03-30 13:00:00	C4	ai_draft	Ebook dành cho việc chuẩn bị kế hoạch quý 2, khác chủ đề với ebook ngày 09/03	Trước khi bước sang quý 2, bạn đã có tài liệu để chốt kế hoạch chưa?	Tải ebook trước khi chốt kế hoạch Q2	Cuối quý là lúc nhiều doanh nghiệp vừa tổng kết vừa phải chốt việc mới, dễ bị cuốn vào công việc và bỏ qua bước suy nghĩ về hướng đi. Ebook này gợi ý cách sắp xếp các câu hỏi để kế hoạch quý 2 có mục tiêu, thông điệp và đầu việc rõ ràng. Bạn có thể đọc cùng đội nhóm để thống nhất trước khi triển khai.	Tải ebook qua link ghim ở bình luận đầu tiên	Tuần cuối tháng 3 là thời điểm chốt kế hoạch quý 2, nên tài liệu đến đúng lúc doanh nghiệp đang cần nhất.	Cần xác nhận tên, chủ đề và link tải ebook, đảm bảo khác với ebook đăng ngày 09/03. Không nêu số trang hay nội dung cụ thể nếu chưa có thông tin thật.	\N	f	\N	\N	\N	\N	\N	2026-12-08 09:14:30	2026-12-08 09:14:30	\N	0	\N	\N	\N	\N	\N	f
01a254a8-cc8f-717c-a8eb-13a26568ad67	01a254a8-cc8d-708c-baca-d3eb728e5fd0	01a254a8-cc8f-717c-a8eb-13a264a0a372	0	P08	2027-01-02 01:00:00	C1	has_media	Hiểu sai về quảng cáo là có khách	Đừng vội đổ lỗi cho ngân sách nếu chạy quảng cáo không ra khách!	Kỳ vọng vs thực tế	3 mắt xích: tiếp cận – thuyết phục – chuyển đổi; xác định điểm nghẽn trước khi tăng ngân sách	Inbox nhận tư vấn điểm nghẽn quảng cáo	Cuối năm doanh nghiệp rà ngân sách quảng cáo 2027; insight phổ biến, dễ đồng cảm	\N	\N	t	\N	Đừng vội đổ lỗi cho ngân sách nếu chạy quảng cáo không ra khách!\n\nNhiều doanh nghiệp nghĩ chỉ cần chi thêm tiền là khách sẽ tự đến. Thực tế, một chiến dịch quảng cáo hiệu quả thường đi qua 3 mắt xích:\n\n- Tiếp cận: đúng người có đang nhìn thấy thông điệp của bạn không?\n- Thuyết phục: khi đã thấy, họ có đủ lý do để tin và quan tâm không?\n- Chuyển đổi: từ quan tâm đến hành động (nhắn tin, đặt lịch, mua hàng) có suôn sẻ không?\n\nChỉ cần một mắt xích đứt, tiền chi thêm cũng chỉ đổ vào đúng chỗ rò rỉ đó.\n\nVì vậy, trước khi tăng ngân sách, hãy xác định điểm nghẽn nằm ở đâu. Tìm đúng điểm nghẽn, mỗi đồng chi ra sẽ có mục tiêu rõ ràng hơn.\n\nCuối năm là lúc nhiều doanh nghiệp rà lại ngân sách quảng cáo cho năm 2027. Đây là thời điểm tốt để nhìn lại chiến dịch hiện tại trước khi quyết định rót thêm tiền.\n\nBạn đang vướng ở khâu nào trong quảng cáo? Inbox để First Post cùng bạn nhận tư vấn điểm nghẽn quảng cáo nhé 💬	#FirstPost #MarketingAgency #QuangCaoFacebook #MarketingDoanhNghiep #ChienLuocMarketing #Digital	\N	\N	2026-12-08 07:57:58	2026-12-12 05:38:42	\N	0	\N	\N	\N	\N	01a268ab-34b1-701e-8e53-1dc8666dd07b	t
01a254a8-cc89-7137-b95c-7f28a204d6df	01a254a8-cc6f-71f9-8e66-10f5548b3f12	01a254a8-cc87-7042-b2a9-e7c12f9482c5	5	P06	2026-12-26 01:00:00	C1	scheduled	5 điểm khách nhìn thấy đầu tiên trên fanpage	Fanpage của bạn có sẵn sàng để tạo ra khách hàng?	5 điểm khách nhìn thấy đầu tiên: ảnh bìa & giới thiệu · thông tin liên hệ · nội dung & tần suất · phản hồi tin nhắn · nhận diện thương hiệu	Giải thích ngắn từng điểm, kèm cách tự kiểm tra trong 5 phút	Inbox để được xem “sức khỏe” fanpage	Doanh nghiệp rà lại fanpage dịp cuối năm, trước khi vào mùa Tết	Có thể dùng chính fanpage First Post làm ví dụ; xác nhận có nhận xem fanpage miễn phí hay không	\N	t	\N	Fanpage của bạn có sẵn sàng để tạo ra khách hàng?\n\nCuối năm là dịp tốt để rà lại fanpage trước khi bước vào mùa Tết. Khách hàng thường đánh giá doanh nghiệp rất nhanh chỉ qua vài điểm đầu tiên họ nhìn thấy:\n\n1. Ảnh bìa & giới thiệu\nẢnh bìa đã nói rõ bạn làm gì, phục vụ ai chưa? Phần giới thiệu nên ngắn gọn và đúng thông điệp bạn muốn truyền đi.\n\n2. Thông tin liên hệ\nSố điện thoại, địa chỉ, giờ làm việc, nút liên hệ còn đúng và dùng được không? Thiếu một thông tin, khách có thể rời đi ngay.\n\n3. Nội dung & tần suất\nBài đăng gần nhất là khi nào? Trang im ắng quá lâu khiến khách nghĩ doanh nghiệp đã ngừng hoạt động.\n\n4. Phản hồi tin nhắn\nTin nhắn có được trả lời trong ngày không? Khách hỏi mà chờ lâu thường sẽ tìm đến nơi khác.\n\n5. Nhận diện thương hiệu\nLogo, màu sắc, giọng văn có nhất quán giữa các bài đăng không? Sự nhất quán giúp khách nhớ bạn lâu hơn.\n\nTự kiểm tra trong 5 phút:\nMở fanpage trên điện thoại, đi lần lượt qua 5 điểm trên. Mỗi điểm, chấm đạt hoặc chưa đạt. Điểm nào chưa đạt, ghi lại để sửa trước Tết.\n\nMuốn biết fanpage của bạn đang ở đâu? Inbox First Post để được xem “sức khỏe” fanpage [cần xác nhận: có miễn phí xem fanpage không] 💬	#FirstPost #MarketingAgency #FanpageFacebook #MarketingDoanhNghiep	\N	\N	2026-12-08 07:57:58	2026-12-12 05:11:07	\N	0	\N	\N	\N	\N	01a2687a-e54e-735d-b3bb-cdce04144979	f
01a254a8-cc88-7209-9bf8-c180a3c3dc98	01a254a8-cc6f-71f9-8e66-10f5548b3f12	01a254a8-cc87-7042-b2a9-e7c12f9482c5	4	P05	2026-12-22 13:00:00	C3	scheduled	Noel · Checklist 5 việc cần xong trước đêm 24/12	Còn 2 ngày đến Noel: 5 việc nên xong trước 24/12	CHECKLIST NOEL · 5 việc trước đêm 24/12	5 việc: lịch đăng bài Noel đã lên · ảnh bìa và ảnh đại diện mùa lễ · kịch bản trả lời tin nhắn tăng đột biến · thông báo giờ làm việc dịp lễ · lời cảm ơn khách hàng · kết bằng lời chúc Giáng sinh ngắn	Lưu lại để dùng · Bạn còn thiếu việc nào?	Đăng 22/12, hai ngày trước Noel là lúc doanh nghiệp rà lại lần cuối	Thiết kế dạng checklist dễ lưu hoặc chụp màn hình; 24/12 (thứ 5) không có khung đăng nên lời chúc Giáng sinh gộp vào cuối bài này	\N	t	Giảm bớt chữ trên ảnh, giữ tối đa 10 từ. Đã sửa, OK.	Còn 2 ngày đến Noel: 5 việc nên xong trước 24/12\n\nRà lại lần cuối trước kỳ nghỉ lễ để thương hiệu của bạn vẫn hoạt động ổn định suốt mùa Noel:\n\n1️⃣ Lịch đăng bài Noel đã lên\n2️⃣ Ảnh bìa và ảnh đại diện mùa lễ đã đổi\n3️⃣ Kịch bản trả lời tin nhắn tăng đột biến\n4️⃣ Thông báo giờ làm việc dịp lễ đã sẵn sàng\n5️⃣ Lời cảm ơn gửi khách hàng đã viết xong\n\nLưu lại bài này để dùng dần trong tuần nhé. 📌\n\nBạn còn thiếu việc nào trong danh sách? Chia sẻ bên dưới cho chúng mình biết.\n\nGiáng sinh an lành, chúc bạn và đội ngũ một mùa lễ thật ấm áp! 🎄	#FirstPost #MarketingAgency #Noel #ChecklistNoel #MarketingNoel #DoanhNghiepNhoVaVua	\N	\N	2026-12-08 07:57:58	2026-12-12 04:20:14	\N	0	\N	\N	\N	\N	01a2687a-e399-7014-b0c5-52e2ed148e99	f
01a254a8-d0f4-7273-9ba8-a0fd87957868	01a254a8-d0eb-7345-97aa-546da0d5a3e5	01a254a8-d0f1-70e1-b202-e70394f549d7	3	P04	2026-12-20 03:00:00	C3	planned	Tháng 12 – mùa đẹp nhất Phú Quốc	Vì sao tháng 12 là lúc nên ra Phú Quốc nhất?	Trời trong · Biển êm · Hoàng hôn rực rỡ	Mùa khô ở Phú Quốc: thời tiết, biển, hoạt động nên thử ở Nam đảo	Tag người bạn muốn đi cùng	Đúng đầu mùa khô, khách đang lên kế hoạch	Chỉ nêu đặc điểm mùa chung, không cam kết thời tiết	\N	f	\N	🌴 VÌ SAO THÁNG 12 LÀ LÚC NÊN RA PHÚ QUỐC NHẤT?\n\nNếu bạn còn phân vân chọn thời điểm cho chuyến đi biển, thì tháng 12 chính là câu trả lời. Đây là lý do:\n\n☀️ Mùa khô bắt đầu: Phú Quốc bước vào mùa khô, trời nắng nhiều, ít mưa, nên lịch trình ít bị gián đoạn\n🌊 Biển đẹp, nước trong: thời điểm lý tưởng để tắm biển, đi cáp treo Hòn Thơm hay khám phá các đảo nhỏ phía Nam\n🌡 Thời tiết dễ chịu: nắng ấm nhưng không gắt như những tháng hè, rất hợp để dạo biển và ngắm hoàng hôn\n🎄 Mùa lễ hội: Giáng sinh và đón năm mới bên biển là trải nghiệm khác hẳn so với ở thành phố\n✨ Khép lại một năm thật đẹp: còn gì tuyệt hơn tạm biệt năm cũ bằng một hoàng hôn Nam đảo\n\n💡 Mẹo nhỏ: tháng 12 cũng là mùa cao điểm du lịch của đảo, nên đặt phòng và vé máy bay sớm để có lựa chọn tốt hơn.\n\nỞ Nam đảo An Thới, Luxe Hotel luôn sẵn sàng là "chốn về" cho chuyến đi cuối năm của bạn. 💙\n\n💬 Bạn đã có kế hoạch cho chuyến đi cuối năm chưa? Tag người bạn muốn rủ ra Phú Quốc tháng này nhé!\n\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	\N	\N	\N	2026-12-08 07:57:59	2026-12-12 06:01:24	\N	0	\N	\N	\N	\N	\N	f
01a254a8-cc82-7291-ac3b-838b4f5bd735	01a254a8-cc6f-71f9-8e66-10f5548b3f12	01a254a8-cc78-72d5-980b-042135d93261	1	P02	2026-12-12 01:00:00	C3	has_media	Noel · 5 ý tưởng marketing Noel làm nhanh cho doanh nghiệp nhỏ	Noel còn 2 tuần: thương hiệu nhỏ làm gì để không lọt thỏm giữa mùa sale?	NOEL CÒN 2 TUẦN · 5 ý tưởng làm kịp	5 ý tưởng: đổi ảnh bìa và ảnh đại diện theo mùa lễ nhưng giữ logo · chuỗi bài đếm ngược · combo hoặc quà tặng nhỏ · góc check-in Noel · thiệp cảm ơn khách hàng	Bạn đã chọn ý tưởng nào? Comment số thứ tự	Từ 12/12 đến Noel 25/12 còn 13 ngày, vẫn kịp làm các ý tưởng nhỏ	Mở đầu nhóm bài Noel (P02, P04, P05); chỉ dùng ví dụ chung, không nêu tên thương hiệu khác	\N	f	Đổi hook cho gần gũi hơn, bỏ từ "thảm họa". Đã sửa lại theo góp ý.	🎄 NOEL CÒN 2 TUẦN: THƯƠNG HIỆU NHỎ LÀM GÌ ĐỂ KHÔNG LỌT THỎM GIỮA MÙA SALE?\n\nMùa lễ cuối năm, ai cũng giảm giá, ai cũng chạy quảng cáo. Ngân sách ít, đội ngũ mỏng, thương hiệu nhỏ rất dễ bị "chìm" giữa hàng trăm chương trình sale ồn ào.\n\nNhưng để khách nhớ đến bạn, không phải lúc nào cũng cần giảm giá sâu nhất. Bạn chỉ cần khác biệt và đủ tinh tế. 5 việc vẫn kịp làm trong 2 tuần tới:\n\n1️⃣ Khoác áo Noel cho fanpage: đổi ảnh bìa, ảnh đại diện theo mùa lễ nhưng vẫn giữ logo và màu thương hiệu để khách nhận ra bạn\n2️⃣ Chuỗi bài đếm ngược: mỗi ngày một nội dung nhỏ (mẹo, quà, câu chuyện) để khách có lý do quay lại trang\n3️⃣ Combo quà tặng thay vì chỉ giảm giá: đóng gói sản phẩm thành set quà, vừa tăng giá trị đơn hàng vừa giữ được giá bán\n4️⃣ Góc check-in Noel tại cửa hàng: khách chụp ảnh, chia sẻ, và bạn có thêm truyền thông miễn phí\n5️⃣ Thiệp cảm ơn khách hàng cũ: một lời chúc chân thành đôi khi còn giữ chân khách tốt hơn một mã giảm giá\n\nMùa sale không phải cuộc đua xem ai giảm nhiều nhất, mà là ai được khách nhớ đến lâu nhất. ✨\n\nBạn chọn ý tưởng số mấy? Comment bên dưới để First Post gợi ý cách triển khai phù hợp với ngân sách của bạn nhé! 👇\n\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	#FirstPost #MarketingAgency #Noel #MarketingNoel #DoanhNghiepNho	\N	\N	2026-12-08 07:57:58	2026-12-12 06:02:46	\N	0	\N	\N	\N	\N	01a2687a-dcb7-732d-b83a-126b547a43d6	f
01a254a8-cc84-72aa-9715-8b8799853c99	01a254a8-cc6f-71f9-8e66-10f5548b3f12	01a254a8-cc83-71b2-9782-735893711c25	2	P03	2026-12-15 13:00:00	C5	scheduled	Tất niên · YEP trọn gói, chốt sớm	Tiệc cuối năm: chốt ngày, địa điểm, concept sớm sẽ đỡ rối hơn	TẤT NIÊN · YEP TRỌN GÓI · Concept · Hậu cần · MC · Truyền thông	Hạng mục First Post đảm nhận trong mảng Event (lễ ký kết, ra mắt, hội nghị, tiệc cuối năm); quy trình brief – đề xuất – triển khai; lợi ích của việc đặt sớm	Inbox nhận concept & báo giá theo nhu cầu	Tết Đinh Mùi là 06/02/2027, tất niên thường diễn ra từ giữa đến cuối tháng 1 nên doanh nghiệp chốt từ giữa tháng 12	Không báo giá công khai; không nói “sắp kín lịch” nếu không đúng; xác nhận hạng mục thực tế đảm nhận được	\N	t	Chưa chốt được giá nên bỏ con số, chỉ để "báo giá theo nhu cầu". Đã sửa, OK.	Tiệc cuối năm: chốt ngày, địa điểm, concept sớm sẽ đỡ rối hơn.\n\nTất niên thường diễn ra từ giữa đến cuối tháng 1, và Tết Đinh Mùi năm nay là 06/02/2027. Nhiều doanh nghiệp bắt đầu chốt từ giữa tháng 12, nên nếu muốn có thời gian chuẩn bị kỹ, bạn nên bắt đầu sớm.\n\nFirst Post đồng hành cùng doanh nghiệp trong mảng Event: lễ ký kết, ra mắt, hội nghị và tiệc cuối năm. Gói Tất niên · YEP trọn gói gồm concept, hậu cần, MC và truyền thông, được triển khai theo đúng quy trình:\n\n1. Brief: hiểu mục tiêu, quy mô và ngân sách của bạn\n2. Đề xuất: concept, kịch bản và phương án triển khai\n3. Triển khai: sản xuất, điều phối và truyền thông trước – trong – sau sự kiện\n\nĐặt sớm giúp bạn có thời gian so sánh địa điểm, chốt concept không gấp, tránh tình trạng làm vội vào phút cuối.\n\nInbox để nhận concept & báo giá theo nhu cầu của doanh nghiệp bạn.	#FirstPost #MarketingAgency #TiecCuoiNam #TatNien #SuKien #EventMarketing	\N	\N	2026-12-08 07:57:58	2026-12-12 04:20:13	\N	0	\N	\N	\N	\N	01a2687a-dea4-71f9-8a6e-b5f6c1f7a8ee	f
01a254a8-cc86-7328-b5b7-dbb9f81c2fe0	01a254a8-cc6f-71f9-8e66-10f5548b3f12	01a254a8-cc83-71b2-9782-735893711c25	3	P04	2026-12-19 01:00:00	C3	scheduled	Noel · Giữ nhận diện thương hiệu giữa mùa Noel	Mùa Noel thương hiệu nào cũng đỏ, xanh, lấp lánh. Làm sao để khách vẫn nhận ra bạn?	GIỮ: logo · màu chủ đạo · giọng điệu / THÊM: họa tiết Noel · thông điệp mùa lễ	Cách đưa yếu tố Noel vào ảnh bìa, ảnh đại diện và bài đăng mà vẫn giữ nhận diện; gợi ý 3 mức: nhẹ – vừa – đậm	Thương hiệu của bạn đã có bộ hình ảnh Noel chưa?	6 ngày trước Noel, nhiều doanh nghiệp đang hoàn thiện ấn phẩm	Dùng ảnh Noel của chính First Post làm ví dụ; không nhắc hay chê thương hiệu khác	\N	t	\N	Mùa Noel thương hiệu nào cũng đỏ, xanh, lấp lánh. Làm sao để khách vẫn nhận ra bạn?\n\nCòn 6 ngày nữa là Noel, nhiều doanh nghiệp đang hoàn thiện ấn phẩm mùa lễ. Trang trí theo mùa là cần thiết, nhưng đừng để thương hiệu của bạn chìm giữa những họa tiết giống nhau.\n\nNguyên tắc đơn giản: GIỮ những gì khách đã quen (logo, màu chủ đạo, giọng điệu) và THÊM yếu tố mùa lễ (họa tiết Noel, thông điệp mùa lễ).\n\nBạn có thể chọn một trong 3 mức:\n\n🎄 Nhẹ: giữ nguyên bố cục và màu chính, chỉ thêm một chi tiết Noel nhỏ như dải họa tiết ở góc hoặc icon chuông, sao. Phù hợp ảnh đại diện.\n\n🎁 Vừa: logo và màu chủ đạo vẫn nổi bật, thêm họa tiết Noel ở nền hoặc viền, kèm một câu thông điệp mùa lễ ngắn. Phù hợp ảnh bìa.\n\n🎅 Đậm: làm cả chiến dịch theo chủ đề Noel, nhưng logo và giọng điệu được giữ nguyên để khách nhận ra ngay. Phù hợp các bài đăng dịp đặc biệt.\n\nFirst Post cũng làm bộ ảnh Noel của chính mình theo đúng nguyên tắc này, bạn có thể xem như một ví dụ.\n\nThương hiệu của bạn đã có bộ hình ảnh Noel chưa? Chia sẻ cho chúng mình nhé 👇	#FirstPost #MarketingAgency #Noel #MarketingMuaLe #BrandingMuaLe	\N	\N	2026-12-08 07:57:58	2026-12-12 04:20:13	\N	0	\N	\N	\N	\N	01a2687a-e09d-7073-a905-b94f454a800e	f
01a254a8-d0ee-71cb-8df6-e72b2d57dbe8	01a254a8-d0eb-7345-97aa-546da0d5a3e5	01a254a8-d0ed-7142-8e64-c292ea51bcb9	0	P01	2026-12-09 12:00:00	C1	pending_review	Giới thiệu Luxe Hotel	Có một góc biển An Thới dành riêng cho những ngày bạn muốn chậm lại	LUXE HOTEL · Boutique Beach Hotel · Stay • Relax • Indulge	Luxe là ai: khách sạn boutique ven biển tại An Thới, Nam đảo Phú Quốc; 3 tinh thần Stay (ở thoải mái) · Relax (thư giãn) · Indulge (tận hưởng)	Theo dõi trang để không bỏ lỡ ưu đãi ra mắt	Bài mở kênh: cho người xem biết Luxe là ai, ở đâu	Xác nhận số phòng, hạng phòng, tiện ích chính trước khi viết; dùng ảnh thật của khách sạn	\N	f	\N	Có một góc biển An Thới dành riêng cho những ngày bạn muốn chậm lại 🌊\n\nLuxe Hotel là khách sạn boutique ven biển tại An Thới, Nam đảo Phú Quốc, nơi mỗi chuyến đi được kể bằng nhịp sóng và gió biển.\n\nChúng tôi sống theo ba tinh thần:\n\nStay: ở thoải mái, để mọi khoảnh khắc nghỉ ngơi đều nhẹ nhàng.\nRelax: thư giãn trọn vẹn, buông bớt bộn bề.\nIndulge: tận hưởng từng chi tiết, từ sáng sớm đến khi hoàng hôn buông xuống.\n\nDù bạn đi cùng người thương, gia đình nhỏ hay nhóm bạn, Luxe luôn có một khoảng lặng dành cho bạn.\n\nTheo dõi trang để không bỏ lỡ ưu đãi ra mắt nhé ✨	#LuxeHotel #PhuQuoc #AnThoi #BoutiqueHotel #NamPhuQuoc	\N	\N	2026-12-08 07:57:59	2026-12-12 05:45:51	\N	0	\N	\N	\N	\N	\N	f
01a254a8-cc8c-73ee-8a9f-7a7b9fce2393	01a254a8-cc6f-71f9-8e66-10f5548b3f12	01a254a8-cc8b-7306-8862-0db2c5148379	6	P07	2026-12-29 13:00:00	C3	scheduled	Poll: Mục tiêu marketing 2027 + lời cảm ơn	Mục tiêu marketing 2027 của bạn là gì?	A. Tăng nhận diện · B. Thêm khách mới · C. Làm mới thương hiệu · D. Tất cả, nhưng ngân sách như năm ngoái 🙂	Lời cảm ơn những người theo dõi trong tháng đầu tiên của kênh + chúc mừng năm mới + poll	Comment A / B / C / D	Ngày cuối năm; bài tương tác cho kênh còn ít người theo dõi	Trả lời từng comment trong ngày; dùng kết quả để chọn chủ đề tuần sau	\N	t	\N	📍 MỤC TIÊU MARKETING 2027 CỦA BẠN LÀ GÌ? Chọn một đáp án để First Post chọn chủ đề sát nhu cầu của bạn hơn cho tuần sau\n\nCuối năm nhìn lại, nhiều doanh nghiệp vừa muốn khách biết đến mình nhiều hơn, vừa lo ngân sách không tăng thêm.\n\nTrong tháng đầu tiên có kênh này, First Post muốn cảm ơn những người đã theo dõi và đồng hành cùng chúng mình. Chúc bạn một năm mới thuận lợi và nhiều thành công! Mỗi lựa chọn dưới đây cho thấy một ưu tiên khác nhau, và đó là điều chúng mình muốn lắng nghe.\n\n🗺 Bạn đang ưu tiên điều nào:\n📣 A. Tăng nhận diện: Để thương hiệu được nhiều người biết đến hơn.\n🤝 B. Thêm khách mới: Tìm kiếm khách hàng tiềm năng cho doanh nghiệp.\n✨ C. Làm mới thương hiệu: Cập nhật hình ảnh và thông điệp cho phù hợp giai đoạn mới.\n🎯 D. Tất cả, nhưng ngân sách như năm ngoái: Muốn làm nhiều hơn trong khi nguồn lực vẫn giữ nguyên.\n\nMỗi lựa chọn là một câu chuyện thương hiệu khác nhau, và chúng mình sẽ trả lời từng comment trong ngày để hiểu bạn hơn.\n\n💬 Comment A, B, C hoặc D ngay bên dưới để chọn mục tiêu của bạn cho năm 2027 nhé! 🙏\n\n------------------------\nFirst Post\nWebsite: https://firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM	#FirstPost #MarketingAgency #MucTieuMarketing2027 #ChienLuocMarketing #BrandingStrategy #NamMoi2027	\N	\N	2026-12-08 07:57:58	2026-12-12 05:42:03	\N	0	\N	\N	\N	\N	01a2687a-e70b-72dc-9016-f4644d6eb1de	f
01a254a8-d0f2-73d7-9c78-19facff56e9e	01a254a8-d0eb-7345-97aa-546da0d5a3e5	01a254a8-d0f1-70e1-b202-e70394f549d7	2	P03	2026-12-16 12:00:00	C5	pending_review	Ưu đãi Giáng sinh & Năm mới	Kỳ nghỉ cuối năm bên biển, đặt ngay kẻo lỡ	ƯU ĐÃI LỄ HỘI · Giáng sinh & Năm mới	Thời gian áp dụng; quyền lợi kèm theo; cách đặt phòng	Inbox hoặc gọi hotline 0297 3998 866 để đặt phòng	Ngay trước Giáng sinh, khách chốt kế hoạch	Duyệt giá & điều kiện ưu đãi trước khi đăng; không ghi ‘sắp hết phòng’ nếu không đúng	\N	f	\N	🎄 KỲ NGHỈ CUỐI NĂM BÊN BIỂN, ĐẶT NGAY KẺO LỠ\n\nCuối năm đến gần, bạn đang lên kế hoạch cho một chuyến đi cùng người thương hay gia đình nhỏ nhưng vẫn chưa chọn được nơi nào thật sự yên tĩnh?\n\nLuxe Hotel đang có ưu đãi Giáng sinh & Năm mới tại An Thới, Nam đảo Phú Quốc, áp dụng [cần xác nhận: thời gian áp dụng]. Chốt kế hoạch từ bây giờ giúp bạn giữ được chỗ nghỉ ưng ý đúng dịp lễ.\n\n🗓 Ưu đãi Giáng sinh & Năm mới bao gồm:\n🎁 Quyền lợi kèm theo: [cần xác nhận: quyền lợi kèm theo]\n📅 Thời gian áp dụng: [cần xác nhận: thời gian áp dụng]\n📞 Cách đặt phòng: nhắn tin inbox fanpage hoặc gọi hotline 0297 3998 866\n\nCùng Luxe Hotel đón một mùa lễ chậm rãi bên biển, nơi mỗi buổi sáng bắt đầu bằng sự thư thái và mỗi buổi tối là khoảng lặng dành riêng cho bạn.\n\n💬 Inbox fanpage hoặc gọi 0297 3998 866 để đặt phòng sớm, rồi lưu bài viết và gắn tag người bạn muốn cùng đi nhé! 🌊\n\n------------------------\nLuxe Hotel	#LuxeHotel #PhuQuoc #AnThoi #NghiDuongPhuQuoc #GiangSinh #NamMoi #KyNghiBienPhuQuoc	\N	\N	2026-12-08 07:57:59	2026-12-12 05:45:51	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d0ef-7257-81a1-0dca98ef8d13	01a254a8-d0eb-7345-97aa-546da0d5a3e5	01a254a8-d0ed-7142-8e64-c292ea51bcb9	1	P02	2026-12-13 03:00:00	C3	pending_review	Luxe Hotel ở Bắc hay Nam đảo?	Luxe Hotel nằm ở đâu trên đảo Phú Quốc? Câu trả lời giúp bạn lên lịch trình dễ hơn	Bản đồ: Luxe · An Thới · Nam đảo — gần Thị trấn Hoàng Hôn, cáp treo Hòn Thơm, Bãi Kem	Vị trí 88 Đường Hoàng Hôn, An Thới; thời gian di chuyển từ sân bay; các điểm đến gần; vì sao Nam đảo hợp ngắm hoàng hôn	Lưu bài cho chuyến đi sắp tới	Khách mới thường hỏi vị trí đầu tiên	Đo lại thời gian di chuyển thực tế, không ghi số ước chừng	\N	f	\N	📍 LUXE HOTEL NẰM Ở ĐÂU TRÊN ĐẢO PHÚ QUỐC? CÂU TRẢ LỜI GIÚP BẠN LÊN LỊCH TRÌNH DỄ HƠN\n\nKhi lên kế hoạch đi Phú Quốc, câu hỏi khó nhất thường không phải "đi đâu", mà là "ở đâu để đi cho tiện".\n\nLuxe Hotel nằm ở Nam đảo, khu An Thới, số 88 Đường Hoàng Hôn. Đây là khu vực tập trung nhiều điểm đến nổi bật nhất của đảo, nên bạn sẽ di chuyển ít hơn và có thêm thời gian để tận hưởng.\n\n🗺 Gợi ý một ngày thong thả từ Luxe:\n☀️ Buổi sáng: đi cáp treo Hòn Thơm, chuyến cáp treo vượt biển dài bậc nhất thế giới, ngắm từ trên cao những hòn đảo nhỏ phía Nam\n🏖 Buổi chiều: ghé Bãi Kem, bãi cát trắng mịn, nước trong, hợp để tắm biển và nghỉ ngơi\n🌅 Buổi tối: dạo Thị trấn Hoàng Hôn, ngắm mặt trời lặn rồi ăn tối bên phố biển\n\nĐi chơi xong, bạn trở về một góc yên tĩnh của Nam đảo, tránh xa sự đông đúc của khu trung tâm, để ngày nghỉ thật sự là ngày nghỉ.\n\n💾 Lưu bài này lại cho chuyến Phú Quốc sắp tới, và tag người bạn muốn rủ đi cùng nhé! 💙\n\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	\N	\N	\N	2026-12-08 07:57:59	2026-12-12 05:45:51	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d0f7-73f4-b485-b5d688705a03	01a254a8-d0eb-7345-97aa-546da0d5a3e5	01a254a8-d0f6-73be-81e5-68f25b367a10	5	P06	2026-12-27 03:00:00	C1	planned	Một ngày trọn vẹn tại Luxe (carousel)	Vuốt sang phải: một ngày nghỉ dưỡng trọn vẹn tại Luxe Hotel	7:00 Bữa sáng · 10:00 Hồ bơi · 15:00 Thư giãn · 17:30 Hoàng hôn · 20:00 Bữa tối	Mỗi slide một khung giờ, một trải nghiệm; câu chữ ngắn, ảnh đẹp	Bạn muốn khung giờ nào nhất?	Carousel giúp khách hình dung trải nghiệm thực tế	Xác nhận tiện ích và giờ hoạt động thật	\N	f	\N	👉 VUỐT SANG PHẢI: MỘT NGÀY NGHỈ DƯỠNG TRỌN VẸN TẠI LUXE HOTEL\n\nMột ngày ở Luxe không cần lịch trình dày đặc. Chỉ cần đúng nhịp: sáng thong thả, trưa thư giãn, chiều ngắm hoàng hôn, tối thật ấm cúng.\n\nVuốt qua từng ảnh để xem một ngày "đúng chất nghỉ dưỡng" ở Nam đảo Phú Quốc trông như thế nào nhé. 🌊\n\n🌅 06:30 Đón bình minh bên biển\n☕ 08:00 Bữa sáng thong thả\n🏊 10:00 Thư giãn bên hồ bơi\n🏖 15:00 Dạo biển, tắm nắng chiều\n🌇 17:30 Ngắm hoàng hôn Nam đảo\n🍷 19:30 Bữa tối ấm cúng\n🌙 22:00 Ngủ ngon trong tiếng sóng\n\nBạn thích khung giờ nào nhất trong ngày? Comment để Luxe biết nhé! 💙\n\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	\N	\N	\N	2026-12-08 07:57:59	2026-12-12 06:01:10	\N	0	\N	\N	\N	\N	\N	f
01a254a8-d0f7-73f4-b485-b5d687f3c9cd	01a254a8-d0eb-7345-97aa-546da0d5a3e5	01a254a8-d0f6-73be-81e5-68f25b367a10	4	P05	2026-12-23 12:00:00	C1	planned	Checklist cho một đêm Noel bên biển	Checklist cho đêm Giáng sinh trọn vẹn tại Luxe	☐ Bữa tối · ☐ Ngắm biển đêm · ☐ Một món quà nhỏ · ☐ Người thương	Trải nghiệm đêm 24/12 tại khách sạn (trang trí, bữa tối, góc chụp ảnh) · kết bằng lời chúc Giáng sinh ngắn	Bạn sẽ đánh dấu ô nào đầu tiên?	Tối 23/12, trước đêm Giáng sinh một ngày	Xác nhận chương trình Noel thực tế của khách sạn; 24–25/12 (thứ 5, thứ 6) không có khung đăng nên lời chúc Giáng sinh gộp vào cuối bài này	\N	f	\N	🎄 CHECKLIST CHO ĐÊM GIÁNG SINH TRỌN VẸN TẠI LUXE\n\nGiáng sinh năm nay, thay vì chen chúc giữa phố đông, bạn có thể chọn một đêm ấm áp bên biển Nam đảo Phú Quốc. Để kỳ nghỉ không thiếu điều gì, Luxe gửi bạn một checklist nhỏ, lưu lại và tick dần nhé:\n\n✅ Đặt phòng sớm: dịp lễ là mùa cao điểm của đảo, đặt sớm sẽ có nhiều lựa chọn phòng và ngày ở hơn\n✅ Chuẩn bị một bộ đồ thật đẹp: tông đỏ, trắng hoặc xanh lá để lên ảnh "đúng mood" Noel\n✅ Ngắm hoàng hôn ngày 24/12: hoàng hôn Nam đảo là lời mở đầu đẹp nhất cho đêm Giáng sinh\n✅ Một bữa tối ấm cúng: bên người thương, gia đình hoặc nhóm bạn thân\n✅ Chụp ảnh bên cây thông và góc trang trí Noel tại Luxe\n✅ Một món quà nhỏ: không cần đắt tiền, chỉ cần đúng người, đúng lúc\n✅ Ngủ thật ngon, và thức dậy đón sáng 25/12 bằng tiếng sóng biển\n\nBạn đã tick được mấy mục rồi? Comment số mục để Luxe biết bạn đã sẵn sàng cho Giáng sinh chưa nhé! 🎅💙\n\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	\N	\N	\N	2026-12-08 07:57:59	2026-12-12 05:59:14	\N	0	\N	\N	\N	\N	\N	f
\.


--
-- Data for Name: content_plan_reviews; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.content_plan_reviews (id, content_plan_id, round, approver_email, sent_by, sent_at, expires_at, submitted_at, items, results, created_at, updated_at) FROM stdin;
01a268aa-9203-70c8-954f-a016338bec1e	01a254a8-cc8d-708c-baca-d3eb728e5fd0	1	boss@example.com	01a22d11-2f34-7342-85c4-dd5602c20078	2026-12-12 05:12:18	2026-12-26 05:12:18	2026-12-12 05:13:04	[{"id":"01a254a8-cc8f-717c-a8eb-13a26568ad67","code":"P08","publish_cell":"T7 02\\/01 \\u00b7 8h","pillar":"C1","angle":"Hi\\u1ec3u sai v\\u1ec1 qu\\u1ea3ng c\\u00e1o l\\u00e0 c\\u00f3 kh\\u00e1ch","hook":"\\u0110\\u1eebng v\\u1ed9i \\u0111\\u1ed5 l\\u1ed7i cho ng\\u00e2n s\\u00e1ch n\\u1ebfu ch\\u1ea1y qu\\u1ea3ng c\\u00e1o kh\\u00f4ng ra kh\\u00e1ch!","image_text":"K\\u1ef3 v\\u1ecdng vs th\\u1ef1c t\\u1ebf","caption_points":"3 m\\u1eaft x\\u00edch: ti\\u1ebfp c\\u1eadn \\u2013 thuy\\u1ebft ph\\u1ee5c \\u2013 chuy\\u1ec3n \\u0111\\u1ed5i; x\\u00e1c \\u0111\\u1ecbnh \\u0111i\\u1ec3m ngh\\u1ebdn tr\\u01b0\\u1edbc khi t\\u0103ng ng\\u00e2n s\\u00e1ch","cta":"Inbox nh\\u1eadn t\\u01b0 v\\u1ea5n \\u0111i\\u1ec3m ngh\\u1ebdn qu\\u1ea3ng c\\u00e1o","why_now":"Cu\\u1ed1i n\\u0103m doanh nghi\\u1ec7p r\\u00e0 ng\\u00e2n s\\u00e1ch qu\\u1ea3ng c\\u00e1o 2027; insight ph\\u1ed5 bi\\u1ebfn, d\\u1ec5 \\u0111\\u1ed3ng c\\u1ea3m","previous_feedback":null,"caption":"\\u0110\\u1eebng v\\u1ed9i \\u0111\\u1ed5 l\\u1ed7i cho ng\\u00e2n s\\u00e1ch n\\u1ebfu ch\\u1ea1y qu\\u1ea3ng c\\u00e1o kh\\u00f4ng ra kh\\u00e1ch!\\n\\nNhi\\u1ec1u doanh nghi\\u1ec7p ngh\\u0129 ch\\u1ec9 c\\u1ea7n chi th\\u00eam ti\\u1ec1n l\\u00e0 kh\\u00e1ch s\\u1ebd t\\u1ef1 \\u0111\\u1ebfn. Th\\u1ef1c t\\u1ebf, m\\u1ed9t chi\\u1ebfn d\\u1ecbch qu\\u1ea3ng c\\u00e1o hi\\u1ec7u qu\\u1ea3 th\\u01b0\\u1eddng \\u0111i qua 3 m\\u1eaft x\\u00edch:\\n\\n- Ti\\u1ebfp c\\u1eadn: \\u0111\\u00fang ng\\u01b0\\u1eddi c\\u00f3 \\u0111ang nh\\u00ecn th\\u1ea5y th\\u00f4ng \\u0111i\\u1ec7p c\\u1ee7a b\\u1ea1n kh\\u00f4ng?\\n- Thuy\\u1ebft ph\\u1ee5c: khi \\u0111\\u00e3 th\\u1ea5y, h\\u1ecd c\\u00f3 \\u0111\\u1ee7 l\\u00fd do \\u0111\\u1ec3 tin v\\u00e0 quan t\\u00e2m kh\\u00f4ng?\\n- Chuy\\u1ec3n \\u0111\\u1ed5i: t\\u1eeb quan t\\u00e2m \\u0111\\u1ebfn h\\u00e0nh \\u0111\\u1ed9ng (nh\\u1eafn tin, \\u0111\\u1eb7t l\\u1ecbch, mua h\\u00e0ng) c\\u00f3 su\\u00f4n s\\u1ebb kh\\u00f4ng?\\n\\nCh\\u1ec9 c\\u1ea7n m\\u1ed9t m\\u1eaft x\\u00edch \\u0111\\u1ee9t, ti\\u1ec1n chi th\\u00eam c\\u0169ng ch\\u1ec9 \\u0111\\u1ed5 v\\u00e0o \\u0111\\u00fang ch\\u1ed7 r\\u00f2 r\\u1ec9 \\u0111\\u00f3.\\n\\nV\\u00ec v\\u1eady, tr\\u01b0\\u1edbc khi t\\u0103ng ng\\u00e2n s\\u00e1ch, h\\u00e3y x\\u00e1c \\u0111\\u1ecbnh \\u0111i\\u1ec3m ngh\\u1ebdn n\\u1eb1m \\u1edf \\u0111\\u00e2u. T\\u00ecm \\u0111\\u00fang \\u0111i\\u1ec3m ngh\\u1ebdn, m\\u1ed7i \\u0111\\u1ed3ng chi ra s\\u1ebd c\\u00f3 m\\u1ee5c ti\\u00eau r\\u00f5 r\\u00e0ng h\\u01a1n.\\n\\nCu\\u1ed1i n\\u0103m l\\u00e0 l\\u00fac nhi\\u1ec1u doanh nghi\\u1ec7p r\\u00e0 l\\u1ea1i ng\\u00e2n s\\u00e1ch qu\\u1ea3ng c\\u00e1o cho n\\u0103m 2027. \\u0110\\u00e2y l\\u00e0 th\\u1eddi \\u0111i\\u1ec3m t\\u1ed1t \\u0111\\u1ec3 nh\\u00ecn l\\u1ea1i chi\\u1ebfn d\\u1ecbch hi\\u1ec7n t\\u1ea1i tr\\u01b0\\u1edbc khi quy\\u1ebft \\u0111\\u1ecbnh r\\u00f3t th\\u00eam ti\\u1ec1n.\\n\\nB\\u1ea1n \\u0111ang v\\u01b0\\u1edbng \\u1edf kh\\u00e2u n\\u00e0o trong qu\\u1ea3ng c\\u00e1o? Inbox \\u0111\\u1ec3 First Post c\\u00f9ng b\\u1ea1n nh\\u1eadn t\\u01b0 v\\u1ea5n \\u0111i\\u1ec3m ngh\\u1ebdn qu\\u1ea3ng c\\u00e1o nh\\u00e9 \\ud83d\\udcac\\n\\n#FirstPost #MarketingAgency #QuangCaoFacebook #MarketingDoanhNghiep #ChienLuocMarketing #Digital","images":["https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/content-plans\\/01a254a8-cc8d-708c-baca-d3eb728e5fd0\\/2f15a8f3-9384-42c8-8b84-2ae90073e32e.png"]}]	{"01a254a8-cc8f-717c-a8eb-13a26568ad67":{"approved":true,"feedback":null}}	2026-12-12 05:12:18	2026-12-12 05:13:04
01a268c9-4709-73b9-bf03-48bcb4eb1736	01a254a8-d0eb-7345-97aa-546da0d5a3e5	1	boss@example.com	01a22d11-2f34-7342-85c4-dd5602c20078	2026-12-12 05:45:51	2026-12-26 05:45:51	\N	[{"id":"01a254a8-d0ee-71cb-8df6-e72b2d57dbe8","code":"P01","publish_cell":"T4 09\\/12 \\u00b7 19h","pillar":"C1","angle":"Gi\\u1edbi thi\\u1ec7u Luxe Hotel","hook":"C\\u00f3 m\\u1ed9t g\\u00f3c bi\\u1ec3n An Th\\u1edbi d\\u00e0nh ri\\u00eang cho nh\\u1eefng ng\\u00e0y b\\u1ea1n mu\\u1ed1n ch\\u1eadm l\\u1ea1i","image_text":"LUXE HOTEL \\u00b7 Boutique Beach Hotel \\u00b7 Stay \\u2022 Relax \\u2022 Indulge","caption_points":"Luxe l\\u00e0 ai: kh\\u00e1ch s\\u1ea1n boutique ven bi\\u1ec3n t\\u1ea1i An Th\\u1edbi, Nam \\u0111\\u1ea3o Ph\\u00fa Qu\\u1ed1c; 3 tinh th\\u1ea7n Stay (\\u1edf tho\\u1ea3i m\\u00e1i) \\u00b7 Relax (th\\u01b0 gi\\u00e3n) \\u00b7 Indulge (t\\u1eadn h\\u01b0\\u1edfng)","cta":"Theo d\\u00f5i trang \\u0111\\u1ec3 kh\\u00f4ng b\\u1ecf l\\u1ee1 \\u01b0u \\u0111\\u00e3i ra m\\u1eaft","why_now":"B\\u00e0i m\\u1edf k\\u00eanh: cho ng\\u01b0\\u1eddi xem bi\\u1ebft Luxe l\\u00e0 ai, \\u1edf \\u0111\\u00e2u","previous_feedback":null,"caption":"C\\u00f3 m\\u1ed9t g\\u00f3c bi\\u1ec3n An Th\\u1edbi d\\u00e0nh ri\\u00eang cho nh\\u1eefng ng\\u00e0y b\\u1ea1n mu\\u1ed1n ch\\u1eadm l\\u1ea1i \\ud83c\\udf0a\\n\\nLuxe Hotel l\\u00e0 kh\\u00e1ch s\\u1ea1n boutique ven bi\\u1ec3n t\\u1ea1i An Th\\u1edbi, Nam \\u0111\\u1ea3o Ph\\u00fa Qu\\u1ed1c, n\\u01a1i m\\u1ed7i chuy\\u1ebfn \\u0111i \\u0111\\u01b0\\u1ee3c k\\u1ec3 b\\u1eb1ng nh\\u1ecbp s\\u00f3ng v\\u00e0 gi\\u00f3 bi\\u1ec3n.\\n\\nCh\\u00fang t\\u00f4i s\\u1ed1ng theo ba tinh th\\u1ea7n:\\n\\nStay: \\u1edf tho\\u1ea3i m\\u00e1i, \\u0111\\u1ec3 m\\u1ecdi kho\\u1ea3nh kh\\u1eafc ngh\\u1ec9 ng\\u01a1i \\u0111\\u1ec1u nh\\u1eb9 nh\\u00e0ng.\\nRelax: th\\u01b0 gi\\u00e3n tr\\u1ecdn v\\u1eb9n, bu\\u00f4ng b\\u1edbt b\\u1ed9n b\\u1ec1.\\nIndulge: t\\u1eadn h\\u01b0\\u1edfng t\\u1eebng chi ti\\u1ebft, t\\u1eeb s\\u00e1ng s\\u1edbm \\u0111\\u1ebfn khi ho\\u00e0ng h\\u00f4n bu\\u00f4ng xu\\u1ed1ng.\\n\\nD\\u00f9 b\\u1ea1n \\u0111i c\\u00f9ng ng\\u01b0\\u1eddi th\\u01b0\\u01a1ng, gia \\u0111\\u00ecnh nh\\u1ecf hay nh\\u00f3m b\\u1ea1n, Luxe lu\\u00f4n c\\u00f3 m\\u1ed9t kho\\u1ea3ng l\\u1eb7ng d\\u00e0nh cho b\\u1ea1n.\\n\\nTheo d\\u00f5i trang \\u0111\\u1ec3 kh\\u00f4ng b\\u1ecf l\\u1ee1 \\u01b0u \\u0111\\u00e3i ra m\\u1eaft nh\\u00e9 \\u2728\\n\\n#LuxeHotel #PhuQuoc #AnThoi #BoutiqueHotel #NamPhuQuoc","images":["https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/content-plans\\/01a254a8-d0eb-7345-97aa-546da0d5a3e5\\/6aad843f-302e-4130-b200-0011b0eb98a6.png"]},{"id":"01a254a8-d0ef-7257-81a1-0dca98ef8d13","code":"P02","publish_cell":"CN 13\\/12 \\u00b7 10h","pillar":"C3","angle":"Luxe Hotel \\u1edf B\\u1eafc hay Nam \\u0111\\u1ea3o?","hook":"Luxe Hotel n\\u1eb1m \\u1edf \\u0111\\u00e2u tr\\u00ean \\u0111\\u1ea3o Ph\\u00fa Qu\\u1ed1c? C\\u00e2u tr\\u1ea3 l\\u1eddi gi\\u00fap b\\u1ea1n l\\u00ean l\\u1ecbch tr\\u00ecnh d\\u1ec5 h\\u01a1n","image_text":"B\\u1ea3n \\u0111\\u1ed3: Luxe \\u00b7 An Th\\u1edbi \\u00b7 Nam \\u0111\\u1ea3o \\u2014 g\\u1ea7n Th\\u1ecb tr\\u1ea5n Ho\\u00e0ng H\\u00f4n, c\\u00e1p treo H\\u00f2n Th\\u01a1m, B\\u00e3i Kem","caption_points":"V\\u1ecb tr\\u00ed 88 \\u0110\\u01b0\\u1eddng Ho\\u00e0ng H\\u00f4n, An Th\\u1edbi; th\\u1eddi gian di chuy\\u1ec3n t\\u1eeb s\\u00e2n bay; c\\u00e1c \\u0111i\\u1ec3m \\u0111\\u1ebfn g\\u1ea7n; v\\u00ec sao Nam \\u0111\\u1ea3o h\\u1ee3p ng\\u1eafm ho\\u00e0ng h\\u00f4n","cta":"L\\u01b0u b\\u00e0i cho chuy\\u1ebfn \\u0111i s\\u1eafp t\\u1edbi","why_now":"Kh\\u00e1ch m\\u1edbi th\\u01b0\\u1eddng h\\u1ecfi v\\u1ecb tr\\u00ed \\u0111\\u1ea7u ti\\u00ean","previous_feedback":null,"caption":"\\ud83d\\udccd LUXE HOTEL N\\u1eb0M \\u1ede \\u0110\\u00c2U TR\\u00caN \\u0110\\u1ea2O PH\\u00da QU\\u1ed0C? C\\u00c2U TR\\u1ea2 L\\u1edcI GI\\u00daP B\\u1ea0N L\\u00caN L\\u1ecaCH TR\\u00ccNH D\\u1ec4 H\\u01a0N\\n\\nKhi l\\u00ean k\\u1ebf ho\\u1ea1ch \\u0111i Ph\\u00fa Qu\\u1ed1c, c\\u00e2u h\\u1ecfi kh\\u00f3 nh\\u1ea5t th\\u01b0\\u1eddng kh\\u00f4ng ph\\u1ea3i \\"\\u0111i \\u0111\\u00e2u\\", m\\u00e0 l\\u00e0 \\"\\u1edf \\u0111\\u00e2u \\u0111\\u1ec3 \\u0111i cho ti\\u1ec7n\\".\\n\\nLuxe Hotel n\\u1eb1m \\u1edf Nam \\u0111\\u1ea3o, khu An Th\\u1edbi, s\\u1ed1 88 \\u0110\\u01b0\\u1eddng Ho\\u00e0ng H\\u00f4n. \\u0110\\u00e2y l\\u00e0 khu v\\u1ef1c t\\u1eadp trung nhi\\u1ec1u \\u0111i\\u1ec3m \\u0111\\u1ebfn n\\u1ed5i b\\u1eadt nh\\u1ea5t c\\u1ee7a \\u0111\\u1ea3o, n\\u00ean b\\u1ea1n s\\u1ebd di chuy\\u1ec3n \\u00edt h\\u01a1n v\\u00e0 c\\u00f3 th\\u00eam th\\u1eddi gian \\u0111\\u1ec3 t\\u1eadn h\\u01b0\\u1edfng.\\n\\n\\ud83d\\uddfa G\\u1ee3i \\u00fd m\\u1ed9t ng\\u00e0y thong th\\u1ea3 t\\u1eeb Luxe:\\n\\u2600\\ufe0f Bu\\u1ed5i s\\u00e1ng: \\u0111i c\\u00e1p treo H\\u00f2n Th\\u01a1m, chuy\\u1ebfn c\\u00e1p treo v\\u01b0\\u1ee3t bi\\u1ec3n d\\u00e0i b\\u1eadc nh\\u1ea5t th\\u1ebf gi\\u1edbi, ng\\u1eafm t\\u1eeb tr\\u00ean cao nh\\u1eefng h\\u00f2n \\u0111\\u1ea3o nh\\u1ecf ph\\u00eda Nam\\n\\ud83c\\udfd6 Bu\\u1ed5i chi\\u1ec1u: gh\\u00e9 B\\u00e3i Kem, b\\u00e3i c\\u00e1t tr\\u1eafng m\\u1ecbn, n\\u01b0\\u1edbc trong, h\\u1ee3p \\u0111\\u1ec3 t\\u1eafm bi\\u1ec3n v\\u00e0 ngh\\u1ec9 ng\\u01a1i\\n\\ud83c\\udf05 Bu\\u1ed5i t\\u1ed1i: d\\u1ea1o Th\\u1ecb tr\\u1ea5n Ho\\u00e0ng H\\u00f4n, ng\\u1eafm m\\u1eb7t tr\\u1eddi l\\u1eb7n r\\u1ed3i \\u0103n t\\u1ed1i b\\u00ean ph\\u1ed1 bi\\u1ec3n\\n\\n\\u0110i ch\\u01a1i xong, b\\u1ea1n tr\\u1edf v\\u1ec1 m\\u1ed9t g\\u00f3c y\\u00ean t\\u0129nh c\\u1ee7a Nam \\u0111\\u1ea3o, tr\\u00e1nh xa s\\u1ef1 \\u0111\\u00f4ng \\u0111\\u00fac c\\u1ee7a khu trung t\\u00e2m, \\u0111\\u1ec3 ng\\u00e0y ngh\\u1ec9 th\\u1eadt s\\u1ef1 l\\u00e0 ng\\u00e0y ngh\\u1ec9.\\n\\n\\ud83d\\udcbe L\\u01b0u b\\u00e0i n\\u00e0y l\\u1ea1i cho chuy\\u1ebfn Ph\\u00fa Qu\\u1ed1c s\\u1eafp t\\u1edbi, v\\u00e0 tag ng\\u01b0\\u1eddi b\\u1ea1n mu\\u1ed1n r\\u1ee7 \\u0111i c\\u00f9ng nh\\u00e9! \\ud83d\\udc99\\n\\nLUXE Hotel Phu Quoc\\nBook now: https:\\/\\/luxe-hotel.com\\nTel: +84 297 3998 866\\nEmail: booking@luxe-hotel.com\\nAddress: Phu Quoc Island, An Giang Province, Vietnam\\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway","images":["https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/content-plans\\/01a254a8-d0eb-7345-97aa-546da0d5a3e5\\/f5d88f86-71e6-4cbe-9dd3-bee697e10a45.png"]},{"id":"01a254a8-d0f2-73d7-9c78-19facff56e9e","code":"P03","publish_cell":"T4 16\\/12 \\u00b7 19h","pillar":"C5","angle":"\\u01afu \\u0111\\u00e3i Gi\\u00e1ng sinh & N\\u0103m m\\u1edbi","hook":"K\\u1ef3 ngh\\u1ec9 cu\\u1ed1i n\\u0103m b\\u00ean bi\\u1ec3n, \\u0111\\u1eb7t ngay k\\u1ebbo l\\u1ee1","image_text":"\\u01afU \\u0110\\u00c3I L\\u1ec4 H\\u1ed8I \\u00b7 Gi\\u00e1ng sinh & N\\u0103m m\\u1edbi","caption_points":"Th\\u1eddi gian \\u00e1p d\\u1ee5ng; quy\\u1ec1n l\\u1ee3i k\\u00e8m theo; c\\u00e1ch \\u0111\\u1eb7t ph\\u00f2ng","cta":"Inbox ho\\u1eb7c g\\u1ecdi hotline 0297 3998 866 \\u0111\\u1ec3 \\u0111\\u1eb7t ph\\u00f2ng","why_now":"Ngay tr\\u01b0\\u1edbc Gi\\u00e1ng sinh, kh\\u00e1ch ch\\u1ed1t k\\u1ebf ho\\u1ea1ch","previous_feedback":null,"caption":"\\ud83c\\udf84 K\\u1ef2 NGH\\u1ec8 CU\\u1ed0I N\\u0102M B\\u00caN BI\\u1ec2N, \\u0110\\u1eb6T NGAY K\\u1ebaO L\\u1ee0\\n\\nCu\\u1ed1i n\\u0103m \\u0111\\u1ebfn g\\u1ea7n, b\\u1ea1n \\u0111ang l\\u00ean k\\u1ebf ho\\u1ea1ch cho m\\u1ed9t chuy\\u1ebfn \\u0111i c\\u00f9ng ng\\u01b0\\u1eddi th\\u01b0\\u01a1ng hay gia \\u0111\\u00ecnh nh\\u1ecf nh\\u01b0ng v\\u1eabn ch\\u01b0a ch\\u1ecdn \\u0111\\u01b0\\u1ee3c n\\u01a1i n\\u00e0o th\\u1eadt s\\u1ef1 y\\u00ean t\\u0129nh?\\n\\nLuxe Hotel \\u0111ang c\\u00f3 \\u01b0u \\u0111\\u00e3i Gi\\u00e1ng sinh & N\\u0103m m\\u1edbi t\\u1ea1i An Th\\u1edbi, Nam \\u0111\\u1ea3o Ph\\u00fa Qu\\u1ed1c, \\u00e1p d\\u1ee5ng [c\\u1ea7n x\\u00e1c nh\\u1eadn: th\\u1eddi gian \\u00e1p d\\u1ee5ng]. Ch\\u1ed1t k\\u1ebf ho\\u1ea1ch t\\u1eeb b\\u00e2y gi\\u1edd gi\\u00fap b\\u1ea1n gi\\u1eef \\u0111\\u01b0\\u1ee3c ch\\u1ed7 ngh\\u1ec9 \\u01b0ng \\u00fd \\u0111\\u00fang d\\u1ecbp l\\u1ec5.\\n\\n\\ud83d\\uddd3 \\u01afu \\u0111\\u00e3i Gi\\u00e1ng sinh & N\\u0103m m\\u1edbi bao g\\u1ed3m:\\n\\ud83c\\udf81 Quy\\u1ec1n l\\u1ee3i k\\u00e8m theo: [c\\u1ea7n x\\u00e1c nh\\u1eadn: quy\\u1ec1n l\\u1ee3i k\\u00e8m theo]\\n\\ud83d\\udcc5 Th\\u1eddi gian \\u00e1p d\\u1ee5ng: [c\\u1ea7n x\\u00e1c nh\\u1eadn: th\\u1eddi gian \\u00e1p d\\u1ee5ng]\\n\\ud83d\\udcde C\\u00e1ch \\u0111\\u1eb7t ph\\u00f2ng: nh\\u1eafn tin inbox fanpage ho\\u1eb7c g\\u1ecdi hotline 0297 3998 866\\n\\nC\\u00f9ng Luxe Hotel \\u0111\\u00f3n m\\u1ed9t m\\u00f9a l\\u1ec5 ch\\u1eadm r\\u00e3i b\\u00ean bi\\u1ec3n, n\\u01a1i m\\u1ed7i bu\\u1ed5i s\\u00e1ng b\\u1eaft \\u0111\\u1ea7u b\\u1eb1ng s\\u1ef1 th\\u01b0 th\\u00e1i v\\u00e0 m\\u1ed7i bu\\u1ed5i t\\u1ed1i l\\u00e0 kho\\u1ea3ng l\\u1eb7ng d\\u00e0nh ri\\u00eang cho b\\u1ea1n.\\n\\n\\ud83d\\udcac Inbox fanpage ho\\u1eb7c g\\u1ecdi 0297 3998 866 \\u0111\\u1ec3 \\u0111\\u1eb7t ph\\u00f2ng s\\u1edbm, r\\u1ed3i l\\u01b0u b\\u00e0i vi\\u1ebft v\\u00e0 g\\u1eafn tag ng\\u01b0\\u1eddi b\\u1ea1n mu\\u1ed1n c\\u00f9ng \\u0111i nh\\u00e9! \\ud83c\\udf0a\\n\\n------------------------\\nLuxe Hotel\\n\\n#LuxeHotel #PhuQuoc #AnThoi #NghiDuongPhuQuoc #GiangSinh #NamMoi #KyNghiBienPhuQuoc","images":["https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/content-plans\\/01a254a8-d0eb-7345-97aa-546da0d5a3e5\\/e4e6ecc4-0fcd-450a-a9d4-c889c14b11e3.png"]}]	\N	2026-12-12 05:45:51	2026-12-12 05:45:51
\.


--
-- Data for Name: content_plan_sources; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.content_plan_sources (id, workspace_id, social_account_id, sheet_id, gid, name, last_synced_at, last_error, created_at, updated_at, brand_context) FROM stdin;
\.


--
-- Data for Name: content_plan_weeks; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.content_plan_weeks (id, content_plan_id, "position", label, created_at, updated_at) FROM stdin;
01a254a8-cc78-72d5-980b-042135d93261	01a254a8-cc6f-71f9-8e66-10f5548b3f12	0	TUẦN 1 · 07–13/12 · RA MẮT NỘI DUNG & NOEL KHỞI ĐỘNG — Giai đoạn 1 · Ra mắt kênh & Noel	2026-12-08 07:57:58	2026-12-08 07:57:58
01a254a8-cc83-71b2-9782-735893711c25	01a254a8-cc6f-71f9-8e66-10f5548b3f12	1	TUẦN 2 · 14–20/12 · NOEL & NỀN TẢNG CHUYÊN MÔN — Giai đoạn 1 · Ra mắt kênh & Noel	2026-12-08 07:57:58	2026-12-08 07:57:58
01a254a8-cc87-7042-b2a9-e7c12f9482c5	01a254a8-cc6f-71f9-8e66-10f5548b3f12	2	TUẦN 3 · 21–27/12 · GIÁNG SINH — Giai đoạn 1 · Ra mắt kênh & Noel	2026-12-08 07:57:58	2026-12-08 07:57:58
01a254a8-cc8b-7306-8862-0db2c5148379	01a254a8-cc6f-71f9-8e66-10f5548b3f12	3	TUẦN 4 · 28/12–03/01 · CHÀO 2027 — Giai đoạn 2 · Chào 2027 & chuyên môn	2026-12-08 07:57:58	2026-12-08 07:57:58
01a254a8-cc8f-717c-a8eb-13a264a0a372	01a254a8-cc8d-708c-baca-d3eb728e5fd0	0	TUẦN 4 · 28/12–03/01 · CHÀO 2027 — Giai đoạn 2 · Chào 2027 & chuyên môn	2026-12-08 07:57:58	2026-12-08 07:57:58
01a254a8-cc90-72ee-a5d2-61b603a137f6	01a254a8-cc8d-708c-baca-d3eb728e5fd0	1	TUẦN 5 · 04–10/01 · BRANDING & STRATEGY — Giai đoạn 2 · Chào 2027 & chuyên môn	2026-12-08 07:57:58	2026-12-08 07:57:58
01a254a8-cc94-7197-9641-52ecbbd19ac9	01a254a8-cc8d-708c-baca-d3eb728e5fd0	2	TUẦN 6 · 11–17/01 · DIGITAL & TẤT NIÊN — Giai đoạn 2 · Chào 2027 & chuyên môn	2026-12-08 07:57:58	2026-12-08 07:57:58
01a254a8-cc96-70e3-978b-309c7ae2f939	01a254a8-cc8d-708c-baca-d3eb728e5fd0	3	TUẦN 7 · 18–24/01 · PR & ĐỜI SỐNG AGENCY — Giai đoạn 3 · Đếm ngược Tết	2026-12-08 07:57:58	2026-12-08 07:57:58
01a254a8-cc9e-700a-bfd7-9387d27660cc	01a254a8-cc9d-7344-83a8-31b67dda9f8d	0	TUẦN 9 · 01–07/02 · TẾT ĐINH MÙI — Giai đoạn 3 · Đếm ngược Tết	2026-12-08 07:57:58	2026-12-08 07:57:58
01a254a8-cca2-720a-8bf5-a41f9d6939ea	01a254a8-cc9d-7344-83a8-31b67dda9f8d	1	TUẦN 10 · 08–14/02 · KHAI XUÂN & VALENTINE — Giai đoạn 4 · Khai xuân & quý 1	2026-12-08 07:57:58	2026-12-08 07:57:58
01a254a8-cca5-722c-9369-d4c41bceaf3d	01a254a8-cc9d-7344-83a8-31b67dda9f8d	2	TUẦN 11 · 15–21/02 · THẦN TÀI & NGUYÊN TIÊU — Giai đoạn 4 · Khai xuân & quý 1	2026-12-08 07:57:58	2026-12-08 07:57:58
01a254a8-cca8-7397-b45a-717a5392aa44	01a254a8-cc9d-7344-83a8-31b67dda9f8d	3	TUẦN 12 · 22–28/02 · NĂNG LỰC & KẾ HOẠCH QUÝ 2 — Giai đoạn 4 · Khai xuân & quý 1	2026-12-08 07:57:58	2026-12-08 07:57:58
01a254a8-d0ed-7142-8e64-c292ea51bcb9	01a254a8-d0eb-7345-97aa-546da0d5a3e5	0	TUẦN 1 · 07–13/12 · RA MẮT KÊNH — Giai đoạn 1 · Làm quen	2026-12-08 07:57:59	2026-12-08 07:57:59
01a254a8-d0f1-70e1-b202-e70394f549d7	01a254a8-d0eb-7345-97aa-546da0d5a3e5	1	TUẦN 2 · 14–20/12 · MỘT NGÀY Ở LUXE & MÙA ĐẸP — Giai đoạn 1 · Làm quen	2026-12-08 07:57:59	2026-12-08 07:57:59
01a254a8-d0f6-73be-81e5-68f25b367a10	01a254a8-d0eb-7345-97aa-546da0d5a3e5	2	TUẦN 3 · 21–27/12 · GIÁNG SINH — Giai đoạn 2 · Mùa lễ hội cuối năm	2026-12-08 07:57:59	2026-12-08 07:57:59
01a254a8-d0f8-729d-88a8-165a87e7d060	01a254a8-d0eb-7345-97aa-546da0d5a3e5	3	TUẦN 4 · 28/12–03/01 · CHÀO 2027 — Giai đoạn 2 · Mùa lễ hội cuối năm	2026-12-08 07:57:59	2026-12-08 07:57:59
01a254a8-d0fb-723a-8b99-e9decfb8ba21	01a254a8-d0fa-7109-bfc8-af2d55f9c149	0	TUẦN 4 · 28/12–03/01 · CHÀO 2027 — Giai đoạn 2 · Mùa lễ hội cuối năm	2026-12-08 07:57:59	2026-12-08 07:57:59
01a254a8-d0fd-70e6-9395-e69f13602420	01a254a8-d0fa-7109-bfc8-af2d55f9c149	1	TUẦN 5 · 04–10/01 · PHÒNG & TRẢI NGHIỆM NAM ĐẢO — Giai đoạn 3 · Đón Tết	2026-12-08 07:57:59	2026-12-08 07:57:59
01a254a8-d0ff-712f-97bc-9386bb6a6b44	01a254a8-d0fa-7109-bfc8-af2d55f9c149	2	TUẦN 6 · 11–17/01 · ẨM THỰC & THƯ GIÃN — Giai đoạn 3 · Đón Tết	2026-12-08 07:57:59	2026-12-08 07:57:59
01a254a8-d102-70c6-b0df-a6bb2cd937f9	01a254a8-d0fa-7109-bfc8-af2d55f9c149	3	TUẦN 7 · 18–24/01 · GIA ĐÌNH SUM VẦY — Giai đoạn 3 · Đón Tết	2026-12-08 07:57:59	2026-12-08 07:57:59
01a254a8-d104-71ee-a672-e0bbe1fa06c7	01a254a8-d0fa-7109-bfc8-af2d55f9c149	4	TUẦN 8 · 25–31/01 · CHUẨN BỊ TẾT — Giai đoạn 3 · Đón Tết	2026-12-08 07:57:59	2026-12-08 07:57:59
01a254a8-d107-7061-8e40-d202b355feb7	01a254a8-d106-705d-804a-9c616607d71b	0	TUẦN 9 · 01–07/02 · TẾT ĐINH MÙI — Giai đoạn 3 · Đón Tết	2026-12-08 07:57:59	2026-12-08 07:57:59
01a254a8-d10a-72e0-85ba-bc9ef9fa1a23	01a254a8-d106-705d-804a-9c616607d71b	1	TUẦN 10 · 08–14/02 · DU XUÂN & VALENTINE — Giai đoạn 4 · Du xuân	2026-12-08 07:57:59	2026-12-08 07:57:59
01a254a8-d10c-72a1-9999-216c09b097c2	01a254a8-d106-705d-804a-9c616607d71b	2	TUẦN 11 · 15–21/02 · KHÁCH NÓI GÌ & RẰM THÁNG GIÊNG — Giai đoạn 4 · Du xuân	2026-12-08 07:57:59	2026-12-08 07:57:59
01a254a8-d10e-707a-abf2-cb010f45fab3	01a254a8-d106-705d-804a-9c616607d71b	3	TUẦN 12 · 22–28/02 · SAU TẾT, NGHỈ CHẬM — Giai đoạn 4 · Du xuân	2026-12-08 07:57:59	2026-12-08 07:57:59
01a254ee-de6a-7067-b9b7-99d531413ad0	01a254ee-2100-721b-81e7-9f1a132c713e	1	TUẦN 1  ·  02–06/03  ·  RÀ SOÁT GIỮA QUÝ 1 VÀ NGÀY 8/3  — Nháp AI	2026-12-08 09:14:30	2026-12-08 09:14:30
01a254ee-de70-7374-97ba-0496462bc215	01a254ee-2100-721b-81e7-9f1a132c713e	2	TUẦN 2  ·  09–13/03  ·  TÀI LIỆU TỰ KIỂM TRA VÀ NĂNG LỰC MỘT ĐẦU MỐI  — Nháp AI	2026-12-08 09:14:30	2026-12-08 09:14:30
01a254ee-de71-7272-ad83-4e8ac5ce51f5	01a254ee-2100-721b-81e7-9f1a132c713e	3	TUẦN 3  ·  16–20/03  ·  KHÁCH HÀNG ĐÒI HỎI GÌ VÀ AI ĐỨNG PHÍA SAU  — Nháp AI	2026-12-08 09:14:30	2026-12-08 09:14:30
01a254ee-de73-7355-9613-64d9d16504c4	01a254ee-2100-721b-81e7-9f1a132c713e	4	TUẦN 4  ·  23–27/03  ·  HỎI CHUYÊN GIA VÀ CHUẨN BỊ CHO MÙA HÈ  — Nháp AI	2026-12-08 09:14:30	2026-12-08 09:14:30
01a254ee-de75-722e-9372-0e415512b728	01a254ee-2100-721b-81e7-9f1a132c713e	5	TUẦN 5  ·  30–30/03  ·  TỔNG KẾT QUÝ VÀ TÀI LIỆU CUỐI THÁNG  — Nháp AI	2026-12-08 09:14:30	2026-12-08 09:14:30
\.


--
-- Data for Name: content_plans; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.content_plans (id, workspace_id, brand_profile_id, month, title, created_at, updated_at, ai_status, ai_error, ai_requested_at, reminded_at, writing_status, writing_error, writing_requested_at) FROM stdin;
01a254a8-cc6f-71f9-8e66-10f5548b3f12	01a22d11-2f39-7091-a783-9587e3ca2dba	01a254a8-c7e9-7297-ab67-505e02683816	2026-12-01	\N	2026-12-08 07:57:58	2026-12-08 07:57:58	\N	\N	\N	\N	\N	\N	\N
01a254a8-cc9d-7344-83a8-31b67dda9f8d	01a22d11-2f39-7091-a783-9587e3ca2dba	01a254a8-c7e9-7297-ab67-505e02683816	2027-02-01	\N	2026-12-08 07:57:58	2026-12-08 07:57:58	\N	\N	\N	\N	\N	\N	\N
01a254a8-d0eb-7345-97aa-546da0d5a3e5	01a22d11-2f39-7091-a783-9587e3ca2dba	01a254a8-ccab-7358-9652-b9f4e4420cb3	2026-12-01	\N	2026-12-08 07:57:59	2026-12-08 07:57:59	\N	\N	\N	\N	\N	\N	\N
01a254a8-d0fa-7109-bfc8-af2d55f9c149	01a22d11-2f39-7091-a783-9587e3ca2dba	01a254a8-ccab-7358-9652-b9f4e4420cb3	2027-01-01	\N	2026-12-08 07:57:59	2026-12-08 07:57:59	\N	\N	\N	\N	\N	\N	\N
01a254a8-d106-705d-804a-9c616607d71b	01a22d11-2f39-7091-a783-9587e3ca2dba	01a254a8-ccab-7358-9652-b9f4e4420cb3	2027-02-01	\N	2026-12-08 07:57:59	2026-12-08 07:57:59	\N	\N	\N	\N	\N	\N	\N
01a254ee-2100-721b-81e7-9f1a132c713e	01a22d11-2f39-7091-a783-9587e3ca2dba	01a254a8-c7e9-7297-ab67-505e02683816	2027-03-01	\N	2026-12-08 09:13:41	2026-12-08 09:14:30	\N	\N	2026-12-08 09:13:41	\N	\N	\N	\N
01a254a8-cc8d-708c-baca-d3eb728e5fd0	01a22d11-2f39-7091-a783-9587e3ca2dba	01a254a8-c7e9-7297-ab67-505e02683816	2027-01-01	\N	2026-12-08 07:57:58	2026-12-12 06:07:16	\N	\N	2026-12-12 06:06:35	\N	\N	\N	\N
\.


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- Data for Name: idea_stages; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.idea_stages (id, workspace_id, name, "position", created_at, updated_at) FROM stdin;
01a22d11-394a-73d6-8b9e-131fdb316885	01a22d11-2f39-7091-a783-9587e3ca2dba	Cần làm	0	2026-11-30 15:27:13	2026-12-01 03:17:11
01a22d11-394b-7249-88b7-c443928cb1fd	01a22d11-2f39-7091-a783-9587e3ca2dba	Đang làm	1	2026-11-30 15:27:13	2026-12-01 03:17:11
01a22d11-394c-7103-b761-8b6724ceb012	01a22d11-2f39-7091-a783-9587e3ca2dba	Hoàn thành	2	2026-11-30 15:27:13	2026-12-01 03:17:11
\.


--
-- Data for Name: idea_workspace_label; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.idea_workspace_label (idea_id, workspace_label_id) FROM stdin;
\.


--
-- Data for Name: ideas; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.ideas (id, workspace_id, user_id, idea_stage_id, title, body, media, "position", created_at, updated_at, approval_status, approval_channel_ids, approval_requested_by, approval_requested_at, approval_decided_at, approval_post_group_id, approval_feedback, approval_edited, content_plan_source_id, source_row_key, planned_publish_at, source_brief, generation_status, regeneration_count, generation_error) FROM stdin;
\.


--
-- Data for Name: invites; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.invites (id, account_id, invited_by, email, workspaces, accepted_at, created_at, updated_at, is_admin, requires_approval) FROM stdin;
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
-- Data for Name: media_source_connections; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.media_source_connections (id, user_id, source, external_user_id, external_team_id, access_token, refresh_token, expires_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: medias; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.medias (id, group_id, mediable_type, mediable_id, collection, type, path, original_filename, mime_type, size, "order", meta, created_at, updated_at, upload_token, workspace_id, post_id, idea_id, rss_feed_item_id) FROM stdin;
01a26896-5a92-7063-991d-c80f4fa99a81	4563ee43-50d2-4644-b763-a850857d006d	\N	\N	media	image	medias/fec9b412-b879-45ba-93c5-05731241e5c4.png	FP-P05_T3-22-12_20h.png	image/png	456988	0	{"content_plan_image_id":"01a26318-bda1-7398-9a3e-84e78988cfdd"}	2026-12-12 04:50:13	2026-12-12 04:50:13	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a2687a-e399-7014-b0c5-52e2ed148e99	\N	\N
01a22d22-0726-7318-ad3e-41c1796dacee	50d53031-e887-41d6-90b1-b433b1884cb5	\N	\N	media	image	medias/de2735cc-dae1-4390-84db-d55d1839ba7d.jpg	932200580_122172604287016169_6715541415396701525_n.jpg	image/jpeg	69988	0	{"width":720,"height":720}	2026-11-30 15:45:34	2026-11-30 15:45:34	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-fcce-72de-91f3-af39ab74409a	\N	\N
01a22d22-0e47-706d-8c59-922dcb067885	76c9db90-cd40-4d44-a36a-262ff0354765	\N	\N	media	image	medias/e798b066-ba38-4c13-b49d-0ca1fec3b409.jpg	922215483_122172599403016169_51346802665204872_n.png	image/jpeg	639241	0	{"width":1935,"height":720}	2026-11-30 15:45:36	2026-11-30 15:45:36	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-fcd4-73fa-a473-bdf927c1f6de	\N	\N
01a26896-619e-730f-8be2-1a1e9733ad14	a7c2e274-7feb-4d73-8bb1-5e58db1f2924	\N	\N	media	image	medias/9a262c8c-16b1-45ab-bc87-7294739cd8c5.png	FP-P03_T3-15-12_20h.png	image/png	514141	0	{"content_plan_image_id":"01a26318-bc4b-7141-96f4-70a39339468b"}	2026-12-12 04:50:15	2026-12-12 04:50:15	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a2687a-dea4-71f9-8a6e-b5f6c1f7a8ee	\N	\N
01a26896-636a-7398-ba02-6e310fb38dbf	f8fa2df9-b1d6-48f0-b89c-c95752ff8e33	\N	\N	media	image	medias/6412f401-d7bb-43cd-a330-0f8885b5a830.png	FP-P04_T7-19-12_08h.png	image/png	467718	0	{"content_plan_image_id":"01a26318-bced-730e-9305-2ff6a9768bbd"}	2026-12-12 04:50:16	2026-12-12 04:50:16	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a2687a-e09d-7073-a905-b94f454a800e	\N	\N
01a22d22-1241-718f-a0a2-139b1cde433f	257f703b-5cd6-4bbc-a878-f7ebda66496c	\N	\N	media	image	medias/ee0f86ad-2a8d-4ba1-9057-24a783cfe61b.jpg	932135561_122172598455016169_2960732409551122421_n.jpg	image/jpeg	10723	0	{"width":720,"height":720}	2026-11-30 15:45:37	2026-11-30 15:45:37	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d21-fcd7-73f1-b6b8-fc68a9793896	\N	\N
01a268a8-80a2-71a6-bbea-373f6a672acd	a1a6895d-3abc-4b2e-a472-b4a88c343ef4	\N	\N	media	image	medias/83bde3c1-ee73-4734-a669-6a4b4ca0cc9d.png	FP-P01_T3-08-12_20h.png	image/png	513897	0	{"content_plan_image_id":"01a26318-b9e6-7017-9691-6f32bc641af6"}	2026-12-12 05:10:03	2026-12-12 05:10:03	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268a8-7cee-73a8-9419-52c2ef2ca886	\N	\N
01a268a9-809f-7257-9bcc-9e8e4e07bac0	c1760a85-01e1-4e0e-8c48-e2a98e6f0cc1	\N	\N	media	image	medias/e1bbc8e0-e6fa-47c2-b7ae-19a2008422e3.png	FP-P06_T7-26-12_08h.png	image/png	469607	0	{"content_plan_image_id":"01a26318-be3e-721c-8fc3-778bd6cc0c4d"}	2026-12-12 05:11:08	2026-12-12 05:11:08	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a2687a-e54e-735d-b3bb-cdce04144979	\N	\N
01a23003-eb51-73c2-8802-aae95f1dd0d2	150b9987-3a9c-499c-b1a4-6a8b76964fd3	\N	\N	media	image	medias/9d659877-ce54-47fc-9759-d2c9a973c074.jpg	poster first post (1).png	image/jpeg	700445	0	{"width":1254,"height":1254}	2026-12-01 05:11:32	2026-12-01 05:14:49	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23006-eb17-700e-b05c-c9d5b372afa5	\N	\N
01a23f49-ec31-7052-a73d-f9c0d957a8c1	df11f4af-ea48-4b07-b852-ad918b84cdb7	\N	\N	media	image	medias/82f733a9-9594-4024-a1cb-7e077b025b4c.jpg	936183855_1726003779080926_7380786919531601210_n.jpg	image/jpeg	14824	0	{"width":720,"height":720}	2026-12-04 04:22:18	2026-12-04 04:22:18	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a23f49-df84-70cb-9594-28ce4fdb3ccf	\N	\N
01a2418f-1efa-7130-9cfd-b707a22340c1	2faed4da-18d7-459e-a08b-5b7fa9edbc2b	\N	\N	media	image	medias/8964908b-a7f1-4602-ac6a-32b83dca58ca.jpg	c89d6c54-5985-453b-be3f-295c57e18a78.png	image/jpeg	1381177	0	{"width":1254,"height":1254}	2026-12-04 14:57:08	2026-12-04 14:59:06	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a24190-eccc-72bc-b5f6-83a8867256c2	\N	\N
01a246e8-d70c-7285-9804-f4f5c29a4e38	8fab1016-f1cc-4e16-9b57-e966878230e7	\N	\N	media	image	medias/4957c569-e2ec-45d1-9005-a8fed1f4209b.jpg	P01_T3-08-12_20h.png	image/jpeg	506688	0	{"width":1200,"height":1200}	2026-12-05 15:53:14	2026-12-05 15:53:44	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a246e9-4c8d-7307-be28-6d3eb71e1e71	\N	\N
01a246e8-da2a-73a4-8b26-c7f3cc4fa7f8	552d6842-a788-4c99-9497-ba48596babbf	\N	\N	media	image	medias/b31d3572-2f1f-4901-a5fb-de739ae494aa.jpg	P02_T7-12-12_08h.png	image/jpeg	549464	0	{"width":1200,"height":1200}	2026-12-05 15:53:15	2026-12-05 15:53:44	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a246e9-4ceb-7099-9988-a875c80a59fb	\N	\N
01a246e8-dd25-73e8-8584-104d1bd8a905	ad58f049-9b23-4210-a00b-92058ed40110	\N	\N	media	image	medias/ccf395c8-f931-47fc-8009-7615df22190f.jpg	P03_T3-15-12_20h_BAN-CU-CAN-LAM-LAI.png	image/jpeg	433131	0	{"width":1200,"height":1200}	2026-12-05 15:53:15	2026-12-05 15:53:44	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a246e9-4d28-71b0-a099-ad1dcbc72a83	\N	\N
01a246e8-e08b-71c2-abd0-ebb5cc10c02c	d377d580-abf5-42a4-8e56-d440b4ca7075	\N	\N	media	image	medias/36af352c-8199-465b-b0ee-0764ec218df4.jpg	P01_T4-09-12_19h.png	image/jpeg	1026866	0	{"width":1200,"height":1200}	2026-12-05 15:53:16	2026-12-05 15:53:44	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a246e9-4d63-720b-94db-24039af90717	\N	\N
01a246e8-e4c4-7040-a6fe-cd80bb4daebe	4ae12313-eda4-48d9-b731-14df95968967	\N	\N	media	image	medias/ae9639d7-dbdf-4b95-8a97-cbb759471e63.jpg	P02_CN-13-12_10h.png	image/jpeg	1116029	0	{"width":1200,"height":1200}	2026-12-05 15:53:17	2026-12-05 15:53:44	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a246e9-4d9d-7023-9e98-b76e4638c2d3	\N	\N
01a268bf-6b72-73a1-b71d-8b974f45375f	9edb8ffe-dee2-4f08-85b0-8319b0f584c8	\N	\N	media	image	medias/d17f5d0d-6ce1-430b-8a6d-935225ec168f.jpg	LX-P02_CN-13-12_10h.png	image/jpeg	1119828	0	{"width":1200,"height":1200}	2026-12-12 05:35:05	2026-12-12 05:35:35	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268bf-e20d-70e2-b6f7-ceb7f60b5864	\N	\N
01a268bf-6e88-726e-821d-c12bc094d286	140dd6db-cc3a-4f41-9378-968f33ab82a4	\N	\N	media	image	medias/29ddec62-28ad-4d68-910c-4eee233e6967.jpg	LX-P03_T4-16-12_19h.png	image/jpeg	614739	0	{"width":1200,"height":1200}	2026-12-12 05:35:05	2026-12-12 05:35:35	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268bf-e248-7088-87e7-95c2f9100181	\N	\N
01a268bf-7276-70b1-ae37-ed45e023c138	67e459ba-24d7-44a9-9342-b64dccd7f802	\N	\N	media	image	medias/90d989a9-88cf-4ad3-9a51-41cb3a544515.jpg	LX-P04_CN-20-12_10h.png	image/jpeg	1154872	0	{"width":1200,"height":1200}	2026-12-12 05:35:06	2026-12-12 05:35:35	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268bf-e277-71df-ad8d-31e1f12c35f7	\N	\N
01a268bf-75f0-7386-8082-b3ea42691ea9	4d5a94be-4aec-44a8-9a95-11cd34516134	\N	\N	media	image	medias/a9f81ca2-7f6e-4114-80f2-d4d065652258.jpg	LX-P05_T4-23-12_19h.png	image/jpeg	854169	0	{"width":1200,"height":1200}	2026-12-12 05:35:07	2026-12-12 05:35:35	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268bf-e2a6-73a9-a652-1f59fa40222c	\N	\N
01a268bf-7c5c-7296-be43-69a8fb580900	0741e541-1922-4e91-a731-aa3d4b026877	\N	\N	media	image	medias/a2d3c4bb-3c38-4225-93f9-ab285ca5deac.jpg	LX-P06_CN-27-12_10h_slide-1.png	image/jpeg	679005	0	{"width":1200,"height":1200}	2026-12-12 05:35:09	2026-12-12 05:35:35	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268bf-e2d6-7306-85ab-70dd8c26232d	\N	\N
01a268bf-7865-701f-b8a6-90924e74a3df	e6ca5734-76e1-47ff-867a-5b382e3e45e7	\N	\N	media	image	medias/0bcb5fc0-848b-4a95-8d3b-27f5ba6f53f8.jpg	LX-P07_T4-30-12_19h.png	image/jpeg	721313	0	{"width":1200,"height":1200}	2026-12-12 05:35:08	2026-12-12 05:35:35	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268bf-e307-71fe-b937-94b0c0a3f392	\N	\N
01a268bf-7f76-7127-ba35-8164cd40e5fc	c0128886-3984-4d84-91b7-c3360b168cd8	\N	\N	media	image	medias/6b09fc2c-9365-45ad-8198-7dbf737867b4.jpg	LX-P06_CN-27-12_10h_slide-2.png	image/jpeg	673307	1	{"width":1200,"height":1200}	2026-12-12 05:35:10	2026-12-12 05:35:35	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268bf-e2d6-7306-85ab-70dd8c26232d	\N	\N
01a268bf-822e-70ab-8c53-b88fd39d6e87	c961f6d3-e7ed-478b-b726-0d5b0560b41c	\N	\N	media	image	medias/406c5742-55a4-4413-97f8-b0a75fa156cb.jpg	LX-P06_CN-27-12_10h_slide-3.png	image/jpeg	746156	2	{"width":1200,"height":1200}	2026-12-12 05:35:10	2026-12-12 05:35:35	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268bf-e2d6-7306-85ab-70dd8c26232d	\N	\N
01a268bf-8485-70c5-be6b-ea00923b8a96	29e6cdce-9e35-4a9e-85f3-94c06654ade7	\N	\N	media	image	medias/17b64c43-0218-4b88-a774-3ba148bbfb0d.jpg	LX-P06_CN-27-12_10h_slide-4.png	image/jpeg	849327	3	{"width":1200,"height":1200}	2026-12-12 05:35:11	2026-12-12 05:35:35	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268bf-e2d6-7306-85ab-70dd8c26232d	\N	\N
01a268bf-880d-738e-97eb-37365c1e106e	b5e68f17-0b8b-4253-9a79-ead94537bbb0	\N	\N	media	image	medias/d764c10e-75d6-4721-8de4-cd400b4df5e3.jpg	LX-P06_CN-27-12_10h_slide-5.png	image/jpeg	720903	4	{"width":1200,"height":1200}	2026-12-12 05:35:12	2026-12-12 05:35:35	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268bf-e2d6-7306-85ab-70dd8c26232d	\N	\N
01a268bf-8b9d-71e0-bb70-59af6ad1a4e0	2daa9dc5-1f09-47ad-ac83-42679767b8dc	\N	\N	media	image	medias/3dd0cee5-0a3e-41bf-b1ff-c88a1c983b34.jpg	LX-P06_CN-27-12_10h_slide-6.png	image/jpeg	776942	5	{"width":1200,"height":1200}	2026-12-12 05:35:13	2026-12-12 05:35:35	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268bf-e2d6-7306-85ab-70dd8c26232d	\N	\N
01a268c2-3e5c-7146-a0ed-8dcd4b53aa19	1547444b-2132-422c-aff6-69fe38888887	\N	\N	media	image	medias/b0d7258e-db5e-457b-a0f1-99f8972df153.jpg	FP-P08_T7-02-01_08h.png	image/jpeg	562604	0	{"width":1200,"height":1200}	2026-12-12 05:38:10	2026-12-12 05:38:42	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268ab-34b1-701e-8e53-1dc8666dd07b	\N	\N
01a268c2-4322-71f7-8286-b4ca21ffbea7	dd7f4d2e-8b96-4cf7-99bd-81dec9c4604f	\N	\N	media	image	medias/550d5242-b202-4de6-aee6-c5afbc351445.jpg	FP-P09_T3-05-01_20h.png	image/jpeg	581174	0	{"width":1200,"height":1200}	2026-12-12 05:38:11	2026-12-12 05:38:42	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268c2-bc18-70ca-9617-186ab7242132	\N	\N
01a268c2-467c-7254-9be9-372c22339c66	74be8ada-9d1b-4b2e-a9f2-2792878777b0	\N	\N	media	image	medias/790350b4-aa58-4b7d-abb8-984b99f1327c.jpg	FP-P10_T7-09-01_08h.png	image/jpeg	506614	0	{"width":1200,"height":1200}	2026-12-12 05:38:12	2026-12-12 05:38:42	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268c2-bc48-70c4-a8b4-6183cde3c81b	\N	\N
01a268c2-4949-7134-8a58-3dc23764d773	06e74a3c-6e31-48d0-bf9a-3819064028cb	\N	\N	media	image	medias/25d0dcc8-9078-4ca8-b1e5-0269f9cb504d.jpg	FP-P11_T3-12-01_20h.png	image/jpeg	539785	0	{"width":1200,"height":1200}	2026-12-12 05:38:12	2026-12-12 05:38:42	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268c2-bc78-7134-bccd-b76902772945	\N	\N
01a268c2-4c20-7190-b064-9380c7c00a52	37e685ba-c146-4677-ac22-105b5441c8a9	\N	\N	media	image	medias/700d3568-225f-4bbe-beea-e3a41809e8f5.jpg	FP-P12_T7-16-01_08h.png	image/jpeg	516885	0	{"width":1200,"height":1200}	2026-12-12 05:38:13	2026-12-12 05:38:42	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268c2-bcb4-7317-9861-b6ac0b939ea8	\N	\N
01a268c2-50d0-7318-9d90-f84bff99115e	34cf1f21-2215-4ee5-87bb-c5d288b41c08	\N	\N	media	image	medias/8bb70c5a-6258-4762-be0d-3d78f4baf5ed.jpg	FP-P13_T3-19-01_20h.png	image/jpeg	586632	0	{"width":1200,"height":1200}	2026-12-12 05:38:14	2026-12-12 05:38:42	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268c2-bcec-7142-97ee-ef50569a5a52	\N	\N
01a268c2-5427-70f6-b210-67af1821d340	12072298-a144-4308-83a1-d522a3109ab9	\N	\N	media	image	medias/f5c729a6-9a3c-4539-8623-cecf6bacb1d0.jpg	FP-P14_T7-23-01_08h.png	image/jpeg	555927	0	{"width":1200,"height":1200}	2026-12-12 05:38:15	2026-12-12 05:38:42	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268c2-bd19-7330-81ac-4071fddec98d	\N	\N
01a268c2-576b-7054-9632-7aa6930dfc94	4d9e83e4-b902-4171-89a0-bc253f77fc63	\N	\N	media	image	medias/80b84bca-96ea-4240-9d0c-54aa3472c76a.jpg	FP-P15_T3-26-01_20h.png	image/jpeg	480460	0	{"width":1200,"height":1200}	2026-12-12 05:38:16	2026-12-12 05:38:42	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268c2-bd44-717c-b8a5-ca67efc9d762	\N	\N
01a268c2-5a84-7159-9001-a23799194c11	df7f4b6f-dec6-4867-b34b-3e2c2aec8288	\N	\N	media	image	medias/f382d981-fc51-475a-8528-9e3840285e6d.jpg	FP-P16_T7-30-01_08h.png	image/jpeg	543673	0	{"width":1200,"height":1200}	2026-12-12 05:38:17	2026-12-12 05:38:42	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a268c2-bd70-72b3-9b02-6de7128d1fc9	\N	\N
01a268c5-d4dc-712c-a257-9e7e5074e7f5	951b1f28-dc3a-4a28-84b5-b512b2ac6dad	\N	\N	media	image	medias/f1965af3-f74b-437a-8764-54e4cb03b447.png	FP-P07_T3-29-12_20h.png	image/png	469754	0	{"content_plan_image_id":"01a26318-bf01-705c-bb5b-09e3b35e92a7"}	2026-12-12 05:42:05	2026-12-12 05:42:05	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a2687a-e70b-72dc-9016-f4644d6eb1de	\N	\N
01a268d8-cbf6-72f5-b6cf-28a5ddfaad78	65256d79-166d-4121-a991-93ed6b19df18	\N	\N	media	image	medias/9023e44f-e9a7-4166-9556-552f69e3780e.png	FP-P02_T7-12-12_08h.png	image/png	531289	0	{"content_plan_image_id":"01a26318-bb84-73aa-9470-18f1092fe424"}	2026-12-12 06:02:48	2026-12-12 06:02:48	\N	01a22d11-2f39-7091-a783-9587e3ca2dba	01a2687a-dcb7-732d-b83a-126b547a43d6	\N	\N
\.


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	0001_01_01_000000_create_users_table	1
2	0001_01_01_000001_create_cache_table	1
3	0001_01_01_000002_create_jobs_table	1
4	2026_01_14_231039_create_plans_table	1
5	2026_01_14_231040_create_accounts_table	1
6	2026_01_14_232315_create_workspaces_table	1
7	2026_01_14_232317_create_subscriptions_table	1
8	2026_01_14_232318_create_subscription_items_table	1
9	2026_01_14_232319_create_user_workspace_table	1
10	2026_01_14_232320_create_social_accounts_table	1
11	2026_01_14_232321_create_posts_table	1
12	2026_01_14_232322_create_post_platforms_table	1
13	2026_01_14_232323_create_medias_table	1
14	2026_01_14_233835_create_workspace_invites_table	1
15	2026_01_17_152319_create_workspace_signatures_table	1
16	2026_01_17_153347_create_workspace_labels_table	1
17	2026_01_26_173538_create_post_workspace_label_table	1
18	2026_03_29_233024_create_telescope_entries_table	1
19	2026_03_30_024008_replace_language_id_with_locale_on_users	1
20	2026_03_30_115716_drop_locale_from_users	1
21	2026_03_30_120000_add_indexes_to_post_platforms	1
22	2026_03_30_191151_create_notifications_table	1
23	2026_03_30_202513_create_notification_preferences_table	1
24	2026_03_30_215118_add_is_active_to_social_accounts	1
25	2026_04_15_000001_create_post_comments_table	1
26	2026_04_15_000003_create_workspace_ai_usages_table	1
27	2026_05_03_210117_create_oauth_auth_codes_table	1
28	2026_05_03_210118_create_oauth_access_tokens_table	1
29	2026_05_03_210119_create_oauth_refresh_tokens_table	1
30	2026_05_03_210120_create_oauth_clients_table	1
31	2026_05_03_210121_create_oauth_device_codes_table	1
32	2026_05_04_212145_add_utm_columns_to_users_table	1
33	2026_05_04_212935_add_github_id_to_users_table	1
34	2026_05_04_212935_add_registration_ip_to_users_table	1
35	2026_05_07_231552_add_image_style_to_workspaces_table	1
36	2026_05_15_190137_add_upload_token_to_media_table	1
37	2026_05_22_211640_create_automations_table	1
38	2026_05_22_211641_create_automation_trigger_items_table	1
39	2026_05_22_211642_create_automation_runs_table	1
40	2026_05_22_211643_create_automation_node_runs_table	1
41	2026_05_23_164734_create_automation_node_states_table	1
42	2026_06_12_155847_replace_brand_voice_notes_with_traits_on_workspaces	1
43	2026_06_21_184042_drop_limit_columns_from_plans_table	1
44	2026_06_21_194741_add_persona_to_users_table	1
45	2026_06_22_162523_drop_features_table	1
46	2026_06_24_220651_collapse_linkedin_content_types	1
47	2026_06_25_232554_add_goals_to_users_table	1
48	2026_07_18_184130_add_referral_source_to_users_table	1
49	2026_07_24_141454_add_created_via_to_posts_table	1
50	2026_07_24_160704_add_onboarding_timestamps_to_accounts_table	1
51	2026_07_29_183500_backfill_onboarding_dismissed_for_accounts_with_app_access	1
52	2026_08_06_144847_add_workspace_id_to_oauth_auth_codes_table	1
53	2026_08_06_144848_backfill_mcp_oauth_token_workspaces	1
54	2026_08_08_090000_add_connection_warning_sent_at_to_post_platforms_table	1
55	2026_08_08_204549_add_last_verified_at_to_social_accounts_table	1
56	2026_08_11_171700_add_click_id_columns_to_users_table	1
57	2026_08_21_130941_add_workspace_platform_identity_unique_to_social_accounts_table	1
58	2026_09_01_003002_add_review_tracking_to_post_platforms_table	1
59	2026_09_03_190941_create_webhooks_table	1
60	2026_09_03_190942_create_webhook_logs_table	1
61	2026_09_05_124637_drop_automation_tables	1
62	2026_09_05_183105_create_repurposes_table	1
63	2026_09_05_183106_create_repurpose_items_table	1
64	2026_09_05_183108_add_repurpose_item_id_to_posts_table	1
65	2026_09_05_222232_add_platform_post_id_index_to_post_platforms_table	1
66	2026_09_07_211907_add_locale_to_users_table	1
67	2026_09_08_173316_add_workspace_limit_to_plans_table	1
68	2026_09_08_173445_drop_monthly_credits_limit_from_plans_table	1
69	2026_09_22_150817_optimize_posthog_publishing_activity_lookup	1
70	2026_09_23_142033_create_analytics_account_daily_snapshots_table	1
71	2026_09_23_142034_create_analytics_publications_table	1
72	2026_09_23_142035_create_analytics_publication_daily_snapshots_table	1
73	2026_09_23_142036_create_analytics_sync_states_table	1
74	2026_09_25_131638_rename_post_comments_to_post_notes	1
75	2026_09_29_133014_add_preferences_to_users_table	1
76	2026_09_29_133421_add_posting_schedule_and_remove_is_active_on_social_accounts	1
77	2026_09_29_183717_add_schedule_mode_to_posts_table	1
78	2026_09_30_141929_drop_brand_columns_from_workspaces_table	1
79	2026_09_30_150428_drop_workspace_ai_usages_table	1
80	2026_09_30_154338_create_idea_stages_table	1
81	2026_09_30_154339_create_ideas_table	1
82	2026_09_30_154340_create_idea_workspace_label_table	1
83	2026_09_30_163610_add_identity_index_to_analytics_account_daily_snapshots_table	1
84	2026_09_30_181605_drop_notifications_table	1
85	2026_09_30_182543_create_post_templates_table	1
86	2026_09_30_183633_rename_mentioned_in_comment_to_post_note_added_on_notification_preferences_table	1
87	2026_09_30_185403_add_position_to_social_accounts_table	1
88	2026_09_30_191954_create_rss_feed_collections_table	1
89	2026_09_30_191955_create_rss_feeds_table	1
90	2026_09_30_191957_create_rss_feed_items_table	1
91	2026_10_01_000001_add_owners_to_medias_table	1
92	2026_10_01_000002_add_status_published_at_index_to_posts_table	1
93	2026_10_01_035621_create_media_source_connections_table	1
94	2026_10_01_094245_add_path_index_to_medias_table	1
95	2026_10_01_182550_add_post_group_id_to_posts_table	1
96	2026_10_01_182551_add_recurrence_to_posts_table	1
97	2026_10_01_193011_add_recurrence_origin_at_to_posts_table	1
98	2026_10_01_205103_add_origin_to_posts_table	1
99	2026_10_01_205104_change_platform_url_to_text_on_post_platforms_table	1
100	2026_10_01_205105_add_post_dismissed_at_to_analytics_publications_table	1
101	2026_10_01_222005_add_permissions_to_user_workspace_and_invites_tables	1
102	2026_10_01_222710_drop_role_from_user_workspace_and_invites_tables	1
103	2026_10_01_224546_add_approval_columns_to_posts_table	1
104	2026_10_01_232104_add_collaboration_to_notification_preferences_table	1
105	2026_10_02_004641_add_approval_requested_by_to_posts_table	1
106	2026_10_02_141102_flatten_replies_and_drop_reactions_from_post_notes_table	1
107	2026_10_02_155924_make_time_format_required_on_users_table	1
108	2026_10_02_205527_fold_legacy_workspace_media_into_library	1
109	2026_10_03_044854_widen_content_on_posts_table	1
110	2026_10_03_054416_add_thread_reply_ids_to_post_platforms_table	1
111	2026_10_04_202400_remove_aspect_ratio_from_post_platforms_meta	1
112	2026_10_06_091920_add_status_scheduled_at_index_to_posts_table	1
113	2026_10_06_100912_add_account_index_and_metric_failures_to_analytics_publications_table	1
114	2026_10_06_104748_lowercase_invite_emails	1
115	2026_10_06_111329_clear_giphy_source_from_stored_media	1
116	2026_10_06_112009_add_scheduled_before_media_checks_to_post_platforms_table	1
117	2026_10_06_112101_mark_post_platforms_scheduled_before_media_checks	1
118	2026_10_06_161720_add_retry_at_to_post_platforms_table	1
119	2026_10_06_230924_drop_billing_email_from_accounts_table	1
120	2026_10_08_222940_prepare_post_platforms_for_merge_into_posts	1
121	2026_10_08_222942_add_target_columns_to_posts_table	1
122	2026_10_08_222943_backfill_posts_from_post_platforms	1
123	2026_10_08_222944_drop_post_platforms_table	1
124	2026_10_11_153245_add_previous_software_to_users_table	1
125	2026_10_14_213015_create_changelog_entries_table	1
126	2026_10_14_213016_create_changelog_entry_views_table	1
127	2026_10_19_143226_add_lifecycle_to_accounts_table	1
128	2026_10_26_232641_create_offers_table	1
129	2026_10_26_232642_create_account_offer_table	1
130	2026_11_12_134947_create_post_note_reactions_table	1
131	2026_11_12_191143_create_post_note_mentions_table	1
132	2026_11_30_120000_add_idea_approval	2
133	2026_12_01_090000_add_idea_approval_feedback	3
134	2026_12_01_120000_create_page_insights_and_pillars	4
135	2026_12_01_150000_add_writing_guide_to_workspaces	5
136	2026_12_05_090000_add_performance_targets_to_workspaces	6
137	2026_12_05_120000_add_boss_approval_gate	7
138	2026_12_07_090000_create_content_plan_sources_table	8
139	2026_12_07_120000_add_generation_tracking_to_ideas	8
140	2026_12_08_100000_create_content_plan_module	9
141	2026_12_08_110000_add_ai_status_to_content_plans	10
142	2026_12_08_120000_create_content_plan_reviews	11
143	2026_12_09_090000_create_content_plan_captions	12
144	2026_12_10_090000_create_content_plan_images	13
145	2026_12_11_090000_add_publishing_to_content_plan_items	14
146	2026_12_08_024736_add_brand_context_to_content_plan_sources_table	15
147	2026_12_11_120000_create_tracked_links_tables	16
148	2026_12_12_100000_add_post_id_to_content_plan_items	17
149	2026_12_12_120000_add_keep_off_calendar_to_content_plan_items	18
150	2026_12_12_052301_add_contact_details_to_brand_profiles_table	19
\.


--
-- Data for Name: notification_preferences; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.notification_preferences (id, user_id, post_published, post_failed, account_disconnected, post_note_added, created_at, updated_at, collaboration) FROM stdin;
\.


--
-- Data for Name: oauth_access_tokens; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.oauth_access_tokens (id, user_id, client_id, workspace_id, name, scopes, revoked, created_at, updated_at, expires_at, last_used_at) FROM stdin;
\.


--
-- Data for Name: oauth_auth_codes; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.oauth_auth_codes (id, user_id, client_id, scopes, revoked, expires_at, workspace_id) FROM stdin;
\.


--
-- Data for Name: oauth_clients; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.oauth_clients (id, owner_type, owner_id, name, secret, provider, redirect_uris, grant_types, revoked, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: oauth_device_codes; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.oauth_device_codes (id, user_id, client_id, user_code, scopes, revoked, user_approved_at, last_polled_at, expires_at) FROM stdin;
\.


--
-- Data for Name: oauth_refresh_tokens; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.oauth_refresh_tokens (id, access_token_id, revoked, expires_at) FROM stdin;
\.


--
-- Data for Name: offers; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.offers (id, slug, stripe_coupon_id, trial_days, allow_promotion_codes, requires_card, starts_at, ends_at, max_redemptions, first_subscription_only, show_banner, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: password_reset_tokens; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.password_reset_tokens (email, token, created_at) FROM stdin;
\.


--
-- Data for Name: plans; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.plans (id, slug, name, stripe_monthly_price_id, stripe_yearly_price_id, sort, is_archived, created_at, updated_at, workspace_limit) FROM stdin;
01a22d11-2db2-72ae-a747-91adb9b6900a	socials	Socials	\N	\N	1	f	2026-11-30 15:27:10	2026-11-30 15:27:10	1
01a22d11-2db4-7182-acc7-bd74493f05b8	workspaces	Workspaces	\N	\N	2	f	2026-11-30 15:27:10	2026-11-30 15:27:10	\N
01a22d11-2db5-70dd-9b05-428fdca4cc72	workspace	Workspace	\N	\N	3	t	2026-11-30 15:27:10	2026-11-30 15:27:10	1
\.


--
-- Data for Name: post_note_mentions; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.post_note_mentions (post_note_id, user_id) FROM stdin;
\.


--
-- Data for Name: post_note_reactions; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.post_note_reactions (id, post_note_id, user_id, emoji, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: post_notes; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.post_notes (id, post_id, user_id, body, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: post_templates; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.post_templates (id, workspace_id, user_id, visibility, emoji, title, description, body, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: post_workspace_label; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.post_workspace_label (post_id, workspace_label_id) FROM stdin;
\.


--
-- Data for Name: posts; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.posts (id, workspace_id, user_id, content, media, status, scheduled_at, published_at, created_at, updated_at, created_via, repurpose_item_id, schedule_mode, post_group_id, recurrence_interval, recurrence_frequency, recurrence_remaining, recurrence_anchor_at, recurrence_origin_at, origin, approval_requested_at, approved_by, approved_at, approval_queue_position, approval_requested_by, social_account_id, publish_status, platform, content_type, platform_name, platform_username, platform_avatar, meta, platform_post_id, platform_url, error_message, error_context, thread_reply_ids, submitted_at, last_reconciled_at, connection_warning_sent_at, retry_at, publication_updated_at, scheduled_before_media_checks, approved_by_email, approval_feedback) FROM stdin;
01a22d21-fcd4-73fa-a473-bdf927c1f6de	01a22d11-2f39-7091-a783-9587e3ca2dba	\N		[{"id":"01a22d22-0e47-706d-8c59-922dcb067885","path":"medias\\/e798b066-ba38-4c13-b49d-0ca1fec3b409.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/e798b066-ba38-4c13-b49d-0ca1fec3b409.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"922215483_122172599403016169_51346802665204872_n.png","size":639241,"meta":{"width":1935,"height":720}}]	published	\N	2026-11-29 05:24:20	2026-11-30 15:45:31	2026-11-30 15:45:36	\N	\N	\N	01a22d21-fcd4-73fa-a473-bdf927224e73	\N	\N	\N	\N	\N	network	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	published	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	832361666616116_1138193015789526	https://www.facebook.com/122171283351016169/posts/1138193015789526?substory_index=1138193015789526	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a268a8-7cee-73a8-9419-52c2ef2ca886	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078		[{"id":"01a268a8-80a2-71a6-bbea-373f6a672acd","path":"medias\\/83bde3c1-ee73-4734-a669-6a4b4ca0cc9d.png","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/83bde3c1-ee73-4734-a669-6a4b4ca0cc9d.png","type":"image","mime_type":"image\\/png","original_filename":"FP-P01_T3-08-12_20h.png","size":513897,"meta":{"width":1200,"height":1200}}]	draft	2026-12-08 13:00:00	\N	2026-12-12 05:10:02	2026-12-12 05:10:03	content_plan	\N	\N	01a268a8-7ced-7057-b966-2b591b040e84	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	pending	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a246c5-e3d5-72c5-82b1-285fa6bf7fed	01a22d11-2f39-7091-a783-9587e3ca2dba	\N	Bài đăng thử nghiệm từ FirstPost qua MCP. ✅	[]	published	\N	2026-12-05 15:15:49	2026-12-05 15:15:03	2026-12-05 15:15:03	\N	\N	\N	01a246c5-e3d4-73cc-8229-77a98890b5ef	\N	\N	\N	\N	\N	network	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	deleted	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	832361666616116_122173629681016169	https://www.facebook.com/122171283351016169/posts/122173629681016169	\N	\N	\N	\N	\N	\N	\N	2026-12-06 13:15:14	f	\N	\N
01a246d6-9690-70af-9495-21c4fab10f0d	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	✨ Chào mừng bạn đến với Luxe Hotel ✨\n\nNơi sự sang trọng gặp gỡ sự thoải mái: phòng nghỉ tinh tế, dịch vụ tận tâm và những khoảnh khắc thư giãn đáng nhớ dành cho bạn và người thân.\n\n🛎️ Đặt phòng ngay hôm nay để nhận ưu đãi dành riêng cho khách đặt sớm!\n\n📍 Liên hệ để được tư vấn chi tiết.\n\n#LuxeHotel #LuxuryStay #KhachSan #NghiDuong	[]	published	2026-12-05 15:41:57	2026-12-05 15:42:07	2026-12-05 15:33:18	2026-12-05 15:42:07	mcp	\N	\N	01a246d6-968a-70ea-b886-8cd378b49691	\N	\N	\N	\N	\N	trypost	2026-12-05 15:33:40	01a246dc-b0d6-727f-b204-739e3416ec25	2026-12-05 15:41:57	\N	01a22d11-2f34-7342-85c4-dd5602c20078	01a23f49-d250-7350-9f67-d7142ad03f4e	deleted	facebook	facebook_post	Luxe Hotel	\N	social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	[]	1456009244268953_122107078515563497	https://www.facebook.com/1456009244268953_122107078515563497	\N	\N	\N	\N	\N	\N	\N	2026-12-06 03:51:39	f	\N	\N
01a2687a-dea4-71f9-8a6e-b5f6c1f7a8ee	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	Tiệc cuối năm: chốt ngày, địa điểm, concept sớm sẽ đỡ rối hơn.\n\nTất niên thường diễn ra từ giữa đến cuối tháng 1, và Tết Đinh Mùi năm nay là 06/02/2027. Nhiều doanh nghiệp bắt đầu chốt từ giữa tháng 12, nên nếu muốn có thời gian chuẩn bị kỹ, bạn nên bắt đầu sớm.\n\nFirst Post đồng hành cùng doanh nghiệp trong mảng Event: lễ ký kết, ra mắt, hội nghị và tiệc cuối năm. Gói Tất niên · YEP trọn gói gồm concept, hậu cần, MC và truyền thông, được triển khai theo đúng quy trình:\n\n1. Brief: hiểu mục tiêu, quy mô và ngân sách của bạn\n2. Đề xuất: concept, kịch bản và phương án triển khai\n3. Triển khai: sản xuất, điều phối và truyền thông trước – trong – sau sự kiện\n\nĐặt sớm giúp bạn có thời gian so sánh địa điểm, chốt concept không gấp, tránh tình trạng làm vội vào phút cuối.\n\nInbox để nhận concept & báo giá theo nhu cầu của doanh nghiệp bạn.\n\n#FirstPost #MarketingAgency #TiecCuoiNam #TatNien #SuKien #EventMarketing	[{"id":"01a26896-619e-730f-8be2-1a1e9733ad14","path":"medias\\/9a262c8c-16b1-45ab-bc87-7294739cd8c5.png","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/9a262c8c-16b1-45ab-bc87-7294739cd8c5.png","type":"image","mime_type":"image\\/png","original_filename":"FP-P03_T3-15-12_20h.png","size":514141,"meta":{"width":1200,"height":1200}}]	scheduled	2026-12-15 13:00:00	\N	2026-12-12 04:20:12	2026-12-12 04:50:15	content_plan	\N	custom	01a2687a-dea3-70eb-ab72-fd533fc42e38	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	pending	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a22d21-fcce-72de-91f3-af39ab74409a	01a22d11-2f39-7091-a783-9587e3ca2dba	\N	🔥 ĐỐT TIỀN QUẢNG CÁO MÀ KHÔNG RA ĐƠN? VẤN ĐỀ KHÔNG NẰM Ở NGÂN SÁCH! \nChạy quảng cáo đều đặn mà đơn vẫn lèo tèo?\nĐăng bài mỗi ngày mà tương tác vẫn "đứng hình"?\nTiền đổ vào marketing nhưng không biết hiệu quả nằm ở đâu?\n\nNếu bạn đang gặp một trong những điều trên, vấn đề thường không nằm ở ngân sách hay kênh chạy. Vấn đề nằm ở bước đầu tiên: chưa thật sự hiểu khách hàng và bài toán của chính mình.\n\nChiến lược đúng bắt đầu từ sự thấu hiểu. Tại First Post Marketing & Media, chúng tôi:\n🔸 Phân tích đúng vấn đề trước khi đưa ra giải pháp\n🔸 Hiểu khách hàng của bạn đang cần gì và dừng lại ở đâu\n🔸 Xây dựng chiến lược rõ ràng, tập trung vào kênh tạo ra kết quả\n🔸 Đồng hành triển khai từ nội dung, quảng cáo đến đo lường hiệu quả\n\nKhông còn thử sai tốn kém. Không còn đốt tiền mà không thấy kết quả. Chỉ cần một chiến lược đúng ngay từ đầu.\n\nInbox First Post ngay hôm nay để được lắng nghe và tìm hướng đi phù hợp cho doanh nghiệp bạn!\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	[{"id":"01a22d22-0726-7318-ad3e-41c1796dacee","path":"medias\\/de2735cc-dae1-4390-84db-d55d1839ba7d.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/de2735cc-dae1-4390-84db-d55d1839ba7d.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"932200580_122172604287016169_6715541415396701525_n.jpg","size":69988,"meta":{"width":720,"height":720}}]	published	\N	2026-11-29 06:39:55	2026-11-30 15:45:31	2026-11-30 15:45:34	\N	\N	\N	01a22d21-fccc-718d-ab06-4974e3eb1db4	\N	\N	\N	\N	\N	network	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	published	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	832361666616116_122172604665016169	https://www.facebook.com/122171283351016169/posts/122172604665016169	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a22d21-fcd7-73f1-b6b8-fc68a9793896	01a22d11-2f39-7091-a783-9587e3ca2dba	\N		[{"id":"01a22d22-1241-718f-a0a2-139b1cde433f","path":"medias\\/ee0f86ad-2a8d-4ba1-9057-24a783cfe61b.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/ee0f86ad-2a8d-4ba1-9057-24a783cfe61b.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"932135561_122172598455016169_2960732409551122421_n.jpg","size":10723,"meta":{"width":720,"height":720}}]	published	\N	2026-11-29 05:12:14	2026-11-30 15:45:31	2026-11-30 15:45:37	\N	\N	\N	01a22d21-fcd6-7122-bf5b-9872196792e8	\N	\N	\N	\N	\N	network	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	published	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	832361666616116_122172598491016169	https://www.facebook.com/122171283351016169/posts/122172598491016169?substory_index=1529098232610283	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a22d21-fcd1-708d-a152-70e5a6aa742a	01a22d11-2f39-7091-a783-9587e3ca2dba	\N	Hãy thử hình dung một ngày bình thường nếu mạng Internet ngừng hoạt động. Buổi sáng, bạn không thể xem tin tức hay kiểm tra lịch làm việc trên điện thoại. Khi đi mua sắm, thẻ hay ví điện tử có thể không dùng được, nên bạn phải nghĩ đến tiền mặt hoặc một phương thức thanh toán khác. Muốn liên lạc với gia đình, bạn có thể không gọi video hay nhắn tin được như thường lệ, và phải tìm cách khác để báo tin mình vẫn ổn.\n\nGóc nhìn này cho thấy công nghệ thông tin không chỉ dành cho dân kỹ thuật. Nó đã len vào mọi thói quen nhỏ của người bình thường, từ việc trả tiền cà phê, xem bản đồ, đặt xe đến nhắn tin hỏi thăm người thân mỗi ngày.\n\nMột vài mẹo đơn giản có thể giúp bạn chuẩn bị cho tình huống mất kết nối:\n- Lưu sẵn số điện thoại của người thân, bạn bè và các số liên lạc quan trọng ra giấy hoặc trong một sổ ghi chép.\n- Chuẩn bị một khoản tiền mặt nhỏ để dùng khi thẻ hoặc ứng dụng thanh toán không hoạt động.\n- Ghi lại hoặc in ra những thông tin quan trọng như số tài khoản, mã đăng nhập dự phòng và địa chỉ cần thiết.\n- Tải sẵn bản đồ ngoại tuyến nếu bạn thường di chuyển đến nơi lạ.\n- Thỏa thuận trước với gia đình về cách liên lạc khi mạng yếu, chẳng hạn hẹn một địa điểm hoặc thời gian cụ thể.\n\nKhi đọc đến đây, người xem sẽ thấy gần gũi vì họ tự nhận ra mình phụ thuộc vào công nghệ đến mức nào.	[]	published	\N	2026-11-29 05:42:31	2026-11-30 15:45:31	2026-11-30 15:45:31	\N	\N	\N	01a22d21-fcd1-708d-a152-70e5a6948db6	\N	\N	\N	\N	\N	network	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	deleted	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	832361666616116_122172600357016169	https://www.facebook.com/122171283351016169/posts/122172600357016169	\N	\N	\N	\N	\N	\N	\N	2026-12-01 14:30:09	f	\N	\N
01a246e9-4d63-720b-94db-24039af90717	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	Có một góc biển An Thới dành riêng cho những ngày bạn muốn chậm lại. 🌊\n\nLuxe Hotel là khách sạn boutique ven biển ở Nam đảo Phú Quốc – nơi mỗi buổi sáng bắt đầu bằng tiếng sóng, và mỗi buổi chiều khép lại bằng một hoàng hôn thật đẹp.\n\nBa điều Luxe muốn dành cho bạn:\n✦ Stay – chỗ nghỉ thoải mái, gọn gàng, đúng nhịp của một kỳ nghỉ\n✦ Relax – thời gian thư giãn bên hồ bơi và bãi biển\n✦ Indulge – những khoảnh khắc tận hưởng nhỏ nhưng đáng nhớ\n\nTheo dõi trang Luxe Hotel để không bỏ lỡ các ưu đãi ra mắt sắp tới nhé. 💙\n\n------------------------\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	[{"id":"01a246e8-e08b-71c2-abd0-ebb5cc10c02c","path":"medias\\/36af352c-8199-465b-b0ee-0764ec218df4.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/36af352c-8199-465b-b0ee-0764ec218df4.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"P01_T4-09-12_19h.png","size":1026866,"meta":{"width":1200,"height":1200}}]	published	2026-12-09 12:00:00	2026-12-09 13:58:55	2026-12-05 15:53:44	2026-12-09 13:58:59	mcp	\N	custom	01a246e9-4d63-720b-94db-24039a4b33dc	\N	\N	\N	\N	\N	trypost	2026-12-05 15:53:44	01a246dc-b0d6-727f-b204-739e3416ec25	2026-12-05 15:55:40	\N	01a22d11-2f34-7342-85c4-dd5602c20078	01a23f49-d250-7350-9f67-d7142ad03f4e	published	facebook	facebook_post	Luxe Hotel	\N	social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	[]	1456009244268953_122110089585563497	https://www.facebook.com/1456009244268953_122110089585563497	\N	\N	\N	\N	\N	\N	\N	2026-12-09 13:58:55	f	\N	\N
01a268bf-e2a6-73a9-a652-1f59fa40222c	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	Checklist cho một đêm Giáng sinh trọn vẹn bên biển 🎄\n\n☑ Một bữa tối dưới ánh nến\n☐ Ngắm biển đêm, nghe sóng, hít gió\n☐ Một món quà nhỏ gói thật xinh\n☐ Người thương đi cùng bạn\n\nMột đêm Noel không cần quá cầu kỳ, chỉ cần đúng người, đúng nơi và đủ thời gian để chậm lại.\n\n💬 Bạn sẽ đánh dấu ô nào đầu tiên?\n\nLuxe Hotel chúc bạn và gia đình một mùa Giáng sinh an lành! 🎅\n\n------------------------\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	[{"id":"01a268bf-75f0-7386-8082-b3ea42691ea9","path":"medias\\/a9f81ca2-7f6e-4114-80f2-d4d065652258.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/a9f81ca2-7f6e-4114-80f2-d4d065652258.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"LX-P05_T4-23-12_19h.png","size":854169,"meta":{"width":1200,"height":1200}}]	draft	2026-12-23 12:00:00	\N	2026-12-12 05:35:35	2026-12-12 05:35:35	mcp	\N	\N	01a268bf-e2a5-7368-a048-e47323323c5b	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a23f49-d250-7350-9f67-d7142ad03f4e	pending	facebook	facebook_post	Luxe Hotel	\N	social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a23006-eb17-700e-b05c-c9d5b372afa5	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	🚀 FIRST POST LÀ AI VÀ ĐỒNG HÀNH CÙNG BẠN Ở ĐÂU❓ \n\nLàm việc với nhiều bên, mỗi kênh lại nói một thông điệp khác nhau? Đăng bài đều đặn nhưng khách vẫn không nhớ đến thương hiệu? Có sự kiện quan trọng mà chưa biết truyền thông thế nào cho đúng?\n\nVấn đề thường không nằm ở từng kênh, mà ở việc thiếu một chiến lược xuyên suốt.\n\nFirst Post Marketing & Media đồng hành cùng doanh nghiệp ở 4 mảng: \n🔸 Branding & Strategy: định vị rõ ràng, thông điệp nhất quán \n🔸 Digital: fanpage, quảng cáo, SEO, website \n🔸 PR: đưa câu chuyện thương hiệu đến gần công chúng hơn \n🔸 Event: lễ ký kết, ra mắt, hội nghị, tiệc cuối năm\n\nMột đầu mối, một chiến lược cho cả hành trình phát triển thương hiệu. \n📩 Inbox First Post để nhận hồ sơ năng lực.\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	[{"id":"01a23003-eb51-73c2-8802-aae95f1dd0d2","path":"medias\\/9d659877-ce54-47fc-9759-d2c9a973c074.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/9d659877-ce54-47fc-9759-d2c9a973c074.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"poster first post (1).png","size":700445,"meta":{"width":1254,"height":1254}}]	published	2026-12-01 08:20:05	2026-12-01 08:20:17	2026-12-01 05:14:49	2026-12-01 08:20:17	web	\N	\N	01a23006-eb0d-733d-a70c-f2e57d06450a	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	published	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	832361666616116_122172963669016169	https://www.facebook.com/122171283351016169/posts/122172963669016169	\N	\N	\N	\N	\N	\N	\N	2026-12-01 08:20:17	f	\N	\N
01a23f49-df84-70cb-9594-28ce4fdb3ccf	01a22d11-2f39-7091-a783-9587e3ca2dba	\N		[{"id":"01a23f49-ec31-7052-a73d-f9c0d957a8c1","path":"medias\\/82f733a9-9594-4024-a1cb-7e077b025b4c.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/82f733a9-9594-4024-a1cb-7e077b025b4c.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"936183855_1726003779080926_7380786919531601210_n.jpg","size":14824,"meta":{"width":720,"height":720}}]	published	\N	2026-12-03 15:53:27	2026-12-04 04:22:15	2026-12-04 04:22:18	\N	\N	\N	01a23f49-df83-7035-9642-533c510b5939	\N	\N	\N	\N	\N	network	\N	\N	\N	\N	\N	01a23f49-d250-7350-9f67-d7142ad03f4e	published	facebook	facebook_post	Luxe Hotel	\N	social-accounts/2c5ee95d-2db3-4bc1-9ca1-a99bd90a542b.jpg	[]	1456009244268953_122105069541563497	https://www.facebook.com/122105561043563497/posts/122105069541563497?substory_index=1922985715527268	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a268c2-bd70-72b3-9b02-6de7128d1fc9	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	🎁 TÀI LIỆU MIỄN PHÍ: CHECKLIST KẾ HOẠCH NỘI DUNG QUÝ 1\n\nBắt đầu năm mới với một kế hoạch nội dung rõ ràng sẽ giúp bạn đỡ rối hơn nhiều.\n\n📥 Comment hoặc inbox First Post để nhận tài liệu.\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	[{"id":"01a268c2-5a84-7159-9001-a23799194c11","path":"medias\\/f382d981-fc51-475a-8528-9e3840285e6d.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/f382d981-fc51-475a-8528-9e3840285e6d.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"FP-P16_T7-30-01_08h.png","size":543673,"meta":{"width":1200,"height":1200}}]	draft	2027-01-30 01:00:00	\N	2026-12-12 05:38:42	2026-12-12 05:38:42	mcp	\N	\N	01a268c2-bd6f-7187-bf30-72f9f5dbb2c3	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	pending	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a24190-eccc-72bc-b5f6-83a8867256c2	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	CÓ MỘT GÓC BIỂN AN THỚI DÀNH RIÊNG CHO NHỮNG NGÀY BẠN MUỐN CHẬM LẠI 🌊\n\nCó những ngày, bạn chẳng cần một lịch trình dày đặc. Chỉ cần tiếng sóng vỗ, chút nắng sớm dịu dàng và không phải vội đi đâu cả.\n\nNằm yên bình ở An Thới, phía Nam đảo Phú Quốc, LUXE Hotel là nơi để bạn làm đúng điều đó:\n✨ Stay: nghỉ ngơi trong căn phòng như một chốn riêng của mình\n🌿 Relax: để gió biển quyết định nhịp ngày của bạn\n🥂 Indulge: khép lại mỗi chiều bằng một hoàng hôn đáng để chờ đợi\n\nKhông vội vàng. Không ồn ào. Chỉ có bạn, biển và khoảng thời gian thật sự là của mình.\n\n💬 Nếu có một ngày thật chậm bên biển, bạn sẽ làm gì đầu tiên? Bình luận để LUXE biết nhé!\n\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	[{"id":"01a2418f-1efa-7130-9cfd-b707a22340c1","path":"medias\\/8964908b-a7f1-4602-ac6a-32b83dca58ca.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/8964908b-a7f1-4602-ac6a-32b83dca58ca.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"c89d6c54-5985-453b-be3f-295c57e18a78.png","size":1381177,"meta":{"width":1254,"height":1254}}]	published	2026-12-04 14:59:46	2026-12-04 14:59:55	2026-12-04 14:59:06	2026-12-04 14:59:55	web	\N	\N	01a24190-ecc8-7368-b939-45aa8545d4a9	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a23f49-d250-7350-9f67-d7142ad03f4e	published	facebook	facebook_post	Luxe Hotel	\N	social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	{"link_preview":false}	1456009244268953_122106087243563497	https://www.facebook.com/1456009244268953_122106087243563497	\N	\N	\N	\N	\N	\N	\N	2026-12-04 14:59:55	f	\N	\N
01a25b36-466a-71d7-984b-3a53fcef09f1	01a22d11-2f39-7091-a783-9587e3ca2dba	\N	KỲ NGHỈ CUỐI NĂM BÊN NGƯỜI THƯƠNG, ĐƠN GIẢN LÀ Ở BÊN NHAU 🤍\n\nCuối năm là lúc nhìn lại một năm đã đi qua, và dành thời gian cho những người quan trọng nhất. Không cần lịch trình dày đặc, chỉ cần một nơi đủ yên để cả nhà cùng thở chậm lại.\n\nTại LUXE Hotel Phu Quoc, bạn có biển, gió và những khoảnh khắc thật sự dành cho nhau.\n\n📅 Đặt phòng sớm để chọn được thời gian phù hợp cho kỳ nghỉ cuối năm của bạn.\n\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n\n#LuxeHotel #LuxePhuQuoc #DesignedForTogetherness #LuxuryStay #PhuQuocGetaway	[]	published	\N	2026-12-09 13:26:04	2026-12-09 14:30:13	2026-12-09 14:30:13	\N	\N	\N	01a25b36-466a-71d7-984b-3a53fc11939c	\N	\N	\N	\N	\N	network	\N	\N	\N	\N	\N	01a23f49-d250-7350-9f67-d7142ad03f4e	published	facebook	facebook_post	Luxe Hotel	\N	social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	[]	1456009244268953_122110078605563497	https://www.facebook.com/122105561043563497/posts/122110078605563497	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a26318-dbf6-738d-8d33-96d87e89933b	01a22d11-2f39-7091-a783-9587e3ca2dba	\N	🎉 TỔ CHỨC SỰ KIỆN CUỐI NĂM: ĐỪNG ĐỂ ĐẾN PHÚT CUỐI MỚI LO!\n\nTiệc tất niên, lễ ký kết, hội nghị khách hàng... Sự kiện thành công bắt đầu từ việc chuẩn bị sớm và có người điều phối xuyên suốt.\n\nFirst Post lo giúp bạn:\n🔸 Ý tưởng và kịch bản chương trình\n🔸 Thiết kế nhận diện, truyền thông trước và sau sự kiện\n🔸 Điều phối nhân sự, âm thanh, ánh sáng, hình ảnh\n\nBạn chỉ cần tập trung đón khách. Phần còn lại để First Post lo.\n\n📩 Inbox First Post để nhận tư vấn và báo giá sự kiện cuối năm.\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	[]	published	\N	2026-12-10 11:57:04	2026-12-11 03:15:03	2026-12-11 03:15:03	\N	\N	\N	01a26318-dbf6-738d-8d33-96d87e37395d	\N	\N	\N	\N	\N	network	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	published	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	832361666616116_122174513889016169	https://www.facebook.com/122171283351016169/posts/122174513889016169	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a26318-eeb6-7220-9eb2-31af4db6bca2	01a22d11-2f39-7091-a783-9587e3ca2dba	\N	HOÀNG HÔN Ở PHÚ QUỐC: KHOẢNH KHẮC ĐÁNG ĐỂ CHỜ ĐỢI MỖI NGÀY 🌇\n\nKhi bầu trời chuyển dần sang màu cam và tiếng sóng nhỏ lại, mọi bộn bề như lùi ra phía sau. Đó là lúc bạn nhận ra mình thật sự đang nghỉ ngơi.\n\nGhé LUXE Hotel Phu Quoc, nơi mỗi buổi chiều được khép lại thật trọn vẹn.\n\n💬 Bạn sẽ làm gì trong buổi chiều đầu tiên ở đây? Bình luận để LUXE biết nhé!\n\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxeExperience #PhuQuocGetaway	[]	published	\N	2026-12-10 11:47:02	2026-12-11 03:15:08	2026-12-11 03:15:08	\N	\N	\N	01a26318-eeb6-7220-9eb2-31af4d892060	\N	\N	\N	\N	\N	network	\N	\N	\N	\N	\N	01a23f49-d250-7350-9f67-d7142ad03f4e	published	facebook	facebook_post	Luxe Hotel	\N	social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	[]	1456009244268953_122110514487563497	https://www.facebook.com/122105561043563497/posts/122110514487563497	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a2687a-e54e-735d-b3bb-cdce04144979	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	Fanpage của bạn có sẵn sàng để tạo ra khách hàng?\n\nCuối năm là dịp tốt để rà lại fanpage trước khi bước vào mùa Tết. Khách hàng thường đánh giá doanh nghiệp rất nhanh chỉ qua vài điểm đầu tiên họ nhìn thấy:\n\n1. Ảnh bìa & giới thiệu\nẢnh bìa đã nói rõ bạn làm gì, phục vụ ai chưa? Phần giới thiệu nên ngắn gọn và đúng thông điệp bạn muốn truyền đi.\n\n2. Thông tin liên hệ\nSố điện thoại, địa chỉ, giờ làm việc, nút liên hệ còn đúng và dùng được không? Thiếu một thông tin, khách có thể rời đi ngay.\n\n3. Nội dung & tần suất\nBài đăng gần nhất là khi nào? Trang im ắng quá lâu khiến khách nghĩ doanh nghiệp đã ngừng hoạt động.\n\n4. Phản hồi tin nhắn\nTin nhắn có được trả lời trong ngày không? Khách hỏi mà chờ lâu thường sẽ tìm đến nơi khác.\n\n5. Nhận diện thương hiệu\nLogo, màu sắc, giọng văn có nhất quán giữa các bài đăng không? Sự nhất quán giúp khách nhớ bạn lâu hơn.\n\nTự kiểm tra trong 5 phút:\nMở fanpage trên điện thoại, đi lần lượt qua 5 điểm trên. Mỗi điểm, chấm đạt hoặc chưa đạt. Điểm nào chưa đạt, ghi lại để sửa trước Tết.\n\nMuốn biết fanpage của bạn đang ở đâu? Inbox First Post để được xem “sức khỏe” fanpage [cần xác nhận: có miễn phí xem fanpage không] 💬\n\n#FirstPost #MarketingAgency #FanpageFacebook #MarketingDoanhNghiep	[{"id":"01a268a9-809f-7257-9bcc-9e8e4e07bac0","path":"medias\\/e1bbc8e0-e6fa-47c2-b7ae-19a2008422e3.png","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/e1bbc8e0-e6fa-47c2-b7ae-19a2008422e3.png","type":"image","mime_type":"image\\/png","original_filename":"FP-P06_T7-26-12_08h.png","size":469607,"meta":{"width":1200,"height":1200}}]	scheduled	2026-12-26 01:00:00	\N	2026-12-12 04:20:14	2026-12-12 05:11:08	content_plan	\N	custom	01a2687a-e54e-735d-b3bb-cdce03492dc1	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	pending	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a246e9-4d28-71b0-a099-ad1dcbc72a83	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	🎉 TIỆC CUỐI NĂM: CHỐT NGÀY, ĐỊA ĐIỂM, CONCEPT SỚM SẼ ĐỠ RỐI HƠN\n\nTết Đinh Mùi là ngày 06/02/2027, nghĩa là phần lớn tiệc tất niên sẽ diễn ra từ giữa đến cuối tháng 1. Nhiều doanh nghiệp chốt kế hoạch từ giữa tháng 12 để mọi thứ thong thả hơn.\n\nTrong mảng Event, First Post có thể đồng hành ở các hạng mục:\n🔸 Concept: ý tưởng chủ đề, kịch bản chương trình\n🔸 Hậu cần: địa điểm, âm thanh – ánh sáng, sân khấu, vận hành\n🔸 MC: dẫn dắt chương trình\n🔸 Truyền thông: hình ảnh, bài viết, thông cáo cho sự kiện\n\nQuy trình đơn giản: brief nhu cầu → First Post đề xuất concept → triển khai và bàn giao.\nĐặt sớm giúp bạn có nhiều lựa chọn hơn về địa điểm, ngày giờ và ngân sách.\n\n📩 Inbox First Post để nhận concept & báo giá theo nhu cầu của bạn.\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	[{"id":"01a246e8-dd25-73e8-8584-104d1bd8a905","path":"medias\\/ccf395c8-f931-47fc-8009-7615df22190f.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/ccf395c8-f931-47fc-8009-7615df22190f.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"P03_T3-15-12_20h_BAN-CU-CAN-LAM-LAI.png","size":433131,"meta":{"width":1200,"height":1200}}]	draft	\N	\N	2026-12-05 15:53:44	2026-12-05 15:53:44	mcp	\N	\N	01a246e9-4d28-71b0-a099-ad1dcb2c804a	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	pending	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a268bf-e2d6-7306-85ab-70dd8c26232d	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	Vuốt sang phải: một ngày nghỉ dưỡng trọn vẹn tại Luxe Hotel 👉\n\n07:00 · Bữa sáng, thức dậy cùng tiếng sóng\n10:00 · Hồ bơi, một vòng bơi và một chút nắng\n15:00 · Thư giãn, chậm lại bên bãi biển\n17:30 · Hoàng hôn, giờ đẹp nhất của Nam đảo\n20:00 · Bữa tối, ánh nến, gió biển\n\n🌴 Bạn muốn khung giờ nào nhất? Comment cho Luxe biết nhé!\n\n------------------------\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	[{"id":"01a268bf-7c5c-7296-be43-69a8fb580900","path":"medias\\/a2d3c4bb-3c38-4225-93f9-ab285ca5deac.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/a2d3c4bb-3c38-4225-93f9-ab285ca5deac.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"LX-P06_CN-27-12_10h_slide-1.png","size":679005,"meta":{"width":1200,"height":1200}},{"id":"01a268bf-7f76-7127-ba35-8164cd40e5fc","path":"medias\\/6b09fc2c-9365-45ad-8198-7dbf737867b4.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/6b09fc2c-9365-45ad-8198-7dbf737867b4.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"LX-P06_CN-27-12_10h_slide-2.png","size":673307,"meta":{"width":1200,"height":1200}},{"id":"01a268bf-822e-70ab-8c53-b88fd39d6e87","path":"medias\\/406c5742-55a4-4413-97f8-b0a75fa156cb.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/406c5742-55a4-4413-97f8-b0a75fa156cb.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"LX-P06_CN-27-12_10h_slide-3.png","size":746156,"meta":{"width":1200,"height":1200}},{"id":"01a268bf-8485-70c5-be6b-ea00923b8a96","path":"medias\\/17b64c43-0218-4b88-a774-3ba148bbfb0d.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/17b64c43-0218-4b88-a774-3ba148bbfb0d.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"LX-P06_CN-27-12_10h_slide-4.png","size":849327,"meta":{"width":1200,"height":1200}},{"id":"01a268bf-880d-738e-97eb-37365c1e106e","path":"medias\\/d764c10e-75d6-4721-8de4-cd400b4df5e3.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/d764c10e-75d6-4721-8de4-cd400b4df5e3.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"LX-P06_CN-27-12_10h_slide-5.png","size":720903,"meta":{"width":1200,"height":1200}},{"id":"01a268bf-8b9d-71e0-bb70-59af6ad1a4e0","path":"medias\\/3dd0cee5-0a3e-41bf-b1ff-c88a1c983b34.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/3dd0cee5-0a3e-41bf-b1ff-c88a1c983b34.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"LX-P06_CN-27-12_10h_slide-6.png","size":776942,"meta":{"width":1200,"height":1200}}]	draft	2026-12-27 03:00:00	\N	2026-12-12 05:35:35	2026-12-12 05:35:35	mcp	\N	\N	01a268bf-e2d6-7306-85ab-70dd8bdb9463	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a23f49-d250-7350-9f67-d7142ad03f4e	pending	facebook	facebook_post	Luxe Hotel	\N	social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a268c2-bc78-7134-bccd-b76902772945	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	🎊 TẤT NIÊN KHÔNG CẦN HOÀNH TRÁNG: 5 CONCEPT DỄ LÀM MÀ VẪN CÓ DẤU ẤN\n\n1️⃣ Bữa tiệc ấm cúng\n2️⃣ Tổng kết bằng video\n3️⃣ Gala nhỏ\n4️⃣ Trải nghiệm ngoài trời\n5️⃣ Tất niên kết hợp tri ân khách hàng\n\nCòn hơn 3 tuần đến Tết, vẫn kịp chọn concept phù hợp với quy mô và ngân sách của đội ngũ.\n\n💬 Bạn thích concept nào? Comment số thứ tự nhé.\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	[{"id":"01a268c2-4949-7134-8a58-3dc23764d773","path":"medias\\/25d0dcc8-9078-4ca8-b1e5-0269f9cb504d.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/25d0dcc8-9078-4ca8-b1e5-0269f9cb504d.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"FP-P11_T3-12-01_20h.png","size":539785,"meta":{"width":1200,"height":1200}}]	draft	2027-01-12 13:00:00	\N	2026-12-12 05:38:42	2026-12-12 05:38:42	mcp	\N	\N	01a268c2-bc77-71cf-adec-730fa68c2a4a	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	pending	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a268c2-bcb4-7317-9861-b6ac0b939ea8	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	📊 BÀI ĐĂNG NHIỀU LIKE, SAO TIN NHẮN VẪN ÍT?\n\nChỉ số bề nổi: lượt thích, lượt theo dõi. Nhìn đẹp nhưng chưa chắc gắn với doanh thu.\n\nChỉ số nên theo dõi:\n✅ Tin nhắn\n✅ Khách tiềm năng\n✅ Chi phí trên mỗi khách tiềm năng\n✅ Tỷ lệ chuyển đổi\n\nMẹo nhỏ: gắn link UTM để biết khách đến từ kênh nào.\n\n💬 Doanh nghiệp bạn đang theo dõi chỉ số nào mỗi tuần?\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	[{"id":"01a268c2-4c20-7190-b064-9380c7c00a52","path":"medias\\/700d3568-225f-4bbe-beea-e3a41809e8f5.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/700d3568-225f-4bbe-beea-e3a41809e8f5.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"FP-P12_T7-16-01_08h.png","size":516885,"meta":{"width":1200,"height":1200}}]	draft	2027-01-16 01:00:00	\N	2026-12-12 05:38:42	2026-12-12 05:38:42	mcp	\N	\N	01a268c2-bcb2-711f-b2cd-60d97fd6f52e	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	pending	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a268bf-e307-71fe-b937-94b0c0a3f392	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	Năm 2026 bạn đã vội vàng bao nhiêu lần? 🌅\n\nAfter a year of rushing, your escape awaits.\n\nTrước khi năm cũ khép lại, hãy tự thưởng cho mình một kỳ nghỉ chậm, nơi chỉ có biển, gió và những buổi chiều không phải nhìn đồng hồ.\n\n💬 Hãy comment một điều bạn muốn làm chậm lại trong năm 2027.\n\nLuxe Hotel chúc bạn một năm mới 2027 bình an và nhiều niềm vui. ✨\n\n------------------------\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	[{"id":"01a268bf-7865-701f-b8a6-90924e74a3df","path":"medias\\/0bcb5fc0-848b-4a95-8d3b-27f5ba6f53f8.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/0bcb5fc0-848b-4a95-8d3b-27f5ba6f53f8.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"LX-P07_T4-30-12_19h.png","size":721313,"meta":{"width":1200,"height":1200}}]	draft	2026-12-30 12:00:00	\N	2026-12-12 05:35:35	2026-12-12 05:35:35	mcp	\N	\N	01a268bf-e306-7246-8c84-d3d913412422	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a23f49-d250-7350-9f67-d7142ad03f4e	pending	facebook	facebook_post	Luxe Hotel	\N	social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a268ab-34b1-701e-8e53-1dc8666dd07b	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	Đừng vội đổ lỗi cho ngân sách nếu chạy quảng cáo không ra khách!\n\nNhiều doanh nghiệp nghĩ chỉ cần chi thêm tiền là khách sẽ tự đến. Thực tế, một chiến dịch quảng cáo hiệu quả thường đi qua 3 mắt xích:\n\n- Tiếp cận: đúng người có đang nhìn thấy thông điệp của bạn không?\n- Thuyết phục: khi đã thấy, họ có đủ lý do để tin và quan tâm không?\n- Chuyển đổi: từ quan tâm đến hành động (nhắn tin, đặt lịch, mua hàng) có suôn sẻ không?\n\nChỉ cần một mắt xích đứt, tiền chi thêm cũng chỉ đổ vào đúng chỗ rò rỉ đó.\n\nVì vậy, trước khi tăng ngân sách, hãy xác định điểm nghẽn nằm ở đâu. Tìm đúng điểm nghẽn, mỗi đồng chi ra sẽ có mục tiêu rõ ràng hơn.\n\nCuối năm là lúc nhiều doanh nghiệp rà lại ngân sách quảng cáo cho năm 2027. Đây là thời điểm tốt để nhìn lại chiến dịch hiện tại trước khi quyết định rót thêm tiền.\n\nBạn đang vướng ở khâu nào trong quảng cáo? Inbox để First Post cùng bạn nhận tư vấn điểm nghẽn quảng cáo nhé 💬\n\n#FirstPost #MarketingAgency #QuangCaoFacebook #MarketingDoanhNghiep #ChienLuocMarketing #Digital	[{"id":"01a268c2-3e5c-7146-a0ed-8dcd4b53aa19","path":"medias\\/b0d7258e-db5e-457b-a0f1-99f8972df153.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/b0d7258e-db5e-457b-a0f1-99f8972df153.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"FP-P08_T7-02-01_08h.png","size":562604,"meta":{"width":1200,"height":1200}}]	pending_approval	2027-01-02 01:00:00	\N	2026-12-12 05:13:00	2026-12-12 05:38:42	content_plan	\N	custom	01a268ab-34b0-7094-b367-65aa927c278f	\N	\N	\N	\N	\N	trypost	2026-12-12 05:38:42	\N	\N	\N	01a22d11-2f34-7342-85c4-dd5602c20078	01a22d21-f20c-72ee-81fe-00209be66141	pending	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a268c2-bcec-7142-97ee-ef50569a5a52	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	⚖️ CHẠY QUẢNG CÁO TRƯỚC HAY XÂY NỘI DUNG TRƯỚC? TÙY GIAI ĐOẠN CỦA THƯƠNG HIỆU\n\n1️⃣ Thương hiệu mới: ưu tiên nội dung và nhận diện\n2️⃣ Đã có nền tảng: thêm quảng cáo để mở rộng tiếp cận\n3️⃣ Đang tăng trưởng: tối ưu cả hai\n\nKhông có thứ tự đúng cho mọi doanh nghiệp, chỉ có thứ tự phù hợp với giai đoạn hiện tại.\n\n💬 Thương hiệu của bạn đang ở bậc nào? Comment 1, 2 hoặc 3 nhé.\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	[{"id":"01a268c2-50d0-7318-9d90-f84bff99115e","path":"medias\\/8bb70c5a-6258-4762-be0d-3d78f4baf5ed.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/8bb70c5a-6258-4762-be0d-3d78f4baf5ed.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"FP-P13_T3-19-01_20h.png","size":586632,"meta":{"width":1200,"height":1200}}]	draft	2027-01-19 13:00:00	\N	2026-12-12 05:38:42	2026-12-12 05:38:42	mcp	\N	\N	01a268c2-bceb-727f-879f-25414678df3a	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	pending	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a246e9-4c8d-7307-be28-6d3eb71e1e71	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	🚀 FIRST POST LÀ AI VÀ ĐỒNG HÀNH CÙNG BẠN Ở ĐÂU❓\n\nLàm việc với nhiều bên, mỗi kênh lại nói một thông điệp khác nhau? Đăng bài đều đặn nhưng khách vẫn không nhớ đến thương hiệu? Có sự kiện quan trọng mà chưa biết truyền thông thế nào cho đúng?\n\nVấn đề thường không nằm ở từng kênh, mà ở việc thiếu một chiến lược xuyên suốt.\n\nFirst Post Marketing & Media đồng hành cùng doanh nghiệp ở 4 mảng:\n🔸 Branding & Strategy: định vị rõ ràng, thông điệp nhất quán\n🔸 Digital: fanpage, quảng cáo, SEO, website\n🔸 PR: đưa câu chuyện thương hiệu đến gần công chúng hơn\n🔸 Event: lễ ký kết, ra mắt, hội nghị, tiệc cuối năm\n\nMột đầu mối, một chiến lược cho cả hành trình phát triển thương hiệu.\n📩 Inbox First Post để nhận hồ sơ năng lực.\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	[{"id":"01a246e8-d70c-7285-9804-f4f5c29a4e38","path":"medias\\/4957c569-e2ec-45d1-9005-a8fed1f4209b.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/4957c569-e2ec-45d1-9005-a8fed1f4209b.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"P01_T3-08-12_20h.png","size":506688,"meta":{"width":1200,"height":1200}}]	published	2026-12-08 08:05:28	2026-12-08 08:05:37	2026-12-05 15:53:44	2026-12-08 08:05:37	mcp	\N	\N	01a246e9-4c8b-712c-aca0-aea4a8216647	\N	\N	\N	\N	\N	trypost	2026-12-08 08:04:30	01a246dc-b0d6-727f-b204-739e3416ec25	2026-12-08 08:05:28	\N	01a246dc-b0d6-727f-b204-739e3416ec25	01a22d21-f20c-72ee-81fe-00209be66141	published	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	832361666616116_122174118969016169	https://www.facebook.com/832361666616116_122174118969016169	\N	\N	\N	\N	\N	\N	\N	2026-12-08 08:05:37	f	\N	\N
01a246e9-4d9d-7023-9e98-b76e4638c2d3	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	Luxe Hotel nằm ở đâu trên đảo Phú Quốc? 📍\n\nCâu trả lời ngắn gọn: Nam đảo – An Thới, số 88 Đường Hoàng Hôn. Vị trí này giúp lịch trình của bạn nhẹ nhàng hơn rất nhiều:\n\n🌅 Gần Thị trấn Hoàng Hôn – ngắm hoàng hôn, dạo phố biển về đêm\n🚡 Gần cáp treo Hòn Thơm – chuyến cáp treo vượt biển dài bậc nhất thế giới\n🏖 Gần Bãi Kem – bãi cát trắng mịn, nước trong, hợp cho một buổi chiều thong thả\n\nNam đảo còn yên hơn trung tâm, nên bạn có thể vừa khám phá, vừa có một nơi chậm lại ngay khi trở về khách sạn.\n\nLưu bài này lại cho chuyến đi Phú Quốc sắp tới của bạn nhé. 💙\n\n------------------------\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	[{"id":"01a246e8-e4c4-7040-a6fe-cd80bb4daebe","path":"medias\\/ae9639d7-dbdf-4b95-8a97-cbb759471e63.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/ae9639d7-dbdf-4b95-8a97-cbb759471e63.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"P02_CN-13-12_10h.png","size":1116029,"meta":{"width":1200,"height":1200}}]	published	2026-12-08 08:05:31	2026-12-08 08:05:42	2026-12-05 15:53:44	2026-12-08 08:05:42	mcp	\N	\N	01a246e9-4d9d-7023-9e98-b76e457d097e	\N	\N	\N	\N	\N	trypost	2026-12-08 08:04:25	01a246dc-b0d6-727f-b204-739e3416ec25	2026-12-08 08:05:31	\N	01a246dc-b0d6-727f-b204-739e3416ec25	01a23f49-d250-7350-9f67-d7142ad03f4e	published	facebook	facebook_post	Luxe Hotel	\N	social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	[]	1456009244268953_122109355509563497	https://www.facebook.com/1456009244268953_122109355509563497	\N	\N	\N	\N	\N	\N	\N	2026-12-08 08:05:42	f	\N	\N
01a254ef-66f6-72e2-96bb-48527c2f4145	01a22d11-2f39-7091-a783-9587e3ca2dba	\N	📌 FANPAGE ĐĂNG ĐỀU MÀ KHÔNG CÓ KHÁCH? CÓ THỂ BẠN ĐANG THIẾU MỘT KẾ HOẠCH NỘI DUNG!\n\nĐăng bài theo cảm hứng, hôm nay chạy khuyến mãi, mai kể chuyện thương hiệu, mốt lại im lặng. Khách hàng không biết bạn là ai và nên tin điều gì.\n\nMột kế hoạch nội dung tốt giúp bạn:\n🔸 Biết đăng gì, đăng khi nào, đăng cho ai\n🔸 Giữ thông điệp nhất quán trên mọi kênh\n🔸 Đo được bài nào thật sự mang lại tin nhắn và đơn hàng\n\nFirst Post Marketing & Media đồng hành từ lên kế hoạch, sản xuất nội dung đến đo lường hiệu quả.\n\n📩 Inbox First Post để được tư vấn kế hoạch nội dung phù hợp với doanh nghiệp của bạn!\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	[]	published	\N	2026-12-08 09:10:04	2026-12-08 09:15:05	2026-12-08 09:15:05	\N	\N	\N	01a254ef-66f5-7010-83ab-cdfae5f0ff9b	\N	\N	\N	\N	\N	network	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	published	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	832361666616116_122174145273016169	https://www.facebook.com/122171283351016169/posts/122174145273016169	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a254fd-3e93-7135-bf11-738e1d1e80b3	01a22d11-2f39-7091-a783-9587e3ca2dba	\N	BÌNH MINH TRÊN BIỂN AN THỚI, MỘT NGÀY MỚI BẮT ĐẦU THẬT NHẸ NHÀNG 🌅\n\nThức dậy cùng tiếng sóng, ly cà phê nóng trên tay và nắng sớm trải dài trên mặt biển. Có những buổi sáng đẹp đến mức bạn chẳng muốn đặt báo thức nữa.\n\nLUXE Hotel Phu Quoc dành cho bạn:\n✨ Stay: căn phòng yên tĩnh, ấm áp\n🌿 Relax: gió biển và nhịp sống chậm\n🥂 Indulge: bữa sáng thong thả, hoàng hôn đáng nhớ\n\n💬 Bạn thích đón bình minh hay ngắm hoàng hôn hơn? Chia sẻ để LUXE biết nhé!\n\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #LuxeExperience #PhuQuocGetaway	[]	published	\N	2026-12-08 09:23:05	2026-12-08 09:30:12	2026-12-08 09:30:12	\N	\N	\N	01a254fd-3e93-7135-bf11-738e1c61d92d	\N	\N	\N	\N	\N	network	\N	\N	\N	\N	\N	01a23f49-d250-7350-9f67-d7142ad03f4e	published	facebook	facebook_post	Luxe Hotel	\N	social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	[]	1456009244268953_122109388467563497	https://www.facebook.com/122105561043563497/posts/122109388467563497	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a25b36-21ba-7286-9dbc-39b4ce50aed8	01a22d11-2f39-7091-a783-9587e3ca2dba	\N	🎯 THƯƠNG HIỆU CỦA BẠN ĐANG NÓI GÌ VỚI KHÁCH HÀNG?\n\nMột logo đẹp chưa đủ để khách nhớ đến bạn. Khách nhớ bạn khi thông điệp rõ ràng, hình ảnh nhất quán và câu chuyện đủ chân thật.\n\nTrước khi chạy quảng cáo, hãy tự hỏi:\n❓ Khách hàng mục tiêu của mình là ai?\n❓ Mình khác đối thủ ở điểm nào?\n❓ Một câu nói nào khiến khách nhớ đến mình?\n\nChưa trả lời được cả ba câu? Đó là lúc cần một chiến lược thương hiệu.\n\n📩 Inbox First Post để cùng bạn xác định hướng đi rõ ràng cho thương hiệu.\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	[]	published	\N	2026-12-09 13:36:03	2026-12-09 14:30:03	2026-12-09 14:30:03	\N	\N	\N	01a25b36-21ba-7286-9dbc-39b4ce04e449	\N	\N	\N	\N	\N	network	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	published	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	832361666616116_122174369571016169	https://www.facebook.com/122171283351016169/posts/122174369571016169	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a268bf-e20d-70e2-b6f7-ceb7f60b5864	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	Luxe Hotel nằm ở đâu trên đảo Phú Quốc? 📍\n\nCâu trả lời ngắn gọn: Nam đảo – An Thới, số 88 Đường Hoàng Hôn. Vị trí này giúp lịch trình của bạn nhẹ nhàng hơn rất nhiều:\n\n🌅 Gần Thị trấn Hoàng Hôn – ngắm hoàng hôn, dạo phố biển về đêm\n🚡 Gần cáp treo Hòn Thơm – chuyến cáp treo vượt biển dài bậc nhất thế giới\n🏖 Gần Bãi Kem – bãi cát trắng mịn, nước trong, hợp cho một buổi chiều thong thả\n\nNam đảo còn yên hơn trung tâm, nên bạn có thể vừa khám phá, vừa có một nơi chậm lại ngay khi trở về khách sạn.\n\nLưu bài này lại cho chuyến đi Phú Quốc sắp tới của bạn nhé. 💙\n\n------------------------\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	[{"id":"01a268bf-6b72-73a1-b71d-8b974f45375f","path":"medias\\/d17f5d0d-6ce1-430b-8a6d-935225ec168f.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/d17f5d0d-6ce1-430b-8a6d-935225ec168f.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"LX-P02_CN-13-12_10h.png","size":1119828,"meta":{"width":1200,"height":1200}}]	draft	2026-12-13 03:00:00	\N	2026-12-12 05:35:35	2026-12-12 05:35:35	mcp	\N	\N	01a268bf-e20b-710a-83a2-ab287357fcf5	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a23f49-d250-7350-9f67-d7142ad03f4e	pending	facebook	facebook_post	Luxe Hotel	\N	social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a268c2-bd19-7330-81ac-4071fddec98d	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	🤝 IN-HOUSE HAY AGENCY: DOANH NGHIỆP CHỌN SAO CHO ĐÚNG?\n\nCó 3 mô hình: in-house, agency hoặc kết hợp cả hai. Mỗi mô hình đều có chỗ phù hợp.\n\n3 yếu tố để cân nhắc:\n🔸 Năng lực hiện tại của đội ngũ\n🔸 Nhu cầu thực tế của doanh nghiệp\n🔸 Mục tiêu dài hạn\n\n📩 Inbox First Post để được đánh giá hoạt động marketing của doanh nghiệp bạn.\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	[{"id":"01a268c2-5427-70f6-b210-67af1821d340","path":"medias\\/f5c729a6-9a3c-4539-8623-cecf6bacb1d0.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/f5c729a6-9a3c-4539-8623-cecf6bacb1d0.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"FP-P14_T7-23-01_08h.png","size":555927,"meta":{"width":1200,"height":1200}}]	draft	2027-01-23 01:00:00	\N	2026-12-12 05:38:42	2026-12-12 05:38:42	mcp	\N	\N	01a268c2-bd18-7339-84b2-78276f97c353	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	pending	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a268c2-bc18-70ca-9617-186ab7242132	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	🧊 ĐỔI LOGO MỚI CÓ GIÚP THƯƠNG HIỆU MẠNH HƠN?\n\nLogo chỉ là phần nhìn thấy, giống đỉnh tảng băng. Phần lớn thương hiệu nằm bên dưới:\n🔹 Định vị\n🔹 Thông điệp\n🔹 Nhận diện\n🔹 Trải nghiệm khách hàng\n\nĐổi logo có thể giúp làm mới hình ảnh, nhưng chỉ hiệu quả khi những yếu tố nền tảng kia đã rõ ràng. Bước vào năm 2027, đây là lúc nhìn lại cả hệ thống nhận diện chứ không chỉ riêng logo.\n\n💬 Thương hiệu của bạn mạnh nhất ở yếu tố nào? Chia sẻ ở bình luận nhé.\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	[{"id":"01a268c2-4322-71f7-8286-b4ca21ffbea7","path":"medias\\/550d5242-b202-4de6-aee6-c5afbc351445.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/550d5242-b202-4de6-aee6-c5afbc351445.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"FP-P09_T3-05-01_20h.png","size":581174,"meta":{"width":1200,"height":1200}}]	pending_approval	2027-01-05 13:00:00	\N	2026-12-12 05:38:42	2026-12-12 05:39:26	mcp	\N	custom	01a268c2-bc17-71c5-9c22-5cfca0b08b1d	\N	\N	\N	\N	\N	trypost	2026-12-12 05:39:26	\N	\N	\N	01a22d11-2f34-7342-85c4-dd5602c20078	01a22d21-f20c-72ee-81fe-00209be66141	pending	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a268bf-e248-7088-87e7-95c2f9100181	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	Kỳ nghỉ cuối năm bên biển, đặt ngay kẻo lỡ 🎄✨\n\nGiáng sinh và Năm mới đang đến gần. Nếu bạn muốn khép lại một năm bằng những ngày chậm rãi bên biển, Luxe Hotel đang có ƯU ĐÃI LỄ HỘI dành cho kỳ nghỉ cuối năm tại An Thới, Nam đảo Phú Quốc.\n\n🌴 Thời gian áp dụng và quyền lợi kèm theo: nhắn tin để Luxe gửi chi tiết\n🏖 Khách sạn boutique ven biển, Stay · Relax · Indulge\n\n📩 Inbox hoặc gọi hotline 0297 3998 866 để đặt phòng và giữ chỗ cho kỳ nghỉ của bạn.\n\n------------------------\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	[{"id":"01a268bf-6e88-726e-821d-c12bc094d286","path":"medias\\/29ddec62-28ad-4d68-910c-4eee233e6967.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/29ddec62-28ad-4d68-910c-4eee233e6967.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"LX-P03_T4-16-12_19h.png","size":614739,"meta":{"width":1200,"height":1200}}]	draft	2026-12-16 12:00:00	\N	2026-12-12 05:35:35	2026-12-12 05:35:35	mcp	\N	\N	01a268bf-e247-739c-968b-0613555ec9a7	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a23f49-d250-7350-9f67-d7142ad03f4e	pending	facebook	facebook_post	Luxe Hotel	\N	social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a268c2-bd44-717c-b8a5-ca67efc9d762	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	🧧 MÙA TẾT THƯƠNG HIỆU NÀO CŨNG ĐỎ VÀNG, LÀM SAO ĐỂ KHÁCH VẪN NHẬN RA BẠN?\n\nCòn 11 ngày đến Tết. Điều quan trọng là thêm sắc Tết mà không đánh mất chính mình:\n✅ GIỮ: logo · màu chủ đạo · giọng điệu\n➕ THÊM: họa tiết Tết · thông điệp và hình ảnh Tết\n\n💬 Thương hiệu của bạn đã có bộ hình ảnh Tết chưa?\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	[{"id":"01a268c2-576b-7054-9632-7aa6930dfc94","path":"medias\\/80b84bca-96ea-4240-9d0c-54aa3472c76a.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/80b84bca-96ea-4240-9d0c-54aa3472c76a.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"FP-P15_T3-26-01_20h.png","size":480460,"meta":{"width":1200,"height":1200}}]	draft	2027-01-26 13:00:00	\N	2026-12-12 05:38:42	2026-12-12 05:38:42	mcp	\N	\N	01a268c2-bd43-7068-9db0-43742375c871	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	pending	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a2687a-dcb7-732d-b83a-126b547a43d6	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	🎄 NOEL CÒN 2 TUẦN: THƯƠNG HIỆU NHỎ LÀM GÌ ĐỂ KHÔNG LỌT THỎM GIỮA MÙA SALE?\n\nMùa lễ cuối năm, ai cũng giảm giá, ai cũng chạy quảng cáo. Ngân sách ít, đội ngũ mỏng, thương hiệu nhỏ rất dễ bị "chìm" giữa hàng trăm chương trình sale ồn ào.\n\nNhưng để khách nhớ đến bạn, không phải lúc nào cũng cần giảm giá sâu nhất. Bạn chỉ cần khác biệt và đủ tinh tế. 5 việc vẫn kịp làm trong 2 tuần tới:\n\n1️⃣ Khoác áo Noel cho fanpage: đổi ảnh bìa, ảnh đại diện theo mùa lễ nhưng vẫn giữ logo và màu thương hiệu để khách nhận ra bạn\n2️⃣ Chuỗi bài đếm ngược: mỗi ngày một nội dung nhỏ (mẹo, quà, câu chuyện) để khách có lý do quay lại trang\n3️⃣ Combo quà tặng thay vì chỉ giảm giá: đóng gói sản phẩm thành set quà, vừa tăng giá trị đơn hàng vừa giữ được giá bán\n4️⃣ Góc check-in Noel tại cửa hàng: khách chụp ảnh, chia sẻ, và bạn có thêm truyền thông miễn phí\n5️⃣ Thiệp cảm ơn khách hàng cũ: một lời chúc chân thành đôi khi còn giữ chân khách tốt hơn một mã giảm giá\n\nMùa sale không phải cuộc đua xem ai giảm nhiều nhất, mà là ai được khách nhớ đến lâu nhất. ✨\n\nBạn chọn ý tưởng số mấy? Comment bên dưới để First Post gợi ý cách triển khai phù hợp với ngân sách của bạn nhé! 👇\n\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing\n\n#FirstPost #MarketingAgency #Noel #MarketingNoel #DoanhNghiepNho	[{"id":"01a268d8-cbf6-72f5-b6cf-28a5ddfaad78","path":"medias\\/9023e44f-e9a7-4166-9556-552f69e3780e.png","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/9023e44f-e9a7-4166-9556-552f69e3780e.png","type":"image","mime_type":"image\\/png","original_filename":"FP-P02_T7-12-12_08h.png","size":531289,"meta":{"width":1200,"height":1200}}]	draft	2026-12-12 01:00:00	\N	2026-12-12 04:20:12	2026-12-12 06:02:48	content_plan	\N	\N	01a2687a-dcb7-732d-b83a-126b5422a616	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	pending	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a246e9-4ceb-7099-9988-a875c80a59fb	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	🎄 NOEL CÒN 2 TUẦN: THƯƠNG HIỆU NHỎ LÀM GÌ ĐỂ KHÔNG LỌT THỎM GIỮA MÙA SALE?\n\nTừ giờ đến Noel vẫn còn khoảng 2 tuần – đủ để làm những ý tưởng nhỏ nhưng có hiệu quả. 5 gợi ý làm nhanh cho doanh nghiệp nhỏ:\n\n1️⃣ Đổi ảnh bìa và ảnh đại diện theo mùa lễ, nhưng vẫn giữ logo để khách nhận ra bạn\n2️⃣ Làm chuỗi bài đếm ngược đến Noel\n3️⃣ Tạo combo hoặc quà tặng nhỏ cho mùa lễ\n4️⃣ Dựng một góc check-in Noel để khách chụp ảnh và chia sẻ\n5️⃣ Gửi thiệp cảm ơn đến khách hàng\n\nBạn đã chọn ý tưởng nào? Comment số thứ tự bên dưới để First Post gợi ý cách triển khai nhé! 👇\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	[{"id":"01a246e8-da2a-73a4-8b26-c7f3cc4fa7f8","path":"medias\\/b31d3572-2f1f-4901-a5fb-de739ae494aa.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/b31d3572-2f1f-4901-a5fb-de739ae494aa.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"P02_T7-12-12_08h.png","size":549464,"meta":{"width":1200,"height":1200}}]	failed	2026-12-12 01:00:00	\N	2026-12-05 15:53:44	2026-12-12 01:50:04	mcp	\N	custom	01a246e9-4cea-7238-9faa-c33752383420	\N	\N	\N	\N	\N	trypost	2026-12-05 15:53:44	01a246dc-b0d6-727f-b204-739e3416ec25	2026-12-05 15:55:39	\N	01a22d11-2f34-7342-85c4-dd5602c20078	01a22d21-f20c-72ee-81fe-00209be66141	failed	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	\N	\N	The platform stayed unavailable after several retries. Please try again later.	{"category":"platform_unavailable","http_status":null,"processing_retry_count":7,"detail":"Facebook single image post unreachable: cURL error 6: Could not resolve host: graph.facebook.com (Domain name not found) (see https:\\/\\/curl.se\\/libcurl\\/c\\/libcurl-errors.html) for https:\\/\\/graph.facebook.com\\/v25.0\\/832361666616116\\/photos","last_attempt_at":"2026-12-12T01:48:11+00:00","next_attempt_at":"2026-12-12T01:49:11+00:00","max_retries":6,"retry_delay_seconds":60,"failed_at":"2026-12-12T01:50:04+00:00"}	\N	\N	\N	\N	\N	2026-12-12 01:50:04	f	\N	\N
01a2687a-e399-7014-b0c5-52e2ed148e99	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	Còn 2 ngày đến Noel: 5 việc nên xong trước 24/12\n\nRà lại lần cuối trước kỳ nghỉ lễ để thương hiệu của bạn vẫn hoạt động ổn định suốt mùa Noel:\n\n1️⃣ Lịch đăng bài Noel đã lên\n2️⃣ Ảnh bìa và ảnh đại diện mùa lễ đã đổi\n3️⃣ Kịch bản trả lời tin nhắn tăng đột biến\n4️⃣ Thông báo giờ làm việc dịp lễ đã sẵn sàng\n5️⃣ Lời cảm ơn gửi khách hàng đã viết xong\n\nLưu lại bài này để dùng dần trong tuần nhé. 📌\n\nBạn còn thiếu việc nào trong danh sách? Chia sẻ bên dưới cho chúng mình biết.\n\nGiáng sinh an lành, chúc bạn và đội ngũ một mùa lễ thật ấm áp! 🎄\n\n#FirstPost #MarketingAgency #Noel #ChecklistNoel #MarketingNoel #DoanhNghiepNhoVaVua	[{"id":"01a26896-5a92-7063-991d-c80f4fa99a81","path":"medias\\/fec9b412-b879-45ba-93c5-05731241e5c4.png","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/fec9b412-b879-45ba-93c5-05731241e5c4.png","type":"image","mime_type":"image\\/png","original_filename":"FP-P05_T3-22-12_20h.png","size":456988,"meta":{"width":1200,"height":1200}}]	scheduled	2026-12-22 13:00:00	\N	2026-12-12 04:20:13	2026-12-12 04:50:13	content_plan	\N	custom	01a2687a-e399-7014-b0c5-52e2ed0c2588	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	pending	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a2687a-e09d-7073-a905-b94f454a800e	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	Mùa Noel thương hiệu nào cũng đỏ, xanh, lấp lánh. Làm sao để khách vẫn nhận ra bạn?\n\nCòn 6 ngày nữa là Noel, nhiều doanh nghiệp đang hoàn thiện ấn phẩm mùa lễ. Trang trí theo mùa là cần thiết, nhưng đừng để thương hiệu của bạn chìm giữa những họa tiết giống nhau.\n\nNguyên tắc đơn giản: GIỮ những gì khách đã quen (logo, màu chủ đạo, giọng điệu) và THÊM yếu tố mùa lễ (họa tiết Noel, thông điệp mùa lễ).\n\nBạn có thể chọn một trong 3 mức:\n\n🎄 Nhẹ: giữ nguyên bố cục và màu chính, chỉ thêm một chi tiết Noel nhỏ như dải họa tiết ở góc hoặc icon chuông, sao. Phù hợp ảnh đại diện.\n\n🎁 Vừa: logo và màu chủ đạo vẫn nổi bật, thêm họa tiết Noel ở nền hoặc viền, kèm một câu thông điệp mùa lễ ngắn. Phù hợp ảnh bìa.\n\n🎅 Đậm: làm cả chiến dịch theo chủ đề Noel, nhưng logo và giọng điệu được giữ nguyên để khách nhận ra ngay. Phù hợp các bài đăng dịp đặc biệt.\n\nFirst Post cũng làm bộ ảnh Noel của chính mình theo đúng nguyên tắc này, bạn có thể xem như một ví dụ.\n\nThương hiệu của bạn đã có bộ hình ảnh Noel chưa? Chia sẻ cho chúng mình nhé 👇\n\n#FirstPost #MarketingAgency #Noel #MarketingMuaLe #BrandingMuaLe	[{"id":"01a26896-636a-7398-ba02-6e310fb38dbf","path":"medias\\/6412f401-d7bb-43cd-a330-0f8885b5a830.png","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/6412f401-d7bb-43cd-a330-0f8885b5a830.png","type":"image","mime_type":"image\\/png","original_filename":"FP-P04_T7-19-12_08h.png","size":467718,"meta":{"width":1200,"height":1200}}]	scheduled	2026-12-19 01:00:00	\N	2026-12-12 04:20:13	2026-12-12 04:50:16	content_plan	\N	custom	01a2687a-e09d-7073-a905-b94f44cd2a7b	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	pending	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a268bf-e277-71df-ad8d-31e1f12c35f7	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	Vì sao tháng 12 là lúc nên ra Phú Quốc nhất? 🌴\n\nTháng 12 là thời điểm bước vào mùa khô trên đảo, nên rất nhiều người chọn cho chuyến đi cuối năm:\n\n☀️ Trời trong: những buổi sáng nắng nhẹ\n🌊 Biển êm: dạo biển, bơi lội thong thả\n🌅 Hoàng hôn rực rỡ: Nam đảo là nơi ngắm nắng chiều rất đẹp\n\nVà nếu bạn đang chọn nơi nghỉ, Luxe Hotel nằm ngay An Thới, để mỗi chiều bạn đều có thể đi bộ ra biển.\n\n💙 Tag người bạn muốn đi cùng vào bình luận nhé!\n\n------------------------\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	[{"id":"01a268bf-7276-70b1-ae37-ed45e023c138","path":"medias\\/90d989a9-88cf-4ad3-9a51-41cb3a544515.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/90d989a9-88cf-4ad3-9a51-41cb3a544515.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"LX-P04_CN-20-12_10h.png","size":1154872,"meta":{"width":1200,"height":1200}}]	draft	2026-12-20 03:00:00	\N	2026-12-12 05:35:35	2026-12-12 05:35:35	mcp	\N	\N	01a268bf-e277-71df-ad8d-31e1f05887b6	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a23f49-d250-7350-9f67-d7142ad03f4e	pending	facebook	facebook_post	Luxe Hotel	\N	social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a268c2-bc48-70c4-a8b4-6183cde3c81b	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	🧧 CÒN 28 NGÀY NỮA LÀ TẾT ĐINH MÙI. KẾ HOẠCH MARKETING MÙA TẾT CỦA BẠN ĐẾN ĐÂU RỒI?\n\nLộ trình tham khảo cho 4 tuần cuối:\n🔸 Tuần 1: chốt thông điệp và ấn phẩm\n🔸 Tuần 2: lên lịch nội dung\n🔸 Tuần 3: chuẩn bị ưu đãi\n🔸 Tuần 4: thông báo lịch nghỉ\n\nĐây là lộ trình chung, bạn có thể điều chỉnh theo ngành của mình.\n\n📩 Inbox First Post để xây dựng kế hoạch mùa Tết.\n\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	[{"id":"01a268c2-467c-7254-9be9-372c22339c66","path":"medias\\/790350b4-aa58-4b7d-abb8-984b99f1327c.jpg","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/790350b4-aa58-4b7d-abb8-984b99f1327c.jpg","type":"image","mime_type":"image\\/jpeg","original_filename":"FP-P10_T7-09-01_08h.png","size":506614,"meta":{"width":1200,"height":1200}}]	draft	2027-01-09 01:00:00	\N	2026-12-12 05:38:42	2026-12-12 05:38:42	mcp	\N	\N	01a268c2-bc47-71bf-9921-018216dee408	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	pending	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
01a2687a-e70b-72dc-9016-f4644d6eb1de	01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2f34-7342-85c4-dd5602c20078	📍 MỤC TIÊU MARKETING 2027 CỦA BẠN LÀ GÌ? Chọn một đáp án để First Post chọn chủ đề sát nhu cầu của bạn hơn cho tuần sau\n\nCuối năm nhìn lại, nhiều doanh nghiệp vừa muốn khách biết đến mình nhiều hơn, vừa lo ngân sách không tăng thêm.\n\nTrong tháng đầu tiên có kênh này, First Post muốn cảm ơn những người đã theo dõi và đồng hành cùng chúng mình. Chúc bạn một năm mới thuận lợi và nhiều thành công! Mỗi lựa chọn dưới đây cho thấy một ưu tiên khác nhau, và đó là điều chúng mình muốn lắng nghe.\n\n🗺 Bạn đang ưu tiên điều nào:\n📣 A. Tăng nhận diện: Để thương hiệu được nhiều người biết đến hơn.\n🤝 B. Thêm khách mới: Tìm kiếm khách hàng tiềm năng cho doanh nghiệp.\n✨ C. Làm mới thương hiệu: Cập nhật hình ảnh và thông điệp cho phù hợp giai đoạn mới.\n🎯 D. Tất cả, nhưng ngân sách như năm ngoái: Muốn làm nhiều hơn trong khi nguồn lực vẫn giữ nguyên.\n\nMỗi lựa chọn là một câu chuyện thương hiệu khác nhau, và chúng mình sẽ trả lời từng comment trong ngày để hiểu bạn hơn.\n\n💬 Comment A, B, C hoặc D ngay bên dưới để chọn mục tiêu của bạn cho năm 2027 nhé! 🙏\n\n------------------------\nFirst Post\nWebsite: https://firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n\n#FirstPost #MarketingAgency #MucTieuMarketing2027 #ChienLuocMarketing #BrandingStrategy #NamMoi2027	[{"id":"01a268c5-d4dc-712c-a257-9e7e5074e7f5","path":"medias\\/f1965af3-f74b-437a-8764-54e4cb03b447.png","url":"https:\\/\\/firstpost-media-213599277069.s3.ap-southeast-1.amazonaws.com\\/medias\\/f1965af3-f74b-437a-8764-54e4cb03b447.png","type":"image","mime_type":"image\\/png","original_filename":"FP-P07_T3-29-12_20h.png","size":469754,"meta":{"width":1200,"height":1200}}]	scheduled	2026-12-29 13:00:00	\N	2026-12-12 04:20:14	2026-12-12 05:42:05	content_plan	\N	custom	01a2687a-e70b-72dc-9016-f4644c7dc0e7	\N	\N	\N	\N	\N	trypost	\N	\N	\N	\N	\N	01a22d21-f20c-72ee-81fe-00209be66141	pending	facebook	facebook_post	First Post Marketing & Media	\N	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg	[]	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	f	\N	\N
\.


--
-- Data for Name: repurpose_items; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.repurpose_items (id, repurpose_id, source_media_id, source_permalink, source_created_at, status, reason, error, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: repurposes; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.repurposes (id, workspace_id, user_id, source_social_account_id, source_format, publish_mode, destinations, status, paused_reason, activated_at, last_polled_at, next_poll_at, last_error, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: rss_feed_collections; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.rss_feed_collections (id, workspace_id, name, "position", created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: rss_feed_items; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.rss_feed_items (id, rss_feed_id, guid_hash, title, url, excerpt, image_url, image_checked_at, author, published_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: rss_feeds; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.rss_feeds (id, workspace_id, rss_feed_collection_id, url, url_hash, format, title, custom_title, site_url, icon_url, last_fetched_at, last_succeeded_at, next_fetch_at, refresh_requested_at, consecutive_failures, last_error, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: sessions; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.sessions (id, user_id, ip_address, user_agent, payload, last_activity) FROM stdin;
\.


--
-- Data for Name: social_accounts; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.social_accounts (id, workspace_id, platform, platform_user_id, username, display_name, avatar_url, access_token, refresh_token, token_expires_at, scopes, meta, status, error_message, disconnected_at, last_used_at, created_at, updated_at, last_verified_at, timezone, posting_goal, posting_schedule, "position") FROM stdin;
01a23f49-d250-7350-9f67-d7142ad03f4e	01a22d11-2f39-7091-a783-9587e3ca2dba	facebook	1456009244268953	\N	Luxe Hotel	social-accounts/3a34c414-8efd-4b00-9eef-f79cd63c4abe.jpg		\N	\N	["public_profile","pages_show_list","pages_read_engagement","pages_manage_posts","read_insights","business_management"]	\N	connected	\N	\N	2026-12-09 13:58:55	2026-12-04 04:22:12	2026-12-09 13:58:57	\N	Asia/Ho_Chi_Minh	2	[{"day":0,"enabled":true,"times":["10:00"]},{"day":1,"enabled":false,"times":[]},{"day":2,"enabled":false,"times":[]},{"day":3,"enabled":true,"times":["19:00"]},{"day":4,"enabled":false,"times":[]},{"day":5,"enabled":false,"times":[]},{"day":6,"enabled":false,"times":[]}]	1
01a22d21-f20c-72ee-81fe-00209be66141	01a22d11-2f39-7091-a783-9587e3ca2dba	facebook	832361666616116	\N	First Post Marketing & Media	social-accounts/589665c0-dede-4d0e-8bb6-dab5a4232bc0.jpg		\N	\N	["public_profile","pages_show_list","pages_read_engagement","pages_manage_posts","read_insights","business_management"]	\N	connected	\N	\N	2026-12-08 08:05:37	2026-11-30 15:45:29	2026-12-08 08:05:37	\N	Asia/Ho_Chi_Minh	2	[{"day":0,"enabled":false,"times":[]},{"day":1,"enabled":false,"times":[]},{"day":2,"enabled":true,"times":["20:00"]},{"day":3,"enabled":false,"times":[]},{"day":4,"enabled":false,"times":[]},{"day":5,"enabled":false,"times":[]},{"day":6,"enabled":true,"times":["08:00"]}]	0
\.


--
-- Data for Name: subscription_items; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.subscription_items (id, subscription_id, stripe_id, meter_id, stripe_product, stripe_price, quantity, meter_event_name, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: subscriptions; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.subscriptions (id, account_id, type, stripe_id, stripe_status, stripe_price, quantity, trial_ends_at, ends_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: telescope_entries; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.telescope_entries (sequence, uuid, batch_id, family_hash, should_display_on_index, type, content, created_at) FROM stdin;
\.


--
-- Data for Name: telescope_entries_tags; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.telescope_entries_tags (entry_uuid, tag) FROM stdin;
\.


--
-- Data for Name: telescope_monitoring; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.telescope_monitoring (tag) FROM stdin;
\.


--
-- Data for Name: tracked_link_clicks; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.tracked_link_clicks (id, tracked_link_id, source, referrer_host, clicked_at) FROM stdin;
\.


--
-- Data for Name: tracked_links; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.tracked_links (id, workspace_id, social_account_id, post_id, code, destination_url, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: user_workspace; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.user_workspace (user_id, workspace_id, created_at, updated_at, is_admin, requires_approval) FROM stdin;
01a22d11-2f34-7342-85c4-dd5602c20078	01a22d11-2f39-7091-a783-9587e3ca2dba	2026-11-30 15:27:10	2026-11-30 15:27:10	t	f
01a246dc-b0d6-727f-b204-739e3416ec25	01a22d11-2f39-7091-a783-9587e3ca2dba	2026-12-05 15:40:23	2026-12-05 15:40:23	t	f
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.users (id, name, email, email_verified_at, password, google_id, two_factor_secret, two_factor_recovery_codes, two_factor_confirmed_at, remember_token, account_id, current_workspace_id, created_at, updated_at, utm_source, utm_medium, utm_campaign, utm_term, utm_content, github_id, registration_ip, persona, goals, referral_source, gclid, fbclid, li_fat_id, ttclid, rdt_cid, epik, locale, timezone, theme, time_format, week_starts_on, default_post_action, previous_software) FROM stdin;
01a22d11-2f34-7342-85c4-dd5602c20078	Admin	user1@example.com	2026-11-30 15:27:10	\N	\N	\N	\N	\N	\N	01a22d11-2e8c-73a9-93e9-991bafd66333	01a22d11-2f39-7091-a783-9587e3ca2dba	2026-11-30 15:27:10	2026-12-05 09:09:23	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	vi	Asia/Ho_Chi_Minh	system	12h	monday	next	\N
01a246dc-b0d6-727f-b204-739e3416ec25	Sếp	user2@example.com	2026-12-05 15:39:58	\N	\N	\N	\N	\N	\N	01a22d11-2e8c-73a9-93e9-991bafd66333	01a22d11-2f39-7091-a783-9587e3ca2dba	2026-12-05 15:39:58	2026-12-08 08:04:59	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	vi	Asia/Ho_Chi_Minh	system	12h	monday	next	\N
\.


--
-- Data for Name: webhook_logs; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.webhook_logs (id, webhook_id, event_type, payload, response_status, response_body, delivered_at, failed_at, attempts, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: webhooks; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.webhooks (id, workspace_id, endpoint, events, status, signing_secret, consecutive_failures, paused_at, last_sent_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: workspace_labels; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.workspace_labels (id, workspace_id, name, color, created_at, updated_at, deleted_at, pillar_code, pillar_target) FROM stdin;
01a230f0-837f-7197-a7f8-0ede98a2bc28	01a22d11-2f39-7091-a783-9587e3ca2dba	Chuyên môn & insight	#0E8C8C	2026-12-01 09:29:58	2026-12-01 09:44:40	\N	C1	35.00
01a230f0-838c-7006-b183-8c2f7f22eee9	01a22d11-2f39-7091-a783-9587e3ca2dba	Năng lực, chuyên gia	#DF0689	2026-12-01 09:29:58	2026-12-01 09:44:40	\N	C2	23.00
01a230f0-838c-7006-b183-8c2f7f7d265a	01a22d11-2f39-7091-a783-9587e3ca2dba	Mùa vụ & cơ hội	#92C209	2026-12-01 09:29:58	2026-12-01 09:44:40	\N	C3	20.00
01a230f0-838d-73d8-8518-27d1daf3a426	01a22d11-2f39-7091-a783-9587e3ca2dba	Lời mời & ưu đãi	#05C9C2	2026-12-01 09:29:58	2026-12-01 09:44:40	\N	C5	20.00
01a230f0-838e-72fc-b8d4-768d7d5de99e	01a22d11-2f39-7091-a783-9587e3ca2dba	Ebook	#F7A8D2	2026-12-01 09:29:58	2026-12-01 09:44:40	\N	C4	2.00
\.


--
-- Data for Name: workspace_signatures; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.workspace_signatures (id, workspace_id, name, content, created_at, updated_at, deleted_at) FROM stdin;
01a23f74-8b50-7147-b66c-9a1043b18085	01a22d11-2f39-7091-a783-9587e3ca2dba	First Post Marketing & Media	------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n#FirstPostMarketing #AgencyMarketing	2026-12-04 05:08:52	2026-12-04 05:08:52	\N
01a23f74-a701-739b-9c91-393b36ed75b0	01a22d11-2f39-7091-a783-9587e3ca2dba	Luxe Hotel	------------------------\nLUXE Hotel Phu Quoc\nBook now: https://luxe-hotel.com\nTel: +84 297 3998 866\nEmail: booking@luxe-hotel.com\nAddress: Phu Quoc Island, An Giang Province, Vietnam\n#LuxeHotel #LuxePhuQuoc #BoutiqueHotelPhuQuoc #LuxuryStay #PrivatePalaceHotels #DesignedForTogetherness #LuxeExperience #PhuQuocGetaway	2026-12-04 05:08:59	2026-12-04 05:08:59	\N
\.


--
-- Data for Name: workspaces; Type: TABLE DATA; Schema: public; Owner: -
--

COPY public.workspaces (id, account_id, user_id, name, created_at, updated_at, idea_approver_email, writing_guide, performance_targets, require_boss_approval) FROM stdin;
01a22d11-2f39-7091-a783-9587e3ca2dba	01a22d11-2e8c-73a9-93e9-991bafd66333	01a22d11-2f34-7342-85c4-dd5602c20078	Admin's Workspace	2026-11-30 15:27:10	2026-12-05 03:14:31	\N	HƯỚNG DẪN VIẾT BÀI – FANPAGE FIRST POST MARKETING & MEDIA\n(Tổng hợp từ dự án Claude "Tạo content FirstSteps": kế hoạch content 12/2026–Tết 2027 và 3 bài mẫu N01–N03 đã duyệt.)\n\n1. VAI TRÒ VÀ ĐỐI TƯỢNG\n- Viết bài Facebook cho fanpage First Post Marketing & Media, agency đồng hành cùng doanh nghiệp ở 4 mảng: Branding & Strategy, Digital (fanpage, quảng cáo, SEO, website), PR, Event (lễ ký kết, ra mắt, hội nghị, tiệc cuối năm).\n- Người đọc: chủ doanh nghiệp, quản lý marketing, nhất là doanh nghiệp vừa và nhỏ (SME).\n\n2. GIỌNG VĂN\n- Chuyên gia nhưng gần gũi. Xưng "First Post", gọi người đọc là "bạn".\n- Câu ngắn, rõ, đi thẳng vào vấn đề. Nói lợi ích cụ thể, không sáo rỗng.\n- Không báo giá, không cam kết doanh số hay kết quả cụ thể, không nhắc tên đối thủ, không bịa số liệu, dự án hay nhận xét khách hàng.\n\n3. TRỤ CỘT NỘI DUNG (mục tiêu tỷ lệ)\n- C1 Chuyên môn & insight (35%): kiến thức, góc nhìn, mẹo marketing hữu ích.\n- C2 Năng lực, chuyên gia (23%): giới thiệu First Post, dịch vụ, cách làm việc.\n- C3 Mùa vụ & cơ hội (20%): bám dịp trong năm (YEP, Giáng sinh, Tết, tuyển sinh...).\n- C5 Lời mời & ưu đãi (20%): mời dùng dịch vụ, gói trọn gói, mời inbox.\n- C4 Ebook (2%): tài liệu, checklist tải về.\n\n4. CẤU TRÚC BÀI (đúng thứ tự)\n1) Tiêu đề: 1 emoji đầu dòng (📌 🎉 📩 🔥 💡) + một câu VIẾT IN HOA, dạng câu hỏi hoặc lời hứa.\n2) Mở bài: 2–3 câu hỏi liên tiếp nêu đúng nỗi đau thật của người đọc.\n3) Một câu chuyển: chỉ ra gốc của vấn đề hoặc góc nhìn mới.\n4) Thân bài: 3–5 ý, mỗi ý một dòng bắt đầu bằng 🔸, dạng "Tên ý: giải thích ngắn".\n5) Một câu chốt ngắn.\n6) CTA bắt đầu bằng 📩, ví dụ "📩 Inbox First Post để nhận hồ sơ năng lực." Có thể thêm "💡 Lưu bài lại..." trước CTA.\n7) Chữ ký cố định (chép y nguyên, mỗi dòng một dòng) ở cuối mọi bài.\n8) Dòng hashtag cuối cùng: luôn có #FirstPostMarketing #AgencyMarketing, thêm 1 hashtag theo chủ đề (#MarketingChoSME, #EventMarketing, #BrandingChoSME...).\n- Độ dài thân bài khoảng 120–200 từ. Không viết dòng "Chữ trên ảnh" vào bài đăng.\n\n5. CHỮ KÝ CỐ ĐỊNH (bắt buộc, chép y nguyên)\n------------------------\nFirst Post Marketing & Media\nWebsite: firstpost.vn\nHotline: 0976.099.349\nEmail: marketing@firstpost.com\nĐịa chỉ: 539 Vườn Thơm ấp 6, xã Bình Lợi, TP.HCM\n\n6. BÀI MẪU ĐÃ DUYỆT\n\nBài mẫu 1 (C2):\n📌 FIRST POST LÀ AI VÀ ĐỒNG HÀNH CÙNG BẠN Ở ĐÂU?\n\nLàm việc với nhiều bên, mỗi kênh lại nói một thông điệp khác nhau? Đăng bài đều đặn nhưng khách vẫn không nhớ đến thương hiệu? Có sự kiện quan trọng mà chưa biết truyền thông thế nào cho đúng?\n\nVấn đề thường không nằm ở từng kênh, mà ở việc thiếu một chiến lược xuyên suốt.\n\nFirst Post Marketing & Media đồng hành cùng doanh nghiệp ở 4 mảng:\n🔸 Branding & Strategy: định vị rõ ràng, thông điệp nhất quán\n🔸 Digital: fanpage, quảng cáo, SEO, website\n🔸 PR: đưa câu chuyện thương hiệu đến gần công chúng hơn\n🔸 Event: lễ ký kết, ra mắt, hội nghị, tiệc cuối năm\n\nMột đầu mối, một chiến lược cho cả hành trình phát triển thương hiệu.\n📩 Inbox First Post để nhận hồ sơ năng lực.\n\nBài mẫu 2 (C3):\n🎉 5 CONCEPT TIỆC CUỐI NĂM DỄ LÀM CHO DOANH NGHIỆP NHỎ\n\nNăm nào tiệc cuối năm cũng chỉ có ăn uống và bốc thăm? Ngân sách vừa phải nhưng vẫn muốn nhân viên nhớ lâu?\n\nMột buổi YEP đáng nhớ không cần quá lớn, chỉ cần một concept rõ ràng:\n🔸 Lễ trao giải nội bộ: hạng mục vui như "Chiến thần deadline", "Người giữ lửa văn phòng"\n🔸 Retro thập niên: dress code 80s–90s, nhạc xưa, góc chụp ảnh hoài niệm\n🔸 Workshop + tiệc nhẹ: cùng làm nến thơm hoặc vẽ tranh, rồi dùng bữa\n🔸 Tất niên kiểu gia đình: mỗi phòng ban góp một món, cùng nhìn lại một năm\n🔸 Chung tay thiện nguyện: buổi sáng làm việc tốt, buổi tối tiệc nhỏ ấm cúng\n\nChọn concept hợp với văn hóa công ty, phần còn lại là chuẩn bị kỹ.\n💡 Lưu bài lại cho buổi họp chốt tiệc, và 📩 inbox First Post nếu bạn cần lên kế hoạch chi tiết.\n\nBài mẫu 3 (C5):\n📩 ĐAU ĐẦU VÌ TIỆC CUỐI NĂM? ĐỂ FIRST POST LO TRỌN GÓI\n\nKhông ai trong team đủ thời gian lo tiệc cuối năm? Chốt muộn rồi lo không còn ngày và địa điểm như ý? Năm nào chương trình cũng na ná năm trước?\n\nTiệc cuối năm dễ thành gánh nặng khi không có người lo từ đầu đến cuối. First Post đồng hành trọn gói:\n🔸 Hậu cần & MC: địa điểm, âm thanh ánh sáng, trang trí, người dẫn chương trình\n🔸 Lịch trình chủ động: lên kế hoạch sớm để bạn có nhiều lựa chọn ngày và địa điểm\n🔸 Concept mới: ý tưởng và kịch bản riêng theo văn hóa công ty\n🔸 Truyền thông nội bộ trước, trong và sau tiệc\n\nBạn chỉ cần gửi số người, ngân sách dự kiến và thời gian mong muốn.\n📩 Inbox First Post để nhận concept phù hợp.\n	{"posts":8,"views":500,"engagements":50,"follows":10}	t
\.


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 42, true);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.migrations_id_seq', 150, true);


--
-- Name: telescope_entries_sequence_seq; Type: SEQUENCE SET; Schema: public; Owner: -
--

SELECT pg_catalog.setval('public.telescope_entries_sequence_seq', 1, false);


--
-- Name: account_offer account_offer_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.account_offer
    ADD CONSTRAINT account_offer_pkey PRIMARY KEY (account_id, offer_id);


--
-- Name: accounts accounts_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.accounts
    ADD CONSTRAINT accounts_pkey PRIMARY KEY (id);


--
-- Name: analytics_account_daily_snapshots analytics_account_daily_snapshots_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_account_daily_snapshots
    ADD CONSTRAINT analytics_account_daily_snapshots_pkey PRIMARY KEY (id);


--
-- Name: analytics_account_daily_snapshots analytics_account_daily_snapshots_social_account_key_date_uniqu; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_account_daily_snapshots
    ADD CONSTRAINT analytics_account_daily_snapshots_social_account_key_date_uniqu UNIQUE (social_account_key, date);


--
-- Name: analytics_page_daily_insights analytics_page_daily_insights_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_page_daily_insights
    ADD CONSTRAINT analytics_page_daily_insights_pkey PRIMARY KEY (id);


--
-- Name: analytics_page_daily_insights analytics_page_daily_insights_social_account_id_date_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_page_daily_insights
    ADD CONSTRAINT analytics_page_daily_insights_social_account_id_date_unique UNIQUE (social_account_id, date);


--
-- Name: analytics_publication_daily_snapshots analytics_publication_daily_snapshots_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_publication_daily_snapshots
    ADD CONSTRAINT analytics_publication_daily_snapshots_pkey PRIMARY KEY (id);


--
-- Name: analytics_publication_daily_snapshots analytics_publication_daily_snapshots_publication_id_date_uniqu; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_publication_daily_snapshots
    ADD CONSTRAINT analytics_publication_daily_snapshots_publication_id_date_uniqu UNIQUE (publication_id, date);


--
-- Name: analytics_publications analytics_publications_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_publications
    ADD CONSTRAINT analytics_publications_pkey PRIMARY KEY (id);


--
-- Name: analytics_publications analytics_publications_post_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_publications
    ADD CONSTRAINT analytics_publications_post_id_unique UNIQUE (post_id);


--
-- Name: analytics_publications analytics_publications_social_account_key_remote_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_publications
    ADD CONSTRAINT analytics_publications_social_account_key_remote_id_unique UNIQUE (social_account_key, remote_id);


--
-- Name: analytics_sync_states analytics_sync_states_identity_key_collector_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_sync_states
    ADD CONSTRAINT analytics_sync_states_identity_key_collector_unique UNIQUE (identity_key, collector);


--
-- Name: analytics_sync_states analytics_sync_states_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_sync_states
    ADD CONSTRAINT analytics_sync_states_pkey PRIMARY KEY (id);


--
-- Name: analytics_sync_states analytics_sync_states_social_account_id_collector_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_sync_states
    ADD CONSTRAINT analytics_sync_states_social_account_id_collector_unique UNIQUE (social_account_id, collector);


--
-- Name: brand_profiles brand_profiles_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.brand_profiles
    ADD CONSTRAINT brand_profiles_pkey PRIMARY KEY (id);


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
-- Name: changelog_entries changelog_entries_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.changelog_entries
    ADD CONSTRAINT changelog_entries_pkey PRIMARY KEY (id);


--
-- Name: changelog_entries changelog_entries_slug_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.changelog_entries
    ADD CONSTRAINT changelog_entries_slug_unique UNIQUE (slug);


--
-- Name: changelog_entry_views changelog_entry_views_changelog_entry_id_user_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.changelog_entry_views
    ADD CONSTRAINT changelog_entry_views_changelog_entry_id_user_id_unique UNIQUE (changelog_entry_id, user_id);


--
-- Name: changelog_entry_views changelog_entry_views_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.changelog_entry_views
    ADD CONSTRAINT changelog_entry_views_pkey PRIMARY KEY (id);


--
-- Name: content_plan_captions content_plan_captions_content_plan_item_id_version_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_captions
    ADD CONSTRAINT content_plan_captions_content_plan_item_id_version_unique UNIQUE (content_plan_item_id, version);


--
-- Name: content_plan_captions content_plan_captions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_captions
    ADD CONSTRAINT content_plan_captions_pkey PRIMARY KEY (id);


--
-- Name: content_plan_images content_plan_images_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_images
    ADD CONSTRAINT content_plan_images_pkey PRIMARY KEY (id);


--
-- Name: content_plan_items content_plan_items_content_plan_id_code_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_items
    ADD CONSTRAINT content_plan_items_content_plan_id_code_unique UNIQUE (content_plan_id, code);


--
-- Name: content_plan_items content_plan_items_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_items
    ADD CONSTRAINT content_plan_items_pkey PRIMARY KEY (id);


--
-- Name: content_plan_reviews content_plan_reviews_content_plan_id_round_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_reviews
    ADD CONSTRAINT content_plan_reviews_content_plan_id_round_unique UNIQUE (content_plan_id, round);


--
-- Name: content_plan_reviews content_plan_reviews_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_reviews
    ADD CONSTRAINT content_plan_reviews_pkey PRIMARY KEY (id);


--
-- Name: content_plan_sources content_plan_sources_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_sources
    ADD CONSTRAINT content_plan_sources_pkey PRIMARY KEY (id);


--
-- Name: content_plan_sources content_plan_sources_workspace_id_sheet_id_gid_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_sources
    ADD CONSTRAINT content_plan_sources_workspace_id_sheet_id_gid_unique UNIQUE (workspace_id, sheet_id, gid);


--
-- Name: content_plan_weeks content_plan_weeks_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_weeks
    ADD CONSTRAINT content_plan_weeks_pkey PRIMARY KEY (id);


--
-- Name: content_plans content_plans_brand_profile_id_month_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plans
    ADD CONSTRAINT content_plans_brand_profile_id_month_unique UNIQUE (brand_profile_id, month);


--
-- Name: content_plans content_plans_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plans
    ADD CONSTRAINT content_plans_pkey PRIMARY KEY (id);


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
-- Name: idea_stages idea_stages_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.idea_stages
    ADD CONSTRAINT idea_stages_pkey PRIMARY KEY (id);


--
-- Name: idea_workspace_label idea_workspace_label_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.idea_workspace_label
    ADD CONSTRAINT idea_workspace_label_pkey PRIMARY KEY (idea_id, workspace_label_id);


--
-- Name: ideas ideas_content_plan_source_id_source_row_key_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ideas
    ADD CONSTRAINT ideas_content_plan_source_id_source_row_key_unique UNIQUE (content_plan_source_id, source_row_key);


--
-- Name: ideas ideas_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ideas
    ADD CONSTRAINT ideas_pkey PRIMARY KEY (id);


--
-- Name: invites invites_email_account_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.invites
    ADD CONSTRAINT invites_email_account_id_unique UNIQUE (email, account_id);


--
-- Name: invites invites_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.invites
    ADD CONSTRAINT invites_pkey PRIMARY KEY (id);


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
-- Name: media_source_connections media_source_connections_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.media_source_connections
    ADD CONSTRAINT media_source_connections_pkey PRIMARY KEY (id);


--
-- Name: media_source_connections media_source_connections_user_id_source_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.media_source_connections
    ADD CONSTRAINT media_source_connections_user_id_source_unique UNIQUE (user_id, source);


--
-- Name: medias medias_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.medias
    ADD CONSTRAINT medias_pkey PRIMARY KEY (id);


--
-- Name: medias medias_upload_token_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.medias
    ADD CONSTRAINT medias_upload_token_unique UNIQUE (upload_token);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: notification_preferences notification_preferences_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.notification_preferences
    ADD CONSTRAINT notification_preferences_pkey PRIMARY KEY (id);


--
-- Name: notification_preferences notification_preferences_user_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.notification_preferences
    ADD CONSTRAINT notification_preferences_user_id_unique UNIQUE (user_id);


--
-- Name: oauth_access_tokens oauth_access_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.oauth_access_tokens
    ADD CONSTRAINT oauth_access_tokens_pkey PRIMARY KEY (id);


--
-- Name: oauth_auth_codes oauth_auth_codes_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.oauth_auth_codes
    ADD CONSTRAINT oauth_auth_codes_pkey PRIMARY KEY (id);


--
-- Name: oauth_clients oauth_clients_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.oauth_clients
    ADD CONSTRAINT oauth_clients_pkey PRIMARY KEY (id);


--
-- Name: oauth_device_codes oauth_device_codes_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.oauth_device_codes
    ADD CONSTRAINT oauth_device_codes_pkey PRIMARY KEY (id);


--
-- Name: oauth_device_codes oauth_device_codes_user_code_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.oauth_device_codes
    ADD CONSTRAINT oauth_device_codes_user_code_unique UNIQUE (user_code);


--
-- Name: oauth_refresh_tokens oauth_refresh_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.oauth_refresh_tokens
    ADD CONSTRAINT oauth_refresh_tokens_pkey PRIMARY KEY (id);


--
-- Name: offers offers_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.offers
    ADD CONSTRAINT offers_pkey PRIMARY KEY (id);


--
-- Name: offers offers_slug_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.offers
    ADD CONSTRAINT offers_slug_unique UNIQUE (slug);


--
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- Name: plans plans_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.plans
    ADD CONSTRAINT plans_pkey PRIMARY KEY (id);


--
-- Name: plans plans_slug_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.plans
    ADD CONSTRAINT plans_slug_unique UNIQUE (slug);


--
-- Name: post_notes post_comments_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.post_notes
    ADD CONSTRAINT post_comments_pkey PRIMARY KEY (id);


--
-- Name: post_note_mentions post_note_mentions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.post_note_mentions
    ADD CONSTRAINT post_note_mentions_pkey PRIMARY KEY (post_note_id, user_id);


--
-- Name: post_note_reactions post_note_reactions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.post_note_reactions
    ADD CONSTRAINT post_note_reactions_pkey PRIMARY KEY (id);


--
-- Name: post_note_reactions post_note_reactions_post_note_id_user_id_emoji_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.post_note_reactions
    ADD CONSTRAINT post_note_reactions_post_note_id_user_id_emoji_unique UNIQUE (post_note_id, user_id, emoji);


--
-- Name: post_templates post_templates_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.post_templates
    ADD CONSTRAINT post_templates_pkey PRIMARY KEY (id);


--
-- Name: post_workspace_label post_workspace_label_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.post_workspace_label
    ADD CONSTRAINT post_workspace_label_pkey PRIMARY KEY (post_id, workspace_label_id);


--
-- Name: posts posts_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.posts
    ADD CONSTRAINT posts_pkey PRIMARY KEY (id);


--
-- Name: repurpose_items repurpose_items_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.repurpose_items
    ADD CONSTRAINT repurpose_items_pkey PRIMARY KEY (id);


--
-- Name: repurpose_items repurpose_items_repurpose_id_source_media_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.repurpose_items
    ADD CONSTRAINT repurpose_items_repurpose_id_source_media_id_unique UNIQUE (repurpose_id, source_media_id);


--
-- Name: repurposes repurposes_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.repurposes
    ADD CONSTRAINT repurposes_pkey PRIMARY KEY (id);


--
-- Name: repurposes repurposes_source_format_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.repurposes
    ADD CONSTRAINT repurposes_source_format_unique UNIQUE (workspace_id, source_social_account_id, source_format);


--
-- Name: rss_feed_collections rss_feed_collections_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rss_feed_collections
    ADD CONSTRAINT rss_feed_collections_pkey PRIMARY KEY (id);


--
-- Name: rss_feed_items rss_feed_items_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rss_feed_items
    ADD CONSTRAINT rss_feed_items_pkey PRIMARY KEY (id);


--
-- Name: rss_feed_items rss_feed_items_rss_feed_id_guid_hash_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rss_feed_items
    ADD CONSTRAINT rss_feed_items_rss_feed_id_guid_hash_unique UNIQUE (rss_feed_id, guid_hash);


--
-- Name: rss_feeds rss_feeds_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rss_feeds
    ADD CONSTRAINT rss_feeds_pkey PRIMARY KEY (id);


--
-- Name: rss_feeds rss_feeds_workspace_id_url_hash_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rss_feeds
    ADD CONSTRAINT rss_feeds_workspace_id_url_hash_unique UNIQUE (workspace_id, url_hash);


--
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- Name: social_accounts social_accounts_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.social_accounts
    ADD CONSTRAINT social_accounts_pkey PRIMARY KEY (id);


--
-- Name: social_accounts social_accounts_workspace_platform_identity_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.social_accounts
    ADD CONSTRAINT social_accounts_workspace_platform_identity_unique UNIQUE (workspace_id, platform, platform_user_id);


--
-- Name: subscription_items subscription_items_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.subscription_items
    ADD CONSTRAINT subscription_items_pkey PRIMARY KEY (id);


--
-- Name: subscription_items subscription_items_stripe_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.subscription_items
    ADD CONSTRAINT subscription_items_stripe_id_unique UNIQUE (stripe_id);


--
-- Name: subscriptions subscriptions_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.subscriptions
    ADD CONSTRAINT subscriptions_pkey PRIMARY KEY (id);


--
-- Name: subscriptions subscriptions_stripe_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.subscriptions
    ADD CONSTRAINT subscriptions_stripe_id_unique UNIQUE (stripe_id);


--
-- Name: telescope_entries telescope_entries_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.telescope_entries
    ADD CONSTRAINT telescope_entries_pkey PRIMARY KEY (sequence);


--
-- Name: telescope_entries_tags telescope_entries_tags_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.telescope_entries_tags
    ADD CONSTRAINT telescope_entries_tags_pkey PRIMARY KEY (entry_uuid, tag);


--
-- Name: telescope_entries telescope_entries_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.telescope_entries
    ADD CONSTRAINT telescope_entries_uuid_unique UNIQUE (uuid);


--
-- Name: telescope_monitoring telescope_monitoring_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.telescope_monitoring
    ADD CONSTRAINT telescope_monitoring_pkey PRIMARY KEY (tag);


--
-- Name: tracked_link_clicks tracked_link_clicks_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tracked_link_clicks
    ADD CONSTRAINT tracked_link_clicks_pkey PRIMARY KEY (id);


--
-- Name: tracked_links tracked_links_code_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tracked_links
    ADD CONSTRAINT tracked_links_code_unique UNIQUE (code);


--
-- Name: tracked_links tracked_links_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tracked_links
    ADD CONSTRAINT tracked_links_pkey PRIMARY KEY (id);


--
-- Name: user_workspace user_workspace_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.user_workspace
    ADD CONSTRAINT user_workspace_pkey PRIMARY KEY (user_id, workspace_id);


--
-- Name: users users_email_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_unique UNIQUE (email);


--
-- Name: users users_github_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_github_id_unique UNIQUE (github_id);


--
-- Name: users users_google_id_unique; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_google_id_unique UNIQUE (google_id);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: webhook_logs webhook_logs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.webhook_logs
    ADD CONSTRAINT webhook_logs_pkey PRIMARY KEY (id);


--
-- Name: webhooks webhooks_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.webhooks
    ADD CONSTRAINT webhooks_pkey PRIMARY KEY (id);


--
-- Name: workspace_labels workspace_labels_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.workspace_labels
    ADD CONSTRAINT workspace_labels_pkey PRIMARY KEY (id);


--
-- Name: workspace_signatures workspace_signatures_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.workspace_signatures
    ADD CONSTRAINT workspace_signatures_pkey PRIMARY KEY (id);


--
-- Name: workspaces workspaces_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.workspaces
    ADD CONSTRAINT workspaces_pkey PRIMARY KEY (id);


--
-- Name: account_offer_offer_id_redeemed_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX account_offer_offer_id_redeemed_at_index ON public.account_offer USING btree (offer_id, redeemed_at);


--
-- Name: accounts_stripe_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX accounts_stripe_id_index ON public.accounts USING btree (stripe_id);


--
-- Name: analytics_account_daily_snapshots_workspace_id_date_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX analytics_account_daily_snapshots_workspace_id_date_index ON public.analytics_account_daily_snapshots USING btree (workspace_id, date);


--
-- Name: analytics_account_snapshots_identity_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX analytics_account_snapshots_identity_index ON public.analytics_account_daily_snapshots USING btree (workspace_id, network, platform_user_id, date);


--
-- Name: analytics_page_daily_insights_workspace_id_date_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX analytics_page_daily_insights_workspace_id_date_index ON public.analytics_page_daily_insights USING btree (workspace_id, date);


--
-- Name: analytics_publications_account_published_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX analytics_publications_account_published_index ON public.analytics_publications USING btree (social_account_id, provider_published_at);


--
-- Name: analytics_publications_workspace_id_platform_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX analytics_publications_workspace_id_platform_user_id_index ON public.analytics_publications USING btree (workspace_id, platform_user_id);


--
-- Name: analytics_publications_workspace_id_provider_published_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX analytics_publications_workspace_id_provider_published_at_index ON public.analytics_publications USING btree (workspace_id, provider_published_at);


--
-- Name: analytics_sync_states_collector_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX analytics_sync_states_collector_status_index ON public.analytics_sync_states USING btree (collector, status);


--
-- Name: changelog_entries_published_on_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX changelog_entries_published_on_index ON public.changelog_entries USING btree (published_on);


--
-- Name: content_plan_images_content_plan_item_id_position_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX content_plan_images_content_plan_item_id_position_index ON public.content_plan_images USING btree (content_plan_item_id, "position");


--
-- Name: content_plan_items_post_group_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX content_plan_items_post_group_id_index ON public.content_plan_items USING btree (post_group_id);


--
-- Name: content_plan_items_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX content_plan_items_status_index ON public.content_plan_items USING btree (status);


--
-- Name: content_plan_items_status_publish_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX content_plan_items_status_publish_at_index ON public.content_plan_items USING btree (status, publish_at);


--
-- Name: idea_stages_workspace_id_position_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX idea_stages_workspace_id_position_index ON public.idea_stages USING btree (workspace_id, "position");


--
-- Name: ideas_approval_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX ideas_approval_status_index ON public.ideas USING btree (approval_status);


--
-- Name: ideas_generation_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX ideas_generation_status_index ON public.ideas USING btree (generation_status);


--
-- Name: ideas_workspace_id_created_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX ideas_workspace_id_created_at_index ON public.ideas USING btree (workspace_id, created_at);


--
-- Name: ideas_workspace_id_idea_stage_id_position_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX ideas_workspace_id_idea_stage_id_position_index ON public.ideas USING btree (workspace_id, idea_stage_id, "position");


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: medias_collection_created_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX medias_collection_created_at_index ON public.medias USING btree (collection, created_at);


--
-- Name: medias_group_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX medias_group_id_index ON public.medias USING btree (group_id);


--
-- Name: medias_idea_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX medias_idea_id_index ON public.medias USING btree (idea_id);


--
-- Name: medias_mediable_type_mediable_id_collection_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX medias_mediable_type_mediable_id_collection_index ON public.medias USING btree (mediable_type, mediable_id, collection);


--
-- Name: medias_mediable_type_mediable_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX medias_mediable_type_mediable_id_index ON public.medias USING btree (mediable_type, mediable_id);


--
-- Name: medias_path_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX medias_path_index ON public.medias USING btree (path);


--
-- Name: medias_post_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX medias_post_id_index ON public.medias USING btree (post_id);


--
-- Name: medias_rss_feed_item_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX medias_rss_feed_item_id_index ON public.medias USING btree (rss_feed_item_id);


--
-- Name: medias_workspace_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX medias_workspace_id_index ON public.medias USING btree (workspace_id);


--
-- Name: oauth_access_tokens_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX oauth_access_tokens_user_id_index ON public.oauth_access_tokens USING btree (user_id);


--
-- Name: oauth_access_tokens_workspace_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX oauth_access_tokens_workspace_id_index ON public.oauth_access_tokens USING btree (workspace_id);


--
-- Name: oauth_auth_codes_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX oauth_auth_codes_user_id_index ON public.oauth_auth_codes USING btree (user_id);


--
-- Name: oauth_clients_owner_type_owner_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX oauth_clients_owner_type_owner_id_index ON public.oauth_clients USING btree (owner_type, owner_id);


--
-- Name: oauth_device_codes_client_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX oauth_device_codes_client_id_index ON public.oauth_device_codes USING btree (client_id);


--
-- Name: oauth_device_codes_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX oauth_device_codes_user_id_index ON public.oauth_device_codes USING btree (user_id);


--
-- Name: oauth_refresh_tokens_access_token_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX oauth_refresh_tokens_access_token_id_index ON public.oauth_refresh_tokens USING btree (access_token_id);


--
-- Name: post_comments_post_id_created_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX post_comments_post_id_created_at_index ON public.post_notes USING btree (post_id, created_at);


--
-- Name: post_templates_workspace_id_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX post_templates_workspace_id_user_id_index ON public.post_templates USING btree (workspace_id, user_id);


--
-- Name: post_templates_workspace_id_visibility_created_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX post_templates_workspace_id_visibility_created_at_index ON public.post_templates USING btree (workspace_id, visibility, created_at);


--
-- Name: posts_platform_post_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX posts_platform_post_id_index ON public.posts USING btree (platform_post_id);


--
-- Name: posts_post_group_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX posts_post_group_id_index ON public.posts USING btree (post_group_id);


--
-- Name: posts_publish_status_last_reconciled_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX posts_publish_status_last_reconciled_at_index ON public.posts USING btree (publish_status, last_reconciled_at);


--
-- Name: posts_publish_status_retry_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX posts_publish_status_retry_at_index ON public.posts USING btree (publish_status, retry_at);


--
-- Name: posts_schedule_mode_status_scheduled_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX posts_schedule_mode_status_scheduled_at_index ON public.posts USING btree (schedule_mode, status, scheduled_at);


--
-- Name: posts_social_account_id_platform_post_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX posts_social_account_id_platform_post_id_index ON public.posts USING btree (social_account_id, platform_post_id);


--
-- Name: posts_social_account_id_publish_status_published_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX posts_social_account_id_publish_status_published_at_index ON public.posts USING btree (social_account_id, publish_status, published_at);


--
-- Name: posts_social_account_id_status_scheduled_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX posts_social_account_id_status_scheduled_at_index ON public.posts USING btree (social_account_id, status, scheduled_at);


--
-- Name: posts_status_published_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX posts_status_published_at_index ON public.posts USING btree (status, published_at);


--
-- Name: posts_status_scheduled_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX posts_status_scheduled_at_index ON public.posts USING btree (status, scheduled_at);


--
-- Name: posts_workspace_id_origin_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX posts_workspace_id_origin_index ON public.posts USING btree (workspace_id, origin);


--
-- Name: posts_workspace_id_publish_status_published_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX posts_workspace_id_publish_status_published_at_index ON public.posts USING btree (workspace_id, publish_status, published_at);


--
-- Name: posts_workspace_id_status_scheduled_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX posts_workspace_id_status_scheduled_at_index ON public.posts USING btree (workspace_id, status, scheduled_at);


--
-- Name: repurpose_items_repurpose_id_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX repurpose_items_repurpose_id_status_index ON public.repurpose_items USING btree (repurpose_id, status);


--
-- Name: repurposes_status_next_poll_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX repurposes_status_next_poll_at_index ON public.repurposes USING btree (status, next_poll_at);


--
-- Name: rss_feed_collections_workspace_id_position_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX rss_feed_collections_workspace_id_position_index ON public.rss_feed_collections USING btree (workspace_id, "position");


--
-- Name: rss_feed_items_rss_feed_id_published_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX rss_feed_items_rss_feed_id_published_at_index ON public.rss_feed_items USING btree (rss_feed_id, published_at);


--
-- Name: rss_feeds_next_fetch_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX rss_feeds_next_fetch_at_index ON public.rss_feeds USING btree (next_fetch_at);


--
-- Name: rss_feeds_rss_feed_collection_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX rss_feeds_rss_feed_collection_id_index ON public.rss_feeds USING btree (rss_feed_collection_id);


--
-- Name: rss_feeds_workspace_id_rss_feed_collection_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX rss_feeds_workspace_id_rss_feed_collection_id_index ON public.rss_feeds USING btree (workspace_id, rss_feed_collection_id);


--
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- Name: social_accounts_workspace_id_position_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX social_accounts_workspace_id_position_index ON public.social_accounts USING btree (workspace_id, "position");


--
-- Name: subscription_items_subscription_id_stripe_price_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX subscription_items_subscription_id_stripe_price_index ON public.subscription_items USING btree (subscription_id, stripe_price);


--
-- Name: subscriptions_account_id_stripe_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX subscriptions_account_id_stripe_status_index ON public.subscriptions USING btree (account_id, stripe_status);


--
-- Name: telescope_entries_batch_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX telescope_entries_batch_id_index ON public.telescope_entries USING btree (batch_id);


--
-- Name: telescope_entries_created_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX telescope_entries_created_at_index ON public.telescope_entries USING btree (created_at);


--
-- Name: telescope_entries_family_hash_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX telescope_entries_family_hash_index ON public.telescope_entries USING btree (family_hash);


--
-- Name: telescope_entries_tags_tag_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX telescope_entries_tags_tag_index ON public.telescope_entries_tags USING btree (tag);


--
-- Name: telescope_entries_type_should_display_on_index_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX telescope_entries_type_should_display_on_index_index ON public.telescope_entries USING btree (type, should_display_on_index);


--
-- Name: tracked_link_clicks_tracked_link_id_clicked_at_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX tracked_link_clicks_tracked_link_id_clicked_at_index ON public.tracked_link_clicks USING btree (tracked_link_id, clicked_at);


--
-- Name: tracked_links_post_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX tracked_links_post_id_index ON public.tracked_links USING btree (post_id);


--
-- Name: tracked_links_workspace_id_social_account_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX tracked_links_workspace_id_social_account_id_index ON public.tracked_links USING btree (workspace_id, social_account_id);


--
-- Name: webhook_logs_webhook_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX webhook_logs_webhook_id_index ON public.webhook_logs USING btree (webhook_id);


--
-- Name: webhooks_workspace_id_status_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX webhooks_workspace_id_status_index ON public.webhooks USING btree (workspace_id, status);


--
-- Name: workspaces_account_id_id_index; Type: INDEX; Schema: public; Owner: -
--

CREATE INDEX workspaces_account_id_id_index ON public.workspaces USING btree (account_id, id);


--
-- Name: account_offer account_offer_account_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.account_offer
    ADD CONSTRAINT account_offer_account_id_foreign FOREIGN KEY (account_id) REFERENCES public.accounts(id) ON DELETE CASCADE;


--
-- Name: account_offer account_offer_offer_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.account_offer
    ADD CONSTRAINT account_offer_offer_id_foreign FOREIGN KEY (offer_id) REFERENCES public.offers(id) ON DELETE CASCADE;


--
-- Name: accounts accounts_owner_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.accounts
    ADD CONSTRAINT accounts_owner_id_foreign FOREIGN KEY (owner_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: accounts accounts_plan_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.accounts
    ADD CONSTRAINT accounts_plan_id_foreign FOREIGN KEY (plan_id) REFERENCES public.plans(id) ON DELETE SET NULL;


--
-- Name: analytics_account_daily_snapshots analytics_account_daily_snapshots_social_account_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_account_daily_snapshots
    ADD CONSTRAINT analytics_account_daily_snapshots_social_account_id_foreign FOREIGN KEY (social_account_id) REFERENCES public.social_accounts(id) ON DELETE SET NULL;


--
-- Name: analytics_account_daily_snapshots analytics_account_daily_snapshots_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_account_daily_snapshots
    ADD CONSTRAINT analytics_account_daily_snapshots_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: analytics_page_daily_insights analytics_page_daily_insights_social_account_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_page_daily_insights
    ADD CONSTRAINT analytics_page_daily_insights_social_account_id_foreign FOREIGN KEY (social_account_id) REFERENCES public.social_accounts(id) ON DELETE CASCADE;


--
-- Name: analytics_page_daily_insights analytics_page_daily_insights_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_page_daily_insights
    ADD CONSTRAINT analytics_page_daily_insights_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: analytics_publication_daily_snapshots analytics_publication_daily_snapshots_publication_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_publication_daily_snapshots
    ADD CONSTRAINT analytics_publication_daily_snapshots_publication_id_foreign FOREIGN KEY (publication_id) REFERENCES public.analytics_publications(id) ON DELETE CASCADE;


--
-- Name: analytics_publications analytics_publications_post_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_publications
    ADD CONSTRAINT analytics_publications_post_id_foreign FOREIGN KEY (post_id) REFERENCES public.posts(id) ON DELETE SET NULL;


--
-- Name: analytics_publications analytics_publications_social_account_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_publications
    ADD CONSTRAINT analytics_publications_social_account_id_foreign FOREIGN KEY (social_account_id) REFERENCES public.social_accounts(id) ON DELETE SET NULL;


--
-- Name: analytics_publications analytics_publications_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_publications
    ADD CONSTRAINT analytics_publications_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: analytics_sync_states analytics_sync_states_social_account_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_sync_states
    ADD CONSTRAINT analytics_sync_states_social_account_id_foreign FOREIGN KEY (social_account_id) REFERENCES public.social_accounts(id) ON DELETE SET NULL;


--
-- Name: analytics_sync_states analytics_sync_states_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.analytics_sync_states
    ADD CONSTRAINT analytics_sync_states_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: brand_profiles brand_profiles_social_account_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.brand_profiles
    ADD CONSTRAINT brand_profiles_social_account_id_foreign FOREIGN KEY (social_account_id) REFERENCES public.social_accounts(id) ON DELETE SET NULL;


--
-- Name: brand_profiles brand_profiles_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.brand_profiles
    ADD CONSTRAINT brand_profiles_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: changelog_entry_views changelog_entry_views_changelog_entry_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.changelog_entry_views
    ADD CONSTRAINT changelog_entry_views_changelog_entry_id_foreign FOREIGN KEY (changelog_entry_id) REFERENCES public.changelog_entries(id) ON DELETE CASCADE;


--
-- Name: changelog_entry_views changelog_entry_views_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.changelog_entry_views
    ADD CONSTRAINT changelog_entry_views_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: content_plan_captions content_plan_captions_content_plan_item_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_captions
    ADD CONSTRAINT content_plan_captions_content_plan_item_id_foreign FOREIGN KEY (content_plan_item_id) REFERENCES public.content_plan_items(id) ON DELETE CASCADE;


--
-- Name: content_plan_captions content_plan_captions_created_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_captions
    ADD CONSTRAINT content_plan_captions_created_by_foreign FOREIGN KEY (created_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: content_plan_images content_plan_images_content_plan_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_images
    ADD CONSTRAINT content_plan_images_content_plan_id_foreign FOREIGN KEY (content_plan_id) REFERENCES public.content_plans(id) ON DELETE CASCADE;


--
-- Name: content_plan_images content_plan_images_content_plan_item_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_images
    ADD CONSTRAINT content_plan_images_content_plan_item_id_foreign FOREIGN KEY (content_plan_item_id) REFERENCES public.content_plan_items(id) ON DELETE CASCADE;


--
-- Name: content_plan_items content_plan_items_content_plan_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_items
    ADD CONSTRAINT content_plan_items_content_plan_id_foreign FOREIGN KEY (content_plan_id) REFERENCES public.content_plans(id) ON DELETE CASCADE;


--
-- Name: content_plan_items content_plan_items_content_plan_week_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_items
    ADD CONSTRAINT content_plan_items_content_plan_week_id_foreign FOREIGN KEY (content_plan_week_id) REFERENCES public.content_plan_weeks(id) ON DELETE SET NULL;


--
-- Name: content_plan_items content_plan_items_post_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_items
    ADD CONSTRAINT content_plan_items_post_id_foreign FOREIGN KEY (post_id) REFERENCES public.posts(id) ON DELETE SET NULL;


--
-- Name: content_plan_items content_plan_items_scheduled_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_items
    ADD CONSTRAINT content_plan_items_scheduled_by_foreign FOREIGN KEY (scheduled_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: content_plan_reviews content_plan_reviews_content_plan_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_reviews
    ADD CONSTRAINT content_plan_reviews_content_plan_id_foreign FOREIGN KEY (content_plan_id) REFERENCES public.content_plans(id) ON DELETE CASCADE;


--
-- Name: content_plan_reviews content_plan_reviews_sent_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_reviews
    ADD CONSTRAINT content_plan_reviews_sent_by_foreign FOREIGN KEY (sent_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: content_plan_sources content_plan_sources_social_account_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_sources
    ADD CONSTRAINT content_plan_sources_social_account_id_foreign FOREIGN KEY (social_account_id) REFERENCES public.social_accounts(id) ON DELETE CASCADE;


--
-- Name: content_plan_weeks content_plan_weeks_content_plan_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_weeks
    ADD CONSTRAINT content_plan_weeks_content_plan_id_foreign FOREIGN KEY (content_plan_id) REFERENCES public.content_plans(id) ON DELETE CASCADE;


--
-- Name: content_plans content_plans_brand_profile_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plans
    ADD CONSTRAINT content_plans_brand_profile_id_foreign FOREIGN KEY (brand_profile_id) REFERENCES public.brand_profiles(id) ON DELETE CASCADE;


--
-- Name: content_plans content_plans_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plans
    ADD CONSTRAINT content_plans_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: ideas idea_cascade_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ideas
    ADD CONSTRAINT idea_cascade_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: idea_stages idea_stages_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.idea_stages
    ADD CONSTRAINT idea_stages_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: idea_workspace_label idea_workspace_label_idea_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.idea_workspace_label
    ADD CONSTRAINT idea_workspace_label_idea_id_foreign FOREIGN KEY (idea_id) REFERENCES public.ideas(id) ON DELETE CASCADE;


--
-- Name: idea_workspace_label idea_workspace_label_workspace_label_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.idea_workspace_label
    ADD CONSTRAINT idea_workspace_label_workspace_label_id_foreign FOREIGN KEY (workspace_label_id) REFERENCES public.workspace_labels(id) ON DELETE CASCADE;


--
-- Name: ideas ideas_approval_requested_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ideas
    ADD CONSTRAINT ideas_approval_requested_by_foreign FOREIGN KEY (approval_requested_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: ideas ideas_content_plan_source_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ideas
    ADD CONSTRAINT ideas_content_plan_source_id_foreign FOREIGN KEY (content_plan_source_id) REFERENCES public.content_plan_sources(id) ON DELETE SET NULL;


--
-- Name: ideas ideas_idea_stage_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ideas
    ADD CONSTRAINT ideas_idea_stage_id_foreign FOREIGN KEY (idea_stage_id) REFERENCES public.idea_stages(id) ON DELETE SET NULL;


--
-- Name: ideas ideas_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.ideas
    ADD CONSTRAINT ideas_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: invites invites_account_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.invites
    ADD CONSTRAINT invites_account_id_foreign FOREIGN KEY (account_id) REFERENCES public.accounts(id) ON DELETE CASCADE;


--
-- Name: invites invites_invited_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.invites
    ADD CONSTRAINT invites_invited_by_foreign FOREIGN KEY (invited_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: media_source_connections media_source_connections_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.media_source_connections
    ADD CONSTRAINT media_source_connections_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: medias medias_idea_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.medias
    ADD CONSTRAINT medias_idea_id_foreign FOREIGN KEY (idea_id) REFERENCES public.ideas(id) ON DELETE RESTRICT;


--
-- Name: medias medias_post_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.medias
    ADD CONSTRAINT medias_post_id_foreign FOREIGN KEY (post_id) REFERENCES public.posts(id) ON DELETE RESTRICT;


--
-- Name: medias medias_rss_feed_item_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.medias
    ADD CONSTRAINT medias_rss_feed_item_id_foreign FOREIGN KEY (rss_feed_item_id) REFERENCES public.rss_feed_items(id) ON DELETE RESTRICT;


--
-- Name: medias medias_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.medias
    ADD CONSTRAINT medias_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE RESTRICT;


--
-- Name: notification_preferences notification_preferences_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.notification_preferences
    ADD CONSTRAINT notification_preferences_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: oauth_access_tokens oauth_access_tokens_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.oauth_access_tokens
    ADD CONSTRAINT oauth_access_tokens_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: oauth_auth_codes oauth_auth_codes_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.oauth_auth_codes
    ADD CONSTRAINT oauth_auth_codes_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE SET NULL;


--
-- Name: content_plan_sources plan_source_cascade_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.content_plan_sources
    ADD CONSTRAINT plan_source_cascade_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: post_notes post_comments_post_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.post_notes
    ADD CONSTRAINT post_comments_post_id_foreign FOREIGN KEY (post_id) REFERENCES public.posts(id) ON DELETE CASCADE;


--
-- Name: post_notes post_comments_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.post_notes
    ADD CONSTRAINT post_comments_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: post_note_mentions post_note_mentions_post_note_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.post_note_mentions
    ADD CONSTRAINT post_note_mentions_post_note_id_foreign FOREIGN KEY (post_note_id) REFERENCES public.post_notes(id) ON DELETE CASCADE;


--
-- Name: post_note_mentions post_note_mentions_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.post_note_mentions
    ADD CONSTRAINT post_note_mentions_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: post_note_reactions post_note_reactions_post_note_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.post_note_reactions
    ADD CONSTRAINT post_note_reactions_post_note_id_foreign FOREIGN KEY (post_note_id) REFERENCES public.post_notes(id) ON DELETE CASCADE;


--
-- Name: post_note_reactions post_note_reactions_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.post_note_reactions
    ADD CONSTRAINT post_note_reactions_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: post_templates post_templates_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.post_templates
    ADD CONSTRAINT post_templates_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: post_templates post_templates_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.post_templates
    ADD CONSTRAINT post_templates_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: post_workspace_label post_workspace_label_post_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.post_workspace_label
    ADD CONSTRAINT post_workspace_label_post_id_foreign FOREIGN KEY (post_id) REFERENCES public.posts(id) ON DELETE CASCADE;


--
-- Name: post_workspace_label post_workspace_label_workspace_label_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.post_workspace_label
    ADD CONSTRAINT post_workspace_label_workspace_label_id_foreign FOREIGN KEY (workspace_label_id) REFERENCES public.workspace_labels(id) ON DELETE CASCADE;


--
-- Name: posts posts_approval_requested_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.posts
    ADD CONSTRAINT posts_approval_requested_by_foreign FOREIGN KEY (approval_requested_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: posts posts_approved_by_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.posts
    ADD CONSTRAINT posts_approved_by_foreign FOREIGN KEY (approved_by) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: posts posts_repurpose_item_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.posts
    ADD CONSTRAINT posts_repurpose_item_id_foreign FOREIGN KEY (repurpose_item_id) REFERENCES public.repurpose_items(id) ON DELETE SET NULL;


--
-- Name: posts posts_social_account_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.posts
    ADD CONSTRAINT posts_social_account_id_foreign FOREIGN KEY (social_account_id) REFERENCES public.social_accounts(id) ON DELETE SET NULL;


--
-- Name: posts posts_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.posts
    ADD CONSTRAINT posts_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: posts posts_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.posts
    ADD CONSTRAINT posts_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: repurpose_items repurpose_items_repurpose_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.repurpose_items
    ADD CONSTRAINT repurpose_items_repurpose_id_foreign FOREIGN KEY (repurpose_id) REFERENCES public.repurposes(id) ON DELETE CASCADE;


--
-- Name: repurposes repurposes_source_social_account_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.repurposes
    ADD CONSTRAINT repurposes_source_social_account_id_foreign FOREIGN KEY (source_social_account_id) REFERENCES public.social_accounts(id) ON DELETE SET NULL;


--
-- Name: repurposes repurposes_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.repurposes
    ADD CONSTRAINT repurposes_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: repurposes repurposes_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.repurposes
    ADD CONSTRAINT repurposes_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: rss_feeds rss_feed_cascade_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rss_feeds
    ADD CONSTRAINT rss_feed_cascade_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: rss_feed_collections rss_feed_collections_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rss_feed_collections
    ADD CONSTRAINT rss_feed_collections_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: rss_feed_items rss_feed_items_rss_feed_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rss_feed_items
    ADD CONSTRAINT rss_feed_items_rss_feed_id_foreign FOREIGN KEY (rss_feed_id) REFERENCES public.rss_feeds(id) ON DELETE CASCADE;


--
-- Name: rss_feeds rss_feeds_rss_feed_collection_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.rss_feeds
    ADD CONSTRAINT rss_feeds_rss_feed_collection_id_foreign FOREIGN KEY (rss_feed_collection_id) REFERENCES public.rss_feed_collections(id) ON DELETE SET NULL;


--
-- Name: social_accounts social_accounts_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.social_accounts
    ADD CONSTRAINT social_accounts_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: subscription_items subscription_items_subscription_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.subscription_items
    ADD CONSTRAINT subscription_items_subscription_id_foreign FOREIGN KEY (subscription_id) REFERENCES public.subscriptions(id) ON DELETE CASCADE;


--
-- Name: subscriptions subscriptions_account_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.subscriptions
    ADD CONSTRAINT subscriptions_account_id_foreign FOREIGN KEY (account_id) REFERENCES public.accounts(id) ON DELETE CASCADE;


--
-- Name: telescope_entries_tags telescope_entries_tags_entry_uuid_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.telescope_entries_tags
    ADD CONSTRAINT telescope_entries_tags_entry_uuid_foreign FOREIGN KEY (entry_uuid) REFERENCES public.telescope_entries(uuid) ON DELETE CASCADE;


--
-- Name: tracked_link_clicks tracked_link_clicks_tracked_link_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tracked_link_clicks
    ADD CONSTRAINT tracked_link_clicks_tracked_link_id_foreign FOREIGN KEY (tracked_link_id) REFERENCES public.tracked_links(id) ON DELETE CASCADE;


--
-- Name: tracked_links tracked_links_post_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tracked_links
    ADD CONSTRAINT tracked_links_post_id_foreign FOREIGN KEY (post_id) REFERENCES public.posts(id) ON DELETE SET NULL;


--
-- Name: tracked_links tracked_links_social_account_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tracked_links
    ADD CONSTRAINT tracked_links_social_account_id_foreign FOREIGN KEY (social_account_id) REFERENCES public.social_accounts(id) ON DELETE SET NULL;


--
-- Name: tracked_links tracked_links_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.tracked_links
    ADD CONSTRAINT tracked_links_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: user_workspace user_workspace_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.user_workspace
    ADD CONSTRAINT user_workspace_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: user_workspace user_workspace_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.user_workspace
    ADD CONSTRAINT user_workspace_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: users users_account_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_account_id_foreign FOREIGN KEY (account_id) REFERENCES public.accounts(id) ON DELETE SET NULL;


--
-- Name: webhook_logs webhook_logs_webhook_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.webhook_logs
    ADD CONSTRAINT webhook_logs_webhook_id_foreign FOREIGN KEY (webhook_id) REFERENCES public.webhooks(id) ON DELETE CASCADE;


--
-- Name: webhooks webhooks_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.webhooks
    ADD CONSTRAINT webhooks_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: workspace_labels workspace_labels_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.workspace_labels
    ADD CONSTRAINT workspace_labels_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: workspace_signatures workspace_signatures_workspace_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.workspace_signatures
    ADD CONSTRAINT workspace_signatures_workspace_id_foreign FOREIGN KEY (workspace_id) REFERENCES public.workspaces(id) ON DELETE CASCADE;


--
-- Name: workspaces workspaces_account_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.workspaces
    ADD CONSTRAINT workspaces_account_id_foreign FOREIGN KEY (account_id) REFERENCES public.accounts(id) ON DELETE CASCADE;


--
-- Name: workspaces workspaces_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.workspaces
    ADD CONSTRAINT workspaces_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- PostgreSQL database dump complete
--

\unrestrict yjks6ngwbmnYG4hlfd8WQxRX8WrHMrvYV1ThoZnGXDvNPmmxv6Ia5IlcZiPmbp4

