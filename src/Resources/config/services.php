<?php declare(strict_types=1);

use Actualize\ActPrimaryOrderRefs\Command\FillPrimaryOrderRefsCommand;
use Actualize\ActPrimaryOrderRefs\Service\PrimaryOrderRefsFiller;
use Actualize\ActPrimaryOrderRefs\Subscriber\OrderRefsSubscriber;
use Doctrine\DBAL\Connection;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $containerConfigurator): void {
    $services = $containerConfigurator->services();

    $services->set(PrimaryOrderRefsFiller::class)
        ->args([service(Connection::class)]);

    $services->set(OrderRefsSubscriber::class)
        ->args([
            service(PrimaryOrderRefsFiller::class),
            service('logger'),
        ])
        ->tag('kernel.event_subscriber');

    $services->set(FillPrimaryOrderRefsCommand::class)
        ->args([service(PrimaryOrderRefsFiller::class)])
        ->tag('console.command');
};
