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

/* @Maker/test/Functional.tpl.php */
class __TwigTemplate_4e1169c8820c9e6234918da45e01126e extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@Maker/test/Functional.tpl.php"));

        // line 1
        yield "<?php /* @deprecated remove this method when removing make:unit-test and make:functional-test */ ?>
<?= \"<?php\\n\" ?>

namespace <?= \$namespace; ?>;

<?= \$use_statements ?>

class <?= \$class_name ?> extends <?= \$panther_is_available ? \x27PantherTestCase\x27 : \x27WebTestCase\x27 ?><?= \"\\n\" ?>
{
    public function testSomething(): void
    {
<?php if (\$panther_is_available): ?>
        \$client = static::createPantherClient();
<?php else: ?>
        \$client = static::createClient();
<?php endif ?>
        \$crawler = \$client->request(\x27GET\x27, \x27/\x27);

<?php if (\$web_assertions_are_available): ?>
<?php if (!\$panther_is_available): ?>
        \$this->assertResponseIsSuccessful();
<?php endif ?>
        \$this->assertSelectorTextContains(\x27h1\x27, \x27Hello World\x27);
<?php else: ?>
<?php if (!\$panther_is_available): ?>
        \$this->assertSame(200, \$client->getResponse()->getStatusCode());
<?php endif ?>
        \$this->assertStringContainsString(\x27Hello World\x27, \$crawler->filter(\x27h1\x27)->text());
<?php endif ?>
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
        return "@Maker/test/Functional.tpl.php";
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
        return new Source("<?php /* @deprecated remove this method when removing make:unit-test and make:functional-test */ ?>
<?= \"<?php\\n\" ?>

namespace <?= \$namespace; ?>;

<?= \$use_statements ?>

class <?= \$class_name ?> extends <?= \$panther_is_available ? \x27PantherTestCase\x27 : \x27WebTestCase\x27 ?><?= \"\\n\" ?>
{
    public function testSomething(): void
    {
<?php if (\$panther_is_available): ?>
        \$client = static::createPantherClient();
<?php else: ?>
        \$client = static::createClient();
<?php endif ?>
        \$crawler = \$client->request(\x27GET\x27, \x27/\x27);

<?php if (\$web_assertions_are_available): ?>
<?php if (!\$panther_is_available): ?>
        \$this->assertResponseIsSuccessful();
<?php endif ?>
        \$this->assertSelectorTextContains(\x27h1\x27, \x27Hello World\x27);
<?php else: ?>
<?php if (!\$panther_is_available): ?>
        \$this->assertSame(200, \$client->getResponse()->getStatusCode());
<?php endif ?>
        \$this->assertStringContainsString(\x27Hello World\x27, \$crawler->filter(\x27h1\x27)->text());
<?php endif ?>
    }
}
", "@Maker/test/Functional.tpl.php", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\vendor\\symfony\\maker-bundle\\templates\\test\\Functional.tpl.php");
    }
}
