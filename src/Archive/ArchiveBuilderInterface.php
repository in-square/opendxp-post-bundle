<?php

declare(strict_types=1);

namespace InSquare\OpendxpPostBundle\Archive;

use OpenDxp\Model\DataObject\PostCategory;
use OpenDxp\Model\DataObject\PostTag;

interface ArchiveBuilderInterface
{
    public function buildForCategory(?PostCategory $category): ArchiveSummary;

    public function buildForTag(PostTag $tag): ArchiveSummary;
}
