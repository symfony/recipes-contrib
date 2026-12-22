<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Siganushka\MediaBundle\Entity\AbstractMedia;

#[ORM\Entity]
class Media extends AbstractMedia
{
}
