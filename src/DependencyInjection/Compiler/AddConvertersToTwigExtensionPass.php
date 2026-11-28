<?php

declare(strict_types=1);

namespace Yivoff\CommonmarkBundle\DependencyInjection\Compiler;

use Override;
use Symfony\Component\DependencyInjection;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\Compiler\ServiceLocatorTagPass;
use Yivoff\CommonmarkBundle\DependencyInjection\YivoffCommonmarkExtension;
use Yivoff\CommonmarkBundle\YivoffCommonmarkBundle;

use function array_keys;

/**
 * @internal
 */
final class AddConvertersToTwigExtensionPass implements CompilerPassInterface
{
    #[Override]
    public function process(DependencyInjection\ContainerBuilder $container): void
    {
        $twigExtensionDefinition = $container->getDefinition(YivoffCommonmarkBundle::BUNDLE_PREFIX.'.twig_extension');
        $serviceIds              = $container->findTaggedServiceIds(YivoffCommonmarkExtension::SERVICE_TAG);

        $services = [];
        foreach (array_keys($serviceIds) as $serviceId) {
            $services[$serviceId] = new DependencyInjection\Reference($serviceId);
        }

        $twigExtensionDefinition->setArgument(0, ServiceLocatorTagPass::register($container, $services));
    }
}
