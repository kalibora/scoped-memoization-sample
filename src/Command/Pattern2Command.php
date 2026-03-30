<?php

namespace App\Command;

use App\Service\Pattern2\ShippingFeeCalculator;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'pattern2')]
final class Pattern2Command extends Command
{
    public function __construct(
        private readonly ShippingFeeCalculator $shippingFeeCalculator,
    ) {
        parent::__construct();
    }

    public function __invoke(
        #[Argument('order id')]
        int $orderId,
        #[Argument('customer id')]
        int $customerId,
        OutputInterface $output,
    ): int {
        $shippingFee = $this->shippingFeeCalculator->calculate($orderId, $customerId);

        $output->writeln((string) $shippingFee);

        return Command::SUCCESS;
    }
}
