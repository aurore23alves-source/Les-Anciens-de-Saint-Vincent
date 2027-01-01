<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @Maker/command/Command.tpl.php */
class __TwigTemplate_f6a074ce414497b917946189dec34218 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@Maker/command/Command.tpl.php"));

        // line 1
        yield "<?= \"<?php\\n\"; ?>

namespace <?= \$namespace; ?>;

<?= \$use_statements; ?>

#[AsCommand(
    name: \x27<?= \$command_name; ?>\x27,
    description: \x27Add a short description for your command\x27,
)]
class <?= \$class_name; ?>
{
    public function __invoke(
        SymfonyStyle \$io,
<?php foreach (\$command_parameters as \$parameter) { ?>
        <?= \$parameter; ?>,
<?php } ?>
    ): int {
<?php foreach (\$command_notes as \$note) { ?>
        <?= \$note.\"\\n\"; ?>
<?php } ?>

        \$io->success(\x27You have a new command! Now make it your own! Pass --help to see your options.\x27);

        return Command::SUCCESS;
    }
}
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Maker/command/Command.tpl.php";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  47 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<?= \"<?php\\n\"; ?>

namespace <?= \$namespace; ?>;

<?= \$use_statements; ?>

#[AsCommand(
    name: \x27<?= \$command_name; ?>\x27,
    description: \x27Add a short description for your command\x27,
)]
class <?= \$class_name; ?>
{
    public function __invoke(
        SymfonyStyle \$io,
<?php foreach (\$command_parameters as \$parameter) { ?>
        <?= \$parameter; ?>,
<?php } ?>
    ): int {
<?php foreach (\$command_notes as \$note) { ?>
        <?= \$note.\"\\n\"; ?>
<?php } ?>

        \$io->success(\x27You have a new command! Now make it your own! Pass --help to see your options.\x27);

        return Command::SUCCESS;
    }
}
", "@Maker/command/Command.tpl.php", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\vendor\\symfony\\maker-bundle\\templates\\command\\Command.tpl.php");
    }
}
