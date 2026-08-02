<?php
namespace Cmd\bin;

use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(
    'make:handel'
)]

class handel extends \Symfony\Component\Console\Command\Command
{
    protected function configure()
    {
        $this->addArgument('name', InputArgument::REQUIRED);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $name=$input->getArgument('name');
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


        file_put_contents(
            __DIR__ . "../../../handler/$name.php",
            "<?php
namespace handler$namespace_use;

class  $files[$count] {

    
}
"
        );



        $output->writeln("$name handler is created");

        return \Symfony\Component\Console\Command\Command::SUCCESS;


    }
}