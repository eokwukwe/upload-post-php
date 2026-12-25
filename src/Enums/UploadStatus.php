<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum UploadStatus: string
{
    case Pending = 'pending';
    case Queued = 'queued';
    case Processing = 'processing';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Failed = 'failed';
    case Retryable = 'retryable';
    case PendingApproval = 'pending_approval';
    case Draft = 'draft';
    case Approving = 'approving';
    case Rejected = 'rejected';
    case Withdrawn = 'withdrawn';
    case Expired = 'expired';
    case NotFound = 'not_found';
}
