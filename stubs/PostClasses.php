<?php

declare(strict_types=1);

namespace OpenDxp\Model\DataObject;

use DateTimeInterface;

class Post extends Concrete
{
    public function getDate(): ?DateTimeInterface
    {
    }

    public function getCategory(): ?PostCategory
    {
    }

    /**
     * @return array<int, PostTag>|null
     */
    public function getTags(): ?array
    {
    }
}

class PostCategory extends Concrete
{
}

class PostTag extends Concrete
{
}

namespace OpenDxp\Model\DataObject\Post;

class Listing extends \OpenDxp\Model\DataObject\Listing\Concrete
{
}
