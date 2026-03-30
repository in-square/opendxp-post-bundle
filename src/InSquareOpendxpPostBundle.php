<?php

declare(strict_types=1);

namespace InSquare\OpendxpPostBundle;

use InSquare\OpendxpPostBundle\DependencyInjection\InSquareOpendxpPostExtension;
use OpenDxp\Extension\Bundle\AbstractOpenDxpBundle;
use OpenDxp\Extension\Bundle\Installer\InstallerInterface;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;

final class InSquareOpendxpPostBundle extends AbstractOpenDxpBundle
{
    public function getInstaller(): ?InstallerInterface
    {
        return $this->container->get(Installer::class);
    }

    public function getContainerExtension(): ?ExtensionInterface
    {
        if (null === $this->extension) {
            $this->extension = new InSquareOpendxpPostExtension();
        }

        return $this->extension;
    }
}
