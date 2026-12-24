<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum WebhookEvent: string
{
    case UploadCompleted = 'upload_completed';
    case UploadDeferred = 'upload_deferred';
    case SocialAccountConnected = 'social_account_connected';
    case SocialAccountDisconnected = 'social_account_disconnected';
    case SocialAccountReauthRequired = 'social_account_reauth_required';
    case DmReceived = 'dm_received';
    case TelegramUpdate = 'telegram_update';
    case CommentReceived = 'comment_received';
    case ThreadsPostPublished = 'threads_post_published';
    case ThreadsPostDeleted = 'threads_post_deleted';
    case ThreadsMentionReceived = 'threads_mention_received';
    case ReviewReceived = 'review_received';
    case ReviewUpdated = 'review_updated';
    case CustomerMediaReceived = 'customer_media_received';
    case ListingGoogleUpdate = 'listing_google_update';
    case ListingDuplicate = 'listing_duplicate';
    case ListingControlChanged = 'listing_control_changed';
    case YouTubeVideoPublished = 'youtube_video_published';
    case YouTubeVideoUpdated = 'youtube_video_updated';
    case PostAnalyticsUpdated = 'post_analytics_updated';
    case SmsReceived = 'sms_received';
    case CallReceived = 'call_received';
    case VoicemailReceived = 'voicemail_received';
    case PhoneNumberActivated = 'phone_number_activated';
    case PhoneNumberDeclined = 'phone_number_declined';
    case PhoneNumberReleased = 'phone_number_released';
    case PhoneNumberPortOut = 'phone_number_port_out';
    case PhoneNumberKycComment = 'phone_number_kyc_comment';
    case PhoneNumberKycResubmitted = 'phone_number_kyc_resubmitted';
    case PostApprovalRequested = 'post_approval_requested';
    case PostApproved = 'post_approved';
    case PostRejected = 'post_rejected';
    case PostApprovalExpired = 'post_approval_expired';
}
