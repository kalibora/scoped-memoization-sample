<?php

namespace App\Command;

use App\Service\Pattern1\ShippingFeeCalculator as Pattern1Calculator;
use App\Service\Pattern2\ShippingFeeCalculator as Pattern2Calculator;
use App\Service\Pattern3\ShippingFeeCalculator as Pattern3Calculator;
use App\Service\Pattern4\ShippingFeeCalculator as Pattern4Calculator;
use App\Service\Pattern5\ShippingFeeCalculator as Pattern5Calculator;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'main')]
final class MainCommand extends Command
{
    public function __construct(
        private readonly Pattern1Calculator $pattern1Calculator,
        private readonly Pattern2Calculator $pattern2Calculator,
        private readonly Pattern3Calculator $pattern3Calculator,
        private readonly Pattern4Calculator $pattern4Calculator,
        private readonly Pattern5Calculator $pattern5Calculator,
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
        $shippingFee = $this->pattern1Calculator->calculate($orderId, $customerId);
        $output->writeln('Pattern1: '.(string) $shippingFee);

        $shippingFee = $this->pattern2Calculator->calculate($orderId, $customerId);
        $output->writeln('Pattern2: '.(string) $shippingFee);

        $shippingFee = $this->pattern3Calculator->calculate($orderId, $customerId);
        $output->writeln('Pattern3: '.(string) $shippingFee);

        $shippingFee = $this->pattern4Calculator->calculate($orderId, $customerId);
        $output->writeln('Pattern4: '.(string) $shippingFee);

        $shippingFee = $this->pattern5Calculator->calculate($orderId, $customerId);
        $output->writeln('Pattern5: '.(string) $shippingFee);

        return Command::SUCCESS;
    }
}
