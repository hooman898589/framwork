<?php
namespace Cmd\bin;



use Symfony\Component\Console\Cursor;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Style\SymfonyStyle;
#[AsCommand(
    'make:config'
)]

class config extends \Symfony\Component\Console\Command\Command
{
    protected function configure()
    {
        $this->addArgument('config_name', InputArgument::OPTIONAL );
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io=new SymfonyStyle($input,$output);
        $cursor=new Cursor($output);
       $name=$input->getArgument('config_name');
       if (empty($name)){
           
           $name=$io->ask('what is name config should be??');
       }
       
       file_put_contents(__DIR__.'../../../config/'.$name.".php" , "<?php
return [];");

file_put_contents(
    __DIR__ . '../../../bootstrap/config/config.php',
    "\n\$config['" . $name . "'] = require_once __DIR__ . '../../../config/" . $name . ".php';\n",
    FILE_APPEND
);
        $output->write('create config');

        return \Symfony\Component\Console\Command\Command::SUCCESS;
    }
}

