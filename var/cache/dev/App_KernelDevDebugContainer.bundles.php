<?php

return [
    'ServicesBundle' => new \Symfony\Component\DependencyInjection\Kernel\ServicesBundle(),
    'ConsoleBundle' => new \Symfony\Component\Console\ConsoleBundle(),
    'FrameworkBundle' => new \Symfony\Bundle\FrameworkBundle\FrameworkBundle(),
    'SecurityBundle' => new \Symfony\Bundle\SecurityBundle\SecurityBundle(),
    'DoctrineBundle' => new \Doctrine\Bundle\DoctrineBundle\DoctrineBundle(),
    'MakerBundle' => new \Symfony\Bundle\MakerBundle\MakerBundle(),
    'TwigBundle' => new \Symfony\Bundle\TwigBundle\TwigBundle(),
    'DoctrineFixturesBundle' => new \Doctrine\Bundle\FixturesBundle\DoctrineFixturesBundle(),
];
