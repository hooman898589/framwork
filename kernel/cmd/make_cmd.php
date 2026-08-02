<?php

namespace kernel\cmd;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    "make:cmd",
)]
class make_cmd extends \Symfony\Component\Console\Command\Command
{
    protected function configure()
    {
        $this->addArgument('name', InputArgument::REQUIRED);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $name = $input->getArgument('name');

        $files = explode('/', $name);
        $count = count($files);

        $namespace = implode('\\', $files);
        $namespace_use = "";
        $path = "";

        for ($i = 0; $i < $count - 1; $i++) {
            if ($count != $i) {
                $namespace_use .= "\\" . $files[$i];

                mkdir("cmd/" . $path . $files[$i]);
                $path = $files[$i] . '/';
            }
        }

        $count = $count - 1;

        $inputtext = '$input';
        $outputtext = '$output';

        file_put_contents(
            __DIR__ . "../../../cmd/$name.php",
            "<?php
namespace Cmd$namespace_use;

use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(
    'app:test'
)]

class $files[$count] extends \Symfony\Component\Console\Command\Command
{
    protected function configure()
    {

    }

    protected function execute(InputInterface $inputtext, OutputInterface $outputtext): int
    {

    }
}"
        );

        file_put_contents(
            __DIR__ . '../../../cmd.php',
            "\$app->add(new Cmd\\$namespace());\n",
            FILE_APPEND
        );

        $output->writeln("$name command is created");

        return \Symfony\Component\Console\Command\Command::SUCCESS;
    }
}