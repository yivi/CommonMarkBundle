<?php

declare(strict_types=1);

namespace Yivoff\CommonmarkBundle;

use Override;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\Bundle;
use Yivoff\CommonmarkBundle\DependencyInjection\Compiler\AddConvertersToTwigExtensionPass;

/**
 * @psalm-api
 *
 * @psalm-suppress DeprecatedInterface Symfony's Bundle base class still implements this interface.
 */
class YivoffCommonmarkBundle extends Bundle
{
    public const string BUNDLE_PREFIX = 'yivoff_commonmark';

    /**
     * @codeCoverageIgnore
     */
    #[Override]
    public function build(ContainerBuilder $container): void
    {
        parent::build($container);
        $container->addCompilerPass(new AddConvertersToTwigExtensionPass());
    }
}
