<?php

namespace App\Traits;

use App\Enums\ContentStatus;
use App\Scopes\HasStatusScope;
use Illuminate\Database\Eloquent\Builder;

trait HasStatus
{
    public function getStatus(): ContentStatus
    {
        return ContentStatus::fromInt($this->{'status'});
    }

    public function setStatus(ContentStatus $status)
    {
        $this->{'status'} = $status;
        return $this;
    }

    public function isPinned(): bool
    {
        return $this->getStatus() === ContentStatus::PINNED;
    }

    public function pin(): self
    {
        return $this->setStatus(ContentStatus::PINNED);
    }

    public function unPin(): self
    {
        return $this->setStatus(ContentStatus::NORMAL);
    }

    public function togglePin(): self
    {
        if ($this->isPinned()) {
            $this->unPin();
        } else {
            $this->pin();
        }
        return $this;
    }

    public function isArchived(): bool
    {
        return $this->getStatus() === ContentStatus::ARCHIVED;
    }

    public function archive(): self
    {
        return $this->setStatus(ContentStatus::ARCHIVED);
    }

    public function unArchive(): self
    {
        return $this->setStatus(ContentStatus::NORMAL);
    }

    public function toggleArchive(): self
    {
        if ($this->isArchived()) {
            $this->unArchive();
        } else {
            $this->archive();
        }
        return $this;
    }
}
